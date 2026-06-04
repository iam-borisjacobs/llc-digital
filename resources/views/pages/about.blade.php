@extends('layouts.frontend')

@section('content')

<!-- ABOUT HERO -->
<section class="relative bg-white pt-24 pb-20 border-b border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <!-- Content -->
            <div class="max-w-[620px]">
                <div class="inline-block px-3 py-1 bg-[#f1f5f9] text-[#64748b] rounded text-[11px] font-bold uppercase tracking-widest mb-6">
                    Who We Are
                </div>
                <h1 class="text-[42px] sm:text-[48px] font-serif font-bold text-[#1e293b] leading-tight mb-8">
                    Elevating your digital & traditional wealth.
                </h1>
                <p class="text-[15px] text-[#475569] leading-relaxed mb-6 font-medium">
                    Family office services for HNW individuals and families focusing on digital and traditional assets. At Digital Ascension Group, we understand that managing significant wealth requires a sophisticated approach. Our experienced team blends traditional financial planning with an innovative digital asset strategy to provide a cohesive, comprehensive family office solution.
                </p>
                <p class="text-[15px] text-[#475569] leading-relaxed mb-10 font-medium">
                    Protect wealth, ensure its effective distribution. From trusts and estate planning to succession strategies, we will be directly accessible for any needs you may have.
                </p>
            </div>

            <!-- Logo / Visual -->
            <div class="flex justify-center lg:justify-end">
                <img src="{{ asset('front-img/DAG-white-bg-1.png') }}" alt="Digital Ascension Group" class="w-full max-w-[450px] drop-shadow-sm rounded-2xl border border-gray-100">
            </div>

        </div>
    </div>
</section>

<!-- UNLOCK ASPIRATIONS -->
<section class="py-24 bg-[#fafafa]">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <!-- Image -->
            <div class="relative rounded-2xl overflow-hidden shadow-xl">
                <img src="{{ asset('front-img/Digital-Ascension-Group-Mountain.jpg') }}" alt="Mountain Aspirations" class="w-full h-auto object-cover">
            </div>

            <!-- Content -->
            <div class="pl-0 lg:pl-8">
                <h2 class="text-[36px] font-serif font-bold text-[#202736] leading-tight mb-6">
                    Unlock Your Aspirations
                </h2>
                <div class="h-[3px] w-20 bg-[#a68c5b] mb-8"></div>
                <p class="text-[15px] text-gray-600 mb-6 leading-relaxed font-medium">
                    Imagine a future where every financial decision aligns with your core values. At Digital Ascension Group, we don't just manage your wealth—we partner with you to set objectives, identify growth vectors, and architect a financial landscape that reflects your vision.
                </p>
                <p class="text-[15px] text-gray-600 leading-relaxed font-medium">
                    Our commitment is to deliver holistic, integrated advisory that spans from securing your digital assets today to crafting a legacy that endures for generations.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- FAMILY OFFICE SERVICES -->
