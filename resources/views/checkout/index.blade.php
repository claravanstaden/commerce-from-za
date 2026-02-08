<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Checkout Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h1 class="text-2xl font-bold text-gray-900 mb-6">Checkout</h1>

                            @if(session('error'))
                                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <form action="{{ route('checkout.store') }}" method="POST">
                                @csrf

                                <!-- Contact Information -->
                                <div class="mb-8">
                                    <h2 class="text-lg font-medium text-gray-900 mb-4">Contact Information</h2>
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                        <input type="email" name="email" id="email" value="{{ old('email', $user?->email) }}" required
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @error('email')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Optional Account Creation -->
                                    @guest
                                        <div class="mt-4">
                                            <label class="flex items-center">
                                                <input type="checkbox" name="create_account" id="create-account" value="1" {{ old('create_account') ? 'checked' : '' }}
                                                    class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                                <span class="ml-2 text-sm text-gray-700">Create an account for faster checkout next time</span>
                                            </label>

                                            <div id="account-fields" class="{{ old('create_account') ? '' : 'hidden' }} mt-4 space-y-4 pl-6 border-l-2 border-indigo-200">
                                                <div>
                                                    <label for="account_password" class="block text-sm font-medium text-gray-700">Password</label>
                                                    <input type="password" name="account_password" id="account_password"
                                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                    @error('account_password')
                                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label for="account_password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                                                    <input type="password" name="account_password_confirmation" id="account_password_confirmation"
                                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                </div>
                                                <p class="text-xs text-gray-500">Minimum 8 characters</p>
                                            </div>
                                        </div>

                                        <script>
                                            document.getElementById('create-account').addEventListener('change', function() {
                                                document.getElementById('account-fields').classList.toggle('hidden', !this.checked);
                                            });
                                        </script>
                                    @endguest
                                </div>

                                <!-- Shipping Information -->
                                @if($requiresShipping)
                                    <div class="mb-8">
                                        <h2 class="text-lg font-medium text-gray-900 mb-4">Shipping Address</h2>
                                        <div class="grid grid-cols-1 gap-4">
                                            <div>
                                                <label for="shipping_name" class="block text-sm font-medium text-gray-700">Full Name</label>
                                                <input type="text" name="shipping_name" id="shipping_name" value="{{ old('shipping_name', $user?->name) }}" required
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                @error('shipping_name')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label for="shipping_phone" class="block text-sm font-medium text-gray-700">Phone (optional)</label>
                                                <input type="tel" name="shipping_phone" id="shipping_phone" value="{{ old('shipping_phone') }}"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            </div>

                                            <div>
                                                <label for="shipping_address_line1" class="block text-sm font-medium text-gray-700">Address Line 1</label>
                                                <input type="text" name="shipping_address_line1" id="shipping_address_line1" value="{{ old('shipping_address_line1') }}" required
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                @error('shipping_address_line1')
                                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div>
                                                <label for="shipping_address_line2" class="block text-sm font-medium text-gray-700">Address Line 2 (optional)</label>
                                                <input type="text" name="shipping_address_line2" id="shipping_address_line2" value="{{ old('shipping_address_line2') }}"
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            </div>

                                            <div class="grid grid-cols-2 gap-4">
                                                <div>
                                                    <label for="shipping_city" class="block text-sm font-medium text-gray-700">City</label>
                                                    <input type="text" name="shipping_city" id="shipping_city" value="{{ old('shipping_city') }}" required
                                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                    @error('shipping_city')
                                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                    @enderror
                                                </div>

                                                <div>
                                                    <label for="shipping_state" class="block text-sm font-medium text-gray-700">State / Province</label>
                                                    <input type="text" name="shipping_state" id="shipping_state" value="{{ old('shipping_state') }}" required
                                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                    @error('shipping_state')
                                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="grid grid-cols-2 gap-4">
                                                <div>
                                                    <label for="shipping_postal_code" class="block text-sm font-medium text-gray-700">Postal Code</label>
                                                    <input type="text" name="shipping_postal_code" id="shipping_postal_code" value="{{ old('shipping_postal_code') }}" required
                                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                    @error('shipping_postal_code')
                                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                    @enderror
                                                </div>

                                                <div>
                                                    <label for="shipping_country" class="block text-sm font-medium text-gray-700">Country</label>
                                                    <input type="text" name="shipping_country" id="shipping_country" value="{{ old('shipping_country', 'United States') }}" required
                                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                    @error('shipping_country')
                                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="mb-8 p-4 bg-blue-50 text-blue-700 rounded-lg">
                                        <p>Your order contains only digital products. No shipping address is required.</p>
                                    </div>
                                @endif

                                <button type="submit" class="w-full bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-indigo-700">
                                    Continue to Payment
                                </button>
                            </form>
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

                            <a href="{{ route('cart.index') }}" class="mt-4 block text-center text-sm text-indigo-600 hover:text-indigo-500">
                                Edit Cart
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
