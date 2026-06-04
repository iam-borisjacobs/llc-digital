<nav x-data="{ open: false, userOpen: false }" class="bg-[#151c2c] border-b border-slate-800/80 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-14 items-center">

            <!-- Left: Logo -->
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ \App\Helpers\Branding::logo() }}" alt="DAG" class="h-7 w-7">
                    <span class="text-white font-semibold text-[15px] tracking-wide">{{ \App\Helpers\Branding::abbr() }} for Business</span>
                </a>
            </div>

            <!-- Right Side Controls -->
            <div class="flex items-center gap-2 sm:gap-5">
            
                <!-- Desktop Links -->
                <div class="hidden sm:flex items-center gap-5">
    
                    <!-- Home Link -->
                    <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-300 hover:text-white transition-colors">
                        Home
                    </a>
    
                    <!-- Welcome Dropdown -->
                    <div class="relative" x-data="{ userOpen: false }">
                        <button @click="userOpen = !userOpen"
                                class="flex items-center gap-2 text-sm font-medium text-gray-200 hover:text-white transition-colors focus:outline-none">
                            Welcome, {{ Auth::user()->name }}
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="userOpen" @click.outside="userOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-52 bg-[#1e2738] border border-slate-700 rounded-xl shadow-2xl z-50 overflow-hidden"
                             style="display: none;">
                            <div class="px-4 py-3 border-b border-slate-700/60">
                                <p class="text-xs font-semibold text-white">{{ Auth::user()->name }}</p>
                                <p class="text-[11px] text-gray-400 truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-gray-300 hover:bg-slate-700/50 hover:text-white transition-colors">
                                Profile Settings
                            </a>
                            <a href="{{ route('wallet.assets') }}" class="block px-4 py-2.5 text-sm text-gray-300 hover:bg-slate-700/50 hover:text-white transition-colors">
                                My Wallet
                            </a>
                            <a href="{{ route('onboarding.step', 1) }}" class="block px-4 py-2.5 text-sm text-gray-300 hover:bg-slate-700/50 hover:text-white transition-colors">
                                Start New LLC
                            </a>
                            <div class="border-t border-slate-700/60">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-400 hover:bg-red-900/20 hover:text-red-300 transition-colors">
                                        Log Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
    
                    <!-- {{ \App\Helpers\Branding::abbr() }} Trading Button -->
                    <a href="#" class="flex items-center gap-1.5 bg-[#0088cc] hover:bg-[#0099e6] text-white text-xs font-bold px-3.5 py-2 rounded-md transition-colors">
                        {{ \App\Helpers\Branding::abbr() }} Trading
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                </div> <!-- End Desktop Links -->
    
                <!-- Theme Toggle -->
                <button id="theme-toggle" onclick="toggleTheme()"
                        class="text-gray-400 hover:text-gray-200 transition-colors p-1 rounded-md" title="Toggle light/dark mode">
                    <!-- Sun (shown in dark mode to switch to light) -->
                    <svg id="theme-toggle-sun" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <!-- Moon (shown in light mode to switch to dark) -->
                    <svg id="theme-toggle-moon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
    
                <!-- Mobile Hamburger -->
                <div class="sm:hidden">
                    <button @click="open = !open" class="text-gray-400 hover:text-white p-2 rounded-md transition-colors">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden border-t border-slate-800">
        <div class="px-4 py-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-slate-700/40 rounded-lg transition-colors">Home</a>
            <a href="{{ route('onboarding.step', 1) }}" class="block px-3 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-slate-700/40 rounded-lg transition-colors">Start New LLC</a>
            <a href="{{ route('wallet.assets') }}" class="block px-3 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-slate-700/40 rounded-lg transition-colors">My Wallet</a>
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm font-medium text-gray-300 hover:text-white hover:bg-slate-700/40 rounded-lg transition-colors">Profile Settings</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 text-sm font-medium text-red-400 hover:bg-red-900/20 rounded-lg transition-colors">Log Out</button>
            </form>
        </div>
    </div>
</nav>
