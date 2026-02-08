<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Payment Section -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h1 class="text-2xl font-bold text-gray-900 mb-6">Payment</h1>

                            @if(session('error'))
                                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <div id="payment-message" class="hidden mb-4 p-4 bg-red-100 text-red-700 rounded-lg"></div>

                            <div id="loading" class="hidden text-center py-8">
                                <svg class="animate-spin h-8 w-8 mx-auto text-indigo-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <p class="mt-2 text-gray-600">Processing payment...</p>
                            </div>

                            <!-- Payment Method Selection -->
                            <div id="payment-methods" class="space-y-4">
                                <p class="text-sm font-medium text-gray-700 mb-3">Select payment method:</p>

                                <!-- PayPal Option -->
                                <div class="border rounded-lg p-4 hover:border-indigo-500 transition-colors">
                                    <div class="flex items-center justify-between mb-3">
                                        <div class="flex items-center">
                                            <svg class="w-8 h-8 mr-3" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.076 21.337H2.47a.641.641 0 0 1-.633-.74L4.944 3.72a.773.773 0 0 1 .763-.65h6.9c2.287 0 4.09.668 4.795 2.033.325.631.443 1.335.354 2.092-.045.382-.137.763-.275 1.139-.015.041-.03.082-.046.123a.064.064 0 0 0 .003.058c1.3 1.028 1.888 2.604 1.538 4.58-.078.44-.2.87-.364 1.282-.565 1.416-1.582 2.457-2.906 2.987-.87.348-1.852.512-2.951.512H9.79a.773.773 0 0 0-.763.65l-.634 4.013-.317 2.01a.641.641 0 0 1-.633.54l-.367-.002z" fill="#253B80"/>
                                                <path d="M19.536 8.513c-.015.041-.03.082-.046.123a.064.064 0 0 0 .003.058c1.3 1.028 1.888 2.604 1.538 4.58-.078.44-.2.87-.364 1.282-.565 1.416-1.582 2.457-2.906 2.987-.87.348-1.852.512-2.951.512H11.79a.773.773 0 0 0-.763.65l-.634 4.013-.317 2.01a.641.641 0 0 1-.633.54h3.98a.641.641 0 0 0 .633-.54l.026-.167.5-3.172.032-.174a.641.641 0 0 1 .633-.54h.398c2.582 0 4.603-1.048 5.194-4.079.247-1.265.12-2.32-.535-3.063a2.55 2.55 0 0 0-.768-.52z" fill="#179BD7"/>
                                                <path d="M18.028 8.31a5.566 5.566 0 0 0-.69-.152 8.888 8.888 0 0 0-1.413-.103h-4.28a.64.64 0 0 0-.633.54l-.91 5.77-.026.167a.773.773 0 0 1 .762-.65h1.59c3.117 0 5.556-1.266 6.27-4.926.02-.109.038-.214.054-.318a3.32 3.32 0 0 0-.724-.328z" fill="#222D65"/>
                                            </svg>
                                            <span class="font-medium text-gray-900">PayPal</span>
                                        </div>
                                        <span class="text-sm text-gray-500">Pay with PayPal or card</span>
                                    </div>
                                    <div id="paypal-button-container"></div>
                                </div>

                                <!-- Payfast Option -->
                                <div class="border rounded-lg p-4 hover:border-indigo-500 transition-colors">
                                    <form action="{{ route('checkout.payfast.pay') }}" method="POST">
                                        @csrf
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="flex items-center">
                                                <svg class="w-8 h-8 mr-3" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <rect width="24" height="24" rx="4" fill="#00457C"/>
                                                    <text x="12" y="16" text-anchor="middle" fill="white" font-size="8" font-weight="bold">PF</text>
                                                </svg>
                                                <span class="font-medium text-gray-900">Payfast</span>
                                            </div>
                                            <span class="text-sm text-gray-500">South African payments</span>
                                        </div>
                                        <button type="submit" class="w-full bg-blue-900 hover:bg-blue-800 text-white font-semibold py-3 px-4 rounded-lg transition-colors">
                                            Pay with Payfast
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="mt-6 text-center">
                                <a href="{{ route('checkout.index') }}" class="text-sm text-gray-500 hover:text-gray-700">
                                    &larr; Back to checkout
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg sticky top-6">
                        <div class="p-6">
                            <h2 class="text-lg font-medium text-gray-900 mb-4">Order Summary</h2>

                            <div class="space-y-4">
                                @foreach($items as $item)
                                    <div class="flex justify-between">
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-900">{{ $item['name'] }}</p>
                                            <p class="text-sm text-gray-500">Qty: {{ $item['quantity'] }}</p>
                                        </div>
                                        <p class="text-sm text-gray-900">${{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <div class="border-t mt-4 pt-4">
                                <div class="flex justify-between text-lg font-bold">
                                    <span>Total</span>
                                    <span>${{ number_format($total, 2) }}</span>
                                </div>
                            </div>

                            @if($requiresShipping)
                                <div class="border-t mt-4 pt-4">
                                    <h3 class="text-sm font-medium text-gray-900 mb-2">Shipping to:</h3>
                                    <p class="text-sm text-gray-600">
                                        {{ $checkoutData['shipping_name'] }}<br>
                                        {{ $checkoutData['shipping_address_line1'] }}<br>
                                        @if(!empty($checkoutData['shipping_address_line2']))
                                            {{ $checkoutData['shipping_address_line2'] }}<br>
                                        @endif
                                        {{ $checkoutData['shipping_city'] }}, {{ $checkoutData['shipping_state'] }} {{ $checkoutData['shipping_postal_code'] }}<br>
                                        {{ $checkoutData['shipping_country'] }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://www.paypal.com/sdk/js?client-id={{ $paypalClientId }}&currency={{ $paypalCurrency }}"></script>
    <script>
        const paymentMessage = document.getElementById('payment-message');
        const loading = document.getElementById('loading');
        const paymentMethods = document.getElementById('payment-methods');
        const buttonContainer = document.getElementById('paypal-button-container');

        function showError(message) {
            paymentMessage.textContent = message;
            paymentMessage.classList.remove('hidden');
            loading.classList.add('hidden');
            paymentMethods.classList.remove('hidden');
        }

        paypal.Buttons({
            style: {
                layout: 'vertical',
                color: 'blue',
                shape: 'rect',
                label: 'paypal'
            },

            createOrder: async function() {
                loading.classList.remove('hidden');
                paymentMethods.classList.add('hidden');
                paymentMessage.classList.add('hidden');

                try {
                    const response = await fetch('{{ route('checkout.paypal.create') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    });

                    const data = await response.json();

                    if (data.error) {
                        showError(data.error);
                        throw new Error(data.error);
                    }

                    loading.classList.add('hidden');
                    paymentMethods.classList.remove('hidden');

                    return data.paypal_order_id;
                } catch (error) {
                    showError('Failed to create order. Please try again.');
                    throw error;
                }
            },

            onApprove: async function(data) {
                loading.classList.remove('hidden');
                paymentMethods.classList.add('hidden');

                try {
                    const response = await fetch('{{ route('checkout.paypal.capture') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            paypal_order_id: data.orderID
                        })
                    });

                    const result = await response.json();

                    if (result.success) {
                        window.location.href = result.redirect_url;
                    } else {
                        showError(result.error || 'Payment failed. Please try again.');
                    }
                } catch (error) {
                    showError('Failed to process payment. Please try again.');
                }
            },

            onCancel: function() {
                window.location.href = '{{ route('checkout.cancel') }}';
            },

            onError: function(err) {
                console.error('PayPal error:', err);
                showError('An error occurred with PayPal. Please try again.');
            }
        }).render('#paypal-button-container');
    </script>
    @endpush
</x-app-layout>
