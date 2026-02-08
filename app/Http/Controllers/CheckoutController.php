<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use App\Services\PayfastService;
use App\Services\PayPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private PayPalService $payPalService,
        private PayfastService $payfastService
    ) {
    }

    public function index()
    {
        if ($this->cartService->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $items = $this->cartService->getItems();
        $total = $this->cartService->getTotal();
        $requiresShipping = $this->cartService->requiresShipping();
        $user = Auth::user();

        return view('checkout.index', compact('items', 'total', 'requiresShipping', 'user'));
    }

    public function store(Request $request)
    {
        $rules = [
            'email' => 'required|email',
            'create_account' => 'nullable|boolean',
            'account_password' => 'nullable|required_if:create_account,1|min:8|confirmed',
        ];

        if ($this->cartService->requiresShipping()) {
            $rules = array_merge($rules, [
                'shipping_name' => 'required|string|max:255',
                'shipping_phone' => 'nullable|string|max:50',
                'shipping_address_line1' => 'required|string|max:255',
                'shipping_address_line2' => 'nullable|string|max:255',
                'shipping_city' => 'required|string|max:100',
                'shipping_state' => 'required|string|max:100',
                'shipping_postal_code' => 'required|string|max:20',
                'shipping_country' => 'required|string|max:100',
            ]);
        }

        // Check if email already exists when trying to create account
        if ($request->create_account) {
            $rules['email'] = 'required|email|unique:users,email';
        }

        $validated = $request->validate($rules);

        session(['checkout_data' => $validated]);

        return redirect()->route('checkout.payment');
    }

    public function payment()
    {
        if ($this->cartService->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        if (!session('checkout_data')) {
            return redirect()->route('checkout.index')->with('error', 'Please complete checkout information first.');
        }

        $items = $this->cartService->getItems();
        $total = $this->cartService->getTotal();
        $checkoutData = session('checkout_data');
        $requiresShipping = $this->cartService->requiresShipping();

        $paypalClientId = config('paypal.' . config('paypal.mode') . '.client_id');
        $paypalCurrency = config('paypal.currency');

        return view('checkout.payment', compact('items', 'total', 'checkoutData', 'requiresShipping', 'paypalClientId', 'paypalCurrency'));
    }

    public function createPayPalOrder(Request $request)
    {
        if ($this->cartService->isEmpty()) {
            return response()->json(['error' => 'Cart is empty'], 400);
        }

        $checkoutData = session('checkout_data');
        if (!$checkoutData) {
            return response()->json(['error' => 'Checkout data missing'], 400);
        }

        try {
            $order = DB::transaction(function () use ($checkoutData) {
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'status' => 'pending',
                    'total' => $this->cartService->getTotal(),
                    'payment_method' => 'paypal',
                    'payment_status' => 'pending',
                    'shipping_email' => $checkoutData['email'],
                    'shipping_name' => $checkoutData['shipping_name'] ?? null,
                    'shipping_phone' => $checkoutData['shipping_phone'] ?? null,
                    'shipping_address_line1' => $checkoutData['shipping_address_line1'] ?? null,
                    'shipping_address_line2' => $checkoutData['shipping_address_line2'] ?? null,
                    'shipping_city' => $checkoutData['shipping_city'] ?? null,
                    'shipping_state' => $checkoutData['shipping_state'] ?? null,
                    'shipping_postal_code' => $checkoutData['shipping_postal_code'] ?? null,
                    'shipping_country' => $checkoutData['shipping_country'] ?? null,
                    'requires_shipping' => $this->cartService->requiresShipping(),
                ]);

                foreach ($this->cartService->getItems() as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                    ]);
                }

                return $order;
            });

            $order->load('items.product');
            $paypalOrderId = $this->payPalService->createOrder($order);

            session(['pending_order_id' => $order->id]);

            return response()->json(['paypal_order_id' => $paypalOrderId]);
        } catch (\Exception $e) {
            Log::error('Create PayPal order failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to create order'], 500);
        }
    }

    public function capturePayPalOrder(Request $request)
    {
        $request->validate([
            'paypal_order_id' => 'required|string',
        ]);

        $paypalOrderId = $request->paypal_order_id;

        try {
            $order = Order::byPayPalOrderId($paypalOrderId)->firstOrFail();

            $captureResult = $this->payPalService->captureOrder($paypalOrderId);

            if ($captureResult['status'] === 'COMPLETED') {
                $captureId = $captureResult['purchase_units'][0]['payments']['captures'][0]['id'] ?? null;

                // Handle optional account creation from checkout data
                $checkoutData = session('checkout_data');
                $userId = Auth::id();

                if (!$userId && !empty($checkoutData['create_account']) && !empty($checkoutData['account_password'])) {
                    $email = $checkoutData['email'] ?? $order->shipping_email;

                    // Check if email is already taken
                    if (!User::where('email', $email)->exists()) {
                        $user = User::create([
                            'name' => $checkoutData['shipping_name'] ?? 'Customer',
                            'email' => $email,
                            'password' => Hash::make($checkoutData['account_password']),
                            'email_verified_at' => now(),
                        ]);

                        Auth::login($user);
                        $userId = $user->id;
                    }
                }

                $order->update([
                    'user_id' => $userId,
                    'payment_status' => 'paid',
                    'paypal_capture_id' => $captureId,
                    'paid_at' => now(),
                    'status' => 'processing',
                ]);

                foreach ($order->items as $item) {
                    Product::where('id', $item->product_id)
                        ->decrement('stock', $item->quantity);
                }

                $this->cartService->clear();
                session()->forget(['checkout_data', 'pending_order_id']);

                return response()->json([
                    'success' => true,
                    'redirect_url' => route('checkout.success', $order),
                ]);
            }

            return response()->json(['error' => 'Payment not completed'], 400);
        } catch (\Exception $e) {
            Log::error('Capture PayPal order failed', [
                'paypal_order_id' => $paypalOrderId,
                'error' => $e->getMessage(),
            ]);
            return response()->json(['error' => 'Failed to capture payment'], 500);
        }
    }

    public function success(Order $order)
    {
        if (Auth::check() && $order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('checkout.success', compact('order'));
    }

    public function cancel()
    {
        $pendingOrderId = session('pending_order_id');
        if ($pendingOrderId) {
            Order::where('id', $pendingOrderId)
                ->where('payment_status', 'pending')
                ->update(['status' => 'cancelled']);
            session()->forget('pending_order_id');
        }

        return view('checkout.cancel');
    }

    /**
     * Initiate Payfast payment - creates order and redirects to Payfast.
     */
    public function payWithPayfast(Request $request)
    {
        if ($this->cartService->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $checkoutData = session('checkout_data');
        if (!$checkoutData) {
            return redirect()->route('checkout.index')->with('error', 'Please complete checkout information first.');
        }

        try {
            $order = DB::transaction(function () use ($checkoutData) {
                $order = Order::create([
                    'user_id' => Auth::id(),
                    'status' => 'pending',
                    'total' => $this->cartService->getTotal(),
                    'payment_method' => 'payfast',
                    'payment_status' => 'pending',
                    'shipping_email' => $checkoutData['email'],
                    'shipping_name' => $checkoutData['shipping_name'] ?? null,
                    'shipping_phone' => $checkoutData['shipping_phone'] ?? null,
                    'shipping_address_line1' => $checkoutData['shipping_address_line1'] ?? null,
                    'shipping_address_line2' => $checkoutData['shipping_address_line2'] ?? null,
                    'shipping_city' => $checkoutData['shipping_city'] ?? null,
                    'shipping_state' => $checkoutData['shipping_state'] ?? null,
                    'shipping_postal_code' => $checkoutData['shipping_postal_code'] ?? null,
                    'shipping_country' => $checkoutData['shipping_country'] ?? null,
                    'requires_shipping' => $this->cartService->requiresShipping(),
                ]);

                foreach ($this->cartService->getItems() as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                    ]);
                }

                return $order;
            });

            $order->load('items.product');

            // Store order ID in session for return handling
            session(['pending_order_id' => $order->id]);
            session(['checkout_create_account' => [
                'create_account' => $checkoutData['create_account'] ?? false,
                'account_password' => $checkoutData['account_password'] ?? null,
                'shipping_name' => $checkoutData['shipping_name'] ?? null,
                'email' => $checkoutData['email'],
            ]]);

            // Generate Payfast payment data
            $paymentData = $this->payfastService->generatePaymentData(
                $order,
                route('checkout.payfast.return'),
                route('checkout.payfast.cancel'),
                route('checkout.payfast.notify')
            );

            $payfastUrl = $this->payfastService->getPayfastUrl();

            // Return view that auto-submits form to Payfast
            return view('checkout.payfast-redirect', compact('paymentData', 'payfastUrl'));

        } catch (\Exception $e) {
            Log::error('Payfast payment initiation failed', ['error' => $e->getMessage()]);
            return redirect()->route('checkout.payment')->with('error', 'Failed to initiate payment. Please try again.');
        }
    }

    /**
     * Handle return from Payfast after payment.
     */
    public function payfastReturn(Request $request)
    {
        $pendingOrderId = session('pending_order_id');

        if (!$pendingOrderId) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        $order = Order::find($pendingOrderId);

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        // The ITN will confirm payment, but we can show a "processing" page
        // or check if ITN already processed it
        if ($order->payment_status === 'paid') {
            session()->forget(['checkout_data', 'pending_order_id', 'checkout_create_account']);
            return redirect()->route('checkout.success', $order);
        }

        // Payment is still pending ITN confirmation
        return view('checkout.payfast-pending', compact('order'));
    }

    /**
     * Handle Payfast cancel.
     */
    public function payfastCancel(Request $request)
    {
        $pendingOrderId = session('pending_order_id');

        if ($pendingOrderId) {
            Order::where('id', $pendingOrderId)
                ->where('payment_status', 'pending')
                ->update(['status' => 'cancelled']);
            session()->forget(['pending_order_id', 'checkout_create_account']);
        }

        return view('checkout.cancel');
    }

    /**
     * Handle Payfast ITN (Instant Transaction Notification).
     */
    public function payfastNotify(Request $request)
    {
        Log::info('Payfast ITN received', $request->all());

        $data = $request->all();

        // Validate ITN
        if (!$this->payfastService->validateItn($data, $request->ip())) {
            Log::warning('Payfast ITN validation failed');
            return response('ITN validation failed', 400);
        }

        $orderId = $data['m_payment_id'] ?? null;

        if (!$orderId) {
            Log::warning('Payfast ITN: No order ID');
            return response('No order ID', 400);
        }

        $order = Order::find($orderId);

        if (!$order) {
            Log::warning('Payfast ITN: Order not found', ['order_id' => $orderId]);
            return response('Order not found', 404);
        }

        // Verify amount
        $payfastAmount = (float) $data['amount_gross'];
        $orderAmount = (float) $order->total;

        if (abs($payfastAmount - $orderAmount) > 0.01) {
            Log::warning('Payfast ITN: Amount mismatch', [
                'order_id' => $orderId,
                'expected' => $orderAmount,
                'received' => $payfastAmount,
            ]);
            return response('Amount mismatch', 400);
        }

        // Handle account creation if requested
        $accountData = session('checkout_create_account');
        $userId = $order->user_id;

        if (!$userId && !empty($accountData['create_account']) && !empty($accountData['account_password'])) {
            $email = $accountData['email'] ?? $order->shipping_email;

            if (!User::where('email', $email)->exists()) {
                $user = User::create([
                    'name' => $accountData['shipping_name'] ?? 'Customer',
                    'email' => $email,
                    'password' => Hash::make($accountData['account_password']),
                    'email_verified_at' => now(),
                ]);
                $userId = $user->id;
            }
        }

        // Update order
        $order->update([
            'user_id' => $userId,
            'payment_status' => 'paid',
            'payfast_payment_id' => $data['pf_payment_id'] ?? null,
            'paid_at' => now(),
            'status' => 'processing',
        ]);

        // Decrement stock
        foreach ($order->items as $item) {
            Product::where('id', $item->product_id)
                ->decrement('stock', $item->quantity);
        }

        // Clear cart (this won't work for ITN as it's a server-to-server call)
        // Cart will be cleared when user returns

        Log::info('Payfast ITN: Order payment confirmed', ['order_id' => $orderId]);

        return response('OK', 200);
    }
}
