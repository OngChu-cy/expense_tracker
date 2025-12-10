<nav x-data="{ open: false }" class="bg-gradient-to-r from-[#1a1a2e] to-[#0f1020] shadow-xl border-b border-white/10">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                        <div class="h-10 w-10 rounded-lg bg-gradient-to-r from-[#4361ee] to-[#3a0ca3] backdrop-blur-sm flex items-center justify-center shadow-lg">
                            <i class="fas fa-wallet text-white text-lg"></i>
                        </div>
                        <span class="text-white font-bold text-xl font-['Manrope']">FinTrack</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                @auth
                <div class="hidden space-x-4 sm:space-x-6 sm:-my-px sm:ml-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                        class="group relative px-4 py-2 rounded-xl transition-all duration-300 hover:bg-white/5 text-gray-300 hover:text-white">
                        <i class="fas fa-tachometer-alt mr-2 group-hover:text-[#4cc9f0]"></i> 
                        <span class="font-medium">{{ __('Dashboard') }}</span>
                        <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-0 h-0.5 bg-gradient-to-r from-[#4cc9f0] to-[#4895ef] group-hover:w-3/4 transition-all duration-300"></span>
                    </x-nav-link>

                    <x-nav-link :href="route('Create Transaction')" :active="request()->routeIs('Create Transaction')"
                        class="group relative px-4 py-2 rounded-xl transition-all duration-300 hover:bg-white/5 text-gray-300 hover:text-white">
                        <i class="fas fa-plus-circle mr-2 group-hover:text-[#06d6a0]"></i>
                        <span class="font-medium">{{ __('Create Transaction') }}</span>
                        <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-0 h-0.5 bg-gradient-to-r from-[#06d6a0] to-[#04b484] group-hover:w-3/4 transition-all duration-300"></span>
                    </x-nav-link>

                    <x-nav-link :href="route('transactions.index')" :active="request()->routeIs('transactions.index')"
                        class="group relative px-4 py-2 rounded-xl transition-all duration-300 hover:bg-white/5 text-gray-300 hover:text-white">
                        <i class="fas fa-exchange-alt mr-2 group-hover:text-[#f72585]"></i>
                        <span class="font-medium">{{ __('Transactions') }}</span>
                        <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-0 h-0.5 bg-gradient-to-r from-[#f72585] to-[#b5179e] group-hover:w-3/4 transition-all duration-300"></span>
                    </x-nav-link>
                </div>
                @endauth
            </div>

            <!-- Right Side Of Navbar -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <!-- Settings Dropdown -->
                @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl text-sm font-medium text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white/20 transition-all duration-300 ease-in-out group">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-gradient-to-r from-[#4361ee] to-[#3a0ca3] flex items-center justify-center text-white font-semibold mr-2 shadow-md group-hover:shadow-lg transition-shadow">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="mr-2 font-medium">{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200 text-gray-400 group-hover:text-white" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="py-1 bg-[#1a1a2e] border border-white/10 rounded-lg shadow-xl">
                            <x-dropdown-link :href="route('profile.edit')" class="px-4 py-2 text-gray-300 hover:text-white hover:bg-white/5 transition-colors duration-200">
                                <i class="fas fa-user-circle mr-2 text-[#4cc9f0]"></i> {{ __('Profile') }}
                            </x-dropdown-link>
                            
                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();"
                                        class="px-4 py-2 text-gray-300 hover:text-white hover:bg-white/5 transition-colors duration-200">
                                    <i class="fas fa-sign-out-alt mr-2 text-[#ef476f]"></i> {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
                @else
                <!-- Login/Register Links for guests -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" 
                       class="px-4 py-2 text-gray-300 hover:text-white font-medium transition-colors duration-200 flex items-center group">
                        <i class="fas fa-sign-in-alt mr-2 text-gray-400 group-hover:text-[#4cc9f0] transition-colors"></i> 
                        {{ __('Login') }}
                    </a>
                    
                    @if (Route::has('register'))
                    <a href="{{ route('register') }}" 
                       class="px-4 py-2 bg-gradient-to-r from-[#4361ee] to-[#3a0ca3] text-white font-medium rounded-xl hover:shadow-lg hover:shadow-[#4361ee]/20 transition-all duration-300 flex items-center group">
                        <i class="fas fa-user-plus mr-2 group-hover:scale-110 transition-transform"></i> 
                        {{ __('Register') }}
                    </a>
                    @endif
                </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-300 hover:text-white hover:bg-white/5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white/10 transition-all duration-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-gradient-to-r from-[#1a1a2e] to-[#0f1020] border-t border-white/10">
        @auth
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" 
               class="block px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 transition-colors duration-200 border-l-2 border-transparent hover:border-[#4cc9f0]">
                <i class="fas fa-tachometer-alt mr-3 text-[#4cc9f0]"></i> {{ __('Dashboard') }}
            </a>
            
            <a href="{{ route('Create Transaction') }}" 
               class="block px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 transition-colors duration-200 border-l-2 border-transparent hover:border-[#06d6a0]">
                <i class="fas fa-plus-circle mr-3 text-[#06d6a0]"></i> {{ __('Create Transaction') }}
            </a>
            
            <a href="{{ route('transactions.index') }}" 
               class="block px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 transition-colors duration-200 border-l-2 border-transparent hover:border-[#f72585]">
                <i class="fas fa-exchange-alt mr-3 text-[#f72585]"></i> {{ __('Transactions') }}
            </a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-white/10">
            <div class="px-4 py-3">
                <div class="font-medium text-base text-white">
                    {{ Auth::user()->name }}
                </div>
                <div class="font-medium text-sm text-[#4cc9f0]">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" 
                   class="block px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 transition-colors duration-200">
                    <i class="fas fa-user-circle mr-3 text-[#4cc9f0]"></i> {{ __('Profile') }}
                </a>
                
                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            class="block w-full text-left px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 transition-colors duration-200">
                        <i class="fas fa-sign-out-alt mr-3 text-[#ef476f]"></i> {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
        @else
        <!-- Mobile guest links -->
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('login') }}" 
               class="block px-4 py-3 text-gray-300 hover:text-white hover:bg-white/5 transition-colors duration-200">
                <i class="fas fa-sign-in-alt mr-3 text-[#4cc9f0]"></i> {{ __('Login') }}
            </a>
            
            @if (Route::has('register'))
            <a href="{{ route('register') }}" 
               class="block px-4 py-3 bg-gradient-to-r from-[#4361ee] to-[#3a0ca3] text-white font-medium mx-4 rounded-lg">
                <i class="fas fa-user-plus mr-3"></i> {{ __('Register') }}
            </a>
            @endif
        </div>
        @endauth
    </div>
</nav>

<style>
    /* Active state for navigation links */
    .active {
        background: rgba(255, 255, 255, 0.05) !important;
        color: white !important;
        border-left: 2px solid transparent;
        position: relative;
    }

    /* For desktop active links */
    .sm\:flex .active {
        border-left: none;
    }

    .sm\:flex .active::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 60%;
        height: 2px;
        background: linear-gradient(to right, var(--active-color-1), var(--active-color-2));
        border-radius: 2px;
    }

    /* Set active colors based on route */
    [href*="dashboard"].active {
        --active-color-1: #4cc9f0;
        --active-color-2: #4895ef;
    }

    [href*="Create Transaction"].active {
        --active-color-1: #06d6a0;
        --active-color-2: #04b484;
    }

    [href*="transactions"].active {
        --active-color-1: #f72585;
        --active-color-2: #b5179e;
    }

    /* Smooth transitions */
    * {
        transition-property: color, background-color, border-color, transform, box-shadow;
        transition-duration: 200ms;
        transition-timing-function: ease;
    }

    /* Glass effect */
    .backdrop-blur-sm {
        backdrop-filter: blur(8px);
    }

    /* Shadow effects */
    .shadow-lg {
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    /* Custom scrollbar for dropdown */
    .bg-\[\#1a1a2e\] {
        scrollbar-width: thin;
        scrollbar-color: #4361ee #1a1a2e;
    }

    .bg-\[\#1a1a2e\]::-webkit-scrollbar {
        width: 6px;
    }

    .bg-\[\#1a1a2e\]::-webkit-scrollbar-track {
        background: #1a1a2e;
    }

    .bg-\[\#1a1a2e\]::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #4361ee, #3a0ca3);
        border-radius: 3px;
    }
</style>

<script>
    // Add active state management for mobile
    document.addEventListener('DOMContentLoaded', function() {
        const currentPath = window.location.pathname;
        const mobileLinks = document.querySelectorAll('.sm\\:hidden a[href]');
        
        mobileLinks.forEach(link => {
            const linkPath = new URL(link.href).pathname;
            if (currentPath === linkPath || 
                (currentPath.startsWith(linkPath) && linkPath !== '/')) {
                link.classList.add('active');
                link.classList.add('bg-white/5');
                link.classList.add('text-white');
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const nav = document.querySelector('nav');
            const hamburger = document.querySelector('[x-data] button');
            const isClickInsideNav = nav.contains(event.target);
            const isClickOnHamburger = hamburger && hamburger.contains(event.target);
            
            if (!isClickInsideNav && !isClickOnHamburger && Alpine.$data(nav).open) {
                Alpine.$data(nav).open = false;
            }
        });
    });

    // Add smooth hover effects
    document.querySelectorAll('a').forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-1px)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
</script>