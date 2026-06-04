@extends('layouts.frontend')

@section('content')
<!-- HERO SECTION -->
<section class="relative bg-[#eeeef0] pt-16 pb-28 overflow-hidden">
    <!-- Background Skyline — right side only -->
    <div class="absolute inset-y-0 right-0 w-[55%] z-0 opacity-[0.12]" style="background-image: url('{{ asset('front-img/tax-information-digital-ascension-group-crypto-taxes-2048x1291.jpg') }}'); background-size: cover; background-position: left center; filter: grayscale(100%);"></div>
    
    <div class="relative z-10 max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-[620px]">
            <!-- Rating -->
            <div class="inline-flex flex-col items-start border border-gray-200 rounded-xl px-5 py-2.5 mb-8 bg-white shadow-sm">
                <div class="flex text-[#1e293b] mb-0.5 gap-1">
                    <i class="fa-solid fa-star text-[13px]"></i>
                    <i class="fa-solid fa-star text-[13px]"></i>
                    <i class="fa-solid fa-star text-[13px]"></i>
                    <i class="fa-solid fa-star text-[13px]"></i>
                    <i class="fa-solid fa-star text-[13px]"></i>
                </div>
                <span class="text-[11px] font-medium text-[#64748b]">Five Star Service</span>
            </div>

            <!-- Headline -->
            <div class="mb-5">
                <h1 class="text-[42px] sm:text-[52px] leading-[1.1] font-bold text-[#1e293b] tracking-tight mb-5">
                    Your digital assets,<br>structured like real wealth
                </h1>
                <!-- Full-width Gold Line -->
                <div class="h-[3.5px] w-full bg-[#b8933f]"></div>
            </div>

            <!-- Subheadline & Body -->
            <h3 class="text-[15px] font-semibold text-[#334155] mb-2 mt-5">
                Institutional-grade crypto services
            </h3>
            <p class="text-[12px] text-[#94a3b8] mb-10 leading-[1.85]">
                DAG runs the operational layer behind serious crypto wealth, so clients with significant digital holdings have clarity and unified support.
            </p>

            <!-- Buttons -->
            <div class="flex flex-row items-center justify-center sm:justify-start gap-3 sm:gap-4 mb-6">
                <a href="{{ route('services') }}" class="px-5 sm:px-8 py-3 bg-[#1e293b] hover:bg-[#0f172a] text-white font-semibold rounded-full text-[11px] sm:text-[12px] transition-colors flex items-center gap-2 shadow-sm">
                    <span class="text-[14px] leading-none">&rarr;</span> Client Services
                </a>
                <a href="{{ route('wealth-management') }}" class="px-5 sm:px-8 py-3 bg-[#1e293b] hover:bg-[#0f172a] text-white font-semibold rounded-full text-[11px] sm:text-[12px] transition-colors flex items-center gap-2 shadow-sm">
                    <span class="text-[14px] leading-none">&rarr;</span> Wealth Management
                </a>
            </div>

            <!-- Trusted By -->
            <p class="text-[10px] font-semibold text-[#c8d0da] uppercase tracking-[0.2em] text-center sm:text-left">
                Trusted by thousands of clients
            </p>
        </div>
    </div>
</section>

<!-- BOOK CONSULTATION BANNER -->
<section class="relative z-20 w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 mb-10 mt-8">
    <!-- Mobile: vertical stack (line → card → line) -->
    <div class="md:hidden">
        <div class="h-[3px] bg-[#1e293b] rounded-full mb-5"></div>
        <div class="bg-white rounded-[12px] shadow-sm border border-gray-200">
            <div class="flex flex-col items-center justify-center py-6 px-5 gap-2">
                <i class="fa-solid fa-phone-volume text-[#64748b] text-[26px] mb-1"></i>
                <p class="text-[12px] text-[#94a3b8] font-medium">Book Your Initial Consultation Now</p>
                <a href="{{ route('get-consultation') }}" class="text-[13px] font-bold text-[#1e293b] hover:text-[#475569] flex items-center gap-1.5 transition-colors">
                    Schedule Consultation <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </div>
        </div>
        <div class="h-[3px] bg-[#1e293b] rounded-full mt-5"></div>
    </div>
    <!-- Desktop: horizontal row (line — card — line) -->
    <div class="hidden md:flex items-center gap-8">
        <div class="flex-1 h-[3px] bg-[#1e293b] rounded-full"></div>
        <div class="bg-white rounded-[12px] shadow-sm border border-gray-200 max-w-[600px] w-full shrink-0">
            <div class="flex items-center justify-between p-1">
                <div class="flex items-center gap-4 px-5 py-2 flex-1">
                    <i class="fa-solid fa-phone-volume text-[#334155] text-[18px]"></i>
                    <input type="text" placeholder="Book Your Initial Consultation Now" class="w-full bg-transparent border-none focus:ring-0 text-[11px] font-bold text-gray-400 placeholder-gray-400 outline-none">
                </div>
                <a href="{{ route('get-consultation') }}" class="whitespace-nowrap text-[#1e293b] hover:text-[#475569] px-6 py-2.5 text-[11px] font-bold transition-colors flex items-center gap-2 border-l border-gray-200">
                    Schedule Consultation <i class="fa-solid fa-chevron-right text-[9px]"></i>
                </a>
            </div>
        </div>
        <div class="flex-1 h-[3px] bg-[#1e293b] rounded-full"></div>
    </div>
