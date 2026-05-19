<nav x-data="{ open: false }" class="bg-[#9bc8cc] border-b border-[#0d3a59] shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
               <!-- Logo Section -->
<div class="flex items-center space-x-4 mb-4">
    <a href="{{ route('user.profile') }}">
        <img src="{{ asset('images/logo.png') }}" alt="Your App Logo" class="h-12 w-auto">
    </a>
</div>

<!-- Account Balance Circle -->
<div class="flex items-center justify-center">
    <div class="bg-white text-green-800 ml-2 rounded-full h-8 w-16 flex flex-col items-center justify-center text-center shadow-md border border-green-300">
        <span class="text-[10px] font-medium leading-tight">Balance</span>
        <span class="text-xs font-bold">${{ number_format(auth()->user()->balance - \App\Models\PurchasedTask::totalActiveSpentByUser(), 2) }}</span>
    </div>
</div>


                <!-- Navigation Links --> 
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('home.index')" :active="request()->routeIs('home.index')" class="text-[#01132b] hover:text-[#0d3a59]">
                        {{ __('Home') }}
                    </x-nav-link>
                    
                    <x-nav-link :href="route('user.profile')" :active="request()->routeIs('user.profile')" class="text-[#01132b] hover:text-[#0d3a59] hidden">
                        {{ __('Profile') }}
                    </x-nav-link>

                    <x-nav-link :href="route('users.tasks.index')" :active="request()->routeIs('users.tasks.index')" class="text-[#01132b] hover:text-[#0d3a59]">
                        {{ __('Tasks') }}
                    </x-nav-link>

                    <x-nav-link :href="route('transactions.index')" :active="request()->routeIs('transactions.index')" class="text-[#01132b] hover:text-[#0d3a59]">
                        {{ __('Transactions') }}
                    </x-nav-link>

                    <x-nav-link :href="route('help.index')" :active="request()->routeIs('help.index')" class="text-[#01132b] hover:text-[#0d3a59]">
                        {{ __('More') }}
                    </x-nav-link>

                    <x-nav-link :href="route('guide.index')" :active="request()->routeIs('guide.index')" class="text-[#01132b] hover:text-[#0d3a59] hidden">
                        {{ __('Guideline') }}
                    </x-nav-link>

                    <x-nav-link :href="route('team.index')" :active="request()->routeIs('team.index')" class="text-[#01132b] hover:text-[#0d3a59] hidden">
                        {{ __('Team Wokrs') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-[#01132b] bg-[#9bc8cc] hover:text-[#0d3a59] focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
 <x-dropdown-link :href="route('user.profile')">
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
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-[#01132b] hover:text-[#0d3a59] hover:bg-[#FFF2E1] focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden bg-[#9bc8cc]">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home.index')" :active="request()->routeIs('home.index')">
                {{ __('Home') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('user.profile')" :active="request()->routeIs('user.profile')" >
                {{ __('Profile') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('users.tasks.index')" :active="request()->routeIs('users.tasks.index')">
                {{ __('Tasks') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('transactions.index')" :active="request()->routeIs('transactions.index')">
                {{ __('Transactions') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('help.index')" :active="request()->routeIs('help.index')" class="hidden">
                {{ __('More') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('guide.index')" :active="request()->routeIs('guide.index')" class="hidden">
                {{ __('Guideline') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('team.index')" :active="request()->routeIs('team.index')" class="hidden">
                {{ __('Team Works') }}
            </x-responsive-nav-link>
        </div>

        <!-- Fixed Bottom Navigation for Mobile View -->
<div class="sm:hidden fixed bottom-0 left-0 w-full bg-[#9bc8cc] border-t border-[#0d3a59] z-10 hidden">
    <div class="flex justify-around py-2">
        <a href="{{ route('home.index') }}" 
           class="text-[#01132b] hover:text-[#0d3a59] flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7m-9 12V3m0 9v12m0-12L5 5m5 7l5 5" />
            </svg>
            <span class="text-sm">Home</span>
        </a>

        <a href="{{ route('user.profile') }}" 
           class="text-[#01132b] hover:text-[#0d3a59] flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 19.121A3 3 0 017.05 17.05L12 12l4.95 4.95a3 3 0 011.93 2.83V21a3 3 0 01-3 3H8a3 3 0 01-3-3v-1.879z" />
            </svg>
            <span class="text-sm">Profile</span>
        </a>

        <a href="{{ route('users.tasks.index') }}" 
           class="text-[#01132b] hover:text-[#0d3a59] flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
            </svg>
            <span class="text-sm">Tasks</span>
        </a>

        <a href="{{ route('transactions.index') }}" 
           class="text-[#01132b] hover:text-[#0d3a59] flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            <span class="text-sm">Transactions</span>
        </a>

        <a href="{{ route('help.index') }}" 
           class="text-[#01132b] hover:text-[#0d3a59] flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5v5h6V5a2 2 0 012-2h3a2 2 0 012 2v10a2 2 0 01-2 2h-3a2 2 0 01-2-2v-1m-6 1H3a2 2 0 01-2-2V5a2 2 0 012-2h3a2 2 0 012 2v6a2 2 0 01-2 2H3m10 1v4m-1-4H6" />
            </svg>
            <span class="text-sm">Help</span>
        </a>
    </div>
</div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-[#0d3a59]">
            <div class="px-4">
                <div class="font-medium text-base text-[#01132b]">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('user.profile')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
