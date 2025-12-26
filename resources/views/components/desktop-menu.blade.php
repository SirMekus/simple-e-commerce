<div class="hidden md:flex items-center gap-8 text-sm font-medium text-zinc-700 dark:text-zinc-300">
            <a href="{{ route('products.index') }}" class="hover:text-blue-500 transition-colors duration-200">Products</a>
            <livewire:cart-indicator />
        </div>

        <!-- Auth Buttons -->
        <div class="hidden md:flex items-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold text-sm hover:bg-blue-700 transition">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg border border-zinc-400 dark:border-zinc-600 text-zinc-700 dark:text-zinc-200 hover:border-blue-500 hover:text-blue-500 transition text-sm font-medium">
                    Login
                </a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold text-sm hover:bg-blue-700 transition">
                    Get Started
                </a>
            @endauth
        </div>