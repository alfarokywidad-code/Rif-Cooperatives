
<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6]">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">

            {{-- Page Header --}}
            <section class="relative mb-8 overflow-hidden rounded-[28px] bg-[#123B4A] px-6 py-8 shadow-lg sm:px-9 sm:py-10">
                <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
                <div class="pointer-events-none absolute -bottom-24 right-36 h-48 w-48 rounded-full bg-[#168C91]/20 blur-2xl"></div>

                <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#A8DCD3]">
                            Cooperative workspace
                        </p>

                        <h1 class="mt-3 font-serif text-3xl font-bold text-white sm:text-4xl">
                            Order Management
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-6 text-white/70 sm:text-base">
                            Manage customer orders, follow their progress and keep your cooperative's sales organized.
                        </p>
                    </div>

                    <a href="{{ route('dashboard') }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to dashboard
                    </a>
                </div>
            </section>

            {{-- Orders Overview --}}
            <section class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-[#68797B]">
                                Total Orders
                            </p>
                            <p class="mt-2 text-3xl font-bold text-[#123B4A] tabular-nums">
                                {{ $orders->total() }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#A8DCD3]/40 text-[#168C91]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-[#68797B]">
                                Orders on this page
                            </p>
                            <p class="mt-2 text-3xl font-bold text-[#123B4A] tabular-nums">
                                {{ $orders->count() }}
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D6B98C]/25 text-[#987747]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Orders List --}}
            <section>
                <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                    <div>
                        <h2 class="text-xl font-bold text-[#123B4A]">
                            Received Orders
                        </h2>
                        <p class="mt-1 text-sm text-[#68797B]">
                            Review and manage orders placed by your customers.
                        </p>
                    </div>

                    <p class="text-xs font-medium text-[#68797B]">
                        Showing {{ $orders->count() }} of {{ $orders->total() }} orders
                    </p>
                </div>

                @if ($orders->isEmpty())
                    <div class="rounded-[24px] border border-dashed border-[#D6B98C] bg-white px-6 py-16 text-center shadow-sm">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#A8DCD3]/30 text-[#168C91]">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-bold text-[#123B4A]">
                            No orders yet
                        </h3>

                        <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-[#68797B]">
                            When customers place orders from your cooperative, they will appear here.
                        </p>

                        <a href="{{ route('dashboard') }}"
                           class="mt-6 inline-flex items-center justify-center rounded-xl bg-[#123B4A] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#168C91]">
                            Return to dashboard
                        </a>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($orders as $order)
                            <article class="overflow-hidden rounded-[22px] border border-[#E2E9E6] bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">

                                <div class="p-5 sm:p-6">
                                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                                        {{-- Order Information --}}
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-3">
                                                <h3 class="text-base font-bold text-[#123B4A] sm:text-lg">
                                                    {{ $order->reference }}
                                                </h3>

                                                @php
                                                    $statusStyles = [
                                                        'pending' => 'bg-[#FFF3D6] text-[#936B20]',
                                                        'confirmed' => 'bg-[#DCEAF7] text-[#315F91]',
                                                        'preparing' => 'bg-[#EDE5F7] text-[#70519A]',
                                                        'shipped' => 'bg-[#DDF0F2] text-[#28727A]',
                                                        'delivered' => 'bg-[#DDF1E5] text-[#39764F]',
                                                        'cancelled' => 'bg-[#FCE5E1] text-[#AD5145]',
                                                    ];

                                                    $status = strtolower($order->status);
                                                @endphp

                                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusStyles[$status] ?? 'bg-gray-100 text-gray-600' }}">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </div>

                                            <div class="mt-3 flex flex-col gap-2 text-sm text-[#68797B] sm:flex-row sm:flex-wrap sm:gap-x-5">
                                                <span class="inline-flex items-center gap-2">
                                                    <svg class="h-4 w-4 text-[#168C91]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0zm2 4a4 4 0 014 4v2"/>
                                                    </svg>
                                                    {{ $order->user->name ?? 'Customer' }}
                                                </span>

                                                <span class="inline-flex items-center gap-2">
                                                    <svg class="h-4 w-4 text-[#168C91]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                                    </svg>
                                                    {{ $order->created_at->format('d/m/Y') }}
                                                </span>
                                            </div>
                                        </div>

                                        {{-- Order Total --}}
                                        <div class="flex items-center justify-between gap-4 border-t border-[#E2E9E6] pt-4 sm:justify-start lg:border-l lg:border-t-0 lg:pl-6 lg:pt-0">
                                            <div>
                                                <p class="text-xs font-medium text-[#68797B]">
                                                    Order Total
                                                </p>
                                                <p class="mt-1 text-xl font-bold text-[#123B4A] tabular-nums">
                                                    {{ number_format((float) $order->total, 2) }}
                                                    <span class="text-sm font-semibold text-[#168C91]">DH</span>
                                                </p>
                                            </div>

                                            <a href="{{ route('cooperative.orders.show', $order) }}"
                                               class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#123B4A] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#168C91]">
                                                View details
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="h-1 w-full bg-gradient-to-r from-[#123B4A] via-[#168C91] to-[#A8DCD3]"></div>
                            </article>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    @if ($orders->hasPages())
                        <div class="mt-8 rounded-2xl border border-[#E2E9E6] bg-white px-4 py-4 shadow-sm">
                            {{ $orders->links() }}
                        </div>
                    @endif
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
