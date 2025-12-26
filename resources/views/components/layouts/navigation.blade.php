<nav x-data="{ open: false }" class="relative bg-white dark:bg-zinc-900 shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">
        <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">
            {{ config('app.name') }}
        </div>

        <!-- Desktop Links -->
        <x-desktop-menu />

        <!-- Mobile menu toggle -->
        <button @click="open = !open" class="md:hidden p-2 rounded-md hover:bg-zinc-100 dark:hover:bg-zinc-700 transition">
            <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-700 dark:text-zinc-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-700 dark:text-zinc-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Mobile Menu -->
    <x-mobile-menu />
</nav>
