@extends('layouts.frontend')

@section('content')

<!-- BLOG HERO -->
<section class="bg-[#202736] pt-24 pb-16 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#a68c5b] opacity-10 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/3"></div>
    </div>
    
    <div class="relative z-10 max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <!-- Featured Image -->
            <div class="rounded-2xl overflow-hidden shadow-2xl relative group order-2 lg:order-1">
                <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors z-10"></div>
                <img src="{{ asset('front-img/Digital-Ascension-Group-Blog-25-36.jpg') }}" alt="Featured Blog" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
            </div>

            <!-- Featured Text -->
            <div class="order-1 lg:order-2">
                <div class="inline-block px-3 py-1 bg-[#a68c5b] text-white rounded text-[11px] font-bold uppercase tracking-widest mb-6 shadow-sm">
                    Featured
                </div>
                <h1 class="text-[32px] sm:text-[42px] font-serif font-bold text-white leading-tight mb-6">
                    Digital Asset Custody: A Complete Guide for HNW Individuals
                </h1>
                <p class="text-[15px] text-gray-300 leading-relaxed font-medium mb-8">
                    Understanding the landscape of institutional-grade crypto custody and how families can protect their digital wealth.
                </p>
                <a href="#" class="inline-flex items-center gap-2 px-8 py-3.5 bg-white hover:bg-gray-100 text-[#202736] font-bold rounded-full text-[13px] transition-colors shadow-sm uppercase tracking-wide">
                    Read Article <i class="fa-solid fa-arrow-right text-[12px]"></i>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- BLOG CONTENT -->
