<div>
    <h1 class="text-2xl font-bold mb-6">Products</h1>

    <x-notification/>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($products as $product)
            <div class="bg-white rounded shadow p-4">
                <img src="{{ $product->image ?: 'https://via.placeholder.com/150' }}" alt="{{ $product->name }}"
                    class="w-full h-48 object-cover mb-4">
                <h2 class="text-lg font-semibold">{{ $product->name }}</h2>

                <p class="text-gray-600 mt-2">
                    {{ $product->price_formatted }}
                </p>

                <p class="text-sm text-gray-500">
                    Stock: {{ $product->quantity }}
                </p>

                <button wire:click="addToCart({{ $product->id }})"
                    class="mt-4 w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                    Add to Cart
                </button>
            </div>
        @endforeach
    </div>
</div>
