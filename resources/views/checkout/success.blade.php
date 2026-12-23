
<x-app-layout>

    <div class="min-h-screen bg-[#F8F6EF] px-4 py-16 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-3xl">

            <div class="rounded-3xl border border-[#E8E5DA] bg-white p-8 text-center shadow-sm sm:p-12">

                {{-- Success Icon --}}
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-green-50">
                    <svg
                        class="h-10 w-10 text-green-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M5 13l4 4L19 7"
                        />
                    </svg>
                </div>

                <p class="mt-7 text-sm font-semibold uppercase tracking-[0.2em] text-[#A17A48]">
                    Thank you for choosing the Rif
                </p>

                <h1 class="mt-3 font-serif text-4xl font-semibold text-[#173D30] sm:text-5xl">
                    Order confirmed!
                </h1>

                <p class="mx-auto mt-4 max-w-xl text-base leading-7 text-[#718078]">
                    Your order has been successfully placed.
                    We are delighted to bring authentic Rif products closer to you.
                </p>

                {{-- Order Reference --}}
                <div class="mt-9 rounded-2xl bg-[#F8F6EF] p-6">

                    <p class="text-xs font-semibold uppercase tracking-wider text-[#849087]">
                        Your order reference
                    </p>

                    <p class="mt-2 text-2xl font-bold tracking-wider text-[#173D30]">
                        {{ $order->reference }}
                    </p>

                    <p class="mt-2 text-sm text-[#718078]">
                        Please keep this reference to track your order.
                    </p>

                </div>

                {{-- Order Details --}}
                <div class="mt-8 space-y-4 text-left">

                    <div class="flex justify-between gap-4 border-b border-[#E8E5DA] pb-4">
                        <span class="text-sm text-[#718078]">Order status</span>

                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold capitalize text-amber-700">
                            {{ $order->status }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 border-b border-[#E8E5DA] pb-4">
                        <span class="text-sm text-[#718078]">Cooperative</span>

                        <span class="text-right text-sm font-semibold text-[#26372F]">
                            {{ $order->cooperative->name }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 border-b border-[#E8E5DA] pb-4">
                        <span class="text-sm text-[#718078]">Items</span>

                        <span class="text-sm font-semibold text-[#26372F]">
                            {{ $order->items->sum('quantity') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 border-b border-[#E8E5DA] pb-4">
                        <span class="text-sm text-[#718078]">Delivery address</span>

                        <span class="max-w-[60%] text-right text-sm font-semibold text-[#26372F]">
                            {{ $order->delivery_address }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 border-b border-[#E8E5DA] pb-4">
                        <span class="text-sm text-[#718078]">Payment method</span>

                        <span class="text-sm font-semibold text-[#26372F]">
                            Cash on delivery
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 pt-2">
                        <span class="font-semibold text-[#26372F]">Total paid on delivery</span>

                        <span class="font-serif text-2xl font-bold text-[#173D30]">
                            {{ number_format($order->total, 2) }} MAD
                        </span>
                    </div>

                </div>

                {{-- Gift Message --}}
                @if ($order->is_gift)
                    <div class="mt-8 rounded-2xl border border-[#E8E5DA] bg-[#FCFAF5] p-6 text-left">

                        <p class="text-xs font-semibold uppercase tracking-wider text-[#A17A48]">
                            Gift order
                        </p>

                        <h2 class="mt-2 font-serif text-xl font-semibold text-[#173D30]">
                            A gift from the Rif
                        </h2>

                        <p class="mt-3 text-sm text-[#718078]">
                            Recipient: {{ $order->recipient_name }}
                        </p>

                        @if ($order->gift_message)
                            <p class="mt-4 rounded-xl bg-white p-4 text-sm italic leading-6 text-[#52705E]">
                                “{{ $order->gift_message }}”
                            </p>
                        @endif

                    </div>
                @endif

                {{-- Actions --}}
                <div class="mt-10 flex flex-col justify-center gap-3 sm:flex-row">

                    <a
                        href="{{ route('products.index') }}"
                        class="rounded-full bg-[#173D30] px-8 py-4 text-sm font-semibold text-white transition hover:bg-[#245541]"
                    >
                        Continue shopping
                    </a>

                    <a
                        href="{{ route('home') }}"
                        class="rounded-full border border-[#DDE3D8] px-8 py-4 text-sm font-semibold text-[#173D30] transition hover:bg-[#F8F6EF]"
                    >
                        Back to home
                    </a>

                </div>

                <p class="mt-8 text-sm text-[#849087]">
                    From the Rif… with love. 🌿
                </p>

            </div>

        </div>

    </div>

</x-app-layout>
