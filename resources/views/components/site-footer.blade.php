
<footer class="bg-[#173D30] font-['DM_Sans'] text-white">

    <div class="mx-auto max-w-[1600px] px-7 py-20 lg:px-16 xl:px-20">

        <div class="grid gap-14 sm:grid-cols-2 lg:grid-cols-4">

            {{-- Brand --}}
            <div class="lg:col-span-2">

                <a href="{{ url('/') }}" class="inline-flex items-center gap-4">

                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#F5EAD4]">
                        <svg viewBox="0 0 64 64" class="h-12 w-12" fill="none">
                            <path d="M7 43L23 20L32 32L40 23L57 45H7Z" fill="#1B5E3F"/>
                            <path d="M19 26L23 20L28 27L23 25Z" fill="#D4A373"/>
                            <path d="M15 49C26 44 37 39 49 29" stroke="#A77A43" stroke-width="2.3" stroke-linecap="round"/>
                            <path d="M25 44C21 38 17 39 15 42C18 47 21 47 25 44Z" fill="#8AA85A"/>
                            <path d="M34 39C31 33 34 30 38 29C40 34 38 38 34 39Z" fill="#8AA85A"/>
                            <path d="M42 34C42 29 47 27 51 29C49 34 46 36 42 34Z" fill="#8AA85A"/>
                        </svg>
                    </div>

                    <div>
                        <span class="block font-['Playfair_Display'] text-3xl font-bold lg:text-4xl">
                            Rif Cooperatives
                        </span>
                        <span class="mt-2 block text-xs font-bold uppercase tracking-[0.22em] text-[#D4A373]">
                            From the Rif, with love
                        </span>
                    </div>

                </a>

                <p class="mt-8 max-w-lg text-base leading-8 text-white/70 lg:text-lg">
                    Discover the authentic treasures of the Rif.
                    Support local cooperatives and share the warmth
                    of our region with the people you love.
                </p>

                <p class="mt-7 font-['Playfair_Display'] text-2xl italic text-[#D4A373] lg:text-3xl">
                    From the Rif… with love.
                </p>

            </div>

            {{-- Explore --}}
            <div>
                <h3 class="mb-7 text-sm font-bold uppercase tracking-[0.22em] text-[#A7C957]">
                    Explore
                </h3>

                <ul class="space-y-5 text-base text-white/70 lg:text-lg">
                    <li><a href="{{ url('/') }}" class="transition hover:text-[#D4A373]">Home</a></li>
                    <li><a href="{{ url('/products') }}" class="transition hover:text-[#D4A373]">Shop Products</a></li>
                    <li><a href="{{ url('/baskets') }}" class="transition hover:text-[#D4A373]">Gift Baskets</a></li>
                    <li><a href="{{ url('/cooperatives') }}" class="transition hover:text-[#D4A373]">Our Cooperatives</a></li>
                </ul>
            </div>

            {{-- Our Region --}}
            <div>
                <h3 class="mb-7 text-sm font-bold uppercase tracking-[0.22em] text-[#A7C957]">
                    Our Region
                </h3>

                <ul class="space-y-5 text-base text-white/70 lg:text-lg">
                    <li>Al Hoceima</li>
                    <li>The Rif Mountains</li>
                    <li>Northern Morocco</li>
                    <li>Local Products & Crafts</li>
                </ul>
            </div>

        </div>

        {{-- Bottom --}}
        <div class="mt-16 flex flex-col justify-between gap-5 border-t border-white/10 pt-8 text-center text-sm tracking-wide text-white/50 sm:flex-row sm:text-left">
            <p>© {{ date('Y') }} Rif Cooperatives. All rights reserved.</p>
            <p>Made with care in the Rif, Morocco.</p>
        </div>

    </div>

</footer>
