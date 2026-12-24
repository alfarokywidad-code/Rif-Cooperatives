<footer class="relative overflow-hidden bg-rif-ocean font-sans text-white">

    {{-- Decorative background --}}
    <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full border border-white/5"></div>
    <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full border border-white/5"></div>
    <div class="pointer-events-none absolute -bottom-40 -left-32 h-96 w-96 rounded-full bg-rif-teal/10 blur-3xl"></div>

    <div class="relative">

        {{-- Main footer --}}
        <div class="rif-container py-16 sm:py-20">

            <div class="grid gap-12 lg:grid-cols-12 lg:gap-10">

                {{-- Brand --}}
                <div class="lg:col-span-5">

                    <a href="{{ url('/') }}"
                       class="inline-flex items-center gap-3"
                       aria-label="Rif Cooperatives home">

                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-rif-ivory p-2 shadow-lg">
                            <x-application-logo class="h-11 w-auto" />
                        </span>

                        <span class="flex flex-col">
                            <span class="font-display text-2xl font-bold tracking-tight sm:text-3xl">
                                Rif Cooperatives
                            </span>
                            <span class="mt-1 text-[9px] font-bold uppercase tracking-[0.22em] text-rif-seafoam sm:text-[10px]">
                                From the Rif, with love
                            </span>
                        </span>

                    </a>

                    <p class="mt-7 max-w-md text-sm leading-7 text-white/65 sm:text-base sm:leading-8">
                        Discover the authentic treasures of the Rif.
                        Support local cooperatives, celebrate traditional
                        craftsmanship, and share the warmth of our region
                        with the people you love.
                    </p>

                    <p class="mt-6 font-display text-xl italic text-rif-seafoam sm:text-2xl">
                        From the Rif… with love.
                    </p>

                    {{-- Brand accent --}}
                    <div class="mt-8 flex items-center gap-2" aria-hidden="true">
                        <span class="h-1 w-12 rounded-full bg-rif-teal"></span>
                        <span class="h-1 w-5 rounded-full bg-rif-seafoam"></span>
                        <span class="h-1 w-2 rounded-full bg-rif-sand"></span>
                    </div>

                </div>

                {{-- Explore --}}
                <div class="lg:col-span-2">

                    <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-rif-seafoam">
                        Explore
                    </h3>

                    <ul class="mt-7 space-y-4 text-sm text-white/70">

                        <li>
                            <a href="{{ url('/') }}"
                               class="inline-flex items-center gap-2 transition hover:translate-x-1 hover:text-white">
                                <span class="h-1 w-1 rounded-full bg-rif-teal"></span>
                                Home
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/products') }}"
                               class="inline-flex items-center gap-2 transition hover:translate-x-1 hover:text-white">
                                <span class="h-1 w-1 rounded-full bg-rif-teal"></span>
                                Shop Products
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/baskets') }}"
                               class="inline-flex items-center gap-2 transition hover:translate-x-1 hover:text-white">
                                <span class="h-1 w-1 rounded-full bg-rif-teal"></span>
                                Gift Baskets
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('/cooperatives') }}"
                               class="inline-flex items-center gap-2 transition hover:translate-x-1 hover:text-white">
                                <span class="h-1 w-1 rounded-full bg-rif-teal"></span>
                                Cooperatives
                            </a>
                        </li>

                    </ul>

                </div>

                {{-- Our Region --}}
                <div class="lg:col-span-2">

                    <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-rif-seafoam">
                        Our Region
                    </h3>

                    <ul class="mt-7 space-y-4 text-sm text-white/70">

                        <li class="flex items-start gap-3">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-rif-seafoam"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1116 0Z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                            Al Hoceima
                        </li>

                        <li class="flex items-start gap-3">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-rif-seafoam"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M3 20L9 8l4 7 3-5 5 10H3Z"/>
                                <path d="M7 20l3-5 2 3 2-3"/>
                            </svg>
                            The Rif Mountains
                        </li>

                        <li class="flex items-start gap-3">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-rif-seafoam"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M3 16c2-2 4-2 6 0s4 2 6 0 4-2 6 0"/>
                                <path d="M3 11c2-2 4-2 6 0s4 2 6 0 4-2 6 0"/>
                                <path d="M3 6c2-2 4-2 6 0s4 2 6 0 4-2 6 0"/>
                            </svg>
                            Northern Morocco
                        </li>

                        <li class="flex items-start gap-3">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-rif-seafoam"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M12 3v18M3 12h18"/>
                                <path d="M5.6 5.6l12.8 12.8M18.4 5.6L5.6 18.4"/>
                            </svg>
                            Local Products & Crafts
                        </li>

                    </ul>

                </div>

                {{-- Join the community --}}
                <div class="lg:col-span-3">

                    <h3 class="text-xs font-bold uppercase tracking-[0.2em] text-rif-seafoam">
                        Be Part of Our Story
                    </h3>

                    <p class="mt-7 text-sm leading-7 text-white/65">
                        Help local artisans grow and bring the finest
                        products of the Rif closer to families everywhere.
                    </p>

                    <a href="{{ route('register') }}"
                       class="mt-6 inline-flex items-center gap-3 rounded-xl bg-rif-seafoam px-5 py-3.5 text-sm font-bold text-rif-ocean shadow-lg transition hover:-translate-y-0.5 hover:bg-white">

                        Join Our Community

                        <svg class="h-4 w-4" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6"/>
                        </svg>

                    </a>

                </div>

            </div>

        </div>

        {{-- Bottom bar --}}
        <div class="border-t border-white/10">

            <div class="rif-container flex flex-col items-center justify-between gap-4 py-6 text-center sm:flex-row sm:text-left">

                <p class="text-xs text-white/50">
                    © {{ date('Y') }} Rif Cooperatives. All rights reserved.
                </p>

                <p class="flex items-center gap-2 text-xs text-white/60">
                    <span class="h-1.5 w-1.5 rounded-full bg-rif-seafoam"></span>
                    Made with care in the Rif, Morocco.
                </p>

            </div>

        </div>

    </div>

</footer>
