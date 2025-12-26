<x-layouts.app>
    <h1 class="text-2xl font-bold mb-6">
        Order Confirmation
    </h1>

    <div class="bg-white shadow rounded p-6 mb-6">
        <p><strong>Order ID:</strong> #{{ $order->code }}</p>
        <p><strong>Date:</strong> {{ $order->created_at->toDayDateTimeString() }}</p>
        <p class="mt-2 text-lg font-semibold">
            Total: ₦{{ number_format($order->total, 2) }}
        </p>
    </div>

    <div class="bg-white shadow rounded">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b">
                    <th class="p-4">Product</th>
                    <th class="p-4">Quantity</th>
                    <th class="p-4">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr class="border-b">
                        <td class="p-4">
                            {{ $item->product->name }}
                        </td>
                        <td class="p-4">
                            {{ $item->quantity }}
                        </td>
                        <td class="p-4">
                            ₦{{ number_format($item->price, 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>
