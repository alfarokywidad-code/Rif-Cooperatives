
<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6] py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#168C91]">
                    Cooperative workspace
                </p>

                <h1 class="mt-2 text-3xl font-bold text-[#123B4A]">
                    {{ $pageTitle }}
                </h1>

                <p class="mt-2 text-sm text-[#68797B]">
                    Add your basket information and select the products it contains.
                </p>
            </div>

            @if($errors->any())
                <div class="mb-6 rounded-xl border border-[#D77B61]/40 bg-[#D77B61]/10 p-5 text-sm text-[#9B4938]">
                    <p class="font-bold">Please correct the following errors:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ $basket->exists
                    ? route('cooperative.baskets.update', $basket)
                    : route('cooperative.baskets.store') }}"
                  enctype="multipart/form-data"
                  class="overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm">

                @csrf

                @if($basket->exists)
                    @method('PUT')
                @endif

                <div class="space-y-8 p-6 sm:p-9">

                    {{-- Basic Information --}}
                    <section class="space-y-5">
                        <h2 class="text-lg font-bold text-[#123B4A]">
                            Basket information
                        </h2>

                        <div>
                            <label for="name" class="mb-2 block text-sm font-bold text-[#345966]">
                                Basket name *
                            </label>

                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $basket->name) }}"
                                   required
                                   maxlength="255"
                                   class="w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] px-4 py-3 text-sm text-[#123B4A] outline-none focus:border-[#168C91] focus:ring-4 focus:ring-[#168C91]/10">

                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="mb-2 block text-sm font-bold text-[#345966]">
                                Description *
                            </label>

                            <textarea id="description"
                                      name="description"
                                      rows="4"
                                      required
                                      class="w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] px-4 py-3 text-sm text-[#123B4A] outline-none focus:border-[#168C91] focus:ring-4 focus:ring-[#168C91]/10">{{ old('description', $basket->description) }}</textarea>
                        </div>

                        <div>
                            <label for="price" class="mb-2 block text-sm font-bold text-[#345966]">
                                Basket price (MAD) *
                            </label>

                            <input type="number"
                                   id="price"
                                   name="price"
                                   value="{{ old('price', $basket->price) }}"
                                   min="0.01"
                                   step="0.01"
                                   required
                                   class="w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] px-4 py-3 text-sm text-[#123B4A] outline-none focus:border-[#168C91] focus:ring-4 focus:ring-[#168C91]/10">
                        </div>
                    </section>

                    <div class="h-px bg-[#E2E9E6]"></div>

                    {{-- Image --}}
                    <section class="space-y-4">
                        <h2 class="text-lg font-bold text-[#123B4A]">
                            Basket image
                        </h2>

                        @if($basket->image)
                            <img src="{{ asset('storage/' . $basket->image) }}"
                                 alt="{{ $basket->name }}"
                                 class="h-52 w-full rounded-xl object-cover sm:w-80">
                        @endif

                        <input type="file"
                               id="image"
                               name="image"
                               accept="image/*"
                               class="block w-full rounded-xl border border-[#CDE0DC] bg-[#FAFCFB] text-sm text-[#587681] file:mr-4 file:border-0 file:bg-[#EAF3F0] file:px-5 file:py-3 file:font-bold file:text-[#168C91]">

                        <p class="text-xs text-[#68797B]">
                            Maximum image size: 3 MB. Leave empty to keep the current image.
                        </p>
                    </section>

                    <div class="h-px bg-[#E2E9E6]"></div>

                    {{-- Products --}}
                    <section class="space-y-4">
                        <div>
                            <h2 class="text-lg font-bold text-[#123B4A]">
                                Products inside this basket *
                            </h2>

                            <p class="mt-1 text-sm text-[#68797B]">
                                Select at least one of your active products and specify its quantity.
                            </p>
                        </div>

                        @if($products->isNotEmpty())
                            <div class="space-y-3">
                                @foreach($products as $product)
                                    @php
                                        $oldProducts = old('products', array_keys($selectedProducts));
                                        $isSelected = in_array($product->id, $oldProducts);
                                        $quantity = old(
                                            'quantities.' . $product->id,
                                            $selectedProducts[$product->id] ?? 1
                                        );
                                    @endphp

                                    <div class="flex flex-col gap-4 rounded-xl border border-[#E2E9E6] bg-[#FAFCFB] p-4 sm:flex-row sm:items-center sm:justify-between">

                                        <label class="flex items-center gap-3">
                                            <input type="checkbox"
                                                   name="products[]"
                                                   value="{{ $product->id }}"
                                                   {{ $isSelected ? 'checked' : '' }}
                                                   class="h-5 w-5 rounded border-[#A8C9C5] text-[#168C91] focus:ring-[#168C91]">

                                            <span>
                                                <span class="block font-semibold text-[#123B4A]">
                                                    {{ $product->name }}
                                                </span>

                                                <span class="mt-1 block text-xs text-[#68797B]">
                                                    {{ number_format($product->price, 2) }} MAD
                                                    · Stock: {{ $product->stock }}
                                                </span>
                                            </span>
                                        </label>

                                        <div class="flex items-center gap-3 sm:w-40">
                                            <label for="quantity_{{ $product->id }}"
                                                   class="text-xs font-bold text-[#68797B]">
                                                Quantity
                                            </label>

                                            <input type="number"
                                                   id="quantity_{{ $product->id }}"
                                                   name="quantities[{{ $product->id }}]"
                                                   value="{{ $quantity }}"
                                                   min="1"
                                                   class="w-20 rounded-lg border border-[#CDE0DC] bg-white px-3 py-2 text-sm text-[#123B4A]">
                                        </div>

                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-xl border border-dashed border-[#D6B98C] bg-[#F5F0E6] p-6 text-center">
                                <p class="font-semibold text-[#123B4A]">
                                    No active products available
                                </p>

                                <p class="mt-2 text-sm text-[#68797B]">
                                    Add and activate products before creating a gift basket.
                                </p>

                                <a href="{{ route('cooperative.products.create') }}"
                                   class="mt-4 inline-flex font-bold text-[#168C91] hover:underline">
                                    Add a product →
                                </a>
                            </div>
                        @endif
                    </section>

                    <div class="h-px bg-[#E2E9E6]"></div>

                    {{-- Visibility --}}
                    <section class="flex flex-wrap items-center justify-between gap-4 rounded-xl bg-[#EAF3F0] p-5">
                        <div>
                            <h2 class="font-bold text-[#123B4A]">
                                Basket visibility
                            </h2>

                            <p class="mt-1 text-sm text-[#68797B]">
                                Active baskets can appear in the public marketplace.
                            </p>
                        </div>

                        <label class="flex cursor-pointer items-center gap-3">
                            <input type="checkbox"
                                   name="is_active"
                                   value="1"
                                   {{ old('is_active', $basket->exists ? $basket->is_active : true) ? 'checked' : '' }}
                                   class="h-5 w-5 rounded border-[#A8C9C5] text-[#168C91] focus:ring-[#168C91]">

                            <span class="text-sm font-bold text-[#168C91]">
                                Active
                            </span>
                        </label>
                    </section>

                </div>

                {{-- Actions --}}
                <div class="flex flex-col-reverse gap-3 border-t border-[#E2E9E6] bg-[#FAFCFB] px-6 py-6 sm:flex-row sm:justify-between sm:px-9">

                    <a href="{{ route('cooperative.baskets.index') }}"
                       class="rounded-xl border border-[#CDE0DC] bg-white px-6 py-3 text-center text-sm font-bold text-[#587681] hover:bg-[#F5F0E6]">
                        Cancel
                    </a>

                    <button type="submit"
                            class="rounded-xl bg-[#168C91] px-8 py-3 text-sm font-bold text-white transition hover:bg-[#123B4A]">
                        {{ $basket->exists ? 'Save Changes' : 'Create Basket' }}
                    </button>

                </div>

            </form>
        </div>
    </div>
</x-app-layout>