</section>

<!-- CARDS SECTION -->
<section class="py-12 bg-[#fafafa]">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Card 1: DAG -->
            <div class="bg-[#f4f5f7] rounded-[24px] p-4 sm:p-6 lg:p-8 border border-gray-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)]">
                <div class="h-[280px] w-full rounded-[16px] overflow-hidden shadow-sm border border-gray-200 bg-white mb-6">
                    <img src="{{ asset('front-img/DAG-private-client-box-bg.jpg') }}" alt="DAG Private Client" class="w-full h-full object-cover">
                </div>
                <div class="text-center px-4">
                    <h3 class="text-[14px] font-bold text-[#111827] mb-1.5">DAG Private Client Services</h3>
                    <p class="text-[11px] text-[#64748b] font-medium mb-6">Structure and support for digital asset holders</p>
                    <a href="{{ route('family-office-concierge') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0a0a0a] hover:bg-black text-white font-bold rounded-md text-[10px] transition-colors shadow-md">
                        Learn More <i class="fa-solid fa-square text-[8px] text-[#e2e8f0]"></i>
                    </a>
                </div>
            </div>

            <!-- Card 2: DWP -->
            <div class="bg-[#f4f5f7] rounded-[24px] p-4 sm:p-6 lg:p-8 border border-gray-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)]">
                <div class="h-[280px] w-full rounded-[16px] overflow-hidden shadow-sm border border-gray-200 bg-white mb-6">
                    <img src="{{ asset('front-img/dwp-box-bg.jpg') }}" alt="Digital Wealth Partners" class="w-full h-full object-cover">
                </div>
                <div class="text-center px-4">
                    <h3 class="text-[14px] font-bold text-[#111827] mb-1.5">Digital Wealth Partners</h3>
                    <p class="text-[11px] text-[#64748b] font-medium mb-6">Full spectrum crypto wealth management</p>
                    <a href="{{ route('wealth-management') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0a0a0a] hover:bg-black text-white font-bold rounded-md text-[10px] transition-colors shadow-md">
                        <i class="fa-solid fa-square text-[8px] text-[#e2e8f0]"></i> Learn More
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CONTACT SUPPORT BANNER -->
<section class="relative z-20 w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 mb-10 mt-8">
    <div class="flex items-center gap-4 sm:gap-8">
        <div class="flex-1 h-[3px] bg-[#1e293b] rounded-full"></div>
        <div class="bg-white rounded-[12px] shadow-sm border border-gray-200 w-full max-w-[600px] shrink-0">
            <!-- Mobile layout -->
            <div class="flex md:hidden flex-col items-center justify-center py-6 px-5 gap-2">
                <i class="fa-regular fa-envelope text-[#64748b] text-[26px] mb-1"></i>
                <p class="text-[12px] text-[#94a3b8] font-medium">Contact Our Support Team</p>
                <a href="{{ route('contact') }}" class="text-[13px] font-bold text-[#1e293b] hover:text-[#475569] flex items-center gap-1.5 transition-colors">
                    Contact Us <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </div>
            <!-- Desktop layout -->
            <div class="hidden md:flex items-center justify-between p-1">
                <div class="flex items-center gap-4 px-5 py-2 flex-1">
                    <i class="fa-regular fa-envelope text-[#334155] text-[18px]"></i>
                    <span class="text-[11px] font-bold text-gray-400">Contact Our Support Team</span>
                </div>
                <a href="{{ route('contact') }}" class="whitespace-nowrap text-[#1e293b] hover:text-[#475569] px-6 py-2.5 text-[11px] font-bold transition-colors flex items-center gap-2 border-l border-gray-200">
                    Contact Us <i class="fa-solid fa-chevron-right text-[9px]"></i>
                </a>
            </div>
        </div>
        <div class="flex-1 h-[3px] bg-[#1e293b] rounded-full"></div>
    </div>
