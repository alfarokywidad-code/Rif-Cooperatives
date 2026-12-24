<x-app-layout>
    <div class="min-h-screen bg-[#f8f7f2] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-700">
                    Cooperative workspace
                </p>
                <h1 class="mt-2 text-3xl font-bold text-gray-900">
                    {{ $cooperative->name }}
                </h1>
                <p class="mt-2 text-gray-500">
                    Manage your products, orders and sales.
                </p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <p class="text-sm text-gray-500">Total products</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $productsCount }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <p class="text-sm text-gray-500">Total orders</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $ordersCount }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <p class="text-sm text-gray-500">Low stock products</p>
                    <p class="mt-3 text-3xl font-bold {{ $lowStockCount > 0 ? 'text-amber-600' : 'text-gray-900' }}">
                        {{ $lowStockCount }}
                    </p>
                </div>

                <div class="rounded-2xl bg-emerald-900 p-6 text-white shadow-sm">
                    <p class="text-sm text-emerald-100">Delivered sales</p>
                    <p class="mt-3 text-3xl font-bold">
                        {{ number_format($sales, 2) }}
                    </p>
                    <p class="mt-1 text-xs text-emerald-100">MAD</p>
                </div>

            </div>

            <div class="mt-10 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <h2 class="text-xl font-bold text-gray-900">Recent orders</h2>
                <p class="mt-1 text-sm text-gray-500">Latest orders received by your cooperative</p>

                @forelse ($orders as $order)
                    <div class="flex flex-col gap-3 border-t border-gray-100 py-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-gray-900">
                                {{ $order->reference }}
                            </p>
                            <p class="mt-1 text-sm text-gray-500">
                                Customer: {{ $order->user->name ?? 'Customer' }}
                            </p>
                            <p class="mt-1 text-xs text-gray-400">
                                {{ $order->created_at->format('d M Y') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-4">
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold capitalize text-emerald-800">
                                {{ $order->status }}
                            </span>
                            <span class="font-bold text-gray-900">
                                {{ number_format($order->total, 2) }} MAD
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="border-t border-gray-100 py-10 text-center text-sm text-gray-500">
                        No orders received yet.
                    </p>
                @endforelse
            </div>

            <div class="mt-8 rounded-2xl border border-emerald-100 bg-emerald-50 p-6">
                <h2 class="font-bold text-emerald-950">Inventory reminder</h2>
                <p class="mt-2 text-sm text-emerald-800">
                    Products with fewer than 5 units in stock are considered low stock.
                    Check your inventory regularly.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
