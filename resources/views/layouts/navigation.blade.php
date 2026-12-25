
<nav x-data="{ open: false }" class="border-b border-[#DCE8E5] bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">

            <div class="flex">
                <!-- Logo -->
                <div class="flex shrink-0 items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-[#123B4A]" />
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link
                        :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    @if (auth()->user()->role === 'customer')
                        <x-nav-link
                            :href="route('orders.index')"
                            :active="request()->routeIs('orders.*')">
                            My Orders
                        </x-nav-link>
                    @endif

                    @if (auth()->user()->role === 'cooperative' && auth()->user()->is_approved)
                        <x-nav-link
                            :href="route('cooperative.orders.index')"
                            :active="request()->routeIs('cooperative.orders.*')">
                            Received Orders
                        </x-nav-link>

                        <x-nav-link
                            :href="route('cooperative.profile.edit')"
                            :active="request()->routeIs('cooperative.profile.*')">
                            My Cooperative Profile
                        </x-nav-link>
                    @endif

                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:ms-6 sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center rounded-md border border-transparent bg-white px-3 py-2 text-sm font-medium leading-4 text-[#123B4A] transition hover:text-[#168C91] focus:outline-none">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        @if (auth()->user()->role === 'cooperative' && auth()->user()->is_approved)
                            <x-dropdown-link :href="route('cooperative.profile.edit')">
                                My Cooperative Profile
                            </x-dropdown-link>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center rounded-md p-2 text-[#123B4A] transition hover:bg-[#F5F0E6] hover:text-[#168C91] focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open}" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open}" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="space-y-1 pb-3 pt-2">

            <x-responsive-nav-link
                :href="route('dashboard')"
                :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            @if (auth()->user()->role === 'customer')
                <x-responsive-nav-link
                    :href="route('orders.index')"
                    :active="request()->routeIs('orders.*')">
                    My Orders
                </x-responsive-nav-link>
            @endif

            @if (auth()->user()->role === 'cooperative' && auth()->user()->is_approved)
                <x-responsive-nav-link
                    :href="route('cooperative.orders.index')"
                    :active="request()->routeIs('cooperative.orders.*')">
                    Received Orders
                </x-responsive-nav-link>

                <x-responsive-nav-link
                    :href="route('cooperative.profile.edit')"
                    :active="request()->routeIs('cooperative.profile.*')">
                    My Cooperative Profile
                </x-responsive-nav-link>
            @endif

        </div>

        <!-- Responsive Settings -->
        <div class="border-t border-[#DCE8E5] pb-1 pt-4">
            <div class="px-4">
                <div class="text-base font-medium text-[#123B4A]">
                    {{ Auth::user()->name }}
                </div>

                <div class="text-sm font-medium text-gray-500">
                    {{ Auth::user()->email }}
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                @if (auth()->user()->role === 'cooperative' && auth()->user()->is_approved)
                    <x-responsive-nav-link :href="route('cooperative.profile.edit')">
                        My Cooperative Profile
                    </x-responsive-nav-link>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
