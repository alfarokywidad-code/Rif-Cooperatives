@php
    $cartItems = session('cart', []);

    $cartSubtotal = collect($cartItems)->sum(function ($item) {
        return $item['price'] * $item['quantity'];
    });

    $cartCount = collect($cartItems)->sum('quantity');
@endphp

<style>
    [x-cloak] {
        display: none !important;
    }
</style>

<div
    x-data="{ open: false }"
    x-on:open-cart.window="open = true"
    x-on:keydown.escape.window="open = false"
    x-init="if (@js(session('open_cart', false))) open = true"
>
    <!-- Background overlay -->
    <div
        x-cloak
        x-show="open"
        x-transition:enter="transition-opacity ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[80] bg-black/40"
        x-on:click="open = false"
    ></div>

    <!-- Right Sidebar -->
    <aside
        x-cloak
        x-show="open"
        x-transition:enter="transition-transform ease-out duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition-transform ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 z-[90] flex h-screen w-[90%] max-w-[440px] flex-col overflow-hidden bg-white shadow-2xl"
        style="position: fixed; top: 0; right: 0; bottom: 0;"
        aria-label="Shopping cart"
        aria-modal="true"
        role="dialog"
    >

        <!-- Header -->
        <div class="flex shrink-0 items-center justify-between border-b border-gray-100 px-6 py-5">

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#A7C957]">
                    Your selection
                </p>

                <h2 class="mt-1 text-2xl font-semibold text-[#173D30]">
                    Shopping Cart
                    <span class="text-base font-normal text-gray-400">
                        ({{ $cartCount }})
                    </span>
                </h2>
            </div>

            <button
                type="button"
                x-on:click="open = false"
                class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-gray-600 transition hover:bg-gray-200"
                aria-label="Close cart"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.8"
                        d="M6 6l12 12M18 6L6 18"
                    />
                </svg>
            </button>

        </div>

        @auth

            @if(count($cartItems) > 0)

                <!-- Cart items -->
                <div class="flex-1 space-y-5 overflow-y-auto px-6 py-6">

                    @foreach($cartItems as $key => $item)

                        <div class="flex gap-4 border-b border-gray-100 pb-5">

                            <!-- Product image -->
                            <div class="h-24 w-24 shrink-0 overflow-hidden rounded-xl bg-[#F8F6EF]">

                                @if(!empty($item['image']))
                                    <img
                                        src="{{ asset('storage/' . $item['image']) }}"
                                        alt="{{ $item['name'] }}"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    <div class="flex h-full items-center justify-center text-3xl">
                                        🌿
                                    </div>
                                @endif

                            </div>

                            <!-- Item details -->
                            <div class="min-w-0 flex-1">

                                <div class="flex items-start justify-between gap-2">

                                    <div>
                                        <h3 class="font-semibold text-[#173D30]">
                                            {{ $item['name'] }}
                                        </h3>

                                        <p class="mt-1 text-xs text-gray-400">
                                            {{ $item['type'] === 'basket' ? 'Gift Basket' : 'Product' }}
                                        </p>
                                    </div>

                                    <p class="whitespace-nowrap font-semibold text-[#173D30]">
                                        {{ number_format($item['price'] * $item['quantity'], 2) }}
                                        <span class="text-xs">MAD</span>
                                    </p>

                                </div>

                                <div class="mt-4 flex items-center justify-between">

                                    <!-- Quantity controls -->
                                    <form
                                        action="{{ route('cart.update', $key) }}"
                                        method="POST"
                                        x-data="{ quantity: {{ (int) $item['quantity'] }} }"
                                        class="flex items-center gap-2"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="button"
                                            x-on:click="quantity = Math.max(1, quantity - 1)"
                                            class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 text-gray-600 hover:bg-gray-100"
                                        >
                                            −
                                        </button>

                                        <input
                                            type="number"
                                            name="quantity"
                                            min="1"
                                            x-model.number="quantity"
                                            class="h-8 w-12 rounded-lg border-gray-200 p-1 text-center text-sm"
                                        >

                                        <button
                                            type="button"
                                            x-on:click="quantity++"
                                            class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 text-gray-600 hover:bg-gray-100"
                                        >
                                            +
                                        </button>

                                        <button
                                            type="submit"
                                            class="ml-1 text-xs font-semibold text-[#1B5E3F] hover:underline"
                                        >
                                            Update
                                        </button>

                                    </form>

                                    <!-- Remove item -->
                                    <form
                                        action="{{ route('cart.remove', $key) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="text-xs font-medium text-red-500 hover:text-red-700"
                                        >
                                            Remove
                                        </button>
                                    </form>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <!-- Cart summary -->
                <div class="shrink-0 border-t border-gray-100 bg-[#FAFAF7] px-6 py-6">

                    <div class="mb-5 flex items-center justify-between">

                        <span class="text-sm text-gray-500">
                            Subtotal
                        </span>

                        <span class="text-xl font-semibold text-[#173D30]">
                            {{ number_format($cartSubtotal, 2) }} MAD
                        </span>

                    </div>

                    <p class="mb-5 text-xs leading-5 text-gray-400">
                        Delivery fees and any applicable discounts will be calculated at checkout.
                    </p>

                    <button
                        type="button"
                        disabled
                        class="w-full cursor-not-allowed rounded-full bg-gray-300 px-6 py-4 text-sm font-semibold text-white"
                    >
                        Checkout — Coming Soon
                    </button>

                    <form
                        action="{{ route('cart.clear') }}"
                        method="POST"
                        class="mt-3 text-center"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="text-xs font-medium text-gray-500 hover:text-red-500"
                        >
                            Clear Cart
                        </button>

                    </form>

                </div>

            @else

                <!-- Empty cart -->
                <div class="flex flex-1 flex-col items-center justify-center px-8 text-center">

                    <div class="mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-[#F8F6EF] text-4xl">
                        🧺
                    </div>

                    <h3 class="text-xl font-semibold text-[#173D30]">
                        Your cart is empty
                    </h3>

                    <p class="mt-2 max-w-xs text-sm leading-6 text-gray-500">
                        Discover authentic products and handmade treasures from the Rif.
                    </p>

                    <a
                        href="{{ route('products.index') }}"
                        class="mt-7 rounded-full bg-[#173D30] px-8 py-3 text-sm font-semibold text-white transition hover:bg-[#245541]"
                    >
                        Explore Products
                    </a>

                </div>

            @endif

        @else

            <!-- Guest message -->
            <div class="flex flex-1 flex-col items-center justify-center px-8 text-center">

                <div class="mb-6 text-5xl">
                    🧺
                </div>

                <h3 class="text-xl font-semibold text-[#173D30]">
                    Sign in to shop
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Please sign in to add products to your shopping cart.
                </p>

                <a
                    href="{{ route('login') }}"
                    class="mt-7 rounded-full bg-[#173D30] px-8 py-3 text-sm font-semibold text-white"
                >
                    Sign In
                </a>

            </div>

        @endauth

    </aside>

</div>
