@extends('layouts.frontend')

@section('content')

<!-- PAGE HERO -->
<section class="bg-[#202736] pt-24 pb-16 relative overflow-hidden">
    <!-- Background element -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#a68c5b] opacity-10 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/3"></div>
    
    <div class="relative z-10 max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-[42px] sm:text-[52px] font-serif font-bold text-white leading-tight mb-4">
            Wealth Management
        </h1>
        <p class="max-w-2xl mx-auto text-[16px] text-gray-300 font-medium">
            Strategic portfolio design for the digital age
        </p>
    </div>
</section>

<!-- OVERVIEW -->
<section class="py-24 bg-white border-b border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <!-- Content -->
            <div class="pr-0 lg:pr-8">
                <div class="inline-block px-3 py-1 bg-[#f1f5f9] text-[#64748b] rounded text-[11px] font-bold uppercase tracking-widest mb-6">
                    Our Approach
                </div>
                <h2 class="text-[36px] font-serif font-bold text-[#202736] leading-tight mb-6">
                    Comprehensive Wealth Strategy
                </h2>
                <div class="h-[3px] w-16 bg-[#a68c5b] mb-8"></div>
                <p class="text-[15px] text-[#475569] leading-relaxed mb-6 font-medium">
                    At Digital Ascension Group, we understand that wealth management for crypto-focused high-net-worth individuals requires a fundamentally different approach. Our team bridges the gap between traditional financial planning and the rapidly evolving digital asset landscape.
                </p>
                <p class="text-[15px] text-[#475569] leading-relaxed font-medium">
                    We build portfolios around your goals while robustly mitigating risk vectors—combining institutional-grade research with bespoke positioning strategies tailored to your family's unique objectives.
                </p>
            </div>

            <!-- Image -->
            <div class="relative rounded-2xl overflow-hidden shadow-lg border border-gray-100 h-[400px]">
                <img src="{{ asset('front-img/crypto-investment-wealth-digital-assets-12.jpg') }}" alt="Wealth Management Strategy" class="w-full h-full object-cover">
            </div>

        </div>
    </div>
</section>

