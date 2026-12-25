
<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6]">
        <div class="rif-container py-8 sm:py-10">

            <a href="{{ route('admin.labels.index') }}"
               class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-[#52696A] transition hover:text-[#168C91]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m15 18-6-6 6-6"/>
                </svg>
                Back to Labels
            </a>

            <div class="mx-auto max-w-2xl overflow-hidden rounded-[24px] border border-[#E2E9E6] bg-white shadow-sm">

                <div class="bg-[#123B4A] px-6 py-7 text-white sm:px-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#A8DCD3]">
                        Catalog Management
                    </p>
                    <h1 class="mt-2 font-display text-2xl font-semibold">
                        Edit Label
                    </h1>
                    <p class="mt-2 text-sm text-white/70">
                        Update the name of "{{ $label->name }}".
                    </p>
                </div>

                <form action="{{ route('admin.labels.update', $label) }}" method="POST" class="p-6 sm:p-8">
                    @csrf
                    @method('PUT')

                    @include('admin.labels._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
