
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">Order Details</h2>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 py-8">

        @if (session('success'))
            <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h3 class="text-lg font-bold text-[#123B4A]">
                {{ $order->reference }}
            </h3>

            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-gray-500">Customer</p>
                    <p class="font-semibold">{{ $order->user->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Phone</p>
                    <p class="font-semibold">{{ $order->user->phone }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Delivery address</p>
                    <p class="font-semibold">{{ $order->delivery_address }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <p class="font-semibold">{{ ucfirst($order->status) }}</p>
                </div>
            </div>

            <hr class="my-6">

            <h4 class="mb-4 font-bold">Order Items</h4>

            <div class="space-y-3">
                @foreach ($order->items as $item)
                    <div class="flex justify-between border-b pb-3">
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

            <div class="mt-5 flex justify-between text-lg font-bold text-[#123B4A]">
                <span>Total</span>
                <span>{{ number_format((float) $order->total, 2) }} DH</span>
            </div>

            @php
                $nextStatuses = [
                    'pending' => 'confirmed',
                    'confirmed' => 'preparing',
                    'preparing' => 'shipped',
                    'shipped' => 'delivered',
                ];
            @endphp

            @if (isset($nextStatuses[$order->status]))
                <form method="POST"
                      action="{{ route('cooperative.orders.updateStatus', $order) }}"
                      class="mt-7">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="rounded-lg bg-[#168C91] px-5 py-3 font-semibold text-white hover:bg-[#123B4A]">
                        Mark as {{ ucfirst($nextStatuses[$order->status]) }}
                    </button>
                </form>
            @else
                <p class="mt-6 text-sm text-gray-500">
                    This order has reached its final status.
                </p>
            @endif

            <a href="{{ route('cooperative.orders.index') }}"
               class="mt-6 inline-block text-sm font-semibold text-[#168C91] hover:underline">
                ← Back to orders
            </a>
        </div>
    </div>
</x-app-layout>
