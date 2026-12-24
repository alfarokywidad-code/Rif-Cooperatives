
<x-app-layout>
    <div class="min-h-screen bg-[#f8f7f2] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-700">
                        Marketplace administration
                    </p>
                    <h1 class="mt-2 text-3xl font-bold text-gray-900">
                        Cooperative approvals
                    </h1>
                    <p class="mt-2 text-gray-500">
                        Review cooperative profiles before allowing them to sell.
                    </p>
                </div>

                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center justify-center rounded-full border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Back to dashboard
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Waiting for review</p>
                        <p class="mt-1 text-3xl font-bold text-gray-900">
                            {{ $cooperatives->count() }}
                        </p>
                    </div>
                    <div class="rounded-xl bg-amber-50 p-3 text-amber-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 8v4m0 4h.01M10.3 3.9 2.8 17.2A2 2 0 0 0 4.5 20h15a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="space-y-5">
                @forelse ($cooperatives as $cooperative)
                    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                        <div class="flex flex-col gap-5 md:flex-row md:items-start md:justify-between">

                            <div class="flex gap-4">
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-emerald-50 text-xl font-bold text-emerald-800">
                                    @if ($cooperative->logo)
                                        <img src="{{ asset('storage/' . $cooperative->logo) }}"
                                             alt="{{ $cooperative->name }}"
                                             class="h-full w-full object-cover">
                                    @else
                                        {{ strtoupper(substr($cooperative->name, 0, 1)) }}
                                    @endif
                                </div>

                                <div>
                                    <h2 class="text-lg font-bold text-gray-900">
                                        {{ $cooperative->name }}
                                    </h2>
                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $cooperative->village }}
                                    </p>
                                    <p class="mt-2 text-sm text-gray-600">
                                        Submitted by: {{ $cooperative->user->name }}
                                    </p>
                                    <p class="mt-1 text-sm text-gray-500">
                                        {{ $cooperative->user->email }}
                                    </p>
                                </div>
                            </div>

                            <span class="w-fit rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-800">
                                Pending approval
                            </span>
                        </div>

                        @if ($cooperative->story)
                            <div class="mt-5 border-t border-gray-100 pt-5">
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Cooperative story
                                </p>
                                <p class="mt-2 text-sm leading-7 text-gray-600">
                                    {{ $cooperative->story }}
                                </p>
                            </div>
                        @endif

                        <div class="mt-5 flex flex-wrap gap-5 border-t border-gray-100 pt-5 text-sm text-gray-500">
                            @if ($cooperative->founded_year)
                                <span>Founded: {{ $cooperative->founded_year }}</span>
                            @endif

                            @if ($cooperative->members_count)
                                <span>Members: {{ $cooperative->members_count }}</span>
                            @endif

                            <span>
                                Women-led:
                                {{ $cooperative->women_led ? 'Yes' : 'No' }}
                            </span>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <form method="POST"
                                  action="{{ route('admin.cooperatives.approve', $cooperative) }}"
                                  onsubmit="return confirm('Approve this cooperative?')">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="rounded-full bg-emerald-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800">
                                    Approve cooperative
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl bg-white px-6 py-16 text-center shadow-sm ring-1 ring-gray-100">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="m5 12 4 4L19 6"/>
                            </svg>
                        </div>
                        <h2 class="mt-4 text-lg font-bold text-gray-900">
                            All caught up
                        </h2>
                        <p class="mt-2 text-sm text-gray-500">
                            There are no cooperatives waiting for approval.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
