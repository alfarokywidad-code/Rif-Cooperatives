
<x-app-layout>
    <section class="min-h-screen bg-[#F5F0E6]">

        {{-- Page Header --}}
        <div class="relative overflow-hidden bg-[#123B4A]">
            <div class="pointer-events-none absolute -right-20 -top-24 h-80 w-80 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -right-10 -top-14 h-60 w-60 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-[#168C91]/10 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl px-6 py-16 sm:px-8 md:py-24 lg:px-10">
                <div class="max-w-3xl">
                    <p class="mb-5 flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-[#A8DCD3]">
                        <span class="h-px w-8 bg-[#A8DCD3]"></span>
                        The people behind the products
                    </p>

                    <h1 class="font-display text-4xl font-bold leading-tight text-white sm:text-5xl md:text-6xl">
                        Meet the heart of the
                        <span class="text-[#A8DCD3]">Rif.</span>
                    </h1>

                    <p class="mt-6 max-w-2xl text-base leading-8 text-white/75 sm:text-lg">
                        Discover the people preserving the traditions, craftsmanship
                        and authentic flavours of our region, one creation at a time.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a href="{{ route('products.index') }}"
                           class="rif-btn-primary inline-flex items-center gap-2">
                            Explore products
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none"
                                 stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </a>

                        <span class="text-sm font-medium text-white/65">
                            Local roots. Authentic creations.
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cooperatives --}}
        <div class="mx-auto max-w-7xl px-6 py-16 sm:px-8 lg:px-10">

            {{-- Section Heading --}}
            <div class="mb-10 flex flex-wrap items-end justify-between gap-5">
                <div>
                    <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-[#66834D]">
                        Local artisans
                    </p>

                    <h2 class="font-display text-3xl font-bold text-[#123B4A] sm:text-4xl">
                        Discover their stories
                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-[#68797B]">
                        Every cooperative has a story, a tradition and something special to share.
                    </p>
                </div>

                <div class="rounded-full border border-[#E2E9E6] bg-white px-5 py-3">
                    <span class="text-sm font-bold text-[#123B4A]">
                        {{ $cooperatives->count() }}
                    </span>
                    <span class="ml-1 text-sm font-medium text-[#68797B]">
                        Cooperatives
                    </span>
                </div>
            </div>

            @if($cooperatives->isNotEmpty())

                <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach($cooperatives as $cooperative)

                        <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            {{-- Cover Image --}}
                            <a href="{{ route('cooperatives.show', $cooperative) }}"
                               class="relative block overflow-hidden bg-[#EAF3F0]">
                                @if($cooperative->cover_photo)
                                    <img
                                        src="{{ asset('storage/' . $cooperative->cover_photo) }}"
                                        alt="{{ $cooperative->name }}"
                                        loading="lazy"
                                        class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-105"
                                    >
                                @else
                                    <div class="flex aspect-[4/3] items-center justify-center bg-[#EAF3F0]">
                                        <svg viewBox="0 0 24 24" class="h-16 w-16 text-[#168C91]/60"
                                             fill="none" stroke="currentColor" stroke-width="1.2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M3 20h18M5 20V9l7-5 7 5v11M9 20v-6h6v6M8 10h.01M16 10h.01"/>
                                        </svg>
                                    </div>
                                @endif

                                @if($cooperative->is_featured)
                                    <span class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full bg-white/95 px-3 py-2 text-[11px] font-bold uppercase tracking-wider text-[#123B4A] shadow-sm">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#66834D]"></span>
                                        Featured
                                    </span>
                                @endif
                            </a>

                            {{-- Card Content --}}
                            <div class="flex flex-1 flex-col p-6 sm:p-7">

                                @if($cooperative->women_led)
                                    <span class="mb-4 inline-flex w-fit items-center gap-2 rounded-full bg-[#F0F4E9] px-3 py-1.5 text-xs font-bold text-[#66834D]">
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5"
                                             fill="none" stroke="currentColor" stroke-width="1.8">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 12v9m-3-3h6"/>
                                        </svg>
                                        Women-led
                                    </span>
                                @endif

                                <h3 class="font-display text-2xl font-bold leading-snug text-[#123B4A] transition group-hover:text-[#168C91]">
                                    {{ $cooperative->name }}
                                </h3>

                                <p class="mt-3 flex items-center gap-2 text-sm font-medium text-[#68797B]">
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-[#168C91]"
                                         fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                        <circle cx="12" cy="10" r="2.5"/>
                                    </svg>
                                    {{ $cooperative->village }}
                                </p>

                                <p class="mt-5 flex-1 text-sm leading-7 text-[#68797B]">
                                    {{ \Illuminate\Support\Str::limit($cooperative->story, 125) }}
                                </p>

                                {{-- Card Footer --}}
                                <div class="mt-6 flex items-center justify-between border-t border-[#E2E9E6] pt-5">
                                    <div>
                                        <p class="font-display text-2xl font-bold text-[#123B4A]">
                                            {{ $cooperative->products_count }}
                                        </p>
                                        <p class="mt-1 text-xs font-medium text-[#68797B]">
                                            Products
                                        </p>
                                    </div>

                                    <a href="{{ route('cooperatives.show', $cooperative) }}"
                                       class="rif-btn-primary inline-flex items-center gap-2 px-5 py-3 text-sm">
                                        Discover
                                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none"
                                             stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M5 12h14m-6-6 6 6-6 6"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>

                    @endforeach

                </div>

            @else

                {{-- Empty State --}}
                <div class="rounded-2xl border border-dashed border-[#D6B98C] bg-white px-6 py-20 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#EAF3F0] text-[#168C91]">
                        <svg viewBox="0 0 24 24" class="h-8 w-8"
                             fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 20h18M5 20V9l7-5 7 5v11M9 20v-6h6v6"/>
                        </svg>
                    </div>

                    <p class="mt-6 text-xs font-bold uppercase tracking-[0.18em] text-[#66834D]">
                        Coming together
                    </p>

                    <h3 class="mt-3 font-display text-3xl font-bold text-[#123B4A]">
                        Our stories are waiting to be told.
                    </h3>

                    <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-[#68797B]">
                        We are welcoming local cooperatives to our marketplace.
                        Soon, you will discover the people and traditions behind every product.
                    </p>

                    <a href="{{ route('products.index') }}"
                       class="rif-btn-primary mt-8 inline-flex items-center gap-2">
                        Explore products
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </a>
                </div>

            @endif

        </div>
    </section>
</x-app-layout>
