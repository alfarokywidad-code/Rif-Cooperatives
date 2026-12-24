
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-[0.2em] text-[#168C91]">
                    Cooperative Studio
                </div>

                <h2 class="mt-2 text-2xl font-extrabold text-[#123B4A]">
                    Edit Product
                </h2>

                <p class="mt-1 text-sm text-[#587681]">
                    Update your product information and inventory.
                </p>
            </div>

            <a href="{{ route('cooperative.products.index') }}"
               class="rounded-xl border border-[#B9DCDD] bg-white px-5 py-3 text-sm font-bold text-[#168C91] transition hover:bg-[#EAF7F6]">
                ← Back to products
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F5F0E6] py-10">
        <div class="mx-auto max-w-5xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- Hero --}}
            <section class="relative overflow-hidden rounded-3xl p-8 text-white shadow-xl sm:p-10"
                     style="background: linear-gradient(120deg, #123B4A, #087E8B, #168C91);">

                <div class="relative z-10">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#A8DCD3]">
                        Product management
                    </span>

                    <h1 class="mt-4 text-3xl font-black sm:text-4xl">
                        Refine your product story.
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-[#E0F3F0]">
                        Keep your collection accurate and up to date.
                        Every detail helps customers discover your cooperative.
                    </p>
                </div>

                <div aria-hidden="true"
                     class="absolute -right-12 -top-20 h-64 w-64 rounded-full border-[30px] border-white/5"></div>
            </section>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div role="alert"
                     class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-800">

                    <p class="font-bold">Please review the following information:</p>

                    <ul class="mt-3 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Edit Form --}}
            <form action="{{ route('cooperative.products.update', $product) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="overflow-hidden rounded-3xl border border-[#D8E6DF] bg-white shadow-sm">

                @csrf
                @method('PUT')

                <div class="border-b border-[#E5EEEA] p-6 sm:p-9">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#168C91]">
                        Product information
                    </p>

                    <h2 class="mt-2 text-2xl font-black text-[#123B4A]">
                        Update product details
                    </h2>

                    <p class="mt-2 text-sm text-[#64818A]">
                        Product ID: #{{ $product->id }}
                    </p>
                </div>

                <div class="space-y-8 p-6 sm:p-9">

                    {{-- Basic Details --}}
                    <section class="space-y-5">

                        <h3 class="font-extrabold text-[#123B4A]">
                            Basic details
                        </h3>

                        <div>
                            <label for="name" class="mb-2 block text-sm font-bold text-[#345966]">
                                Product name *
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $product->name) }}"
                                required
                                maxlength="255"
                                class="w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] px-4 py-3.5 text-sm text-[#123B4A] outline-none focus:border-[#168C91] focus:ring-4 focus:ring-[#168C91]/10"
                            >
                        </div>

                        <div>
                            <label for="description" class="mb-2 block text-sm font-bold text-[#345966]">
                                Description *
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="5"
                                required
                                class="w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] px-4 py-3.5 text-sm leading-7 text-[#123B4A] outline-none focus:border-[#168C91] focus:ring-4 focus:ring-[#168C91]/10"
                            >{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div>
                            <label for="category_id" class="mb-2 block text-sm font-bold text-[#345966]">
                                Category *
                            </label>

                            <select
                                id="category_id"
                                name="category_id"
                                required
                                class="w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] px-4 py-3.5 text-sm text-[#123B4A] outline-none focus:border-[#168C91] focus:ring-4 focus:ring-[#168C91]/10"
                            >
                                <option value="">Select a category</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </section>

                    <div class="h-px bg-[#E5EEEA]"></div>

                    {{-- Price and Stock --}}
                    <section class="space-y-5">

                        <h3 class="font-extrabold text-[#123B4A]">
                            Pricing and inventory
                        </h3>

                        <div class="grid gap-5 sm:grid-cols-2">

                            <div>
                                <label for="price" class="mb-2 block text-sm font-bold text-[#345966]">
                                    Price (MAD) *
                                </label>

                                <input
                                    type="number"
                                    id="price"
                                    name="price"
                                    value="{{ old('price', $product->price) }}"
                                    min="0"
                                    step="0.01"
                                    required
                                    class="w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] px-4 py-3.5 text-sm text-[#123B4A] outline-none focus:border-[#168C91] focus:ring-4 focus:ring-[#168C91]/10"
                                >
                            </div>

                            <div>
                                <label for="stock" class="mb-2 block text-sm font-bold text-[#345966]">
                                    Available stock *
                                </label>

                                <input
                                    type="number"
                                    id="stock"
                                    name="stock"
                                    value="{{ old('stock', $product->stock) }}"
                                    min="0"
                                    step="1"
                                    required
                                    class="w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] px-4 py-3.5 text-sm text-[#123B4A] outline-none focus:border-[#168C91] focus:ring-4 focus:ring-[#168C91]/10"
                                >
                            </div>

                        </div>

                    </section>

                    <div class="h-px bg-[#E5EEEA]"></div>

                    {{-- Current Image --}}
                    <section class="space-y-4">

                        <h3 class="font-extrabold text-[#123B4A]">
                            Product image
                        </h3>

                        @if ($product->image)
                            <div class="overflow-hidden rounded-2xl border border-[#D8E6DF] bg-[#F7FBFA] p-4">
                                <p class="mb-3 text-xs font-bold uppercase tracking-wider text-[#64818A]">
                                    Current image
                                </p>

                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="h-56 w-full rounded-xl object-cover sm:w-80"
                                >
                            </div>
                        @else
                            <div class="rounded-2xl bg-[#EAF7F6] p-6 text-center text-sm text-[#64818A]">
                                No product image has been uploaded yet.
                            </div>
                        @endif

                        <div>
                            <label for="image" class="mb-2 block text-sm font-bold text-[#345966]">
                                Choose a new image
                            </label>

                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept="image/*"
                                class="block w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] text-sm text-[#587681] file:mr-4 file:rounded-l-xl file:border-0 file:bg-[#EAF7F6] file:px-5 file:py-3 file:font-bold file:text-[#168C91] hover:file:bg-[#DDF5F2]"
                            >

                            <p class="mt-2 text-xs text-[#78939A]">
                                Leave empty to keep the current image. Maximum size: 3 MB.
                            </p>
                        </div>

                    </section>

                    <div class="h-px bg-[#E5EEEA]"></div>

                    {{-- Labels --}}
                    <section class="space-y-4">

                        <h3 class="font-extrabold text-[#123B4A]">
                            Product labels
                        </h3>

                        @if ($labels->isNotEmpty())
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">

                                @foreach ($labels as $label)
                                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-[#D8E6DF] bg-[#FAFCFB] p-4 transition hover:border-[#168C91] hover:bg-[#EAF7F6]">

                                        <input
                                            type="checkbox"
                                            name="labels[]"
                                            value="{{ $label->id }}"
                                            {{ in_array($label->id, old('labels', $product->labels->pluck('id')->toArray())) ? 'checked' : '' }}
                                            class="h-4 w-4 rounded border-[#A8C9C5] text-[#168C91] focus:ring-[#168C91]"
                                        >

                                        <span class="text-sm font-semibold text-[#345966]">
                                            {{ $label->name }}
                                        </span>
                                    </label>
                                @endforeach

                            </div>
                        @else
                            <p class="rounded-xl bg-[#F5F0E6] p-4 text-sm text-[#64818A]">
                                No labels are available.
                            </p>
                        @endif

                    </section>

                    <div class="h-px bg-[#E5EEEA]"></div>

                    {{-- Visibility --}}
                    <section class="flex flex-col gap-4 rounded-2xl border border-[#D8E6DF] bg-[#F7FBFA] p-5 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <h3 class="font-extrabold text-[#123B4A]">
                                Product visibility
                            </h3>

                            <p class="mt-1 text-sm text-[#64818A]">
                                Choose whether this product is active in the public shop.
                            </p>
                        </div>

                        <label class="inline-flex cursor-pointer items-center gap-3">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                                class="h-5 w-5 rounded border-[#A8C9C5] text-[#168C91] focus:ring-[#168C91]"
                            >

                            <span class="text-sm font-bold text-[#168C91]">
                                Active
                            </span>
                        </label>

                    </section>

                </div>

                {{-- Actions --}}
                <div class="flex flex-col-reverse gap-3 border-t border-[#E5EEEA] bg-[#FAFCFB] px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-9">

                    <a href="{{ route('cooperative.products.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-[#CDE0DC] bg-white px-6 py-3.5 text-sm font-bold text-[#587681] transition hover:bg-[#F5F0E6]">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#168C91] px-8 py-3.5 text-sm font-extrabold text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-[#123B4A] focus:outline-none focus:ring-4 focus:ring-[#A8DCD3]"
                    >
                        Save changes
                        <span>→</span>
                    </button>

                </div>

            </form>

        </div>
    </div>

</x-app-layout>
