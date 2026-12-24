<x-app-layout>

    {{-- SHOP HERO --}}
    <section class="relative overflow-hidden bg-rif-ocean">
        <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-rif-teal/20 blur-3xl"></div>
        <div class="absolute -bottom-32 left-1/4 h-80 w-80 rounded-full bg-rif-seafoam/10 blur-3xl"></div>

        <div class="rif-container relative py-10 sm:py-12 lg:py-14">
            <div class="max-w-3xl">

                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 text-sm font-medium text-white/65 transition hover:text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m15 18-6-6 6-6"/>
                    </svg>
                    Back to Home
                </a>

                <p class="mt-5 text-xs font-bold uppercase tracking-[0.28em] text-rif-seafoam">
                    Discover the Rif
                </p>

                <h1 class="mt-4 font-display text-4xl font-bold leading-tight text-white sm:text-5xl lg:text-6xl">
                    Products with
                    <span class="text-rif-seafoam">a story to tell.</span>
                </h1>

                <p class="mt-4 max-w-2xl text-base leading-7 text-white/70 sm:text-lg">
                    Explore authentic products crafted with care by local
                    cooperatives. Every item carries a piece of the Rif's
                    heritage, traditions and natural beauty.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-6 text-sm text-white/75">

                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-rif-seafoam" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3 4.5 7v5c0 4.5 3.2 7.7 7.5 9 4.3-1.3 7.5-4.5 7.5-9V7L12 3Z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        Authentic local products
                    </div>

                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-rif-seafoam" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        Supporting cooperatives
                    </div>

                </div>
            </div>
        </div>
    </section>


    {{-- PRODUCTS COLLECTION --}}
    <section class="rif-section bg-rif-ivory">
        <div class="rif-container">

            {{-- Section Heading --}}
            <div class="mb-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

                <div>
                    <p class="rif-eyebrow">Our collection</p>

                    <h2 class="rif-section-title mt-3">
                        Explore our products
                    </h2>

                    <p class="rif-section-description mt-3">
                        Discover the taste and craftsmanship of the Rif.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-3 rounded-full border border-rif-ocean/15 bg-white px-5 py-3 shadow-sm">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-rif-seafoam/40 text-rif-ocean">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M6 4h12l1 4H5l1-4Z"/>
                            <path d="M5 8v12h14V8M9 12h6"/>
                        </svg>
                    </span>

                    <span class="text-sm font-semibold text-rif-ocean">
                        {{ $products->total() }}
                        {{ $products->total() === 1 ? 'Product' : 'Products' }}
                    </span>
                </div>

            </div>


            {{-- Products Grid --}}
            @if($products->isNotEmpty())

                <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach($products as $product)

                        <article class="group overflow-hidden rounded-2xl border border-rif-ocean/15 bg-white shadow-[0_6px_20px_rgba(18,59,74,0.08)] transition duration-300 hover:-translate-y-1 hover:border-rif-teal/40 hover:shadow-[0_14px_32px_rgba(18,59,74,0.14)]">

                            {{-- Product Image --}}
                            <div class="relative aspect-[4/3] overflow-hidden bg-rif-seafoam/20">

                                @if($product->image)

                                    <img
                                        src="{{ asset('storage/' . ltrim($product->image, '/')) }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                                    >

                                @else

                                    <div class="flex h-full flex-col items-center justify-center gap-3 text-rif-muted">
                                        <svg class="h-14 w-14 text-rif-teal/60" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.4">
                                            <path d="M8 36 20 17l7 10 5-7 8 16H8Z"/>
                                            <path d="M8 40h32"/>
                                            <circle cx="33" cy="13" r="4"/>
                                        </svg>

                                        <span class="text-xs font-medium">
                                            Product image coming soon
                                        </span>
                                    </div>

                                @endif

                                {{-- Product Badge --}}
                                <div class="absolute left-4 top-4">
                                    <span class="inline-flex items-center rounded-full bg-rif-ocean/90 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.16em] text-white shadow-sm backdrop-blur">
                                        Rif Original
                                    </span>
                                </div>

                                {{-- Stock Status --}}
                                @if($product->stock <= 0)

                                    <div class="absolute right-4 top-4">
                                        <span class="rounded-full bg-white px-3 py-2 text-xs font-semibold text-rif-terracotta shadow-sm">
                                            Out of stock
                                        </span>
                                    </div>

                                @elseif($product->stock < 5)

                                    <div class="absolute right-4 top-4">
                                        <span class="rounded-full bg-rif-terracotta px-3 py-2 text-xs font-semibold text-white shadow-sm">
                                            Only {{ $product->stock }} left
                                        </span>
                                    </div>

                                @endif

                            </div>


                            {{-- Product Information --}}
                            <div class="p-6">

                                {{-- Category --}}
                                <div class="flex items-center justify-between gap-3">

                                    <p class="text-xs font-bold uppercase tracking-[0.17em] text-rif-olive">
                                        {{ $product->category?->name ?? 'Local Product' }}
                                    </p>

                                    @if($product->stock > 0 && $product->stock >= 5)

                                        <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-rif-olive">
                                            <span class="h-1.5 w-1.5 rounded-full bg-rif-olive"></span>
                                            Available
                                        </span>

                                    @endif

                                </div>


                                {{-- Name --}}
                                <h3 class="mt-3 font-display text-2xl font-bold leading-snug text-rif-ocean transition group-hover:text-rif-teal">
                                    {{ $product->name }}
                                </h3>


                                {{-- Description --}}
                                <p class="mt-3 line-clamp-2 min-h-12 text-sm leading-6 text-rif-muted">
                                    {{ $product->description }}
                                </p>


                                {{-- Labels --}}
                                @if($product->labels->isNotEmpty())

                                    <div class="mt-4 flex flex-wrap gap-2">

                                        @foreach($product->labels->take(2) as $label)

                                            <span class="rounded-full border border-rif-line bg-rif-ivory px-3 py-1 text-[10px] font-semibold text-rif-ink">
                                                {{ $label->name }}
                                            </span>

                                        @endforeach

                                    </div>

                                @endif


                                {{-- Price and Cooperative --}}
                                <div class="mt-6 border-t border-rif-ocean/10 pt-5">

                                    <p class="mb-4 flex items-center gap-2 text-xs text-rif-muted">
                                        <svg class="h-4 w-4 text-rif-teal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                        </svg>

                                        By {{ $product->cooperative->name }}
                                    </p>

                                    <div class="flex items-center justify-between gap-3">

                                        <div>
                                            <p class="text-xs text-rif-muted">
                                                Price
                                            </p>

                                            <p class="mt-1 text-xl font-bold tabular-nums text-rif-ocean">
                                                {{ number_format((float) $product->price, 2) }}

                                                <span class="text-sm font-semibold">
                                                    MAD
                                                </span>
                                            </p>
                                        </div>

                                        <a
                                            href="{{ route('products.show', $product) }}"
                                            class="inline-flex items-center gap-2 rounded-full bg-rif-ocean px-5 py-3 text-sm font-semibold text-white transition hover:bg-rif-teal"
                                        >
                                            View Product

                                            <svg class="h-4 w-4 transition group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path d="M5 12h14m-6-6 6 6-6 6"/>
                                            </svg>
                                        </a>

                                    </div>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>


                {{-- Pagination --}}
                @if($products->hasPages())

                    <div class="mt-10">
                        {{ $products->links() }}
                    </div>

                @endif

            @else

                {{-- Empty State --}}
                <div class="rounded-3xl border border-dashed border-rif-ocean/20 bg-white px-6 py-20 text-center shadow-sm">

                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-rif-seafoam/30 text-rif-ocean">
                        <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M6 4h12l1 4H5l1-4Z"/>
                            <path d="M5 8v12h14V8M9 12h6"/>
                        </svg>
                    </div>

                    <p class="rif-eyebrow mt-6">
                        Coming soon
                    </p>

                    <h3 class="mt-3 font-display text-3xl font-bold text-rif-ocean">
                        Something wonderful is on its way.
                    </h3>

                    <p class="mx-auto mt-4 max-w-lg text-sm leading-7 text-rif-muted">
                        Our local cooperatives are preparing their products.
                        Please come back soon to discover the treasures of the Rif.
                    </p>

                    <a
                        href="{{ route('home') }}"
                        class="rif-btn-primary mt-8"
                    >
                        Back to Home
                    </a>

                </div>

            @endif

        </div>
    </section>

</x-app-layout>
