
<x-guest-layout>

    <div class="mb-9">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-rif-teal">
            Welcome back
        </span>

        <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-rif-ocean sm:text-4xl">
            Good to see you again.
        </h2>

        <p class="mt-3 text-sm leading-7 text-rif-muted">
            Sign in to discover local treasures and follow your orders.
        </p>
    </div>

    <x-auth-session-status
        class="mb-5 text-sm font-medium text-rif-teal"
        :status="session('status')"
    />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="rif-label mb-2 block">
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
                class="rif-input h-13 w-full text-left"
            >

            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Password -->
        <div>
            <div class="mb-2 flex items-center justify-between gap-3">
                <label for="password" class="rif-label">
                    Password
                </label>

                @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        class="text-xs font-bold text-rif-teal transition hover:text-rif-ocean"
                    >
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
                class="rif-input h-13 w-full text-left"
            >

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Remember me -->
        <label class="flex w-fit cursor-pointer items-center gap-3 text-sm text-rif-muted">
            <input
                type="checkbox"
                name="remember"
                class="h-4 w-4 rounded border-rif-line text-rif-teal focus:ring-rif-teal"
            >
            Remember me
        </label>

        <!-- Submit -->
        <button
            type="submit"
            class="group flex h-14 w-full items-center justify-center gap-3 rounded-xl bg-rif-ocean px-6 text-sm font-bold text-white shadow-lg shadow-rif-ocean/15 transition duration-300 hover:-translate-y-0.5 hover:bg-rif-teal hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-rif-teal/20"
        >
            Sign In

            <svg viewBox="0 0 24 24" class="h-5 w-5 transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
        </button>

    </form>

    <div class="mt-8 border-t border-rif-line pt-6 text-center">
        <p class="text-sm text-rif-muted">
            New to Rif Cooperatives?

            <a
                href="{{ route('register') }}"
                class="ml-1 font-bold text-rif-teal transition hover:text-rif-ocean"
            >
                Create an account
            </a>
        </p>
    </div>

</x-guest-layout>