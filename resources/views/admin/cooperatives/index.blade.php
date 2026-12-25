
<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6]">

        <div class="rif-container py-8 sm:py-10 lg:py-12">

            {{-- Page Header --}}
            <section class="mb-9">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">

                    <div>
                        <div class="mb-3 flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-[#168C91]"></span>
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#168C91]">
                                Marketplace administration
                            </p>
                        </div>

                        <h1 class="font-display text-3xl font-bold tracking-tight text-[#123B4A] sm:text-4xl">
                            Cooperative approvals
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-7 text-[#68797B] sm:text-base">
                            Review each cooperative's information and story before welcoming
                            them to the Rif marketplace.
                        </p>
                    </div>

                    <a href="{{ route('dashboard') }}"
                       class="inline-flex w-fit items-center gap-2 rounded-full border border-[#DCE5E1] bg-white px-5 py-3 text-sm font-semibold text-[#123B4A] transition hover:border-[#168C91] hover:bg-[#F2FAF8]">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M15 19l-7-7 7-7"/>
                        </svg>

                        Back to dashboard
                    </a>

                </div>
            </section>


            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-7 flex items-start gap-3 rounded-2xl border border-[#A8DCD3] bg-[#EAF7F3] px-5 py-4 text-sm text-[#245D58]">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="mt-0.5 h-5 w-5 shrink-0"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 13l4 4L19 7"/>
                    </svg>

                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif


            {{-- Pending Summary --}}
            <section class="mb-8">
                <div class="relative overflow-hidden rounded-3xl bg-[#123B4A] p-6 shadow-sm sm:p-8">

                    <div class="pointer-events-none absolute -right-10 -top-16 h-56 w-56 rounded-full border border-white/10"></div>
                    <div class="pointer-events-none absolute -right-1 -top-7 h-36 w-36 rounded-full border border-white/10"></div>

                    <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#A8DCD3]">
                                Approval queue
                            </p>

                            <h2 class="mt-3 font-display text-2xl font-bold text-white sm:text-3xl">
                                Cooperatives awaiting review
                            </h2>

                            <p class="mt-2 max-w-lg text-sm leading-6 text-white/65">
                                Every approval helps a local cooperative reach more customers.
                            </p>
                        </div>

                        <div class="flex items-center gap-4 self-start rounded-2xl border border-white/15 bg-white/10 px-5 py-4 sm:self-center">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D6B98C]/15 text-[#D6B98C]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-6 w-6"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.7">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M12 8v4m0 4h.01M10.3 3.9 2.8 17.2A2 2 0 0 0 4.5 20h15a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-xs font-medium text-white/65">
                                    Waiting for review
                                </p>
                                <p class="mt-0.5 text-3xl font-bold tabular-nums text-white">
                                    {{ $cooperatives->count() }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>


            {{-- Cooperative Applications --}}
            <section>

                <div class="mb-5 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display text-xl font-bold text-[#123B4A]">
                            Applications
                        </h2>
                        <p class="mt-1 text-sm text-[#68797B]">
                            Review the details submitted by each cooperative.
                        </p>
                    </div>

                    <span class="rounded-full border border-[#DCE5E1] bg-white px-3 py-1.5 text-xs font-semibold text-[#68797B]">
                        {{ $cooperatives->count() }} {{ Str::plural('application', $cooperatives->count()) }}
                    </span>
                </div>


                <div class="space-y-5">

                    @forelse ($cooperatives as $cooperative)

                        <article class="overflow-hidden rounded-3xl border border-[#E2E9E6] bg-white shadow-[0_4px_20px_rgba(18,59,74,0.04)] transition hover:shadow-[0_10px_30px_rgba(18,59,74,0.08)]">

                            {{-- Cooperative Main Information --}}
                            <div class="p-5 sm:p-7">

                                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">

                                    <div class="flex min-w-0 gap-4 sm:gap-5">

                                        {{-- Cooperative Logo --}}
                                        <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-[#EAF5F2] text-2xl font-bold text-[#168C91] sm:h-20 sm:w-20">

                                            @if ($cooperative->logo)
                                                <img src="{{ asset('storage/' . $cooperative->logo) }}"
                                                     alt="{{ $cooperative->name }}"
                                                     class="h-full w-full object-cover">
                                            @else
                                                {{ strtoupper(substr($cooperative->name, 0, 1)) }}
                                            @endif

                                        </div>


                                        {{-- Name and Contact --}}
                                        <div class="min-w-0 flex-1">

                                            <h3 class="font-display text-xl font-bold text-[#123B4A] sm:text-2xl">
                                                {{ $cooperative->name }}
                                            </h3>

                                            <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-[#68797B]">

                                                @if ($cooperative->village)
                                                    <span class="inline-flex items-center gap-1.5">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                             class="h-4 w-4 text-[#168C91]"
                                                             fill="none"
                                                             viewBox="0 0 24 24"
                                                             stroke="currentColor"
                                                             stroke-width="1.7">
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  d="M17.657 16.657L13.414 20.9a2 2 0 0 1-2.828 0l-4.243-4.243a8 8 0 1 1 11.314 0Z"/>
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  d="M15 11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                                        </svg>
                                                        {{ $cooperative->village }}
                                                    </span>
                                                @endif

                                                <span class="inline-flex items-center gap-1.5">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="h-4 w-4 text-[#168C91]"
                                                         fill="none"
                                                         viewBox="0 0 24 24"
                                                         stroke="currentColor"
                                                         stroke-width="1.7">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M14 3.13a4 4 0 0 1 0 7.75M14 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
                                                    </svg>
                                                    Submitted by {{ $cooperative->user->name }}
                                                </span>

                                            </div>

                                            <p class="mt-2 break-all text-sm text-[#68797B]">
                                                {{ $cooperative->user->email }}
                                            </p>

                                        </div>
                                    </div>


                                    {{-- Pending Badge --}}
                                    <span class="inline-flex w-fit shrink-0 items-center gap-2 rounded-full border border-[#F0DFC0] bg-[#FBF5E9] px-3.5 py-2 text-xs font-bold text-[#98713A]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#D6B98C]"></span>
                                        Pending review
                                    </span>

                                </div>


                                {{-- Cooperative Story --}}
                                @if ($cooperative->story)
                                    <div class="mt-7 rounded-2xl bg-[#F7F9F7] p-5 sm:p-6">

                                        <div class="flex items-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-4 w-4 text-[#168C91]"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="1.7">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M8 10h8M8 14h5m-9 6 3.5-3H18a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z"/>
                                            </svg>

                                            <p class="text-xs font-bold uppercase tracking-[0.15em] text-[#168C91]">
                                                Cooperative story
                                            </p>
                                        </div>

                                        <p class="mt-3 text-sm leading-7 text-[#52676A]">
                                            {{ $cooperative->story }}
                                        </p>

                                    </div>
                                @endif


                                {{-- Cooperative Details --}}
                                <div class="mt-6 grid grid-cols-1 gap-3 border-t border-[#E9EFEC] pt-5 sm:grid-cols-3">

                                    <div class="rounded-xl bg-[#FAFBF9] px-4 py-3">
                                        <p class="text-xs text-[#829092]">
                                            Founded
                                        </p>
                                        <p class="mt-1 text-sm font-semibold text-[#263B40]">
                                            {{ $cooperative->founded_year ?: 'Not provided' }}
                                        </p>
                                    </div>

                                    <div class="rounded-xl bg-[#FAFBF9] px-4 py-3">
                                        <p class="text-xs text-[#829092]">
                                            Members
                                        </p>
                                        <p class="mt-1 text-sm font-semibold text-[#263B40]">
                                            {{ $cooperative->members_count ?: 'Not provided' }}
                                        </p>
                                    </div>

                                    <div class="rounded-xl bg-[#FAFBF9] px-4 py-3">
                                        <p class="text-xs text-[#829092]">
                                            Women-led cooperative
                                        </p>
                                        <p class="mt-1 text-sm font-semibold {{ $cooperative->women_led ? 'text-[#66834D]' : 'text-[#263B40]' }}">
                                            {{ $cooperative->women_led ? 'Yes' : 'No' }}
                                        </p>
                                    </div>

                                </div>


                                {{-- Approval Action --}}
                                <div class="mt-6 flex flex-col gap-3 border-t border-[#E9EFEC] pt-5 sm:flex-row sm:items-center sm:justify-between">

                                    <p class="text-xs leading-5 text-[#829092]">
                                        Please review the submitted information before approving.
                                    </p>

                                    <form method="POST"
                                          action="{{ route('admin.cooperatives.approve', $cooperative) }}"
                                          onsubmit="return confirm('Are you sure you want to approve this cooperative?')">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#123B4A] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#168C91] focus:outline-none focus:ring-2 focus:ring-[#168C91] focus:ring-offset-2 sm:w-auto">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-4 w-4"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor"
                                                 stroke-width="1.8">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="m5 12 4 4L19 6"/>
                                            </svg>

                                            Approve cooperative
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </article>

                    @empty

                        {{-- Empty State --}}
                        <div class="rounded-3xl border border-[#E2E9E6] bg-white px-6 py-16 text-center shadow-sm sm:py-20">

                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#EAF5F2] text-[#168C91]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-8 w-8"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     stroke-width="1.7">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="m5 12 4 4L19 6"/>
                                </svg>
                            </div>

                            <h3 class="mt-5 font-display text-2xl font-bold text-[#123B4A]">
                                All caught up!
                            </h3>

                            <p class="mx-auto mt-2 max-w-md text-sm leading-7 text-[#68797B]">
                                There are no cooperatives waiting for approval.
                                New applications will appear here when submitted.
                            </p>

                            <a href="{{ route('dashboard') }}"
                               class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#123B4A] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#168C91]">
                                Return to dashboard
                            </a>

                        </div>

                    @endforelse

                </div>
            </section>

        </div>
    </div>
</x-app-layout>