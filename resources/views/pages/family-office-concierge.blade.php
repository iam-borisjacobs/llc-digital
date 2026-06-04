@extends('layouts.frontend')

@section('content')

<!-- PAGE HERO -->
<section class="bg-[#202736] pt-24 pb-16 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-[#a68c5b] opacity-10 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-white opacity-5 rounded-full blur-[100px] translate-y-1/3 -translate-x-1/3"></div>
    </div>
    
    <div class="relative z-10 max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-[42px] sm:text-[52px] font-serif font-bold text-white leading-tight mb-6">
            Your Digital Family Office Concierge
        </h1>
        <div class="h-[3px] w-16 bg-[#a68c5b] mx-auto mb-6"></div>
    </div>
</section>

<!-- WHAT THE PACKAGE INCLUDES -->
<section class="py-24 bg-[#fafafa]">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16">
            <h2 class="text-[36px] font-serif font-bold text-[#202736] leading-tight mb-4">
                What the Concierge Package Includes
            </h2>
            <div class="h-[3px] w-16 bg-[#a68c5b] mx-auto mb-6"></div>
            <p class="max-w-3xl mx-auto text-[15px] text-[#64748b] leading-relaxed font-medium">
                Our concierge service provides a comprehensive, white-glove approach to managing all aspects of your digital family office. From financial oversight to lifestyle management, we handle every detail so you can focus on what matters most.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
            <!-- Feature 1 -->
            <div class="bg-white rounded-2xl p-8 sm:p-10 border border-gray-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)]">
                <div class="flex items-center gap-5 mb-6">
                    <div class="w-14 h-14 rounded-xl bg-[#202736] flex items-center justify-center shadow-md shrink-0">
                        <i class="fa-solid fa-chart-pie text-[#a68c5b] text-[24px]"></i>
                    </div>
                    <h3 class="text-[22px] font-bold text-[#202736]">Financial Management</h3>
                </div>
                <p class="text-[14px] text-gray-500 font-medium leading-relaxed">
                    Multi-asset portfolio oversight, bill pay coordination, cash flow management, and financial reporting. From traditional investments to digital assets and crypto holdings, we provide consolidated oversight of your entire financial picture with quarterly reviews and real-time alerts.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white rounded-2xl p-8 sm:p-10 border border-gray-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)]">
                <div class="flex items-center gap-5 mb-6">
                    <div class="w-14 h-14 rounded-xl bg-[#202736] flex items-center justify-center shadow-md shrink-0">
                        <i class="fa-solid fa-gears text-[#a68c5b] text-[24px]"></i>
                    </div>
                    <h3 class="text-[22px] font-bold text-[#202736]">Operations and Administration</h3>
                </div>
                <p class="text-[14px] text-gray-500 font-medium leading-relaxed">
                    A dedicated virtual family office infrastructure including document management, vendor coordination, insurance review, property management coordination, and administrative support. We streamline your operational overhead so everything runs seamlessly.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white rounded-2xl p-8 sm:p-10 border border-gray-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)]">
                <div class="flex items-center gap-5 mb-6">
                    <div class="w-14 h-14 rounded-xl bg-[#202736] flex items-center justify-center shadow-md shrink-0">
                        <i class="fa-solid fa-gem text-[#a68c5b] text-[24px]"></i>
                    </div>
                    <h3 class="text-[22px] font-bold text-[#202736]">Lifestyle Services</h3>
                </div>
                <p class="text-[14px] text-gray-500 font-medium leading-relaxed">
                    Travel planning, event coordination, luxury procurement, relocation assistance, and personal logistics. Whether it's securing reservations, managing household staff, or coordinating private travel, we handle the details of your lifestyle with care and discretion.
                </p>
            </div>

            <!-- Feature 4 -->
            <div class="bg-white rounded-2xl p-8 sm:p-10 border border-gray-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)]">
                <div class="flex items-center gap-5 mb-6">
                    <div class="w-14 h-14 rounded-xl bg-[#202736] flex items-center justify-center shadow-md shrink-0">
                        <i class="fa-solid fa-users text-[#a68c5b] text-[24px]"></i>
                    </div>
                    <h3 class="text-[22px] font-bold text-[#202736]">Family Legacy and Governance</h3>
                </div>
                <p class="text-[14px] text-gray-500 font-medium leading-relaxed">
                    Family governance framework development, next-generation education programs, succession planning, and philanthropic strategy. We help families create lasting frameworks that preserve values, transfer knowledge, and ensure wealth endures across generations.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- AVAILABLE ENHANCEMENTS -->
