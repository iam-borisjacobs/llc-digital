<nav x-data="{ open: false }" class="sticky top-0 z-50 shadow-sm border-b border-gray-200">

    <!-- Top Bar -->
        <div class="hidden lg:block border-b border-gray-100 py-2">

        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 flex justify-end items-center gap-6 text-[12px] font-medium text-gray-600">
            <a href="#" class="flex items-center gap-2 hover:text-black transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                Schedule a Call
            </a>
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-black transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                </a>
                <a href="#" class="hover:text-black transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                </a>
                <a href="#" class="hover:text-black transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.982 0h-4.968v16h4.969v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.988v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z"/></svg>
                </a>
            </div>
            <button class="hover:text-black transition-colors border-l border-gray-200 pl-6 ml-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </button>
        </div>
    </div>

    <!-- Main Navbar -->
    <div class="bg-white">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-[88px]">
                <!-- Left Side: Logo and Links -->
                <div class="flex items-center gap-8 h-full">
                    <!-- Logo -->
                    <a href="/" class="flex-shrink-0 flex items-center pr-8 lg:border-r border-gray-200 h-full">
                        <img src="{{ \App\Helpers\Branding::logo() }}" alt=" . \App\Helpers\Branding::name() . " class="h-16 w-auto">
                    </a>
                    
                    <!-- Main Nav Links -->
                    <div class="hidden lg:flex items-center space-x-7">
                        <a href="{{ route('home') }}" class="text-[13px] font-bold text-black hover:text-blue-600 transition-colors" style="color: black !important;">Home</a>

                        {{-- Our Services dropdown --}}
                        <div class="relative" x-data="{ servicesOpen: false }" @mouseenter="servicesOpen = true" @mouseleave="servicesOpen = false">
                            <a href="{{ route('services') }}" class="text-[13px] font-bold text-black hover:text-blue-600 transition-colors flex items-center gap-1" style="color: black !important;">
                                Our Services
                                <svg class="w-3 h-3 mt-0.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </a>
                            <div x-show="servicesOpen" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"
                                 class="absolute top-full left-0 mt-2 w-[240px] bg-white border border-gray-100 rounded-xl shadow-lg py-2 z-50">
                                <a href="{{ route('services') }}" class="flex items-center gap-3 px-4 py-3 text-[12px] font-semibold text-gray-700 hover:bg-gray-50 hover:text-[#0066cc] transition-colors">
                                    <i class="fa-solid fa-layer-group text-[#0066cc] text-[11px] w-4"></i> All Services
                                </a>
                                <div class="h-px bg-gray-100 mx-4"></div>
                                <a href="{{ route('digital-asset-custody') }}" class="flex items-center gap-3 px-4 py-3 text-[12px] font-semibold text-gray-700 hover:bg-gray-50 hover:text-[#0066cc] transition-colors">
                                    <i class="fa-solid fa-vault text-[#0066cc] text-[11px] w-4"></i> Digital Asset Custody
                                </a>
                                <a href="{{ route('wealth-management') }}" class="flex items-center gap-3 px-4 py-3 text-[12px] font-semibold text-gray-700 hover:bg-gray-50 hover:text-[#0066cc] transition-colors">
                                    <i class="fa-solid fa-chart-pie text-[#0066cc] text-[11px] w-4"></i> Wealth Management
                                </a>
                                <a href="{{ route('digital-asset-llc-formation') }}" class="flex items-center gap-3 px-4 py-3 text-[12px] font-semibold text-gray-700 hover:bg-gray-50 hover:text-[#0066cc] transition-colors">
                                    <i class="fa-solid fa-file-contract text-[#0066cc] text-[11px] w-4"></i> LLC Formation
                                </a>
                                <a href="{{ route('family-office-concierge') }}" class="flex items-center gap-3 px-4 py-3 text-[12px] font-semibold text-gray-700 hover:bg-gray-50 hover:text-[#0066cc] transition-colors">
                                    <i class="fa-solid fa-user-tie text-[#0066cc] text-[11px] w-4"></i> Family Office Concierge
                                </a>
                                <div class="h-px bg-gray-100 mx-4"></div>
                                <a href="{{ route('get-consultation') }}" class="flex items-center gap-3 px-4 py-3 text-[12px] font-semibold text-gray-700 hover:bg-gray-50 hover:text-[#0066cc] transition-colors">
                                    <i class="fa-regular fa-calendar text-[#0066cc] text-[11px] w-4"></i> Get a Consultation
                                </a>
                            </div>
                        </div>

                        <a href="{{ route('who-we-serve') }}" class="text-[13px] font-bold text-black hover:text-blue-600 transition-colors" style="color: black !important;">Who We Serve</a>
                        <a href="{{ route('about') }}" class="text-[13px] font-bold text-black hover:text-blue-600 transition-colors" style="color: black !important;">About Us</a>
                        <a href="{{ route('blog') }}" class="text-[13px] font-bold text-black hover:text-blue-600 transition-colors" style="color: black !important;">Blog</a>
                        <a href="{{ route('get-consultation') }}" class="text-[13px] font-bold text-black hover:text-blue-600 transition-colors" style="color: black !important;">Get a Consultation</a>
                        <a href="{{ route('contact') }}" class="text-[13px] font-bold text-black hover:text-blue-600 transition-colors" style="color: black !important;">Contact Us</a>
                    </div>
                </div>

                <!-- Right Side: Login Button -->
                <div class="hidden lg:flex items-center">
                    <a href="{{ route('login') }}" class="flex items-center gap-2 px-6 py-3 bg-[#0066cc] hover:bg-blue-600 text-white text-[12px] font-bold rounded transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        Login
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="lg:hidden flex items-center">
                    <button @click="open = ! open" class="text-gray-600 hover:text-black focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="hidden lg:block border-b border-gray-100 py-2 bg-white">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 flex justify-end items-center gap-6 text-[12px] font-medium text-gray-600">
           
        </div>
    </div>

    <!-- Mobile Menu -->
   <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden border-t border-gray-100 bg-white shadow-lg absolute w-full">
        <div class="px-4 pt-2 pb-6 space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2 text-base font-bold text-gray-800 hover:text-black hover:bg-gray-50 rounded-md">Home</a>
            <a href="{{ route('services') }}" class="block px-3 py-2 text-base font-bold text-gray-800 hover:text-black hover:bg-gray-50 rounded-md">Our Services</a>
            <a href="{{ route('digital-asset-llc-formation') }}" class="block pl-8 px-3 py-2 text-[13px] font-semibold text-[#0066cc] hover:text-blue-700 hover:bg-blue-50 rounded-md">&#8627; LLC Formation</a>
            <a href="{{ route('digital-asset-custody') }}" class="block pl-8 px-3 py-2 text-[13px] font-semibold text-gray-600 hover:text-black hover:bg-gray-50 rounded-md">&#8627; Digital Asset Custody</a>
            <a href="{{ route('wealth-management') }}" class="block pl-8 px-3 py-2 text-[13px] font-semibold text-gray-600 hover:text-black hover:bg-gray-50 rounded-md">&#8627; Wealth Management</a>
            <a href="{{ route('family-office-concierge') }}" class="block pl-8 px-3 py-2 text-[13px] font-semibold text-gray-600 hover:text-black hover:bg-gray-50 rounded-md">&#8627; Family Office Concierge</a>
            <a href="{{ route('who-we-serve') }}" class="block px-3 py-2 text-base font-bold text-gray-800 hover:text-black hover:bg-gray-50 rounded-md">Who We Serve</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 text-base font-bold text-gray-800 hover:text-black hover:bg-gray-50 rounded-md">About Us</a>
            <a href="{{ route('blog') }}" class="block px-3 py-2 text-base font-bold text-gray-800 hover:text-black hover:bg-gray-50 rounded-md">Blog</a>
            <a href="{{ route('get-consultation') }}" class="block px-3 py-2 text-base font-bold text-gray-800 hover:text-black hover:bg-gray-50 rounded-md">Get a Consultation</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 text-base font-bold text-gray-800 hover:text-black hover:bg-gray-50 rounded-md">Contact Us</a>
            <div class="mt-4 px-3">
                <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 w-full px-6 py-3 bg-[#0066cc] hover:bg-blue-600 text-white text-[13px] font-bold rounded transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    Login
                </a>
            </div>
        </div>
    </div>
</nav>
