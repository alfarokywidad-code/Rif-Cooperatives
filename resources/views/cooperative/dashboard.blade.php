<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- =====================================================
                1. PAGE HEADER
            ====================================================== --}}
            <div class="mb-10">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#168C91]">
                    Cooperative workspace
                </p>

                <h1 class="mt-2 text-3xl font-bold text-[#123B4A] sm:text-4xl">
                    {{ $cooperative->name }}
                </h1>

                <p class="mt-3 max-w-2xl text-sm leading-7 text-[#68797B]">
                    Manage your cooperative, products and orders, and keep your
                    business information up to date.
                </p>
            </div>

            {{-- =====================================================
                2. COOPERATIVE MANAGEMENT
            ====================================================== --}}
            <section class="mb-10">

                <div class="mb-5">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#66834D]">
                        Workspace
                    </p>

                    <h2 class="mt-2 text-2xl font-bold text-[#123B4A]">
                        Manage your cooperative
                    </h2>

                    <p class="mt-2 text-sm text-[#68797B]">
                        Access the tools you need to manage your cooperative.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">

                    {{-- Manage Orders --}}
                    <a href="{{ route('cooperative.orders.index') }}"
                        class="group rounded-2xl border border-[#E2E9E6] bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#168C91]/50 hover:shadow-lg">

                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#EAF3F0] text-[#168C91] transition group-hover:bg-[#168C91] group-hover:text-white">

                            <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 7h18l-2 13H5L3 7Z" />
                                <path d="M8 7a4 4 0 0 1 8 0" />
                                <path d="M9 12h6" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-bold text-[#123B4A] transition group-hover:text-[#168C91]">
                            Manage Orders
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-[#68797B]">
                            Review customer orders, confirm purchases and update order statuses.
                        </p>

                        <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-[#168C91]">
                            View orders
                            <span class="transition group-hover:translate-x-1">→</span>
                        </span>
                    </a>

                    {{-- Manage Products --}}
                    <a href="{{ route('cooperative.products.index') }}"
                        class="group rounded-2xl border border-[#E2E9E6] bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#168C91]/50 hover:shadow-lg">

                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#F0F4E9] text-[#66834D] transition group-hover:bg-[#66834D] group-hover:text-white">

                            <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m12 3 9 5-9 5-9-5 9-5Z" />
                                <path d="m3 12 9 5 9-5" />
                                <path d="m3 16 9 5 9-5" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-bold text-[#123B4A] transition group-hover:text-[#168C91]">
                            Manage Products
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-[#68797B]">
                            Add products, update prices and descriptions, and manage your stock.
                        </p>

                        <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-[#168C91]">
                            View products
                            <span class="transition group-hover:translate-x-1">→</span>
                        </span>
                    </a>

                    {{-- My Cooperative Profile --}}
                    <a href="{{ route('cooperative.profile.edit') }}"
                        class="group rounded-2xl border border-[#D6B98C]/60 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#168C91]/50 hover:shadow-lg">

                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#F8F1E5] text-[#A77B3E] transition group-hover:bg-[#123B4A] group-hover:text-white">

                            <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18" />
                                <path d="M5 21V8l7-5 7 5v13" />
                                <path d="M9 21v-6h6v6" />
                                <path d="M9 10h.01M15 10h.01" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-bold text-[#123B4A] transition group-hover:text-[#168C91]">
                            My Cooperative Profile
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-[#68797B]">
                            Update your cooperative information, story, logo and cover photo.
                        </p>

                        <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-[#168C91]">
                            Edit profile
                            <span class="transition group-hover:translate-x-1">→</span>
                        </span>
                    </a>
                    
                    <a href="{{ route('cooperative.baskets.index') }}"
                        class="group rounded-2xl border border-[#E2E9E6] bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#168C91]/50 hover:shadow-lg">

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#EAF3F0] text-[#168C91]">
                            <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor"
                                stroke-width="1.7">
                                <path d="M3 8h18l-2 12H5L3 8Z" />
                                <path d="M8 8a4 4 0 0 1 8 0" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-bold text-[#123B4A] group-hover:text-[#168C91]">
                            Manage Gift Baskets
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-[#68797B]">
                            Create gift baskets and choose the products included in each one.
                        </p>

                        <span class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-[#168C91]">
                            View baskets →
                        </span>
                    </a>
                </div>
            </section>

            {{-- =====================================================
                3. PERFORMANCE OVERVIEW
            ====================================================== --}}
            <section>

                <div class="mb-5">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#66834D]">
                        Performance
                    </p>

                    <h2 class="mt-2 text-2xl font-bold text-[#123B4A]">
                        Your overview
                    </h2>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

                    {{-- Total Products --}}
                    <div class="rounded-2xl border border-[#DCE8E5] bg-white p-6 shadow-sm">
                        <p class="text-sm text-[#68797B]">
                            Total products
                        </p>

                        <p class="mt-3 text-3xl font-bold text-[#123B4A]">
                            {{ $productsCount }}
                        </p>

                        <p class="mt-2 text-xs text-[#899798]">
                            Products in your catalog
                        </p>
                    </div>

                    {{-- Total Orders --}}
                    <div class="rounded-2xl border border-[#DCE8E5] bg-white p-6 shadow-sm">
                        <p class="text-sm text-[#68797B]">
                            Total orders
                        </p>

                        <p class="mt-3 text-3xl font-bold text-[#123B4A]">
                            {{ $ordersCount }}
                        </p>

                        <p class="mt-2 text-xs text-[#899798]">
                            Orders received
                        </p>
                    </div>

                    {{-- Low Stock --}}
                    <div class="rounded-2xl border border-[#DCE8E5] bg-white p-6 shadow-sm">
                        <p class="text-sm text-[#68797B]">
                            Low stock products
                        </p>

                        <p
                            class="mt-3 text-3xl font-bold {{ $lowStockCount > 0 ? 'text-[#D77B61]' : 'text-[#123B4A]' }}">
                            {{ $lowStockCount }}
                        </p>

                        <p class="mt-2 text-xs text-[#899798]">
                            Products with fewer than 5 units
                        </p>
                    </div>

                    {{-- Delivered Sales --}}
                    <div class="rounded-2xl bg-[#123B4A] p-6 text-white shadow-sm">
                        <p class="text-sm text-[#A8DCD3]">
                            Delivered sales
                        </p>

                        <p class="mt-3 text-3xl font-bold">
                            {{ number_format($sales, 2) }}
                        </p>

                        <p class="mt-1 text-xs text-[#A8DCD3]">
                            MAD
                        </p>
                    </div>

                </div>
            </section>

            {{-- =====================================================
                4. RECENT ORDERS
            ====================================================== --}}
            <section class="mt-10 rounded-2xl border border-[#DCE8E5] bg-white p-6 shadow-sm sm:p-8">

                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">

                    <div>
                        <h2 class="text-xl font-bold text-[#123B4A]">
                            Recent orders
                        </h2>

                        <p class="mt-1 text-sm text-[#68797B]">
                            Latest orders received by your cooperative
                        </p>
                    </div>

                    <a href="{{ route('cooperative.orders.index') }}"
                        class="text-sm font-semibold text-[#168C91] transition hover:text-[#123B4A] hover:underline">
                        View all orders →
                    </a>

                </div>

                @forelse ($orders as $order)
                    <div
                        class="flex flex-col gap-3 border-t border-[#E2E9E6] py-5 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <p class="font-semibold text-[#123B4A]">
                                {{ $order->reference }}
                            </p>

                            <p class="mt-1 text-sm text-[#68797B]">
                                Customer: {{ $order->user->name ?? 'Customer' }}
                            </p>

                            <p class="mt-1 text-xs text-[#899798]">
                                {{ $order->created_at->format('d M Y') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-4">

                            <span
                                class="rounded-full bg-[#A8DCD3]/40 px-3 py-1 text-xs font-semibold capitalize text-[#123B4A]">
                                {{ $order->status }}
                            </span>

                            <span class="font-bold text-[#123B4A]">
                                {{ number_format($order->total, 2) }} MAD
                            </span>

                        </div>

                    </div>

                @empty

                    <div class="border-t border-[#E2E9E6] py-10 text-center">
                        <p class="text-sm text-[#68797B]">
                            No orders received yet.
                        </p>
                    </div>
                @endforelse

            </section>

            {{-- =====================================================
                5. INVENTORY REMINDER
            ====================================================== --}}
            <section class="mt-8 rounded-2xl border border-[#A8DCD3] bg-[#A8DCD3]/30 p-6">

                <div class="flex items-start gap-4">

                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-[#168C91]">

                        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 9v4" />
                            <path d="M12 17h.01" />
                            <path
                                d="M10.3 3.9 2.6 17.2A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0Z" />
                        </svg>

                    </div>

                    <div>
                        <h2 class="font-bold text-[#123B4A]">
                            Inventory reminder
                        </h2>

                        <p class="mt-2 text-sm leading-7 text-[#123B4A]">
                            Products with fewer than 5 units in stock are considered low stock.
                            Check your inventory regularly to avoid unavailable products.
                        </p>

                        <a href="{{ route('cooperative.products.index') }}"
                            class="mt-3 inline-flex items-center gap-2 text-sm font-bold text-[#168C91] hover:underline">
                            Check your inventory →
                        </a>
                    </div>

                </div>

            </section>

        </div>
    </div>
</x-app-layout>
