<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">
            Order Details
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 py-8">

        @if (session('success'))
            <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('order'))
            <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-800">
                {{ $errors->first('order') }}
            </div>
        @endif

        <div class="mb-6 rounded-xl bg-white p-6 shadow-sm">
            <div class="flex flex-col justify-between gap-3 sm:flex-row">
                <div>
                    <h3 class="text-lg font-bold text-[#123B4A]">
                        {{ $order->reference }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                <span class="h-fit rounded-full bg-[#A8DCD3] px-4 py-2 text-sm font-semibold text-[#123B4A]">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <div class="mt-5 grid gap-4 border-t pt-5 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-gray-500">Cooperative</p>
                    <p class="font-semibold">{{ $order->cooperative->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Delivery address</p>
                    <p class="font-semibold">{{ $order->delivery_address }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Shipping zone</p>
                    <p class="font-semibold">{{ $order->shippingZone->name ?? '—' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Gift order</p>
                    <p class="font-semibold">{{ $order->is_gift ? 'Yes' : 'No' }}</p>
                </div>

                @if ($order->is_gift)
                    <div>
                        <p class="text-sm text-gray-500">Recipient</p>
                        <p class="font-semibold">{{ $order->recipient_name }}</p>
                    </div>

                    @if ($order->gift_message)
                        <div>
                            <p class="text-sm text-gray-500">Gift message</p>
                            <p class="font-semibold">{{ $order->gift_message }}</p>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h3 class="mb-4 text-lg font-bold text-[#123B4A]">
                Ordered items
            </h3>

            <div class="space-y-4">
                @foreach ($order->items as $item)
                    <div class="flex justify-between gap-4 border-b pb-4">
                        <div>
                            <p class="font-semibold">{{ $item->item_name }}</p>
                            <p class="text-sm text-gray-500">
                                Quantity: {{ $item->quantity }}
                            </p>
                        </div>

                        <p class="font-semibold">
                            {{ number_format((float) $item->unit_price * $item->quantity, 2) }} DH
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span>{{ number_format((float) $order->subtotal, 2) }} DH</span>
                </div>

                <div class="flex justify-between">
                    <span>Discount</span>
                    <span>-{{ number_format((float) $order->discount, 2) }} DH</span>
                </div>

                <div class="flex justify-between">
                    <span>Delivery fee</span>
                    <span>{{ number_format((float) $order->delivery_fee, 2) }} DH</span>
                </div>

                <div class="flex justify-between border-t pt-3 text-lg font-bold text-[#123B4A]">
                    <span>Total</span>
                    <span>{{ number_format((float) $order->total, 2) }} DH</span>
                </div>
            </div>

            @if ($order->status === 'pending')
                <form action="{{ route('orders.cancel', $order) }}"
                      method="POST"
                      class="mt-6"
                      onsubmit="return confirm('Are you sure you want to cancel this order?')">
                    @csrf

                    <button type="submit"
                            class="rounded-lg bg-red-600 px-5 py-3 font-semibold text-white hover:bg-red-700">
                        Cancel order
                    </button>
                </form>
            @endif

            <a href="{{ route('orders.index') }}"
               class="mt-5 inline-block text-sm font-semibold text-[#168C91] hover:underline">
                ← Back to my orders
            </a>
        </div>
    </div>
</x-app-layout>