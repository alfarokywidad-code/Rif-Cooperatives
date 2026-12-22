<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Rif Cooperatives') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F6EF] font-['DM_Sans'] text-[#26372F] antialiased">

    <main class="grid min-h-screen grid-cols-1 lg:grid-cols-[1.02fr_0.98fr]">
        <!-- Left: Brand and visual identity -->
        <aside class="relative isolate flex min-h-[390px] flex-col overflow-hidden bg-[#173D30] px-7 py-8 text-white sm:px-12 sm:py-10 lg:min-h-screen lg:px-16 lg:py-12">

            <!-- Decorative background -->
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -right-12 -top-12 h-56 w-56 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-[#A7C957]/10 blur-3xl"></div>

            <!-- Brand logo -->
            <a href="{{ url('/') }}" class="relative z-10 flex w-fit items-center gap-3">
                <svg viewBox="0 0 64 64" class="h-14 w-14 shrink-0" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Rif Cooperatives logo">
                    <rect x="1" y="1" width="62" height="62" rx="19" fill="#F5EAD4"/>

                    <!-- Mountain -->
                    <path d="M9 39L23 21L32 32L39 24L55 43H9Z" fill="#1B5E3F"/>

                    <!-- Mountain snow / ridge -->
                    <path d="M19 26L23 21L28 27L24 26L22 29Z" fill="#D4A373"/>
                    <path d="M36 28L39 24L44 30L39 28L37 31Z" fill="#D4A373"/>

                    <!-- Olive branch -->
                    <path d="M17 46C27 42 35 39 47 30" stroke="#A77A43" stroke-width="2.2" stroke-linecap="round"/>

                    <path d="M25 43C22 37 17 37 15 40C17 45 21 46 25 43Z" fill="#8AA85A"/>
                    <path d="M32 39C29 33 32 29 36 29C38 34 36 38 32 39Z" fill="#8AA85A"/>
                    <path d="M39 35C39 29 44 27 48 29C47 34 43 36 39 35Z" fill="#8AA85A"/>

                    <circle cx="17" cy="48" r="2" fill="#D4A373"/>
                    <circle cx="48" cy="30" r="2" fill="#D4A373"/>

                </svg>

                <span>
                    <span class="block font-['Playfair_Display'] text-xl font-bold tracking-tight sm:text-2xl">
                        Rif Cooperatives
                    </span>
                    <span class="mt-0.5 block text-[10px] font-semibold uppercase tracking-[0.24em] text-[#D4A373]">
                        From the Rif, with love
                    </span>
                </span>

            </a>

            <!-- Main message -->
            <div class="relative z-10 my-auto max-w-xl py-12 lg:py-0">

                <span class="inline-flex items-center gap-2 rounded-full border border-[#D4A373]/40 bg-white/5 px-4 py-2 text-[11px] font-bold uppercase tracking-[0.2em] text-[#E8C99F]">
                    Our roots. Our heritage. Our people.
                </span>

                <h1 class="mt-8 max-w-lg font-['Playfair_Display'] text-4xl font-bold leading-[1.16] sm:text-5xl lg:text-6xl">
                    Discover the
                    <span class="block text-[#D4A373]">soul of the Rif.</span>
                </h1>

                <p class="mt-6 max-w-md text-sm leading-8 text-[#E1E9E2] sm:text-base">
                    From mountain villages to your doorstep, discover authentic
                    products crafted with care by local cooperatives in Northern Morocco.
                </p>

                <!-- Decorative product information -->
                <div class="mt-10 grid max-w-md grid-cols-2 gap-3">

                    <div class="rounded-2xl border border-white/15 bg-white/[0.07] p-4 backdrop-blur-sm">
                        <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-[#D4A373]/20">
                            <svg viewBox="0 0 24 24" class="h-6 w-6 text-[#E8C99F]" fill="none" stroke="currentColor" stroke-width="1.6">
                                <path d="M8 5h8l2 3-1 12H7L6 8l2-3Z"/>
                                <path d="M9 5c0-2 1-3 3-3s3 1 3 3"/>
                                <path d="M9 12h6M10 15h4"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold">Natural Honey</h3>
                        <p class="mt-1 text-xs text-white/60">A gift from nature</p>
                    </div>

                    <div class="rounded-2xl border border-white/15 bg-white/[0.07] p-4 backdrop-blur-sm">
                        <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-[#A7C957]/20">
                            <svg viewBox="0 0 24 24" class="h-6 w-6 text-[#C5D99B]" fill="none" stroke="currentColor" stroke-width="1.6">
                                <path d="M12 21s-7-4.5-7-11a7 7 0 0 1 14 0c0 6.5-7 11-7 11Z"/>
                                <path d="M12 17V7m0 6c-2-2-4-2-5-2m5-1c1-2 3-3 5-3"/>
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold">Olive Oil</h3>
                        <p class="mt-1 text-xs text-white/60">Tradition in every drop</p>
                    </div>

                </div>
            </div>

            <!-- Mountain illustration -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-48 opacity-70 sm:h-64">
                <svg viewBox="0 0 800 300" preserveAspectRatio="none" class="h-full w-full">
                    <path d="M0 190L120 80L210 160L340 35L465 170L560 90L700 185L800 115V300H0Z" fill="#426B4D"/>
                    <path d="M0 225L150 140L280 220L430 115L570 220L700 145L800 190V300H0Z" fill="#294F3B"/>
                    <path d="M0 265C160 205 260 270 410 230C550 190 680 240 800 210V300H0Z" fill="#173D30"/>
                </svg>
            </div>

            <div class="relative z-10 mt-auto hidden border-t border-white/10 pt-6 text-xs tracking-wide text-white/50 lg:block">
                Empowering local communities through authentic craftsmanship.
            </div>

        </aside>

        <!-- Right: Authentication content -->
        <section class="flex items-center justify-center px-5 py-12 sm:px-10 lg:px-12 xl:px-16">

            <div class="w-full max-w-[460px]">

                <!-- Mobile brand -->
                <a href="{{ url('/') }}" class="mb-9 flex items-center gap-2 lg:hidden">

                    <svg viewBox="0 0 64 64" class="h-11 w-11" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="1" y="1" width="62" height="62" rx="19" fill="#E9EFE5"/>
                        <path d="M9 39L23 21L32 32L39 24L55 43H9Z" fill="#1B5E3F"/>
                        <path d="M17 46C27 42 35 39 47 30" stroke="#A77A43" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M25 43C22 37 17 37 15 40C17 45 21 46 25 43Z" fill="#8AA85A"/>
                        <path d="M32 39C29 33 32 29 36 29C38 34 36 38 32 39Z" fill="#8AA85A"/>
                        <path d="M39 35C39 29 44 27 48 29C47 34 43 36 39 35Z" fill="#8AA85A"/>
                    </svg>

                    <span class="font-['Playfair_Display'] text-lg font-bold text-[#1B5E3F]">
                        Rif Cooperatives
                    </span>

                </a>

                {{ $slot }}

                <p class="mt-10 text-center text-[11px] tracking-wide text-[#9A9E96]">
                    © {{ date('Y') }} Rif Cooperatives. Made with care in the Rif.
                </p>

            </div>

        </section>

    </main>

</body>
</html>
