@php
    $cartItems = session('cart', []);

    $cartSubtotal = collect($cartItems)->sum(function ($item) {
        return $item['price'] * $item['quantity'];
    });

    $cartCount = collect($cartItems)->sum('quantity');
@endphp

<div x-data="{ open: false }" x-on:open-cart.window="open = true" x-on:keydown.escape.window="open = false"
    x-init="if (@js(session('open_cart', false))) open = true">
    {{-- Overlay --}}
    <div x-cloak x-show="open" x-transition.opacity class="fixed inset-0 z-[80] bg-[#123B4A]/40" x-on:click="open = false"
        aria-hidden="true"></div>

    {{-- Cart Sidebar --}}
    <aside x-cloak x-show="open" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 z-[90] flex h-screen w-[92%] max-w-[420px] flex-col bg-white shadow-xl"
        aria-label="Shopping cart" aria-modal="true" role="dialog">
        {{-- Header --}}
        <div class="flex items-center justify-between border-b border-[#E2E9E6] px-6 py-5">
            <div>
                <h2 class="font-display text-2xl font-semibold text-[#123B4A]">
                    Your Cart
                </h2>

                <p class="mt-1 text-sm text-[#68797B]">
                    {{ $cartCount }} {{ $cartCount === 1 ? 'item' : 'items' }}
                </p>
            </div>

            <button type="button" x-on:click="open = false"
                class="flex h-9 w-9 items-center justify-center rounded-full text-[#68797B] transition hover:bg-[#F5F0E6] hover:text-[#123B4A]"
                aria-label="Close cart">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                    aria-hidden="true">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        {{-- Cart Error --}}
        @if ($errors->has('cart'))
            <div class="mx-5 mt-4 rounded-md border border-[#D77B61]/30 bg-[#D77B61]/10 p-3" role="alert">
                <p class="text-sm leading-6 text-[#123B4A]">
                    {{ $errors->first('cart') }}
                </p>
            </div>
        @endif

        @auth
            @if (count($cartItems) > 0)
                {{-- Items --}}
                <div class="min-h-0 flex-1 space-y-4 overflow-y-auto px-5 py-5">

                    @foreach ($cartItems as $key => $item)
                        <article class="flex gap-4 border-b border-[#E2E9E6] pb-4">

                            {{-- Product Image --}}
                            <div class="h-24 w-24 shrink-0 overflow-hidden rounded-md bg-[#F5F0E6]">
                                @if (!empty($item['image']))
                                    <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}"
                                        class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full items-center justify-center text-[#168C91]">
                                        <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor"
                                            stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 2-1.6L21 8H6" />
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            {{-- Product Details --}}
                            <div class="min-w-0 flex-1">

                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-xs text-[#168C91]">
                                            {{ $item['type'] === 'basket' ? 'Gift Basket' : 'Rif Product' }}
                                        </p>

                                        <h3 class="mt-1 font-medium text-[#123B4A]">
                                            {{ $item['name'] }}
                                        </h3>
                                    </div>

                                    <form action="{{ route('cart.remove', $key) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="text-[#68797B] transition hover:text-[#D77B61]"
                                            aria-label="Remove {{ $item['name'] }}">
                                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor"
                                                stroke-width="1.7">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>

                                <p class="mt-2 text-sm font-semibold text-[#123B4A]">
                                    {{ number_format($item['price'], 2) }} MAD
                                </p>

                                {{-- Quantity --}}
                                {{-- Quantity --}}
                                <form action="{{ route('cart.update', $key) }}" method="POST" x-data="{ quantity: {{ (int) $item['quantity'] }} }"
                                    x-on:change="$el.requestSubmit()" class="mt-3">
                                    @csrf
                                    @method('PATCH')

                                    <label class="sr-only" for="quantity-{{ $key }}">
                                        Quantity
                                    </label>

                                    <input id="quantity-{{ $key }}" type="number" name="quantity" min="1"
                                        max="999" x-model="quantity" value="{{ (int) $item['quantity'] }}"
                                        class="h-8 w-16 rounded border border-[#E2E9E6] text-center text-sm text-[#123B4A] focus:border-[#168C91] focus:ring-[#168C91]">
                                </form>

                                <p class="mt-2 text-sm text-[#68797B]">
                                    Total:
                                    <span class="font-semibold text-[#123B4A]">
                                        {{ number_format($item['price'] * $item['quantity'], 2) }} MAD
                                    </span>
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Summary --}}
                <div class="shrink-0 border-t border-[#E2E9E6] bg-[#F5F0E6]/50 px-5 py-5">

                    <div class="flex items-center justify-between">
                        <span class="text-sm text-[#68797B]">Subtotal</span>

                        <span class="text-xl font-semibold text-[#123B4A]">
                            {{ number_format($cartSubtotal, 2) }} MAD
                        </span>
                    </div>

                    <p class="mt-2 text-xs text-[#68797B]">
                        Delivery fees and discounts are calculated at checkout.
                    </p>

                    <a href="{{ route('checkout.show') }}"
                        class="mt-5 flex min-h-12 w-full items-center justify-center gap-2 rounded-md bg-[#123B4A] px-5 text-sm font-semibold text-white transition hover:bg-[#168C91]">
                        Proceed to Checkout

                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>

                    <form action="{{ route('cart.clear') }}" method="POST" class="mt-3 text-center">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="text-xs font-medium text-[#68797B] hover:text-[#D77B61]">
                            Clear Cart
                        </button>
                    </form>
                </div>
            @else
                {{-- Empty Cart --}}
                <div class="flex flex-1 flex-col items-center justify-center px-8 text-center">

                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#F5F0E6] text-[#168C91]">
                        <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor"
                            stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 2-1.6L21 8H6" />
                            <circle cx="10" cy="20" r="1" />
                            <circle cx="18" cy="20" r="1" />
                        </svg>
                    </div>

                    <h3 class="mt-5 font-display text-2xl text-[#123B4A]">
                        Your cart is empty
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-[#68797B]">
                        Discover authentic products and gift baskets from the Rif.
                    </p>

                    <a href="{{ route('products.index') }}"
                        class="mt-6 inline-flex min-h-11 items-center justify-center rounded-md bg-[#123B4A] px-6 text-sm font-semibold text-white transition hover:bg-[#168C91]">
                        Explore Products
                    </a>
                </div>
            @endif
        @else
            {{-- Guest --}}
            <div class="flex flex-1 flex-col items-center justify-center px-8 text-center">

                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#F5F0E6] text-[#168C91]">
                    <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 8V6a4 4 0 1 1 8 0v2" />
                    </svg>
                </div>

                <h3 class="mt-5 font-display text-2xl text-[#123B4A]">
                    Sign in to shop
                </h3>

                <p class="mt-2 text-sm leading-6 text-[#68797B]">
                    Sign in to add your favourite products to the cart.
                </p>

                <a href="{{ route('login') }}"
                    class="mt-6 inline-flex min-h-11 items-center justify-center rounded-md bg-[#123B4A] px-6 text-sm font-semibold text-white transition hover:bg-[#168C91]">
                    Sign In
                </a>
            </div>

        @endauth
    </aside>
</div>
