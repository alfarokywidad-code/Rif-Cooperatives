<x-app-layout>
    <div class="min-h-screen bg-[#f8f7f2] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-700">
                    Your account
                </p>
                <h1 class="mt-2 text-3xl font-bold text-gray-900">
                    Welcome back, {{ auth()->user()->name }}
                </h1>
                <p class="mt-2 text-gray-500">
                    Discover authentic products and follow your orders.
                </p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                    <p class="text-sm text-gray-500">Total orders</p>
                    <p class="mt-3 text-3xl font-bold text-gray-900">
                        {{ $ordersCount }}
                    </p>
                </div>

                <div class="rounded-2xl bg-emerald-900 p-6 text-white shadow-sm">
                    <p class="text-sm text-emerald-100">Your shopping destination</p>
                    <h2 class="mt-3 text-2xl font-semibold">Discover the Rif</h2>
                    <a href="{{ route('products.index') }}"
                       class="mt-4 inline-block rounded-full bg-white px-5 py-2 text-sm font-semibold text-emerald-900 hover:bg-emerald-50">
                        Explore products
                    </a>
                </div>
            </div>

            <div class="mt-10 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Recent orders</h2>
                        <p class="mt-1 text-sm text-gray-500">Your latest purchases</p>
                    </div>
                </div>

                @forelse ($orders as $order)
                    <div class="flex flex-col gap-3 border-t border-gray-100 py-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-gray-900">
                                {{ $order->reference }}
                            </p>
                            <p class="mt-1 text-sm text-gray-500">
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
                    <div class="py-12 text-center">
                        <p class="text-lg font-semibold text-gray-800">No orders yet</p>
                        <p class="mt-2 text-sm text-gray-500">
                            Your next discovery from the Rif is waiting.
                        </p>
                        <a href="{{ route('products.index') }}"
                           class="mt-5 inline-block rounded-full bg-emerald-900 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-800">
                            Start exploring
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
