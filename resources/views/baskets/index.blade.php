
<x-app-layout>

    <section class="min-h-screen bg-[#F8F6EF]">

        {{-- Page Header --}}
        <div class="bg-[#173D30] px-6 py-16 md:py-24">
            <div class="mx-auto max-w-7xl">

                <p class="mb-5 text-sm font-semibold uppercase tracking-[0.25em] text-[#D4A373]">
                    Gifts from the Rif
                </p>

                <h1 class="font-serif text-4xl text-white md:text-6xl">
                    Gift Baskets
                </h1>

                <p class="mt-6 max-w-2xl text-lg leading-8 text-white/75">
                    Share the warmth of the Rif with carefully selected products
                    from our local cooperatives.
                </p>

            </div>
        </div>

        {{-- Baskets --}}
        <div class="mx-auto max-w-7xl px-6 py-16">

            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">

                <div>
                    <p class="mb-2 text-sm font-semibold uppercase tracking-widest text-[#A47B45]">
                        Our collection
                    </p>

                    <h2 class="font-serif text-3xl text-[#173D30] md:text-4xl">
                        Discover our baskets
                    </h2>
                </div>

                <p class="text-sm text-[#738078]">
                    {{ $baskets->count() }} Baskets
                </p>

            </div>

            @if($baskets->isNotEmpty())

                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach($baskets as $basket)

                        <article class="overflow-hidden rounded-3xl border border-[#E3E0D4] bg-white">

                            {{-- Basket Image --}}
                            @if($basket->image)
                                <img
                                    src="{{ asset('storage/' . $basket->image) }}"
                                    alt="{{ $basket->name }}"
                                    class="h-72 w-full object-cover"
                                >
                            @else
                                <div class="flex h-72 items-center justify-center bg-[#EAE7DA]">
                                    <span class="text-7xl">🎁</span>
                                </div>
                            @endif

                            <div class="p-7">

                                <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-[#A47B45]">
                                    Gift Basket
                                </p>

                                <h3 class="mb-3 font-serif text-2xl text-[#173D30]">
                                    {{ $basket->name }}
                                </h3>

                                <p class="mb-5 min-h-16 text-sm leading-7 text-[#738078]">
                                    {{ $basket->description ?: 'A special selection of authentic products from the Rif.' }}
                                </p>

                                {{-- Products --}}
                                <div class="mb-6 border-t border-[#E3E0D4] pt-5">

                                    <p class="mb-3 text-sm font-semibold text-[#173D30]">
                                        What's inside?
                                    </p>

                                    @forelse($basket->products as $product)

                                        <div class="mb-2 flex items-center justify-between gap-3 text-sm text-[#738078]">
                                            <span>{{ $product->name }}</span>
                                            <span class="text-[#173D30]">
                                                × {{ $product->pivot->quantity }}
                                            </span>
                                        </div>

                                    @empty

                                        <p class="text-sm text-[#89948A]">
                                            Products will be added soon.
                                        </p>

                                    @endforelse

                                </div>

                                {{-- Cooperative --}}
                                <p class="mb-5 text-sm text-[#738078]">
                                    By
                                    <span class="font-semibold text-[#477A55]">
                                        {{ $basket->cooperative->name }}
                                    </span>
                                </p>

                                {{-- Price --}}
                                <div class="flex items-center justify-between border-t border-[#E3E0D4] pt-5">

                                    <p class="text-xl font-semibold text-[#173D30]">
                                        {{ number_format((float) $basket->price, 2) }}
                                        <span class="text-sm">MAD</span>
                                    </p>

                                    <span class="rounded-full bg-[#E8EBDD] px-4 py-2 text-xs font-semibold text-[#477A55]">
                                        Gift Collection
                                    </span>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                {{-- Empty State --}}
                <div class="rounded-3xl border border-dashed border-[#D8D8C9] bg-white/60 px-6 py-20 text-center">

                    <div class="mb-6 text-6xl">🎁</div>

                    <h3 class="mb-4 font-serif text-3xl text-[#173D30]">
                        Something special is coming.
                    </h3>

                    <p class="mx-auto max-w-xl leading-8 text-[#738078]">
                        Our cooperatives are preparing beautiful gift baskets
                        filled with authentic products from the Rif.
                    </p>

                    <a
                        href="{{ route('products.index') }}"
                        class="mt-8 inline-flex rounded-full bg-[#173D30] px-8 py-4 font-semibold text-white transition hover:bg-[#285A43]"
                    >
                        Explore Products
                    </a>

                </div>

            @endif

        </div>

    </section>

</x-app-layout>
