
<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6]">
        <div class="rif-container py-8 sm:py-10 lg:py-12">

            {{-- Page Header --}}
            <section class="relative mb-8 overflow-hidden rounded-[28px] bg-[#123B4A] px-6 py-8 text-white sm:px-9 sm:py-10">
                <div class="pointer-events-none absolute -right-12 -top-16 h-56 w-56 rounded-full border-[28px] border-white/5"></div>
                <div class="pointer-events-none absolute -bottom-24 right-32 h-48 w-48 rounded-full bg-[#168C91]/20 blur-2xl"></div>

                <div class="relative flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="mb-3 text-xs font-semibold uppercase tracking-[0.22em] text-[#A8DCD3]">
                            Admin / Catalog
                        </p>

                        <h1 class="font-display text-3xl font-semibold sm:text-4xl">
                            Product Labels
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-6 text-white/70">
                            Organize product labels and help customers discover products
                            through meaningful characteristics.
                        </p>
                    </div>

                    <a href="{{ route('admin.labels.create') }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#A8DCD3] px-5 py-3 text-sm font-semibold text-[#123B4A] transition hover:bg-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        Create Label
                    </a>
                </div>
            </section>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-[#A8DCD3] bg-white px-5 py-4 text-sm font-medium text-[#168C91]">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-[#D77B61]/30 bg-white px-5 py-4 text-sm font-medium text-[#B95742]">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Overview --}}
            <div class="mb-7 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#68797B]">Total Labels</p>
                    <div class="mt-2 flex items-end justify-between">
                        <p class="font-display text-3xl font-semibold text-[#123B4A]">
                            {{ $totalLabels }}
                        </p>
                        <span class="rounded-xl bg-[#EAF5F2] p-3 text-[#168C91]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="m20.59 13.41-7.17 7.17a2 2 0 0 1-2.83 0L3 13V3h10l7.59 7.59a2 2 0 0 1 0 2.82Z"/>
                                <circle cx="7.5" cy="7.5" r="1"/>
                            </svg>
                        </span>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm">
                    <p class="text-sm text-[#68797B]">Labels in this page</p>
                    <p class="mt-2 font-display text-3xl font-semibold text-[#123B4A]">
                        {{ $labels->count() }}
                    </p>
                    <p class="mt-1 text-xs text-[#68797B]">
                        Showing current results
                    </p>
                </div>
            </div>

            {{-- Labels Table --}}
            <section class="overflow-hidden rounded-[24px] border border-[#E2E9E6] bg-white shadow-sm">

                <div class="flex flex-col gap-4 border-b border-[#E2E9E6] p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h2 class="font-display text-xl font-semibold text-[#123B4A]">
                            All Labels
                        </h2>
                        <p class="mt-1 text-sm text-[#68797B]">
                            Manage the labels assigned to your catalog.
                        </p>
                    </div>

                    <form method="GET" action="{{ route('admin.labels.index') }}"
                          class="flex w-full gap-2 sm:w-auto">
                        <div class="relative min-w-0 flex-1 sm:w-64">
                            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#68797B]"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-4-4"/>
                            </svg>
                            <input type="search"
                                   name="search"
                                   value="{{ $search }}"
                                   placeholder="Search labels..."
                                   class="w-full rounded-xl border border-[#E2E9E6] bg-[#FAFBF9] py-2.5 pl-9 pr-3 text-sm text-[#263B40] placeholder:text-[#8A9999] focus:border-[#168C91] focus:outline-none focus:ring-2 focus:ring-[#168C91]/10">
                        </div>

                        <button type="submit"
                                class="rounded-xl bg-[#123B4A] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#168C91]">
                            Search
                        </button>
                    </form>
                </div>

                @if ($labels->isEmpty())
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EAF5F2] text-[#168C91]">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <path d="m20.59 13.41-7.17 7.17a2 2 0 0 1-2.83 0L3 13V3h10l7.59 7.59a2 2 0 0 1 0 2.82Z"/>
                                <circle cx="7.5" cy="7.5" r="1"/>
                            </svg>
                        </div>

                        <h3 class="mt-4 font-display text-lg font-semibold text-[#123B4A]">
                            No labels found
                        </h3>

                        <p class="mt-2 text-sm text-[#68797B]">
                            Try another search or create your first label.
                        </p>

                        <a href="{{ route('admin.labels.create') }}"
                           class="mt-5 inline-flex rounded-xl bg-[#123B4A] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#168C91]">
                            Create Label
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[620px] text-left">
                            <thead class="bg-[#FAFBF9]">
                                <tr class="text-xs font-semibold uppercase tracking-wider text-[#68797B]">
                                    <th class="px-6 py-4">Label</th>
                                    <th class="px-6 py-4">Products</th>
                                    <th class="px-6 py-4">Created</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#E2E9E6]">
                                @foreach ($labels as $label)
                                    <tr class="transition hover:bg-[#FAFBF9]">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EAF5F2] text-[#168C91]">
                                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                                        <path d="m20.59 13.41-7.17 7.17a2 2 0 0 1-2.83 0L3 13V3h10l7.59 7.59a2 2 0 0 1 0 2.82Z"/>
                                                        <circle cx="7.5" cy="7.5" r="1"/>
                                                    </svg>
                                                </span>
                                                <span class="font-semibold text-[#123B4A]">
                                                    {{ $label->name }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full bg-[#F1F5F3] px-3 py-1 text-xs font-semibold text-[#52696A]">
                                                {{ $label->products_count }}
                                                {{ Str::plural('product', $label->products_count) }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-sm text-[#68797B]">
                                            {{ $label->created_at->format('M d, Y') }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ route('admin.labels.edit', $label) }}"
                                                   class="rounded-lg border border-[#E2E9E6] px-3 py-2 text-xs font-semibold text-[#123B4A] transition hover:border-[#168C91] hover:bg-[#EAF5F2]">
                                                    Edit
                                                </a>

                                                <form method="POST"
                                                      action="{{ route('admin.labels.destroy', $label) }}"
                                                      onsubmit="return confirm('Are you sure you want to delete this label?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            @disabled($label->products_count > 0)
                                                            title="{{ $label->products_count > 0 ? 'This label is assigned to products' : 'Delete label' }}"
                                                            class="rounded-lg border border-[#F0D9D2] px-3 py-2 text-xs font-semibold text-[#B95742] transition hover:bg-[#FFF3EF] disabled:cursor-not-allowed disabled:opacity-40">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="border-t border-[#E2E9E6] px-6 py-4">
                        {{ $labels->links() }}
                    </div>
                @endif
            </section>

        </div>
    </div>
</x-app-layout>
