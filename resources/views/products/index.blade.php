<x-app-layout>

    <section class="bg-[#F8F6EF] min-h-screen">

        {{-- Page Header --}}
        <div class="bg-[#173D30] px-6 py-20 md:py-28">
            <div class="mx-auto max-w-7xl">
                <p class="mb-5 text-sm font-semibold uppercase tracking-[0.3em] text-[#D4A373]">
                    Discover the Rif
                </p>

                <h1 class="font-['Playfair_Display'] text-5xl font-bold leading-tight text-white md:text-7xl">
                    Products with<br>
                    <span class="text-[#A7C957]">a story to tell.</span>
                </h1>

                <p class="mt-7 max-w-2xl text-lg leading-8 text-white/75">
                    Explore authentic products crafted with care by local
                    cooperatives in the beautiful Rif region.
                </p>
            </div>
        </div>

        {{-- Products Section --}}
        <div class="mx-auto max-w-7xl px-6 py-16 md:py-20">

            <div class="mb-12 flex flex-col justify-between gap-5 md:flex-row md:items-end">

                <div>
                    <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-[#A7A65A]">
                        Our collection
                    </p>

                    <h2 class="font-['Playfair_Display'] text-4xl font-bold text-[#173D30] md:text-5xl">
                        Explore our products
                    </h2>

                    <p class="mt-4 text-base text-[#647067]">
                        Discover the taste and craftsmanship of the Rif.
                    </p>
                </div>

                <div class="rounded-full border border-[#DADFD2] bg-white px-6 py-3 text-sm font-semibold text-[#173D30]">
                    {{ $products->count() }} Products
                </div>

            </div>

            @if($products->isNotEmpty())

                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                    @foreach($products as $product)

                        <article class="group overflow-hidden rounded-2xl border border-[#E9E5D9] bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                            {{-- Product Image --}}
                            <div class="relative h-72 overflow-hidden bg-[#EEECE2]">

                                @if($product->image)
                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-110"
                                    >
                                @else
                                    <div class="flex h-full items-center justify-center">
                                        <span class="text-6xl">🌿</span>
                                    </div>
                                @endif

                                <div class="absolute left-4 top-4 rounded-full bg-[#173D30] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white">
                                    Rif Original
                                </div>

                            </div>

                            {{-- Product Information --}}
                            <div class="p-6">

                                <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-[#A7A65A]">
                                    {{ $product->category?->name ?? 'Local Product' }}
                                </p>

                                <h3 class="font-['Playfair_Display'] text-2xl font-bold text-[#173D30]">
                                    {{ $product->name }}
                                </h3>

                                <p class="mt-3 line-clamp-2 min-h-12 text-sm leading-6 text-[#737B73]">
                                    {{ $product->description }}
                                </p>

                                <div class="mt-5 border-t border-[#EEECE2] pt-5">

                                    <p class="mb-2 text-xs text-[#737B73]">
                                        By {{ $product->cooperative->name }}
                                    </p>

                                    <div class="flex items-center justify-between gap-3">

                                        <p class="text-xl font-bold text-[#173D30]">
                                            {{ number_format((float) $product->price, 2) }}
                                            <span class="text-sm font-medium">MAD</span>
                                        </p>

                                        <a
                                            href="{{ route('products.show', $product) }}"
                                            class="rounded-full bg-[#173D30] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#285B46]"
                                        >
                                            View Product
                                        </a>

                                    </div>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="rounded-3xl border border-dashed border-[#DADFD2] bg-white px-6 py-24 text-center">

                    <div class="mb-6 text-6xl">🌿</div>

                    <h3 class="font-['Playfair_Display'] text-3xl font-bold text-[#173D30]">
                        Something wonderful is coming.
                    </h3>

                    <p class="mx-auto mt-4 max-w-lg leading-7 text-[#737B73]">
                        Our local cooperatives are preparing their products.
                        Please come back soon to discover the treasures of the Rif.
                    </p>

                    <a
                        href="{{ route('home') }}"
                        class="mt-8 inline-block rounded-full bg-[#173D30] px-8 py-4 font-semibold text-white transition hover:bg-[#285B46]"
                    >
                        Back to Home
                    </a>

                </div>

            @endif

        </div>

    </section>
</x-app-layout>
