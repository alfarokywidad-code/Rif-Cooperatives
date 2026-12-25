
<x-app-layout>
    <section class="min-h-screen bg-[#F5F0E6]">

        {{-- Cooperative Hero --}}
        <div class="relative isolate overflow-hidden bg-[#123B4A]">

            {{-- Cover Image --}}
            @if($cooperative->cover_photo)
                <img
                    src="{{ asset('storage/' . $cooperative->cover_photo) }}"
                    alt="{{ $cooperative->name }}"
                    class="absolute inset-0 h-full w-full object-cover"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-[#123B4A]/95 via-[#123B4A]/75 to-[#123B4A]/35"></div>
            @else
                <div class="absolute inset-0 bg-gradient-to-br from-[#123B4A] via-[#164C58] to-[#168C91]/50"></div>
            @endif

            <div class="pointer-events-none absolute -right-20 -top-24 h-80 w-80 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -right-10 -top-14 h-60 w-60 rounded-full border border-white/10"></div>

            <div class="relative mx-auto flex min-h-[390px] max-w-7xl items-end px-6 pb-12 pt-20 sm:px-8 md:min-h-[470px] md:pb-16 lg:px-10">

                <div class="max-w-3xl">
                    <a href="{{ route('cooperatives.index') }}"
                       class="mb-8 inline-flex items-center gap-2 text-sm font-semibold text-white/80 transition hover:text-[#A8DCD3]">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M19 12H5m7 7-7-7 7-7"/>
                        </svg>
                        All cooperatives
                    </a>

                    <p class="mb-5 flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-[#A8DCD3]">
                        <span class="h-px w-8 bg-[#A8DCD3]"></span>
                        A story from the Rif
                    </p>

                    <h1 class="font-display text-4xl font-bold leading-tight text-white sm:text-5xl md:text-6xl">
                        {{ $cooperative->name }}
                    </h1>

                    <p class="mt-5 flex items-center gap-2 text-base font-medium text-white/80">
                        <svg viewBox="0 0 24 24" class="h-5 w-5 text-[#A8DCD3]"
                             fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                        {{ $cooperative->village }}
                    </p>

                    @if($cooperative->women_led)
                        <span class="mt-6 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold text-white backdrop-blur-sm">
                            <span class="h-2 w-2 rounded-full bg-[#A8DCD3]"></span>
                            Women-led cooperative
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-6 py-16 sm:px-8 lg:px-10">

            {{-- Cooperative Information --}}
            <div class="grid items-start gap-10 lg:grid-cols-[1.5fr_1fr]">

                {{-- Story --}}
                <div class="py-2">
                    <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-[#66834D]">
                        Our story
                    </p>

                    <h2 class="font-display text-3xl font-bold leading-tight text-[#123B4A] sm:text-4xl">
                        Rooted in tradition, made with care.
                    </h2>

                    <div class="mt-7 whitespace-pre-line text-base leading-9 text-[#68797B]">
                        {{ $cooperative->story ?: 'This cooperative is part of the growing community of local producers in the Rif.' }}
                    </div>
                </div>

                {{-- Cooperative Facts --}}
                <aside class="rounded-2xl border border-[#E2E9E6] bg-white p-7 shadow-sm sm:p-8">

                    <div class="mb-7">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#66834D]">
                            Get to know us
                        </p>

                        <h3 class="mt-2 font-display text-2xl font-bold text-[#123B4A]">
                            At a glance
                        </h3>
                    </div>

                    <div class="space-y-6">

                        <div class="border-b border-[#E2E9E6] pb-5">
                            <p class="mb-2 text-[11px] font-bold uppercase tracking-[0.16em] text-[#68797B]">
                                Founded
                            </p>
                            <p class="text-xl font-bold text-[#123B4A]">
                                {{ $cooperative->founded_year ?: 'Not specified' }}
                            </p>
                        </div>

                        <div class="border-b border-[#E2E9E6] pb-5">
                            <p class="mb-2 text-[11px] font-bold uppercase tracking-[0.16em] text-[#68797B]">
                                Members
                            </p>
                            <p class="text-xl font-bold text-[#123B4A]">
                                {{ $cooperative->members_count ?: 'Not specified' }}
                            </p>
                        </div>

                        <div class="border-b border-[#E2E9E6] pb-5">
                            <p class="mb-2 text-[11px] font-bold uppercase tracking-[0.16em] text-[#68797B]">
                                Location
                            </p>
                            <p class="text-xl font-bold text-[#123B4A]">
                                {{ $cooperative->village }}
                            </p>
                        </div>

                        <div>
                            <p class="mb-2 text-[11px] font-bold uppercase tracking-[0.16em] text-[#68797B]">
                                Community
                            </p>

                            <p class="text-base font-bold text-[#123B4A]">
                                {{ $cooperative->women_led ? 'Women-led cooperative' : 'Local cooperative' }}
                            </p>
                        </div>

                    </div>
                </aside>

            </div>

            {{-- Products --}}
            <div class="mt-24">

                <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-[#66834D]">
                            Made by this cooperative
                        </p>

                        <h2 class="font-display text-3xl font-bold text-[#123B4A] sm:text-4xl">
                            Our Products
                        </h2>

                        <p class="mt-3 text-sm leading-7 text-[#68797B]">
                            Discover the products crafted with care by this cooperative.
                        </p>
                    </div>

                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center gap-2 text-sm font-bold text-[#123B4A] transition hover:text-[#168C91]">
                        Explore all products
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </a>
                </div>

                @if($cooperative->products->isNotEmpty())

                    <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3">

                        @foreach($cooperative->products as $product)

                            <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                                {{-- Product Image --}}
                                <a href="{{ route('products.show', $product) }}"
                                   class="block overflow-hidden bg-[#EAF3F0]">
                                    @if($product->image)
                                        <img
                                            src="{{ asset('storage/' . $product->image) }}"
                                            alt="{{ $product->name }}"
                                            loading="lazy"
                                            class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-105"
                                        >
                                    @else
                                        <div class="flex aspect-[4/3] items-center justify-center bg-[#EAF3F0]">
                                            <svg viewBox="0 0 24 24" class="h-14 w-14 text-[#168C91]/60"
                                                 fill="none" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M5 7h14l-1 13H6L5 7Zm3 0V5a4 4 0 0 1 8 0v2"/>
                                            </svg>
                                        </div>
                                    @endif
                                </a>

                                <div class="flex flex-1 flex-col p-6">

                                    <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.16em] text-[#66834D]">
                                        {{ $product->category?->name ?? 'Rif Collection' }}
                                    </p>

                                    <h3 class="font-display text-xl font-bold text-[#123B4A] transition group-hover:text-[#168C91]">
                                        {{ $product->name }}
                                    </h3>

                                    <p class="mt-3 flex-1 text-sm leading-7 text-[#68797B]">
                                        {{ \Illuminate\Support\Str::limit($product->description, 100) }}
                                    </p>

                                    <div class="mt-6 flex items-center justify-between border-t border-[#E2E9E6] pt-5">
                                        <p class="font-display text-xl font-bold text-[#123B4A]">
                                            {{ number_format((float) $product->price, 2) }}
                                            <span class="font-sans text-xs font-semibold text-[#68797B]">MAD</span>
                                        </p>

                                        <a href="{{ route('products.show', $product) }}"
                                           class="inline-flex items-center gap-1 text-sm font-bold text-[#123B4A] transition hover:text-[#168C91]">
                                            View product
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

                    <div class="rounded-2xl border border-dashed border-[#D6B98C] bg-white px-6 py-12 text-center">
                        <p class="font-display text-xl font-bold text-[#123B4A]">
                            Products coming soon
                        </p>

                        <p class="mt-3 text-sm text-[#68797B]">
                            This cooperative has not added any products yet.
                        </p>
                    </div>

                @endif

            </div>

            {{-- Gift Baskets --}}
            <div class="mt-24">

                <div class="mb-10">
                    <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-[#66834D]">
                        Thoughtful gifts
                    </p>

                    <h2 class="font-display text-3xl font-bold text-[#123B4A] sm:text-4xl">
                        Gift Baskets
                    </h2>

                    <p class="mt-3 text-sm leading-7 text-[#68797B]">
                        Share a little piece of the Rif with someone special.
                    </p>
                </div>

                @if($cooperative->baskets->isNotEmpty())

                    <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3">

                        @foreach($cooperative->baskets as $basket)

                            <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                                {{-- Basket Image --}}
                                <div class="overflow-hidden bg-[#EAF3F0]">
                                    @if($basket->image)
                                        <img
                                            src="{{ asset('storage/' . $basket->image) }}"
                                            alt="{{ $basket->name }}"
                                            loading="lazy"
                                            class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-105"
                                        >
                                    @else
                                        <div class="flex aspect-[4/3] items-center justify-center bg-[#EAF3F0]">
                                            <svg viewBox="0 0 24 24" class="h-14 w-14 text-[#168C91]/60"
                                                 fill="none" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M3 10h18l-2 10H5L3 10Zm3 0 3-6m9 6-3-6M8 10l4-6 4 6"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex flex-1 flex-col p-6">

                                    <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.16em] text-[#66834D]">
                                        A gift from the Rif
                                    </p>

                                    <h3 class="font-display text-xl font-bold text-[#123B4A]">
                                        {{ $basket->name }}
                                    </h3>

                                    <p class="mt-3 flex-1 text-sm leading-7 text-[#68797B]">
                                        {{ \Illuminate\Support\Str::limit($basket->description, 100) }}
                                    </p>

                                    <div class="mt-6 border-t border-[#E2E9E6] pt-5">
                                        <p class="font-display text-xl font-bold text-[#123B4A]">
                                            {{ number_format((float) $basket->price, 2) }}
                                            <span class="font-sans text-xs font-semibold text-[#68797B]">MAD</span>
                                        </p>
                                    </div>

                                </div>
                            </article>

                        @endforeach

                    </div>

                @else

                    <div class="rounded-2xl border border-dashed border-[#D6B98C] bg-white px-6 py-12 text-center">
                        <p class="font-display text-xl font-bold text-[#123B4A]">
                            Thoughtful gifts coming soon
                        </p>

                        <p class="mt-3 text-sm text-[#68797B]">
                            No gift baskets are available from this cooperative yet.
                        </p>
                    </div>

                @endif

            </div>

            {{-- Closing CTA --}}
            <div class="relative mt-24 overflow-hidden rounded-3xl bg-[#123B4A] px-7 py-12 sm:px-12 sm:py-14">
                <div class="pointer-events-none absolute -right-12 -top-20 h-64 w-64 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -right-5 -top-12 h-48 w-48 rounded-full border border-white/10"></div>

                <div class="relative max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#A8DCD3]">
                        Discover more
                    </p>

                    <h2 class="mt-4 font-display text-3xl font-bold leading-tight text-white sm:text-4xl">
                        Bring the spirit of the Rif closer.
                    </h2>

                    <p class="mt-4 text-sm leading-7 text-white/70">
                        Explore more local creations and support the people behind them.
                    </p>

                    <a href="{{ route('cooperatives.index') }}"
                       class="rif-btn-primary mt-7 inline-flex items-center gap-2">
                        Meet other cooperatives
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </section>
</x-app-layout>