<section class="py-24 bg-[#fafafa]">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <!-- MAIN FEED (Col span 8) -->
            <div class="lg:col-span-8">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- Post 1 -->
                    <a href="{{ route('digital-asset-custody') }}" class="group bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col h-full">
                        <div class="h-[240px] overflow-hidden relative">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors z-10"></div>
                            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Blog Post" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="p-8 flex flex-col flex-grow">
                            <span class="text-[11px] font-bold text-[#a68c5b] uppercase tracking-widest mb-3">Crypto Custody</span>
                            <h3 class="text-[20px] font-bold text-[#202736] leading-tight mb-4 group-hover:text-[#a68c5b] transition-colors">
                                Self-Custody vs Institutional Custody: Finding the Right Balance
                            </h3>
                            <p class="text-[14px] text-gray-500 font-medium leading-relaxed mb-6 flex-grow">
                                An in-depth comparison of self-custody and institutional custody approaches for HNW crypto holders, exploring risk vectors, insurance coverage, and operational considerations.
                            </p>
                            <div class="flex items-center justify-between text-[12px] text-gray-400 font-bold border-t border-gray-100 pt-4 mt-auto">
                                <span class="flex items-center gap-2"><i class="fa-regular fa-clock"></i> March 15, 2024</span>
                                <span class="flex items-center gap-2"><i class="fa-regular fa-user"></i> Jake Claver</span>
                            </div>
                        </div>
                    </a>

                    <!-- Post 2 -->
                    <a href="{{ route('blog-wills-trusts-digital-assets') }}" class="group bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col h-full">
                        <div class="h-[240px] overflow-hidden relative">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors z-10"></div>
                            <img src="{{ asset('front-img/startup-funding-deal-room.jpg') }}" alt="Blog Post" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="p-8 flex flex-col flex-grow">
                            <span class="text-[11px] font-bold text-[#a68c5b] uppercase tracking-widest mb-3">Estate Planning</span>
                            <h3 class="text-[20px] font-bold text-[#202736] leading-tight mb-4 group-hover:text-[#a68c5b] transition-colors">
                                Wills, Trusts and Digital Assets: Protecting Your Crypto Inheritance
                            </h3>
                            <p class="text-[14px] text-gray-500 font-medium leading-relaxed mb-6 flex-grow">
                                How to ensure your digital assets are properly included in your estate plan, from key management protocols to trust structuring for multi-generational transfer.
                            </p>
                            <div class="flex items-center justify-between text-[12px] text-gray-400 font-bold border-t border-gray-100 pt-4 mt-auto">
                                <span class="flex items-center gap-2"><i class="fa-regular fa-clock"></i> February 15, 2024</span>
                                <span class="flex items-center gap-2"><i class="fa-regular fa-user"></i> DAG</span>
                            </div>
                        </div>
                    </a>

                    <!-- Post 3 -->
                    <a href="{{ route('blog-family-office-investment-policy') }}" class="group bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col h-full">
                        <div class="h-[240px] overflow-hidden relative">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors z-10"></div>
                            <img src="{{ asset('front-img/charles-deluvio-Lks7vei-eAg-unsplash-scaled.jpg') }}" alt="Blog Post" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="p-8 flex flex-col flex-grow">
                            <span class="text-[11px] font-bold text-[#a68c5b] uppercase tracking-widest mb-3">Family Office</span>
                            <h3 class="text-[20px] font-bold text-[#202736] leading-tight mb-4 group-hover:text-[#a68c5b] transition-colors">
                                How to Create a Family Office Investment Policy for Digital Assets
                            </h3>
                            <p class="text-[14px] text-gray-500 font-medium leading-relaxed mb-6 flex-grow">
                                A framework for building a comprehensive investment policy statement that accounts for the unique characteristics and volatility of digital asset classes.
                            </p>
                            <div class="flex items-center justify-between text-[12px] text-gray-400 font-bold border-t border-gray-100 pt-4 mt-auto">
                                <span class="flex items-center gap-2"><i class="fa-regular fa-clock"></i> February 12, 2024</span>
                                <span class="flex items-center gap-2"><i class="fa-regular fa-user"></i> Jake Claver</span>
                            </div>
                        </div>
                    </a>

                    <!-- Post 4 -->
                    <a href="{{ route('blog-probate-letters-testamentary') }}" class="group bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col h-full">
                        <div class="h-[240px] overflow-hidden relative">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors z-10"></div>
                            <img src="{{ asset('front-img/man-window-looking-thinking-reflection-corporate-599556-pxhere.com_.jpg') }}" alt="Blog Post" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="p-8 flex flex-col flex-grow">
                            <span class="text-[11px] font-bold text-[#a68c5b] uppercase tracking-widest mb-3">Legal</span>
                            <h3 class="text-[20px] font-bold text-[#202736] leading-tight mb-4 group-hover:text-[#a68c5b] transition-colors">
                                How Crypto Holders Should Navigate Probate and Letters Testamentary
                            </h3>
                            <p class="text-[14px] text-gray-500 font-medium leading-relaxed mb-6 flex-grow">
                                Understanding the intersection of probate law and digital assets. A practical guide to avoiding common mistakes when passing on crypto wealth.
                            </p>
                            <div class="flex items-center justify-between text-[12px] text-gray-400 font-bold border-t border-gray-100 pt-4 mt-auto">
                                <span class="flex items-center gap-2"><i class="fa-regular fa-clock"></i> February 7, 2024</span>
                                <span class="flex items-center gap-2"><i class="fa-regular fa-user"></i> DAG</span>
                            </div>
                        </div>
                    </a>

                    <!-- Post 5 -->
                    <a href="#" class="group bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col h-full">
                        <div class="h-[240px] overflow-hidden relative">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors z-10"></div>
                            <img src="{{ asset('front-img/crypto-investment-wealth-digital-assets-12.jpg') }}" alt="Blog Post" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="p-8 flex flex-col flex-grow">
                            <span class="text-[11px] font-bold text-[#a68c5b] uppercase tracking-widest mb-3">Wealth Management</span>
                            <h3 class="text-[20px] font-bold text-[#202736] leading-tight mb-4 group-hover:text-[#a68c5b] transition-colors">
                                Estate Planning for High-Net-Worth Digital Professionals
                            </h3>
                            <p class="text-[14px] text-gray-500 font-medium leading-relaxed mb-6 flex-grow">
                                Strategies and frameworks for digital professionals who have accumulated significant wealth through technology and crypto-related careers.
                            </p>
                            <div class="flex items-center justify-between text-[12px] text-gray-400 font-bold border-t border-gray-100 pt-4 mt-auto">
                                <span class="flex items-center gap-2"><i class="fa-regular fa-clock"></i> February 1, 2024</span>
                                <span class="flex items-center gap-2"><i class="fa-regular fa-user"></i> Jake Claver</span>
                            </div>
                        </div>
                    </a>

                    <!-- Post 6 -->
                    <a href="#" class="group bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-all flex flex-col h-full">
                        <div class="h-[240px] overflow-hidden relative">
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors z-10"></div>
                            <img src="{{ asset('front-img/Digital-Ascension-Group-UHNW-HNW-Family-Office-Services-3.jpg') }}" alt="Blog Post" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="p-8 flex flex-col flex-grow">
                            <span class="text-[11px] font-bold text-[#a68c5b] uppercase tracking-widest mb-3">Tax Strategy</span>
                            <h3 class="text-[20px] font-bold text-[#202736] leading-tight mb-4 group-hover:text-[#a68c5b] transition-colors">
                                Proactive Tax Planning Strategies for Crypto Investors in 2024
                            </h3>
                            <p class="text-[14px] text-gray-500 font-medium leading-relaxed mb-6 flex-grow">
                                Navigate the evolving regulatory landscape with tax-efficient strategies designed specifically for digital asset portfolios and DeFi yields.
                            </p>
                            <div class="flex items-center justify-between text-[12px] text-gray-400 font-bold border-t border-gray-100 pt-4 mt-auto">
                                <span class="flex items-center gap-2"><i class="fa-regular fa-clock"></i> January 25, 2024</span>
                                <span class="flex items-center gap-2"><i class="fa-regular fa-user"></i> DAG</span>
                            </div>
                        </div>
                    </a>

                </div>
            </div>

            <!-- SIDEBAR (Col span 4) -->
            <aside class="lg:col-span-4 space-y-8 lg:sticky lg:top-24">
                
                <!-- Search -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h4 class="text-[16px] font-bold text-[#202736] mb-4">Search</h4>
                    <div class="relative">
                        <input type="text" placeholder="Search articles..." class="w-full h-[45px] pl-4 pr-12 rounded-lg bg-[#f8fafc] border border-gray-200 text-[14px] text-gray-700 focus:outline-none focus:border-[#a68c5b] focus:ring-1 focus:ring-[#a68c5b] transition-colors">
                        <button class="absolute right-0 top-0 h-full px-4 text-gray-400 hover:text-[#a68c5b] transition-colors">
                            <i class="fa-solid fa-search"></i>
                        </button>
                    </div>
                </div>

                <!-- Recent Posts -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h4 class="text-[16px] font-bold text-[#202736] mb-4">Recent Posts</h4>
                    <ul class="space-y-4">
                        <li>
                            <a href="#" class="text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors leading-relaxed block">
                                Self-Custody vs Institutional Custody
                            </a>
                        </li>
                        <li class="border-t border-gray-100 pt-4">
                            <a href="{{ route('blog-wills-trusts-digital-assets') }}" class="text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors leading-relaxed block">
                                Wills, Trusts and Digital Assets
                            </a>
                        </li>
                        <li class="border-t border-gray-100 pt-4">
                            <a href="{{ route('blog-family-office-investment-policy') }}" class="text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors leading-relaxed block">
                                Family Office Investment Policy
                            </a>
                        </li>
                        <li class="border-t border-gray-100 pt-4">
                            <a href="{{ route('blog-probate-letters-testamentary') }}" class="text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors leading-relaxed block">
                                Navigating Probate and Letters Testamentary
                            </a>
                        </li>
                        <li class="border-t border-gray-100 pt-4">
                            <a href="#" class="text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors leading-relaxed block">
                                Estate Planning for Digital Professionals
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Categories -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h4 class="text-[16px] font-bold text-[#202736] mb-4">Categories</h4>
                    <ul class="space-y-3">
                        <li>
                            <a href="#" class="flex items-center justify-between text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors group">
                                <span>Crypto Custody</span>
                                <span class="text-[12px] text-gray-400 group-hover:text-[#a68c5b] transition-colors">(4)</span>
                            </a>
                        </li>
                        <li class="border-t border-gray-100 pt-3">
                            <a href="#" class="flex items-center justify-between text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors group">
                                <span>Estate Planning</span>
                                <span class="text-[12px] text-gray-400 group-hover:text-[#a68c5b] transition-colors">(6)</span>
                            </a>
                        </li>
                        <li class="border-t border-gray-100 pt-3">
                            <a href="#" class="flex items-center justify-between text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors group">
                                <span>Family Office</span>
                                <span class="text-[12px] text-gray-400 group-hover:text-[#a68c5b] transition-colors">(3)</span>
                            </a>
                        </li>
                        <li class="border-t border-gray-100 pt-3">
                            <a href="#" class="flex items-center justify-between text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors group">
                                <span>Legal</span>
                                <span class="text-[12px] text-gray-400 group-hover:text-[#a68c5b] transition-colors">(2)</span>
                            </a>
                        </li>
                        <li class="border-t border-gray-100 pt-3">
                            <a href="#" class="flex items-center justify-between text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors group">
                                <span>Tax Strategy</span>
                                <span class="text-[12px] text-gray-400 group-hover:text-[#a68c5b] transition-colors">(5)</span>
                            </a>
                        </li>
                        <li class="border-t border-gray-100 pt-3">
                            <a href="#" class="flex items-center justify-between text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors group">
                                <span>Wealth Management</span>
                                <span class="text-[12px] text-gray-400 group-hover:text-[#a68c5b] transition-colors">(7)</span>
                            </a>
                        </li>
                    </ul>
                </div>

            </aside>

        </div>
    </div>
</section>

@endsection

