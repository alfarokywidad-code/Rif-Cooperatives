
<x-app-layout>

    <div class="mx-auto max-w-5xl px-6 py-16">

        <div class="mb-10 flex items-center justify-between">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#A77A43]">
                    Your Shopping
                </p>
                <h1 class="mt-2 font-['Playfair_Display'] text-4xl font-bold text-[#173D30]">
                    Shopping Cart
                </h1>
            </div>

            <a href="{{ url('/products') }}"
               class="text-sm font-semibold text-[#173D30] hover:text-[#A77A43]">
                Continue Shopping
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl bg-green-100 px-5 py-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('cart'))
            <div class="mb-6 rounded-xl bg-red-100 px-5 py-4 text-red-700">
                {{ $errors->first('cart') }}
            </div>
        @endif

        @if (empty($cart))

            <div class="rounded-3xl border border-[#E8E4D9] bg-white px-6 py-20 text-center">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-[#F1F3E9]">
                    <svg class="h-9 w-9 text-[#173D30]" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.5"
                              d="M3 3h2l2.2 11.2a2 2 0 002 1.6h8.9a2 2 0 002-1.6L22 7H6"/>
                    </svg>
                </div>

                <h2 class="mt-6 font-['Playfair_Display'] text-2xl font-bold text-[#173D30]">
                    Your cart is empty
                </h2>

                <p class="mt-3 text-gray-500">
                    Discover authentic products from the Rif.
                </p>

                <a href="{{ url('/products') }}"
                   class="mt-7 inline-flex rounded-xl bg-[#173D30] px-8 py-4 font-bold text-white transition hover:bg-[#245B43]">
                    Explore Products
                </a>
            </div>

        @else

            <div class="grid gap-8 lg:grid-cols-[1fr_320px]">

                <div class="space-y-5">

                    @foreach ($cart as $key => $item)

                        <div class="flex flex-col gap-5 rounded-2xl border border-[#E8E4D9] bg-white p-5 sm:flex-row sm:items-center">

                            <div class="h-28 w-full shrink-0 overflow-hidden rounded-xl bg-[#F1F3E9] sm:w-28">

                                @if (!empty($item['image']))
                                    <img src="{{ asset('storage/' . $item['image']) }}"
                                         alt="{{ $item['name'] }}"
                                         class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full items-center justify-center text-sm text-gray-400">
                                        No image
                                    </div>
                                @endif

                            </div>

                            <div class="min-w-0 flex-1">

                                <p class="text-xs font-bold uppercase tracking-wider text-[#A77A43]">
                                    {{ $item['type'] === 'basket' ? 'Gift Basket' : 'Rif Product' }}
                                </p>

                                <h3 class="mt-2 text-lg font-bold text-[#173D30]">
                                    {{ $item['name'] }}
                                </h3>

                                <p class="mt-1 font-semibold text-gray-600">
                                    {{ number_format($item['price'], 2) }} MAD
                                </p>

                                <div class="mt-4 flex flex-wrap items-center gap-4">

                                    <form method="POST"
                                          action="{{ route('cart.update', $key) }}"
                                          class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')

                                        <input type="number"
                                               name="quantity"
                                               value="{{ $item['quantity'] }}"
                                               min="1"
                                               class="w-20 rounded-lg border border-[#E5DFD0] px-3 py-2 text-center">

                                        <button type="submit"
                                                class="text-sm font-bold text-[#173D30] hover:text-[#A77A43]">
                                            Update
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('cart.remove', $key) }}">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-sm font-semibold text-red-600 hover:text-red-800">
                                            Remove
                                        </button>
                                    </form>

                                </div>

                            </div>

                            <div class="font-bold text-[#173D30] sm:text-right">
                                {{ number_format($item['price'] * $item['quantity'], 2) }} MAD
                            </div>

                        </div>

                    @endforeach

                </div>

                <aside class="h-fit rounded-2xl border border-[#E8E4D9] bg-white p-6">

                    <h2 class="font-['Playfair_Display'] text-2xl font-bold text-[#173D30]">
                        Order Summary
                    </h2>

                    <div class="mt-7 flex justify-between border-b border-[#E8E4D9] pb-5 text-gray-600">
                        <span>Subtotal</span>
                        <span class="font-bold text-[#173D30]">
                            {{ number_format($subtotal, 2) }} MAD
                        </span>
                    </div>

                    <div class="mt-5 flex justify-between text-lg font-bold text-[#173D30]">
                        <span>Total</span>
                        <span>
                            {{ number_format($subtotal, 2) }} MAD
                        </span>
                    </div>

                    <p class="mt-3 text-xs leading-5 text-gray-500">
                        Delivery fees and discounts will be calculated at checkout.
                    </p>

                    <button type="button"
                            disabled
                            class="mt-7 w-full cursor-not-allowed rounded-xl bg-gray-300 px-5 py-4 font-bold text-gray-600">
                        Checkout (Coming Soon)
                    </button>

                    <form method="POST"
                          action="{{ route('cart.clear') }}"
                          class="mt-4">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                onclick="return confirm('Are you sure you want to empty your cart?')"
                                class="w-full py-3 text-sm font-semibold text-red-600 hover:text-red-800">
                            Clear Cart
                        </button>
                    </form>

                </aside>

            </div>

        @endif

    </div>

</x-app-layout>
