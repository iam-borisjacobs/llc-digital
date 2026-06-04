@extends('layouts.frontend')

@section('content')

<!-- HERO SECTION -->
<section class="bg-[#1a1a2e] pt-32 pb-24 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-br from-[#1a1a2e] to-[#16213e]"></div>
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#a68c5b] opacity-10 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-[#a68c5b] opacity-10 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/3"></div>
    </div>
    
    <div class="relative z-10 max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-[40px] sm:text-[56px] font-serif font-bold text-white leading-tight mb-8 max-w-4xl mx-auto">
            Who We Serve: Family Office Services for Digital Asset Investors
        </h1>
        <p class="text-[16px] sm:text-[18px] text-gray-300 font-medium max-w-3xl mx-auto leading-relaxed">
            Digital Ascension Group provides comprehensive family office services for crypto-focused high-net-worth individuals and families. We guide clients through the complexities of integrating digital assets into legacy wealth structures.
        </p>
    </div>
</section>

<!-- FAMILY OFFICE SERVICES GRID -->
<section class="py-24 bg-white relative">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-4xl mx-auto mb-16">
            <h2 class="text-[32px] sm:text-[40px] font-serif font-bold text-[#202736] mb-6 leading-tight">
                Family Office Services for Digital Asset Holders
            </h2>
            <p class="text-[16px] text-gray-600 font-medium leading-relaxed">
                Digital Ascension Group empowers HNW individuals and families to securely structure, protect, and grow digital asset portfolios. Our holistic family office approach integrates cutting-edge custody technology with time-tested wealth management principles for a seamless experience.
            </p>
        </div>

        <!-- 5 Card Layout -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            
            <!-- Card 1 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 group flex flex-col h-full">
                <h3 class="text-[20px] font-bold text-[#202736] mb-4">Digital Asset Custody</h3>
                <p class="text-[15px] text-gray-600 leading-relaxed font-medium mb-8 flex-grow">
                    Secure your crypto the same way institutions do. We partner with top-tier custodians offering insured, regulated, and segregated storage. You keep ownership. We handle structure, compliance, and risk protection.
                </p>
                <a href="{{ route('digital-asset-custody') }}" class="inline-flex items-center gap-2 text-[#a68c5b] font-bold text-[13px] uppercase tracking-wider group-hover:text-[#202736] transition-colors mt-auto">
                    Learn About Digital Asset Custody <i class="fa-solid fa-arrow-right text-[11px]"></i>
                </a>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 group flex flex-col h-full">
                <h3 class="text-[20px] font-bold text-[#202736] mb-4">Wealth Management for Digital Assets</h3>
                <p class="text-[15px] text-gray-600 leading-relaxed font-medium mb-8 flex-grow">
                    Optimize your portfolio for growth while managing volatility. Our strategies span DeFi yield, liquid staking, and traditional diversification—customized entirely around your risk profile and financial goals.
                </p>
                <a href="{{ route('wealth-management') }}" class="inline-flex items-center gap-2 text-[#a68c5b] font-bold text-[13px] uppercase tracking-wider group-hover:text-[#202736] transition-colors mt-auto">
                    Learn About Wealth Management <i class="fa-solid fa-arrow-right text-[11px]"></i>
                </a>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 group flex flex-col h-full">
                <h3 class="text-[20px] font-bold text-[#202736] mb-4">LLC & Entity Formation for Crypto</h3>
                <p class="text-[15px] text-gray-600 leading-relaxed font-medium mb-8 flex-grow">
                    Establish a legal structure for your digital holdings. Whether it's an LLC, trust, or multi-entity framework, we design protective wrappers to minimize liability, optimize taxes, and simplify governance.
                </p>
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-[#a68c5b] font-bold text-[13px] uppercase tracking-wider group-hover:text-[#202736] transition-colors mt-auto">
                    Learn About Entity Formations <i class="fa-solid fa-arrow-right text-[11px]"></i>
                </a>
            </div>

            <!-- Card 4 -->
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-300 group flex flex-col h-full">
                <h3 class="text-[20px] font-bold text-[#202736] mb-4">Private Consultation</h3>
                <p class="text-[15px] text-gray-600 leading-relaxed font-medium mb-8 flex-grow">
                    Schedule a one-on-one with our team. Whether you're deploying capital for the first time or restructuring an existing portfolio, we assess your needs and map a clear path forward.
                </p>
                <a href="{{ route('get-consultation') }}" class="inline-flex items-center gap-2 text-[#a68c5b] font-bold text-[13px] uppercase tracking-wider group-hover:text-[#202736] transition-colors mt-auto">
                    Learn About Consultations <i class="fa-solid fa-arrow-right text-[11px]"></i>
                </a>
            </div>

            <!-- Card 5 (Centered Full Width) -->
            <div class="bg-[#202736] rounded-2xl p-8 sm:p-10 shadow-lg md:col-span-2 group flex flex-col md:flex-row items-center gap-8 text-center md:text-left transition-all duration-300 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-64 h-64 bg-[#a68c5b] opacity-[0.03] rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
                
                <div class="flex-grow relative z-10">
                    <h3 class="text-[24px] font-bold text-white mb-4">Living Trust & Estate Planning for Crypto</h3>
                    <p class="text-[15px] text-gray-400 leading-relaxed font-medium mb-0 max-w-2xl">
                        Pass on your digital wealth with confidence. We design living trusts and estate structures that address the unique challenges of crypto inheritance—from key management to probate avoidance.
                    </p>
                </div>
                
                <div class="flex-shrink-0 relative z-10">
                    <a href="{{ route('services') }}" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-[#a68c5b] hover:bg-white text-white hover:text-[#202736] font-bold rounded-lg text-[13px] uppercase tracking-widest transition-colors whitespace-nowrap">
                        View All Services <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- DIFFERENTIATORS -->
<section class="py-24 bg-[#fafafa]">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16">
            <h2 class="text-[32px] sm:text-[40px] font-serif font-bold text-[#202736] leading-tight">
                What Makes Our Family Office Clients Different
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            
            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm text-center group hover:-translate-y-2 transition-transform duration-300">
                <div class="w-16 h-16 mx-auto bg-[#f8fafc] rounded-2xl flex items-center justify-center mb-6 text-[#a68c5b] text-2xl group-hover:bg-[#a68c5b] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <h3 class="text-[20px] font-bold text-[#202736] mb-4">Agility & Innovation</h3>
                <p class="text-[15px] text-gray-600 leading-relaxed font-medium">
                    Our clients are forward-thinking and embrace new technologies. They want a family office that moves fast and adapts to rapidly evolving markets.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm text-center group hover:-translate-y-2 transition-transform duration-300">
                <div class="w-16 h-16 mx-auto bg-[#f8fafc] rounded-2xl flex items-center justify-center mb-6 text-[#a68c5b] text-2xl group-hover:bg-[#a68c5b] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-[20px] font-bold text-[#202736] mb-4">Security & Privacy</h3>
                <p class="text-[15px] text-gray-600 leading-relaxed font-medium">
                    They demand rigorous operational security, encrypted communication, and privacy-first advisory practices for their clients and families.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm text-center group hover:-translate-y-2 transition-transform duration-300">
                <div class="w-16 h-16 mx-auto bg-[#f8fafc] rounded-2xl flex items-center justify-center mb-6 text-[#a68c5b] text-2xl group-hover:bg-[#a68c5b] group-hover:text-white transition-colors">
                    <i class="fa-solid fa-eye"></i>
                </div>
                <h3 class="text-[20px] font-bold text-[#202736] mb-4">Foresight & Vision</h3>
                <p class="text-[15px] text-gray-600 leading-relaxed font-medium">
                    They plan generationally and anticipate the next wave. Our clients are building lasting legacies with assets that didn't exist a decade ago.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- DUAL SERVICES (Traditional vs Digital) -->
<section class="py-24 bg-white relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute left-0 bottom-0 w-[400px] h-[400px] bg-[#a68c5b] opacity-[0.02] rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2"></div>
    </div>

    <div class="relative z-10 max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-[32px] sm:text-[40px] font-serif font-bold text-[#202736] leading-tight">
                Family Office Services Across Traditional and Digital Assets
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            
            <!-- Traditional -->
            <div class="bg-[#f8fafc] rounded-2xl p-10 border border-gray-200 text-center relative overflow-hidden group">
                <div class="absolute top-0 left-0 w-full h-1 bg-gray-200 group-hover:bg-[#a68c5b] transition-colors"></div>
                <div class="w-20 h-20 mx-auto bg-white rounded-full shadow-sm flex items-center justify-center mb-6 text-[#202736] text-[28px]">
                    <i class="fa-solid fa-landmark"></i>
                </div>
                <h3 class="text-[24px] font-bold text-[#202736] mb-4">Traditional Wealth</h3>
                <p class="text-[16px] text-gray-600 leading-relaxed font-medium">
                    Estate planning, tax strategy, insurance, philanthropy—the bedrock of multi-generational family wealth, modernized for efficiency.
                </p>
            </div>

            <!-- Digital -->
            <div class="bg-[#202736] rounded-2xl p-10 shadow-lg text-center relative overflow-hidden group">
                <div class="absolute top-0 left-0 w-full h-1 bg-[#a68c5b] group-hover:bg-white transition-colors"></div>
                <div class="w-20 h-20 mx-auto bg-[#1a1a2e] rounded-full border border-gray-700 flex items-center justify-center mb-6 text-[#a68c5b] text-[28px]">
                    <i class="fa-brands fa-bitcoin"></i>
                </div>
                <h3 class="text-[24px] font-bold text-white mb-4">Digital Assets</h3>
                <p class="text-[16px] text-gray-400 leading-relaxed font-medium">
                    Custody, DeFi strategy, token structuring, and on-chain compliance—purpose-built for the new generation of digital wealth.
                </p>
            </div>

        </div>

    </div>
</section>

<!-- CORE SERVICES GRID -->
<section class="py-24 bg-[#fafafa]">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16">
            <h2 class="text-[32px] sm:text-[40px] font-serif font-bold text-[#202736] leading-tight">
                Our Core Family Office Services
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <div class="bg-white rounded-xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
                <div class="text-[#a68c5b] text-[28px] mb-6">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <h3 class="text-[18px] font-bold text-[#202736] mb-3">Digital Asset Custody</h3>
                <p class="text-[14px] text-gray-600 font-medium mb-6 leading-relaxed">
                    Institutional-grade storage with insurance, compliance, and full transparency.
                </p>
                <a href="{{ route('digital-asset-custody') }}" class="inline-block px-6 py-2.5 bg-[#f8fafc] text-[#202736] font-bold text-[12px] uppercase tracking-wider rounded border border-gray-200 hover:border-[#a68c5b] hover:text-[#a68c5b] transition-colors">
                    Learn More
                </a>
            </div>

            <div class="bg-white rounded-xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
                <div class="text-[#a68c5b] text-[28px] mb-6">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
                <h3 class="text-[18px] font-bold text-[#202736] mb-3">Wealth Management</h3>
                <p class="text-[14px] text-gray-600 font-medium mb-6 leading-relaxed">
                    Customize your portfolio across traditional and digital assets for optimized growth.
                </p>
                <a href="{{ route('wealth-management') }}" class="inline-block px-6 py-2.5 bg-[#f8fafc] text-[#202736] font-bold text-[12px] uppercase tracking-wider rounded border border-gray-200 hover:border-[#a68c5b] hover:text-[#a68c5b] transition-colors">
                    Learn More
                </a>
            </div>

            <div class="bg-white rounded-xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
                <div class="text-[#a68c5b] text-[28px] mb-6">
                    <i class="fa-solid fa-phone-volume"></i>
                </div>
                <h3 class="text-[18px] font-bold text-[#202736] mb-3">Private Consultation</h3>
                <p class="text-[14px] text-gray-600 font-medium mb-6 leading-relaxed">
                    One-on-one strategic sessions tailored to your unique financial landscape.
                </p>
                <a href="{{ route('get-consultation') }}" class="inline-block px-6 py-2.5 bg-[#f8fafc] text-[#202736] font-bold text-[12px] uppercase tracking-wider rounded border border-gray-200 hover:border-[#a68c5b] hover:text-[#a68c5b] transition-colors">
                    Learn More
                </a>
            </div>

            <div class="bg-white rounded-xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
                <div class="text-[#a68c5b] text-[28px] mb-6">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
                <h3 class="text-[18px] font-bold text-[#202736] mb-3">Entity Formation</h3>
                <p class="text-[14px] text-gray-600 font-medium mb-6 leading-relaxed">
                    LLC, trust, and multi-entity structuring for asset protection and tax optimization.
                </p>
                <a href="{{ route('services') }}" class="inline-block px-6 py-2.5 bg-[#f8fafc] text-[#202736] font-bold text-[12px] uppercase tracking-wider rounded border border-gray-200 hover:border-[#a68c5b] hover:text-[#a68c5b] transition-colors">
                    Learn More
                </a>
            </div>

            <div class="bg-white rounded-xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
                <div class="text-[#a68c5b] text-[28px] mb-6">
                    <i class="fa-solid fa-scroll"></i>
                </div>
                <h3 class="text-[18px] font-bold text-[#202736] mb-3">Living Trust Services</h3>
                <p class="text-[14px] text-gray-600 font-medium mb-6 leading-relaxed">
                    Comprehensive estate planning designed specifically for digital asset inheritance.
                </p>
                <a href="{{ route('services') }}" class="inline-block px-6 py-2.5 bg-[#f8fafc] text-[#202736] font-bold text-[12px] uppercase tracking-wider rounded border border-gray-200 hover:border-[#a68c5b] hover:text-[#a68c5b] transition-colors">
                    Learn More
                </a>
            </div>

            <div class="bg-white rounded-xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
                <div class="text-[#a68c5b] text-[28px] mb-6">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <h3 class="text-[18px] font-bold text-[#202736] mb-3">Family Office Concierge</h3>
                <p class="text-[14px] text-gray-600 font-medium mb-6 leading-relaxed">
                    Connect to trusted service providers covering lifestyle, financial, and family needs.
                </p>
                <a href="{{ route('family-office-concierge') }}" class="inline-block px-6 py-2.5 bg-[#f8fafc] text-[#202736] font-bold text-[12px] uppercase tracking-wider rounded border border-gray-200 hover:border-[#a68c5b] hover:text-[#a68c5b] transition-colors">
                    Learn More
                </a>
            </div>

        </div>

    </div>
</section>

@endsection

