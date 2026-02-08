<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-center">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-6">
                        <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>

                    <h1 class="text-2xl font-bold text-gray-900 mb-2">Thank you for your order!</h1>
                    <p class="text-gray-600 mb-6">Your order has been confirmed and is being processed.</p>

                    <div class="bg-gray-50 rounded-lg p-6 text-left mb-6">
                        <div class="flex justify-between mb-4">
                            <span class="text-gray-600">Order Number:</span>
                            <span class="font-medium text-gray-900">#{{ $order->id }}</span>
                        </div>
                        <div class="flex justify-between mb-4">
                            <span class="text-gray-600">Date:</span>
                            <span class="font-medium text-gray-900">{{ $order->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex justify-between mb-4">
                            <span class="text-gray-600">Email:</span>
                            <span class="font-medium text-gray-900">{{ $order->shipping_email }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total:</span>
                            <span class="font-bold text-gray-900">${{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>

                    <h2 class="text-lg font-medium text-gray-900 mb-4 text-left">Order Items</h2>
                    <div class="border rounded-lg divide-y mb-6">
                        @foreach($order->items as $item)
                            <div class="p-4 flex justify-between items-center">
                                <div class="text-left">
                                    <p class="font-medium text-gray-900">{{ $item->product->name }}</p>
                                    <p class="text-sm text-gray-500">Qty: {{ $item->quantity }} x ${{ number_format($item->price, 2) }}</p>
                                </div>
                                <p class="font-medium text-gray-900">${{ number_format($item->subtotal, 2) }}</p>
                            </div>
                        @endforeach
                    </div>

                    @if($order->requires_shipping)
                        <div class="bg-gray-50 rounded-lg p-6 text-left mb-6">
                            <h3 class="font-medium text-gray-900 mb-2">Shipping Address</h3>
                            <p class="text-gray-600">
                                {{ $order->shipping_name }}<br>
                                {{ $order->shipping_address_line1 }}<br>
                                @if($order->shipping_address_line2)
                                    {{ $order->shipping_address_line2 }}<br>
                                @endif
                                {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}<br>
                                {{ $order->shipping_country }}
                            </p>
                        </div>
                    @endif

                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        @auth
                            <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                View Order Details
                            </a>
                        @endauth
                        <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
