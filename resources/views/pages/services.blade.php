@extends('layouts.frontend')

@section('content')

<!-- SERVICES HERO -->
<section class="bg-[#fafafa] pt-24 pb-16 border-b border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-block px-3 py-1 bg-[#f1f5f9] text-[#64748b] rounded text-[11px] font-bold uppercase tracking-widest mb-6">
            Core Offerings
        </div>
        <h1 class="text-[42px] sm:text-[48px] font-serif font-bold text-[#1e293b] leading-tight mb-6">
            Digital Asset Client Services
        </h1>
        <p class="max-w-3xl mx-auto text-[15px] text-[#475569] leading-relaxed font-medium">
            From full service asset procurement to single service tasks, below is an outline of our core services. We provide both routing service and setting up long term structural goals.
        </p>
    </div>
</section>

<!-- MAIN SERVICES GRID -->
<section class="py-20 bg-white">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            
            <!-- Service 1 -->
            <div class="bg-white border border-gray-200 rounded-[20px] p-8 shadow-sm hover:shadow-md transition-shadow group flex flex-col h-full">
                <div class="mb-6">
                    <div class="w-12 h-12 rounded-xl bg-[#f8fafc] border border-gray-100 flex items-center justify-center text-[#a68c5b] text-[20px] mb-6 group-hover:bg-[#202736] group-hover:text-white transition-colors">
                        <i class="fa-solid fa-vault"></i>
                    </div>
                    <h3 class="text-[20px] font-bold text-[#202736] mb-3 leading-snug">Digital Asset Custody</h3>
                    <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                        Self custody via localized cold storage solutions for mitigating third party risk vectors. From secure vaulting to customized cold storage processes, we will ensure you stay safe.
                    </p>
                </div>
                <div class="mt-auto pt-6 border-t border-gray-100">
                    <a href="{{ route('digital-asset-custody') }}" class="text-[#202736] font-bold text-[12px] hover:text-[#a68c5b] transition-colors flex items-center gap-2 uppercase tracking-wide">
                        Get Started <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="bg-white border border-gray-200 rounded-[20px] p-8 shadow-sm hover:shadow-md transition-shadow group flex flex-col h-full">
                <div class="mb-6">
                    <div class="w-12 h-12 rounded-xl bg-[#f8fafc] border border-gray-100 flex items-center justify-center text-[#a68c5b] text-[20px] mb-6 group-hover:bg-[#202736] group-hover:text-white transition-colors">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <h3 class="text-[20px] font-bold text-[#202736] mb-3 leading-snug">Wealth Management</h3>
                    <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                        A performance focused strategy designed across the decentralized finance sector and broader markets. We navigate cycles, analyze yields and maximize returns relative to risk framing goals.
                    </p>
                </div>
                <div class="mt-auto pt-6 border-t border-gray-100">
                    <a href="{{ route('wealth-management') }}" class="text-[#202736] font-bold text-[12px] hover:text-[#a68c5b] transition-colors flex items-center gap-2 uppercase tracking-wide">
                        View Management <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="bg-white border border-gray-200 rounded-[20px] p-8 shadow-sm hover:shadow-md transition-shadow group flex flex-col h-full">
                <div class="mb-6">
                    <div class="w-12 h-12 rounded-xl bg-[#f8fafc] border border-gray-100 flex items-center justify-center text-[#a68c5b] text-[20px] mb-6 group-hover:bg-[#202736] group-hover:text-white transition-colors">
                        <i class="fa-solid fa-file-contract"></i>
                    </div>
                    <h3 class="text-[20px] font-bold text-[#202736] mb-3 leading-snug">LLC Entity Formation</h3>
                    <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                        Formation of a formalized entity or trust to act as a wrapper structure for specific investments, providing necessary operational security and asset protection logic.
                    </p>
                </div>
                <div class="mt-auto pt-6 border-t border-gray-100">
                    <a href="{{ route('digital-asset-llc-formation') }}" class="text-[#202736] font-bold text-[12px] hover:text-[#a68c5b] transition-colors flex items-center gap-2 uppercase tracking-wide">
                        View Formations <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="bg-white border border-gray-200 rounded-[20px] p-8 shadow-sm hover:shadow-md transition-shadow group flex flex-col h-full">
                <div class="mb-6">
                    <div class="w-12 h-12 rounded-xl bg-[#f8fafc] border border-gray-100 flex items-center justify-center text-[#a68c5b] text-[20px] mb-6 group-hover:bg-[#202736] group-hover:text-white transition-colors">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3 class="text-[20px] font-bold text-[#202736] mb-3 leading-snug">Private Consultation</h3>
                    <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                        Face to face consultation either before adding capital resources into the decentralized sector or analyzing an existing strategy. Perfect for reviewing security, privacy and ops.
                    </p>
                </div>

            </div>

            <!-- Service 5 -->
            <div class="bg-white border border-gray-200 rounded-[20px] p-8 shadow-sm hover:shadow-md transition-shadow group flex flex-col h-full">
                <div class="mb-6">
                    <div class="w-12 h-12 rounded-xl bg-[#f8fafc] border border-gray-100 flex items-center justify-center text-[#a68c5b] text-[20px] mb-6 group-hover:bg-[#202736] group-hover:text-white transition-colors">
                        <i class="fa-solid fa-laptop-code"></i>
                    </div>
                    <h3 class="text-[20px] font-bold text-[#202736] mb-3 leading-snug">Digital Asset Tech Support</h3>
                    <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                        Help to problem solve localized technical hurdles that require unique skills outside standard IT, including ledger setups and node ops.
                    </p>
                </div>
                <div class="mt-auto pt-6 border-t border-gray-100">
                    <a href="#" class="text-[#202736] font-bold text-[12px] hover:text-[#a68c5b] transition-colors flex items-center gap-2 uppercase tracking-wide">
                        Get Support <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </div>
            </div>

            <!-- Service 6 -->
            <div class="bg-white border border-gray-200 rounded-[20px] p-8 shadow-sm hover:shadow-md transition-shadow group flex flex-col h-full">
                <div class="mb-6">
                    <div class="w-12 h-12 rounded-xl bg-[#f8fafc] border border-gray-100 flex items-center justify-center text-[#a68c5b] text-[20px] mb-6 group-hover:bg-[#202736] group-hover:text-white transition-colors">
                        <i class="fa-solid fa-scroll"></i>
                    </div>
                    <h3 class="text-[20px] font-bold text-[#202736] mb-3 leading-snug">Living Trust Formation</h3>
                    <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                        A broad array designed to execute full scale multi generational asset transfers directly. We sequence processes and mapping to ensure everything executes properly.
                    </p>
                </div>

            </div>

            <!-- Service 7 -->
            <div class="bg-white border border-gray-200 rounded-[20px] p-8 shadow-sm hover:shadow-md transition-shadow group flex flex-col h-full md:col-span-2 lg:col-span-1">
                <div class="mb-6">
                    <div class="w-12 h-12 rounded-xl bg-[#f8fafc] border border-gray-100 flex items-center justify-center text-[#a68c5b] text-[20px] mb-6 group-hover:bg-[#202736] group-hover:text-white transition-colors">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <h3 class="text-[20px] font-bold text-[#202736] mb-3 leading-snug">Family Office Concierge</h3>
                    <p class="text-[13px] text-gray-500 font-medium leading-relaxed">
                        Connect to trusted service providers that we utilize daily for a complete wealth management experience.
                    </p>
                </div>

            </div>

        </div>
    </div>
