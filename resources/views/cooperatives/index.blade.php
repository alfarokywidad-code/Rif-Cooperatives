
<x-app-layout>

    <section class="min-h-screen bg-[#F8F6EF]">

        {{-- Page Header --}}
        <div class="bg-[#173D30] px-6 py-16 md:py-24">
            <div class="mx-auto max-w-7xl">

                <p class="mb-5 text-sm font-semibold uppercase tracking-[0.25em] text-[#D4A373]">
                    The people behind the products
                </p>

                <h1 class="font-serif text-4xl text-white md:text-6xl">
                    Our Cooperatives
                </h1>

                <p class="mt-6 max-w-2xl text-lg leading-8 text-white/75">
                    Meet the passionate people preserving the traditions,
                    craftsmanship and authentic flavours of the Rif.
                </p>

            </div>
        </div>

        {{-- Cooperatives --}}
        <div class="mx-auto max-w-7xl px-6 py-16">

            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">

                <div>
                    <p class="mb-2 text-sm font-semibold uppercase tracking-widest text-[#A47B45]">
                        Local artisans
                    </p>

                    <h2 class="font-serif text-3xl text-[#173D30] md:text-4xl">
                        Discover their stories
                    </h2>
                </div>

                <p class="text-sm text-[#738078]">
                    {{ $cooperatives->count() }} Cooperatives
                </p>

            </div>

            @if($cooperatives->isNotEmpty())

                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach($cooperatives as $cooperative)

                        <article class="overflow-hidden rounded-3xl border border-[#E3E0D4] bg-white">

                            {{-- Cover Image --}}
                            @if($cooperative->cover_photo)
                                <img
                                    src="{{ asset('storage/' . $cooperative->cover_photo) }}"
                                    alt="{{ $cooperative->name }}"
                                    class="h-64 w-full object-cover"
                                >
                            @else
                                <div class="flex h-64 items-center justify-center bg-[#EAE7DA]">
                                    <span class="text-7xl">🌿</span>
                                </div>
                            @endif

                            <div class="p-7">

                                @if($cooperative->is_featured)
                                    <span class="mb-4 inline-block rounded-full bg-[#F5E8D2] px-4 py-2 text-xs font-semibold text-[#98703F]">
                                        Featured Cooperative
                                    </span>
                                @endif

                                <h3 class="mb-3 font-serif text-2xl text-[#173D30]">
                                    {{ $cooperative->name }}
                                </h3>

                                <p class="mb-4 text-sm text-[#A47B45]">
                                    📍 {{ $cooperative->village }}
                                </p>

                                <p class="mb-6 leading-7 text-[#738078]">
                                    {{ \Illuminate\Support\Str::limit($cooperative->story, 130) }}
                                </p>

                                <div class="mb-6 flex items-center justify-between border-t border-[#E3E0D4] pt-5">

                                    <div>
                                        <p class="text-2xl font-semibold text-[#173D30]">
                                            {{ $cooperative->products_count }}
                                        </p>
                                        <p class="text-xs text-[#89948A]">
                                            Products
                                        </p>
                                    </div>

                                    @if($cooperative->women_led)
                                        <span class="rounded-full bg-[#E8EBDD] px-4 py-2 text-xs font-semibold text-[#477A55]">
                                            Women-led
                                        </span>
                                    @endif

                                </div>

                                <a
                                    href="{{ route('cooperatives.show', $cooperative) }}"
                                    class="inline-flex w-full items-center justify-center rounded-full bg-[#173D30] px-6 py-4 font-semibold text-white transition hover:bg-[#285A43]"
                                >
                                    Discover Cooperative
                                </a>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="rounded-3xl border border-dashed border-[#D8D8C9] bg-white/60 px-6 py-20 text-center">

                    <div class="mb-6 text-6xl">🏡</div>

                    <h3 class="mb-4 font-serif text-3xl text-[#173D30]">
                        Our stories are waiting to be told.
                    </h3>

                    <p class="mx-auto max-w-xl leading-8 text-[#738078]">
                        We are welcoming local cooperatives to our marketplace.
                        Soon, you will discover the people and traditions behind every product.
                    </p>

                </div>

            @endif

        </div>

    </section>

</x-app-layout>
