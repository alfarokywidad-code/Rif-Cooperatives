
<x-guest-layout>
    <div class="mx-auto w-full max-w-lg px-6 py-12 text-center">

        <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-amber-100">
            <svg class="h-8 w-8 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>

        <h1 class="mb-3 text-3xl font-bold text-gray-900">
            Your application is under review
        </h1>

        <p class="mb-8 leading-7 text-gray-600">
            Thank you for joining Rif Cooperatives.
            Your cooperative account is waiting for administrator approval.
            You will be able to access your cooperative dashboard once approved.
        </p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="rounded-xl bg-green-800 px-7 py-3 font-semibold text-white transition hover:bg-green-900">
                Sign out
            </button>
        </form>

    </div>
</x-guest-layout>
