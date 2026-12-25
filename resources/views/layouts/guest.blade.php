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

<body class="min-h-screen bg-rif-ivory font-sans text-rif-ink antialiased">

    <main class="grid min-h-screen grid-cols-1 lg:grid-cols-2">

        <!-- Visual side -->
        <aside class="relative isolate flex min-h-[390px] flex-col overflow-hidden bg-rif-ocean text-white lg:min-h-screen">

            <!-- Background image -->
            <img
                src="{{ asset('storage/images/auth-rif-heritage.jpg') }}"
                alt="The Rif mountains and local heritage"
                class="absolute inset-0 h-full w-full object-cover"
            >

            <!-- Image overlay -->
            <div class="absolute inset-0 bg-gradient-to-b from-[#123B4A]/90 via-[#123B4A]/65 to-[#123B4A]/95"></div>

            <!-- Decorative elements -->
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full border border-white/15"></div>
            <div class="pointer-events-none absolute -right-12 -top-12 h-56 w-56 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-rif-teal/20 blur-3xl"></div>

            <!-- Brand -->
            <a href="{{ url('/') }}" class="relative z-10 flex w-fit items-center gap-3 px-7 pt-8 sm:px-12 sm:pt-10 lg:px-14 lg:pt-12">

                <span class="flex h-12 w-12 items-center justify-center rounded-2xl border border-white/20 bg-white/10 backdrop-blur-sm">
                    <svg viewBox="0 0 64 64" class="h-9 w-9" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 43L22 20L33 34L41 23L58 46H6Z" fill="#A8DCD3"/>
                        <path d="M17 27L22 20L28 28L23 26L20 30Z" fill="#F5F0E6"/>
                        <path d="M36 30L41 23L47 32L42 29L39 34Z" fill="#F5F0E6"/>
                        <path d="M13 49C25 44 37 41 51 32" stroke="#D6B98C" stroke-width="2.5" stroke-linecap="round"/>
                        <path d="M24 45C20 39 15 40 13 43C16 48 20 49 24 45Z" fill="#A8DCD3"/>
                        <path d="M34 41C31 35 34 31 38 31C40 36 38 40 34 41Z" fill="#A8DCD3"/>
                    </svg>
                </span>

                <span>
                    <span class="block font-display text-xl font-bold sm:text-2xl">
                        Rif Cooperatives
                    </span>
                    <span class="mt-1 block text-[10px] font-bold uppercase tracking-[0.22em] text-rif-seafoam">
                        From the Rif, with love
                    </span>
                </span>
            </a>

            <!-- Main message -->
            <div class="relative z-10 my-auto max-w-xl px-7 py-12 sm:px-12 lg:px-14">

                <span class="inline-flex items-center gap-2 rounded-full border border-rif-seafoam/30 bg-white/10 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.2em] text-rif-seafoam backdrop-blur-sm">
                    Our roots. Our heritage. Our people.
                </span>

                <h1 class="mt-8 font-display text-4xl font-bold leading-[1.15] sm:text-5xl lg:text-6xl">
                    Discover the
                    <span class="mt-1 block text-rif-seafoam">soul of the Rif.</span>
                </h1>

                <p class="mt-6 max-w-md text-sm leading-8 text-white/80 sm:text-base">
                    From mountain villages to your doorstep, discover authentic
                    products crafted with care by local cooperatives in Northern Morocco.
                </p>
            </div>

            <!-- Bottom text -->
            <div class="relative z-10 hidden border-t border-white/15 px-14 py-6 text-xs tracking-wide text-white/60 lg:block">
                Empowering local communities through authentic craftsmanship.
            </div>

        </aside>

        <!-- Authentication side -->
        <section class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-10 lg:px-14 xl:px-20">

            <div class="w-full max-w-[460px]">

                <!-- Mobile brand -->
                <a href="{{ url('/') }}" class="mb-9 flex items-center gap-3 lg:hidden">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-rif-ocean text-rif-seafoam">
                        <svg viewBox="0 0 64 64" class="h-8 w-8" fill="none">
                            <path d="M6 43L22 20L33 34L41 23L58 46H6Z" fill="currentColor"/>
                            <path d="M13 49C25 44 37 41 51 32" stroke="#D6B98C" stroke-width="2.5" stroke-linecap="round"/>
                        </svg>
                    </span>

                    <span class="font-display text-xl font-bold text-rif-ocean">
                        Rif Cooperatives
                    </span>
                </a>

                {{ $slot }}

                <p class="mt-9 text-center text-[11px] tracking-wide text-rif-muted/70">
                    © {{ date('Y') }} Rif Cooperatives. Made with care in the Rif.
                </p>

            </div>
        </section>

    </main>

</body>
</html>
