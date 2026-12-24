<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6]">

        {{-- Hero --}}
        <section class="relative isolate overflow-hidden bg-[#123B4A]">

            {{-- Decorative Moroccan geometry --}}
            <div class="pointer-events-none absolute -right-16 -top-20 opacity-[0.12]">
                <svg viewBox="0 0 320 320" class="h-[340px] w-[340px] text-[#A8DCD3]" fill="none" aria-hidden="true">
                    <path
                        d="M160 8 195 91 278 56 243 139 326 174 243 209 278 292 195 257 160 340 125 257 42 292 77 209 -6 174 77 139 42 56 125 91Z"
                        stroke="currentColor" stroke-width="1.5" />
                    <path
                        d="M160 48 188 116 256 88 228 156 296 184 228 212 256 280 188 252 160 320 132 252 64 280 92 212 24 184 92 156 64 88 132 116Z"
                        stroke="currentColor" stroke-width="1" />
                    <circle cx="160" cy="184" r="55" stroke="currentColor" />
                    <circle cx="160" cy="184" r="35" stroke="currentColor" />
                </svg>
            </div>

            <div
                class="pointer-events-none absolute -bottom-24 -left-16 h-72 w-72 rounded-full border border-[#A8DCD3]/20">
            </div>
            <div
                class="pointer-events-none absolute -bottom-16 -left-8 h-52 w-52 rounded-full border border-[#A8DCD3]/15">
            </div>

            <div
                class="rif-container relative grid min-h-[390px] items-center gap-10 py-16 sm:py-20 lg:grid-cols-[1.15fr_0.85fr] lg:py-24">

                <div class="max-w-2xl">

                    <div class="mb-7 flex items-center gap-3">
                        <span class="h-px w-10 bg-[#D6B98C]"></span>
                        <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#A8DCD3]">
                            Thoughtfully gathered in the Rif
                        </p>
                    </div>

                    <h1 class="font-display text-5xl font-medium leading-[1.12] text-white sm:text-6xl lg:text-7xl">
                        A little piece
                        <span class="block text-[#A8DCD3]">of home.</span>
                    </h1>

                    <p class="mt-7 max-w-xl text-sm leading-8 text-white/75 sm:text-base">
                        Beautifully gathered gift baskets filled with authentic
                        products from the Rif. Share the flavours, traditions
                        and warmth of home with someone you love.
                    </p>

                    <a href="#basket-collection"
                        class="mt-9 inline-flex min-h-12 items-center gap-4 bg-[#168C91] px-7 text-xs font-bold uppercase tracking-[0.15em] text-white transition hover:bg-[#A8DCD3] hover:text-[#123B4A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#A8DCD3]">
                        Discover the collection
                        <span aria-hidden="true">↓</span>
                    </a>

                </div>

                {{-- Hero decorative composition --}}
                <div class="relative hidden min-h-[270px] items-center justify-center lg:flex">

                    <div class="absolute h-64 w-64 rotate-45 border border-[#A8DCD3]/25"></div>
                    <div class="absolute h-48 w-48 rotate-45 border border-[#D6B98C]/50"></div>

                    <div
                        class="relative flex h-52 w-52 flex-col items-center justify-center border border-[#A8DCD3]/40 bg-[#123B4A] text-center">
                        <svg viewBox="0 0 100 100" class="mb-4 h-16 w-16 text-[#D6B98C]" fill="none"
                            stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                            <path
                                d="M50 12 60 35 84 25 74 49 97 59 74 69 84 93 60 83 50 106 40 83 16 93 26 69 3 59 26 49 16 25 40 35Z"
                                transform="translate(0 -9)" />
                            <path d="M50 27 58 45 77 53 58 61 50 80 42 61 23 53 42 45Z" />
                            <circle cx="50" cy="53" r="8" />
                        </svg>

                        <p class="font-display text-2xl text-white">
                            With love
                        </p>
                        <p class="mt-2 text-[9px] font-bold uppercase tracking-[0.25em] text-[#A8DCD3]">
                            From the Rif, Morocco
                        </p>
                    </div>

                </div>
            </div>

            {{-- Bottom accent --}}
            <div class="h-1 w-full bg-gradient-to-r from-[#66834D] via-[#A8DCD3] to-[#D6B98C]"></div>
        </section>


        {{-- Collection --}}
        <section id="basket-collection" class="rif-container scroll-mt-8 py-16 sm:py-20 lg:py-24">

            {{-- Section heading --}}
            <div class="mb-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

                <div>
                    <div class="mb-4 flex items-center gap-3">
                        <span class="h-px w-8 bg-[#168C91]"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.23em] text-[#168C91]">
                            Made to be shared
                        </p>
                    </div>

                    <h2 class="font-display text-3xl font-medium text-[#123B4A] sm:text-4xl lg:text-5xl">
                        The gift collection
                    </h2>

                    <p class="mt-4 max-w-xl text-sm leading-7 text-[#68797B]">
                        Each basket brings together a thoughtful selection
                        of products from our local cooperatives.
                    </p>
                </div>

                <div class="flex items-center gap-3 border-l-2 border-[#D6B98C] py-2 pl-4">
                    <span class="font-display text-3xl text-[#123B4A]">
                        {{ $baskets->count() }}
                    </span>
                    <span
                        class="max-w-[90px] text-[10px] font-bold uppercase leading-5 tracking-[0.16em] text-[#68797B]">
                        Gift baskets
                        available
                    </span>
                </div>

            </div>


            @if ($baskets->isNotEmpty())

                <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 xl:grid-cols-3">

                    @foreach ($baskets as $basket)
                        <article
                            class="group flex h-full flex-col overflow-hidden border border-[#E2E9E6] bg-white transition duration-300 hover:-translate-y-1 hover:border-[#A8DCD3] hover:shadow-[0_18px_45px_rgba(18,59,74,0.09)]">

                            {{-- Image --}}
                            <div class="relative aspect-[5/4] overflow-hidden bg-[#EAE5D9]">

                                @if ($basket->image)
                                    <img src="{{ asset('storage/' . $basket->image) }}" alt="{{ $basket->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.04]">
                                @else
                                    <div class="flex h-full items-center justify-center bg-[#EAE5D9]">
                                        <svg viewBox="0 0 100 100" class="h-20 w-20 text-[#66834D]" fill="none"
                                            stroke="currentColor" stroke-width="1.2" aria-hidden="true">
                                            <path d="M18 43h64l-5 43H23l-5-43Z" />
                                            <path d="M35 43c0-13 6-22 15-22s15 9 15 22" />
                                            <path d="M35 56h30M35 66h30" />
                                            <path d="m50 9 5 10-5 10-5-10 5-10Z" />
                                        </svg>
                                    </div>
                                @endif

                                <div class="absolute left-5 top-5">
                                    <span
                                        class="inline-flex items-center bg-[#F5F0E6] px-4 py-2 text-[9px] font-bold uppercase tracking-[0.18em] text-[#123B4A]">
                                        Gift collection
                                    </span>
                                </div>

                                <div
                                    class="pointer-events-none absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-[#123B4A]/25 to-transparent">
                                </div>
                            </div>


                            {{-- Content --}}
                            <div class="flex flex-1 flex-col p-6 sm:p-7">

                                {{-- Basket name --}}
                                <div class="mb-4">
                                    <p class="mb-3 text-[9px] font-bold uppercase tracking-[0.2em] text-[#66834D]">
                                        A taste of the Rif
                                    </p>

                                    <h3
                                        class="font-display text-2xl font-medium leading-snug text-[#123B4A] transition group-hover:text-[#168C91]">
                                        {{ $basket->name }}
                                    </h3>

                                    <p class="mt-3 min-h-[72px] text-sm leading-7 text-[#68797B]">
                                        {{ $basket->description ?: 'A special selection of authentic products from the Rif, thoughtfully brought together for sharing.' }}
                                    </p>
                                </div>


                                {{-- What's inside --}}
                                <div class="mb-6 border-y border-[#E2E9E6] py-5">

                                    <div class="mb-4 flex items-center justify-between gap-3">
                                        <h4 class="text-[10px] font-bold uppercase tracking-[0.17em] text-[#123B4A]">
                                            Inside this basket
                                        </h4>

                                        <span class="text-[10px] text-[#68797B]">
                                            {{ $basket->products->count() }} items
                                        </span>
                                    </div>

                                    @forelse($basket->products as $product)
                                        <div class="mb-3 flex items-start justify-between gap-4 last:mb-0">

                                            <div class="flex min-w-0 items-start gap-3">
                                                <span
                                                    class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#168C91]"></span>

                                                <span class="text-sm leading-6 text-[#68797B]">
                                                    {{ $product->name }}
                                                </span>
                                            </div>

                                            <span class="shrink-0 text-xs font-semibold text-[#123B4A]">
                                                × {{ $product->pivot->quantity }}
                                            </span>

                                        </div>

                                    @empty

                                        <p class="text-sm leading-6 text-[#68797B]">
                                            Details of this basket will be available soon.
                                        </p>
                                    @endforelse

                                </div>


                                {{-- Cooperative --}}
                                @if ($basket->cooperative)
                                    <div class="mb-6 flex items-center gap-3">

                                        <div
                                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#A8DCD3]/30 text-[#123B4A]">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.5" class="h-4 w-4" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 21s7-4.35 7-11a7 7 0 1 0-14 0c0 6.65 7 11 7 11Z" />
                                                <circle cx="12" cy="10" r="2.5" />
                                            </svg>
                                        </div>

                                        <div class="min-w-0">
                                            <p class="text-[9px] font-bold uppercase tracking-[0.15em] text-[#68797B]">
                                                Prepared by
                                            </p>
                                            <p class="mt-0.5 truncate text-sm font-semibold text-[#123B4A]">
                                                {{ $basket->cooperative->name }}
                                            </p>
                                        </div>

                                    </div>
                                @endif


                                {{-- Price and action --}}
                                <div class="mt-auto border-t border-[#E2E9E6] pt-5">

                                    <div class="mb-5 flex items-end justify-between gap-3">

                                        <div>
                                            <p
                                                class="mb-1 text-[9px] font-bold uppercase tracking-[0.18em] text-[#68797B]">
                                                Basket price
                                            </p>

                                            <p class="font-display text-3xl font-semibold text-[#123B4A]">
                                                {{ number_format((float) $basket->price, 2) }}
                                                <span class="font-sans text-xs font-semibold text-[#168C91]">
                                                    MAD
                                                </span>
                                            </p>
                                        </div>

                                        <span
                                            class="mb-1 text-[9px] font-semibold uppercase tracking-[0.12em] text-[#66834D]">
                                            From the Rif
                                        </span>

                                    </div>

                                    <form action="{{ route('cart.baskets.add', $basket) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">

                                        <button type="submit"
                                            class="flex min-h-12 w-full items-center justify-center gap-3 bg-[#123B4A] px-5 text-[10px] font-bold uppercase tracking-[0.16em] text-white transition hover:bg-[#168C91] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#168C91]">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.7" class="h-4 w-4" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 2-1.6L21 7H6" />
                                                <circle cx="10" cy="20" r="1" />
                                                <circle cx="18" cy="20" r="1" />
                                            </svg>

                                            Add gift basket
                                        </button>
                                    </form>

                                </div>

                            </div>
                        </article>
                    @endforeach

                </div>
            @else
                {{-- Empty state --}}
                <div
                    class="relative overflow-hidden border border-dashed border-[#D6B98C] bg-white px-6 py-20 text-center sm:py-24">

                    <div
                        class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rotate-45 border border-[#A8DCD3]/50">
                    </div>
                    <div
                        class="pointer-events-none absolute -bottom-10 -left-10 h-40 w-40 rotate-45 border border-[#D6B98C]/40">
                    </div>

                    <div
                        class="relative mx-auto flex h-20 w-20 items-center justify-center border border-[#D6B98C] text-[#66834D]">
                        <svg viewBox="0 0 100 100" class="h-12 w-12" fill="none" stroke="currentColor"
                            stroke-width="1.3" aria-hidden="true">
                            <path d="M18 43h64l-5 43H23l-5-43Z" />
                            <path d="M35 43c0-13 6-22 15-22s15 9 15 22" />
                            <path d="M35 56h30M35 66h30" />
                        </svg>
                    </div>

                    <p class="relative mt-8 text-[10px] font-bold uppercase tracking-[0.23em] text-[#168C91]">
                        A gift worth waiting for
                    </p>

                    <h3 class="relative mt-4 font-display text-3xl font-medium text-[#123B4A] sm:text-4xl">
                        Something special is on its way.
                    </h3>

                    <p class="relative mx-auto mt-5 max-w-lg text-sm leading-8 text-[#68797B]">
                        Our cooperatives are preparing thoughtful gift baskets
                        filled with authentic products from the Rif.
                        In the meantime, discover the products that make
                        every gift special.
                    </p>

                    <a href="{{ route('products.index') }}"
                        class="relative mt-8 inline-flex min-h-12 items-center justify-center bg-[#123B4A] px-8 text-xs font-bold uppercase tracking-[0.15em] text-white transition hover:bg-[#168C91]">
                        Explore products
                    </a>

                </div>

            @endif

        </section>


        {{-- Gift story section --}}
        <section class="border-t border-[#E2E9E6] bg-white">

            <div class="rif-container grid grid-cols-1 gap-8 py-14 sm:py-16 md:grid-cols-3 md:gap-10">

                <div class="md:col-span-1">
                    <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.22em] text-[#168C91]">
                        More than a gift
                    </p>

                    <h2 class="font-display text-3xl font-medium leading-tight text-[#123B4A]">
                        Send a little warmth from home.
                    </h2>
                </div>

                <div class="md:col-span-2 md:pl-8">
                    <p class="max-w-2xl text-sm leading-8 text-[#68797B]">
                        A gift basket is more than a collection of products.
                        It is a way to stay close, celebrate family and share
                        the traditions of the Rif, even from far away.
                    </p>

                    <div class="mt-7 flex items-center gap-3">
                        <span class="h-px w-10 bg-[#D6B98C]"></span>
                        <span class="font-display text-lg italic text-[#66834D]">
                            From the Rif… with love.
                        </span>
                    </div>
                </div>

            </div>

        </section>

    </div>
</x-app-layout>
