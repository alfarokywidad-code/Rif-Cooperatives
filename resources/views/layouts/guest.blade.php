
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Rif Cooperatives') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FBFAF7] font-['Plus_Jakarta_Sans'] text-[#14211B] antialiased">

    <main class="grid min-h-screen grid-cols-1 lg:grid-cols-[1.05fr_1fr]">

        <!-- Left visual section -->
        <aside class="relative flex min-h-[260px] flex-col overflow-hidden bg-gradient-to-b from-[#0C2A22] via-[#17483A] to-[#C9783F] px-6 py-7 text-white sm:px-10 sm:py-10 lg:min-h-screen lg:px-14">

            <!-- Brand -->
            <a href="{{ url('/') }}"
               class="relative z-10 w-fit font-['Fraunces'] text-2xl font-semibold tracking-tight">
                Rif Cooperatives
                <span class="ml-1 text-[#E9B66B]">.</span>
            </a>

            <!-- Main message -->
            <div class="relative z-10 mt-12 max-w-xl sm:mt-16 lg:mt-[12vh]">

                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-[#F4D8AD]">
                    <span class="h-2 w-2 rounded-full bg-[#E9B66B]"></span>
                    From the Rif, with love
                </span>

                <h2 class="mt-7 max-w-[13ch] font-['Fraunces'] text-4xl font-semibold leading-[1.12] sm:text-5xl lg:text-6xl">
                    A taste of home, sent from the Rif.
                </h2>

                <p class="mt-6 max-w-md text-sm leading-7 text-[#E4EFE9] sm:text-base">
                    Honey, olive oil and couscous from cooperatives around Al Hoceima.
                    Order for yourself or send a gift to your family.
                </p>

                <!-- Small decorative product cards -->
                <div class="mt-10 hidden gap-3 sm:flex">

                    <div class="flex items-center gap-3 rounded-2xl border border-white/15 bg-white/10 p-3 backdrop-blur-sm">
                        {{-- <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#E9B66B]/20 text-2xl">
                        
                        </span> --}}
                        <div>
                            <p class="text-sm font-semibold">Local Honey</p>
                            <p class="text-xs text-white/65">Pure & natural</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-2xl border border-white/15 bg-white/10 p-3 backdrop-blur-sm">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#A7C957]/20 text-2xl">
                            🫒
                        </span>
                        <div>
                            <p class="text-sm font-semibold">Olive Oil</p>
                            <p class="text-xs text-white/65">From local farms</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Decorative mountain shapes -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-2/5">

                <svg viewBox="0 0 600 300"
                     preserveAspectRatio="none"
                     class="absolute bottom-0 h-full w-full"
                     aria-hidden="true">

                    <path fill="#5E7F5B" d="M0 150 90 80l70 55 110-105 95 110 80-55 155 105v110H0z"/>

                    <path fill="#2F5D45" d="M0 205l120-70 100 75 130-95 120 100 130-60v145H0z"/>

                    <path fill="#17392C" d="M0 250c90-60 170-45 250-5s210 10 350-50v105H0z"/>

                    <path fill="#0C2A22" d="M0 280c140-45 260 20 380-5s160-30 220-15v40H0z"/>

                </svg>
            </div>

            <!-- Bottom text -->
            <div class="relative z-10 mt-auto hidden pt-10 text-xs text-white/60 lg:block">
                Supporting local hands. Sharing the taste of home.
            </div>

        </aside>

        <!-- Right form section -->
        <section class="flex items-center justify-center px-5 py-10 sm:px-10 lg:px-12">

            <div class="w-full max-w-[440px]">

                {{ $slot }}

            </div>

        </section>

    </main>

</body>
</html>