<section class="py-24 bg-white">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            
            <!-- Text Content -->
            <div class="pr-0 lg:pr-10 pt-4">
                <h2 class="text-[36px] font-serif font-bold text-[#202736] leading-tight mb-6">
                    Family Office Services
                </h2>
                <p class="text-[15px] text-gray-600 mb-6 leading-relaxed font-medium">
                    Our deep expertise spans cryptocurrency custody, entity structuring, tax optimization, and intergenerational wealth transfer. Each client relationship is tailored to reflect the complexity and ambition of today's most forward-facing families.
                </p>
                <p class="text-[15px] text-gray-600 mb-10 leading-relaxed font-medium">
                    As financial stewards in a rapidly evolving landscape, we believe in blending traditional expertise with digital acumen. Whether you're deploying capital into Web3 infrastructure or building philanthropic vehicles, our team integrates every facet of your financial life into a singular, coherent framework.
                </p>
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-[#202736] hover:bg-[#111827] text-white font-bold rounded-full text-[13px] transition-colors shadow-md">
                    Explore All Services <i class="fa-solid fa-arrow-right text-[12px]"></i>
                </a>
            </div>

            <!-- Images & Sub-cards -->
            <div class="relative">
                <div class="rounded-2xl overflow-hidden shadow-lg mb-8 border border-gray-100">
                    <img src="{{ asset('front-img/office-windows.jpg') }}" alt="DAG Office" class="w-full h-[320px] object-cover">
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Sub Card 1 -->
                    <div class="bg-[#f4f5f7] p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <i class="fa-solid fa-lightbulb text-[#a68c5b] text-[24px] mb-4"></i>
                        <h4 class="text-[16px] font-bold text-[#202736] mb-3">Innovation</h4>
                        <p class="text-[12px] text-gray-600 font-medium mb-6 leading-relaxed">
                            Forward-thinking strategies integrating the latest web3 technologies and asset classes into a coherent framework.
                        </p>
                        <a href="{{ route('contact') }}" class="text-[#202736] font-bold text-[12px] hover:text-[#a68c5b] transition-colors flex items-center gap-2">
                            Contact Us <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>
                    
                    <!-- Sub Card 2 -->
                    <div class="bg-[#f4f5f7] p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <i class="fa-solid fa-chess-knight text-[#a68c5b] text-[24px] mb-4"></i>
                        <h4 class="text-[16px] font-bold text-[#202736] mb-3">Expert Guidance</h4>
                        <p class="text-[12px] text-gray-600 font-medium leading-relaxed">
                            Decades of combined experience in structuring wealth across traditional and new economies. We deliver strategy with clarity and precision.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- OUR TEAM -->
<section class="py-24 bg-[#f8fafc] border-t border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-20">
            <h2 class="text-[38px] font-serif font-bold text-[#202736] leading-tight mb-4">
                Our Team
            </h2>
            <div class="h-[3px] w-16 bg-[#a68c5b] mx-auto"></div>
        </div>

        <!-- Chairman -->
        <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 p-8 sm:p-12 mb-16 relative">
            <div class="absolute top-0 left-12 -translate-y-1/2 bg-[#202736] text-white px-6 py-2 rounded-full text-[12px] font-bold tracking-widest uppercase shadow-md">
                Chairman
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_2fr] gap-12 lg:gap-20 items-center mt-4">
                <!-- Photo & Name -->
                <div class="flex flex-col items-center text-center lg:items-start lg:text-left">
                    <img src="{{ asset('front-img/Jake-Claver-Digital-Ascension-Group-CEO-Dallas-Office.jpg') }}" alt="Jake Claver" class="w-full max-w-[320px] rounded-2xl shadow-lg border border-gray-100 mb-6 object-cover aspect-square">
                    <h3 class="text-[28px] font-serif font-bold text-[#202736] mb-1">Jake Claver</h3>
                    <p class="text-[#a68c5b] font-bold uppercase tracking-widest text-[12px]">Founder & CEO</p>
                </div>
                
                <!-- Bio -->
                <div class="space-y-6">
                    <p class="text-[15px] text-gray-600 leading-relaxed font-medium">
                        Jake Claver is a strategic business and advisory professional specializing in digital assets and blockchain technology. A co-founder of Digital Ascension Group (DAG), Jake's career spans over two decades of work building enterprise-grade operational systems and developing innovative frameworks for high-net-worth individuals and families.
                    </p>
                    <p class="text-[15px] text-gray-600 leading-relaxed font-medium">
                        A lifelong technologist, Jake has built his reputation on connecting institutional-caliber expertise with the unique demands of the digital asset class. His strategies integrate legacy wealth planning with modern decentralized finance (DeFi) paradigms, delivering comprehensive solutions that adapt to the speed of blockchain innovation and the need for generational sustainability.
                    </p>
                    <p class="text-[15px] text-gray-600 leading-relaxed font-medium">
                        Jake and his team work with clients who share a vision: to not only grow and protect wealth, but position themselves at the forefront of the greatest generational transfer of value in modern history. Through DAG, Jake provides the intersection of institutional infrastructure, operational security processes, and the ability to navigate the cutting edge of digital asset management within sound, legacy wealth planning protocols.
                    </p>
                    <div class="pt-4">
                        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-[#f4f5f7] hover:bg-[#e2e8f0] text-[#202736] font-bold rounded-full text-[13px] transition-colors border border-gray-200">
                            Book Consultation with Jake
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Team Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Team Member 1 -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition-shadow">
                <img src="{{ asset('front-img/Daniel-Hoinowski.jpeg') }}" alt="Daniel Hoinowski" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-gray-50 shadow-sm mb-6">
                <h3 class="text-[18px] font-bold text-[#202736] uppercase tracking-wide mb-2">Daniel Hoinowski</h3>
                <p class="text-[13px] text-gray-500 font-medium mb-6 px-4">In-house strategist delivering advisory</p>
                <div class="flex items-center justify-center gap-4 text-gray-400">
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-regular fa-envelope"></i></a>
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition-shadow">
                <img src="{{ asset('front-img/Max-Avery.jpg') }}" alt="Max Avery" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-gray-50 shadow-sm mb-6">
                <h3 class="text-[18px] font-bold text-[#202736] uppercase tracking-wide mb-2">Max Avery</h3>
                <p class="text-[13px] text-gray-500 font-medium mb-6 px-4">In-house strategist delivering advisory</p>
                <div class="flex items-center justify-center gap-4 text-gray-400">
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-regular fa-envelope"></i></a>
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md transition-shadow">
                <img src="{{ asset('front-img/Erin-Friez.jpg') }}" alt="Erin Friez" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-gray-50 shadow-sm mb-6">
                <h3 class="text-[18px] font-bold text-[#202736] uppercase tracking-wide mb-2">Erin Friez</h3>
                <p class="text-[13px] text-gray-500 font-medium mb-6 px-4">Compliance and operational advisory at Digital Ascension Group</p>
                <div class="flex items-center justify-center gap-4 text-gray-400">
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-regular fa-envelope"></i></a>
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="#" class="hover:text-[#202736] transition-colors"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection

