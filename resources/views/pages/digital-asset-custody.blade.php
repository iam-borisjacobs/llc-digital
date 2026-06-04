@extends('layouts.frontend')

@section('content')

<!-- PAGE HERO -->
<section class="bg-[#202736] pt-24 pb-16 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-0 left-0 w-[400px] h-[400px] bg-[#a68c5b] opacity-10 rounded-full blur-[100px] -translate-y-1/2 -translate-x-1/3"></div>
    </div>
    
    <div class="relative z-10 max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-[42px] sm:text-[52px] font-serif font-bold text-white leading-tight mb-4">
            Digital Asset Custody
        </h1>
        <p class="max-w-2xl mx-auto text-[16px] text-gray-300 font-medium">
            Institutional-grade security for your digital wealth
        </p>
    </div>
</section>

<!-- INTRO SECTION -->
<section class="py-24 bg-white border-b border-gray-100">
    <div class="max-w-[900px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-block px-3 py-1 bg-[#f1f5f9] text-[#64748b] rounded text-[11px] font-bold uppercase tracking-widest mb-6">
            Overview
        </div>
        <h2 class="text-[32px] sm:text-[36px] font-serif font-bold text-[#202736] leading-tight mb-6">
            Digital Asset Custody with Digital Ascension Group
        </h2>
        <div class="h-[3px] w-16 bg-[#a68c5b] mx-auto mb-8"></div>
        <p class="text-[15px] text-[#475569] leading-relaxed font-medium">
            Digital Asset Custody plays an important role in the changing world of cryptocurrencies and blockchain-based assets. With the market value exceeding $1 trillion and financial institutions entering the space, secure custody solutions support investor confidence and wider adoption. These services provide secure storage of cryptographic keys, which establish ownership and enable transactions of digital assets.
        </p>
    </div>
</section>

