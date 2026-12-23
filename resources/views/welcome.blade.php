<x-app-layout>

    <div class="min-h-screen bg-[#F8F6EF] font-['DM_Sans'] text-[#26372F]">

        {{-- HERO SECTION --}}
        <section class="relative isolate overflow-hidden bg-[#173D30] text-white">

            {{-- Decorative Background --}}
            <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-40 -left-20 h-[500px] w-[500px] rounded-full bg-[#A7C957]/10 blur-3xl"></div>

            <div class="relative z-10 mx-auto grid max-w-[1600px] items-center gap-16 px-7 py-24 lg:grid-cols-2 lg:px-16 lg:py-32 xl:px-20">

                {{-- Hero Content --}}
                <div>

                    <span class="inline-flex items-center gap-3 rounded-full border border-[#D4A373]/40 bg-white/5 px-5 py-3 text-xs font-bold uppercase tracking-[0.2em] text-[#E8C99F] lg:text-sm">
                        Our roots. Our heritage. Our people.
                    </span>

                    <h1 class="mt-9 max-w-2xl font-['Playfair_Display'] text-5xl font-bold leading-[1.15] tracking-tight sm:text-6xl lg:text-7xl xl:text-8xl">
                        From the Rif
                        <span class="block text-[#D4A373]">with love.</span>
                    </h1>

                    <p class="mt-8 max-w-xl text-lg leading-9 text-[#E1E9E2] lg:text-xl lg:leading-10">
                        Discover authentic products crafted with care by local cooperatives.
                        From mountain villages to your doorstep, share the richness of Northern Morocco.
                    </p>

                    <div class="mt-11 flex flex-wrap gap-5">

                        <a href="{{ url('/products') }}"
                           class="inline-flex items-center justify-center rounded-2xl bg-[#D4A373] px-9 py-5 text-base font-bold text-[#26372F] shadow-lg shadow-black/10 transition duration-300 hover:-translate-y-1 hover:bg-[#E8C99F] lg:text-lg">
                            Explore Products
                            <span class="ml-4 text-xl">→</span>
                        </a>

                        <a href="{{ url('/cooperatives') }}"
                           class="inline-flex items-center justify-center rounded-2xl border border-white/25 bg-white/5 px-9 py-5 text-base font-semibold text-white transition duration-300 hover:bg-white/10 lg:text-lg">
                            Meet Our Cooperatives
                        </a>

                    </div>

                    {{-- Highlights --}}
                    <div class="mt-16 grid max-w-xl grid-cols-3 gap-6 border-t border-white/15 pt-9">
                        <div>
                            <p class="font-['Playfair_Display'] text-4xl font-bold text-[#D4A373] lg:text-5xl">100%</p>
                            <p class="mt-3 text-sm leading-6 text-white/60 lg:text-base">Local Heritage</p>
                        </div>

                        <div>
                            <p class="font-['Playfair_Display'] text-4xl font-bold text-[#D4A373] lg:text-5xl">Direct</p>
                            <p class="mt-3 text-sm leading-6 text-white/60 lg:text-base">From Producers</p>
                        </div>

                        <div>
                            <p class="font-['Playfair_Display'] text-4xl font-bold text-[#D4A373] lg:text-5xl">COD</p>
                            <p class="mt-3 text-sm leading-6 text-white/60 lg:text-base">Cash on Delivery</p>
                        </div>

                    </div>

                </div>

                {{-- Hero Image --}}
                <div class="relative mx-auto w-full max-w-2xl">

                    <div class="absolute -inset-6 rounded-[3rem] bg-[#A7C957]/10 blur-2xl"></div>

                    <div class="relative rounded-[2.5rem] border border-white/15 bg-white/10 p-4 shadow-2xl backdrop-blur-sm">

                        <img
                            src=""
                            alt="Beautiful landscape of nature"
                            class="h-[460px] w-full rounded-[2rem] object-cover sm:h-[560px] lg:h-[620px]"
                        >

                        <div class="absolute bottom-9 left-9 right-9 rounded-2xl border border-white/50 bg-[#F8F6EF]/95 p-6 text-[#26372F] shadow-xl backdrop-blur-md sm:bottom-12 sm:left-12 sm:right-12">

                            <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#78934A] lg:text-sm">
                                The Spirit of the Rif
                            </p>

                            <h3 class="mt-3 font-['Playfair_Display'] text-2xl font-bold lg:text-3xl">
                                Tradition in every product.
                            </h3>

                            <p class="mt-3 text-base text-[#788078] lg:text-lg">
                                Handmade with care, shared with love.
                            </p>

                        </div>

                    </div>

                    {{-- Decorative Circle --}}
                    <div class="absolute -right-5 -top-5 flex h-24 w-24 items-center justify-center rounded-full border border-[#D4A373]/40 bg-[#173D30] p-3 text-center shadow-xl sm:-right-8 sm:-top-8 sm:h-28 sm:w-28">
                        <span class="font-['Playfair_Display'] text-base font-bold leading-6 text-[#E8C99F]">
                            Made with
                            <span class="block text-[#D4A373]">love</span>
                        </span>
                    </div>

                </div>

            </div>

            {{-- Mountain Decoration --}}
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-32 opacity-30">
                <svg viewBox="0 0 800 200" preserveAspectRatio="none" class="h-full w-full">
                    <path d="M0 130L120 55L210 120L340 20L465 125L560 60L700 135L800 80V200H0Z" fill="#426B4D"/>
                    <path d="M0 160L150 95L280 155L430 75L570 160L700 100L800 140V200H0Z" fill="#294F3B"/>
                </svg>
            </div>

        </section>

        {{-- CATEGORIES SECTION --}}
        <section class="mx-auto max-w-[1600px] px-7 py-28 lg:px-16 lg:py-32 xl:px-20">
            <div class="flex flex-col justify-between gap-7 md:flex-row md:items-end">

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#78934A] lg:text-sm">
                        Discover the Rif
                    </p>

                    <h2 class="mt-5 font-['Playfair_Display'] text-4xl font-bold text-[#173D30] sm:text-5xl">
                        Explore Our Collections
                    </h2>

                    <p class="mt-5 max-w-2xl text-base leading-8 text-[#788078] lg:text-lg">
                        A carefully selected collection of authentic products
                        inspired by the traditions of our region.
                    </p>
                </div>

                <a href="{{ url('/products') }}"
                   class="text-base font-bold text-[#1B5E3F] transition hover:text-[#A77A43] lg:text-lg">
                    Discover all collections →
                </a>

            </div>


            <div class="mt-16 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">

                {{-- Honey --}}
                <article class="group overflow-hidden rounded-[1.8rem] border border-[#E9E5D9] bg-white transition duration-500 hover:-translate-y-2 hover:shadow-2xl">

                    <div class="overflow-hidden">
                        <img
                            src=""
                            alt="Natural honey"
                            class="h-64 w-full object-cover transition duration-700 group-hover:scale-110 lg:h-72"
                        >
                    </div>

                    <div class="p-7 lg:p-8">
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#A77A43]">
                            From nature
                        </span>

                        <h3 class="mt-3 font-['Playfair_Display'] text-2xl font-bold text-[#173D30]">
                            Natural Honey
                        </h3>

                        <p class="mt-4 text-base leading-7 text-[#899087]">
                            Pure honey from local producers.
                        </p>
                    </div>

                </article>


                {{-- Olive Oil --}}
                <article class="group overflow-hidden rounded-[1.8rem] border border-[#E9E5D9] bg-white transition duration-500 hover:-translate-y-2 hover:shadow-2xl">

                    <div class="overflow-hidden">
                        <img
                            src=""
                            alt="Olive oil"
                            class="h-64 w-full object-cover transition duration-700 group-hover:scale-110 lg:h-72"
                        >
                    </div>

                    <div class="p-7 lg:p-8">
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#A77A43]">
                            Traditional taste
                        </span>

                        <h3 class="mt-3 font-['Playfair_Display'] text-2xl font-bold text-[#173D30]">
                            Olive Oil
                        </h3>

                        <p class="mt-4 text-base leading-7 text-[#899087]">
                            Authentic quality and traditional flavors.
                        </p>
                    </div>

                </article>


                {{-- Traditional Food --}}
                <article class="group overflow-hidden rounded-[1.8rem] border border-[#E9E5D9] bg-white transition duration-500 hover:-translate-y-2 hover:shadow-2xl">

                    <div class="overflow-hidden">
                        <img
                            src=""
                            alt="Traditional food"
                            class="h-64 w-full object-cover transition duration-700 group-hover:scale-110 lg:h-72"
                        >
                    </div>

                    <div class="p-7 lg:p-8">
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#A77A43]">
                            Local flavors
                        </span>

                        <h3 class="mt-3 font-['Playfair_Display'] text-2xl font-bold text-[#173D30]">
                            Traditional Food
                        </h3>

                        <p class="mt-4 text-base leading-7 text-[#899087]">
                            Homemade products and regional specialties.
                        </p>
                    </div>

                </article>


                {{-- Handmade Crafts --}}
                <article class="group overflow-hidden rounded-[1.8rem] border border-[#E9E5D9] bg-white transition duration-500 hover:-translate-y-2 hover:shadow-2xl">

                    <div class="overflow-hidden">
                        <img
                            src=""
                            alt="Handmade crafts"
                            class="h-64 w-full object-cover transition duration-700 group-hover:scale-110 lg:h-72"
                        >
                    </div>

                    <div class="p-7 lg:p-8">
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#A77A43]">
                            Made by hand
                        </span>

                        <h3 class="mt-3 font-['Playfair_Display'] text-2xl font-bold text-[#173D30]">
                            Handmade Crafts
                        </h3>

                        <p class="mt-4 text-base leading-7 text-[#899087]">
                            Unique creations made by local hands.
                        </p>
                    </div>

                </article>

            </div>

        </section>


        {{-- COOPERATIVES SECTION --}}
        <section class="relative overflow-hidden bg-white py-28 lg:py-32">

            <div class="mx-auto grid max-w-[1600px] items-center gap-16 px-7 lg:grid-cols-2 lg:px-16 xl:px-20">

                <div class="relative">

                    <div class="absolute -bottom-6 -left-6 h-36 w-36 rounded-3xl bg-[#A7C957]/20"></div>

                    <img
                        src=""
                        alt="Local community"
                        class="relative z-10 h-[420px] w-full rounded-[2.5rem] object-cover shadow-xl lg:h-[540px]"
                    >

                </div>


                <div>

                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#78934A] lg:text-sm">
                        More than a marketplace
                    </p>

                    <h2 class="mt-6 font-['Playfair_Display'] text-4xl font-bold leading-tight text-[#173D30] sm:text-5xl">
                        Every Purchase Supports a Local Story
                    </h2>

                    <p class="mt-7 text-lg leading-9 text-[#788078]">
                        Behind every product is a cooperative, a family,
                        and a tradition worth preserving.

                        By shopping with us, you help local producers grow
                        and share their craftsmanship with the world.
                    </p>

                    <a href="{{ url('/cooperatives') }}"
                       class="mt-10 inline-flex items-center gap-4 rounded-2xl bg-[#173D30] px-9 py-5 text-base font-bold text-white transition duration-300 hover:-translate-y-1 hover:bg-[#245B43] lg:text-lg">
                        Discover Our Cooperatives
                        <span class="text-xl text-[#D4A373]">→</span>
                    </a>

                </div>

            </div>

        </section>


        {{-- GIFT BANNER --}}
        <section class="px-7 py-28 lg:px-16 lg:py-32">

            <div class="relative mx-auto max-w-[1500px] overflow-hidden rounded-[3rem] bg-[#173D30] px-8 py-24 text-center text-white shadow-xl sm:px-16 lg:py-32">

                <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -left-20 -bottom-24 h-72 w-72 rounded-full bg-[#A7C957]/10 blur-3xl"></div>

                <div class="relative z-10 mx-auto max-w-4xl">

                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#D4A373] lg:text-sm">
                        A gift from home
                    </p>

                    <h2 class="mt-7 font-['Playfair_Display'] text-4xl font-bold leading-tight sm:text-5xl lg:text-6xl">
                        Send a Piece of the Rif
                        <span class="block text-[#D4A373]">to Someone You Love.</span>
                    </h2>

                    <p class="mx-auto mt-8 max-w-3xl text-base leading-9 text-white/70 lg:text-lg">
                        Create a beautiful gift basket filled with authentic local products
                        and send a little piece of home to your family and friends.
                    </p>

                    <a href="{{ url('/baskets') }}"
                       class="mt-11 inline-flex items-center gap-4 rounded-2xl bg-[#D4A373] px-10 py-5 text-base font-bold text-[#26372F] transition duration-300 hover:-translate-y-1 hover:bg-[#E8C99F] lg:text-lg">
                        Explore Gift Baskets
                        <span class="text-xl">→</span>
                    </a>

                </div>

            </div>

        </section>
    </div>
</x-app-layout>
