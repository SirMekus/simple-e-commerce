<x-layouts.shop>

    <!-- Hero Section -->
    <header class="relative bg-indigo-600 dark:bg-indigo-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
            <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">
                Welcome to My {{config('app.name')}}
            </h1>
            <p class="text-lg sm:text-xl text-indigo-100 mb-8">
                Explore our collection of hobby products. Simple, fun, and easy to order.
            </p>
            <a href="{{ route('products.index') }}" class="inline-block bg-white text-indigo-600 font-semibold px-6 py-3 rounded-lg shadow hover:bg-indigo-50 transition">
                Visit Store
            </a>
        </div>
    </header>

    <!-- Features Section -->
    <section class="py-16 bg-white dark:bg-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12">Why Shop With Us?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="p-6 bg-zinc-50 dark:bg-zinc-900 rounded-lg shadow">
                    <svg class="mx-auto h-12 w-12 mb-4 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <h3 class="text-xl font-semibold mb-2">Easy Checkout</h3>
                    <p class="text-zinc-600 dark:text-zinc-300">Add products to cart and complete your order in a few clicks.</p>
                </div>
                <div class="p-6 bg-zinc-50 dark:bg-zinc-900 rounded-lg shadow">
                    <svg class="mx-auto h-12 w-12 mb-4 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h4l3 10h8l3-16H7" />
                    </svg>
                    <h3 class="text-xl font-semibold mb-2">Fast Delivery</h3>
                    <p class="text-zinc-600 dark:text-zinc-300">We process your orders quickly so you get your items fast.</p>
                </div>
                <div class="p-6 bg-zinc-50 dark:bg-zinc-900 rounded-lg shadow">
                    <svg class="mx-auto h-12 w-12 mb-4 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2-1.343-2-3-2z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14c-4 0-6 2-6 4v2h12v-2c0-2-2-4-6-4z" />
                    </svg>
                    <h3 class="text-xl font-semibold mb-2">Support</h3>
                    <p class="text-zinc-600 dark:text-zinc-300">We’re here to help you with any questions or concerns.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-8 bg-zinc-50 dark:bg-zinc-900 text-center text-zinc-500 dark:text-zinc-400">
        &copy; {{ date('Y') }} {{config('app.name')}}. All rights reserved.
    </footer>

</x-layouts.shop>
