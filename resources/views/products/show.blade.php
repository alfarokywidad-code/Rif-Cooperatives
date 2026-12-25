<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6]">

        {{-- Breadcrumb --}}
        <div class="border-b border-[#123B4A]/10">
            <div class="rif-container flex items-center gap-3 py-5 text-xs font-medium tracking-wide text-[#68797B]">
                <a href="/" class="transition hover:text-[#168C91]">
                    Home
                </a>
                <span class="text-[#D6B98C]">/</span>
                <a href="{{ route('products.index') }}" class="transition hover:text-[#168C91]">
                    Collection
                </a>
                <span class="text-[#D6B98C]">/</span>
                <span class="max-w-[180px] truncate text-[#123B4A]">
                    {{ $product->name }}
                </span>
            </div>
        </div>

        {{-- Main product section --}}
        <section class="rif-container py-10 sm:py-14 lg:py-20">

            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-[1.12fr_0.88fr] lg:gap-16 xl:gap-20">

                {{-- Image composition --}}
                <div class="relative">

                    {{-- Decorative corner --}}
                    <div
                        class="absolute -left-3 -top-3 z-10 hidden h-20 w-20 border-l border-t border-[#168C91]/60 sm:block">
                    </div>

                    <div
                        class="relative mx-auto aspect-[4/5] w-full max-w-[650px] overflow-hidden bg-[#EAE5D9] p-5 sm:p-8 lg:p-10">

                        {{-- Subtle Moroccan-inspired geometric detail --}}
                        <div class="pointer-events-none absolute right-5 top-5 z-10 opacity-40">
                            <svg viewBox="0 0 80 80" class="h-12 w-12 text-[#66834D]" fill="none" aria-hidden="true">
                                <path d="M40 3 51 29 77 40 51 51 40 77 29 51 3 40 29 29Z" stroke="currentColor"
                                    stroke-width="1" />
                                <path d="M40 18 47 33 62 40 47 47 40 62 33 47 18 40 33 33Z" stroke="currentColor"
                                    stroke-width="1" />
                                <path d="M40 3V18M77 40H62M40 77V62M3 40H18" stroke="currentColor" stroke-width="1" />
                            </svg>
                        </div>

                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="h-full w-full object-contain">
                        @else
                            <div
                                class="flex h-full flex-col items-center justify-center gap-4 bg-[#F5F0E6] text-[#68797B]">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1" class="h-16 w-16 text-[#A8DCD3]"
                                    aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="2" />
                                    <circle cx="8.5" cy="8.5" r="1.5" />
                                    <path d="m21 15-5-5L5 21" />
                                </svg>
                                <span class="text-sm">Image coming soon</span>
                            </div>
                        @endif

                        <div
                            class="pointer-events-none absolute bottom-5 left-5 right-5 border-b border-[#123B4A]/10 sm:bottom-8 sm:left-8 sm:right-8">
                        </div>
                    </div>

                    <div
                        class="absolute -bottom-3 -right-3 hidden h-20 w-20 border-b border-r border-[#168C91]/60 sm:block">
                    </div>

                    <div class="mt-6 flex items-center justify-between gap-4">
                        <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#66834D]">
                            RIF · MOROCCO
                        </span>
                        <span class="text-xs text-[#68797B]">
                            A story of local craftsmanship
                        </span>
                    </div>
                </div>

                {{-- Product information --}}
                <div class="relative flex flex-col">

                    {{-- Eyebrow --}}
                    <div class="mb-6 flex items-center gap-3">
                        <span class="h-px w-9 bg-[#168C91]"></span>
                        <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-[#168C91]">
                            From the Rif, with love
                        </p>
                    </div>

                    {{-- Category --}}
                    @if ($product->category)
                        <p class="mb-4 text-sm font-medium tracking-wide text-[#66834D]">
                            {{ $product->category->name }}
                        </p>
                    @endif

                    {{-- Product title --}}
                    <h1
                        class="max-w-xl font-display text-4xl font-medium leading-[1.15] text-[#123B4A] sm:text-5xl xl:text-[3.7rem]">
                        {{ $product->name }}
                    </h1>

                    {{-- Cooperative --}}
                    @if ($product->cooperative)
                        <div class="mt-6 flex items-center gap-3">
                            <span
                                class="flex h-9 w-9 items-center justify-center rounded-full border border-[#D6B98C] text-[#66834D]">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    class="h-4 w-4" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 21s7-4.35 7-11a7 7 0 1 0-14 0c0 6.65 7 11 7 11Z" />
                                    <circle cx="12" cy="10" r="2.5" />
                                </svg>
                            </span>

                            <div>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.17em] text-[#68797B]">
                                    Made available by
                                </p>
                                <a href="{{ route('cooperatives.show', $product->cooperative) }}"
                                    class="mt-0.5 inline-block text-sm font-semibold text-[#123B4A] underline decoration-[#A8DCD3] decoration-2 underline-offset-4 transition hover:text-[#168C91]">
                                    {{ $product->cooperative->name }}
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- Price --}}
                    <div class="mt-9 flex items-end justify-between border-y border-[#123B4A]/15 py-6">
                        <div>
                            <p class="mb-2 text-[10px] font-bold uppercase tracking-[0.2em] text-[#68797B]">
                                Your selection
                            </p>
                            <div class="flex items-baseline gap-2">
                                <span class="font-display text-4xl font-semibold text-[#123B4A]">
                                    {{ number_format($product->price, 2) }}
                                </span>
                                <span class="text-sm font-semibold tracking-wider text-[#168C91]">
                                    MAD
                                </span>
                            </div>
                        </div>

                        @if ($product->stock > 0)
                            <span class="mb-1 flex items-center gap-2 text-xs font-semibold text-[#66834D]">
                                <span class="h-2 w-2 rounded-full bg-[#66834D]"></span>
                                In stock
                            </span>
                        @else
                            <span class="mb-1 text-xs font-semibold text-[#D77B61]">
                                Out of stock
                            </span>
                        @endif
                    </div>

                    {{-- Description --}}
                    <div class="mt-7">
                        <h2 class="font-display text-xl font-medium text-[#123B4A]">
                            A little about this product
                        </h2>

                        <p class="mt-3 text-sm leading-8 text-[#68797B]">
                            {{ $product->description ?: 'Discover a product offered by a local cooperative from the Rif region.' }}
                        </p>
                    </div>

                    {{-- Labels --}}
                    @if ($product->labels->isNotEmpty())
                        <div class="mt-6">
                            <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.2em] text-[#123B4A]">
                                Product details
                            </p>

                            <div class="flex flex-wrap gap-2">
                                @foreach ($product->labels as $label)
                                    <span
                                        class="border border-[#D6B98C]/80 px-3 py-2 text-xs font-medium text-[#123B4A]">
                                        {{ $label->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Purchase area --}}
                    <div class="mt-8">
                        @if ($product->stock > 0)
                            <form action="{{ route('cart.products.add', $product) }}" method="POST">
                                @csrf

                                <div class="flex flex-col gap-3 sm:flex-row">

                                    <div class="sm:w-28">
                                        <label for="quantity"
                                            class="mb-2 block text-[10px] font-bold uppercase tracking-[0.17em] text-[#123B4A]">
                                            Quantity
                                        </label>

                                        <input type="number" id="quantity" name="quantity"
                                            value="{{ old('quantity', 1) }}" min="1"
                                            max="{{ $product->stock }}" required
                                            class="h-14 w-full border border-[#123B4A]/20 bg-white px-4 text-center text-sm font-semibold text-[#123B4A] outline-none transition focus:border-[#168C91] focus:ring-2 focus:ring-[#168C91]/15">
                                    </div>

                                    <div class="flex-1">
                                        <label
                                            class="mb-2 block text-[10px] font-bold uppercase tracking-[0.17em] text-transparent"
                                            aria-hidden="true">
                                            Add to basket
                                        </label>

                                        <button type="submit"
                                            class="flex h-14 w-full items-center justify-center gap-3 bg-[#123B4A] px-6 text-xs font-bold uppercase tracking-[0.16em] text-white transition duration-300 hover:bg-[#168C91] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#168C91]">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="1.6"
                                                class="h-5 w-5" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 2-1.6L21 7H6" />
                                                <circle cx="10" cy="20" r="1" />
                                                <circle cx="18" cy="20" r="1" />
                                            </svg>
                                            Add to basket
                                        </button>
                                    </div>
                                </div>

                                @error('quantity')
                                    <p class="mt-3 text-sm text-[#D77B61]" role="alert">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </form>
                        @else
                            <button type="button" disabled
                                class="h-14 w-full cursor-not-allowed bg-[#DDE3DF] px-6 text-xs font-bold uppercase tracking-[0.16em] text-[#68797B]">
                                Currently unavailable
                            </button>
                        @endif
                    </div>

                    {{-- Small brand note --}}
                    <div class="mt-7 flex items-start gap-3 border-l-2 border-[#D6B98C] pl-4">
                        <p class="text-xs leading-6 text-[#68797B]">
                            Every purchase helps bring the work of Rif cooperatives closer to homes and families.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        {{-- Customer Reviews --}}
        <section class="border-t border-[#123B4A]/10 bg-white">
            @php
                $reviews = $product->reviews()->with('user')->latest()->get();

                $averageRating = $reviews->avg('rating');
            @endphp

            <div class="rif-container py-14 sm:py-16">

                <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.24em] text-[#168C91]">
                            Customer experiences
                        </p>

                        <h2 class="mt-3 font-display text-3xl font-medium text-[#123B4A]">
                            Customer Reviews
                        </h2>

                        <p class="mt-2 text-sm text-[#68797B]">
                            Discover what customers think about this product.
                        </p>
                    </div>

                    @if ($reviews->isNotEmpty())
                        <div class="rounded-2xl bg-[#F5F0E6] px-5 py-4">
                            <p class="text-2xl font-bold text-[#123B4A]">
                                {{ number_format($averageRating, 1) }}
                                <span class="text-sm text-[#168C91]">/ 5</span>
                            </p>

                            <p class="mt-1 text-xs text-[#68797B]">
                                Based on {{ $reviews->count() }} reviews
                            </p>
                        </div>
                    @endif
                </div>

                @if ($reviews->isEmpty())
                    <div
                        class="rounded-2xl border border-dashed border-[#D6B98C] bg-[#F5F0E6]/50 px-6 py-12 text-center">
                        <h3 class="font-semibold text-[#123B4A]">
                            No reviews yet
                        </h3>

                        <p class="mt-2 text-sm text-[#68797B]">
                            Be the first customer to share your experience.
                        </p>
                    </div>
                @else
                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach ($reviews as $review)
                            <article class="rounded-2xl border border-[#E2E9E6] bg-white p-6 shadow-sm">

                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h3 class="font-bold text-[#123B4A]">
                                            {{ $review->user->name ?? 'Customer' }}
                                        </h3>

                                        <p class="mt-1 text-xs text-[#68797B]">
                                            {{ $review->created_at->format('d/m/Y') }}
                                        </p>
                                    </div>

                                    <span class="whitespace-nowrap text-sm tracking-wider text-[#C28B39]"
                                        aria-label="{{ $review->rating }} out of 5 stars">
                                        {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                    </span>
                                </div>

                                @if ($review->comment)
                                    <p class="mt-4 text-sm leading-7 text-[#68797B]">
                                        {{ $review->comment }}
                                    </p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Lower editorial section --}}
        <section class="border-t border-[#123B4A]/10 bg-white">
            <div
                class="rif-container grid grid-cols-1 gap-10 py-14 sm:py-16 md:grid-cols-[0.8fr_1.2fr] md:items-center">

                <div>
                    <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.24em] text-[#168C91]">
                        The spirit of the Rif
                    </p>

                    <h2 class="max-w-sm font-display text-3xl font-medium leading-tight text-[#123B4A] sm:text-4xl">
                        Rooted in tradition. Shared with love.
                    </h2>
                </div>

                <div class="relative border-l border-[#D6B98C] py-2 pl-6 sm:pl-9">
                    <p class="max-w-2xl text-sm leading-8 text-[#68797B]">
                        RIF Cooperatives brings together local producers and people who appreciate the richness of the
                        Rif. Discover authentic products, support local craftsmanship, and share a piece of home with
                        the people you love.
                    </p>

                    <a href="{{ route('cooperatives.index') }}"
                        class="mt-6 inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.15em] text-[#168C91] transition hover:text-[#123B4A]">
                        Meet our cooperatives
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

            </div>
        </section>

        {{-- Return to collection --}}
        <div class="bg-[#123B4A]">
            <div
                class="rif-container flex flex-col items-start justify-between gap-5 py-8 sm:flex-row sm:items-center">
                <div>
                    <p class="font-display text-xl text-white">
                        Discover more from the Rif.
                    </p>
                    <p class="mt-1 text-xs text-[#A8DCD3]">
                        Explore our collection of local products.
                    </p>
                </div>

                <a href="{{ route('products.index') }}"
                    class="inline-flex min-h-11 items-center justify-center border border-[#A8DCD3]/50 px-6 text-xs font-bold uppercase tracking-[0.15em] text-white transition hover:border-white hover:bg-white hover:text-[#123B4A]">
                    Explore collection
                </a>
            </div>
        </div>

    </div>
</x-app-layout>
