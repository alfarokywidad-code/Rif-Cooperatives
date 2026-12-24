<x-app-layout>
    {{-- HERO SECTION --}}
    <section class="relative overflow-hidden bg-rif-ivory">
        <div class="rif-container grid items-center gap-12 py-16 lg:grid-cols-2 lg:gap-16 lg:py-24">

            {{-- Hero Text --}}
            <div class="relative z-10">
                <span class="rif-eyebrow">
                    Discover the beauty of Northern Morocco
                </span>

                <h1
                    class="mt-6 max-w-2xl font-display text-5xl font-bold leading-[1.12] text-rif-ocean sm:text-6xl lg:text-7xl">
                    From the Rif,
                    <span class="text-rif-teal">with love.</span>
                </h1>

                <p class="mt-7 max-w-xl text-base leading-8 text-rif-muted sm:text-lg">
                    Discover authentic products made with care by local
                    cooperatives in the Rif region. From natural honey
                    to traditional food and handmade treasures.
                </p>

                <div class="mt-9 flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}" class="rif-btn-primary">
                        Explore Products
                    </a>

                    <a href="{{ route('cooperatives.index') }}" class="rif-btn-secondary">
                        Meet Our Cooperatives
                    </a>
                </div>

                <div class="mt-12 grid max-w-lg grid-cols-3 gap-5 border-t border-rif-line pt-7">
                    <div>
                        <p class="font-display text-2xl font-bold text-rif-ocean">100%</p>
                        <p class="mt-1 text-xs text-rif-muted sm:text-sm">Local products</p>
                    </div>

                    <div>
                        <p class="font-display text-2xl font-bold text-rif-ocean">Direct</p>
                        <p class="mt-1 text-xs text-rif-muted sm:text-sm">From cooperatives</p>
                    </div>

                    <div>
                        <p class="font-display text-2xl font-bold text-rif-ocean">With love</p>
                        <p class="mt-1 text-xs text-rif-muted sm:text-sm">Made in the Rif</p>
                    </div>
                </div>
            </div>

            {{-- Hero Images --}}
            <div class="relative mx-auto w-full max-w-xl">

                {{-- Main image --}}
                <div class="relative h-[390px] overflow-hidden rounded-[2rem] shadow-xl sm:h-[480px]">
                    <img src="{{ asset('storage/images/hero/rif-coast.jpg') }}"
                        alt="The beautiful mountains and coastline of the Rif" class="h-full w-full object-cover">

                    <div class="absolute inset-0 bg-gradient-to-t from-rif-ocean/50 via-transparent to-transparent">
                    </div>

                    <div class="absolute bottom-6 left-6 text-white">
                        <p class="text-xs font-semibold uppercase tracking-[0.25em]">
                            Northern Morocco
                        </p>
                        <p class="mt-2 font-display text-3xl font-bold">
                            The beauty of the Rif
                        </p>
                    </div>
                </div>

                {{-- Floating product image --}}
                {{-- <div class="absolute -left-7 top-12 hidden w-40 overflow-hidden rounded-2xl border-4 border-rif-ivory shadow-xl sm:block lg:-left-12 lg:w-48">
                    <img
                        src="{{ asset('storage/images/hero/rif-products.jpg') }}"
                        alt="Traditional honey and olive oil from the Rif"
                        class="h-36 w-full object-cover lg:h-40"
                    >
                    <div class="bg-white px-3 py-3">
                        <p class="text-sm font-bold text-rif-ocean">Local treasures</p>
                        <p class="mt-1 text-xs text-rif-muted">Made by local hands</p>
                    </div>
                </div> --}}

                {{-- Floating gift basket image --}}
                <div class="absolute -bottom-8 right-4 w-44 overflow-hidden rounded-2xl border-4 border-rif-ivory shadow-xl sm:right-0 sm:w-52">
                    <img
                        src="{{ asset('storage/images/hero/rif-gift-basket.jpg') }}"
                        alt="A gift basket filled with traditional Rif products"
                        class="h-32 w-full object-cover sm:h-36"
                    >
                    <div class="bg-white px-3 py-3">
                        <p class="text-sm font-bold text-rif-ocean">Gifts from the Rif</p>
                        <p class="mt-1 text-xs text-rif-muted">Share a little love</p>
                    </div>
                </div>

                {{-- Decorative circle --}}
                <div class="absolute -right-5 -top-5 -z-0 h-24 w-24 rounded-full bg-rif-seafoam/60 blur-2xl"></div>
            </div>
        </div>
    </section>


    {{-- COLLECTIONS SECTION --}}
    <section class="rif-section bg-white">
        <div class="rif-container">
            <div class="mx-auto max-w-2xl text-center">
                <span class="rif-eyebrow">Explore our selection</span>
                <h2 class="rif-section-title mt-4">
                    Discover the treasures of the Rif
                </h2>
                <p class="rif-section-description mt-4">
                    Carefully selected products that celebrate the
                    traditions, flavors and creativity of our region.
                </p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

                {{-- Honey --}}
                <a href="{{ route('products.index') }}"
                    class="group overflow-hidden rounded-2xl border border-rif-line bg-white transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="h-52 overflow-hidden bg-rif-ivory">
                        <img src="{{ asset('storage/images/collections/honey.jpg') }}" alt="Natural honey"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-display text-xl font-bold text-rif-ocean">Natural Honey</h3>
                        <p class="mt-2 text-sm text-rif-muted">Pure flavors from the mountains.</p>
                    </div>
                </a>

                {{-- Olive Oil --}}
                <a href="{{ route('products.index') }}"
                    class="group overflow-hidden rounded-2xl border border-rif-line bg-white transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="h-52 overflow-hidden bg-rif-ivory">
                        <img src="{{ asset('storage/images/collections/olive-oil.jpg') }}" alt="Traditional olive oil"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-display text-xl font-bold text-rif-ocean">Olive Oil</h3>
                        <p class="mt-2 text-sm text-rif-muted">A taste of our local heritage.</p>
                    </div>
                </a>

                {{-- Traditional Food --}}
                <a href="{{ route('products.index') }}"
                    class="group overflow-hidden rounded-2xl border border-rif-line bg-white transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="h-52 overflow-hidden bg-rif-ivory">
                        <img src="{{ asset('storage/images/collections/traditional-food.jpg') }}"
                            alt="Traditional couscous and local food"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-display text-xl font-bold text-rif-ocean">Traditional Food</h3>
                        <p class="mt-2 text-sm text-rif-muted">Authentic recipes and flavors.</p>
                    </div>
                </a>

                {{-- Handmade Crafts --}}
                <a href="{{ route('products.index') }}"
                    class="group overflow-hidden rounded-2xl border border-rif-line bg-white transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="h-52 overflow-hidden bg-rif-ivory">
                        <img src="{{ asset('storage/images/collections/handmade.jpg') }}"
                            alt="Handmade traditional crafts"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-5">
                        <h3 class="font-display text-xl font-bold text-rif-ocean">Handmade Crafts</h3>
                        <p class="mt-2 text-sm text-rif-muted">Beautiful work made by hand.</p>
                    </div>
                </a>

            </div>

            <div class="mt-10 text-center">
                <a href="{{ route('products.index') }}" class="rif-btn-primary">
                    View All Products
                </a>
            </div>
        </div>
    </section>


    {{-- COOPERATIVES SECTION --}}
    <section class="rif-section bg-rif-ivory">
        <div class="rif-container grid items-center gap-12 lg:grid-cols-2">

            <div class="relative">
                <div class="overflow-hidden rounded-[2rem] shadow-lg">
                    <img src="{{ asset('storage/images/cooperatives/women-cooperative.jpg') }}"
                        alt="Women working together in a local cooperative" class="h-[420px] w-full object-cover">
                </div>
                <div
                    class="absolute -bottom-5 -right-5 hidden rounded-2xl bg-rif-teal p-6 text-white shadow-lg sm:block">
                    <p class="font-display text-2xl font-bold">Local hands</p>
                    <p class="mt-1 text-sm">Authentic craftsmanship</p>
                </div>
            </div>

            <div>
                <span class="rif-eyebrow">Our community</span>
                <h2 class="rif-section-title mt-4">
                    Behind every product, there is a story.
                </h2>

                <p class="mt-6 leading-8 text-rif-muted">
                    RIF Cooperatives connects you directly with local
                    cooperatives and artisans. Every purchase supports
                    their work, preserves traditional knowledge and
                    helps local communities grow.
                </p>

                <p class="mt-4 leading-8 text-rif-muted">
                    Discover the people behind the products and
                    the stories that make every item special.
                </p>

                <a href="{{ route('cooperatives.index') }}" class="rif-btn-primary mt-8">
                    Meet Our Cooperatives
                </a>
            </div>
        </div>
    </section>


    {{-- GIFT BASKETS SECTION --}}
    <section class="rif-section bg-white">
        <div class="rif-container">
            <div class="grid overflow-hidden rounded-[2rem] bg-rif-ocean lg:grid-cols-2">

                <div class="flex flex-col justify-center p-8 text-white sm:p-12 lg:p-16">
                    <span class="text-xs font-bold uppercase tracking-[0.22em] text-rif-seafoam">
                        A gift from home
                    </span>

                    <h2 class="mt-5 font-display text-4xl font-bold leading-tight text-white sm:text-5xl">
                        Send love from the Rif.
                    </h2>
                    <p class="mt-6 leading-8 text-white/75">
                        Living far from home? Send your family a basket
                        filled with authentic products from the Rif.
                        Add a personal message and make their day special.
                    </p>

                    <div>
                        <a href="{{ route('baskets.index') }}" class="rif-btn-accent mt-8">
                            Discover Gift Baskets
                        </a>
                    </div>
                </div>

                <div class="min-h-[300px] lg:min-h-[480px]">
                    <img src="{{ asset('storage/images/hero/rif-gift-basket.jpg') }}"
                        alt="A carefully prepared gift basket from the Rif" class="h-full w-full object-cover">
                </div>

            </div>
        </div>
    </section>


    {{-- FINAL CTA --}}
    <section class="rif-section bg-rif-ivory">
        <div class="rif-container text-center">
            <span class="rif-eyebrow">A taste of home</span>

            <h2 class="mx-auto mt-4 max-w-3xl font-display text-4xl font-bold text-rif-ocean sm:text-5xl">
                Bring the spirit of the Rif closer to you.
            </h2>

            <p class="mx-auto mt-5 max-w-2xl leading-8 text-rif-muted">
                Explore local products, support our cooperatives
                and share the beauty of the Rif with the people you love.
            </p>

            <a href="{{ route('products.index') }}" class="rif-btn-primary mt-8">
                Start Exploring
            </a>
        </div>
    </section>

</x-app-layout>
