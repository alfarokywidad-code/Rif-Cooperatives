@php
    $isEditing = isset($label);
@endphp

<div class="space-y-6">
    <div>
        <label for="name" class="mb-2 block text-sm font-semibold text-[#263B40]">
            Label Name <span class="text-[#D77B61]">*</span>
        </label>

        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $label->name ?? '') }}"
            placeholder="e.g. Natural, Handmade, Traditional"
            required
            maxlength="255"
            class="w-full rounded-xl border border-[#E2E9E6] bg-[#FAFBF9] px-4 py-3 text-sm text-[#263B40] placeholder:text-[#8A9999] transition focus:border-[#168C91] focus:outline-none focus:ring-2 focus:ring-[#168C91]/10"
        >

        @error('name')
            <p class="mt-2 text-sm text-[#B95742]">{{ $message }}</p>
        @enderror

        <p class="mt-2 text-xs leading-5 text-[#68797B]">
            Use a short, clear label that describes a product characteristic.
            Each label name must be unique.
        </p>
    </div>

    <div class="rounded-2xl border border-[#E2E9E6] bg-[#FAFBF9] p-4">
        <div class="flex items-start gap-3">
            <div class="rounded-xl bg-[#EAF5F2] p-2 text-[#168C91]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5M12 8h.01"/>
                </svg>
            </div>

            <div>
                <p class="text-sm font-semibold text-[#123B4A]">
                    Product catalog tip
                </p>
                <p class="mt-1 text-xs leading-5 text-[#68797B]">
                    Labels can be assigned to products by cooperatives.
                    Updating a label name will keep its existing product associations.
                </p>
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-[#E2E9E6] pt-5 sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('admin.labels.index') }}"
           class="inline-flex justify-center rounded-xl border border-[#E2E9E6] px-5 py-3 text-sm font-semibold text-[#52696A] transition hover:bg-[#FAFBF9]">
            Cancel
        </a>

        <button type="submit"
                class="inline-flex justify-center rounded-xl bg-[#123B4A] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#168C91]">
            {{ $isEditing ? 'Save Changes' : 'Create Label' }}
        </button>
    </div>
</div>
