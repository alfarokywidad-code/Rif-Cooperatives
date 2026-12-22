
<x-guest-layout>

    <div class="mx-auto grid w-full max-w-[1500px] grid-cols-1 overflow-hidden bg-white lg:min-h-[750px] lg:grid-cols-2">

        <!-- Left Side -->
        <section class="flex min-h-[500px] flex-col justify-between bg-[#1B5E3F] px-8 py-12 text-white sm:px-12 lg:min-h-[750px] lg:px-16">

            <div>
                <span class="inline-block rounded-full border border-white/30 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-widest">
                    A Taste of the Rif
                </span>

                <h1 class="mt-12 text-5xl font-bold leading-tight sm:text-6xl" style="font-family: 'Playfair Display', serif;">
                    Rooted in
                    <span class="block mt-2 text-[#E7C18E]">Tradition.</span>
                    <span class="block">Made with Love.</span>
                </h1>

                <p class="mt-7 max-w-md text-sm leading-8 text-white/80">
                    Explore the authentic flavors and handmade treasures
                    of Northern Morocco. Every product tells a story.
                    Every purchase supports a local family.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-2 gap-4">
                <div class="rounded-2xl border border-white/20 bg-white/10 p-5">

                    <h3 class="mt-3 font-bold">Natural Honey</h3>
                    <p class="mt-1 text-xs text-white/70">A gift from nature</p>
                </div>

                <div class="rounded-2xl border border-white/20 bg-white/10 p-5">
                    <span class="text-3xl">🫒</span>
                    <h3 class="mt-3 font-bold">Olive Oil</h3>
                    <p class="mt-1 text-xs text-white/70">Tradition in every drop</p>
                </div>
            </div>

            <p class="mt-8 text-center text-xs uppercase tracking-widest text-white/60">
                Supporting local hands and heritage
            </p>

        </section>

        <!-- Right Side -->
        <section class="flex items-center justify-center bg-[#FBFAF6] px-6 py-12 sm:px-12 lg:px-16">

            <div class="w-full max-w-[460px]">

                <div class="mb-8">
                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-[#EAF0E8] text-xl text-[#1B5E3F]">
                        ✦
                    </div>

                    <p class="mb-2 text-xs font-bold uppercase tracking-widest text-[#A77A43]">
                        Welcome to our community
                    </p>

                    <h2 class="text-3xl font-bold text-[#1B5E3F] sm:text-4xl" style="font-family: 'Playfair Display', serif;">
                        Create Your Account
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-[#7C8980]">
                        Sign up to discover local products and connect with cooperatives.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block text-sm font-bold text-[#344C3D]">Full Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}"
                               placeholder="Your full name" required autofocus autocomplete="name"
                               class="h-12 w-full rounded-xl border border-[#E0E5DC] bg-white px-4 text-sm text-[#26372F] outline-none focus:border-[#1B5E3F] focus:ring-4 focus:ring-[#1B5E3F]/10">
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-bold text-[#344C3D]">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               placeholder="you@example.com" required autocomplete="username" dir="ltr"
                               class="h-12 w-full rounded-xl border border-[#E0E5DC] bg-white px-4 text-left text-sm text-[#26372F] outline-none focus:border-[#1B5E3F] focus:ring-4 focus:ring-[#1B5E3F]/10">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="phone" class="mb-2 block text-sm font-bold text-[#344C3D]">Phone Number</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}"
                               placeholder="+212 6XXXXXXXX" required autocomplete="tel" dir="ltr"
                               class="h-12 w-full rounded-xl border border-[#E0E5DC] bg-white px-4 text-left text-sm text-[#26372F] outline-none focus:border-[#1B5E3F] focus:ring-4 focus:ring-[#1B5E3F]/10">
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-bold text-[#344C3D]">Password</label>
                        <input id="password" type="password" name="password"
                               placeholder="Create a password" required autocomplete="new-password" dir="ltr"
                               class="h-12 w-full rounded-xl border border-[#E0E5DC] bg-white px-4 text-left text-sm text-[#26372F] outline-none focus:border-[#1B5E3F] focus:ring-4 focus:ring-[#1B5E3F]/10">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-bold text-[#344C3D]">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               placeholder="Repeat your password" required autocomplete="new-password" dir="ltr"
                               class="h-12 w-full rounded-xl border border-[#E0E5DC] bg-white px-4 text-left text-sm text-[#26372F] outline-none focus:border-[#1B5E3F] focus:ring-4 focus:ring-[#1B5E3F]/10">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <button type="submit"
                            class="flex h-14 w-full items-center justify-center gap-3 rounded-xl bg-[#1B5E3F] px-6 text-sm font-bold text-white shadow-lg transition hover:bg-[#154B32]">
                        Create Account
                        <span class="text-lg">→</span>
                    </button>
                </form>

                <div class="mt-8 border-t border-[#E7EAE3] pt-6 text-center">
                    <p class="text-sm text-[#7C8980]">
                        Already have an account?
                        <a href="{{ route('login') }}" class="ml-1 font-bold text-[#1B5E3F] hover:text-[#A7C957]">
                            Sign In
                        </a>
                    </p>
                </div>

            </div>
        </section>

    </div>

</x-guest-layout>
