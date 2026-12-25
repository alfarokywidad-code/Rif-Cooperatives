
<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6] px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">

            {{-- Page Header --}}
            <div class="mb-8">
                <a href="{{ route('cart.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-bold text-[#123B4A] transition hover:text-[#168C91]">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M19 12H5m7 7-7-7 7-7"/>
                    </svg>
                    Back to cart
                </a>

                <div class="mt-6">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#66834D]">
                        Almost there
                    </p>

                    <h1 class="mt-2 font-display text-4xl font-bold text-[#123B4A] sm:text-5xl">
                        Checkout
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm font-medium leading-6 text-[#68797B]">
                        Complete your delivery details and review your order.
                    </p>
                </div>
            </div>

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-[#A8DCD3] bg-white px-5 py-4 text-sm font-semibold text-[#123B4A]">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-[#D77B61]/50 bg-[#D77B61]/10 px-5 py-4"
                     role="alert">
                    <p class="mb-2 text-sm font-bold text-[#8D4432]">
                        Please check the following:
                    </p>

                    <ul class="list-inside list-disc space-y-1 text-sm font-medium text-[#754536]">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($promoError)
                <div class="mb-6 rounded-xl border border-[#D6B98C] bg-white px-5 py-4 text-sm font-semibold text-[#123B4A]">
                    {{ $promoError }}
                </div>
            @endif

            {{-- Promo Forms --}}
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
                  class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
                @csrf

                {{-- Left Column --}}
                <div class="space-y-6 lg:col-span-7">

                    {{-- Delivery Information --}}
                    <section class="overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm">

                        <div class="border-b border-[#E2E9E6] px-6 py-6 sm:px-8">
                            <div class="flex items-start gap-4">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF3F0] text-[#168C91]">
                                    <svg viewBox="0 0 24 24" class="h-5 w-5"
                                         fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M3 10.5 12 3l9 7.5M5 9v11h14V9M9 20v-6h6v6"/>
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#66834D]">
                                        Step 01
                                    </p>

                                    <h2 class="mt-1 font-display text-2xl font-bold text-[#123B4A]">
                                        Delivery information
                                    </h2>

                                    <p class="mt-1 text-sm font-medium leading-6 text-[#68797B]">
                                        Tell us where your order should be delivered.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-5 p-6 sm:p-8">

                            {{-- Customer Name --}}
                            <div>
                                <label for="customer_name" class="rif-label font-bold text-[#263B40]">
                                    Full name
                                </label>

                                <input
                                    id="customer_name"
                                    type="text"
                                    value="{{ auth()->user()->name }}"
                                    disabled
                                    class="rif-input mt-2 border-[#E2E9E6] bg-[#F8F7F2] font-semibold text-[#68797B]"
                                >
                            </div>

                            {{-- Phone --}}
                            <div>
                                <label for="phone" class="rif-label font-bold text-[#263B40]">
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
                                    class="rif-input mt-2 border-[#E2E9E6] font-medium text-[#263B40] focus:border-[#168C91] focus:ring-[#168C91]"
                                >

                                @error('phone')
                                    <p class="mt-1 text-xs font-semibold text-[#B4533C]">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div>
                                <label for="email" class="rif-label font-bold text-[#263B40]">
                                    Email address
                                </label>

                                <input
                                    id="email"
                                    type="email"
                                    value="{{ auth()->user()->email }}"
                                    disabled
                                    class="rif-input mt-2 border-[#E2E9E6] bg-[#F8F7F2] font-semibold text-[#68797B]"
                                >
                            </div>

                            {{-- Delivery Address --}}
                            <div>
                                <label for="delivery_address" class="rif-label font-bold text-[#263B40]">
                                    Your delivery address
                                </label>

                                <textarea
                                    id="delivery_address"
                                    name="delivery_address"
                                    rows="3"
                                    required
                                    placeholder="Street, neighbourhood, city..."
                                    class="rif-input mt-2 border-[#E2E9E6] font-medium text-[#263B40] focus:border-[#168C91] focus:ring-[#168C91]"
                                >{{ old('delivery_address', auth()->user()->address) }}</textarea>

                                <p class="mt-2 text-xs font-medium text-[#68797B]">
                                    If this is a gift, you will enter the recipient's address below.
                                </p>

                                @error('delivery_address')
                                    <p class="mt-1 text-xs font-semibold text-[#B4533C]">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Shipping Zone --}}
                            <div>
                                <label for="shipping_zone_id" class="rif-label font-bold text-[#263B40]">
                                    Shipping zone
                                </label>

                                <select
                                    id="shipping_zone_id"
                                    name="shipping_zone_id"
                                    required
                                    class="rif-input mt-2 border-[#E2E9E6] font-semibold text-[#263B40] focus:border-[#168C91] focus:ring-[#168C91]"
                                >
                                    <option value="">Choose your shipping zone</option>

                                    @foreach ($shippingZones as $zone)
                                        <option
                                            value="{{ $zone->id }}"
                                            data-fee="{{ $zone->delivery_fee }}"
                                            @selected((string) old('shipping_zone_id', $selectedZone?->id) === (string) $zone->id)
                                        >
                                            {{ $zone->name }} — {{ number_format($zone->delivery_fee, 2) }} MAD
                                        </option>
                                    @endforeach
                                </select>

                                @if ($shippingZones->isEmpty())
                                    <p class="mt-2 text-sm font-semibold text-[#B4533C]">
                                        No shipping zones are available yet.
                                    </p>
                                @endif

                                @error('shipping_zone_id')
                                    <p class="mt-1 text-xs font-semibold text-[#B4533C]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>

                    {{-- Gift Option --}}
                    <section class="overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm">

                        <div class="p-6 sm:p-8">
                            <div class="flex items-start gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#EAF3F0] text-[#168C91]">
                                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none"
                                         stroke="currentColor" stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M20 12v9H4v-9m-2-5h20v5H2V7Zm10 0v14m0-14H8.5a2.5 2.5 0 1 1 2.5-2.5V7Zm0 0h3.5a2.5 2.5 0 1 0-2.5-2.5"/>
                                    </svg>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#66834D]">
                                        A gift from the Rif
                                    </p>

                                    <h2 class="mt-1 font-display text-2xl font-bold text-[#123B4A]">
                                        Sending a gift?
                                    </h2>

                                    <p class="mt-2 text-sm font-medium leading-6 text-[#68797B]">
                                        Send your order directly to someone special.
                                    </p>

                                    <label class="mt-5 flex cursor-pointer items-center gap-3">
                                        <input
                                            type="checkbox"
                                            id="is_gift"
                                            name="is_gift"
                                            value="1"
                                            @checked(old('is_gift'))
                                            class="h-5 w-5 rounded border-[#A8DCD3] text-[#168C91] focus:ring-[#168C91]"
                                        >

                                        <span class="text-sm font-bold text-[#263B40]">
                                            This order is a gift
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Recipient Details --}}
                        <div id="gift-fields"
                             class="{{ old('is_gift') ? '' : 'hidden' }} space-y-5 border-t border-[#E2E9E6] bg-[#FAFBF9] p-6 sm:p-8">

                            <div class="border-b border-[#E2E9E6] pb-4">
                                <h3 class="font-display text-xl font-bold text-[#123B4A]">
                                    Recipient details
                                </h3>

                                <p class="mt-1 text-sm font-medium text-[#68797B]">
                                    These details will be used for the gift delivery.
                                </p>
                            </div>

                            <div>
                                <label for="recipient_name" class="rif-label font-bold text-[#263B40]">
                                    Recipient full name
                                </label>

                                <input
                                    id="recipient_name"
                                    type="text"
                                    name="recipient_name"
                                    value="{{ old('recipient_name') }}"
                                    placeholder="Recipient's name"
                                    maxlength="255"
                                    class="rif-input mt-2 border-[#E2E9E6] font-medium focus:border-[#168C91] focus:ring-[#168C91]"
                                >

                                @error('recipient_name')
                                    <p class="mt-1 text-xs font-semibold text-[#B4533C]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="recipient_phone" class="rif-label font-bold text-[#263B40]">
                                    Recipient phone number
                                </label>

                                <input
                                    id="recipient_phone"
                                    type="text"
                                    name="recipient_phone"
                                    value="{{ old('recipient_phone') }}"
                                    placeholder="+212 6..."
                                    maxlength="30"
                                    class="rif-input mt-2 border-[#E2E9E6] font-medium focus:border-[#168C91] focus:ring-[#168C91]"
                                >

                                @error('recipient_phone')
                                    <p class="mt-1 text-xs font-semibold text-[#B4533C]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="recipient_address" class="rif-label font-bold text-[#263B40]">
                                    Recipient delivery address
                                </label>

                                <textarea
                                    id="recipient_address"
                                    name="recipient_address"
                                    rows="3"
                                    placeholder="Street, neighbourhood, city..."
                                    class="rif-input mt-2 border-[#E2E9E6] font-medium focus:border-[#168C91] focus:ring-[#168C91]"
                                >{{ old('recipient_address') }}</textarea>

                                @error('recipient_address')
                                    <p class="mt-1 text-xs font-semibold text-[#B4533C]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="gift_message" class="rif-label font-bold text-[#263B40]">
                                    Gift message
                                    <span class="font-medium text-[#68797B]">(optional)</span>
                                </label>

                                <textarea
                                    id="gift_message"
                                    name="gift_message"
                                    rows="3"
                                    maxlength="200"
                                    placeholder="Write a personal message..."
                                    class="rif-input mt-2 border-[#E2E9E6] font-medium focus:border-[#168C91] focus:ring-[#168C91]"
                                >{{ old('gift_message') }}</textarea>

                                <p class="mt-2 text-xs font-medium text-[#68797B]">
                                    Maximum 200 characters.
                                </p>

                                @error('gift_message')
                                    <p class="mt-1 text-xs font-semibold text-[#B4533C]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>
                </div>

                {{-- Right Column --}}
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm lg:sticky lg:top-6">

                        {{-- Summary Header --}}
                        <div class="border-b border-[#E2E9E6] px-6 py-6 sm:px-7">
                            <div class="flex items-start gap-4">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF3F0] text-[#168C91]">
                                    <svg viewBox="0 0 24 24" class="h-5 w-5"
                                         fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M5 4h14v17l-7-4-7 4V4Z"/>
                                        <path stroke-linecap="round" d="M9 9h6m-6 4h6"/>
                                    </svg>
                                </div>

                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#66834D]">
                                        Your order
                                    </p>

                                    <h2 class="mt-1 font-display text-2xl font-bold text-[#123B4A]">
                                        Order summary
                                    </h2>

                                    <p class="mt-1 text-sm font-medium text-[#68797B]">
                                        {{ count($lines) }} {{ count($lines) === 1 ? 'item' : 'items' }} in your order
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 sm:p-7">

                            {{-- Order Items --}}
                            <div class="space-y-5">
                                @foreach ($lines as $line)
                                    <div class="flex gap-4">
                                        <div class="h-20 w-20 shrink-0 overflow-hidden rounded-xl border border-[#E2E9E6] bg-[#F8F7F2]">
                                            @if (!empty($line['image']))
                                                <img
                                                    src="{{ asset('storage/' . $line['image']) }}"
                                                    alt="{{ $line['name'] }}"
                                                    class="h-full w-full object-cover"
                                                >
                                            @else
                                                <div class="flex h-full items-center justify-center text-[#168C91]">
                                                    <svg viewBox="0 0 24 24" class="h-8 w-8"
                                                         fill="none" stroke="currentColor" stroke-width="1.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 2-1.6L21 8H6"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h3 class="text-sm font-bold text-[#123B4A]">
                                                {{ $line['name'] }}
                                            </h3>

                                            <p class="mt-1 text-xs font-medium text-[#68797B]">
                                                {{ $line['type'] === 'basket' ? 'Gift basket' : 'Product' }}
                                                · Qty: {{ $line['quantity'] }}
                                            </p>

                                            <p class="mt-2 text-sm font-bold text-[#123B4A]">
                                                {{ number_format($line['line_total'], 2) }} MAD
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="my-6 border-t border-[#E2E9E6]"></div>

                            {{-- Promo Code --}}
                            <div>
                                <label for="promo_code" class="rif-label font-bold text-[#263B40]">
                                    Promo code
                                </label>

                                @if ($promoCode)
                                    <div class="mt-2 flex items-center justify-between rounded-xl border border-[#A8DCD3] bg-[#F2F8F5] p-3">
                                        <div>
                                            <p class="text-xs font-semibold text-[#68797B]">Applied code</p>
                                            <p class="mt-1 font-bold text-[#123B4A]">
                                                {{ $promoCode->code }}
                                            </p>
                                        </div>

                                        <button
                                            type="submit"
                                            form="remove-promo-form"
                                            class="text-sm font-bold text-[#B4533C] transition hover:text-[#123B4A]"
                                        >
                                            Remove
                                        </button>
                                    </div>
                                @else
                                    <div class="mt-2 flex gap-2">
                                        <input
                                            id="promo_code"
                                            type="text"
                                            name="promo_code"
                                            form="apply-promo-form"
                                            value="{{ old('promo_code') }}"
                                            placeholder="Enter code"
                                            class="rif-input min-w-0 flex-1 border-[#E2E9E6] font-semibold uppercase focus:border-[#168C91] focus:ring-[#168C91]"
                                        >

                                        <button
                                            type="submit"
                                            form="apply-promo-form"
                                            class="rif-btn-primary shrink-0 px-5 py-2 text-sm"
                                        >
                                            Apply
                                        </button>
                                    </div>
                                @endif
                            </div>

                            {{-- Price Breakdown --}}
                            <div class="mt-7 space-y-4 text-sm">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-[#68797B]">Subtotal</span>
                                    <span class="font-bold text-[#263B40]">
                                        {{ number_format($subtotal, 2) }} MAD
                                    </span>
                                </div>

                                @if ($discount > 0)
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-[#66834D]">Discount</span>
                                        <span class="font-bold text-[#66834D]">
                                            -{{ number_format($discount, 2) }} MAD
                                        </span>
                                    </div>
                                @endif

                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-[#68797B]">Delivery fee</span>

                                    <span id="delivery-fee-display" class="font-bold text-[#263B40]">
                                        @if ($subtotal >= 500)
                                            <span class="font-bold text-[#66834D]">FREE</span>
                                        @elseif ($selectedZone)
                                            {{ number_format($deliveryFee, 2) }} MAD
                                        @else
                                            Choose a zone
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <div class="my-6 border-t border-[#E2E9E6]"></div>

                            {{-- Total --}}
                            <div class="rounded-2xl bg-[#123B4A] p-5">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-base font-bold text-white">
                                            Total
                                        </p>
                                        <p class="mt-1 text-xs font-medium text-[#A8DCD3]">
                                            Including delivery
                                        </p>
                                    </div>

                                    <span id="checkout-total"
                                          class="font-display text-2xl font-bold text-white"
                                          data-subtotal="{{ $subtotal }}"
                                          data-discount="{{ $discount }}">
                                        {{ number_format($total, 2) }} MAD
                                    </span>
                                </div>
                            </div>

                            {{-- Payment Information --}}
                            <div class="mt-5 rounded-xl border border-[#E2E9E6] bg-[#F8F7F2] p-4">
                                <div class="flex items-center gap-2">
                                    <svg viewBox="0 0 24 24" class="h-5 w-5 text-[#168C91]"
                                         fill="none" stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                                        <path stroke-linecap="round" d="M3 10h18"/>
                                    </svg>

                                    <p class="text-sm font-bold text-[#123B4A]">
                                        Cash on delivery
                                    </p>
                                </div>

                                <p class="mt-2 text-xs font-medium leading-5 text-[#68797B]">
                                    Pay when your order reaches you or your gift recipient.
                                </p>
                            </div>

                            {{-- Submit --}}
                            <button
                                type="submit"
                                class="rif-btn-primary mt-6 flex min-h-13 w-full items-center justify-center gap-2"
                            >
                                Confirm Order

                                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none"
                                     stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M5 12h14m-6-6 6 6-6 6"/>
                                </svg>
                            </button>

                            <p class="mt-5 text-center text-xs font-semibold text-[#68797B]">
                                From the Rif… with
                                <span class="font-bold text-[#66834D]">love.</span>
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Gift Fields and Delivery Calculation --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const giftCheckbox = document.getElementById('is_gift');
            const giftFields = document.getElementById('gift-fields');

            const deliveryAddress = document.getElementById('delivery_address');

            const recipientName = document.getElementById('recipient_name');
            const recipientPhone = document.getElementById('recipient_phone');
            const recipientAddress = document.getElementById('recipient_address');

            // Toggle normal delivery and recipient fields.
            function toggleGiftFields() {
                if (!giftCheckbox || !giftFields) return;

                const isGift = giftCheckbox.checked;

                giftFields.classList.toggle('hidden', !isGift);

                if (deliveryAddress) {
                    deliveryAddress.required = !isGift;
                    deliveryAddress.disabled = isGift;
                }

                [recipientName, recipientPhone, recipientAddress].forEach(function (field) {
                    if (!field) return;

                    field.required = isGift;
                    field.disabled = !isGift;
                });
            }

            if (giftCheckbox && giftFields) {
                toggleGiftFields();
                giftCheckbox.addEventListener('change', toggleGiftFields);
            }

            // Update delivery fee and total when the zone changes.
            const zoneSelect = document.getElementById('shipping_zone_id');
            const deliveryDisplay = document.getElementById('delivery-fee-display');
            const totalDisplay = document.getElementById('checkout-total');

            if (zoneSelect && deliveryDisplay && totalDisplay) {
                const subtotal = Number(totalDisplay.dataset.subtotal);
                const discount = Number(totalDisplay.dataset.discount);

                function updateCheckoutTotal() {
                    const selectedOption = zoneSelect.options[zoneSelect.selectedIndex];

                    let fee = 0;
                    let feeText = 'Choose a zone';

                    if (subtotal >= 500) {
                        feeText = 'FREE';
                    } else if (
                        selectedOption &&
                        selectedOption.value !== '' &&
                        selectedOption.dataset.fee !== undefined
                    ) {
                        fee = Number(selectedOption.dataset.fee);
                        feeText = fee.toFixed(2) + ' MAD';
                    }

                    const total = subtotal - discount + fee;

                    deliveryDisplay.textContent = feeText;
                    totalDisplay.textContent = total.toFixed(2) + ' MAD';
                }

                zoneSelect.addEventListener('change', updateCheckoutTotal);
            }
        });
    </script>
</x-app-layout>
