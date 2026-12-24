
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.22em] text-[#087E8B]">
                    <span class="h-2 w-2 rounded-full bg-[#20C7C9]"></span>
                    Cooperative Studio
                </div>

                <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-[#063747]">
                    Product Collection
                </h2>

                <p class="mt-1 text-sm text-[#587681]">
                    Your products, your story, your Rif heritage.
                </p>
            </div>

            <a href="{{ route('cooperative.products.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#087E8B] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#087E8B]/20 transition duration-300 hover:-translate-y-0.5 hover:bg-[#063747] hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-[#20C7C9]/40">
                <span class="text-xl leading-none">+</span>
                Add a product
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#EAF7F6] pb-16">
        <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">

            {{-- Navigation --}}
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm">
                <a href="{{ route('dashboard') }}"
                   class="font-semibold text-[#087E8B] transition hover:text-[#063747]">
                    Dashboard
                </a>

                <span class="text-[#8BAEB2]">/</span>

                <span class="font-medium text-[#496B75]">
                    My Products
                </span>

                <div class="ml-auto">
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center gap-2 rounded-full border border-[#B9DCDD] bg-white/80 px-4 py-2 text-xs font-bold text-[#087E8B] transition hover:border-[#087E8B] hover:bg-white">
                        <span>↗</span>
                        View public shop
                    </a>
                </div>
            </nav>

            {{-- Success Message --}}
            @if (session('success'))
                <div role="status"
                     class="flex items-center gap-3 rounded-2xl border border-[#78CFC6] bg-[#DDF8F2] px-5 py-4 text-sm font-semibold text-[#075B5C] shadow-sm">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-lg">
                        ✓
                    </span>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Messages --}}
            @if ($errors->any())
                <div role="alert"
                     class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                    <p class="font-bold">Something needs your attention.</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Ocean Hero --}}
            <section class="relative isolate overflow-hidden rounded-[2rem] p-7 shadow-2xl shadow-[#063747]/15 sm:p-10 lg:p-12"
                     style="background: linear-gradient(125deg, #052F40 0%, #075D70 48%, #087E8B 100%);">

                <div aria-hidden="true"
                     class="pointer-events-none absolute -right-20 -top-32 h-80 w-80 rounded-full border-[35px] border-white/5"></div>

                <div aria-hidden="true"
                     class="pointer-events-none absolute -bottom-40 right-1/4 h-80 w-80 rounded-full bg-[#20C7C9]/10 blur-3xl"></div>

                <div aria-hidden="true"
                     class="pointer-events-none absolute right-12 top-12 hidden h-24 w-24 rounded-full border border-[#A8F0E8]/20 lg:block"></div>

                <div class="relative z-10 grid gap-10 lg:grid-cols-[1.3fr_0.7fr] lg:items-center">

                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-[#B9F5EE] backdrop-blur-sm">
                            <span class="h-2 w-2 rounded-full bg-[#51E2CF]"></span>
                            From the Rif, with love
                        </div>

                        <h1 class="mt-6 max-w-2xl text-4xl font-black leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                            Every product
                            <span class="block text-[#8EF0E3]">
                                tells a story.
                            </span>
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-8 text-[#D8F2F1] sm:text-lg">
                            Share the authentic treasures of the Rif.
                            Manage your collection, care for your stock,
                            and bring local craftsmanship closer to the world.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ route('cooperative.products.create') }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-[#F4D49B] px-6 py-3.5 text-sm font-extrabold text-[#073B4A] shadow-lg transition hover:-translate-y-1 hover:bg-white">
                                + Create new product
                            </a>

                            {{-- Corrected dashboard route --}}
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-6 py-3.5 text-sm font-bold text-white backdrop-blur-sm transition hover:bg-white/20">
                                Cooperative dashboard
                                <span>→</span>
                            </a>
                        </div>
                    </div>

                    {{-- Brand Statement --}}
                    <div class="relative hidden lg:block">
                        <div class="rounded-[2rem] border border-white/20 bg-white/10 p-7 shadow-xl backdrop-blur-md">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#B9F5EE]">
                                    Our promise
                                </span>
                                <span class="text-3xl">🌊</span>
                            </div>

                            <div class="my-8 h-px bg-white/20"></div>

                            <p class="text-3xl font-black leading-snug text-white">
                                Rooted in nature.
                                <span class="text-[#8EF0E3]">Made with care.</span>
                            </p>

                            <p class="mt-4 text-sm leading-7 text-[#D8F2F1]">
                                Local products. Real people. The spirit of the Rif.
                            </p>

                            <div class="mt-7 flex gap-2">
                                <span class="h-1.5 w-12 rounded-full bg-[#51E2CF]"></span>
                                <span class="h-1.5 w-6 rounded-full bg-white/40"></span>
                                <span class="h-1.5 w-6 rounded-full bg-white/40"></span>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            {{-- Statistics --}}
            <section aria-label="Product statistics"
                     class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                <div class="group rounded-2xl border border-[#CDE5E4] bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-[#64818A]">Total products</p>
                            <p class="mt-3 text-4xl font-black tracking-tight text-[#063747]">
                                {{ $products->count() }}
                            </p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#DDF5F2] text-2xl">
                            📦
                        </div>
                    </div>
                    <p class="mt-4 text-xs font-medium text-[#087E8B]">
                        Your registered collection
                    </p>
                </div>

                <div class="group rounded-2xl border border-[#CDE5E4] bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-[#64818A]">Active products</p>
                            <p class="mt-3 text-4xl font-black tracking-tight text-[#087E8B]">
                                {{ $products->where('is_active', true)->count() }}
                            </p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#DDF5F2] text-2xl">
                            ✓
                        </div>
                    </div>
                    <p class="mt-4 text-xs font-medium text-[#087E8B]">
                        Currently marked as active
                    </p>
                </div>

                <div class="group rounded-2xl border border-[#F0D6C9] bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-[#64818A]">Low stock</p>
                            <p class="mt-3 text-4xl font-black tracking-tight text-[#D66F54]">
                                {{ $products->filter(fn ($product) => $product->stock < 5)->count() }}
                            </p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#FFF0E9] text-2xl">
                            !
                        </div>
                    </div>
                    <p class="mt-4 text-xs font-medium text-[#C46B52]">
                        Products with fewer than 5 units
                    </p>
                </div>

            </section>

            {{-- Inventory --}}
            <section class="overflow-hidden rounded-[2rem] border border-[#CDE5E4] bg-white shadow-sm">

                <div class="flex flex-col gap-5 border-b border-[#E2EEEE] p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#20C7C9]"></span>
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#087E8B]">
                                Your inventory
                            </p>
                        </div>

                        <h2 class="mt-2 text-2xl font-black tracking-tight text-[#063747]">
                            Product collection
                        </h2>

                        <p class="mt-2 text-sm text-[#64818A]">
                            Keep your products fresh, organized and ready for customers.
                        </p>
                    </div>

                    <a href="{{ route('cooperative.products.create') }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#087E8B] px-5 py-3.5 text-sm font-bold text-white shadow-md shadow-[#087E8B]/20 transition hover:bg-[#063747] focus:outline-none focus:ring-4 focus:ring-[#20C7C9]/30">
                        <span class="text-xl leading-none">+</span>
                        Add product
                    </a>
                </div>

                {{-- Empty State --}}
                @if ($products->isEmpty())

                    <div class="px-6 py-20 text-center sm:px-10">
                        <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-[#DDF5F2] text-5xl">
                            🫒
                        </div>

                        <p class="mt-7 text-xs font-bold uppercase tracking-[0.2em] text-[#087E8B]">
                            A new beginning
                        </p>

                        <h3 class="mt-3 text-2xl font-black text-[#063747]">
                            Your collection starts here.
                        </h3>

                        <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-[#64818A]">
                            Add your first product and let customers discover
                            the authentic flavors and craftsmanship of your cooperative.
                        </p>

                        <a href="{{ route('cooperative.products.create') }}"
                           class="mt-7 inline-flex items-center gap-2 rounded-xl bg-[#087E8B] px-7 py-3.5 text-sm font-bold text-white shadow-lg transition hover:-translate-y-1 hover:bg-[#063747]">
                            + Add your first product
                        </a>
                    </div>

                @else

                    {{-- Product Cards --}}
                    <div class="grid grid-cols-1 gap-6 bg-[#F4FAF9] p-5 sm:grid-cols-2 sm:p-7 xl:grid-cols-3">

                        @foreach ($products as $product)

                            <article class="group flex flex-col overflow-hidden rounded-2xl border border-[#D5E8E7] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#80CFCB] hover:shadow-xl">

                                {{-- Product Image --}}
                                <div class="relative h-56 overflow-hidden bg-[#DDF5F2]">

                                    @if ($product->image)
                                        <img
                                            src="{{ asset('storage/' . $product->image) }}"
                                            alt="{{ $product->name }}"
                                            loading="lazy"
                                            class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                                        >
                                    @else
                                        <div class="flex h-full w-full flex-col items-center justify-center"
                                             style="background: linear-gradient(135deg, #DDF5F2, #A8E5DE);">
                                            <span class="text-6xl">🌿</span>
                                            <span class="mt-3 text-xs font-bold uppercase tracking-widest text-[#087E8B]">
                                                Rif authentic product
                                            </span>
                                        </div>
                                    @endif

                                    {{-- Status --}}
                                    <div class="absolute left-4 top-4">
                                        @if ($product->is_active)
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/60 bg-[#E5FFF7]/95 px-3 py-1.5 text-xs font-bold text-[#08765E] shadow-sm backdrop-blur">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#13A879]"></span>
                                                Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/60 bg-white/95 px-3 py-1.5 text-xs font-bold text-[#647982] shadow-sm backdrop-blur">
                                                <span class="h-1.5 w-1.5 rounded-full bg-[#91A5AA]"></span>
                                                Inactive
                                            </span>
                                        @endif
                                    </div>

                                    <div class="absolute bottom-4 right-4">
                                        <span class="rounded-full bg-[#063747]/90 px-3 py-1.5 text-xs font-bold text-white backdrop-blur">
                                            {{ $product->category->name }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Product Details --}}
                                <div class="flex flex-1 flex-col p-5">

                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-xs font-semibold uppercase tracking-wider text-[#8AA5AA]">
                                                Product #{{ $product->id }}
                                            </p>

                                            <h3 class="mt-2 text-lg font-extrabold leading-snug text-[#063747]">
                                                {{ $product->name }}
                                            </h3>
                                        </div>

                                        <div class="shrink-0 text-right">
                                            <p class="text-lg font-black text-[#087E8B]">
                                                {{ number_format((float) $product->price, 2) }}
                                            </p>
                                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#8AA5AA]">
                                                MAD
                                            </p>
                                        </div>
                                    </div>

                                    <p class="mt-3 text-sm leading-6 text-[#64818A]">
                                        {{ \Illuminate\Support\Str::limit($product->description, 90) }}
                                    </p>

                                    {{-- Labels --}}
                                    @if ($product->labels->isNotEmpty())
                                        <div class="mt-4 flex flex-wrap gap-2">
                                            @foreach ($product->labels as $label)
                                                <span class="rounded-full bg-[#EAF7F6] px-3 py-1 text-[11px] font-semibold text-[#087E8B]">
                                                    {{ $label->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif

                                    {{-- Stock --}}
                                    <div class="mt-6 rounded-xl bg-[#F3F9F8] p-4">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-bold text-[#496B75]">
                                                Inventory level
                                            </span>

                                            <span class="text-sm font-extrabold {{ $product->stock < 5 ? 'text-[#D66F54]' : 'text-[#087E8B]' }}">
                                                {{ $product->stock }} units
                                            </span>
                                        </div>

                                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-[#D8EAE8]">
                                            <div class="h-full rounded-full transition-all duration-500 {{ $product->stock < 5 ? 'bg-[#D77B61]' : 'bg-[#16A6A5]' }}"
                                                 style="width: {{ min(($product->stock / 30) * 100, 100) }}%">
                                            </div>
                                        </div>

                                        @if ($product->stock < 5)
                                            <p class="mt-2 text-xs font-semibold text-[#C46B52]">
                                                Attention: stock is running low.
                                            </p>
                                        @else
                                            <p class="mt-2 text-xs font-medium text-[#64818A]">
                                                Inventory is looking good.
                                            </p>
                                        @endif
                                    </div>

                                    {{-- Actions --}}
                                    <div class="mt-auto grid grid-cols-2 gap-3 pt-5">

                                        <a href="{{ route('cooperative.products.edit', $product) }}"
                                           class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#B9DCDD] bg-white px-4 py-3 text-sm font-bold text-[#087E8B] transition hover:border-[#087E8B] hover:bg-[#EAF7F6] focus:outline-none focus:ring-4 focus:ring-[#20C7C9]/20">
                                            <span>✎</span>
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('cooperative.products.destroy', $product) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-[#F0D6C9] bg-[#FFF7F3] px-4 py-3 text-sm font-bold text-[#C46B52] transition hover:border-[#D77B61] hover:bg-[#FCE9E1] focus:outline-none focus:ring-4 focus:ring-[#D77B61]/20">
                                                <span>×</span>
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </div>
                            </article>

                        @endforeach

                    </div>
                @endif

            </section>

            {{-- Helpful Footer --}}
            <div class="flex flex-col gap-3 rounded-2xl border border-[#CDE5E4] bg-white/80 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#DDF5F2] text-xl">
                        💡
                    </div>

                    <div>
                        <p class="text-sm font-bold text-[#063747]">
                            A little inventory reminder
                        </p>
                        <p class="mt-1 text-xs leading-5 text-[#64818A]">
                            Keep your stock updated so customers can order with confidence.
                        </p>
                    </div>
                </div>

                {{-- Corrected dashboard route --}}
                <a href="{{ route('dashboard') }}"
                   class="shrink-0 text-sm font-bold text-[#087E8B] transition hover:text-[#063747]">
                    Return to dashboard →
                </a>
            </div>

        </div>
    </div>

</x-app-layout>
