<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6] py-12">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">

            <a href="{{ route('admin.categories.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#168C91] transition hover:text-[#123B4A]">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M15 18l-6-6 6-6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Back to categories
            </a>

            <div class="mt-6 overflow-hidden rounded-3xl border border-[#E2E9E6] bg-white shadow-sm">

                <div class="bg-[#123B4A] px-7 py-8 sm:px-9">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#A8DCD3]">
                        Catalogue management
                    </p>

                    <h1 class="mt-3 font-display text-3xl font-bold text-white">
                        Edit category
                    </h1>

                    <p class="mt-2 text-sm text-white/70">
                        Update the category name used across the marketplace.
                    </p>
                </div>

                <div class="p-7 sm:p-9">

                    @if($errors->any())
                        <div class="mb-6 rounded-xl border border-[#F0C9BE] bg-[#FFF0EC] p-4 text-sm text-[#A34F3D]">
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                        @csrf
                        @method('PUT')

                        <label for="name" class="mb-2 block text-sm font-semibold text-[#263B40]">
                            Category name
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $category->name) }}"
                            maxlength="255"
                            required
                            autofocus
                            class="w-full rounded-xl border border-[#DCE5E1] px-4 py-3 text-sm text-[#263B40] focus:border-[#168C91] focus:ring-2 focus:ring-[#168C91]/10"
                        >

                        @error('name')
                            <p class="mt-2 text-xs text-[#B65D4A]">{{ $message }}</p>
                        @enderror

                        <div class="mt-4 rounded-xl bg-[#F5F8F5] p-4">
                            <p class="text-xs text-[#68797B]">
                                This category is currently assigned to
                                <strong class="text-[#123B4A]">{{ $category->products()->count() }}</strong>
                                product(s).
                                Updating its name will not remove or change those products.
                            </p>
                        </div>

                        <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <a href="{{ route('admin.categories.index') }}"
                               class="inline-flex items-center justify-center rounded-xl border border-[#DCE5E1] px-5 py-3 text-sm font-semibold text-[#68797B] transition hover:bg-[#F5F8F5]">
                                Cancel
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#123B4A] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#168C91]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M5 12.5l4.5 4L19 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Save changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>