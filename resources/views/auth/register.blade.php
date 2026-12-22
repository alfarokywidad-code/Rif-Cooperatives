<x-guest-layout>

    <div class="mb-8">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#A77A43]">
            Become part of our story
        </span>

        <h2 class="mt-3 font-['Playfair_Display'] text-3xl font-bold text-[#1B5E3F] sm:text-4xl">
            Create your account
        </h2>

        <p class="mt-3 text-sm leading-7 text-[#7C8980]">
            Join our community and discover the treasures of the Rif.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Account type -->
        <div>
            <label class="mb-2 block text-sm font-bold text-[#344C3D]">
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

                    <span class="flex min-h-12 items-center justify-center rounded-xl border border-[#E0E5DC] bg-white px-3 text-center text-sm font-semibold text-[#536158] transition peer-checked:border-[#1B5E3F] peer-checked:bg-[#EAF0E8] peer-checked:text-[#1B5E3F] peer-focus-visible:ring-4 peer-focus-visible:ring-[#1B5E3F]/10">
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

                    <span class="flex min-h-12 items-center justify-center rounded-xl border border-[#E0E5DC] bg-white px-3 text-center text-sm font-semibold text-[#536158] transition peer-checked:border-[#1B5E3F] peer-checked:bg-[#EAF0E8] peer-checked:text-[#1B5E3F] peer-focus-visible:ring-4 peer-focus-visible:ring-[#1B5E3F]/10">
                        Cooperative
                    </span>
                </label>

            </div>

            <p class="mt-2 text-xs text-[#8A958C]">
                Cooperative accounts require admin approval.
            </p>

            <x-input-error :messages="$errors->get('role')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Name -->
        <div>
            <label for="name" class="mb-2 block text-sm font-bold text-[#344C3D]">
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
                class="h-12 w-full rounded-xl border border-[#E0E5DC] bg-white px-4 text-sm text-[#26372F] outline-none transition placeholder:text-[#AAB2AA] focus:border-[#1B5E3F] focus:ring-4 focus:ring-[#1B5E3F]/10"
            >

            <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-600" />
        </div>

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
                autocomplete="username"
                dir="ltr"
                class="h-12 w-full rounded-xl border border-[#E0E5DC] bg-white px-4 text-left text-sm text-[#26372F] outline-none transition placeholder:text-[#AAB2AA] focus:border-[#1B5E3F] focus:ring-4 focus:ring-[#1B5E3F]/10"
            >

            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Phone -->
        <div>
            <label for="phone" class="mb-2 block text-sm font-bold text-[#344C3D]">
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
                class="h-12 w-full rounded-xl border border-[#E0E5DC] bg-white px-4 text-left text-sm text-[#26372F] outline-none transition placeholder:text-[#AAB2AA] focus:border-[#1B5E3F] focus:ring-4 focus:ring-[#1B5E3F]/10"
            >

            <x-input-error :messages="$errors->get('phone')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="mb-2 block text-sm font-bold text-[#344C3D]">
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
                class="h-12 w-full rounded-xl border border-[#E0E5DC] bg-white px-4 text-left text-sm text-[#26372F] outline-none transition placeholder:text-[#AAB2AA] focus:border-[#1B5E3F] focus:ring-4 focus:ring-[#1B5E3F]/10"
            >

            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Confirm password -->
        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-bold text-[#344C3D]">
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
                class="h-12 w-full rounded-xl border border-[#E0E5DC] bg-white px-4 text-left text-sm text-[#26372F] outline-none transition placeholder:text-[#AAB2AA] focus:border-[#1B5E3F] focus:ring-4 focus:ring-[#1B5E3F]/10"
            >

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Submit -->
        <button
            type="submit"
            class="group flex h-14 w-full items-center justify-center gap-3 rounded-xl bg-[#1B5E3F] px-6 text-sm font-bold text-white shadow-lg shadow-[#1B5E3F]/15 transition hover:-translate-y-0.5 hover:bg-[#154B32] hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-[#1B5E3F]/20"
        >
            Create Account

            <svg viewBox="0 0 24 24" class="h-5 w-5 transition group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
        </button>

    </form>

    <div class="mt-8 border-t border-[#E7EAE3] pt-6 text-center">
        <p class="text-sm text-[#7C8980]">
            Already have an account?

            <a href="{{ route('login') }}" class="ml-1 font-bold text-[#1B5E3F] transition hover:text-[#A77A43]">
                Sign In
            </a>
        </p>
    </div>

</x-guest-layout>
