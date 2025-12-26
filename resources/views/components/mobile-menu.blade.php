<div x-show="open" @click.away="open = false" class="md:hidden bg-white dark:bg-zinc-900 shadow-md">
    <div class="px-6 pt-4 pb-6 flex flex-col gap-4">
        <a href="{{ route('products.index') }}"
            class="block text-zinc-700 dark:text-zinc-200 hover:text-blue-500 transition">Products</a>
        <livewire:cart-indicator />

        @auth
            <a href="{{ route('dashboard') }}"
                class="block px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">Dashboard</a>
        @else
            <a href="{{ route('login') }}"
                class="block px-4 py-2 rounded-lg border border-zinc-400 dark:border-zinc-600 text-zinc-700 dark:text-zinc-200 hover:border-blue-500 hover:text-blue-500 transition">Login</a>
            <a href="{{ route('register') }}"
                class="block px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">Get
                Started</a>
        @endauth
    </div>
</div>
