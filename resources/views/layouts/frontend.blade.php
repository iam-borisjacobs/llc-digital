<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
        <title>@hasSection('title')@yield('title')@else{{ config('app.name', 'Digital Ascension Group') }}@endif</title>
        <meta name="description" content="@hasSection('meta_description')@yield('meta_description')@elseDigital Ascension Group — Wealth management, crypto estate planning, and family office services.@endif">
        <link rel="canonical" href="{{ url()->current() }}">
        <link rel="icon" href="{{ asset('front-img/logo-icon.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:300,400,500,600,700,800|playfair-display:400,400i,600,600i,700&display=swap" rel="stylesheet" />
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="welcome-page font-sans antialiased text-gray-900 bg-[#fafafa] selection:bg-[#202736] selection:text-white flex flex-col min-h-screen overflow-x-hidden">

        <!-- TOP BAR -->
        <div class="bg-white border-b border-gray-100 py-3 md:py-2">
            <!-- Mobile Top Bar -->
            <div class="max-w-[1350px] mx-auto px-4 flex md:hidden justify-between items-center text-[14px] text-gray-500">
                <div class="flex items-center gap-4">
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
                <div class="flex items-center gap-5">
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-solid fa-magnifying-glass"></i></a>
                    <a href="{{ route('contact') }}" class="bg-[#202736] text-white px-3 py-1.5 rounded-md text-[11px] font-bold">Contact Us</a>
                </div>
            </div>

            <!-- Desktop Top Bar -->
            <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8 hidden md:flex justify-end items-center gap-6 text-[12px] font-medium text-gray-600">
                <a href="{{ route('get-consultation') }}" class="flex items-center gap-2 hover:text-[#202736] transition-colors">
                    <i class="fa-solid fa-mobile-screen"></i> Schedule a Call
                </a>
                <div class="flex items-center gap-4">
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-solid fa-magnifying-glass"></i></a>
                </div>
            </div>
        </div>

        <!-- MAIN NAVIGATION -->
        <nav class="bg-white sticky top-0 z-50 shadow-sm relative">
            <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-4 lg:pt-2 lg:pb-4">
                    <!-- Left Side: Logo & Menu -->
                    <div class="flex items-center">
                        <!-- Logo -->
                        <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center">
                            <img src="{{ asset('front-img/logo-icon.png') }}" alt="DAG Logo" class="h-[45px] lg:h-[85px] w-auto">
                        </a>

                        <!-- Vertical Divider -->
                        <div class="hidden lg:block h-[45px] w-[2px] bg-gray-200 mx-6"></div>

                        <!-- Desktop Menu -->
                        <div class="hidden lg:flex items-center space-x-8 text-[16px] font-bold text-[#334155]">
                            <a href="{{ route('home') }}" class="hover:text-gray-900 transition-colors">Home</a>
                            
                            <!-- Dropdown 1 -->
                            <div class="relative nav-group cursor-pointer py-6">
                                <span class="flex items-center gap-1.5 hover:text-gray-900 transition-colors">
                                    Our Services <i class="nav-chevron fa-solid fa-chevron-down text-[10px] ml-0.5"></i>
                                </span>
                                <!-- Active indicator underline -->
                                <div class="absolute bottom-4 left-0 w-full h-[2px] bg-[#202736] scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></div>
                                
                                <!-- Dropdown Panel -->
                                <div class="nav-dropdown absolute left-0 top-full w-[280px] bg-white shadow-[0_8px_30px_rgba(0,0,0,0.10)] border border-gray-100 rounded-xl py-2 mt-1 z-50">
                                    <a href="{{ route('services') }}" class="flex items-center gap-3 px-5 py-3.5 text-[13px] text-[#475569] font-medium hover:bg-[#fafafa] hover:text-[#202736] transition-colors">
                                        <i class="fa-regular fa-file-lines text-[14px] text-[#94a3b8] w-5 text-center flex-shrink-0"></i>
                                        All Services
                                    </a>
                                    <a href="{{ route('digital-asset-llc-formation') }}" class="flex items-center gap-3 px-5 py-3.5 text-[13px] text-[#475569] font-medium hover:bg-[#fafafa] hover:text-[#202736] transition-colors">
                                        <i class="fa-regular fa-file-lines text-[14px] text-[#94a3b8] w-5 text-center flex-shrink-0"></i>
                                        Digital Asset LLC Formation
                                    </a>
                                    <a href="{{ route('basic-living-trust') }}" class="flex items-center gap-3 px-5 py-3.5 text-[13px] text-[#475569] font-medium hover:bg-[#fafafa] hover:text-[#202736] transition-colors">
                                        <i class="fa-regular fa-file-lines text-[14px] text-[#94a3b8] w-5 text-center flex-shrink-0"></i>
                                        Basic Living Trust Formation
                                    </a>
                                    <a href="{{ route('enhanced-estate-plan-trust') }}" class="flex items-center gap-3 px-5 py-3.5 text-[13px] text-[#475569] font-medium hover:bg-[#fafafa] hover:text-[#202736] transition-colors">
                                        <i class="fa-regular fa-file-lines text-[14px] text-[#94a3b8] w-5 text-center flex-shrink-0"></i>
                                        Enhanced Estate Plan & Trust
                                    </a>
                                    <a href="{{ route('crypto-tax') }}" class="flex items-center gap-3 px-5 py-3.5 text-[13px] text-[#475569] font-medium hover:bg-[#fafafa] hover:text-[#202736] transition-colors">
                                        <i class="fa-solid fa-layer-group text-[14px] text-[#94a3b8] w-5 text-center flex-shrink-0"></i>
                                        Tax Support for Crypto Investors
                                    </a>
                                    <a href="{{ route('family-office-concierge') }}" class="flex items-center gap-3 px-5 py-3.5 text-[13px] text-[#475569] font-medium hover:bg-[#fafafa] hover:text-[#202736] transition-colors">
                                        <i class="fa-solid fa-user-tie text-[14px] text-[#94a3b8] w-5 text-center flex-shrink-0"></i>
                                        Family Office Concierge Services
                                    </a>
                                </div>
                            </div>

                            <!-- Dropdown 2 -->
                            <div class="relative nav-group cursor-pointer py-6">
                                <span class="flex items-center gap-1.5 hover:text-gray-900 transition-colors">
                                    Crypto Wealth Management <i class="nav-chevron fa-solid fa-chevron-down text-[10px] ml-0.5"></i>
                                </span>
                                <!-- Active indicator underline -->
                                <div class="absolute bottom-4 left-0 w-full h-[2px] bg-[#202736] scale-x-0 transition-transform origin-left"></div>
                                
                                <!-- Dropdown Panel -->
                                <div class="nav-dropdown absolute left-0 top-full w-[280px] bg-white shadow-[0_8px_30px_rgba(0,0,0,0.10)] border border-gray-100 rounded-xl py-2 mt-1 z-50">
                                    <a href="{{ route('wealth-management') }}" class="flex items-center gap-3 px-5 py-3.5 text-[13px] text-[#475569] font-medium hover:bg-[#fafafa] hover:text-[#202736] transition-colors">
                                        <i class="fa-solid fa-chart-pie text-[14px] text-[#94a3b8] w-5 text-center flex-shrink-0"></i>
                                        Wealth Management Services
                                    </a>
                                    <a href="{{ route('digital-asset-custody') }}" class="flex items-center gap-3 px-5 py-3.5 text-[13px] text-[#475569] font-medium hover:bg-[#fafafa] hover:text-[#202736] transition-colors">
                                        <i class="fa-solid fa-vault text-[14px] text-[#94a3b8] w-5 text-center flex-shrink-0"></i>
                                        Digital Asset Custody
                                    </a>
                                    <a href="#" class="flex items-center gap-3 px-5 py-3.5 text-[13px] text-[#475569] font-medium hover:bg-[#fafafa] hover:text-[#202736] transition-colors">
                                        <i class="fa-solid fa-file-invoice-dollar text-[14px] text-[#94a3b8] w-5 text-center flex-shrink-0"></i>
                                        Financial Planning
                                    </a>
                                </div>
                            </div>

                            <a href="{{ route('about') }}" class="hover:text-gray-900 transition-colors">About Us</a>
                            <a href="{{ route('blog') }}" class="hover:text-gray-900 transition-colors">Blog</a>
                            <a href="{{ route('get-consultation') }}" class="hover:text-gray-900 transition-colors">Get a Consultation</a>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <div class="hidden lg:flex items-center">
                        <a href="{{ route('contact') }}" class="bg-[#202736] hover:bg-[#111827] text-white px-5 py-2.5 rounded-md text-[12px] font-bold transition-colors flex items-center gap-2 shadow-sm">
                            <i class="fa-regular fa-envelope"></i> Contact Us
                        </a>
                    </div>
                    
                    <!-- Mobile Hamburger -->
                    <div class="lg:hidden flex items-center">
                        <button id="mobile-menu-btn" class="text-[#475569] hover:text-[#111827] focus:outline-none">
                            <i class="fa-solid fa-bars text-[28px]"></i>
                        </button>
                    </div>
                </div>

                <!-- Mobile Menu Dropdown -->
                <div id="mobile-menu" class="hidden lg:hidden border-t border-gray-100 bg-white absolute left-0 right-0 w-full shadow-xl pb-6 px-6 z-50">
                    <div class="flex flex-col text-[15px] font-bold text-[#202736]">
                        <a href="{{ route('home') }}" class="py-4 border-b border-gray-100 hover:text-gray-600 transition-colors">Home</a>
                        
                        <!-- Mobile Dropdown 1 -->
                        <div class="border-b border-gray-100">
                            <button id="mobile-dropdown-btn-1" class="w-full flex items-center justify-between py-4 hover:text-gray-600 transition-colors focus:outline-none">
                                <span>Our Services</span>
                                <i id="mobile-chevron-1" class="fa-solid fa-chevron-down text-[12px] transition-transform duration-200"></i>
                            </button>
                            <div id="mobile-dropdown-content-1" class="hidden flex-col space-y-3 pb-4 pl-4 border-l-2 border-gray-100 ml-2 mb-2 text-[14px] font-medium text-[#475569]">
                                <a href="{{ route('services') }}" class="hover:text-[#202736] transition-colors">All Services</a>
                                <a href="{{ route('digital-asset-llc-formation') }}" class="hover:text-[#202736] transition-colors">Digital Asset LLC Formation</a>
                                <a href="{{ route('basic-living-trust') }}" class="hover:text-[#202736] transition-colors">Living Trust Formation</a>
                                <a href="{{ route('crypto-tax') }}" class="hover:text-[#202736] transition-colors">Tax Support for Crypto Investors</a>
                                <a href="{{ route('family-office-concierge') }}" class="hover:text-[#202736] transition-colors">Family Office Concierge Services</a>
                            </div>
                        </div>

                        <!-- Mobile Dropdown 2 -->
                        <div class="border-b border-gray-100">
                            <button id="mobile-dropdown-btn-2" class="w-full flex items-center justify-between py-4 hover:text-gray-600 transition-colors focus:outline-none">
                                <span>Crypto Wealth Management</span>
                                <i id="mobile-chevron-2" class="fa-solid fa-chevron-down text-[12px] transition-transform duration-200"></i>
                            </button>
                            <div id="mobile-dropdown-content-2" class="hidden flex-col space-y-3 pb-4 pl-4 border-l-2 border-gray-100 ml-2 mb-2 text-[14px] font-medium text-[#475569]">
                                <a href="{{ route('wealth-management') }}" class="hover:text-[#202736] transition-colors">Wealth Management Services</a>
                                <a href="{{ route('digital-asset-custody') }}" class="hover:text-[#202736] transition-colors">Digital Asset Custody</a>
                                <a href="#" class="hover:text-[#202736] transition-colors">Financial Planning</a>
                            </div>
                        </div>

                        <a href="{{ route('about') }}" class="py-4 border-b border-gray-100 hover:text-gray-600 transition-colors">About Us</a>
                        <a href="{{ route('blog') }}" class="py-4 border-b border-gray-100 hover:text-gray-600 transition-colors">Blog</a>
                        <a href="{{ route('get-consultation') }}" class="py-4 border-b border-gray-100 hover:text-gray-600 transition-colors">Get a Consultation</a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- MAIN CONTENT -->
        <main class="flex-grow">
            @yield('content')
        </main>

        <!-- PRE-FOOTER NAV -->
        <section class="py-12 bg-white">
            <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                    <!-- Card 1 -->
                    <div class="bg-[#18181b] p-[10px] rounded-[18px]">
                        <a href="{{ route('contact') }}" class="h-[72px] bg-[#f3f3f3] rounded-[14px] px-[28px] flex items-center justify-between group hover:bg-[#e5e5e5] transition-colors">
                            <span class="font-bold text-[#1f2937] text-[15px]">Get in touch with us</span>
                            <i class="fa-solid fa-chevron-right text-[12px] text-[#4b5563]"></i>
                        </a>
                    </div>
                    <!-- Card 2 -->
                    <div class="bg-[#18181b] p-[10px] rounded-[18px]">
                        <a href="{{ route('services') }}" class="h-[72px] bg-[#f3f3f3] rounded-[14px] px-[28px] flex items-center justify-between group hover:bg-[#e5e5e5] transition-colors">
                            <span class="font-bold text-[#1f2937] text-[15px]">Our services</span>
                            <i class="fa-solid fa-chevron-right text-[12px] text-[#4b5563]"></i>
                        </a>
                    </div>
                    <!-- Card 3 -->
                    <div class="bg-[#18181b] p-[10px] rounded-[18px]">
                        <a href="{{ route('about') }}" class="h-[72px] bg-[#f3f3f3] rounded-[14px] px-[28px] flex items-center justify-between group hover:bg-[#e5e5e5] transition-colors">
                            <span class="font-bold text-[#1f2937] text-[15px]">Our Team</span>
                            <i class="fa-solid fa-chevron-right text-[12px] text-[#4b5563]"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="bg-white pt-16 pb-0">
            <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Main footer grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-12 mb-20">

                    <!-- Left: Logo & Socials -->
                    <div class="flex flex-col">
                        <!-- Logo: full image -->
                        <a href="{{ route('home') }}" class="block mb-10">
                            <img src="{{ asset('front-img/logo-full.png') }}" alt="Digital Ascension Group" class="h-[90px] w-auto">
                        </a>

                        <p class="text-[13px] font-semibold text-[#6b7280] mb-4">Follow us on socials</p>
                        <div class="flex gap-3">
                            <a href="#" class="w-[38px] h-[38px] rounded-lg border border-gray-200 bg-gray-50 flex items-center justify-center text-[#6b7280] hover:bg-gray-100 transition-colors text-[15px]">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="w-[38px] h-[38px] rounded-lg border border-gray-200 bg-gray-50 flex items-center justify-center text-[#6b7280] hover:bg-gray-100 transition-colors text-[15px]">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                            <a href="#" class="w-[38px] h-[38px] rounded-lg border border-gray-200 bg-gray-50 flex items-center justify-center text-[#6b7280] hover:bg-gray-100 transition-colors text-[15px]">
                                <i class="fa-brands fa-x-twitter"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Right: Contact Info -->
                    <div class="flex flex-col max-w-sm lg:ml-auto w-full">
                        <!-- Address -->
                        <div class="flex items-start gap-4 mb-8">
                            <i class="fa-solid fa-location-dot text-[#9ca3af] text-[18px] mt-1"></i>
                            <div>
                                <h5 class="text-[14px] font-semibold text-[#374151] mb-2">DALLAS</h5>
                                <p class="text-[13px] text-[#6b7280] leading-relaxed">
                                    5910 N Central Expressway<br>
                                    Suite 1450<br>
                                    Dallas, TX 75206
                                </p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-center gap-4 mb-4">
                            <i class="fa-regular fa-envelope text-[#9ca3af] text-[18px] w-[18px] text-center"></i>
                            <a href="mailto:info@digitalfamilyoffice.io" class="text-[13px] text-[#4b5563] hover:text-[#111827] transition-colors">
                                info@digitalfamilyoffice.io
                            </a>
                        </div>

                        <!-- Phone -->
                        <div class="flex items-center gap-4 mb-10">
                            <i class="fa-solid fa-phone text-[#9ca3af] text-[16px] w-[18px] text-center"></i>
                            <div class="flex items-center gap-2">
                                <a href="tel:3073092027" class="text-[13px] text-[#4b5563] hover:text-[#111827] transition-colors">
                                    (307) 309-2027
                                </a>
                                <i class="fa-solid fa-phone text-[#22c55e] text-[12px] ml-1"></i>
                            </div>
                        </div>

                        <!-- CTA Buttons -->
                        <div class="flex flex-col gap-3">
                            <a href="{{ route('contact') }}" class="w-full py-[14px] border border-gray-200 rounded-full text-[13px] font-medium text-[#4b5563] hover:bg-gray-50 hover:text-[#111827] transition-colors flex items-center justify-center gap-2">
                                <span class="text-[#9ca3af] mr-1">&rarr;</span> Contact Form
                            </a>
                            <a href="{{ route('get-consultation') }}" class="w-full py-[14px] border border-gray-200 rounded-full text-[13px] font-medium text-[#4b5563] hover:bg-gray-50 hover:text-[#111827] transition-colors flex items-center justify-center gap-2">
                                <span class="text-[#9ca3af] mr-1">&rarr;</span> Private Consultation
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Legal Disclaimer -->
                <div class="border-t border-gray-100 pt-8 pb-8">
                    <p class="text-[10px] text-gray-400 leading-relaxed text-justify">
                        DAG is affiliated with Digital Wealth Partners and Xure Legacy. Digital Wealth Partners is a Registered Investment Adviser (RIA) firm licensed to provide investment advisory services. Insurance-related services are handled through Xure Legacy, a licensed Insurance agency. Any discussions or references to investment advisory or insurance services on this site are directed to these affiliated entities, which are solely responsible for providing those services in accordance with applicable regulations. The information blog articles on this site are for educational purposes only and is not financial, legal, or investment advice. While we strive for accuracy, we make no guarantees about the reliability or completeness of the content. Digital asset investments may be speculative and volatile. Market conditions, regulatory environments, and technology changes can significantly impact their value and associated risks. Readers should conduct their own research and consult a qualified financial advisor or legal professional before making investment decisions. We do not endorse any specific cryptocurrency, investment strategy, or exchange mentioned in published articles. The examples are illustrative and may not reflect actual market conditions. Investing in cryptocurrencies involves the risk of loss and may not be suitable for all investors. By using published articles, you agree to hold Digital Ascension Group and its associated parties harmless from any claims, losses, or liabilities arising from your reliance on the information provided. Always exercise caution and use your best judgment in investment activities. We reserve the right to update or modify this disclaimer at any time without prior notice.
                    </p>
                </div>

                <!-- Bottom bar -->
                <div class="border-t border-gray-100 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div class="flex items-center gap-4 text-[11px] text-gray-400">
                        <a href="#" class="hover:text-gray-700 transition-colors">sitemap</a>
                        <span>·</span>
                        <a href="{{ route('terms') }}" class="hover:text-gray-700 transition-colors">terms and conditions</a>
                        <span>·</span>
                        <a href="{{ route('privacy') }}" class="hover:text-gray-700 transition-colors">privacy policy</a>
                    </div>
                    <button onclick="window.scrollTo({top:0,behavior:'smooth'})" class="w-9 h-9 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 hover:bg-gray-200 transition-colors">
                        <i class="fa-solid fa-chevron-up text-[10px]"></i>
                    </button>
                </div>

            </div>
        </footer>
    </body>
</html>
