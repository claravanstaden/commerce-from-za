<x-app-layout>
    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-center">
                    <svg class="animate-spin h-12 w-12 mx-auto text-yellow-500 mb-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <h2 class="text-xl font-semibold text-gray-900 mb-2">Payment Processing</h2>
                    <p class="text-gray-600 mb-4">Your payment is being processed. This page will automatically update when confirmed.</p>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                        <p class="text-sm text-yellow-800">
                            <strong>Order #{{ $order->id }}</strong><br>
                            Total: ${{ number_format($order->total, 2) }}
                        </p>
                    </div>

                    <p class="text-sm text-gray-500 mb-4">
                        If your payment was successful, you should receive confirmation shortly.
                    </p>

                    <a href="{{ route('orders.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        View My Orders
                    </a>

                    <a href="{{ route('home') }}" class="ml-3 inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Poll for payment status
        let checkCount = 0;
        const maxChecks = 60; // Check for up to 5 minutes

        function checkPaymentStatus() {
            fetch('{{ route('orders.show', $order) }}', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                // If the order page loads and payment is complete, redirect
                if (response.ok) {
                    return response.text();
                }
                throw new Error('Order not ready');
            })
            .then(html => {
                // Check if the payment status shows as paid
                if (html.includes('payment_status_badge_class') && html.includes('bg-green-100')) {
                    window.location.href = '{{ route('checkout.success', $order) }}';
                } else if (checkCount < maxChecks) {
                    checkCount++;
                    setTimeout(checkPaymentStatus, 5000);
                }
            })
            .catch(error => {
                if (checkCount < maxChecks) {
                    checkCount++;
                    setTimeout(checkPaymentStatus, 5000);
                }
            });
        }

        // Start checking after a short delay
        setTimeout(checkPaymentStatus, 3000);
    </script>
    @endpush
</x-app-layout>
