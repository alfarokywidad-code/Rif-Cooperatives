
<x-guest-layout>

    <div class="mb-7">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-rif-teal">
            Become part of our story
        </span>

        <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-rif-ocean sm:text-4xl">
            Create your account.
        </h2>

        <p class="mt-3 text-sm leading-7 text-rif-muted">
            Join our community and discover the treasures of the Rif.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Account type -->
        <div>
            <label class="rif-label mb-2 block">
                Choose your account type
            </label>

            <div class="grid grid-cols-2 gap-3">

                <label class="cursor-pointer">
                    <input
                        type="radio"
                        name="role"
                        value="customer"
                        class="peer sr-only"
                        @checked(old('role', 'customer') === 'customer')
                    >

                    <span class="flex min-h-12 items-center justify-center rounded-xl border border-rif-line bg-white px-3 text-center text-sm font-semibold text-rif-muted transition peer-checked:border-rif-teal peer-checked:bg-rif-seafoam/25 peer-checked:text-rif-ocean peer-focus-visible:ring-4 peer-focus-visible:ring-rif-teal/15">
                        Customer
                    </span>
                </label>

                <label class="cursor-pointer">
                    <input
                        type="radio"
                        name="role"
                        value="cooperative"
                        class="peer sr-only"
                        @checked(old('role') === 'cooperative')
                    >

                    <span class="flex min-h-12 items-center justify-center rounded-xl border border-rif-line bg-white px-3 text-center text-sm font-semibold text-rif-muted transition peer-checked:border-rif-teal peer-checked:bg-rif-seafoam/25 peer-checked:text-rif-ocean peer-focus-visible:ring-4 peer-focus-visible:ring-rif-teal/15">
                        Cooperative
                    </span>
                </label>

            </div>

            <p class="mt-2 text-xs text-rif-muted">
                Cooperative accounts require admin approval.
            </p>

            <x-input-error :messages="$errors->get('role')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Name -->
        <div>
            <label for="name" class="rif-label mb-2 block">
                Full Name
            </label>

            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Your full name"
                required
                autofocus
                autocomplete="name"
                class="rif-input h-12 w-full"
            >

            <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-600" />
        </div>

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
                autocomplete="username"
                dir="ltr"
                class="rif-input h-12 w-full text-left"
            >

            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Phone -->
        <div>
            <label for="phone" class="rif-label mb-2 block">
                Phone Number
            </label>

            <input
                id="phone"
                type="tel"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="+212 6XXXXXXXX"
                required
                autocomplete="tel"
                dir="ltr"
                class="rif-input h-12 w-full text-left"
            >

            <x-input-error :messages="$errors->get('phone')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="rif-label mb-2 block">
                Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                placeholder="Create a password"
                required
                autocomplete="new-password"
                dir="ltr"
                class="rif-input h-12 w-full text-left"
            >

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Confirm password -->
        <div>
            <label for="password_confirmation" class="rif-label mb-2 block">
                Confirm Password
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                placeholder="Repeat your password"
                required
                autocomplete="new-password"
                dir="ltr"
                class="rif-input h-12 w-full text-left"
            >

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Submit -->
        <button
            type="submit"
            class="group flex h-14 w-full items-center justify-center gap-3 rounded-xl bg-rif-ocean px-6 text-sm font-bold text-white shadow-lg shadow-rif-ocean/15 transition duration-300 hover:-translate-y-0.5 hover:bg-rif-teal hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-rif-teal/20"
        >
            Create Account

            <svg viewBox="0 0 24 24" class="h-5 w-5 transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
        </button>

    </form>

    <div class="mt-7 border-t border-rif-line pt-6 text-center">
        <p class="text-sm text-rif-muted">
            Already have an account?

            <a
                href="{{ route('login') }}"
                class="ml-1 font-bold text-rif-teal transition hover:text-rif-ocean"
            >
                Sign In
            </a>
        </p>
    </div>

</x-guest-layout>
