<x-guest-layout>

    <div class="mb-9">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#A77A43]">
            Welcome back
        </span>

        <h2 class="mt-3 font-['Playfair_Display'] text-3xl font-bold text-[#1B5E3F] sm:text-4xl">
            Good to see you again.
        </h2>

        <p class="mt-3 text-sm leading-7 text-[#7C8980]">
            Sign in to discover local treasures and follow your orders.
        </p>
    </div>

    <x-auth-session-status class="mb-5 text-sm font-medium text-[#1B5E3F]" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <!-- Email -->
        <div>
            <label for="email" class="mb-2 block text-sm font-bold text-[#344C3D]">
                Email Address
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="you@example.com"
                required
                autofocus
                autocomplete="username"
                dir="ltr"
                class="h-13 w-full rounded-xl border border-[#E0E5DC] bg-white px-4 text-left text-sm text-[#26372F] outline-none transition placeholder:text-[#AAB2AA] focus:border-[#1B5E3F] focus:ring-4 focus:ring-[#1B5E3F]/10"
            >

            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Password -->
        <div>
            <div class="mb-2 flex items-center justify-between gap-3">
                <label for="password" class="block text-sm font-bold text-[#344C3D]">
                    Password
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#A77A43] transition hover:text-[#1B5E3F]">
                        Forgot password?
                    </a>
                @endif
            </div>

            <input
                id="password"
                type="password"
                name="password"
                placeholder="Enter your password"
                required
                autocomplete="current-password"
                dir="ltr"
                class="h-13 w-full rounded-xl border border-[#E0E5DC] bg-white px-4 text-left text-sm text-[#26372F] outline-none transition placeholder:text-[#AAB2AA] focus:border-[#1B5E3F] focus:ring-4 focus:ring-[#1B5E3F]/10"
            >

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Remember me -->
        <label class="flex w-fit cursor-pointer items-center gap-3 text-sm text-[#68766D]">
            <input
                type="checkbox"
                name="remember"
                class="h-4 w-4 rounded border-[#C9D1C8] text-[#1B5E3F] focus:ring-[#1B5E3F]"
            >
            Remember me
        </label>

        <!-- Submit -->
        <button
            type="submit"
            class="group flex h-14 w-full items-center justify-center gap-3 rounded-xl bg-[#1B5E3F] px-6 text-sm font-bold text-white shadow-lg shadow-[#1B5E3F]/15 transition hover:-translate-y-0.5 hover:bg-[#154B32] hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-[#1B5E3F]/20"
        > Sign In
            <svg viewBox="0 0 24 24" class="h-5 w-5 transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
        </button>

    </form>

    <div class="mt-8 border-t border-[#E7EAE3] pt-6 text-center">
        <p class="text-sm text-[#7C8980]">
            New to Rif Cooperatives?

            <a href="{{ route('register') }}" class="ml-1 font-bold text-[#1B5E3F] transition hover:text-[#A77A43]">
                Create an account
            </a>
        </p>
    </div>

</x-guest-layout>