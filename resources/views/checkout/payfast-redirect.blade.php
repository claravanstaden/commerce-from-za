<x-app-layout>
    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-center">
                    <svg class="animate-spin h-12 w-12 mx-auto text-indigo-600 mb-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <h2 class="text-xl font-semibold text-gray-900 mb-2">Redirecting to Payfast...</h2>
                    <p class="text-gray-600 mb-4">Please wait while we redirect you to complete your payment.</p>
                    <p class="text-sm text-gray-500">If you are not redirected automatically, click the button below.</p>

                    <form id="payfast-form" action="{{ $payfastUrl }}" method="POST" class="mt-4">
                        @foreach($paymentData as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Continue to Payfast
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Auto-submit the form after a short delay
        setTimeout(function() {
            document.getElementById('payfast-form').submit();
        }, 1000);
    </script>
    @endpush
</x-app-layout>
