
<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-wrap items-end justify-between gap-5">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#168C91]">
                        Cooperative workspace
                    </p>

                    <h1 class="mt-2 text-3xl font-bold text-[#123B4A]">
                        Gift Baskets
                    </h1>

                    <p class="mt-2 text-sm text-[#68797B]">
                        Create and manage gift baskets using your own products.
                    </p>
                </div>

                <a href="{{ route('cooperative.baskets.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-[#123B4A] px-6 py-3 font-bold text-white transition hover:bg-[#168C91]">
                    <span class="text-lg">+</span>
                    Create Gift Basket
                </a>
            </div>

            @if(session('success'))
                <div class="mb-6 rounded-xl border border-[#A8DCD3] bg-[#A8DCD3]/30 px-5 py-4 text-sm font-semibold text-[#123B4A]">
                    {{ session('success') }}
                </div>
            @endif

            @if($baskets->isNotEmpty())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach($baskets as $basket)
                        <article class="overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm">

                            @if($basket->image)
                                <img src="{{ asset('storage/' . $basket->image) }}"
                                     alt="{{ $basket->name }}"
                                     class="h-56 w-full object-cover">
                            @else
                                <div class="flex h-56 items-center justify-center bg-[#EAF3F0]">
                                    <svg viewBox="0 0 24 24" class="h-16 w-16 text-[#168C91]"
                                         fill="none" stroke="currentColor" stroke-width="1.3">
                                        <path d="M3 8h18l-2 12H5L3 8Z"/>
                                        <path d="M8 8a4 4 0 0 1 8 0"/>
                                        <path d="M12 12v4m-2-2h4"/>
                                    </svg>
                                </div>
                            @endif

                            <div class="p-6">
                                <div class="flex items-start justify-between gap-3">
                                    <h2 class="text-xl font-bold text-[#123B4A]">
                                        {{ $basket->name }}
                                    </h2>

                                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $basket->is_active ? 'bg-[#A8DCD3]/40 text-[#168C91]' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $basket->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>

                                <p class="mt-3 text-sm leading-6 text-[#68797B]">
                                    {{ \Illuminate\Support\Str::limit($basket->description, 110) }}
                                </p>

                                <div class="mt-5 flex items-center justify-between border-t border-[#E2E9E6] pt-4">
                                    <div>
                                        <p class="text-xs text-[#68797B]">Basket price</p>
                                        <p class="mt-1 text-xl font-bold text-[#123B4A]">
                                            {{ number_format($basket->price, 2) }} MAD
                                        </p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-xl font-bold text-[#123B4A]">
                                            {{ $basket->products->count() }}
                                        </p>
                                        <p class="text-xs text-[#68797B]">Products</p>
                                    </div>
                                </div>

                                <div class="mt-5 border-t border-[#E2E9E6] pt-4">
                                    <p class="mb-3 text-xs font-bold uppercase tracking-wider text-[#68797B]">
                                        Basket contents
                                    </p>

                                    @foreach($basket->products as $product)
                                        <div class="flex justify-between gap-3 py-1 text-sm text-[#68797B]">
                                            <span>{{ $product->name }}</span>
                                            <span class="font-semibold text-[#123B4A]">
                                                × {{ $product->pivot->quantity }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-6 flex gap-3">
                                    <a href="{{ route('cooperative.baskets.edit', $basket) }}"
                                       class="flex-1 rounded-xl border border-[#168C91] px-4 py-3 text-center text-sm font-bold text-[#168C91] transition hover:bg-[#EAF3F0]">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('cooperative.baskets.destroy', $basket) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this basket?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-xl border border-[#D77B61]/40 px-4 py-3 text-sm font-bold text-[#D77B61] transition hover:bg-[#D77B61]/10">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach

                </div>
            @else
                <div class="rounded-2xl border border-dashed border-[#D6B98C] bg-white px-6 py-16 text-center">
                    <h2 class="text-2xl font-bold text-[#123B4A]">
                        No gift baskets yet
                    </h2>

                    <p class="mt-3 text-sm text-[#68797B]">
                        Create your first gift basket using products from your cooperative.
                    </p>

                    <a href="{{ route('cooperative.baskets.create') }}"
                       class="mt-6 inline-flex rounded-xl bg-[#123B4A] px-6 py-3 font-bold text-white hover:bg-[#168C91]">
                        Create your first basket
                    </a>
                </div>
            @endif

            <div class="mt-8">
                <a href="{{ route('dashboard') }}"
                   class="text-sm font-semibold text-[#168C91] hover:underline">
                    ← Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
