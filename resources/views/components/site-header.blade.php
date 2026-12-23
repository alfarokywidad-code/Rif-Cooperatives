
<header class="sticky top-0 z-50 border-b border-[#E8E4D9] bg-[#F8F6EF]/95 font-['DM_Sans'] backdrop-blur-xl">

    <div class="mx-auto flex max-w-[1600px] items-center justify-between px-6 py-5 lg:px-16 xl:px-20">

        {{-- Brand --}}
        <a href="{{ url('/') }}" class="group flex shrink-0 items-center gap-4">

            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#173D30] shadow-md transition group-hover:bg-[#245B43] lg:h-16 lg:w-16">
                <svg viewBox="0 0 64 64" class="h-11 w-11 lg:h-12 lg:w-12" fill="none">
                    <path d="M7 43L23 20L32 32L40 23L57 45H7Z" fill="#F5EAD4"/>
                    <path d="M19 26L23 20L28 27L23 25Z" fill="#D4A373"/>
                    <path d="M37 27L40 23L46 31L40 28Z" fill="#D4A373"/>
                    <path d="M15 49C26 44 37 39 49 29" stroke="#D4A373" stroke-width="2.3" stroke-linecap="round"/>
                    <path d="M25 44C21 38 17 39 15 42C18 47 21 47 25 44Z" fill="#A7C957"/>
                    <path d="M34 39C31 33 34 30 38 29C40 34 38 38 34 39Z" fill="#A7C957"/>
                    <path d="M42 34C42 29 47 27 51 29C49 34 46 36 42 34Z" fill="#A7C957"/>
                </svg>
            </div>

            <div>
                <span class="block font-['Playfair_Display'] text-2xl font-bold tracking-tight text-[#173D30] lg:text-3xl">
                    Rif Cooperatives
                </span>
                <span class="mt-1 block text-[10px] font-bold uppercase tracking-[0.22em] text-[#A77A43] lg:text-xs">
                    From the Rif, with love
                </span>
            </div>

        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden items-center gap-9 lg:flex xl:gap-12">

            <a href="{{ url('/') }}" class="text-base font-semibold text-[#526057] transition hover:text-[#A77A43] xl:text-lg">
                Home
            </a>

            <a href="{{ url('/products') }}" class="text-base font-semibold text-[#526057] transition hover:text-[#A77A43] xl:text-lg">
                Shop
            </a>

            <a href="{{ url('/baskets') }}" class="text-base font-semibold text-[#526057] transition hover:text-[#A77A43] xl:text-lg">
                Gift Baskets
            </a>

            <a href="{{ url('/cooperatives') }}" class="text-base font-semibold text-[#526057] transition hover:text-[#A77A43] xl:text-lg">
                Cooperatives
            </a>

        </nav>

        {{-- Account Actions --}}
        <div class="flex items-center gap-4">

            {{-- Shopping Cart --}}
            @php
                $headerCartCount = collect(session('cart', []))->sum('quantity');
            @endphp

            <button
                type="button"
                x-data
                x-on:click="$dispatch('open-cart')"
                aria-label="Open shopping cart"
                class="relative flex h-12 w-12 items-center justify-center rounded-full bg-[#F8F6EF] text-[#173D30] transition hover:bg-[#EDEFE5]"
            >
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                        d="M3 3h2l2.4 12.2a2 2 0 002 1.6h8.9a2 2 0 002-1.6L22 7H6" />
                    <circle cx="10" cy="20" r="1" />
                    <circle cx="18" cy="20" r="1" />
                </svg>

                @if($headerCartCount > 0)
                    <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-[#A7C957] px-1 text-[10px] font-bold text-[#173D30]">
                        {{ $headerCartCount }}
                    </span>
                @endif
            </button>

            @auth

                <a href="{{ route('profile.edit') }}"
                   class="hidden text-base font-semibold text-[#526057] transition hover:text-[#A77A43] sm:inline-flex">
                    My Account
                </a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ url('/admin/dashboard') }}"
                       class="hidden rounded-xl bg-[#173D30] px-6 py-3.5 text-base font-bold text-white shadow-sm transition hover:bg-[#245B43] md:inline-flex">
                        Dashboard
                    </a>
                @elseif(auth()->user()->role === 'cooperative')
                    <a href="{{ url('/coop/dashboard') }}"
                       class="hidden rounded-xl bg-[#173D30] px-6 py-3.5 text-base font-bold text-white shadow-sm transition hover:bg-[#245B43] md:inline-flex">
                        Dashboard
                    </a>
                @else
                    <a href="{{ url('/dashboard') }}"
                       class="hidden rounded-xl bg-[#173D30] px-6 py-3.5 text-base font-bold text-white shadow-sm transition hover:bg-[#245B43] md:inline-flex">
                        Dashboard
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button type="submit" class="text-base font-semibold text-[#A15D4B] transition hover:text-red-700">
                        Logout
                    </button>
                </form>

            @else

                <a href="{{ route('login') }}"
                   class="hidden text-base font-semibold text-[#173D30] transition hover:text-[#A77A43] sm:inline-flex">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="rounded-xl bg-[#173D30] px-6 py-3.5 text-base font-bold text-white shadow-sm transition hover:bg-[#245B43] lg:px-7">
                    Join Us
                </a>

            @endauth

        </div>

    </div>

</header>
