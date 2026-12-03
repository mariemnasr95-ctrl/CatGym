<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <span class="brand">CAT<span>GYM</span></span>
                    </a>
                </div>

                <div class="hidden sm:flex sm:items-center sm:ms-6">
    
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('classes.index')" :active="request()->routeIs('classes.*')">
                        Classes
                    </x-nav-link>
                    <x-nav-link :href="route('coaches.index')" :active="request()->routeIs('coaches.*')">
                        Coaches
                    </x-nav-link>
                    <x-nav-link :href="route('plans.index')" :active="request()->routeIs('plans.*')">
                        Plans
                    </x-nav-link>
                    @auth
                        @if (auth()->user()->role === 'admin')
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">Business</x-nav-link>
                            <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">Users</x-nav-link>
                            <x-nav-link :href="route('admin.salaries.index')" :active="request()->routeIs('admin.salaries.*')">Salaries</x-nav-link>
                            <x-nav-link :href="route('admin.expenses.index')" :active="request()->routeIs('admin.expenses.*')">Expenses</x-nav-link>
                            <x-nav-link :href="route('consultations.index')" :active="request()->routeIs('consultations.*')">Consultations</x-nav-link>
                            <x-nav-link :href="route('admin.chat.index')" :active="request()->routeIs('admin.chat.*')">Chat</x-nav-link>
                        @else
                            <x-nav-link :href="route('consultations.index')" :active="request()->routeIs('consultations.*')">Consultations</x-nav-link>
                            <x-nav-link :href="route('chat.show')" :active="request()->routeIs('chat.*')">Admin chat</x-nav-link>
                            <x-nav-link :href="route('direct.index')" :active="request()->routeIs('direct.*')">Messages</x-nav-link>
                            <x-nav-link :href="route('diet.index')" :active="request()->routeIs('diet.*')">Diet</x-nav-link>
                        @endif
                        @if (auth()->user()->role === 'coach')
                            <x-nav-link :href="route('coach.earnings')" :active="request()->routeIs('coach.earnings')">
                                Earnings
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">Log in</a>
                    <a href="{{ route('register') }}" class="ms-4 text-sm text-gray-700 underline">Register</a>
                @endauth
            </div>
        </div>
            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('classes.index')" :active="request()->routeIs('classes.*')">
                Classes
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('coaches.index')" :active="request()->routeIs('coaches.*')">
                Coaches
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('plans.index')" :active="request()->routeIs('plans.*')">
                Plans
            </x-responsive-nav-link>
            @auth
                @if (auth()->user()->role === 'admin')
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">Business</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">Users</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.salaries.index')" :active="request()->routeIs('admin.salaries.*')">Salaries</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.expenses.index')" :active="request()->routeIs('admin.expenses.*')">Expenses</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('consultations.index')" :active="request()->routeIs('consultations.*')">Consultations</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.chat.index')" :active="request()->routeIs('admin.chat.*')">Chat</x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('consultations.index')" :active="request()->routeIs('consultations.*')">Consultations</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('chat.show')" :active="request()->routeIs('chat.*')">Admin chat</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('direct.index')" :active="request()->routeIs('direct.*')">Messages</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('diet.index')" :active="request()->routeIs('diet.*')">Diet</x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        @auth
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                @if (auth()->user()->role === 'coach')
                    <x-responsive-nav-link :href="route('coach.earnings')" :active="request()->routeIs('coach.earnings')">
                        Earnings
                    </x-responsive-nav-link>
                @endif
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
        @endauth
    </div>
</nav>
