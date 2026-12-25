
<x-app-layout>

    <section class="min-h-screen bg-rif-ivory">

        {{-- =====================================================
            1. PAGE HEADER
        ====================================================== --}}
        <div class="border-b border-rif-line bg-white">
            <div class="rif-container py-8 sm:py-10">

                <nav class="mb-5 flex items-center gap-2 text-xs text-rif-muted">
                    <a href="{{ route('dashboard') }}"
                       class="transition hover:text-rif-teal">
                        Dashboard
                    </a>

                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>

                    <span class="font-semibold text-rif-ocean">
                        My Products
                    </span>
                </nav>

                <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-rif-teal">
                            COOPERATIVE WORKSPACE
                        </p>

                        <h1 class="mt-2 font-display text-3xl font-bold text-rif-ocean sm:text-4xl">
                            My Products
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-rif-muted">
                            Manage your cooperative's products, update stock,
                            control availability and keep your catalog up to date.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">

                        <a href="{{ route('cooperative.baskets.index') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-full border border-rif-line bg-white px-5 py-3 text-sm font-bold text-rif-ocean transition hover:border-rif-teal hover:bg-rif-ivory">

                            <svg class="h-4 w-4" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M3 8h18l-2 12H5L3 8Z"/>
                                <path d="m8 8 4-5 4 5"/>
                            </svg>

                            Gift Baskets
                        </a>

                        <a href="{{ route('cooperative.products.create') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-full bg-rif-ocean px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-rif-teal">

                            <svg class="h-4 w-4" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 5v14M5 12h14"/>
                            </svg>

                            Add New Product
                        </a>

                    </div>
                </div>
            </div>
        </div>


        {{-- =====================================================
            2. MAIN CONTENT
        ====================================================== --}}
        <div class="rif-container py-9 sm:py-11">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-rif-olive/20 bg-rif-seafoam/20 p-4 text-sm text-rif-ocean">

                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-rif-olive"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="m5 12 4 4L19 6"/>
                    </svg>

                    <p class="font-medium">
                        {{ session('success') }}
                    </p>
                </div>
            @endif

            {{-- Error Message --}}
            @if(session('error'))
                <div class="mb-6 rounded-xl border border-rif-terracotta/20 bg-rif-terracotta/10 p-4 text-sm font-medium text-rif-terracotta">
                    {{ session('error') }}
                </div>
            @endif


            {{-- =================================================
                3. PRODUCT STATISTICS
            ================================================== --}}
            @php
                $totalProducts = $products->count();

                $activeProducts = $products->where('is_active', true)->count();

                $inactiveProducts = $products->where('is_active', false)->count();

                $lowStockProducts = $products->filter(function ($product) {
                    return $product->stock > 0 && $product->stock < 5;
                })->count();

                $outOfStockProducts = $products->filter(function ($product) {
                    return $product->stock <= 0;
                })->count();
            @endphp

            <div class="mb-10">

                <div class="mb-5">
                    <h2 class="font-display text-xl font-bold text-rif-ocean">
                        Product Overview
                    </h2>

                    <p class="mt-1 text-sm text-rif-muted">
                        A quick overview of your product catalog and inventory.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">

                    {{-- Total --}}
                    <div class="rounded-2xl border border-rif-line bg-white p-5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-rif-muted">
                                Total Products
                            </span>

                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rif-seafoam/30 text-rif-ocean">
                                <svg class="h-5 w-5" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M4 7h16M4 12h16M4 17h16"/>
                                </svg>
                            </span>
                        </div>

                        <p class="mt-4 text-3xl font-bold tabular-nums text-rif-ocean">
                            {{ $totalProducts }}
                        </p>
                    </div>

                    {{-- Active --}}
                    <div class="rounded-2xl border border-rif-line bg-white p-5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-rif-muted">
                                Active
                            </span>

                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rif-seafoam/30 text-rif-olive">
                                <svg class="h-5 w-5" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>
                            </span>
                        </div>

                        <p class="mt-4 text-3xl font-bold tabular-nums text-rif-olive">
                            {{ $activeProducts }}
                        </p>
                    </div>

                    {{-- Inactive --}}
                    <div class="rounded-2xl border border-rif-line bg-white p-5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-rif-muted">
                                Inactive
                            </span>

                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rif-ivory text-rif-muted">
                                <svg class="h-5 w-5" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.7">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M8 12h8"/>
                                </svg>
                            </span>
                        </div>

                        <p class="mt-4 text-3xl font-bold tabular-nums text-rif-muted">
                            {{ $inactiveProducts }}
                        </p>
                    </div>

                    {{-- Low Stock --}}
                    <div class="rounded-2xl border border-rif-line bg-white p-5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-rif-muted">
                                Low Stock
                            </span>

                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rif-terracotta/10 text-rif-terracotta">
                                <svg class="h-5 w-5" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M12 3 2.8 19h18.4L12 3Z"/>
                                    <path d="M12 9v4m0 3h.01"/>
                                </svg>
                            </span>
                        </div>

                        <p class="mt-4 text-3xl font-bold tabular-nums text-rif-terracotta">
                            {{ $lowStockProducts }}
                        </p>
                    </div>

                    {{-- Out of Stock --}}
                    <div class="rounded-2xl border border-rif-line bg-white p-5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-rif-muted">
                                Out of Stock
                            </span>

                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rif-terracotta/10 text-rif-terracotta">
                                <svg class="h-5 w-5" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.7">
                                    <path d="M6 6l12 12M18 6 6 18"/>
                                    <circle cx="12" cy="12" r="9"/>
                                </svg>
                            </span>
                        </div>

                        <p class="mt-4 text-3xl font-bold tabular-nums text-rif-terracotta">
                            {{ $outOfStockProducts }}
                        </p>
                    </div>

                </div>
            </div>


            {{-- =================================================
                4. PRODUCTS SECTION HEADER
            ================================================== --}}
            <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">

                <div>
                    <h2 class="font-display text-2xl font-bold text-rif-ocean">
                        Your Product Catalog
                    </h2>

                    <p class="mt-1 text-sm text-rif-muted">
                        Products created and managed by your cooperative.
                    </p>
                </div>

                <p class="text-sm text-rif-muted">
                    Showing
                    <span class="font-bold text-rif-ocean">
                        {{ $totalProducts }}
                    </span>
                    {{ $totalProducts === 1 ? 'product' : 'products' }}
                </p>

            </div>


            {{-- =================================================
                5. PRODUCTS GRID
            ================================================== --}}
            @if($products->isNotEmpty())

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                    @foreach($products as $product)

                        <article class="group overflow-hidden rounded-2xl border border-rif-line bg-white transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                            {{-- Product Image --}}
                            <div class="relative aspect-[4/3] overflow-hidden bg-[#EDF3F0]">

                                @if($product->image)

                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    >

                                @else

                                    <div class="flex h-full flex-col items-center justify-center gap-3 text-rif-muted">

                                        <svg class="h-12 w-12 text-rif-teal/60"
                                             viewBox="0 0 48 48" fill="none"
                                             stroke="currentColor" stroke-width="1.4">
                                            <rect x="5" y="7" width="38" height="34" rx="4"/>
                                            <circle cx="17" cy="18" r="4"/>
                                            <path d="m7 36 12-12 8 8 6-6 8 10"/>
                                        </svg>

                                        <span class="text-xs font-medium">
                                            No product image
                                        </span>
                                    </div>

                                @endif


                                {{-- Product Status --}}
                                <div class="absolute left-3 top-3">

                                    @if($product->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-xs font-bold text-rif-olive shadow-sm">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rif-olive"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-xs font-bold text-rif-muted shadow-sm">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rif-muted"></span>
                                            Inactive
                                        </span>
                                    @endif

                                </div>


                                {{-- Stock Status --}}
                                <div class="absolute right-3 top-3">

                                    @if($product->stock <= 0)

                                        <span class="rounded-full bg-white px-3 py-1.5 text-xs font-bold text-rif-terracotta shadow-sm">
                                            Out of Stock
                                        </span>

                                    @elseif($product->stock < 5)

                                        <span class="rounded-full bg-white px-3 py-1.5 text-xs font-bold text-rif-terracotta shadow-sm">
                                            Low Stock
                                        </span>

                                    @else

                                        <span class="rounded-full bg-white px-3 py-1.5 text-xs font-bold text-rif-olive shadow-sm">
                                            In Stock
                                        </span>

                                    @endif

                                </div>

                            </div>


                            {{-- Product Details --}}
                            <div class="p-5">

                                {{-- Category --}}
                                <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-rif-olive">
                                    {{ $product->category?->name ?? 'Uncategorized' }}
                                </p>


                                {{-- Product Name --}}
                                <h3 class="mt-2 min-h-[3.5rem] font-display text-xl font-bold leading-snug text-rif-ocean">
                                    {{ $product->name }}
                                </h3>


                                {{-- Description --}}
                                <p class="mt-2 min-h-[2.75rem] text-sm leading-6 text-rif-muted">
                                    {{ \Illuminate\Support\Str::limit($product->description, 90) }}
                                </p>


                                {{-- Labels --}}
                                @if($product->labels->isNotEmpty())

                                    <div class="mt-3 flex min-h-7 flex-wrap gap-2">

                                        @foreach($product->labels->take(3) as $label)

                                            <span class="rounded-md bg-rif-ivory px-2.5 py-1 text-[10px] font-semibold text-rif-muted">
                                                {{ $label->name }}
                                            </span>

                                        @endforeach

                                    </div>

                                @else

                                    <div class="mt-3 min-h-7"></div>

                                @endif


                                {{-- Price and Stock --}}
                                <div class="mt-4 flex items-center justify-between gap-3 border-t border-rif-line pt-4">

                                    <div>
                                        <p class="text-[11px] text-rif-muted">
                                            Selling Price
                                        </p>

                                        <p class="mt-1 whitespace-nowrap text-xl font-bold tabular-nums text-rif-ocean">
                                            {{ number_format((float) $product->price, 2) }}

                                            <span class="text-xs font-semibold">
                                                MAD
                                            </span>
                                        </p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-[11px] text-rif-muted">
                                            Available Quantity
                                        </p>

                                        <p class="mt-1 text-xl font-bold tabular-nums {{ $product->stock < 5 ? 'text-rif-terracotta' : 'text-rif-ocean' }}">
                                            {{ $product->stock }}
                                        </p>
                                    </div>

                                </div>


                                {{-- =================================================
                                    6. MANAGEMENT ACTIONS
                                ================================================== --}}
                                <div class="mt-5 grid grid-cols-2 gap-3">

                                    {{-- Edit --}}
                                    <a
                                        href="{{ route('cooperative.products.edit', $product) }}"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-rif-line bg-white px-4 py-3 text-sm font-bold text-rif-ocean transition hover:border-rif-teal hover:bg-rif-ivory"
                                    >

                                        <svg class="h-4 w-4" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="m15 5 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 15v5Z"/>
                                        </svg>

                                        Edit
                                    </a>


                                    {{-- Delete --}}
                                    <form
                                        action="{{ route('cooperative.products.destroy', $product) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-rif-terracotta/20 bg-rif-terracotta/5 px-4 py-3 text-sm font-bold text-rif-terracotta transition hover:bg-rif-terracotta hover:text-white"
                                        >

                                            <svg class="h-4 w-4" viewBox="0 0 24 24"
                                                 fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                                            </svg>

                                            Delete
                                        </button>
                                    </form>

                                </div>

                            </div>
                        </article>

                    @endforeach

                </div>

            @else

                {{-- =================================================
                    7. EMPTY STATE
                ================================================== --}}
                <div class="rounded-2xl border border-rif-line bg-white px-6 py-16 text-center sm:py-20">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-rif-seafoam/30 text-rif-ocean">

                        <svg class="h-8 w-8" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.6">
                            <path d="M4 7h16v13H4z"/>
                            <path d="M8 7V4h8v3M8 12h8"/>
                        </svg>

                    </div>

                    <h3 class="mt-6 font-display text-2xl font-bold text-rif-ocean">
                        Your catalog is empty
                    </h3>

                    <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-rif-muted">
                        You haven't added any products yet.
                        Start building your catalog and introduce your cooperative's
                        products to customers across Morocco and beyond.
                    </p>

                    <a
                        href="{{ route('cooperative.products.create') }}"
                        class="mt-7 inline-flex items-center justify-center gap-2 rounded-full bg-rif-ocean px-6 py-3 text-sm font-bold text-white transition hover:bg-rif-teal"
                    >

                        <svg class="h-4 w-4" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>

                        Add Your First Product
                    </a>

                </div>

            @endif

        </div>
    </section>

</x-app-layout>
