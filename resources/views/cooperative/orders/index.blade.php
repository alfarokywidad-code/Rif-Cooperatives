
<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">Cooperative Orders</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-6 flex items-center justify-between">
            <h3 class="text-lg font-bold text-[#123B4A]">Received Orders</h3>
            <a href="{{ route('cooperative.dashboard') }}"
               class="text-sm text-[#168C91] hover:underline">
                Back to dashboard
            </a>
        </div>

        @if ($orders->isEmpty())
            <div class="rounded-xl bg-white p-10 text-center shadow">
                <p class="text-gray-600">No orders received yet.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($orders as $order)
                    <div class="rounded-xl bg-white p-5 shadow-sm">
                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                            <div>
                                <p class="font-bold text-[#123B4A]">
                                    {{ $order->reference }}
                                </p>
                                <p class="mt-1 text-sm text-gray-600">
                                    Customer: {{ $order->user->name }}
                                </p>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $order->created_at->format('d/m/Y') }}
                                </p>
                            </div>

                            <div>
                                <p class="font-bold">
                                    {{ number_format((float) $order->total, 2) }} DH
                                </p>
                                <span class="mt-1 inline-block rounded-full bg-[#A8DCD3] px-3 py-1 text-sm text-[#123B4A]">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>

                            <a href="{{ route('cooperative.orders.show', $order) }}"
                               class="rounded-lg bg-[#123B4A] px-4 py-2 text-center text-white hover:bg-[#168C91]">
                                View order
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">{{ $orders->links() }}</div>
        @endif
    </div>
</x-app-layout>
