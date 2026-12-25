
<x-app-layout>
    <div class="min-h-screen bg-[#F5F0E6]">
        <div class="rif-container py-8 sm:py-10 lg:py-12">

            {{-- Page Header --}}
            <div class="mb-8">
                <a href="{{ route('dashboard') }}"
                   class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-[#68797B] transition hover:text-[#168C91]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to Dashboard
                </a>

                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="rif-eyebrow mb-2">COOPERATIVE MANAGEMENT</p>
                        <h1 class="font-display text-3xl font-bold text-[#123B4A] sm:text-4xl">
                            My Cooperative Profile
                        </h1>
                        <p class="mt-3 max-w-2xl text-sm leading-7 text-[#68797B] sm:text-base">
                            Tell your story, introduce your team and showcase the identity of your cooperative.
                        </p>
                    </div>

                    <a href="{{ route('cooperatives.show', $cooperative) }}"
                       target="_blank"
                       class="rif-btn-secondary inline-flex items-center justify-center gap-2">
                        View Public Page
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M14 3h7v7m-1-6L10 14M5 5h6M5 5v14h14v-6" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-[#A8DCD3] bg-white p-4 text-sm text-[#123B4A] shadow-sm">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#168C91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7" />
                    </svg>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-white p-5">
                    <p class="font-semibold text-red-700">Please correct the following errors:</p>
                    <ul class="mt-3 list-inside list-disc space-y-1 text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('cooperative.profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-7">

                @csrf
                @method('PUT')

                {{-- Cover Photo --}}
                <section class="overflow-hidden rounded-[28px] border border-[#E2E9E6] bg-white shadow-sm">
                    <div class="relative h-52 bg-[#123B4A] sm:h-64">
                        @if ($cooperative->cover_photo)
                            <img src="{{ asset('storage/' . $cooperative->cover_photo) }}"
                                 alt="Cooperative cover"
                                 class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center bg-gradient-to-br from-[#123B4A] to-[#168C91]">
                                <div class="text-center text-white">
                                    <svg class="mx-auto mb-3 h-12 w-12 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M3 16l5-5 4 4 5-7 4 8M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-sm font-medium">Your cooperative cover photo</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="mb-4">
                            <h2 class="font-display text-xl font-bold text-[#123B4A]">Cover Photo</h2>
                            <p class="mt-1 text-sm text-[#68797B]">
                                Choose a wide image that represents your cooperative.
                            </p>
                        </div>

                        <label for="cover_photo" class="rif-label">Upload Cover Photo</label>
                        <input id="cover_photo"
                               name="cover_photo"
                               type="file"
                               accept="image/jpeg,image/png,image/webp"
                               class="rif-input mt-2">
                        <p class="rif-help mt-2">JPG, PNG or WEBP. Maximum size: 5 MB.</p>
                        @error('cover_photo')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- Main Information --}}
                <section class="rounded-[28px] border border-[#E2E9E6] bg-white p-6 shadow-sm sm:p-8">
                    <div class="mb-7">
                        <p class="rif-eyebrow mb-2">01 — IDENTITY</p>
                        <h2 class="font-display text-2xl font-bold text-[#123B4A]">
                            Basic Information
                        </h2>
                        <p class="mt-2 text-sm text-[#68797B]">
                            The information customers will see on your cooperative page.
                        </p>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label for="name" class="rif-label">Cooperative Name *</label>
                            <input id="name"
                                   name="name"
                                   type="text"
                                   value="{{ old('name', $cooperative->name) }}"
                                   required
                                   maxlength="255"
                                   class="rif-input mt-2"
                                   placeholder="Enter your cooperative name">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="village" class="rif-label">Village / Location *</label>
                            <input id="village"
                                   name="village"
                                   type="text"
                                   value="{{ old('village', $cooperative->village) }}"
                                   required
                                   maxlength="255"
                                   class="rif-input mt-2"
                                   placeholder="e.g. Ajdir, Al Hoceima">
                            @error('village')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="founded_year" class="rif-label">Year Founded *</label>
                            <input id="founded_year"
                                   name="founded_year"
                                   type="number"
                                   value="{{ old('founded_year', $cooperative->founded_year) }}"
                                   min="1900"
                                   max="{{ date('Y') }}"
                                   required
                                   class="rif-input mt-2"
                                   placeholder="e.g. 2015">
                            @error('founded_year')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="members_count" class="rif-label">Number of Members *</label>
                            <input id="members_count"
                                   name="members_count"
                                   type="number"
                                   value="{{ old('members_count', $cooperative->members_count) }}"
                                   min="1"
                                   max="100000"
                                   required
                                   class="rif-input mt-2"
                                   placeholder="e.g. 12">
                            @error('members_count')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-7">
                        <label for="story" class="rif-label">Our Story *</label>
                        <textarea id="story"
                                  name="story"
                                  rows="7"
                                  required
                                  minlength="30"
                                  maxlength="5000"
                                  class="rif-input mt-2"
                                  placeholder="Tell customers about your cooperative, your village, your products and the people behind your work...">{{ old('story', $cooperative->story) }}</textarea>
                        <p class="rif-help mt-2">
                            Write at least 30 characters. Maximum 5,000 characters.
                        </p>
                        @error('story')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-7 rounded-2xl border border-[#E2E9E6] bg-[#F5F0E6]/60 p-5">
                        <label class="flex cursor-pointer items-start gap-3">
                            <input type="checkbox"
                                   name="women_led"
                                   value="1"
                                   @checked(old('women_led', $cooperative->women_led))
                                   class="mt-1 h-5 w-5 rounded border-[#D6B98C] text-[#168C91] focus:ring-[#168C91]">
                            <span>
                                <span class="block font-semibold text-[#123B4A]">
                                    Women-led Cooperative
                                </span>
                                <span class="mt-1 block text-sm leading-6 text-[#68797B]">
                                    Select this if your cooperative is led or managed by women.
                                </span>
                            </span>
                        </label>
                    </div>
                </section>

                {{-- Cooperative Logo --}}
                <section class="rounded-[28px] border border-[#E2E9E6] bg-white p-6 shadow-sm sm:p-8">
                    <div class="mb-7">
                        <p class="rif-eyebrow mb-2">02 — BRANDING</p>
                        <h2 class="font-display text-2xl font-bold text-[#123B4A]">
                            Cooperative Logo
                        </h2>
                        <p class="mt-2 text-sm text-[#68797B]">
                            Upload your logo so customers can recognize your cooperative.
                        </p>
                    </div>

                    <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                        <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-3xl border border-[#E2E9E6] bg-[#F5F0E6]">
                            @if ($cooperative->logo)
                                <img src="{{ asset('storage/' . $cooperative->logo) }}"
                                     alt="Cooperative logo"
                                     class="h-full w-full object-cover">
                            @else
                                <svg class="h-10 w-10 text-[#168C91]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M12 3l2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5L12 3z" />
                                </svg>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <label for="logo" class="rif-label">Upload Logo</label>
                            <input id="logo"
                                   name="logo"
                                   type="file"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="rif-input mt-2">
                            <p class="rif-help mt-2">JPG, PNG or WEBP. Maximum size: 2 MB.</p>
                            @error('logo')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- Featured Status Notice --}}
                <div class="flex items-start gap-3 rounded-2xl border border-[#D6B98C] bg-white p-5">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#B18A4D]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v3m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z" />
                    </svg>
                    <div>
                        <p class="font-semibold text-[#123B4A]">Featured Cooperative Status</p>
                        <p class="mt-1 text-sm leading-6 text-[#68797B]">
                            Featured placement is managed by the platform administrator.
                            You cannot change this setting from your profile.
                        </p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('dashboard') }}"
                       class="rif-btn-secondary inline-flex items-center justify-center">
                        Cancel
                    </a>

                    <button type="submit"
                            class="rif-btn-primary inline-flex items-center justify-center gap-2">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7" />
                        </svg>
                        Save Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
