<div>
    <h1 class="text-2xl font-bold mb-6">Your Cart</h1>

    <x-notification/>

    @if (!$cart || $cart->items->isEmpty())
        <p class="text-gray-600">Your cart is empty.</p>
    
    @else
    <div class="bg-white rounded shadow divide-y">
        @foreach ($cart->items as $item)
            <div class="flex items-center justify-between p-4">
                <div>
                    <h2 class="font-semibold">
                        {{ $item->product->name }}
                    </h2>

                    <p class="text-sm text-gray-600">
                        {{ $item->product->price_formatted }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <button wire:click="decrement({{ $item->id }})"
                        class="w-8 h-8 flex items-center justify-center border rounded hover:bg-gray-100">
                        −
                    </button>

                    <span class="w-6 text-center">
                        {{ $item->quantity }}
                    </span>

                    <button wire:click="increment({{ $item->id }})"
                        class="w-8 h-8 flex items-center justify-center border rounded hover:bg-gray-100">
                        +
                    </button>

                    <button wire:click="removeItem({{ $item->id }})" class="ml-4 text-red-600 hover:underline">
                        Remove
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 text-right">
        <p class="text-lg font-semibold">
            Total:
            {{ $cart->total }}
        </p>

        <button wire:click="checkout"
        wire:loading.attr="disabled" class="mt-4 bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Checkout
        </button>
    </div>
    @endif
</div>
