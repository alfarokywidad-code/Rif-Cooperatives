
<x-app-layout>

    {{-- SHOP PAGE --}}
    <section class="bg-rif-ivory">

        {{-- Compact Shop Header --}}
        <div class="border-b border-rif-line bg-white">
            <div class="rif-container py-7 sm:py-9">

                {{-- Breadcrumb --}}
                <nav class="mb-5 flex items-center gap-2 text-xs text-rif-muted">
                    <a href="{{ route('home') }}" class="transition hover:text-rif-teal">
                        Home
                    </a>

                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>

                    <span class="font-semibold text-rif-ocean">Shop</span>
                </nav>

                <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-rif-teal">
                            RIF COOPERATIVES MARKETPLACE
                        </p>

                        <h1 class="mt-2 font-display text-3xl font-bold text-rif-ocean sm:text-4xl">
                            Shop local treasures
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-6 text-rif-muted">
                            Discover authentic products made with care by
                            cooperatives across the Rif.
                        </p>
                    </div>

                    {{-- Small decorative brand element --}}
                    <div class="hidden items-center gap-3 rounded-2xl border border-rif-line bg-rif-ivory px-5 py-4 sm:flex">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-rif-ocean text-rif-seafoam">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <path d="M3 17 9 7l4 6 3-4 5 8H3Z"/>
                                <path d="M3 20h18"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-sm font-bold text-rif-ocean">Made in the Rif</p>
                            <p class="mt-1 text-xs text-rif-muted">Rooted in local heritage</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>


        {{-- Products Section --}}
        <div class="rif-container py-10 sm:py-12">

            {{-- Products Toolbar --}}
            <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">

                <div>
                    <h2 class="font-display text-2xl font-bold text-rif-ocean">
                        All Products
                    </h2>

                    <p class="mt-1 text-sm text-rif-muted">
                        Explore our collection of local products.
                    </p>
                </div>

                <div class="flex items-center gap-2 text-sm text-rif-muted">
                    <svg class="h-4 w-4 text-rif-teal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M6 4h12l1 4H5l1-4Z"/>
                        <path d="M5 8v12h14V8M9 12h6"/>
                    </svg>

                    <span>
                        <strong class="font-bold text-rif-ocean">{{ $products->count() }}</strong>
                        {{ $products->count() === 1 ? 'product' : 'products' }}
                    </span>
                </div>

            </div>


            {{-- Products Grid --}}
            @if($products->isNotEmpty())

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:gap-7">

                    @foreach($products as $product)

                        <article class="group overflow-hidden rounded-2xl border border-rif-line bg-white transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            {{-- Product Image --}}
                            <a href="{{ route('products.show', $product) }}"
                               class="relative block aspect-[4/3] overflow-hidden bg-[#EDF3F0]">

                                @if($product->image)

                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    >

                                @else

                                    <div class="flex h-full flex-col items-center justify-center gap-3 text-rif-muted">

                                        <svg class="h-12 w-12 text-rif-teal/60" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.4">
                                            <rect x="5" y="7" width="38" height="34" rx="4"/>
                                            <circle cx="17" cy="18" r="4"/>
                                            <path d="m7 36 12-12 8 8 6-6 8 10"/>
                                        </svg>

                                        <span class="text-xs font-medium">
                                            Image coming soon
                                        </span>

                                    </div>

                                @endif


                                {{-- Stock Badge --}}
                                @if($product->stock <= 0)

                                    <span class="absolute right-3 top-3 rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-rif-terracotta shadow-sm">
                                        Out of stock
                                    </span>

                                @elseif($product->stock < 5)

                                    <span class="absolute right-3 top-3 rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-rif-terracotta shadow-sm">
                                        Only {{ $product->stock }} left
                                    </span>

                                @endif

                            </a>


                            {{-- Product Details --}}
                            <div class="p-5">

                                {{-- Category and Availability --}}
                                <div class="flex min-h-5 items-center justify-between gap-3">

                                    <span class="truncate text-[11px] font-bold uppercase tracking-[0.14em] text-rif-olive">
                                        {{ $product->category?->name ?? 'Local Product' }}
                                    </span>

                                    @if($product->stock >= 5)
                                        <span class="flex shrink-0 items-center gap-1.5 text-[11px] font-medium text-rif-olive">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rif-olive"></span>
                                            In stock
                                        </span>
                                    @endif

                                </div>


                                {{-- Product Name --}}
                                <a href="{{ route('products.show', $product) }}">
                                    <h3 class="mt-3 min-h-[3.5rem] font-display text-xl font-bold leading-snug text-rif-ocean transition group-hover:text-rif-teal">
                                        {{ $product->name }}
                                    </h3>
                                </a>


                                {{-- Product Description --}}
                                <p class="mt-2 min-h-[2.75rem] text-sm leading-6 text-rif-muted">
                                    {{ \Illuminate\Support\Str::limit($product->description, 85) }}
                                </p>


                                {{-- Product Labels --}}
                                @if($product->labels->isNotEmpty())
                                    <div class="mt-3 flex min-h-7 flex-wrap gap-2">

                                        @foreach($product->labels->take(2) as $label)

                                            <span class="rounded-md bg-rif-ivory px-2.5 py-1 text-[10px] font-semibold text-rif-muted">
                                                {{ $label->name }}
                                            </span>

                                        @endforeach

                                    </div>
                                @else
                                    <div class="mt-3 min-h-7"></div>
                                @endif


                                {{-- Cooperative --}}
                                <div class="mt-4 flex items-center gap-2 border-t border-rif-line pt-4">

                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rif-seafoam/40 text-rif-ocean">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <p class="text-[10px] text-rif-muted">
                                            Sold by
                                        </p>

                                        <p class="truncate text-xs font-semibold text-rif-ocean">
                                            {{ $product->cooperative->name }}
                                        </p>
                                    </div>

                                </div>


                                {{-- Price and Action --}}
                                <div class="mt-5 flex items-center justify-between gap-3">

                                    <div>
                                        <p class="text-[11px] text-rif-muted">
                                            Price
                                        </p>

                                        <p class="mt-1 whitespace-nowrap text-xl font-bold tabular-nums text-rif-ocean">
                                            {{ number_format((float) $product->price, 2) }}
                                            <span class="text-xs font-semibold">MAD</span>
                                        </p>
                                    </div>

                                    <a
                                        href="{{ route('products.show', $product) }}"
                                        class="inline-flex shrink-0 items-center gap-2 rounded-full bg-rif-ocean px-4 py-2.5 text-xs font-bold text-white transition hover:bg-rif-teal sm:px-5 sm:text-sm"
                                    >
                                        View Details

                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <path d="M5 12h14m-6-6 6 6-6 6"/>
                                        </svg>
                                    </a>

                                </div>

                            </div>
                        </article>

                    @endforeach

                </div>


                {{-- Pagination --}}
                @if(method_exists($products, 'links'))
                    <div class="mt-10">
                        {{ $products->links() }}
                    </div>
                @endif


            @else

                {{-- Empty State --}}
                <div class="rounded-2xl border border-rif-line bg-white px-6 py-20 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-rif-seafoam/30 text-rif-ocean">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <path d="M6 4h12l1 4H5l1-4Z"/>
                            <path d="M5 8v12h14V8M9 12h6"/>
                        </svg>
                    </div>

                    <h3 class="mt-6 font-display text-2xl font-bold text-rif-ocean">
                        No products available yet
                    </h3>

                    <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-rif-muted">
                        Our cooperatives are preparing their collections.
                        Please check back soon to discover the treasures of the Rif.
                    </p>

                    <a
                        href="{{ route('home') }}"
                        class="rif-btn-primary mt-7"
                    >
                        Back to Home
                    </a>

                </div>

            @endif

        </div>
    </section>

</x-app-layout>