</section>

<!-- ADDITIONAL SERVICES SECTION -->
<section class="py-24 bg-[#f8fafc] border-t border-gray-100">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16">
            <h2 class="text-[36px] font-serif font-bold text-[#202736] leading-tight mb-4">
                Additional Family Office Services
            </h2>
            <div class="h-[3px] w-16 bg-[#a68c5b] mx-auto mb-6"></div>
            <p class="max-w-2xl mx-auto text-[15px] text-[#64748b] leading-relaxed font-medium">
                Bridging traditional wealth architecture and frontier assets requires specialized services. Let's connect you with professionals who understand both worlds and coordinate those services seamlessly.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <!-- 1 -->
            <div class="bg-white p-6 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] border border-gray-100">
                <i class="fa-solid fa-chart-line text-[#a68c5b] text-[24px] mb-4"></i>
                <h4 class="text-[15px] font-bold text-[#202736] mb-3">Business Valuations</h4>
                <p class="text-[12px] text-gray-500 font-medium mb-5 leading-relaxed">
                    Have our team review independent risk analysis to determine the value of family businesses to assist with strategic exits, succession planning, tax or other complex analysis parameters.
                </p>

            </div>

            <!-- 2 -->
            <div class="bg-white p-6 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] border border-gray-100">
                <i class="fa-solid fa-hand-holding-heart text-[#a68c5b] text-[24px] mb-4"></i>
                <h4 class="text-[15px] font-bold text-[#202736] mb-3">Charitable Planning</h4>
                <p class="text-[12px] text-gray-500 font-medium mb-5 leading-relaxed">
                    Ensure a tax-efficient giving process around traditional and digital assets. Donor-advised funds, charitable trusts, and community foundations allow you to maximize philanthropic impact.
                </p>

            </div>

            <!-- 3 -->
            <div class="bg-white p-6 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] border border-gray-100">
                <i class="fa-solid fa-door-open text-[#a68c5b] text-[24px] mb-4"></i>
                <h4 class="text-[15px] font-bold text-[#202736] mb-3">Strategic Exit Planning</h4>
                <p class="text-[12px] text-gray-500 font-medium mb-5 leading-relaxed">
                    When you're ready to exit your position in a business, we work to optimize metrics for maximum liquidity evaluation, supporting the process alongside management to a successful event.
                </p>

            </div>

            <!-- 4 -->
            <div class="bg-white p-6 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] border border-gray-100">
                <i class="fa-solid fa-users text-[#a68c5b] text-[24px] mb-4"></i>
                <h4 class="text-[15px] font-bold text-[#202736] mb-3">Family Governance</h4>
                <p class="text-[12px] text-gray-500 font-medium mb-5 leading-relaxed">
                    Establish mechanisms for effective family communication, education and succession. Establish communication frameworks and conflict resolution protocols to ensure family unity.
                </p>

            </div>

            <!-- 5 -->
            <div class="bg-white p-6 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] border border-gray-100">
                <i class="fa-solid fa-shield-halved text-[#a68c5b] text-[24px] mb-4"></i>
                <h4 class="text-[15px] font-bold text-[#202736] mb-3">Risk Management</h4>
                <p class="text-[12px] text-gray-500 font-medium mb-5 leading-relaxed">
                    Protect wealth and your standard using specialized strategies to guard your property, health, liability, and specialized asset parameters around key individual frameworks.
                </p>

            </div>

            <!-- 6 -->
            <div class="bg-white p-6 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] border border-gray-100">
                <i class="fa-solid fa-tree text-[#a68c5b] text-[24px] mb-4"></i>
                <h4 class="text-[15px] font-bold text-[#202736] mb-3">Wealth Transfer</h4>
                <p class="text-[12px] text-gray-500 font-medium mb-5 leading-relaxed">
                    Pass wealth across generations within estate planning frameworks to align to max values, traditional holdouts. Trusts, tax strategies, and surrogates aligned seamlessly together.
                </p>

            </div>

            <!-- 7 -->
            <div class="bg-white p-6 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] border border-gray-100">
                <i class="fa-solid fa-monument text-[#a68c5b] text-[24px] mb-4"></i>
                <h4 class="text-[15px] font-bold text-[#202736] mb-3">Legacy Planning</h4>
                <p class="text-[12px] text-gray-500 font-medium mb-5 leading-relaxed">
                    A solid legacy that reflects your values and protects your vision. Deep collaboration with top tier strategists and legal protocols to ensure tax strict compliance metrics.
                </p>

            </div>

            <!-- 8 -->
            <div class="bg-white p-6 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] border border-gray-100">
                <i class="fa-solid fa-file-invoice-dollar text-[#a68c5b] text-[24px] mb-4"></i>
                <h4 class="text-[15px] font-bold text-[#202736] mb-3">Outsourced Accounting</h4>
                <p class="text-[12px] text-gray-500 font-medium mb-5 leading-relaxed">
                    Dedicated personnel to handle daily processes, entities and staff. Consolidate accounting, payroll management, and recurring tech transfer responsibilities seamlessly.
                </p>

            </div>

            <!-- 9 -->
            <div class="bg-white p-6 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] border border-gray-100">
                <i class="fa-solid fa-calculator text-[#a68c5b] text-[24px] mb-4"></i>
                <h4 class="text-[15px] font-bold text-[#202736] mb-3">Proactive Tax Planning</h4>
                <p class="text-[12px] text-gray-500 font-medium mb-5 leading-relaxed">
                    Proactive strategies targeting compliance to core needs. Tax burden redesign parameters across portfolios, strategy implementation, and consultation across business iterations.
                </p>

            </div>

            <!-- 10 -->
            <div class="bg-white p-6 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] border border-gray-100">
                <i class="fa-solid fa-gears text-[#a68c5b] text-[24px] mb-4"></i>
                <h4 class="text-[15px] font-bold text-[#202736] mb-3">Office Administration</h4>
                <p class="text-[12px] text-gray-500 font-medium mb-5 leading-relaxed">
                    Streamline family office operations and overall functions/structure. Coordination scaling, compliance, and professional relationships to build support you need tailored to you.
                </p>

            </div>

            <!-- 11 -->
            <div class="bg-white p-6 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] border border-gray-100">
                <i class="fa-regular fa-lightbulb text-[#a68c5b] text-[24px] mb-4"></i>
                <h4 class="text-[15px] font-bold text-[#202736] mb-3">Family Office Consulting</h4>
                <p class="text-[12px] text-gray-500 font-medium mb-5 leading-relaxed">
                    Strategic advisory for complex family office decisions. Design planning setups tailored specifically toward unique assets architecture, models and navigating transitions securely.
                </p>

            </div>

            <!-- 12 -->
            <div class="bg-white p-6 rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] border border-gray-100">
                <i class="fa-solid fa-building text-[#a68c5b] text-[24px] mb-4"></i>
                <h4 class="text-[15px] font-bold text-[#202736] mb-3">Business Acquisition</h4>
                <p class="text-[12px] text-gray-500 font-medium mb-5 leading-relaxed">
                    Expand inside secure avenues that align with your growth strategy. Financial modeling, comprehensive due diligence, and integrative systems to build out your vision.
                </p>

            </div>
        </div>
    </div>
