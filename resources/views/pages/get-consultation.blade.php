@extends('layouts.frontend')

@section('content')

<!-- PAGE HERO -->
<section class="bg-[#f8fafc] pt-24 pb-16 border-b border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-[42px] sm:text-[52px] font-serif font-bold text-[#202736] leading-tight mb-4">
                Get a Consultation
            </h1>
            <p class="text-[16px] text-gray-500 font-medium">
                Schedule your initial strategy session
            </p>
        </div>
    </div>
</section>

<!-- CONSULTATION INFO -->
<section class="py-24 bg-white">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            
            <!-- Left Info (Col span 5) -->
            <div class="lg:col-span-5 space-y-10">
                <!-- Main Consult -->
                <div>
                    <div class="inline-block px-3 py-1 bg-[#f1f5f9] text-[#64748b] rounded text-[11px] font-bold uppercase tracking-widest mb-6">
                        Initial Client Consultation
                    </div>
                    <h2 class="text-[48px] font-serif font-bold text-[#a68c5b] leading-none mb-6">$300</h2>
                    <p class="text-[15px] text-gray-600 leading-relaxed font-medium mb-6">
                        This session serves as a strategic direction call. While our team cannot provide financial or legal advice, we will assess your needs and recommend the most appropriate next steps to help you create a clear, structured plan moving forward.
                    </p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-3 text-[14px] text-[#202736] font-bold">
                            <i class="fa-solid fa-chevron-right text-[#a68c5b] text-[12px]"></i> 30 Minute Consultation
                        </li>
                        <li class="flex items-center gap-3 text-[14px] text-[#202736] font-bold">
                            <i class="fa-solid fa-chevron-right text-[#a68c5b] text-[12px]"></i> Conducted via Zoom or Phone
                        </li>
                    </ul>
                </div>

                <div class="h-[1px] w-full bg-gray-100"></div>

                <!-- Jake Claver Consult -->
                <div>
                    <div class="inline-block px-3 py-1 bg-[#202736] text-white rounded text-[11px] font-bold uppercase tracking-widest mb-4">
                        1:1 Consultation with Jake Claver
                    </div>
                    <p class="text-[14px] text-gray-500 leading-relaxed font-medium mb-6">
                        Looking for a private 1:1 consultation with Jake Claver? Availability is limited but options are available. Click the button below to schedule.
                    </p>
                    <a href="{{ route('consultation-jake-claver') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-white border-2 border-[#202736] hover:bg-[#202736] hover:text-white text-[#202736] font-bold rounded-lg text-[13px] transition-colors shadow-sm">
                        <i class="fa-regular fa-calendar"></i> Talk With Jake Claver
                    </a>
                </div>
            </div>

            <!-- Right Image (Col span 7) -->
            <div class="lg:col-span-7">
                <div class="relative rounded-2xl overflow-hidden shadow-lg border border-gray-100">
                    <img src="{{ asset('front-img/man-window-looking-thinking-reflection-corporate-599556-pxhere.com_.jpg') }}" alt="Consultation" class="w-full h-auto object-cover">
                    <!-- Overlay decorative element -->
                    <div class="absolute bottom-0 left-0 right-0 h-1/3 bg-gradient-to-t from-[#202736]/40 to-transparent"></div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- BOOKING SECTION -->
<section class="py-24 bg-[#fafafa] border-t border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Divider with Text -->
        <div class="flex items-center justify-center gap-6 mb-16">
            <div class="h-[1px] flex-grow bg-gray-200"></div>
            <h2 class="text-[24px] font-serif font-bold text-[#202736] uppercase tracking-wider whitespace-nowrap">
                Book Your Consultation
            </h2>
            <div class="h-[1px] flex-grow bg-gray-200"></div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)] border border-gray-100 overflow-hidden flex flex-col md:flex-row">
            
            <!-- Sidebar Steps -->
            <div class="w-full md:w-[280px] bg-[#202736] text-white flex flex-col shrink-0">
                <div class="p-8 flex-grow">
                    <div class="space-y-2">
                        <div class="flex items-center gap-4 p-4 rounded-xl bg-white/10 border border-white/5 cursor-pointer transition-colors">
                            <i class="fa-regular fa-calendar text-[#a68c5b] text-[20px]"></i>
                            <span class="font-bold text-[14px]">Date & Time</span>
                        </div>
                        <div class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 border border-transparent cursor-pointer transition-colors opacity-60 hover:opacity-100">
                            <i class="fa-regular fa-user text-[20px]"></i>
                            <span class="font-bold text-[14px]">Your Information</span>
                        </div>
                        <div class="flex items-center gap-4 p-4 rounded-xl hover:bg-white/5 border border-transparent cursor-pointer transition-colors opacity-60 hover:opacity-100">
                            <i class="fa-regular fa-credit-card text-[20px]"></i>
                            <span class="font-bold text-[14px]">Payments</span>
                        </div>
                    </div>
                    
                    <div class="mt-12 pt-8 border-t border-white/10">
                        <p class="text-[12px] text-gray-400 font-medium uppercase tracking-wider mb-2">Get in Touch</p>
                        <a href="mailto:info@digitalascenssiongroups.online" class="text-[13px] font-bold text-white hover:text-[#a68c5b] transition-colors break-words">
                            info@digitalascenssiongroups.online
                        </a>
                    </div>
                </div>
                
                <a href="#" class="p-6 border-t border-white/10 flex items-center justify-between hover:bg-white/5 transition-colors group">
                    <span class="text-[13px] font-bold text-gray-300 group-hover:text-white transition-colors">Collapse menu</span>
                    <i class="fa-solid fa-chevron-down text-gray-500 group-hover:text-white transition-colors"></i>
                </a>
            </div>

            <!-- Calendar Area -->
            <div class="flex-grow p-8 lg:p-12 relative flex flex-col">
                <h3 class="text-[24px] font-serif font-bold text-[#202736] mb-8">Date & Time</h3>
                
                <!-- Controls -->
                <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                    <div class="flex items-center gap-4">
                        <select class="h-[40px] px-4 rounded-lg bg-[#f8fafc] border border-gray-200 text-[14px] font-bold text-[#202736] focus:outline-none focus:border-[#a68c5b]">
                            <option>April</option>
                            <option selected>May</option>
                            <option>June</option>
                        </select>
                        <select class="h-[40px] px-4 rounded-lg bg-[#f8fafc] border border-gray-200 text-[14px] font-bold text-[#202736] focus:outline-none focus:border-[#a68c5b]">
                            <option selected>2026</option>
                            <option>2027</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="w-10 h-10 rounded-lg border border-gray-200 flex items-center justify-center hover:bg-[#f8fafc] hover:border-gray-300 transition-colors text-gray-500">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <button class="w-10 h-10 rounded-lg border border-gray-200 flex items-center justify-center hover:bg-[#f8fafc] hover:border-gray-300 transition-colors text-gray-500">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <div class="text-[13px] text-gray-500 font-medium mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-globe text-[#a68c5b]"></i> Africa/Lagos
                </div>

                <!-- Calendar Grid (Mockup for design purposes) -->
                <div class="grid grid-cols-7 gap-1 sm:gap-2 mb-10">
                    <!-- Headers -->
                    <div class="text-center text-[12px] font-bold text-gray-400 py-2">Mon</div>
                    <div class="text-center text-[12px] font-bold text-gray-400 py-2">Tue</div>
                    <div class="text-center text-[12px] font-bold text-gray-400 py-2">Wed</div>
                    <div class="text-center text-[12px] font-bold text-gray-400 py-2">Thu</div>
                    <div class="text-center text-[12px] font-bold text-gray-400 py-2">Fri</div>
                    <div class="text-center text-[12px] font-bold text-gray-400 py-2">Sat</div>
                    <div class="text-center text-[12px] font-bold text-gray-400 py-2">Sun</div>
                    
                    <!-- Days -->
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-gray-300">27</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-gray-300">28</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-gray-300">29</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-gray-300">30</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">1</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">2</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">3</div>
                    
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">4</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">5</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">6</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">7</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">8</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">9</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">10</div>
                    
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">11</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">12</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">13</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-white bg-[#a68c5b] shadow-md cursor-pointer">14</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">15</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">16</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">17</div>
                    
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">18</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">19</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">20</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">21</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">22</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">23</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">24</div>
                    
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">25</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">26</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">27</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">28</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">29</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">30</div>
                    <div class="aspect-square flex items-center justify-center rounded-lg text-[14px] font-bold text-[#202736] hover:bg-[#f8fafc] border border-transparent hover:border-gray-200 cursor-pointer transition-all">31</div>
                </div>

                <div class="mt-auto pt-8 border-t border-gray-100 flex justify-end">
                    <a href="#" class="px-8 py-3 bg-[#202736] hover:bg-[#111827] text-white font-bold text-[14px] rounded-lg transition-colors shadow-sm uppercase tracking-wide">
                        Continue
                    </a>
                </div>

                <!-- Brand Watermark -->
                <div class="hidden lg:block absolute bottom-8 left-8 -rotate-90 origin-bottom-left text-[11px] font-bold text-gray-300 tracking-[0.3em] uppercase">
                    Innovative Family Office Solutions
                </div>
            </div>
            
        </div>
    </div>
</section>

@endsection

