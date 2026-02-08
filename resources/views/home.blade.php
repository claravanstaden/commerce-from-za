<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Our Products</h1>

            @if($products->isEmpty())
                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg">No products available at the moment.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($products as $product)
                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            @if($product->image)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                            <div class="p-4">
                                <span class="text-xs text-indigo-600 uppercase tracking-wide font-semibold">
                                    {{ $product->category->name }}
                                </span>
                                <h3 class="mt-1 text-lg font-semibold text-gray-900">{{ $product->name }}</h3>
                                <p class="mt-1 text-gray-500 text-sm line-clamp-2">{{ $product->description }}</p>
                                <div class="mt-4 flex items-center justify-between">
                                    <span class="text-xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                                    @if($product->stock > 0)
                                        <span class="text-sm text-green-600">In Stock</span>
                                    @else
                                        <span class="text-sm text-red-600">Out of Stock</span>
                                    @endif
                                </div>
                                @if($product->stock > 0)
                                    <form action="{{ route('cart.add') }}" method="POST" class="mt-4">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition-colors">
                                            Add to Cart
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
