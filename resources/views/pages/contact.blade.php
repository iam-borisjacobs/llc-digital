@extends('layouts.frontend')

@section('content')

<!-- CONTACT HERO -->
<section class="bg-[#f8fafc] pt-24 pb-16 border-b border-gray-100 relative overflow-hidden">
    <div class="absolute inset-0 z-0 opacity-40">
        <div class="absolute top-0 right-0 w-full h-full bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-gray-200 via-transparent to-transparent"></div>
    </div>
    
    <div class="relative z-10 max-w-[900px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-block px-3 py-1 bg-white border border-gray-200 text-[#64748b] rounded text-[11px] font-bold uppercase tracking-widest mb-6 shadow-sm">
            Ready to talk?
        </div>
        <h1 class="text-[42px] sm:text-[52px] font-serif font-bold text-[#202736] leading-tight mb-6">
            Take the next step
        </h1>
        <p class="text-[16px] text-gray-500 leading-relaxed font-medium">
            You've built something. Now you need someone who gets it. Digital Ascension Group works with clients to plan for what comes next. Our team focuses on <em class="text-[#a68c5b] not-italic font-bold">long-term strategy</em> designed to address your specific goals.
        </p>
    </div>
</section>

<!-- CONTACT MAIN SECTION -->
<section class="py-24 bg-white relative">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <!-- LEFT: OFFICE LOCATION (Col span 3) -->
            <div class="lg:col-span-3">
                <div class="bg-[#f8fafc] rounded-2xl p-6 border border-gray-100 shadow-sm sticky top-24">
                    <h3 class="text-[18px] font-bold text-[#202736] mb-4 pb-4 border-b border-gray-200">Office Location</h3>
                    <div class="rounded-xl overflow-hidden mb-5">
                        <img src="{{ asset('front-img/Digital-Ascension-Group-5910-N-Central-Dallas.jpeg') }}" alt="Dallas Office" class="w-full h-auto object-cover">
                    </div>
                    <address class="not-italic text-[14px] text-gray-600 leading-relaxed mb-6 font-medium">
                        6910 North Central Expressway<br>
                        Suite 1450<br>
                        Dallas, Texas<br>
                        75206
                    </address>
                    <div class="space-y-3">
                        <p class="flex items-center gap-3 text-[13px] text-gray-500 font-medium">
                            <i class="fa-solid fa-clock text-[#a68c5b]"></i> Available by Appointment
                        </p>
                        <p class="flex items-center gap-3 text-[13px] text-gray-500 font-medium">
                            <i class="fa-solid fa-location-dot text-[#a68c5b]"></i> Dallas, Texas
                        </p>
                    </div>
                </div>
            </div>

            <!-- CENTER: FORM (Col span 6) -->
            <div class="lg:col-span-6 bg-white rounded-2xl p-8 sm:p-10 border border-gray-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)]">
                <h2 class="text-[28px] font-serif font-bold text-[#202736] mb-2">Send us a message</h2>
                <p class="text-[14px] text-gray-500 font-medium mb-8">Contact us via email using this form.</p>

                @if(session('success'))
                    <div class="mb-4 p-4 rounded-lg bg-green-50 text-green-700 text-sm font-medium border border-green-200">
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 p-4 rounded-lg bg-red-50 text-red-700 text-sm font-medium border border-red-200">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Inquiry Type -->
                    <div>
                        <label class="block text-[13px] font-bold text-[#202736] mb-2">What is the nature of your inquiry? *</label>
                        <select name="inquiry_type" required class="w-full h-[45px] px-4 rounded-lg bg-[#f8fafc] border border-gray-200 text-[14px] text-gray-700 focus:outline-none focus:border-[#a68c5b] focus:ring-1 focus:ring-[#a68c5b] transition-colors">
                            <option value="">-- Select --</option>
                            <option>Family Office Concierge Services</option>
                            <option>Digital Asset Custody</option>
                            <option>Wealth Management</option>
                            <option>Private Consultation</option>
                            <option>Entity Formation</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <!-- Name -->
                    <div>
                        <label class="block text-[13px] font-bold text-[#202736] mb-2">Name *</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <input type="text" name="first_name" placeholder="First" required class="w-full h-[45px] px-4 rounded-lg bg-[#f8fafc] border border-gray-200 text-[14px] text-gray-700 focus:outline-none focus:border-[#a68c5b] focus:ring-1 focus:ring-[#a68c5b] transition-colors">
                            </div>
                            <div>
                                <input type="text" name="last_name" placeholder="Last" required class="w-full h-[45px] px-4 rounded-lg bg-[#f8fafc] border border-gray-200 text-[14px] text-gray-700 focus:outline-none focus:border-[#a68c5b] focus:ring-1 focus:ring-[#a68c5b] transition-colors">
                            </div>
                        </div>
                    </div>

                    <!-- Contact Details -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[13px] font-bold text-[#202736] mb-2">Email *</label>
                            <input type="email" name="email" required class="w-full h-[45px] px-4 rounded-lg bg-[#f8fafc] border border-gray-200 text-[14px] text-gray-700 focus:outline-none focus:border-[#a68c5b] focus:ring-1 focus:ring-[#a68c5b] transition-colors">
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-[#202736] mb-2">Phone *</label>
                            <input type="tel" name="phone" required class="w-full h-[45px] px-4 rounded-lg bg-[#f8fafc] border border-gray-200 text-[14px] text-gray-700 focus:outline-none focus:border-[#a68c5b] focus:ring-1 focus:ring-[#a68c5b] transition-colors">
                        </div>
                    </div>

                    <!-- Family Status -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-lg bg-[#f8fafc] border border-gray-100">
                            <label class="block text-[13px] font-bold text-[#202736] mb-3">Are you married? *</label>
                            <div class="flex items-center gap-6">
                                <label class="flex items-center gap-2 cursor-pointer text-[14px] text-gray-600 font-medium">
                                    <input type="radio" name="married" value="yes" required class="text-[#a68c5b] focus:ring-[#a68c5b]"> Yes
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer text-[14px] text-gray-600 font-medium">
                                    <input type="radio" name="married" value="no" class="text-[#a68c5b] focus:ring-[#a68c5b]"> No
                                </label>
                            </div>
                        </div>
                        <div class="p-4 rounded-lg bg-[#f8fafc] border border-gray-100">
                            <label class="block text-[13px] font-bold text-[#202736] mb-3">Do you have children? *</label>
                            <div class="flex items-center gap-6">
                                <label class="flex items-center gap-2 cursor-pointer text-[14px] text-gray-600 font-medium">
                                    <input type="radio" name="children" value="yes" required class="text-[#a68c5b] focus:ring-[#a68c5b]"> Yes
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer text-[14px] text-gray-600 font-medium">
                                    <input type="radio" name="children" value="no" class="text-[#a68c5b] focus:ring-[#a68c5b]"> No
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Holdings -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[13px] font-bold text-[#202736] mb-2">Current XRP Holdings *</label>
                            <select name="xrp_holdings" required class="w-full h-[45px] px-4 rounded-lg bg-[#f8fafc] border border-gray-200 text-[14px] text-gray-700 focus:outline-none focus:border-[#a68c5b] focus:ring-1 focus:ring-[#a68c5b] transition-colors">
                                <option value="">-- Select --</option>
                                <option>Less than 50K XRP</option>
                                <option>50K - 100K XRP</option>
                                <option>100K - 500K XRP</option>
                                <option>500K+ XRP</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-[#202736] mb-2">Total Asset Holdings *</label>
                            <select name="total_assets" required class="w-full h-[45px] px-4 rounded-lg bg-[#f8fafc] border border-gray-200 text-[14px] text-gray-700 focus:outline-none focus:border-[#a68c5b] focus:ring-1 focus:ring-[#a68c5b] transition-colors">
                                <option value="">-- Select --</option>
                                <option>Less than $500K USD</option>
                                <option>$500K - $1M USD</option>
                                <option>$1M - $5M USD</option>
                                <option>$5M+ USD</option>
                            </select>
                        </div>
                    </div>

                    <!-- Philanthropic -->
                    <div class="p-4 rounded-lg bg-[#f8fafc] border border-gray-100">
                        <label class="block text-[13px] font-bold text-[#202736] mb-3">Philanthropic Interests? *</label>
                        <div class="flex items-center gap-6">
                            <label class="flex items-center gap-2 cursor-pointer text-[14px] text-gray-600 font-medium">
                                <input type="radio" name="philanthropy" value="yes" required class="text-[#a68c5b] focus:ring-[#a68c5b]"> Yes
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer text-[14px] text-gray-600 font-medium">
                                <input type="radio" name="philanthropy" value="no" class="text-[#a68c5b] focus:ring-[#a68c5b]"> No
                            </label>
                        </div>
                    </div>

                    <!-- Message -->
                    <div>
                        <label class="block text-[13px] font-bold text-[#202736] mb-2">Message *</label>
                        <textarea rows="5" name="message" required class="w-full p-4 rounded-lg bg-[#f8fafc] border border-gray-200 text-[14px] text-gray-700 focus:outline-none focus:border-[#a68c5b] focus:ring-1 focus:ring-[#a68c5b] transition-colors resize-none"></textarea>
                    </div>

                    <!-- Consent -->
                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-100">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <div class="mt-1 shrink-0">
                                <input type="checkbox" name="consent" required class="rounded border-gray-300 text-[#a68c5b] focus:ring-[#a68c5b]">
                            </div>
                            <div class="text-[11px] text-gray-500 leading-relaxed">
                                I agree to receive marketing communications from Digital Ascension Group, including call, text messages, and emails at the number and email address I provided. By submitting this form, I provide my express written consent for Digital Ascension Group to contact me using automated dialing technology, pre-recorded/artificial voice messages, SMS/text messages, and email for marketing and informational purposes. I understand that my consent is not required to make a purchase. Message and data rates may apply. I may revoke my consent at any time by replying STOP to any text message or by contacting Digital Ascension Group directly.
                            </div>
                        </label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="w-full h-[50px] bg-[#202736] hover:bg-[#111827] text-white font-bold text-[14px] rounded-lg transition-colors shadow-sm uppercase tracking-wide">
                        Submit
                    </button>
                </form>
            </div>

            <!-- RIGHT: SIDEBAR PROMOS (Col span 3) -->
            <div class="lg:col-span-3 space-y-6">
                
                <!-- Promo 1 -->
                <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="h-[140px] overflow-hidden">
                        <img src="{{ asset('front-img/phone-meeting-consultation.png') }}" alt="Private Consultation" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <h4 class="text-[16px] font-bold text-[#202736] mb-2">Private Consultation</h4>
                        <p class="text-[13px] text-gray-500 font-medium leading-relaxed mb-5">
                            Schedule a personalized 1:1 consultation with a member of our team.
                        </p>
                        <a href="{{ route('get-consultation') }}" class="w-full flex items-center justify-center gap-2 py-2.5 bg-[#f8fafc] border border-gray-200 hover:bg-[#202736] hover:text-white hover:border-[#202736] text-[#202736] font-bold text-[12px] rounded-lg transition-colors">
                            <i class="fa-regular fa-calendar"></i> Schedule
                        </a>
                    </div>
                </div>

                <!-- Promo 2 -->
                <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                    <div class="h-[140px] overflow-hidden">
                        <img src="{{ asset('front-img/wealth-strategy-dinner-divider.jpg') }}" alt="Wealth Strategy Dinner" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <h4 class="text-[16px] font-bold text-[#202736] mb-2">Wealth Strategy Dinner</h4>
                        <p class="text-[13px] text-gray-500 font-medium leading-relaxed mb-5">
                            Exclusive wealth strategy dinner with Jake Claver. Limited seating. Reserve now.
                        </p>
                        <a href="#" class="w-full flex items-center justify-center gap-2 py-2.5 bg-[#f8fafc] border border-gray-200 hover:bg-[#a68c5b] hover:text-white hover:border-[#a68c5b] text-[#202736] font-bold text-[12px] rounded-lg transition-colors">
                            <i class="fa-solid fa-ticket"></i> Reserve a Seat
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

@endsection

