<x-layouts.app>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-zinc-900 dark:text-white">
                My Orders
            </h1>
        </div>

        <div class="overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-900">
            <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                <thead class="bg-zinc-50 dark:bg-zinc-800">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">
                            Order #
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">
                            Items
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">
                            Total
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-zinc-500 uppercase">
                            Date
                        </th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse ($orders as $order)
                    @php
                        // $statusClass = $status === 'info' ? 'bg-blue-100 text-blue-800' : $status === 'primary' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                        $className = match($order->status) {
                            \App\Enums\OrderStatus::PENDING_PAYMENT => 'bg-blue-100 text-blue-800',
                            \App\Enums\OrderStatus::CONFIRMED_PAYMENT => 'bg-green-100 text-green-800',
                            \App\Enums\OrderStatus::COMPLETED => 'bg-green-100 text-green-800',
                            \App\Enums\OrderStatus::CANCELLED => 'bg-red-100 text-red-800',
                            default => 'bg-gray-100 text-gray-800',
                        };
                    @endphp
                        <tr>
                            <td class="px-6 py-4 font-medium text-zinc-900 dark:text-white">
                                #{{ $order->code }}
                            </td>

                            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-300">
                                {{ $order->items_count }}
                            </td>

                            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-300">
                                ₦{{ number_format($order->total, 2) }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full {{ $className }} px-3 py-1 text-xs font-medium">
                                    {{ $order->status->getDescription() }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-300">
                                {{ $order->created_at->toFormattedDateString() }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <a
                                    href="{{ route('orders.show', $order) }}"
                                    class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 text-sm font-medium"
                                >
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-zinc-500">
                                You have not placed any orders yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $orders->links() }}
        </div>

    </div>
</x-layouts.app>
