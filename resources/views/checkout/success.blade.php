
<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6] px-4 py-12 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl">

            <div class="overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm">

                {{-- Success Header --}}
                <div class="relative overflow-hidden bg-[#123B4A] px-6 py-12 text-center sm:px-10">
                    <div class="pointer-events-none absolute -right-16 -top-20 h-56 w-56 rounded-full border-[30px] border-[#A8DCD3]/10"></div>
                    <div class="pointer-events-none absolute -bottom-24 -left-16 h-56 w-56 rounded-full border-[30px] border-[#168C91]/15"></div>

                    <div class="relative mx-auto flex h-20 w-20 items-center justify-center rounded-full border border-[#A8DCD3]/30 bg-[#168C91] text-white shadow-lg shadow-black/10">
                        <svg viewBox="0 0 24 24" class="h-9 w-9" fill="none"
                             stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m5 12 4 4L19 6"/>
                        </svg>
                    </div>

                    <p class="relative mt-7 text-xs font-bold uppercase tracking-[0.2em] text-[#A8DCD3]">
                        Thank you for choosing the Rif
                    </p>

                    <h1 class="relative mt-3 font-display text-4xl font-bold text-white sm:text-5xl">
                        Order confirmed!
                    </h1>

                    <p class="relative mx-auto mt-4 max-w-lg text-sm font-medium leading-7 text-white/80">
                        Your order has been successfully placed. We are preparing to bring authentic Rif products to you.
                    </p>
                </div>

                {{-- Order Reference --}}
                <div class="mx-5 mt-6 rounded-xl border border-[#D6B98C]/60 bg-[#F5F0E6] px-5 py-7 text-center sm:mx-10 sm:px-8">
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#123B4A]">
                        Your order reference
                    </p>

                    <p class="mt-3 font-display text-3xl font-bold tracking-wide text-[#123B4A] sm:text-4xl">
                        {{ $order->reference }}
                    </p>

                    <p class="mt-3 text-xs font-semibold text-[#52636A]">
                        Keep this reference to track your order.
                    </p>
                </div>

                {{-- Order Details --}}
                <div class="px-6 py-9 sm:px-10">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-1 rounded-full bg-[#168C91]"></div>

                        <h2 class="font-display text-2xl font-bold text-[#123B4A]">
                            Order details
                        </h2>
                    </div>

                    <div class="mt-5 divide-y divide-[#E2E9E6]">
                        <div class="flex items-center justify-between gap-4 py-4">
                            <span class="text-sm font-semibold text-[#52636A]">Order status</span>

                            <span class="rounded-full border border-[#A8DCD3] bg-[#EAF5F2] px-4 py-1.5 text-xs font-bold capitalize text-[#123B4A]">
                                {{ $order->status }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-4 py-4">
                            <span class="text-sm font-semibold text-[#52636A]">Cooperative</span>

                            <span class="text-right text-sm font-bold text-[#263B40]">
                                {{ $order->cooperative->name }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-4 py-4">
                            <span class="text-sm font-semibold text-[#52636A]">Items</span>

                            <span class="text-sm font-bold text-[#263B40]">
                                {{ $order->items->sum('quantity') }}
                            </span>
                        </div>

                        <div class="flex items-start justify-between gap-4 py-4">
                            <span class="text-sm font-semibold text-[#52636A]">
                                {{ $order->is_gift ? 'Recipient address' : 'Delivery address' }}
                            </span>

                            <span class="max-w-[65%] text-right text-sm font-semibold leading-6 text-[#263B40]">
                                {{ $order->address }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-4 py-4">
                            <span class="text-sm font-semibold text-[#52636A]">Payment method</span>

                            <span class="text-sm font-bold text-[#263B40]">
                                Cash on delivery
                            </span>
                        </div>
                    </div>

                    {{-- Gift Information --}}
                    @if ($order->is_gift)
                        <div class="mt-7 overflow-hidden rounded-xl border border-[#D8E2DB]">
                            <div class="flex items-center gap-4 bg-[#F5F0E6] p-5">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#E4F1ED] text-[#168C91]">
                                    <svg viewBox="0 0 24 24" class="h-6 w-6"
                                         fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M20 12v9H4v-9m-2-5h20v5H2V7Zm10 0v14m0-14H8.5a2.5 2.5 0 1 1 2.5-2.5V7Zm0 0h3.5a2.5 2.5 0 1 0-2.5-2.5"/>
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#168C91]">
                                        Gift order
                                    </p>

                                    <h3 class="mt-1 font-display text-xl font-bold text-[#123B4A]">
                                        A gift from the Rif
                                    </h3>
                                </div>
                            </div>

                            <div class="space-y-3 p-5 text-sm">
                                <p class="text-[#52636A]">
                                    Recipient:
                                    <span class="font-bold text-[#263B40]">
                                        {{ $order->recipient_name }}
                                    </span>
                                </p>

                                @if ($order->recipient_phone)
                                    <p class="text-[#52636A]">
                                        Phone:
                                        <span class="font-bold text-[#263B40]">
                                            {{ $order->recipient_phone }}
                                        </span>
                                    </p>
                                @endif
                            </div>

                            @if ($order->gift_message)
                                <div class="mx-5 mb-5 rounded-lg border-l-4 border-[#168C91] bg-[#F5F0E6] p-4">
                                    <p class="text-xs font-bold uppercase tracking-wide text-[#123B4A]">
                                        Your gift message
                                    </p>

                                    <p class="mt-2 text-sm font-medium italic leading-6 text-[#263B40]">
                                        “{{ $order->gift_message }}”
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Total --}}
                    <div class="mt-8 flex items-center justify-between gap-4 rounded-xl bg-[#123B4A] px-5 py-6 sm:px-7">
                        <div>
                            <p class="text-base font-bold text-white">
                                Total to pay
                            </p>

                            <p class="mt-1 text-xs font-semibold text-[#A8DCD3]">
                                Payment on delivery
                            </p>
                        </div>

                        <p class="font-display text-3xl font-bold text-white">
                            {{ number_format($order->total, 2) }}
                            <span class="font-sans text-sm font-bold text-[#A8DCD3]">MAD</span>
                        </p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="border-t border-[#E2E9E6] bg-[#F5F0E6] px-6 py-7 sm:px-10">
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <a
                            href="{{ route('products.index') }}"
                            class="flex min-h-12 flex-1 items-center justify-center rounded-lg bg-[#123B4A] px-6 text-sm font-bold text-white transition duration-200 hover:bg-[#168C91] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#168C91]"
                        >
                            Continue shopping
                        </a>

                        <a
                            href="{{ route('home') }}"
                            class="flex min-h-12 flex-1 items-center justify-center rounded-lg border border-[#123B4A] bg-white px-6 text-sm font-bold text-[#123B4A] transition duration-200 hover:bg-[#123B4A] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#123B4A]"
                        >
                            Back to home
                        </a>
                    </div>

                    <p class="mt-6 text-center text-xs font-semibold tracking-wide text-[#52636A]">
                        From the Rif… with love.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
