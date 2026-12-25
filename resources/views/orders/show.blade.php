<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-[#123B4A]">
            Order Details
        </h2>
    </x-slot>

    <div class="min-h-screen bg-[#F5F0E6] px-4 py-10 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl">

            {{-- Success message --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-[#A8DCD3] bg-white p-4 text-sm font-medium text-[#123B4A]">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-bold">Please check the following:</p>

                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Order information --}}
            <section class="mb-6 overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm">

                <div class="flex flex-col justify-between gap-4 bg-[#123B4A] p-6 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#A8DCD3]">
                            Order reference
                        </p>

                        <h3 class="mt-2 text-xl font-bold text-white">
                            {{ $order->reference }}
                        </h3>

                        <p class="mt-1 text-sm text-white/70">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center rounded-full bg-[#A8DCD3] px-4 py-2 text-sm font-bold capitalize text-[#123B4A]">
                        {{ $order->status }}
                    </span>
                </div>

                <div class="grid gap-6 p-6 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#68797B]">
                            Cooperative
                        </p>

                        <p class="mt-2 font-semibold text-[#263B40]">
                            {{ $order->cooperative->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#68797B]">
                            Delivery address
                        </p>

                        <p class="mt-2 font-semibold text-[#263B40]">
                            {{ $order->delivery_address }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#68797B]">
                            Shipping zone
                        </p>

                        <p class="mt-2 font-semibold text-[#263B40]">
                            {{ $order->shippingZone->name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#68797B]">
                            Gift order
                        </p>

                        <p class="mt-2 font-semibold text-[#263B40]">
                            {{ $order->is_gift ? 'Yes' : 'No' }}
                        </p>
                    </div>

                    @if ($order->is_gift)
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#68797B]">
                                Recipient
                            </p>

                            <p class="mt-2 font-semibold text-[#263B40]">
                                {{ $order->recipient_name }}
                            </p>
                        </div>

                        @if ($order->gift_message)
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#68797B]">
                                    Gift message
                                </p>

                                <p class="mt-2 font-semibold text-[#263B40]">
                                    {{ $order->gift_message }}
                                </p>
                            </div>
                        @endif
                    @endif

                </div>
            </section>

            {{-- Ordered items --}}
            <section class="overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm">

                <div class="border-b border-[#E2E9E6] p-6">
                    <h3 class="text-lg font-bold text-[#123B4A]">
                        Ordered Items
                    </h3>

                    <p class="mt-1 text-sm text-[#68797B]">
                        Review the items included in your order.
                    </p>
                </div>

                <div class="space-y-6 p-6">

                    @foreach ($order->items as $item)

                        @php
                            $existingReview = \App\Models\Review::query()
                                ->where('user_id', auth()->id())
                                ->where('order_id', $order->id)
                                ->when(
                                    $item->product_id,
                                    fn ($query) => $query
                                        ->where('product_id', $item->product_id)
                                        ->whereNull('basket_id')
                                )
                                ->when(
                                    $item->basket_id,
                                    fn ($query) => $query
                                        ->where('basket_id', $item->basket_id)
                                        ->whereNull('product_id')
                                )
                                ->first();
                        @endphp

                        <article class="rounded-xl border border-[#E2E9E6] p-5">

                            {{-- Item information --}}
                            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                                <div>
                                    <h4 class="font-bold text-[#123B4A]">
                                        {{ $item->item_name }}
                                    </h4>

                                    <p class="mt-1 text-sm text-[#68797B]">
                                        Quantity: {{ $item->quantity }}
                                    </p>
                                </div>

                                <p class="font-bold text-[#123B4A]">
                                    {{ number_format((float) $item->unit_price * $item->quantity, 2) }}
                                    DH
                                </p>

                            </div>

                            {{-- Review section --}}
                            @if ($order->status === 'delivered')

                                <div class="mt-5 border-t border-[#E2E9E6] pt-5">

                                    @if ($existingReview)

                                        {{-- Existing review --}}
                                        <div class="rounded-xl bg-[#F5F0E6] p-4">

                                            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">

                                                <p class="font-bold text-[#123B4A]">
                                                    Your review
                                                </p>

                                                <div class="flex items-center gap-1 text-[#D6A84F]">
                                                    @for ($star = 1; $star <= 5; $star++)
                                                        <span class="{{ $star <= $existingReview->rating ? '' : 'text-gray-300' }}">
                                                            ★
                                                        </span>
                                                    @endfor

                                                    <span class="ml-2 text-sm font-semibold text-[#263B40]">
                                                        {{ $existingReview->rating }}/5
                                                    </span>
                                                </div>

                                            </div>

                                            @if ($existingReview->comment)
                                                <p class="mt-3 text-sm leading-6 text-[#68797B]">
                                                    {{ $existingReview->comment }}
                                                </p>
                                            @endif

                                            <p class="mt-3 text-xs text-[#68797B]">
                                                You have already reviewed this item.
                                            </p>

                                        </div>

                                    @else

                                        {{-- New review form --}}
                                        <div>
                                            <h5 class="font-bold text-[#123B4A]">
                                                Share your experience
                                            </h5>

                                            <p class="mt-1 text-sm text-[#68797B]">
                                                How would you rate this item?
                                            </p>

                                            <form
                                                action="{{ route('orders.reviews.store', $order) }}"
                                                method="POST"
                                                class="mt-4 space-y-4"
                                            >
                                                @csrf

                                                <input
                                                    type="hidden"
                                                    name="order_item_id"
                                                    value="{{ $item->id }}"
                                                >

                                                <div>
                                                    <label
                                                        for="rating-{{ $item->id }}"
                                                        class="mb-2 block text-sm font-semibold text-[#263B40]"
                                                    >
                                                        Rating
                                                    </label>

                                                    <select
                                                        id="rating-{{ $item->id }}"
                                                        name="rating"
                                                        required
                                                        class="w-full rounded-xl border border-[#E2E9E6] bg-white px-4 py-3 text-sm text-[#263B40] focus:border-[#168C91] focus:ring-[#168C91]"
                                                    >
                                                        <option value="">Select a rating</option>
                                                        <option value="5">★★★★★ - Excellent</option>
                                                        <option value="4">★★★★ - Very good</option>
                                                        <option value="3">★★★ - Good</option>
                                                        <option value="2">★★ - Fair</option>
                                                        <option value="1">★ - Poor</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label
                                                        for="comment-{{ $item->id }}"
                                                        class="mb-2 block text-sm font-semibold text-[#263B40]"
                                                    >
                                                        Your comment
                                                        <span class="font-normal text-[#68797B]">
                                                            (Optional)
                                                        </span>
                                                    </label>

                                                    <textarea
                                                        id="comment-{{ $item->id }}"
                                                        name="comment"
                                                        rows="3"
                                                        maxlength="2000"
                                                        placeholder="Share your thoughts about this item..."
                                                        class="w-full rounded-xl border border-[#E2E9E6] bg-white px-4 py-3 text-sm text-[#263B40] placeholder:text-[#68797B] focus:border-[#168C91] focus:ring-[#168C91]"
                                                    ></textarea>
                                                </div>

                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center rounded-xl bg-[#168C91] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#123B4A]"
                                                >
                                                    Submit Review
                                                </button>

                                            </form>
                                        </div>

                                    @endif

                                </div>

                            @elseif ($order->status !== 'cancelled')

                                <div class="mt-5 border-t border-[#E2E9E6] pt-4">
                                    <p class="text-sm text-[#68797B]">
                                        You can review this item once your order has been delivered.
                                    </p>
                                </div>

                            @endif

                        </article>

                    @endforeach

                </div>

                {{-- Order totals --}}
                <div class="border-t border-[#E2E9E6] bg-[#F5F0E6]/60 p-6">

                    <h4 class="mb-4 font-bold text-[#123B4A]">
                        Order Summary
                    </h4>

                    <div class="space-y-3 text-sm text-[#68797B]">

                        <div class="flex justify-between">
                            <span>Subtotal</span>

                            <span class="font-semibold text-[#263B40]">
                                {{ number_format((float) $order->subtotal, 2) }} DH
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Discount</span>

                            <span class="font-semibold text-[#263B40]">
                                -{{ number_format((float) $order->discount, 2) }} DH
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Delivery fee</span>

                            <span class="font-semibold text-[#263B40]">
                                {{ number_format((float) $order->delivery_fee, 2) }} DH
                            </span>
                        </div>

                        <div class="flex justify-between border-t border-[#E2E9E6] pt-4 text-lg font-bold text-[#123B4A]">
                            <span>Total</span>

                            <span>
                                {{ number_format((float) $order->total, 2) }} DH
                            </span>
                        </div>

                    </div>

                    {{-- Cancel order --}}
                    @if ($order->status === 'pending')
                        <form
                            action="{{ route('orders.cancel', $order) }}"
                            method="POST"
                            class="mt-6"
                            onsubmit="return confirm('Are you sure you want to cancel this order?')"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700"
                            >
                                Cancel Order
                            </button>
                        </form>
                    @endif

                    {{-- Back --}}
                    <a
                        href="{{ route('orders.index') }}"
                        class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-[#168C91] transition hover:text-[#123B4A]"
                    >
                        <span>←</span>
                        Back to My Orders
                    </a>

                </div>

            </section>

        </div>
    </div>
</x-app-layout>