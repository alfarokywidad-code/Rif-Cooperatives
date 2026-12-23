
<x-app-layout>

    <div class="min-h-screen bg-[#F8F6EF] px-4 py-12 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-7xl">

            {{-- Header --}}
            <div class="mb-10">
                <a href="{{ route('cart.index') }}"
                   class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-[#52705E] hover:text-[#173D30]">
                    &larr; Back to cart
                </a>

                <p class="mb-2 text-sm font-semibold uppercase tracking-[0.2em] text-[#A17A48]">
                    Almost yours
                </p>

                <h1 class="font-serif text-4xl font-semibold text-[#173D30] sm:text-5xl">
                    Checkout
                </h1>

                <p class="mt-3 text-base text-[#718078]">
                    Complete your delivery details and review your order.
                </p>
            </div>

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">Please check the following:</p>

                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Promo Error --}}
            @if ($promoError)
                <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
                    {{ $promoError }}
                </div>
            @endif

            {{-- Separate Promo Forms: prevents nested forms --}}
            <form id="apply-promo-form"
                  method="POST"
                  action="{{ route('checkout.promo.apply') }}"
                  class="hidden">
                @csrf
            </form>

            <form id="remove-promo-form"
                  method="POST"
                  action="{{ route('checkout.promo.remove') }}"
                  class="hidden">
                @csrf
                @method('DELETE')
            </form>

            {{-- Main Checkout Form --}}
            <form method="POST"
                  action="{{ route('checkout.store') }}"
                  class="grid grid-cols-1 gap-8 lg:grid-cols-12">

                @csrf

                {{-- Left Column --}}
                <div class="space-y-6 lg:col-span-7">

                    {{-- Delivery Details --}}
                    <section class="rounded-2xl border border-[#E8E5DA] bg-white p-6 sm:p-8">

                        <div class="mb-7">
                            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#A17A48]">
                                Step 01
                            </p>

                            <h2 class="mt-2 font-serif text-2xl font-semibold text-[#173D30]">
                                Delivery information
                            </h2>

                            <p class="mt-2 text-sm text-[#849087]">
                                Where should we deliver your order?
                            </p>
                        </div>

                        <div class="space-y-5">

                            {{-- Customer Name --}}
                            <div>
                                <label for="customer_name"
                                       class="mb-2 block text-sm font-semibold text-[#26372F]">
                                    Your full name
                                </label>

                                <input
                                    id="customer_name"
                                    type="text"
                                    value="{{ auth()->user()->name }}"
                                    disabled
                                    class="w-full rounded-xl border border-[#E8E5DA] bg-[#F8F6EF] px-4 py-3 text-sm text-[#718078]"
                                >
                            </div>

                            {{-- Phone --}}
                            <div>
                                <label for="phone"
                                       class="mb-2 block text-sm font-semibold text-[#26372F]">
                                    Contact phone number
                                </label>

                                <input
                                    id="phone"
                                    type="text"
                                    name="phone"
                                    value="{{ old('phone', auth()->user()->phone) }}"
                                    placeholder="+212 6..."
                                    required
                                    maxlength="30"
                                    class="w-full rounded-xl border border-[#E8E5DA] bg-white px-4 py-3 text-sm text-[#26372F] outline-none focus:border-[#52705E] focus:ring-1 focus:ring-[#52705E]"
                                >
                            </div>

                            {{-- Email --}}
                            <div>
                                <label for="email"
                                       class="mb-2 block text-sm font-semibold text-[#26372F]">
                                    Email address
                                </label>

                                <input
                                    id="email"
                                    type="email"
                                    value="{{ auth()->user()->email }}"
                                    disabled
                                    class="w-full rounded-xl border border-[#E8E5DA] bg-[#F8F6EF] px-4 py-3 text-sm text-[#718078]"
                                >
                            </div>

                            {{-- Delivery Address --}}
                            <div>
                                <label for="delivery_address"
                                       class="mb-2 block text-sm font-semibold text-[#26372F]">
                                    Delivery address
                                </label>

                                <textarea
                                    id="delivery_address"
                                    name="delivery_address"
                                    rows="3"
                                    required
                                    placeholder="Enter your complete delivery address..."
                                    class="w-full rounded-xl border border-[#E8E5DA] bg-white px-4 py-3 text-sm text-[#26372F] outline-none focus:border-[#52705E] focus:ring-1 focus:ring-[#52705E]"
                                >{{ old('delivery_address', auth()->user()->address) }}</textarea>
                            </div>

                            {{-- Shipping Zone --}}
                            <div>
                                <label for="shipping_zone_id"
                                       class="mb-2 block text-sm font-semibold text-[#26372F]">
                                    Shipping zone
                                </label>

                                <select
                                    id="shipping_zone_id"
                                    name="shipping_zone_id"
                                    required
                                    class="w-full rounded-xl border border-[#E8E5DA] bg-white px-4 py-3 text-sm text-[#26372F] outline-none focus:border-[#52705E] focus:ring-1 focus:ring-[#52705E]"
                                >
                                    <option value="">Choose your shipping zone</option>

                                    @foreach ($shippingZones as $zone)
                                        <option
                                            value="{{ $zone->id }}"
                                            @selected((string) old('shipping_zone_id', $selectedZone?->id) === (string) $zone->id)
                                        >
                                            {{ $zone->name }}
                                            — {{ number_format($zone->delivery_fee, 2) }} MAD
                                        </option>
                                    @endforeach
                                </select>

                                @if ($shippingZones->isEmpty())
                                    <p class="mt-2 text-xs text-amber-700">
                                        No shipping zones are available yet.
                                    </p>
                                @endif
                            </div>

                        </div>

                    </section>

                    {{-- Gift Option --}}
                    <section class="rounded-2xl border border-[#E8E5DA] bg-white p-6 sm:p-8">

                        <div class="flex items-start gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#F6EBD9] text-xl">
                                🎁
                            </div>

                            <div class="flex-1">

                                <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#A17A48]">
                                    A gift from the Rif
                                </p>

                                <h2 class="mt-2 font-serif text-2xl font-semibold text-[#173D30]">
                                    Is this a gift?
                                </h2>

                                <p class="mt-2 text-sm leading-6 text-[#718078]">
                                    Send authentic Rif products directly to someone you love.
                                </p>

                                <label class="mt-5 flex cursor-pointer items-center gap-3">
                                    <input
                                        type="checkbox"
                                        id="is_gift"
                                        name="is_gift"
                                        value="1"
                                        @checked(old('is_gift'))
                                        class="h-5 w-5 rounded border-[#D6DCCF] text-[#173D30] focus:ring-[#52705E]"
                                    >

                                    <span class="text-sm font-semibold text-[#26372F]">
                                        Send this order as a gift
                                    </span>
                                </label>

                            </div>

                        </div>

                        {{-- Recipient Fields --}}
                        <div id="gift-fields"
                             class="{{ old('is_gift') ? '' : 'hidden' }} mt-7 space-y-5 border-t border-[#E8E5DA] pt-7">

                            <h3 class="font-serif text-xl font-semibold text-[#173D30]">
                                Recipient information
                            </h3>

                            <div>
                                <label for="recipient_name"
                                       class="mb-2 block text-sm font-semibold text-[#26372F]">
                                    Recipient full name
                                </label>

                                <input
                                    id="recipient_name"
                                    type="text"
                                    name="recipient_name"
                                    value="{{ old('recipient_name') }}"
                                    placeholder="Who will receive the gift?"
                                    maxlength="255"
                                    class="w-full rounded-xl border border-[#E8E5DA] px-4 py-3 text-sm outline-none focus:border-[#52705E] focus:ring-1 focus:ring-[#52705E]"
                                >
                            </div>

                            <div>
                                <label for="recipient_phone"
                                       class="mb-2 block text-sm font-semibold text-[#26372F]">
                                    Recipient phone number
                                </label>

                                <input
                                    id="recipient_phone"
                                    type="text"
                                    name="recipient_phone"
                                    value="{{ old('recipient_phone') }}"
                                    placeholder="+212 6..."
                                    maxlength="30"
                                    class="w-full rounded-xl border border-[#E8E5DA] px-4 py-3 text-sm outline-none focus:border-[#52705E] focus:ring-1 focus:ring-[#52705E]"
                                >
                            </div>

                            <div>
                                <label for="recipient_address"
                                       class="mb-2 block text-sm font-semibold text-[#26372F]">
                                    Recipient delivery address
                                </label>

                                <textarea
                                    id="recipient_address"
                                    name="recipient_address"
                                    rows="3"
                                    placeholder="Enter the recipient's complete address..."
                                    class="w-full rounded-xl border border-[#E8E5DA] px-4 py-3 text-sm outline-none focus:border-[#52705E] focus:ring-1 focus:ring-[#52705E]"
                                >{{ old('recipient_address') }}</textarea>
                            </div>

                            <div>
                                <label for="gift_message"
                                       class="mb-2 block text-sm font-semibold text-[#26372F]">
                                    Personal gift message
                                </label>

                                <textarea
                                    id="gift_message"
                                    name="gift_message"
                                    rows="3"
                                    maxlength="200"
                                    placeholder="Write a little message..."
                                    class="w-full rounded-xl border border-[#E8E5DA] px-4 py-3 text-sm outline-none focus:border-[#52705E] focus:ring-1 focus:ring-[#52705E]"
                                >{{ old('gift_message') }}</textarea>

                                <p class="mt-2 text-xs text-[#849087]">
                                    Maximum 200 characters.
                                </p>
                            </div>

                        </div>

                    </section>

                </div>

                {{-- Right Column --}}
                <div class="lg:col-span-5">

                    <div class="sticky top-8 rounded-2xl border border-[#E8E5DA] bg-white p-6 shadow-sm sm:p-8">

                        <h2 class="font-serif text-2xl font-semibold text-[#173D30]">
                            Order summary
                        </h2>

                        <p class="mt-2 text-sm text-[#849087]">
                            {{ count($lines) }} {{ count($lines) === 1 ? 'item' : 'items' }} in your order
                        </p>

                        {{-- Items --}}
                        <div class="mt-6 space-y-5">

                            @foreach ($lines as $line)

                                <div class="flex gap-4">

                                    <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-[#F8F6EF]">

                                        @if ($line['image'])
                                            <img
                                                src="{{ asset('storage/' . $line['image']) }}"
                                                alt="{{ $line['name'] }}"
                                                class="h-full w-full object-cover"
                                            >
                                        @else
                                            <div class="flex h-full items-center justify-center text-2xl">
                                                🌿
                                            </div>
                                        @endif

                                    </div>

                                    <div class="min-w-0 flex-1">

                                        <h3 class="font-semibold text-[#26372F]">
                                            {{ $line['name'] }}
                                        </h3>

                                        <p class="mt-1 text-xs capitalize text-[#849087]">
                                            {{ $line['type'] }} · Quantity: {{ $line['quantity'] }}
                                        </p>

                                        <p class="mt-2 text-sm font-semibold text-[#173D30]">
                                            {{ number_format($line['line_total'], 2) }} MAD
                                        </p>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                        <div class="my-7 border-t border-dashed border-[#E8E5DA]"></div>

                        {{-- Promo Code --}}
                        <div>
                            <h3 class="mb-3 text-sm font-semibold text-[#26372F]">
                                Have a promo code?
                            </h3>

                            @if ($promoCode)

                                <div class="flex items-center justify-between rounded-xl border border-green-200 bg-green-50 p-4">

                                    <div>
                                        <p class="text-xs text-green-700">
                                            Applied successfully
                                        </p>

                                        <p class="mt-1 font-bold tracking-wider text-green-900">
                                            {{ $promoCode->code }}
                                        </p>
                                    </div>

                                    <button
                                        type="submit"
                                        form="remove-promo-form"
                                        class="text-xs font-semibold text-red-600 hover:text-red-800"
                                    >
                                        Remove
                                    </button>

                                </div>

                            @else

                                <div class="flex gap-2">

                                    <input
                                        type="text"
                                        name="promo_code"
                                        form="apply-promo-form"
                                        value="{{ old('promo_code') }}"
                                        placeholder="Enter promo code"
                                        class="min-w-0 flex-1 rounded-xl border border-[#E8E5DA] bg-[#F8F6EF] px-4 py-3 text-sm uppercase outline-none focus:border-[#52705E] focus:ring-1 focus:ring-[#52705E]"
                                    >

                                    <button
                                        type="submit"
                                        form="apply-promo-form"
                                        class="rounded-xl bg-[#173D30] px-5 py-3 text-sm font-semibold text-white hover:bg-[#245541]"
                                    >
                                        Apply
                                    </button>

                                </div>

                            @endif
                        </div>

                        {{-- Totals --}}
                        <div class="mt-7 space-y-4 text-sm">

                            <div class="flex justify-between text-[#718078]">
                                <span>Subtotal</span>

                                <span class="font-medium text-[#26372F]">
                                    {{ number_format($subtotal, 2) }} MAD
                                </span>
                            </div>

                            @if ($discount > 0)
                                <div class="flex justify-between text-green-700">
                                    <span>Discount</span>

                                    <span class="font-semibold">
                                        -{{ number_format($discount, 2) }} MAD
                                    </span>
                                </div>
                            @endif

                            <div class="flex justify-between text-[#718078]">
                                <span>Delivery fee</span>

                                <span class="font-medium text-[#26372F]">
                                    @if ($subtotal >= 500)
                                        <span class="font-semibold text-green-700">FREE</span>
                                    @elseif ($selectedZone)
                                        {{ number_format($deliveryFee, 2) }} MAD
                                    @else
                                        <span class="text-amber-700">Choose a shipping zone</span>
                                    @endif
                                </span>
                            </div>

                        </div>

                        <div class="my-6 border-t border-[#E8E5DA]"></div>

                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-[#26372F]">
                                Total
                            </span>

                            <span class="font-serif text-2xl font-bold text-[#173D30]">
                                {{ number_format($total, 2) }} MAD
                            </span>
                        </div>

                        <div class="mt-6 rounded-xl bg-[#F8F6EF] p-4">
                            <p class="text-xs leading-6 text-[#718078]">
                                <strong class="text-[#173D30]">Cash on delivery</strong>
                                is our preferred payment method.
                            </p>
                        </div>

                        {{-- Place Order --}}
                        <button
                            type="submit"
                            class="mt-6 w-full rounded-full bg-[#173D30] px-6 py-4 text-sm font-semibold text-white transition hover:bg-[#245541] focus:outline-none focus:ring-2 focus:ring-[#52705E] focus:ring-offset-2"
                        >
                            Place Order
                        </button>

                        <p class="mt-4 text-center text-xs text-[#849087]">
                            By placing your order, you confirm your delivery information.
                        </p>

                        <p class="mt-3 text-center text-xs text-[#849087]">
                            From the Rif… with love.
                        </p>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Gift Fields Toggle --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const giftCheckbox = document.getElementById('is_gift');

            const giftFields = document.getElementById('gift-fields');

            const recipientName = document.getElementById('recipient_name');
            const recipientPhone = document.getElementById('recipient_phone');
            const recipientAddress = document.getElementById('recipient_address');

            function toggleGiftFields() {
                const isGift = giftCheckbox.checked;

                giftFields.classList.toggle('hidden', !isGift);

                recipientName.required = isGift;
                recipientPhone.required = isGift;
                recipientAddress.required = isGift;

                recipientName.disabled = !isGift;
                recipientPhone.disabled = !isGift;
                recipientAddress.disabled = !isGift;

                if (!isGift) {
                    recipientName.value = '';
                    recipientPhone.value = '';
                    recipientAddress.value = '';
                }
            }

            if (giftCheckbox && giftFields) {
                toggleGiftFields();

                giftCheckbox.addEventListener('change', toggleGiftFields);
            }
        });
    </script>

</x-app-layout>
