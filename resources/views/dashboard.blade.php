
<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#168C91]">
                    Your account
                </p>

                <h1 class="mt-2 text-3xl font-bold text-[#123B4A]">
                    Welcome back, {{ auth()->user()->name }}
                </h1>

                <p class="mt-2 text-gray-600">
                    Discover authentic products and follow your orders.
                </p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-[#DCE8E5]">
                    <p class="text-sm text-gray-500">Total orders</p>
                    <p class="mt-3 text-3xl font-bold text-[#123B4A]">
                        {{ $ordersCount }}
                    </p>

                    <a href="{{ route('orders.index') }}"
                       class="mt-5 inline-flex items-center font-semibold text-[#168C91] hover:underline">
                        View my orders →
                    </a>
                </div>

                <div class="rounded-2xl bg-[#123B4A] p-6 text-white shadow-sm">
                    <p class="text-sm text-[#A8DCD3]">Your shopping destination</p>

                    <h2 class="mt-3 text-2xl font-semibold">
                        Discover the Rif
                    </h2>

                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ route('products.index') }}"
                           class="inline-block rounded-full bg-white px-5 py-2 text-sm font-semibold text-[#123B4A] transition hover:bg-[#A8DCD3]">
                            Explore products
                        </a>

                        <a href="{{ route('orders.index') }}"
                           class="inline-block rounded-full border border-white px-5 py-2 text-sm font-semibold text-white transition hover:bg-white hover:text-[#123B4A]">
                            My Orders
                        </a>
                    </div>
                </div>

            </div>

            <div class="mt-10 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-[#DCE8E5]">
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold text-[#123B4A]">Recent orders</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Your latest purchases
                        </p>
                    </div>

                    <a href="{{ route('orders.index') }}"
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
                                {{ $order->cooperative->name ?? 'Cooperative' }}
                            </p>

                            <p class="mt-1 text-xs text-gray-400">
                                {{ $order->created_at->format('d M Y') }}
                            </p>

                            <a href="{{ route('orders.show', $order) }}"
                               class="mt-2 inline-block text-sm font-semibold text-[#168C91] hover:underline">
                                Order details →
                            </a>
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
                    <div class="py-12 text-center">
                        <p class="text-lg font-semibold text-[#123B4A]">
                            No orders yet
                        </p>

                        <p class="mt-2 text-sm text-gray-500">
                            Your next discovery from the Rif is waiting.
                        </p>

                        <a href="{{ route('products.index') }}"
                           class="mt-5 inline-block rounded-full bg-[#123B4A] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#168C91]">
                            Start exploring
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
