
<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6]">
        <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">

            @php
                $statusStyles = [
                    'pending' => 'bg-[#FFF3D6] text-[#936B20]',
                    'confirmed' => 'bg-[#DCEAF7] text-[#315F91]',
                    'preparing' => 'bg-[#EDE5F7] text-[#70519A]',
                    'shipped' => 'bg-[#DDF0F2] text-[#28727A]',
                    'delivered' => 'bg-[#DDF1E5] text-[#39764F]',
                    'cancelled' => 'bg-[#FCE5E1] text-[#AD5145]',
                ];

                $status = strtolower($order->status);

                $nextStatuses = [
                    'pending' => 'confirmed',
                    'confirmed' => 'preparing',
                    'preparing' => 'shipped',
                    'shipped' => 'delivered',
                ];

                $nextStatus = $nextStatuses[$status] ?? null;
            @endphp

            {{-- Page Header --}}
            <section class="relative mb-8 overflow-hidden rounded-[28px] bg-[#123B4A] px-6 py-8 shadow-lg sm:px-9">
                <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border-[35px] border-white/5"></div>
                <div class="pointer-events-none absolute -bottom-24 right-36 h-48 w-48 rounded-full bg-[#168C91]/20 blur-2xl"></div>

                <div class="relative">
                    <a href="{{ route('cooperative.orders.index') }}"
                       class="inline-flex items-center gap-2 text-sm font-medium text-[#A8DCD3] transition hover:text-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to orders
                    </a>

                    <div class="mt-6 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#A8DCD3]">
                                Order management
                            </p>

                            <h1 class="mt-3 font-serif text-3xl font-bold text-white sm:text-4xl">
                                Order Details
                            </h1>

                            <p class="mt-2 text-sm text-white/70">
                                Reference: {{ $order->reference }}
                            </p>
                        </div>

                        <span class="inline-flex w-fit rounded-full px-4 py-2 text-sm font-bold {{ $statusStyles[$status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
            </section>

            {{-- Feedback --}}
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-[#A8DCD3] bg-white p-4 shadow-sm">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#A8DCD3]/40 text-[#168C91]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-[#123B4A]">Success</p>
                        <p class="mt-1 text-sm text-[#68797B]">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-[#D77B61]/30 bg-white p-4 shadow-sm">
                    <p class="font-semibold text-[#AD5145]">Something went wrong</p>
                    <p class="mt-1 text-sm text-[#68797B]">{{ $errors->first() }}</p>
                </div>
            @endif

            {{-- Main Information --}}
            <div class="grid gap-6 lg:grid-cols-3">

                {{-- Left Column --}}
                <div class="space-y-6 lg:col-span-2">

                    {{-- Customer Information --}}
                    <section class="overflow-hidden rounded-[22px] border border-[#E2E9E6] bg-white shadow-sm">
                        <div class="border-b border-[#E2E9E6] px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#A8DCD3]/30 text-[#168C91]">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0zm2 4a4 4 0 014 4v2"/>
                                    </svg>
                                </div>

                                <div>
                                    <h2 class="font-bold text-[#123B4A]">Customer Information</h2>
                                    <p class="text-xs text-[#68797B]">Customer and delivery details</p>
                                </div>
                            </div>
                        </div>

                        <div class="grid gap-6 p-6 sm:grid-cols-2">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#68797B]">
                                    Customer name
                                </p>
                                <p class="mt-2 font-semibold text-[#123B4A]">
                                    {{ $order->user->name ?? 'Not available' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#68797B]">
                                    Phone number
                                </p>
                                <p class="mt-2 font-semibold text-[#123B4A]">
                                    {{ $order->user->phone ?? 'Not provided' }}
                                </p>
                            </div>

                            <div class="sm:col-span-2">
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#68797B]">
                                    Delivery address
                                </p>
                                <p class="mt-2 leading-6 text-[#263B40]">
                                    {{ $order->delivery_address ?: 'No delivery address provided.' }}
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- Order Items --}}
                    <section class="overflow-hidden rounded-[22px] border border-[#E2E9E6] bg-white shadow-sm">
                        <div class="flex items-center justify-between border-b border-[#E2E9E6] px-6 py-5">
                            <div>
                                <h2 class="font-bold text-[#123B4A]">Order Items</h2>
                                <p class="mt-1 text-xs text-[#68797B]">
                                    Products included in this order
                                </p>
                            </div>

                            <span class="rounded-full bg-[#F5F0E6] px-3 py-1 text-xs font-bold text-[#123B4A]">
                                {{ $order->items->count() }} items
                            </span>
                        </div>

                        <div class="divide-y divide-[#E2E9E6] px-6">
                            @forelse ($order->items as $item)
                                <div class="flex flex-col justify-between gap-3 py-5 sm:flex-row sm:items-center">
                                    <div>
                                        <h3 class="font-semibold text-[#123B4A]">
                                            {{ $item->item_name }}
                                        </h3>

                                        <p class="mt-1 text-sm text-[#68797B]">
                                            Quantity: {{ $item->quantity }}
                                        </p>

                                        <p class="mt-1 text-xs text-[#68797B]">
                                            Unit price:
                                            {{ number_format((float) $item->unit_price, 2) }} DH
                                        </p>
                                    </div>

                                    <p class="font-bold text-[#123B4A]">
                                        {{ number_format((float) $item->unit_price * $item->quantity, 2) }}
                                        <span class="text-sm font-semibold text-[#168C91]">DH</span>
                                    </p>
                                </div>
                            @empty
                                <p class="py-8 text-center text-sm text-[#68797B]">
                                    No items found for this order.
                                </p>
                            @endforelse
                        </div>

                        <div class="border-t border-[#E2E9E6] bg-[#F9FAF8] px-6 py-5">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-[#123B4A]">Order Total</span>

                                <span class="text-2xl font-bold text-[#123B4A]">
                                    {{ number_format((float) $order->total, 2) }}
                                    <span class="text-base text-[#168C91]">DH</span>
                                </span>
                            </div>
                        </div>
                    </section>
                </div>

                {{-- Right Column --}}
                <aside class="space-y-6">

                    {{-- Order Summary --}}
                    <section class="rounded-[22px] border border-[#E2E9E6] bg-white p-6 shadow-sm">
                        <h2 class="font-bold text-[#123B4A]">Order Summary</h2>

                        <div class="mt-5 space-y-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#68797B]">
                                    Order reference
                                </p>
                                <p class="mt-1 break-all font-semibold text-[#123B4A]">
                                    {{ $order->reference }}
                                </p>
                            </div>

                            <div class="border-t border-[#E2E9E6] pt-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#68797B]">
                                    Order date
                                </p>
                                <p class="mt-1 font-semibold text-[#123B4A]">
                                    {{ $order->created_at->format('d/m/Y') }}
                                </p>
                            </div>

                            <div class="border-t border-[#E2E9E6] pt-4">
                                <p class="text-xs font-semibold uppercase tracking-wider text-[#68797B]">
                                    Current status
                                </p>
                                <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusStyles[$status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                    </section>

                    {{-- Update Order Status --}}
                    <section class="rounded-[22px] border border-[#E2E9E6] bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#168C91]/10 text-[#168C91]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 12h4l3 8 4-16 3 8h2"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="font-bold text-[#123B4A]">Order Progress</h2>
                                <p class="text-xs text-[#68797B]">Update order status</p>
                            </div>
                        </div>

                        @if ($nextStatus)
                            <div class="mt-5 rounded-xl bg-[#F5F0E6] p-4">
                                <p class="text-sm leading-6 text-[#68797B]">
                                    The next step is to mark this order as
                                    <strong class="text-[#123B4A]">{{ ucfirst($nextStatus) }}</strong>.
                                </p>
                            </div>

                            <form method="POST"
                                  action="{{ route('cooperative.orders.updateStatus', $order) }}"
                                  class="mt-5">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#168C91] px-5 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#123B4A] focus:outline-none focus:ring-2 focus:ring-[#168C91] focus:ring-offset-2">
                                    Mark as {{ ucfirst($nextStatus) }}

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7-7 7"/>
                                    </svg>
                                </button>
                            </form>

                            <p class="mt-3 text-center text-xs leading-5 text-[#68797B]">
                                Make sure the order is ready before advancing its status.
                            </p>
                        @elseif ($status === 'delivered')
                            <div class="mt-5 rounded-xl bg-[#DDF1E5] p-4">
                                <p class="font-semibold text-[#39764F]">
                                    Order successfully delivered
                                </p>
                                <p class="mt-1 text-sm leading-5 text-[#39764F]">
                                    This order has completed its delivery process.
                                </p>
                            </div>
                        @elseif ($status === 'cancelled')
                            <div class="mt-5 rounded-xl bg-[#FCE5E1] p-4">
                                <p class="font-semibold text-[#AD5145]">
                                    Order cancelled
                                </p>
                                <p class="mt-1 text-sm leading-5 text-[#AD5145]">
                                    This order cannot progress further.
                                </p>
                            </div>
                        @else
                            <p class="mt-5 text-sm leading-6 text-[#68797B]">
                                No further status updates are available.
                            </p>
                        @endif
                    </section>

                    <a href="{{ route('cooperative.orders.index') }}"
                       class="flex w-full items-center justify-center gap-2 rounded-xl border border-[#D6B98C] bg-white px-5 py-3 text-sm font-semibold text-[#123B4A] transition hover:bg-[#F5F0E6]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to all orders
                    </a>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