<!-- STRATEGY + CLIENT SECTION -->
<section class="py-20 bg-[#fafafa]">
    <div class="max-w-[1100px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-24 relative">
            
            <!-- Vertical Divider (Desktop) -->
            <div class="hidden md:block absolute top-1/2 left-1/2 w-[1px] h-[70%] bg-gray-200 -translate-x-1/2 -translate-y-1/2"></div>

            <!-- Build Your Strategy -->
            <div class="text-center md:text-right md:pr-4 flex flex-col justify-center">
                <h2 class="text-[26px] font-serif font-bold text-[#202736] mb-4">Build Your Strategy</h2>
                <p class="text-[14px] text-gray-500 font-medium leading-relaxed mb-8 max-w-sm mx-auto md:mx-0 md:ml-auto">
                    Ready to get started? Contact Digital Ascension Group to discuss how our custody solutions can support your specific requirements.
                </p>
                <div class="md:ml-auto">
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-3 bg-[#202736] hover:bg-[#111827] text-white font-bold rounded-full text-[13px] transition-colors shadow-sm">
                        Contact Us <i class="fa-solid fa-arrow-right text-[12px]"></i>
                    </a>
                </div>
            </div>

            <!-- Already a Client -->
            <div class="text-center md:text-left md:pl-4 flex flex-col justify-center">
                <h2 class="text-[26px] font-serif font-bold text-[#202736] mb-4">Already a Client?</h2>
                <p class="text-[14px] text-gray-500 font-medium leading-relaxed mb-8 max-w-sm mx-auto md:mx-0 md:mr-auto">
                    If you're already a Digital Ascension Group client and need to pay your onboarding fee, click this button to enter your payment details.
                </p>
                <div class="md:mr-auto">
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-3 bg-white hover:bg-gray-50 border border-gray-200 text-[#202736] font-bold rounded-full text-[13px] transition-colors shadow-sm">
                        Pay Onboarding Fee <i class="fa-solid fa-arrow-right text-[12px]"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- SECURE CUSTODY SECTION -->
<section class="py-24 bg-white border-t border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-[1.5fr_1fr] gap-16 lg:gap-24 items-center">
            
            <!-- Features List -->
            <div>
                <h2 class="text-[36px] font-serif font-bold text-[#202736] leading-tight mb-10">
                    Secure Digital Asset Custody
                </h2>
                
                <ul class="space-y-6">
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-[#f8fafc] border border-gray-200 flex items-center justify-center shrink-0 mt-0.5">
                            <i class="fa-solid fa-check text-[10px] text-[#202736]"></i>
                        </div>
                        <p class="text-[15px] text-gray-600 leading-relaxed">
                            <strong class="text-[#202736]">Strong Security Framework:</strong> Our technology implements multiple security layers, providing thorough protection while maintaining efficient transaction processing. Your assets receive protection against external threats and internal risks.
                        </p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-[#f8fafc] border border-gray-200 flex items-center justify-center shrink-0 mt-0.5">
                            <i class="fa-solid fa-check text-[10px] text-[#202736]"></i>
                        </div>
                        <p class="text-[15px] text-gray-600 leading-relaxed">
                            <strong class="text-[#202736]">Balanced Access:</strong> Our custody solutions maintain security while enabling asset accessibility.
                        </p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-[#f8fafc] border border-gray-200 flex items-center justify-center shrink-0 mt-0.5">
                            <i class="fa-solid fa-check text-[10px] text-[#202736]"></i>
                        </div>
                        <p class="text-[15px] text-gray-600 leading-relaxed">
                            <strong class="text-[#202736]">Regulation-Aligned Practice:</strong> Asset management follows current regulations, helping reduce legal and operational risks.
                        </p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-[#f8fafc] border border-gray-200 flex items-center justify-center shrink-0 mt-0.5">
                            <i class="fa-solid fa-check text-[10px] text-[#202736]"></i>
                        </div>
                        <p class="text-[15px] text-gray-600 leading-relaxed">
                            <strong class="text-[#202736]">Straightforward Management:</strong> You can concentrate on investment decisions while we handle asset security. The client portal makes portfolio management clear and direct.
                        </p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-[#f8fafc] border border-gray-200 flex items-center justify-center shrink-0 mt-0.5">
                            <i class="fa-solid fa-check text-[10px] text-[#202736]"></i>
                        </div>
                        <p class="text-[15px] text-gray-600 leading-relaxed">
                            <strong class="text-[#202736]">Financial Sector Background:</strong> Our experience in traditional finance informs our practices in digital asset management.
                        </p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-[#f8fafc] border border-gray-200 flex items-center justify-center shrink-0 mt-0.5">
                            <i class="fa-solid fa-check text-[10px] text-[#202736]"></i>
                        </div>
                        <p class="text-[15px] text-gray-600 leading-relaxed">
                            <strong class="text-[#202736]">Adaptable Technology:</strong> As digital assets continue to develop, our systems adapt to support new assets and opportunities.
                        </p>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-6 h-6 rounded-full bg-[#f8fafc] border border-gray-200 flex items-center justify-center shrink-0 mt-0.5">
                            <i class="fa-solid fa-check text-[10px] text-[#202736]"></i>
                        </div>
                        <p class="text-[15px] text-gray-600 leading-relaxed">
                            <strong class="text-[#202736]">Protected Holdings:</strong> Your assets receive protection through both technical measures and insurance coverage.
                        </p>
                    </li>
                </ul>
            </div>

            <!-- Logo Graphic -->
            <div class="text-center bg-[#f8fafc] rounded-3xl p-12 border border-gray-100 flex flex-col items-center justify-center h-full">
                <img src="{{ asset('front-img/DAG-white-bg-1.png') }}" alt="Digital Ascension Group" class="w-full max-w-[280px] mb-8 mix-blend-multiply opacity-90">
                <p class="text-[16px] font-bold text-[#202736] tracking-[0.2em] uppercase leading-tight">
                    Digital Ascension<br>Group
                </p>
            </div>

        </div>
    </div>
</section>

<!-- CTA BANNER -->
<section class="py-20 bg-[#202736] text-center px-4 sm:px-6 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-tr from-[#111827] to-[#202736] z-0"></div>
    <div class="relative z-10 max-w-[800px] mx-auto">
        <h2 class="text-[32px] font-serif font-bold text-white leading-tight mb-8">
            Start the Conversation
        </h2>
        <div class="flex items-center justify-center">
            <a href="{{ route('get-consultation') }}" class="px-8 py-3.5 bg-transparent border-2 border-white hover:bg-white hover:text-[#202736] text-white font-bold rounded-full text-[13px] transition-colors flex items-center gap-2">
                <i class="fa-regular fa-calendar"></i> Schedule a Consultation
            </a>
        </div>
    </div>
</section>

@endsection