</section>

<!-- COORDINATE BANNER -->
<section class="py-24 bg-[#202736] text-center px-4 sm:px-6 relative overflow-hidden">
    <!-- Subtle background elements -->
    <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-white opacity-5 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/3"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-[#a68c5b] opacity-10 rounded-full blur-[100px] translate-y-1/3 -translate-x-1/3"></div>
    
    <div class="relative z-10 max-w-[800px] mx-auto">
        <h2 class="text-[32px] sm:text-[40px] font-serif font-bold text-white leading-tight mb-6">
            Ready to Coordinate Your<br>Complete Wealth Picture?
        </h2>
        <div class="h-[3px] w-16 bg-[#a68c5b] mx-auto mb-8"></div>
        <p class="text-[15px] text-gray-300 leading-relaxed font-medium mb-10">
            You wouldn't operate traditional investments around digital assets docs form out office context that coordinates those specific worlds with standard results within an environment where your full interests are represented.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
            <a href="{{ route('get-consultation') }}" class="px-8 py-3.5 bg-[#a68c5b] hover:bg-[#8f784d] text-white font-bold rounded-full text-[13px] transition-colors shadow-md flex items-center gap-2">
                Schedule a Consultation <i class="fa-regular fa-calendar ml-1"></i>
            </a>
            <span class="text-gray-400 font-medium text-[13px]">— OR —</span>
            <a href="mailto:info@dag.io" class="text-white hover:text-[#a68c5b] font-bold text-[13px] uppercase tracking-wider transition-colors">
                INFO@DAG.IO
            </a>
        </div>
    </div>
</section>

@endsection

