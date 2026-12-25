<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6] py-10 sm:py-12">
        <div class="rif-container">

            {{-- Page heading --}}
            <div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-[#168C91]">
                        Administration / Catalog
                    </p>

                    <h1 class="mt-3 font-display text-3xl font-bold text-[#123B4A] sm:text-4xl">
                        Categories
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-6 text-[#68797B]">
                        Organise the marketplace products into clear categories
                        and keep the RIF collection easy to explore.
                    </p>
                </div>

                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center justify-center gap-2 self-start rounded-xl border border-[#D8E2DE] bg-white px-5 py-3 text-sm font-semibold text-[#123B4A] transition hover:border-[#168C91] hover:text-[#168C91] sm:self-auto">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M15 18l-6-6 6-6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Back to dashboard
                </a>
            </div>

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-[#B8DED2] bg-[#EAF6F1] p-4 text-sm text-[#245C4A]">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M5 12.5l4.5 4L19 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-[#F0C9BE] bg-[#FFF0EC] p-4 text-sm text-[#A34F3D]">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M12 8v5m0 3h.01M12 3a9 9 0 100 18 9 9 0 000-18z" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            {{-- Validation errors --}}
            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-[#F0C9BE] bg-[#FFF0EC] p-4 text-sm text-[#A34F3D]">
                    <p class="font-bold">Please check the following:</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Statistics --}}
            <div class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

                <div class="rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#68797B]">Total categories</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#E7F3F1] text-[#168C91]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M4 5.5A1.5 1.5 0 015.5 4h5A1.5 1.5 0 0112 5.5v5a1.5 1.5 0 01-1.5 1.5h-5A1.5 1.5 0 014 10.5v-5zM14 5.5A1.5 1.5 0 0115.5 4h3A1.5 1.5 0 0120 5.5v3a1.5 1.5 0 01-1.5 1.5h-3A1.5 1.5 0 0114 8.5v-3zM14 15.5a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5v3a1.5 1.5 0 01-1.5 1.5h-3a1.5 1.5 0 01-1.5-1.5v-3zM4 15.5A1.5 1.5 0 015.5 14h5a1.5 1.5 0 011.5 1.5v3a1.5 1.5 0 01-1.5 1.5h-5A1.5 1.5 0 014 18.5v-3z" stroke-width="1.6"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-bold tabular-nums text-[#123B4A]">
                        {{ $categoriesCount }}
                    </p>
                    <p class="mt-1 text-xs text-[#8A9999]">Available in the catalogue</p>
                </div>

                <div class="rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#68797B]">Total products</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#F7EFE2] text-[#A77A43]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 7.5L12 4l7 3.5v9L12 20l-7-3.5v-9zM5 7.5l7 3.5m0 9v-9m7-3.5l-7 3.5" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-bold tabular-nums text-[#123B4A]">
                        {{ $productsCount }}
                    </p>
                    <p class="mt-1 text-xs text-[#8A9999]">Products across the marketplace</p>
                </div>

                <div class="rounded-2xl border border-[#E2E9E6] bg-white p-5 shadow-sm sm:col-span-2 xl:col-span-1">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#68797B]">Categories in use</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EEF2E8] text-[#66834D]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M5 12l4 4L19 6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-bold tabular-nums text-[#123B4A]">
                        {{ $usedCategoriesCount }}
                    </p>
                    <p class="mt-1 text-xs text-[#8A9999]">Categories assigned to products</p>
                </div>
            </div>

            {{-- Main content --}}
            <div class="grid items-start gap-7 xl:grid-cols-[minmax(0,1fr)_340px]">

                {{-- Categories table --}}
                <section class="overflow-hidden rounded-2xl border border-[#E2E9E6] bg-white shadow-sm">

                    <div class="border-b border-[#E2E9E6] px-5 py-5 sm:px-7">
                        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                            <div>
                                <h2 class="font-display text-xl font-bold text-[#123B4A]">
                                    All categories
                                </h2>
                                <p class="mt-1 text-sm text-[#829091]">
                                    Manage the categories used by cooperative products.
                                </p>
                            </div>

                            <form method="GET" action="{{ route('admin.categories.index') }}"
                                  class="flex w-full gap-2 md:max-w-xs">
                                <div class="relative min-w-0 flex-1">
                                    <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#8A9999]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <circle cx="11" cy="11" r="7" stroke-width="1.7"/>
                                        <path d="m16 16 4 4" stroke-width="1.7" stroke-linecap="round"/>
                                    </svg>
                                    <input
                                        type="search"
                                        name="search"
                                        value="{{ $search }}"
                                        placeholder="Search categories..."
                                        class="w-full rounded-xl border border-[#DCE5E1] py-2.5 pl-9 pr-3 text-sm text-[#263B40] placeholder:text-[#A1ADAA] focus:border-[#168C91] focus:ring-2 focus:ring-[#168C91]/10"
                                    >
                                </div>
                                <button type="submit"
                                        class="rounded-xl bg-[#123B4A] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#168C91]">
                                    Search
                                </button>
                            </form>
                        </div>
                    </div>

                    @if($categories->count())
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[620px] text-left">
                                <thead class="bg-[#F8FAF8]">
                                    <tr class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#829091]">
                                        <th class="px-6 py-4">Category</th>
                                        <th class="px-6 py-4">Products</th>
                                        <th class="px-6 py-4">Created</th>
                                        <th class="px-6 py-4 text-right">Actions</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-[#EDF1EE]">
                                    @foreach($categories as $category)
                                        <tr class="transition hover:bg-[#FAFCFA]">
                                            <td class="px-6 py-5">
                                                <div class="flex items-center gap-3">
                                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EAF3F1] text-sm font-bold text-[#168C91]">
                                                        {{ strtoupper(substr($category->name, 0, 1)) }}
                                                    </span>
                                                    <div>
                                                        <p class="font-semibold text-[#263B40]">
                                                            {{ $category->name }}
                                                        </p>
                                                        <p class="mt-0.5 text-xs text-[#9AA6A3]">
                                                            Category #{{ $category->id }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="px-6 py-5">
                                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                                                    {{ $category->products_count > 0 ? 'bg-[#EAF5F0] text-[#39785C]' : 'bg-[#F2F3F1] text-[#7B8986]' }}">
                                                    {{ $category->products_count }}
                                                    {{ $category->products_count === 1 ? 'product' : 'products' }}
                                                </span>
                                            </td>

                                            <td class="px-6 py-5 text-sm text-[#68797B]">
                                                {{ $category->created_at?->format('M d, Y') ?? '—' }}
                                            </td>

                                            <td class="px-6 py-5">
                                                <div class="flex items-center justify-end gap-2">
                                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                                       class="inline-flex items-center gap-1.5 rounded-lg border border-[#DCE5E1] px-3 py-2 text-xs font-semibold text-[#123B4A] transition hover:border-[#168C91] hover:bg-[#EFF8F6] hover:text-[#168C91]">
                                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                            <path d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L8 18l-4 1 1-4 11.5-11.5z" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>
                                                        Edit
                                                    </a>

                                                    @if($category->products_count === 0)
                                                        <form method="POST"
                                                              action="{{ route('admin.categories.destroy', $category) }}"
                                                              onsubmit="return confirm('Are you sure you want to delete this category?');">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="inline-flex items-center gap-1.5 rounded-lg border border-[#F0D9D2] px-3 py-2 text-xs font-semibold text-[#B65D4A] transition hover:bg-[#FFF0EC]">
                                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                    <path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                                                </svg>
                                                                Delete
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="cursor-not-allowed rounded-lg bg-[#F3F4F2] px-3 py-2 text-xs font-medium text-[#A0AAA6]"
                                                              title="This category is assigned to products">
                                                            In use
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="border-t border-[#E2E9E6] px-5 py-4 sm:px-7">
                            {{ $categories->links() }}
                        </div>
                    @else
                        <div class="px-6 py-16 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EAF3F1] text-[#168C91]">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M4 5.5A1.5 1.5 0 015.5 4h5A1.5 1.5 0 0112 5.5v5a1.5 1.5 0 01-1.5 1.5h-5A1.5 1.5 0 014 10.5v-5zM14 5.5A1.5 1.5 0 0115.5 4h3A1.5 1.5 0 0120 5.5v3a1.5 1.5 0 01-1.5 1.5h-3A1.5 1.5 0 0114 8.5v-3z" stroke-width="1.6"/>
                                </svg>
                            </div>

                            <h3 class="mt-4 font-display text-xl font-bold text-[#123B4A]">
                                No categories found
                            </h3>

                            <p class="mt-2 text-sm text-[#829091]">
                                @if($search)
                                    Try another search term or clear your search.
                                @else
                                    Start by adding your first product category.
                                @endif
                            </p>

                            @if($search)
                                <a href="{{ route('admin.categories.index') }}"
                                   class="mt-5 inline-flex rounded-xl bg-[#123B4A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#168C91]">
                                    Clear search
                                </a>
                            @endif
                        </div>
                    @endif
                </section>

                {{-- Create category panel --}}
                <aside class="rounded-2xl border border-[#DCE8E3] bg-white p-6 shadow-sm xl:sticky xl:top-24">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#123B4A] text-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M12 5v14m-7-7h14" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <div>
                            <h2 class="font-display text-lg font-bold text-[#123B4A]">
                                Add a category
                            </h2>
                            <p class="text-xs text-[#829091]">Expand your product catalogue</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-6">
                        @csrf

                        <label for="name" class="mb-2 block text-sm font-semibold text-[#263B40]">
                            Category name
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            maxlength="255"
                            required
                            placeholder="e.g. Natural Honey"
                            class="w-full rounded-xl border border-[#DCE5E1] px-4 py-3 text-sm text-[#263B40] placeholder:text-[#A1ADAA] focus:border-[#168C91] focus:ring-2 focus:ring-[#168C91]/10"
                        >

                        @error('name')
                            <p class="mt-2 text-xs text-[#B65D4A]">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs leading-5 text-[#8A9999]">
                            Choose a clear name that helps customers find products easily.
                        </p>

                        <button type="submit"
                                class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#123B4A] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#168C91] focus:outline-none focus:ring-2 focus:ring-[#168C91] focus:ring-offset-2">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M12 5v14m-7-7h14" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            Create category
                        </button>
                    </form>
                </aside>

            </div>
        </div>
    </div>
</x-app-layout>