<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     * Admins see all orders, customers see only their own.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->is_admin;

        if ($isAdmin) {
            $orders = Order::with(['items.product', 'user'])
                ->latest()
                ->paginate(10);
        } else {
            $orders = $user->orders()
                ->with('items.product')
                ->latest()
                ->paginate(10);
        }

        return view('orders.index', compact('orders', 'isAdmin'));
    }

    /**
     * Display the specified order.
     */
    public function show(Request $request, Order $order)
    {
        $user = $request->user();

        // Admins can view any order, customers only their own
        if (!$user->is_admin && $order->user_id !== $user->id) {
            abort(403);
        }

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    /**
     * Update order status (admin only).
     */
    public function updateStatus(Request $request, Order $order)
    {
        $user = $request->user();

        if (!$user->is_admin) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->route('orders.show', $order)->with('success', 'Order status updated to ' . ucfirst($request->status));
    }
}
