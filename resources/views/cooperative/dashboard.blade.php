
<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#168C91]">
                    Cooperative workspace
                </p>

                <h1 class="mt-2 text-3xl font-bold text-[#123B4A]">
                    {{ $cooperative->name }}
                </h1>

                <p class="mt-2 text-gray-600">
                    Manage your products, orders and sales.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('cooperative.orders.index') }}"
                       class="inline-flex items-center rounded-xl bg-[#123B4A] px-5 py-3 font-semibold text-white transition hover:bg-[#168C91]">
                        Manage Orders
                    </a>

                    <a href="{{ route('cooperative.products.index') }}"
                       class="inline-flex items-center rounded-xl border border-[#168C91] bg-white px-5 py-3 font-semibold text-[#123B4A] transition hover:bg-[#A8DCD3]">
                        Manage Products
                    </a>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-[#DCE8E5]">
                    <p class="text-sm text-gray-500">Total products</p>
                    <p class="mt-3 text-3xl font-bold text-[#123B4A]">
                        {{ $productsCount }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-[#DCE8E5]">
                    <p class="text-sm text-gray-500">Total orders</p>
                    <p class="mt-3 text-3xl font-bold text-[#123B4A]">
                        {{ $ordersCount }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-[#DCE8E5]">
                    <p class="text-sm text-gray-500">Low stock products</p>
                    <p class="mt-3 text-3xl font-bold {{ $lowStockCount > 0 ? 'text-[#D77B61]' : 'text-[#123B4A]' }}">
                        {{ $lowStockCount }}
                    </p>
                </div>

                <div class="rounded-2xl bg-[#123B4A] p-6 text-white shadow-sm">
                    <p class="text-sm text-[#A8DCD3]">Delivered sales</p>
                    <p class="mt-3 text-3xl font-bold">
                        {{ number_format($sales, 2) }}
                    </p>
                    <p class="mt-1 text-xs text-[#A8DCD3]">MAD</p>
                </div>

            </div>

            <div class="mt-10 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-[#DCE8E5]">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold text-[#123B4A]">Recent orders</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Latest orders received by your cooperative
                        </p>
                    </div>

                    <a href="{{ route('cooperative.orders.index') }}"
                       class="text-sm font-semibold text-[#168C91] hover:underline">
                        View all orders →
                    </a>
                </div>

                @forelse ($orders as $order)
                    <div class="flex flex-col gap-3 border-t border-gray-100 py-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-[#123B4A]">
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
                            <span class="rounded-full bg-[#A8DCD3]/40 px-3 py-1 text-xs font-semibold capitalize text-[#123B4A]">
                                {{ $order->status }}
                            </span>
                            <span class="font-bold text-[#123B4A]">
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

            <div class="mt-8 rounded-2xl border border-[#A8DCD3] bg-[#A8DCD3]/30 p-6">
                <h2 class="font-bold text-[#123B4A]">Inventory reminder</h2>
                <p class="mt-2 text-sm text-[#123B4A]">
                    Products with fewer than 5 units in stock are considered low stock.
                    Check your inventory regularly.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
