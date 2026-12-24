
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.22em] text-[#168C91]">
                    <span class="h-2 w-2 rounded-full bg-[#20C7C9]"></span>
                    Cooperative Studio
                </div>

                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-[#123B4A]">
                    Create a Product
                </h2>

                <p class="mt-1 text-sm text-[#587681]">
                    Add a new treasure to your cooperative collection.
                </p>
            </div>

            <a href="{{ route('cooperative.products.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#B9DCDD] bg-white px-5 py-3 text-sm font-bold text-[#168C91] transition hover:bg-[#EAF7F6]">
                ← Back to products
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F5F0E6] py-10">
        <div class="mx-auto max-w-5xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- Hero Section --}}
            <section class="relative isolate overflow-hidden rounded-[2rem] p-8 shadow-xl sm:p-10"
                     style="background: linear-gradient(125deg, #123B4A 0%, #087E8B 60%, #168C91 100%);">

                <div aria-hidden="true"
                     class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border-[30px] border-white/5"></div>

                <div aria-hidden="true"
                     class="pointer-events-none absolute -bottom-32 right-1/3 h-64 w-64 rounded-full bg-[#A8DCD3]/10 blur-3xl"></div>

                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] text-[#A8DCD3]">
                        <span class="h-2 w-2 rounded-full bg-[#A8DCD3]"></span>
                        From the Rif, with love
                    </span>

                    <h1 class="mt-5 text-3xl font-black leading-tight text-white sm:text-4xl">
                        Bring your craftsmanship
                        <span class="block text-[#A8DCD3]">
                            to the world.
                        </span>
                    </h1>

                    <p class="mt-4 max-w-xl text-sm leading-7 text-[#E0F3F0] sm:text-base">
                        Introduce your product, share its story and let customers
                        discover the authentic treasures of the Rif.
                    </p>
                </div>
            </section>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div role="alert"
                     class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-800">

                    <p class="font-bold">
                        Please review the following information:
                    </p>

                    <ul class="mt-3 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Product Form --}}
            <form action="{{ route('cooperative.products.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="overflow-hidden rounded-[2rem] border border-[#D8E6DF] bg-white shadow-sm">

                @csrf

                {{-- Form Header --}}
                <div class="border-b border-[#E5EEEA] px-6 py-7 sm:px-9">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#168C91]">
                        Product information
                    </p>

                    <h2 class="mt-2 text-2xl font-black text-[#123B4A]">
                        Tell us about your product
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-[#64818A]">
                        Complete the information below to add your product to your collection.
                    </p>
                </div>

                <div class="space-y-8 p-6 sm:p-9">

                    {{-- Basic Information --}}
                    <section>
                        <div class="mb-5 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF7F6] text-lg">
                                ✦
                            </div>

                            <div>
                                <h3 class="font-extrabold text-[#123B4A]">
                                    Basic details
                                </h3>
                                <p class="text-xs text-[#78939A]">
                                    Product name and description
                                </p>
                            </div>
                        </div>

                        <div class="grid gap-5">

                            {{-- Product Name --}}
                            <div>
                                <label for="name"
                                       class="mb-2 block text-sm font-bold text-[#345966]">
                                    Product name <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    maxlength="255"
                                    placeholder="e.g. Traditional Rif Olive Oil"
                                    class="w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] px-4 py-3.5 text-sm text-[#123B4A] outline-none transition placeholder:text-[#A0B5B6] focus:border-[#168C91] focus:ring-4 focus:ring-[#168C91]/10"
                                >
                            </div>

                            {{-- Description --}}
                            <div>
                                <label for="description"
                                       class="mb-2 block text-sm font-bold text-[#345966]">
                                    Product description <span class="text-red-500">*</span>
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="5"
                                    required
                                    placeholder="Describe your product, its origin, ingredients, quality and what makes it special..."
                                    class="w-full resize-y rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] px-4 py-3.5 text-sm leading-7 text-[#123B4A] outline-none transition placeholder:text-[#A0B5B6] focus:border-[#168C91] focus:ring-4 focus:ring-[#168C91]/10"
                                >{{ old('description') }}</textarea>

                                <p class="mt-2 text-xs text-[#78939A]">
                                    A clear description helps customers understand your product.
                                </p>
                            </div>

                            {{-- Category --}}
                            <div>
                                <label for="category_id"
                                       class="mb-2 block text-sm font-bold text-[#345966]">
                                    Product category <span class="text-red-500">*</span>
                                </label>

                                <select
                                    id="category_id"
                                    name="category_id"
                                    required
                                    class="w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] px-4 py-3.5 text-sm text-[#123B4A] outline-none transition focus:border-[#168C91] focus:ring-4 focus:ring-[#168C91]/10"
                                >
                                    <option value="">Select a category</option>

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @if ($categories->isEmpty())
                                    <p class="mt-2 text-xs font-semibold text-[#C46B52]">
                                        No categories are available yet. Please contact the administrator.
                                    </p>
                                @endif
                            </div>

                        </div>
                    </section>

                    <div class="h-px bg-[#E5EEEA]"></div>

                    {{-- Price and Stock --}}
                    <section>
                        <div class="mb-5 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F5F0E6] text-lg">
                                ◈
                            </div>

                            <div>
                                <h3 class="font-extrabold text-[#123B4A]">
                                    Pricing and inventory
                                </h3>
                                <p class="text-xs text-[#78939A]">
                                    Set your selling price and available quantity
                                </p>
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">

                            {{-- Price --}}
                            <div>
                                <label for="price"
                                       class="mb-2 block text-sm font-bold text-[#345966]">
                                    Price (MAD) <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">
                                    <input
                                        type="number"
                                        id="price"
                                        name="price"
                                        value="{{ old('price') }}"
                                        required
                                        min="0"
                                        step="0.01"
                                        placeholder="0.00"
                                        class="w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] px-4 py-3.5 pr-16 text-sm text-[#123B4A] outline-none transition focus:border-[#168C91] focus:ring-4 focus:ring-[#168C91]/10"
                                    >

                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-[#78939A]">
                                        MAD
                                    </span>
                                </div>
                            </div>

                            {{-- Stock --}}
                            <div>
                                <label for="stock"
                                       class="mb-2 block text-sm font-bold text-[#345966]">
                                    Available stock <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="number"
                                    id="stock"
                                    name="stock"
                                    value="{{ old('stock') }}"
                                    required
                                    min="0"
                                    step="1"
                                    placeholder="e.g. 25"
                                    class="w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] px-4 py-3.5 text-sm text-[#123B4A] outline-none transition focus:border-[#168C91] focus:ring-4 focus:ring-[#168C91]/10"
                                >

                                <p class="mt-2 text-xs text-[#78939A]">
                                    Enter the number of available units.
                                </p>
                            </div>

                        </div>
                    </section>

                    <div class="h-px bg-[#E5EEEA]"></div>

                    {{-- Product Image --}}
                    <section>
                        <div class="mb-5 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF7F6] text-lg">
                                ▧
                            </div>

                            <div>
                                <h3 class="font-extrabold text-[#123B4A]">
                                    Product photography
                                </h3>
                                <p class="text-xs text-[#78939A]">
                                    Add a picture that represents your product
                                </p>
                            </div>
                        </div>

                        <div class="rounded-2xl border-2 border-dashed border-[#B9DCDD] bg-[#F7FBFA] p-6 text-center transition hover:border-[#168C91]">

                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#DDF5F2] text-2xl">
                                📷
                            </div>

                            <label for="image"
                                   class="mt-4 inline-flex cursor-pointer items-center justify-center rounded-xl bg-[#123B4A] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#168C91]">
                                Choose product image
                            </label>

                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept="image/*"
                                class="sr-only"
                            >

                            <p id="image-name" class="mt-3 text-sm font-semibold text-[#168C91]">
                                No image selected
                            </p>

                            <p class="mt-2 text-xs text-[#78939A]">
                                Supported image formats · Maximum size: 3 MB
                            </p>
                        </div>
                    </section>

                    <div class="h-px bg-[#E5EEEA]"></div>

                    {{-- Labels --}}
                    <section>
                        <div class="mb-5 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F5F0E6] text-lg">
                                # 
                            </div>

                            <div>
                                <h3 class="font-extrabold text-[#123B4A]">
                                    Product labels
                                </h3>
                                <p class="text-xs text-[#78939A]">
                                    Select labels that describe your product
                                </p>
                            </div>
                        </div>

                        @if ($labels->isNotEmpty())
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">

                                @foreach ($labels as $label)
                                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-[#D8E6DF] bg-[#FAFCFB] p-4 transition hover:border-[#168C91] hover:bg-[#EAF7F6]">

                                        <input
                                            type="checkbox"
                                            name="labels[]"
                                            value="{{ $label->id }}"
                                            {{ in_array($label->id, old('labels', [])) ? 'checked' : '' }}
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
                                No labels are currently available. You can continue without selecting any.
                            </p>
                        @endif
                    </section>

                    <div class="h-px bg-[#E5EEEA]"></div>

                    {{-- Product Status --}}
                    <section class="flex flex-col gap-4 rounded-2xl border border-[#D8E6DF] bg-[#F7FBFA] p-5 sm:flex-row sm:items-center sm:justify-between">

                        <div>
                            <h3 class="font-extrabold text-[#123B4A]">
                                Product visibility
                            </h3>

                            <p class="mt-1 text-sm leading-6 text-[#64818A]">
                                Active products can be displayed in the public shop.
                            </p>
                        </div>

                        <label class="inline-flex cursor-pointer items-center gap-3">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                {{ old('is_active') ? 'checked' : '' }}
                                class="h-5 w-5 rounded border-[#A8C9C5] text-[#168C91] focus:ring-[#168C91]"
                            >

                            <span class="text-sm font-bold text-[#168C91]">
                                Active
                            </span>
                        </label>

                    </section>

                </div>

                {{-- Form Actions --}}
                <div class="flex flex-col-reverse gap-3 border-t border-[#E5EEEA] bg-[#FAFCFB] px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-9">

                    <a href="{{ route('cooperative.products.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-[#CDE0DC] bg-white px-6 py-3.5 text-sm font-bold text-[#587681] transition hover:bg-[#F5F0E6]">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#168C91] px-8 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-[#168C91]/20 transition hover:-translate-y-0.5 hover:bg-[#123B4A] hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-[#A8DCD3]"
                    >
                        Create product
                        <span class="text-lg">→</span>
                    </button>

                </div>

            </form>

            {{-- Helpful Note --}}
            <div class="flex items-start gap-3 rounded-2xl border border-[#D6B98C]/50 bg-[#F5F0E6] p-5">
                <span class="text-xl">💡</span>

                <div>
                    <p class="text-sm font-bold text-[#123B4A]">
                        A little tip
                    </p>

                    <p class="mt-1 text-xs leading-6 text-[#64818A]">
                        Use clear product photos and accurate descriptions.
                        This helps customers appreciate the quality and authenticity of your cooperative's products.
                    </p>
                </div>
            </div>

        </div>
    </div>

    {{-- Image file name --}}
    <script>
        const imageInput = document.getElementById('image');
        const imageName = document.getElementById('image-name');

        imageInput.addEventListener('change', function () {
            imageName.textContent = this.files.length
                ? this.files[0].name
                : 'No image selected';
        });
    </script>

</x-app-layout>