<!-- SERVICES GRID -->
<section class="py-24 bg-[#fafafa]">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16">
            <div class="inline-block px-3 py-1 bg-white border border-gray-200 text-[#64748b] rounded text-[11px] font-bold uppercase tracking-widest mb-6 shadow-sm">
                What We Offer
            </div>
            <h2 class="text-[36px] font-serif font-bold text-[#202736] leading-tight mb-4">
                Wealth Management Services
            </h2>
            <div class="h-[3px] w-16 bg-[#a68c5b] mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="w-14 h-14 rounded-xl bg-[#202736] text-white flex items-center justify-center text-[24px] mb-6 shadow-md">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <h3 class="text-[18px] font-bold text-[#202736] mb-3">Portfolio Construction</h3>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                    Custom portfolio design balancing traditional and digital assets to maximize risk-adjusted returns aligned with your financial goals.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="w-14 h-14 rounded-xl bg-[#202736] text-white flex items-center justify-center text-[24px] mb-6 shadow-md">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-[18px] font-bold text-[#202736] mb-3">Risk Mitigation</h3>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                    Sophisticated risk management strategies including hedging, diversification, and continuous monitoring to protect and grow your wealth.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="w-14 h-14 rounded-xl bg-[#202736] text-white flex items-center justify-center text-[24px] mb-6 shadow-md">
                    <i class="fa-solid fa-coins"></i>
                </div>
                <h3 class="text-[18px] font-bold text-[#202736] mb-3">Digital Asset Allocation</h3>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                    Strategic allocation across cryptocurrencies, DeFi protocols, and tokenized assets, informed by deep market research and analysis.
                </p>
            </div>

            <!-- Card 4 -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="w-14 h-14 rounded-xl bg-[#202736] text-white flex items-center justify-center text-[24px] mb-6 shadow-md">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <h3 class="text-[18px] font-bold text-[#202736] mb-3">Tax Optimization</h3>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                    Tax-efficient strategies for digital assets, including harvesting opportunities and structuring holdings to minimize tax liability.
                </p>
            </div>

            <!-- Card 5 -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="w-14 h-14 rounded-xl bg-[#202736] text-white flex items-center justify-center text-[24px] mb-6 shadow-md">
                    <i class="fa-solid fa-landmark"></i>
                </div>
                <h3 class="text-[18px] font-bold text-[#202736] mb-3">Estate & Legacy Planning</h3>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                    Ensure your digital and traditional assets are structured for seamless intergenerational transfer with comprehensive estate planning.
                </p>
            </div>

            <!-- Card 6 -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="w-14 h-14 rounded-xl bg-[#202736] text-white flex items-center justify-center text-[24px] mb-6 shadow-md">
                    <i class="fa-solid fa-handshake"></i>
                </div>
                <h3 class="text-[18px] font-bold text-[#202736] mb-3">Dedicated Advisory</h3>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                    A designated wealth advisor who understands both traditional finance and the digital asset ecosystem, providing personalized guidance.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- PROCESS SECTION -->
<section class="py-24 bg-white border-t border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16">
            <div class="inline-block px-3 py-1 bg-[#f1f5f9] text-[#64748b] rounded text-[11px] font-bold uppercase tracking-widest mb-6">
                How It Works
            </div>
            <h2 class="text-[36px] font-serif font-bold text-[#202736] leading-tight mb-4">
                Our Wealth Management Process
            </h2>
            <div class="h-[3px] w-16 bg-[#a68c5b] mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 relative">
            
            <!-- Connecting Line (Desktop) -->
            <div class="hidden lg:block absolute top-[35px] left-[12%] right-[12%] h-[2px] bg-gray-100 z-0"></div>

            <!-- Step 1 -->
            <div class="relative z-10 text-center">
                <div class="w-[70px] h-[70px] bg-white border-2 border-[#202736] text-[#202736] rounded-full flex items-center justify-center text-[24px] font-bold mx-auto mb-6 shadow-sm">
                    1
                </div>
                <h4 class="text-[18px] font-bold text-[#202736] mb-3">Discovery</h4>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed px-2">
                    We learn about your financial landscape, goals, risk tolerance, and family structure.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="relative z-10 text-center">
                <div class="w-[70px] h-[70px] bg-white border-2 border-[#202736] text-[#202736] rounded-full flex items-center justify-center text-[24px] font-bold mx-auto mb-6 shadow-sm">
                    2
                </div>
                <h4 class="text-[18px] font-bold text-[#202736] mb-3">Strategy Design</h4>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed px-2">
                    Our team crafts a bespoke wealth strategy integrating traditional and digital assets.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="relative z-10 text-center">
                <div class="w-[70px] h-[70px] bg-white border-2 border-[#202736] text-[#202736] rounded-full flex items-center justify-center text-[24px] font-bold mx-auto mb-6 shadow-sm">
                    3
                </div>
                <h4 class="text-[18px] font-bold text-[#202736] mb-3">Implementation</h4>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed px-2">
                    We execute the plan with precision, deploying assets across optimized channels.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="relative z-10 text-center">
                <div class="w-[70px] h-[70px] bg-[#202736] border-2 border-[#202736] text-white rounded-full flex items-center justify-center text-[24px] font-bold mx-auto mb-6 shadow-md">
                    4
                </div>
                <h4 class="text-[18px] font-bold text-[#202736] mb-3">Ongoing Review</h4>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed px-2">
                    Continuous performance monitoring with regular reviews and dynamic rebalancing.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA BANNER -->
<section class="py-20 bg-[#202736] text-center px-4 sm:px-6 relative overflow-hidden">
    <!-- Subtle gradient overlay -->
    <div class="absolute inset-0 bg-gradient-to-br from-[#111827] to-[#202736] z-0"></div>
    
    <div class="relative z-10 max-w-[800px] mx-auto">
        <h2 class="text-[32px] font-serif font-bold text-white leading-tight mb-4">
            Ready to Build Your Wealth Strategy?
        </h2>
        <p class="text-[15px] text-gray-300 leading-relaxed font-medium mb-10">
            Schedule a private consultation to discuss your financial goals.
        </p>
        <a href="{{ route('get-consultation') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-transparent border-2 border-white hover:bg-white hover:text-[#202736] text-white font-bold rounded-full text-[13px] transition-colors">
            <i class="fa-regular fa-calendar"></i> Schedule a Consultation
        </a>
    </div>
</section>

@endsection