<section class="py-24 bg-white border-t border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16">
            <h2 class="text-[36px] font-serif font-bold text-[#202736] leading-tight mb-4">
                Available Enhancements
            </h2>
            <div class="h-[3px] w-16 bg-[#a68c5b] mx-auto mb-6"></div>
            <p class="max-w-3xl mx-auto text-[15px] text-[#64748b] leading-relaxed font-medium">
                Expand your concierge package with specialized add-on services, individually priced to meet each family's unique requirements and level of complexity.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
            <!-- Add-on 1 -->
            <div class="bg-[#f8fafc] rounded-2xl p-8 text-center border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-16 h-16 rounded-full bg-white border border-gray-100 flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <i class="fa-solid fa-building-columns text-[#a68c5b] text-[24px]"></i>
                </div>
                <h4 class="text-[16px] font-bold text-[#202736] mb-3">Family & Trust Structuring</h4>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                    LLC, trust, and entity formation designed to protect assets, optimize benefits, and facilitate smooth intergenerational transfers.
                </p>
            </div>

            <!-- Add-on 2 -->
            <div class="bg-[#f8fafc] rounded-2xl p-8 text-center border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-16 h-16 rounded-full bg-white border border-gray-100 flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <i class="fa-solid fa-umbrella text-[#a68c5b] text-[24px]"></i>
                </div>
                <h4 class="text-[16px] font-bold text-[#202736] mb-3">P&I and Captive Insurance</h4>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                    Premium insurance solutions including captive insurance structures to manage risk across your asset portfolio effectively.
                </p>
            </div>

            <!-- Add-on 3 -->
            <div class="bg-[#f8fafc] rounded-2xl p-8 text-center border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-16 h-16 rounded-full bg-white border border-gray-100 flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <i class="fa-solid fa-hand-holding-heart text-[#a68c5b] text-[24px]"></i>
                </div>
                <h4 class="text-[16px] font-bold text-[#202736] mb-3">Philanthropic Planning</h4>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                    Impact-driven giving strategies, donor-advised fund management, and foundation formation to maximize your charitable goals.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:w-2/3 mx-auto">
            <!-- Add-on 4 -->
            <div class="bg-[#f8fafc] rounded-2xl p-8 text-center border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-16 h-16 rounded-full bg-white border border-gray-100 flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <i class="fa-solid fa-arrows-spin text-[#a68c5b] text-[24px]"></i>
                </div>
                <h4 class="text-[16px] font-bold text-[#202736] mb-3">RPA & Workflow Access</h4>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                    Robotic process automation and workflow optimization to streamline repetitive tasks and increase operational efficiency.
                </p>
            </div>

            <!-- Add-on 5 -->
            <div class="bg-[#f8fafc] rounded-2xl p-8 text-center border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-16 h-16 rounded-full bg-white border border-gray-100 flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <i class="fa-solid fa-money-bill-transfer text-[#a68c5b] text-[24px]"></i>
                </div>
                <h4 class="text-[16px] font-bold text-[#202736] mb-3">BKO & Treasury Management</h4>
                <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                    Back-office and treasury solutions including cash management, liquidity planning, and multi-currency fund operations.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- A NOTE ON OUR ROLE -->
<section class="py-24 bg-[#1e293b] border-t border-[#334155]">
    <div class="max-w-[900px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-[28px] font-serif font-bold text-[#a68c5b] mb-6">
            A Note on Our Role
        </h2>
        <p class="text-[16px] text-gray-300 leading-relaxed font-medium">
            Digital Ascension Group provides comprehensive family office coordination and administration services. We act as your central point of contact, managing relationships with your existing advisors, attorneys, CPAs, and financial professionals. While we do not provide legal, tax, or investment advice directly, our team ensures that every aspect of your financial and personal life is coordinated, documented, and optimized for efficiency. Our role is to be the operational backbone of your family office—so you never have to manage the managers.
        </p>
    </div>
</section>

<!-- CTA BANNER -->
<section class="py-20 bg-[#202736] text-center px-4 sm:px-6 border-t border-[#334155] relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-t from-[#111827] to-transparent z-0"></div>
    <div class="relative z-10 max-w-[800px] mx-auto">
        <h2 class="text-[32px] font-serif font-bold text-white leading-tight mb-8">
            Start the Conversation
        </h2>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
            <a href="{{ route('get-consultation') }}" class="px-8 py-3.5 bg-transparent border-2 border-white hover:bg-white hover:text-[#202736] text-white font-bold rounded-full text-[13px] transition-colors flex items-center gap-2">
                <i class="fa-regular fa-calendar"></i> Schedule a Consultation
            </a>
            <span class="text-gray-400 font-medium text-[13px]">— OR —</span>
            <a href="mailto:info@dag.io" class="text-white hover:text-[#a68c5b] font-bold text-[13px] uppercase tracking-wider transition-colors">
                EMAIL US
            </a>
        </div>
    </div>
</section>

@endsection