</section>

<!-- PARTNERS SECTION -->
<section class="py-16 bg-white border-y border-gray-100 text-center">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="inline-block px-4 py-1.5 bg-gray-100 rounded text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-12">
            Partners
        </div>
        
        <div class="flex flex-wrap items-center justify-center gap-12 md:gap-20 opacity-70 grayscale hover:grayscale-0 transition-all duration-500">
            <!-- Text placeholders styled as logos since exact SVGs aren't provided -->
            <div class="text-[24px] font-bold font-serif text-gray-800 flex items-center gap-2">
                Arch public
            </div>
            <div class="text-[24px] font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-anchor text-[#202736]"></i> Anchorage digital
            </div>
            <div class="text-[28px] font-light text-gray-800 tracking-tight">
                altruist
            </div>
            <div class="text-[20px] font-bold uppercase text-gray-800 flex items-center gap-2">
                <span class="w-6 h-6 border-2 border-gray-800"></span> TWO PRIME
            </div>
            <div class="text-[24px] font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-brands fa-uikit"></i> uphold
            </div>
        </div>
    </div>
</section>

<!-- FEATURES SECTION -->
<section class="py-24 bg-[#fafafa]">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <!-- Left: Image -->
            <div class="relative">
                <div class="rounded-2xl overflow-hidden shadow-xl">
                    <img src="{{ asset('front-img/Digital-Ascension-Group-UHNW-HNW-Family-Office-Services-3-622x400.jpg') }}" alt="Professionals Meeting" class="w-full h-auto object-cover">
                </div>
                <!-- Floating badges below image -->
                <div class="flex gap-4 mt-6">
                    <div class="bg-white px-5 py-4 rounded-xl shadow-sm border border-gray-100 flex-1 flex items-start gap-3">
                        <i class="fa-solid fa-layer-group text-[#a68c5b] mt-1"></i>
                        <div>
                            <h4 class="text-[13px] font-bold text-[#202736] mb-1">Full-Stack Solutions</h4>
                            <p class="text-[11px] text-gray-500 font-medium">One relationship. Every Angle.</p>
                        </div>
                    </div>
                    <div class="bg-white px-5 py-4 rounded-xl shadow-sm border border-gray-100 flex-1 flex items-start gap-3">
                        <i class="fa-solid fa-user-tie text-[#a68c5b] mt-1"></i>
                        <div>
                            <h4 class="text-[13px] font-bold text-[#202736] mb-1">Serving High-Net-Worth clients</h4>
                            <p class="text-[11px] text-gray-500 font-medium">Crypto & Traditional Wealth</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Content -->
            <div class="pl-0 lg:pl-10">
                <h2 class="text-[36px] font-serif font-bold text-[#202736] leading-tight mb-4">
                    everything a serious digital wealth holder needs.
                </h2>
                <h3 class="text-[18px] text-[#a68c5b] font-medium mb-6">
                    One relationship covering every angle
                </h3>
                <p class="text-[15px] text-gray-600 mb-10 leading-relaxed font-medium">
                    Most digital asset holders piece together their own structure and providers... 
                    We handle the whole picture. All in one... And make it simple every day.
                </p>
                
                <ul class="space-y-4 mb-10">
                    <li class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-[#202736] text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-check text-[10px]"></i>
                        </div>
                        <span class="text-[15px] font-bold text-[#202736]">Expert Crypto Support</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-[#202736] text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-check text-[10px]"></i>
                        </div>
                        <span class="text-[15px] font-bold text-[#202736]">Institutional-grade security</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-[#202736] text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-check text-[10px]"></i>
                        </div>
                        <span class="text-[15px] font-bold text-[#202736]">Unified Team of Professionals</span>
                    </li>
                </ul>

                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-3 bg-[#202736] hover:bg-[#111827] text-white font-bold rounded-full text-[13px] transition-colors shadow-md">
                    Contact Us <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- BLOG SECTION -->
<section class="py-24 bg-white border-t border-gray-100">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex justify-between items-end mb-12">
            <div>
                <div class="inline-block px-3 py-1 bg-[#f1f5f9] text-[#64748b] rounded text-[11px] font-bold uppercase tracking-widest mb-4">
                    Stay in the Know
                </div>
                <h2 class="text-[32px] font-serif font-bold text-[#202736] leading-tight">
                    Get Updates, News & Info
                </h2>
            </div>
            <a href="{{ route('blog') }}" class="text-[#a68c5b] font-bold text-[14px] hover:text-[#8a7349] transition-colors flex items-center gap-2">
                View our Blog <i class="fa-solid fa-arrow-right-long"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Article 1 -->
            <a href="{{ route('blog-wills-trusts-digital-assets') }}" class="group block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                <div class="h-48 overflow-hidden">
                    <img src="{{ asset('front-img/Digital-Ascension-Group-Blog-25-36-622x400.jpg') }}" alt="Article Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <span class="inline-block px-2 py-1 border border-gray-200 text-gray-500 text-[10px] font-bold uppercase rounded mb-3">Article</span>
                    <h4 class="text-[16px] font-bold text-[#202736] mb-4 leading-snug group-hover:text-[#a68c5b] transition-colors">
                        Will Contacts and Digital Assets: Protecting Your Crypto Inheritance
                    </h4>
                    <div class="flex items-center text-[12px] text-gray-500 font-medium">
                        <i class="fa-regular fa-clock mr-2"></i> February 1, 2026
                    </div>
                </div>
            </a>

            <!-- Article 2 -->
            <a href="{{ route('blog-family-office-investment-policy') }}" class="group block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                <div class="h-48 overflow-hidden">
                    <img src="{{ asset('front-img/tax-information-digital-ascension-group-crypto-taxes-2048x1291.jpg') }}" alt="Article Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <span class="inline-block px-2 py-1 border border-gray-200 text-gray-500 text-[10px] font-bold uppercase rounded mb-3">Article</span>
                    <h4 class="text-[16px] font-bold text-[#202736] mb-4 leading-snug group-hover:text-[#a68c5b] transition-colors">
                        How to Create a Family Office Investment Policy
                    </h4>
                    <div class="flex items-center text-[12px] text-gray-500 font-medium">
                        <i class="fa-regular fa-clock mr-2"></i> February 10, 2026
                    </div>
                </div>
            </a>

            <!-- Article 3 -->
            <a href="{{ route('blog-probate-letters-testamentary') }}" class="group block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                <div class="h-48 overflow-hidden">
                    <img src="{{ asset('front-img/Digital-Ascension-Group-Blog-25-48-622x400.jpg') }}" alt="Article Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <span class="inline-block px-2 py-1 border border-gray-200 text-gray-500 text-[10px] font-bold uppercase rounded mb-3">Article</span>
                    <h4 class="text-[16px] font-bold text-[#202736] mb-4 leading-snug group-hover:text-[#a68c5b] transition-colors">
                        How Crypto Holders Should Navigate Probate and Letters Testamentary
                    </h4>
                    <div class="flex items-center text-[12px] text-gray-500 font-medium">
                        <i class="fa-regular fa-clock mr-2"></i> February 3, 2026
                    </div>
                </div>
            </a>

            <!-- Article 4 -->
            <a href="#" class="group block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
                <div class="h-48 overflow-hidden">
                    <img src="{{ asset('front-img/crypto-investment-wealth-digital-assets-12-622x400.jpg') }}" alt="Article Image" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <span class="inline-block px-2 py-1 border border-gray-200 text-gray-500 text-[10px] font-bold uppercase rounded mb-3">Article</span>
                    <h4 class="text-[16px] font-bold text-[#202736] mb-4 leading-snug group-hover:text-[#a68c5b] transition-colors">
                        Estate Planning for High-Net-Worth Digital Professionals
                    </h4>
                    <div class="flex items-center text-[12px] text-gray-500 font-medium">
                        <i class="fa-regular fa-clock mr-2"></i> February 7, 2026
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>
@endsection

