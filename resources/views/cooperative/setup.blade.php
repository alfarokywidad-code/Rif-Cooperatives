
<x-app-layout>
    <div class="min-h-screen bg-[#f7f7f2] px-4 py-12">
        <div class="mx-auto max-w-3xl">

            <div class="mb-8">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-700">
                    Cooperative registration
                </p>

                <h1 class="mt-3 text-3xl font-bold text-gray-900">
                    Tell us about your cooperative
                </h1>

                <p class="mt-3 text-gray-600">
                    Complete your cooperative profile. Our team will review
                    your information before activating your seller account.
                </p>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm sm:p-9">

                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 p-4 text-sm text-red-700">
                        <p class="font-semibold">Please correct the following:</p>
                        <ul class="mt-2 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('cooperative.setup.store') }}"
                      class="space-y-6">
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block font-medium text-gray-800">
                            Cooperative name
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-emerald-600 focus:ring-emerald-600"
                            placeholder="e.g. Rif Women's Cooperative"
                        >
                    </div>

                    <div>
                        <label for="village" class="mb-2 block font-medium text-gray-800">
                            Village or location
                        </label>
                        <input
                            id="village"
                            name="village"
                            type="text"
                            value="{{ old('village') }}"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-emerald-600 focus:ring-emerald-600"
                            placeholder="e.g. Al Hoceima"
                        >
                    </div>

                    <div>
                        <label for="story" class="mb-2 block font-medium text-gray-800">
                            Our story
                        </label>
                        <textarea
                            id="story"
                            name="story"
                            rows="5"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-emerald-600 focus:ring-emerald-600"
                            placeholder="Tell customers about your cooperative, your work and your products..."
                        >{{ old('story') }}</textarea>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="founded_year" class="mb-2 block font-medium text-gray-800">
                                Founded year
                            </label>
                            <input
                                id="founded_year"
                                name="founded_year"
                                type="number"
                                value="{{ old('founded_year') }}"
                                min="1800"
                                max="{{ date('Y') }}"
                                class="w-full rounded-xl border-gray-300 focus:border-emerald-600 focus:ring-emerald-600"
                                placeholder="e.g. 2018"
                            >
                        </div>

                        <div>
                            <label for="members_count" class="mb-2 block font-medium text-gray-800">
                                Number of members
                            </label>
                            <input
                                id="members_count"
                                name="members_count"
                                type="number"
                                value="{{ old('members_count') }}"
                                min="1"
                                class="w-full rounded-xl border-gray-300 focus:border-emerald-600 focus:ring-emerald-600"
                                placeholder="e.g. 12"
                            >
                        </div>
                    </div>

                    <label class="flex items-center gap-3">
                        <input
                            type="checkbox"
                            name="women_led"
                            value="1"
                            @checked(old('women_led'))
                            class="rounded border-gray-300 text-emerald-700 focus:ring-emerald-600"
                        >
                        <span class="text-sm text-gray-700">
                            This cooperative is women-led.
                        </span>
                    </label>

                    <div class="border-t border-gray-100 pt-6">
                        <button
                            type="submit"
                            class="w-full rounded-xl bg-emerald-800 px-6 py-3.5 font-semibold text-white transition hover:bg-emerald-900"
                        >
                            Submit cooperative profile
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
