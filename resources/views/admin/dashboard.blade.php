<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6]">
        <div class="rif-container py-8 sm:py-10 lg:py-12">
            {{-- ================================================
                1. PAGE HEADER
            ================================================= --}}
            <section
                class="relative mb-9 overflow-hidden rounded-[28px] bg-[#123B4A] px-6 py-8 shadow-xl sm:px-9 sm:py-10">
                <div
                    class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full border-[35px] border-white/[0.05]">
                </div>
                <div
                    class="pointer-events-none absolute -bottom-32 right-40 h-64 w-64 rounded-full border-[25px] border-[#168C91]/20">
                </div>

                <div class="relative z-10 flex flex-col justify-between gap-7 lg:flex-row lg:items-center">
                    <div class="max-w-2xl">
                        <div
                            class="mb-4 inline-flex items-center gap-2 rounded-full border border-[#A8DCD3]/25 bg-[#A8DCD3]/10 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.16em] text-[#A8DCD3]">
                            <span class="h-2 w-2 rounded-full bg-[#A8DCD3]"></span>
                            Administration
                        </div>

                        <h1
                            class="font-display text-3xl font-semibold tracking-tight text-white sm:text-4xl lg:text-5xl">
                            Welcome back, Admin.
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-7 text-white/65 sm:text-base">
                            Your central space to manage the Rif marketplace, support local cooperatives,
                            and monitor the platform's performance.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('admin.cooperatives.index') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-[#A8DCD3] px-5 py-3 text-sm font-semibold text-[#123B4A] shadow-lg shadow-black/10 transition hover:-translate-y-0.5 hover:bg-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 7.5v9m4.5-4.5h-9m-7.5 0h9m-4.5-4.5v9" />
                            </svg>
                            Review cooperatives
                        </a>

                        <a href="#recent-orders"
                            class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                            View activity
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </a>
                    </div>
                </div>

                <div
                    class="relative z-10 mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-white/10 pt-5 text-xs text-white/55">
                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-[#A8DCD3]" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                        </svg>
                        Platform overview
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#A8DCD3]"></span>
                        Rif Cooperatives Management
                    </span>
                </div>
            </section>


            {{-- ================================================
                2. KEY PERFORMANCE INDICATORS
            ================================================= --}}
            <section class="mb-10">
                <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#168C91]">Platform overview</p>
                        <h2 class="mt-1 font-display text-2xl font-semibold text-[#123B4A]">Key performance</h2>
                        <p class="mt-1 text-sm text-[#68797B]">A snapshot of your marketplace activity.</p>
                    </div>
                    <span
                        class="rounded-full border border-[#E2E9E6] bg-white px-3 py-1.5 text-xs font-medium text-[#68797B]">
                        All-time figures
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                    {{-- Orders --}}
                    <div
                        class="rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-[#68797B]">Total orders</p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-[#123B4A]">
                                    {{ number_format($ordersCount ?? 0) }}
                                </p>
                            </div>
                            <div class="rounded-xl bg-[#E8F4F2] p-3 text-[#168C91]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 3h2l2.2 11.2a2 2 0 002 1.6h8.6a2 2 0 002-1.6L21 8H6M10 21h.01M18 21h.01" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-5 flex items-center justify-between border-t border-[#E2E9E6] pt-3">
                            <span class="text-xs text-[#68797B]">Orders placed on the platform</span>
                            <a href="#recent-orders"
                                class="text-xs font-semibold text-[#168C91] hover:underline">View</a>
                        </div>
                    </div>

                    {{-- Cooperatives --}}
                    <div
                        class="rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-[#68797B]">Cooperatives</p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-[#123B4A]">
                                    {{ number_format($cooperativesCount ?? 0) }}
                                </p>
                            </div>
                            <div class="rounded-xl bg-[#EEF2E8] p-3 text-[#66834D]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5M9 9h.01M15 9h.01M9 12h.01M15 12h.01" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-5 flex items-center justify-between border-t border-[#E2E9E6] pt-3">
                            <span class="text-xs text-[#68797B]">Registered cooperatives</span>
                            <a href="{{ route('admin.cooperatives.index') }}"
                                class="text-xs font-semibold text-[#168C91] hover:underline">Manage</a>
                        </div>
                    </div>

                    {{-- Pending approvals --}}
                    <div
                        class="rounded-2xl border border-[#F0DDC9] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-[#68797B]">Pending approvals</p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-[#D77B61]">
                                    {{ number_format($pendingCooperativesCount ?? 0) }}
                                </p>
                            </div>
                            <div class="rounded-xl bg-[#FFF0E9] p-3 text-[#D77B61]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 8v4l2.5 2.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-5 flex items-center justify-between border-t border-[#F0E5DC] pt-3">
                            <span class="text-xs text-[#68797B]">Awaiting your review</span>
                            <a href="{{ route('admin.cooperatives.index') }}"
                                class="text-xs font-semibold text-[#D77B61] hover:underline">Review now</a>
                        </div>
                    </div>

                    {{-- Products --}}
                    <div
                        class="rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-[#68797B]">Total products</p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-[#123B4A]">
                                    {{ number_format($productsCount ?? 0) }}
                                </p>
                            </div>
                            <div class="rounded-xl bg-[#F4EFE4] p-3 text-[#B18A4C]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-5 border-t border-[#E2E9E6] pt-3">
                            <span class="text-xs text-[#68797B]">Products listed in the marketplace</span>
                        </div>
                    </div>

                    {{-- Delivered sales --}}
                    <div
                        class="rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-medium text-[#68797B]">Delivered sales</p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-[#123B4A]">
                                    {{ number_format((float) ($sales ?? 0), 2) }}
                                    <span class="text-sm font-semibold text-[#68797B]">MAD</span>
                                </p>
                            </div>
                            <div class="rounded-xl bg-[#E8F4F2] p-3 text-[#168C91]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 2v20m5-15H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-5 border-t border-[#E2E9E6] pt-3">
                            <span class="text-xs text-[#68797B]">Revenue from delivered orders</span>
                        </div>
                    </div>

                    {{-- Commission --}}
                    <div
                        class="rounded-2xl border border-[#CDE8E2] bg-[#EAF5F1] p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-semibold text-[#3F7771]">Platform commission</p>
                                <p class="mt-3 text-3xl font-bold tracking-tight text-[#123B4A]">
                                    {{ number_format((float) ($commission ?? 0), 2) }}
                                    <span class="text-sm font-semibold text-[#3F7771]">MAD</span>
                                </p>
                            </div>
                            <div class="rounded-xl bg-white p-3 text-[#168C91] shadow-sm">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 14l2 2 4-4m5-5v10a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h12a2 2 0 012 2zM8 9h.01M16 9h.01" />
                                </svg>
                            </div>
                        </div>
                        <div class="mt-5 flex items-center justify-between border-t border-[#CDE8E2] pt-3">
                            <span class="text-xs text-[#3F7771]">10% of delivered subtotal</span>
                            <span class="rounded-full bg-white px-2.5 py-1 text-xs font-bold text-[#168C91]">10%</span>
                        </div>
                    </div>
                </div>
            </section>


            {{-- ================================================
                3. MONTHLY PERFORMANCE
            ================================================= --}}
            <section class="mb-10">
                <div class="mb-5">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#168C91]">This month</p>
                    <h2 class="mt-1 font-display text-2xl font-semibold text-[#123B4A]">Monthly performance</h2>
                    <p class="mt-1 text-sm text-[#68797B]">A closer look at your current month's activity.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl bg-[#123B4A] p-6 text-white shadow-sm">
                        <p class="text-sm font-medium text-white/60">Monthly sales</p>
                        <p class="mt-3 text-2xl font-bold">
                            {{ number_format((float) ($monthlySales ?? 0), 2) }}
                            <span class="text-xs font-medium text-white/60">MAD</span>
                        </p>
                        <div class="mt-5 flex items-center gap-2 text-xs text-[#A8DCD3]">
                            <span class="h-2 w-2 rounded-full bg-[#A8DCD3]"></span>
                            Delivered order subtotal
                        </div>
                    </div>

                    <div class="rounded-2xl border border-[#E2E9E6] bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-[#68797B]">Monthly commission</p>
                        <p class="mt-3 text-2xl font-bold text-[#168C91]">
                            {{ number_format((float) ($monthlyCommission ?? 0), 2) }}
                            <span class="text-xs font-medium text-[#68797B]">MAD</span>
                        </p>
                        <div class="mt-5 flex items-center gap-2 text-xs text-[#68797B]">
                            <span class="h-2 w-2 rounded-full bg-[#168C91]"></span>
                            10% platform commission
                        </div>
                    </div>

                    <div class="rounded-2xl border border-[#E2E9E6] bg-white p-6 shadow-sm">
                        <p class="text-sm font-medium text-[#68797B]">Orders this month</p>
                        <p class="mt-3 text-2xl font-bold text-[#123B4A]">
                            {{ number_format($monthlyOrdersCount ?? 0) }}
                        </p>
                        <div class="mt-5 flex items-center gap-2 text-xs text-[#68797B]">
                            <span class="h-2 w-2 rounded-full bg-[#D6B98C]"></span>
                            Newly placed orders
                        </div>
                    </div>
                </div>
            </section>


            {{-- ================================================
                4. ORDER STATUS + GIFT ORDERS
            ================================================= --}}
            <section class="mb-10 grid grid-cols-1 gap-5 lg:grid-cols-3">

                <div class="rounded-2xl border border-[#E2E9E6] bg-white p-6 shadow-sm lg:col-span-2">
                    <div class="mb-6">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#168C91]">Order management</p>
                        <h2 class="mt-1 font-display text-xl font-semibold text-[#123B4A]">Order status overview</h2>
                    </div>

                    @php
                        $totalOrdersForStatus = (int) ($ordersCount ?? 0);
                        $pendingOrdersValue = (int) ($pendingOrdersCount ?? 0);
                        $deliveredOrdersValue = (int) ($deliveredOrdersCount ?? 0);
                        $otherOrdersValue = max(0, $totalOrdersForStatus - $pendingOrdersValue - $deliveredOrdersValue);

                        $pendingPercentage =
                            $totalOrdersForStatus > 0 ? ($pendingOrdersValue / $totalOrdersForStatus) * 100 : 0;
                        $deliveredPercentage =
                            $totalOrdersForStatus > 0 ? ($deliveredOrdersValue / $totalOrdersForStatus) * 100 : 0;
                        $otherPercentage =
                            $totalOrdersForStatus > 0 ? ($otherOrdersValue / $totalOrdersForStatus) * 100 : 0;
                    @endphp

                    <div class="mb-7">
                        <div class="mb-2 flex justify-between text-xs font-medium text-[#68797B]">
                            <span>Order distribution</span>
                            <span>{{ number_format($totalOrdersForStatus) }} total</span>
                        </div>
                        <div class="flex h-3 overflow-hidden rounded-full bg-[#EEF1ED]">
                            <div class="bg-[#D6B98C] transition-all" style="width: {{ $pendingPercentage }}%"></div>
                            <div class="bg-[#168C91] transition-all" style="width: {{ $deliveredPercentage }}%">
                            </div>
                            <div class="bg-[#A8DCD3] transition-all" style="width: {{ $otherPercentage }}%"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="rounded-xl bg-[#FBF5EC] p-4">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-[#D6B98C]"></span>
                                <span class="text-xs font-medium text-[#68797B]">Pending</span>
                            </div>
                            <p class="mt-3 text-2xl font-bold text-[#123B4A]">{{ number_format($pendingOrdersValue) }}
                            </p>
                            <p class="mt-1 text-xs text-[#68797B]">{{ number_format($pendingPercentage, 1) }}% of
                                orders</p>
                        </div>

                        <div class="rounded-xl bg-[#EAF5F1] p-4">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-[#168C91]"></span>
                                <span class="text-xs font-medium text-[#68797B]">Delivered</span>
                            </div>
                            <p class="mt-3 text-2xl font-bold text-[#123B4A]">
                                {{ number_format($deliveredOrdersValue) }}</p>
                            <p class="mt-1 text-xs text-[#68797B]">{{ number_format($deliveredPercentage, 1) }}% of
                                orders</p>
                        </div>

                        <div class="rounded-xl bg-[#F0F4F1] p-4">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-[#A8DCD3]"></span>
                                <span class="text-xs font-medium text-[#68797B]">Other statuses</span>
                            </div>
                            <p class="mt-3 text-2xl font-bold text-[#123B4A]">{{ number_format($otherOrdersValue) }}
                            </p>
                            <p class="mt-1 text-xs text-[#68797B]">{{ number_format($otherPercentage, 1) }}% of orders
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Gift orders --}}
                <div class="relative overflow-hidden rounded-2xl bg-[#D77B61] p-6 text-white shadow-sm">
                    <div
                        class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full border-[20px] border-white/10">
                    </div>
                    <div class="relative">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-[0.16em] text-white/75">Special
                                deliveries</span>
                            <svg class="h-7 w-7 text-white/80" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20 12v9H4v-9m16 0H4m16 0V7H4v5m8 0v9m0-9c-4.5 0-6-1.5-6-3s1.5-2 3-2 3 2 3 5zm0 0c4.5 0 6-1.5 6-3s-1.5-2-3-2-3 2-3 5z" />
                            </svg>
                        </div>

                        <p class="mt-7 text-4xl font-bold">{{ number_format($giftOrdersCount ?? 0) }}</p>
                        <h3 class="mt-2 font-display text-xl font-semibold">Gift orders</h3>
                        <p class="mt-2 max-w-xs text-sm leading-6 text-white/80">
                            Orders created to send a special Rif gift to loved ones.
                        </p>

                        <div class="mt-7 border-t border-white/20 pt-4">
                            <p class="text-xs text-white/70">Share of all orders</p>
                            <p class="mt-1 text-2xl font-bold">
                                {{ number_format((float) ($giftOrdersPercentage ?? 0), 1) }}%
                            </p>
                        </div>
                    </div>
                </div>
            </section>


            {{-- ================================================
                5. RECENT ORDERS
            ================================================= --}}
            <section id="recent-orders" class="mb-10 scroll-mt-8">
                <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#168C91]">Marketplace activity
                        </p>
                        <h2 class="mt-1 font-display text-2xl font-semibold text-[#123B4A]">Recent orders</h2>
                        <p class="mt-1 text-sm text-[#68797B]">The latest orders placed across the platform.</p>
                    </div>
                    <span
                        class="rounded-full bg-white px-3 py-1.5 text-xs font-medium text-[#68797B] ring-1 ring-[#E2E9E6]">
                        Latest 5 orders
                    </span>
                </div>

                <div class="overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[760px] text-left">
                            <thead>
                                <tr class="border-b border-[#E2E9E6] bg-[#F8FAF8]">
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#68797B]">
                                        Order reference</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#68797B]">
                                        Customer</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#68797B]">
                                        Cooperative</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#68797B]">
                                        Date</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#68797B]">
                                        Status</th>
                                    <th
                                        class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-[#68797B]">
                                        Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EEF1ED]">
                                @forelse(($orders ?? collect()) as $order)
                                    @php
                                        $statusStyles = [
                                            'pending' => 'bg-[#FFF4E5] text-[#A66A24]',
                                            'confirmed' => 'bg-[#EAF2FA] text-[#4775A5]',
                                            'preparing' => 'bg-[#F3EDFA] text-[#8060A5]',
                                            'shipped' => 'bg-[#E8F4F2] text-[#168C91]',
                                            'delivered' => 'bg-[#EAF5E8] text-[#66834D]',
                                            'cancelled' => 'bg-[#FCEDEA] text-[#C65F52]',
                                        ];
                                        $status = strtolower($order->status ?? 'pending');
                                        $statusClass = $statusStyles[$status] ?? 'bg-[#F0F2F1] text-[#68797B]';
                                    @endphp

                                    <tr class="transition hover:bg-[#FAFBF9]">
                                        <td class="px-6 py-4">
                                            <span class="font-semibold text-[#123B4A]">
                                                {{ $order->reference ?? '#' . $order->id }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="block text-sm font-medium text-[#263B40]">
                                                {{ $order->user->name ?? 'Customer' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm text-[#68797B]">
                                                {{ $order->cooperative->name ?? '—' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-[#68797B]">
                                            {{ $order->created_at?->format('d M Y') ?? '—' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold capitalize {{ $statusClass }}">
                                                {{ $status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span class="text-sm font-bold text-[#123B4A]">
                                                {{ number_format((float) $order->total, 2) }}
                                            </span>
                                            <span class="text-xs text-[#68797B]">MAD</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-14 text-center">
                                            <div
                                                class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EAF5F1] text-[#168C91]">
                                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="1.7">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M3 3h2l2 12h12l2-8H6M9 21h.01M18 21h.01" />
                                                </svg>
                                            </div>
                                            <p class="mt-4 font-semibold text-[#123B4A]">No orders yet</p>
                                            <p class="mt-1 text-sm text-[#68797B]">New customer orders will appear
                                                here.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>


            {{-- ================================================
                6. TOP PRODUCTS + TOP COOPERATIVES
            ================================================= --}}
            <section class="mb-10 grid grid-cols-1 gap-5 xl:grid-cols-2">

                {{-- Top products --}}
                <div id="top-products" class="overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-[#E2E9E6] px-6 py-5">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#168C91]">Product performance
                            </p>
                            <h2 class="mt-1 font-display text-xl font-semibold text-[#123B4A]">Top-selling products
                            </h2>
                        </div>
                        <div class="rounded-xl bg-[#EAF5F1] p-3 text-[#168C91]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 19V5m0 14h16M8 15l3-4 3 2 5-7" />
                            </svg>
                        </div>
                    </div>

                    <div class="divide-y divide-[#EEF1ED] px-6">
                        @forelse(($topProducts ?? collect()) as $index => $product)
                            <div class="flex items-center gap-4 py-4">
                                <span
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#F5F0E6] text-xs font-bold text-[#123B4A]">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                        class="h-12 w-12 shrink-0 rounded-xl border border-[#E2E9E6] bg-[#F8FAF8] object-cover">
                                @else
                                    <div
                                        class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EAF5F1] text-[#168C91]">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.7">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-[#263B40]">{{ $product->name }}</p>
                                    <p class="mt-1 text-xs text-[#68797B]">
                                        {{ number_format((int) ($product->units_sold ?? 0)) }} units sold
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="text-sm font-bold text-[#123B4A]">
                                        {{ number_format((float) $product->price, 2) }}
                                    </p>
                                    <p class="text-xs text-[#68797B]">MAD</p>
                                </div>
                            </div>
                        @empty
                            <div class="py-12 text-center">
                                <p class="text-sm font-medium text-[#123B4A]">No sales data available</p>
                                <p class="mt-1 text-xs text-[#68797B]">Top-selling products will appear here.</p>
                            </div>
                        @endforelse
                    </div>
                </div>


                {{-- Top cooperatives --}}
                <div id="top-cooperatives"
                    class="overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-[#E2E9E6] px-6 py-5">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#66834D]">Partner performance
                            </p>
                            <h2 class="mt-1 font-display text-xl font-semibold text-[#123B4A]">Top cooperatives</h2>
                        </div>
                        <div class="rounded-xl bg-[#EEF2E8] p-3 text-[#66834D]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 3l2.3 4.7 5.2.8-3.8 3.7.9 5.2-4.6-2.4-4.6 2.4.9-5.2-3.8-3.7 5.2-.8L12 3z" />
                            </svg>
                        </div>
                    </div>

                    <div class="divide-y divide-[#EEF1ED] px-6">
                        @forelse(($topCooperatives ?? collect()) as $index => $cooperative)
                            <div class="flex items-center gap-4 py-4">
                                <span
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#EEF2E8] text-xs font-bold text-[#66834D]">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-[#263B40]">
                                        {{ $cooperative->name ?? 'Cooperative' }}
                                    </p>
                                    <p class="mt-1 text-xs text-[#68797B]">Delivered sales</p>
                                </div>

                                <div class="text-right">
                                    <p class="text-sm font-bold text-[#123B4A]">
                                        {{ number_format((float) ($cooperative->delivered_sales ?? ($cooperative->sales ?? 0)), 2) }}
                                    </p>
                                    <p class="text-xs text-[#68797B]">MAD</p>
                                </div>
                            </div>
                        @empty
                            <div class="py-12 text-center">
                                <p class="text-sm font-medium text-[#123B4A]">No cooperative sales yet</p>
                                <p class="mt-1 text-xs text-[#68797B]">Performance rankings will appear here.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>


            {{-- ================================================
                7. PROMO CODE PERFORMANCE
            ================================================= --}}
            <section class="mb-10">
                <div class="mb-5">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#168C91]">Marketing insights</p>
                    <h2 class="mt-1 font-display text-2xl font-semibold text-[#123B4A]">Promo code performance</h2>
                    <p class="mt-1 text-sm text-[#68797B]">See which promotional codes are being used most.</p>
                </div>

                <div class="overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[500px] text-left">
                            <thead>
                                <tr class="border-b border-[#E2E9E6] bg-[#F8FAF8]">
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#68797B]">
                                        Promo code</th>
                                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-[#68797B]">
                                        Usage</th>
                                    <th
                                        class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-[#68797B]">
                                        Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EEF1ED]">
                                @forelse(($topPromoCodes ?? collect()) as $promoCode)
                                    <tr class="hover:bg-[#FAFBF9]">
                                        <td class="px-6 py-4">
                                            <span
                                                class="inline-flex rounded-lg border border-dashed border-[#D6B98C] bg-[#FBF5EC] px-3 py-1.5 font-mono text-sm font-bold tracking-wider text-[#8D6B37]">
                                                {{ $promoCode->code ?? '—' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-semibold text-[#263B40]">
                                                {{ number_format((int) ($promoCode->used_count ?? 0)) }}
                                            </span>
                                            <span class="ml-1 text-xs text-[#68797B]">uses</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <span
                                                class="inline-flex rounded-full bg-[#EAF5E8] px-3 py-1 text-xs font-semibold text-[#66834D]">
                                                Active usage
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-10 text-center text-sm text-[#68797B]">
                                            No promotional code usage data available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>


            {{-- 8. ADMIN QUICK ACTIONS --}}
            <section class="mb-8">
                {{-- Section Heading --}}
                <div class="mb-5">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#168C91]">
                        Administration
                    </p>

                    <h2 class="mt-1 font-display text-2xl font-semibold text-[#123B4A]">
                        Quick access
                    </h2>

                    <p class="mt-1 text-sm text-[#68797B]">
                        Shortcuts to the areas you manage most often.
                    </p>
                </div>

                {{-- Quick Access Cards --}}
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

                    {{-- Manage Categories --}}
                    <a href="{{ route('admin.categories.index') }}"
                        class="group flex items-center justify-between gap-4 rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#168C91]/50 hover:shadow-md">

                        <div class="flex min-w-0 items-center gap-4">
                            <span
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#E7F3F1] text-[#168C91] transition group-hover:bg-[#123B4A] group-hover:text-white">

                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 5.5A1.5 1.5 0 015.5 4h5A1.5 1.5 0 0112 5.5v5a1.5 1.5 0 01-1.5 1.5h-5A1.5 1.5 0 014 10.5v-5zM14 5.5A1.5 1.5 0 0115.5 4h3A1.5 1.5 0 0120 5.5v3a1.5 1.5 0 01-1.5 1.5h-3A1.5 1.5 0 0114 8.5v-3z" />
                                </svg>
                            </span>

                            <span class="min-w-0">
                                <span class="block font-semibold text-[#123B4A]">
                                    Manage Categories
                                </span>

                                <span class="mt-1 block text-xs leading-5 text-[#829091]">
                                    Create, edit and organise categories
                                </span>
                            </span>
                        </div>

                        <svg class="h-5 w-5 shrink-0 text-[#829091] transition group-hover:translate-x-1 group-hover:text-[#168C91]"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>


                    {{-- Manage Labels --}}
                    <a href="{{ route('admin.labels.index') }}"
                        class="group flex items-center justify-between gap-4 rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#168C91]/50 hover:shadow-md">

                        <div class="flex min-w-0 items-center gap-4">
                            <span
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EAF5F1] text-[#168C91] transition group-hover:bg-[#168C91] group-hover:text-white">

                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m20.59 13.41-7.17 7.17a2 2 0 0 1-2.83 0L3 13V3h10l7.59 7.59a2 2 0 0 1 0 2.82Z" />
                                    <circle cx="7.5" cy="7.5" r="1" />
                                </svg>
                            </span>

                            <span class="min-w-0">
                                <span class="block font-semibold text-[#123B4A]">
                                    Manage Labels
                                </span>

                                <span class="mt-1 block text-xs leading-5 text-[#68797B]">
                                    Create and update product labels
                                </span>
                            </span>
                        </div>

                        <svg class="h-5 w-5 shrink-0 text-[#68797B] transition group-hover:translate-x-1 group-hover:text-[#168C91]"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>


                    {{-- Cooperative Applications --}}
                    <a href="{{ route('admin.cooperatives.index') }}"
                        class="group flex items-center justify-between gap-4 rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#168C91]/50 hover:shadow-md">

                        <div class="flex min-w-0 items-center gap-4">
                            <span
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EAF5F1] text-[#168C91] transition group-hover:bg-[#168C91] group-hover:text-white">

                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5M9 9h.01M15 9h.01" />
                                </svg>
                            </span>

                            <span class="min-w-0">
                                <span class="block font-semibold text-[#123B4A]">
                                    Cooperative applications
                                </span>

                                <span class="mt-1 block text-xs leading-5 text-[#68797B]">
                                    Review and approve new cooperatives
                                </span>
                            </span>
                        </div>

                        <svg class="h-5 w-5 shrink-0 text-[#68797B] transition group-hover:translate-x-1 group-hover:text-[#168C91]"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>


                    {{-- Recent Orders --}}
                    <a href="#recent-orders"
                        class="group flex items-center justify-between gap-4 rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#D6B98C] hover:shadow-md">

                        <div class="flex min-w-0 items-center gap-4">
                            <span
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#FBF5EC] text-[#B18A4C] transition group-hover:bg-[#D6B98C] group-hover:text-[#123B4A]">

                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                </svg>
                            </span>

                            <span class="min-w-0">
                                <span class="block font-semibold text-[#123B4A]">
                                    Recent orders
                                </span>

                                <span class="mt-1 block text-xs leading-5 text-[#68797B]">
                                    Monitor the latest marketplace activity
                                </span>
                            </span>
                        </div>

                        <svg class="h-5 w-5 shrink-0 text-[#68797B] transition group-hover:translate-x-1 group-hover:text-[#168C91]"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>

                </div>
            </section>

            {{-- ================================================
                9. FOOTER NOTE
            ================================================= --}}
            <div
                class="flex flex-col items-center justify-between gap-2 border-t border-[#DDE5DF] pt-6 text-center sm:flex-row sm:text-left">
                <p class="text-xs text-[#68797B]">
                    RIF Cooperatives · Administration dashboard
                </p>
                <p class="font-display text-sm italic text-[#168C91]">
                    From the Rif… with love.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
