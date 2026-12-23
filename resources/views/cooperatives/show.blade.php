
<x-app-layout>

    <section class="min-h-screen bg-[#F8F6EF]">

        {{-- Cooperative Cover --}}
        <div class="relative bg-[#173D30]">

            @if($cooperative->cover_photo)
                <img
                    src="{{ asset('storage/' . $cooperative->cover_photo) }}"
                    alt="{{ $cooperative->name }}"
                    class="h-[350px] w-full object-cover opacity-50 md:h-[480px]"
                >
            @else
                <div class="flex h-[350px] items-center justify-center bg-[#294E3D] md:h-[480px]">
                    <span class="text-8xl">🏡</span>
                </div>
            @endif

            <div class="absolute inset-0 flex items-end bg-gradient-to-t from-[#102D23]/90 via-[#173D30]/20 to-transparent">
                <div class="mx-auto w-full max-w-7xl px-6 pb-12 md:pb-16">

                    <p class="mb-4 text-sm font-semibold uppercase tracking-[0.25em] text-[#D4A373]">
                        A story from the Rif
                    </p>

                    <h1 class="font-serif text-4xl text-white md:text-6xl">
                        {{ $cooperative->name }}
                    </h1>

                    <p class="mt-5 text-lg text-white/80">
                        📍 {{ $cooperative->village }}
                    </p>

                </div>
            </div>

        </div>

        <div class="mx-auto max-w-7xl px-6 py-16">

            {{-- Cooperative Information --}}
            <div class="grid gap-12 lg:grid-cols-[1.5fr_1fr]">

                <div>

                    <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-[#A47B45]">
                        Our story
                    </p>

                    <h2 class="mb-7 font-serif text-3xl text-[#173D30] md:text-4xl">
                        Rooted in tradition, made with care.
                    </h2>

                    <div class="text-base leading-9 text-[#68766D]">
                        {{ $cooperative->story ?: 'This cooperative is part of the growing community of local producers in the Rif.' }}
                    </div>

                </div>

                {{-- Cooperative Facts --}}
                <div class="rounded-3xl border border-[#E3E0D4] bg-white p-8">

                    <h3 class="mb-7 font-serif text-2xl text-[#173D30]">
                        At a glance
                    </h3>

                    <div class="space-y-6">

                        <div class="border-b border-[#E3E0D4] pb-5">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-[#A47B45]">
                                Founded
                            </p>
                            <p class="text-xl font-semibold text-[#173D30]">
                                {{ $cooperative->founded_year ?: 'Not specified' }}
                            </p>
                        </div>

                        <div class="border-b border-[#E3E0D4] pb-5">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-[#A47B45]">
                                Members
                            </p>
                            <p class="text-xl font-semibold text-[#173D30]">
                                {{ $cooperative->members_count ?: 'Not specified' }}
                            </p>
                        </div>

                        <div class="border-b border-[#E3E0D4] pb-5">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-[#A47B45]">
                                Location
                            </p>
                            <p class="text-xl font-semibold text-[#173D30]">
                                {{ $cooperative->village }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-[#A47B45]">
                                Community
                            </p>

                            <p class="text-base font-semibold text-[#173D30]">
                                {{ $cooperative->women_led ? 'Women-led cooperative' : 'Local cooperative' }}
                            </p>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Products --}}
            <div class="mt-24">

                <div class="mb-10">
                    <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-[#A47B45]">
                        Made by this cooperative
                    </p>

                    <h2 class="font-serif text-3xl text-[#173D30] md:text-4xl">
                        Our Products
                    </h2>
                </div>

                @if($cooperative->products->isNotEmpty())

                    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">

                        @foreach($cooperative->products as $product)

                            <article class="overflow-hidden rounded-3xl border border-[#E3E0D4] bg-white">

                                @if($product->image)
                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="h-64 w-full object-cover"
                                    >
                                @else
                                    <div class="flex h-64 items-center justify-center bg-[#EAE7DA]">
                                        <span class="text-6xl">🌿</span>
                                    </div>
                                @endif

                                <div class="p-6">

                                    <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-[#A47B45]">
                                        {{ $product->category?->name ?? 'Rif Collection' }}
                                    </p>

                                    <h3 class="mb-3 font-serif text-2xl text-[#173D30]">
                                        {{ $product->name }}
                                    </h3>

                                    <p class="mb-5 text-sm leading-7 text-[#738078]">
                                        {{ \Illuminate\Support\Str::limit($product->description, 100) }}
                                    </p>

                                    <div class="flex items-center justify-between">

                                        <p class="text-lg font-semibold text-[#173D30]">
                                            {{ number_format((float) $product->price, 2) }} MAD
                                        </p>

                                        <a
                                            href="{{ route('products.show', $product) }}"
                                            class="text-sm font-semibold text-[#477A55] hover:text-[#173D30]"
                                        >
                                            View Product →
                                        </a>

                                    </div>

                                </div>

                            </article>

                        @endforeach

                    </div>

                @else

                    <p class="rounded-2xl bg-white p-10 text-center text-[#738078]">
                        This cooperative has not added any products yet.
                    </p>

                @endif

            </div>

            {{-- Gift Baskets --}}
            <div class="mt-24">

                <div class="mb-10">
                    <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-[#A47B45]">
                        Thoughtful gifts
                    </p>

                    <h2 class="font-serif text-3xl text-[#173D30] md:text-4xl">
                        Gift Baskets
                    </h2>
                </div>

                @if($cooperative->baskets->isNotEmpty())

                    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">

                        @foreach($cooperative->baskets as $basket)

                            <article class="overflow-hidden rounded-3xl border border-[#E3E0D4] bg-white">

                                @if($basket->image)
                                    <img
                                        src="{{ asset('storage/' . $basket->image) }}"
                                        alt="{{ $basket->name }}"
                                        class="h-64 w-full object-cover"
                                    >
                                @else
                                    <div class="flex h-64 items-center justify-center bg-[#EAE7DA]">
                                        <span class="text-6xl">🎁</span>
                                    </div>
                                @endif

                                <div class="p-6">

                                    <h3 class="mb-3 font-serif text-2xl text-[#173D30]">
                                        {{ $basket->name }}
                                    </h3>

                                    <p class="mb-5 text-sm leading-7 text-[#738078]">
                                        {{ \Illuminate\Support\Str::limit($basket->description, 100) }}
                                    </p>

                                    <p class="text-lg font-semibold text-[#173D30]">
                                        {{ number_format((float) $basket->price, 2) }} MAD
                                    </p>

                                </div>

                            </article>

                        @endforeach

                    </div>

                @else

                    <p class="rounded-2xl bg-white p-10 text-center text-[#738078]">
                        No gift baskets available from this cooperative yet.
                    </p>

                @endif

            </div>

        </div>

    </section>

</x-app-layout>
