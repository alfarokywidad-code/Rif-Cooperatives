<x-app-layout>
    <section class="min-h-screen bg-[#F8F6EF]">

        <div class="mx-auto max-w-7xl px-6 py-12 md:py-20">

            {{-- Breadcrumb --}}
            <div class="mb-10 flex flex-wrap items-center gap-3 text-sm text-[#738078]">
                <a href="{{ url('/') }}" class="transition hover:text-[#173D30]">Home</a>
                <span>/</span>
                <a href="{{ route('products.index') }}" class="transition hover:text-[#173D30]">Shop</a>
                <span>/</span>
                <span class="font-medium text-[#173D30]">{{ $product->name }}</span>
            </div>

            <div class="grid items-start gap-12 lg:grid-cols-2 lg:gap-20">

                {{-- Product Image --}}
                <div class="overflow-hidden rounded-[2rem] bg-[#EAE7DA]">
                    @if($product->image)
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="h-[420px] w-full object-cover md:h-[600px]"
                        >
                    @else
                        <div class="flex h-[420px] flex-col items-center justify-center gap-5 bg-[#EAE7DA] md:h-[600px]">
                            <span class="text-8xl">🌿</span>
                            <p class="font-serif text-xl text-[#718071]">
                                A little piece of the Rif
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Product Information --}}
                <div class="py-4 lg:py-10">

                    <p class="mb-5 text-sm font-semibold uppercase tracking-[0.25em] text-[#A47B45]">
                        {{ $product->category?->name ?? 'Rif Collection' }}
                    </p>

                    <h1 class="mb-6 font-serif text-4xl leading-tight text-[#173D30] md:text-6xl">
                        {{ $product->name }}
                    </h1>

                    <div class="mb-8 flex items-center gap-3">
                        <span class="text-3xl font-semibold text-[#173D30]">
                            {{ number_format((float) $product->price, 2) }}
                        </span>
                        <span class="text-lg font-medium text-[#738078]">MAD</span>
                    </div>

                    <div class="mb-8 h-px bg-[#DEDCCF]"></div>

                    <h2 class="mb-4 font-serif text-2xl text-[#173D30]">
                        About this product
                    </h2>

                    <p class="mb-8 text-base leading-8 text-[#68766D]">
                        {{ $product->description ?: 'Discover an authentic product carefully prepared by one of our local Rif cooperatives.' }}
                    </p>

                    {{-- Stock --}}
                    <div class="mb-8 flex items-center gap-3">
                        <span class="h-3 w-3 rounded-full {{ $product->stock > 0 ? 'bg-[#7DA45B]' : 'bg-red-500' }}"></span>

                        <span class="text-sm font-medium {{ $product->stock > 0 ? 'text-[#53764B]' : 'text-red-600' }}">
                            {{ $product->stock > 0 ? 'In stock' : 'Currently unavailable' }}
                        </span>

                        @if($product->stock > 0)
                            <span class="text-sm text-[#89948A]">
                                ({{ $product->stock }} available)
                            </span>
                        @endif
                    </div>

                    {{-- Cooperative --}}
                    <div class="mb-10 rounded-2xl border border-[#E3E0D4] bg-white/70 p-6">
                        <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#A47B45]">
                            Made with care by
                        </p>

                        <h3 class="mb-2 font-serif text-2xl text-[#173D30]">
                            {{ $product->cooperative->name }}
                        </h3>

                        <p class="text-sm text-[#738078]">
                            {{ $product->cooperative->village }}
                        </p>

                        <a
                            href="{{ route('cooperatives.show', $product->cooperative) }}"
                            class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-[#477A55] transition hover:text-[#173D30]"
                        >
                            Discover this cooperative →
                        </a>
                    </div>

                    {{-- Add to Cart --}}
                    @if($product->stock > 0)

                        <form method="POST" action="{{ route('cart.products.add', $product) }}">
                            @csrf

                            <div class="mb-5">
                                <label for="quantity" class="mb-2 block text-sm font-semibold text-[#173D30]">
                                    Quantity
                                </label>

                                <input
                                    type="number"
                                    id="quantity"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    max="{{ $product->stock }}"
                                    required
                                    class="w-28 rounded-xl border border-[#DEDCCF] bg-white px-4 py-3 text-center text-[#173D30] focus:border-[#477A55] focus:ring-[#477A55]"
                                >
                            </div>

                            <button
                                type="submit"
                                class="w-full rounded-full bg-[#173D30] px-8 py-5 text-base font-semibold text-white transition hover:bg-[#285B46]"
                            >
                                Add to Cart
                            </button>
                        </form>

                    @else

                        <button
                            type="button"
                            disabled
                            class="w-full cursor-not-allowed rounded-full bg-gray-400 px-8 py-5 text-base font-semibold text-white"
                        >
                            Currently Unavailable
                        </button>

                    @endif

                    <p class="mt-4 text-center text-xs text-[#89948A]">
                        Secure shopping · Cash on delivery
                    </p>

                </div>
            </div>

            {{-- Labels --}}
            @if($product->labels->isNotEmpty())
                <div class="mt-20 border-t border-[#DEDCCF] pt-10">
                    <h2 class="mb-6 font-serif text-2xl text-[#173D30]">
                        Product highlights
                    </h2>

                    <div class="flex flex-wrap gap-3">
                        @foreach($product->labels as $label)
                            <span class="rounded-full bg-[#E8EBDD] px-5 py-3 text-sm font-medium text-[#477A55]">
                                {{ $label->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </section>
</x-app-layout>
