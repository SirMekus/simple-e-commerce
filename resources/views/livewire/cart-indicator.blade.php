<div class="relative inline-block">
    <a href="{{ route('cart.index') }}" class="hover:text-blue-500 transition flex items-center gap-1">
        Cart
        @if($count > 0)
            <span class="ml-1 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-500 rounded-full">
                {{ $count }}
            </span>
        @endif
    </a>
</div>
