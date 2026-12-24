<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">
            My Orders
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 py-8">
        @if (session('success'))
            <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($orders->isEmpty())
            <div class="rounded-xl bg-white p-10 text-center shadow-sm">
                <h3 class="text-lg font-bold text-gray-800">No orders yet</h3>
                <p class="mt-2 text-gray-500">Your orders will appear here.</p>
                <a href="{{ route('products.index') }}"
                   class="mt-5 inline-block rounded-lg bg-[#123B4A] px-5 py-3 text-white">
                    Explore products
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($orders as $order)
                    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                            <div>
                                <p class="font-bold text-[#123B4A]">
                                    {{ $order->reference }}
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $order->cooperative->name }}
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $order->created_at->format('d/m/Y') }}
                                </p>
                            </div>

                            <div>
                                <p class="font-bold text-gray-800">
                                    {{ number_format((float) $order->total, 2) }} DH
                                </p>

                                <span class="mt-2 inline-block rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-700">
                                    {{ [
                                        'pending' => 'Pending',
                                        'confirmed' => 'Confirmed',
                                        'preparing' => 'Preparing',
                                        'shipped' => 'Shipped',
                                        'delivered' => 'Delivered',
                                        'cancelled' => 'Cancelled',
                                    ][$order->status] ?? $order->status }}
                                </span>
                            </div>

                            <a href="{{ route('orders.show', $order) }}"
                               class="rounded-lg bg-[#123B4A] px-4 py-2 text-center text-sm font-semibold text-white hover:bg-[#168C91]">
                                View details
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-app-layout>