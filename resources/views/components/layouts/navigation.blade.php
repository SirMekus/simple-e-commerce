<nav class="flex items-center justify-between px-6 py-5 max-w-7xl mx-auto">
    <div class="text-2xl font-bold text-blue-500">{{ config('app.name') }}</div>
    <div class="hidden md:flex items-center gap-8 text-sm">
        <a href="{{ route('products.index') }}" class="hover:text-blue-400 goto">Products</a>
        <a href="{{ route('cart.index') }}" class="hover:text-blue-400 goto">Carts</a>
    </div>
    <div class="flex items-center gap-3">
        <a href="{{route('dashboard')}}" 
            class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">Dashboard</a>
    </div>
</nav>