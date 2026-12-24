
<x-app-layout>
    <div class="min-h-screen bg-[#f8f7f2] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-700">
                    Administration
                </p>
                <h1 class="mt-2 text-3xl font-bold text-gray-900">
                    Admin Dashboard
                </h1>
                <p class="mt-2 text-gray-500">
                    Monitor the marketplace and cooperative activity.
                </p>
            </div>

            {{-- Dashboard Statistics --}}
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <p class="text-sm text-gray-500">Total orders</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $ordersCount }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <p class="text-sm text-gray-500">Cooperatives</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $cooperativesCount }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <p class="text-sm text-gray-500">Pending approvals</p>
                    <p class="mt-3 text-3xl font-bold text-amber-600">
                        {{ $pendingCooperativesCount }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <p class="text-sm text-gray-500">Total products</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $productsCount }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <p class="text-sm text-gray-500">Delivered sales</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ number_format($sales, 2) }} MAD
                    </p>
                </div>

                <div class="rounded-2xl bg-emerald-900 p-6 text-white shadow-sm">
                    <p class="text-sm text-emerald-100">Platform commission</p>
                    <p class="mt-3 text-3xl font-bold">
                        {{ number_format($commission, 2) }} MAD
                    </p>
                    <p class="mt-1 text-xs text-emerald-100">
                        10% of delivered order subtotals
                    </p>
                </div>

            </div>

            {{-- Cooperative Approval Link --}}
            <div class="mt-8 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">
                            Cooperative applications
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Review and approve cooperatives before they start selling.
                        </p>
                    </div>

                    <a href="{{ route('admin.cooperatives.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800">
                        Review applications
                        <span>→</span>
                    </a>
                </div>
            </div>

            {{-- Recent Orders --}}
            <div class="mt-10 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <div class="mb-5">
                    <h2 class="text-xl font-bold text-gray-900">Recent orders</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Latest marketplace orders
                    </p>
                </div>

                @forelse ($orders as $order)
                    <div class="flex flex-col gap-3 border-t border-gray-100 py-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-gray-900">
                                {{ $order->reference }}
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $order->user->name ?? 'Customer' }}
                                ·
                                {{ $order->cooperative->name ?? 'Cooperative' }}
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
                        No orders have been placed yet.
                    </p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>

