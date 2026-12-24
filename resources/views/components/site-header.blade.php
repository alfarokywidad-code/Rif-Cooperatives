<header class="sticky top-0 z-50 border-b border-rif-line/80 bg-rif-ivory/95 font-sans backdrop-blur-xl">

    @php
        $headerCartCount = collect(session('cart', []))->sum('quantity');
    @endphp

    <div class="rif-container">
        <div class="flex min-h-[88px] items-center justify-between gap-5">

            {{-- Brand --}}
            <a href="{{ url('/') }}" class="group flex shrink-0 items-center gap-3">
                <x-application-logo class="h-12 w-auto transition duration-300 group-hover:scale-105 sm:h-14" />

                <span class="flex flex-col">
                    <span class="font-display text-xl font-bold tracking-tight text-rif-ocean sm:text-2xl">
                        Rif Cooperatives
                    </span>
                    <span class="mt-0.5 text-[9px] font-bold uppercase tracking-[0.2em] text-rif-olive sm:text-[10px]">
                        From the Rif, with love
                    </span>
                </span>
            </a>

            {{-- Desktop Navigation --}}
            <nav aria-label="Main navigation" class="hidden items-center gap-7 lg:flex xl:gap-9">

                <a href="{{ url('/') }}"
                   class="text-sm font-semibold text-rif-ink transition hover:text-rif-teal xl:text-base">
                    Home
                </a>

                <a href="{{ url('/products') }}"
                   class="text-sm font-semibold text-rif-ink transition hover:text-rif-teal xl:text-base">
                    Shop
                </a>

                <a href="{{ url('/baskets') }}"
                   class="text-sm font-semibold text-rif-ink transition hover:text-rif-teal xl:text-base">
                    Gift Baskets
                </a>

                <a href="{{ url('/cooperatives') }}"
                   class="text-sm font-semibold text-rif-ink transition hover:text-rif-teal xl:text-base">
                    Cooperatives
                </a>

            </nav>

            {{-- Desktop Account Actions --}}
            <div class="hidden items-center gap-4 lg:flex">

                {{-- Shopping Cart --}}
                <button
                    type="button"
                    x-data
                    x-on:click="$dispatch('open-cart')"
                    aria-label="Open shopping cart"
                    class="relative flex h-11 w-11 items-center justify-center rounded-full border border-rif-line bg-white text-rif-ocean transition hover:border-rif-seafoam hover:bg-rif-seafoam/20"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M3 3h2l2.4 12.2a2 2 0 002 1.6h8.9a2 2 0 002-1.6L22 7H6"/>
                        <circle cx="10" cy="20" r="1"/>
                        <circle cx="18" cy="20" r="1"/>
                    </svg>

                    @if($headerCartCount > 0)
                        <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-rif-terracotta px-1 text-[10px] font-bold text-white">
                            {{ $headerCartCount }}
                        </span>
                    @endif
                </button>

                @auth
                    <a href="{{ route('profile.edit') }}"
                       class="text-sm font-semibold text-rif-ink transition hover:text-rif-teal">
                        My Account
                    </a>

                    <a href="{{ url('/dashboard') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-rif-ocean px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-rif-teal">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                            <rect x="13" y="3" width="8" height="5" rx="1.5"/>
                            <rect x="13" y="10" width="8" height="11" rx="1.5"/>
                            <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                        </svg>
                        Dashboard
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="text-sm font-semibold text-rif-muted transition hover:text-rif-terracotta">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="text-sm font-semibold text-rif-ink transition hover:text-rif-teal">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-rif-ocean px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-rif-teal">
                        Join Us
                    </a>
                @endauth

            </div>

            {{-- Mobile Actions --}}
            <div class="flex items-center gap-2 lg:hidden">

                {{-- Mobile Cart --}}
                <button
                    type="button"
                    x-data
                    x-on:click="$dispatch('open-cart')"
                    aria-label="Open shopping cart"
                    class="relative flex h-10 w-10 items-center justify-center rounded-full border border-rif-line bg-white text-rif-ocean"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M3 3h2l2.4 12.2a2 2 0 002 1.6h8.9a2 2 0 002-1.6L22 7H6"/>
                        <circle cx="10" cy="20" r="1"/>
                        <circle cx="18" cy="20" r="1"/>
                    </svg>

                    @if($headerCartCount > 0)
                        <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-rif-terracotta px-1 text-[10px] font-bold text-white">
                            {{ $headerCartCount }}
                        </span>
                    @endif
                </button>

                {{-- Mobile Menu --}}
                <details class="group relative">
                    <summary
                        aria-label="Open navigation menu"
                        class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-full border border-rif-line bg-white text-rif-ocean transition hover:bg-rif-seafoam/20 [&::-webkit-details-marker]:hidden"
                    >
                        <svg class="h-5 w-5 group-open:hidden" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>

                        <svg class="hidden h-5 w-5 group-open:block" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18"/>
                        </svg>
                    </summary>

                    <div class="absolute right-0 top-14 z-50 w-[min(88vw,340px)] rounded-2xl border border-rif-line bg-white p-4 shadow-xl">

                        <nav aria-label="Mobile navigation" class="flex flex-col gap-1">

                            <a href="{{ url('/') }}"
                               class="rounded-xl px-4 py-3 text-sm font-semibold text-rif-ink transition hover:bg-rif-ivory hover:text-rif-teal">
                                Home
                            </a>

                            <a href="{{ url('/products') }}"
                               class="rounded-xl px-4 py-3 text-sm font-semibold text-rif-ink transition hover:bg-rif-ivory hover:text-rif-teal">
                                Shop
                            </a>

                            <a href="{{ url('/baskets') }}"
                               class="rounded-xl px-4 py-3 text-sm font-semibold text-rif-ink transition hover:bg-rif-ivory hover:text-rif-teal">
                                Gift Baskets
                            </a>

                            <a href="{{ url('/cooperatives') }}"
                               class="rounded-xl px-4 py-3 text-sm font-semibold text-rif-ink transition hover:bg-rif-ivory hover:text-rif-teal">
                                Cooperatives
                            </a>

                        </nav>

                        <div class="my-3 border-t border-rif-line"></div>

                        @auth
                            <div class="flex flex-col gap-1">

                                <a href="{{ route('profile.edit') }}"
                                   class="rounded-xl px-4 py-3 text-sm font-semibold text-rif-ink transition hover:bg-rif-ivory">
                                    My Account
                                </a>

                                <a href="{{ url('/dashboard') }}"
                                   class="rounded-xl bg-rif-ocean px-4 py-3 text-center text-sm font-bold text-white transition hover:bg-rif-teal">
                                    Dashboard
                                </a>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full rounded-xl px-4 py-3 text-left text-sm font-semibold text-rif-terracotta transition hover:bg-rif-ivory">
                                        Logout
                                    </button>
                                </form>

                            </div>
                        @else
                            <div class="flex flex-col gap-2">

                                <a href="{{ route('login') }}"
                                   class="rounded-xl px-4 py-3 text-center text-sm font-semibold text-rif-ocean transition hover:bg-rif-ivory">
                                    Login
                                </a>

                                <a href="{{ route('register') }}"
                                   class="rounded-xl bg-rif-ocean px-4 py-3 text-center text-sm font-bold text-white transition hover:bg-rif-teal">
                                    Join Us
                                </a>

                            </div>
                        @endauth

                    </div>
                </details>

            </div>

        </div>
    </div>
</header>
