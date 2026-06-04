@extends('layouts.frontend')

@section('title', 'Basic Living Trust Formation | Digital Ascension Group')
@section('meta_description', 'Protect your crypto and family with a crypto-specific living trust. DAG builds living trusts designed for digital asset holders — avoid probate, protect privacy, secure succession.')

@section('content')

{{-- ═══════════════════════════════ HERO ═══════════════════════════════ --}}
<section class="relative bg-[#eeeef0] pt-16 pb-20 overflow-hidden">
    <div class="absolute inset-y-0 right-0 w-[50%] z-0 opacity-[0.10]"
         style="background-image: url('{{ asset('front-img/Digital-Ascension-Group-UHNW-HNW-Family-Office-Services-3.jpg') }}'); background-size: cover; background-position: center; filter: grayscale(100%);"></div>

    <div class="relative z-10 max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            {{-- LEFT --}}
            <div class="max-w-[580px]">
                <div class="inline-block px-3 py-1 bg-white border border-gray-200 text-[#64748b] rounded-md text-[10px] font-bold tracking-widest uppercase mb-6 shadow-sm">
                    Estate Planning
                </div>
                <h1 class="text-[40px] sm:text-[50px] leading-[1.1] font-bold text-[#1e293b] tracking-tight mb-4">
                    Living Trusts for<br><span class="italic text-[#BA9965]">Crypto Holders</span>
                </h1>
                <div class="h-[3px] w-full bg-[#b8933f] mb-6"></div>
                <p class="text-[13px] text-[#64748b] leading-[1.85] mb-8 max-w-[480px]">
                    The standard will is broken for digital assets. Without a proper living trust, your crypto can end up in probate — public record, locked for years, and drained by legal fees. We build living trusts engineered specifically for crypto holders.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="px-7 py-3 bg-[#BA9965] hover:bg-[#a68850] text-white font-bold rounded-full text-[12px] transition-colors shadow-sm flex items-center gap-2">
                        <span>&rarr;</span> Start Your Trust
                    </a>
                    <a href="{{ route('get-consultation') }}" class="px-7 py-3 bg-[#1e293b] hover:bg-[#0f172a] text-white font-semibold rounded-full text-[12px] transition-colors shadow-sm flex items-center gap-2">
                        <span>&rarr;</span> Book a Consultation
                    </a>
                </div>
                <div class="flex flex-wrap gap-6 mt-8 text-[11px] font-semibold text-[#94a3b8]">
                    <span class="flex items-center gap-1.5"><span class="text-[#1e293b] font-bold text-sm">&#10003;</span> Avoids Probate</span>
                    <span class="flex items-center gap-1.5"><span class="text-[#1e293b] font-bold text-sm">&#10003;</span> Crypto-Specific Clauses</span>
                    <span class="flex items-center gap-1.5"><span class="text-[#1e293b] font-bold text-sm">&#10003;</span> Private & Secure</span>
                </div>
            </div>

            {{-- RIGHT: image --}}
            <div class="flex justify-center lg:justify-end">
                <div class="relative w-full max-w-[440px] rounded-2xl overflow-hidden shadow-xl border border-gray-200">
                    <img src="{{ asset('front-img/Digital-Ascension-Group-UHNW-HNW-Family-Office-Services-3.jpg') }}"
                         alt="Living Trust for Crypto Holders"
                         class="w-full h-[380px] object-cover object-top">
                    <div class="absolute top-4 left-4 bg-[#BA9965] text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1.5 rounded">
                        Living Trust
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 bg-[#1e293b]/90 backdrop-blur-sm px-6 py-4 flex items-center justify-between">
                        <div>
                            <p class="text-white font-bold text-[13px]">Digital Ascension Group</p>
                            <p class="text-gray-400 text-[11px]">Estate Planning for Digital Asset Holders</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-[#BA9965] flex items-center justify-center">
                            <i class="fa-solid fa-file-shield text-white text-[14px]"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ═══════════════════════════════ CREATE YOUR LIVING TRUST (4 Steps) ═══════════════════════════════ --}}
<section class="py-20 bg-white border-t border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-3">THE PROCESS</div>
            <h2 class="text-[32px] font-serif leading-tight text-[#1e293b]">Create Your Living Trust</h2>
            <p class="text-[13px] text-[#64748b] mt-3 max-w-xl mx-auto leading-relaxed">A streamlined, done-for-you process — we handle every document, filing, and crypto-specific clause.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['step' => '01', 'title' => 'Initial Consultation',       'body' => 'We review your asset structure, beneficiaries, and digital holdings to map the right trust framework for your situation.', 'icon' => 'fa-comments'],
                ['step' => '02', 'title' => 'Trust Drafting',             'body' => 'Our team drafts a fully customised living trust with crypto-specific provisions, private key protocols, and succession instructions.', 'icon' => 'fa-pen-to-square'],
                ['step' => '03', 'title' => 'Review & Execution',         'body' => 'You review the final document with our specialist, sign via notarised execution, and receive your certified trust package.', 'icon' => 'fa-file-signature'],
                ['step' => '04', 'title' => 'Asset Funding & Handover',   'body' => 'We guide you through transferring your assets — including crypto wallets — into the trust so it is fully operational.', 'icon' => 'fa-vault'],
            ] as $s)
            <div class="bg-[#f8fafc] border border-gray-100 rounded-2xl p-7 hover:shadow-md transition-shadow">
                <div class="w-11 h-11 rounded-xl bg-[#BA9965]/10 flex items-center justify-center mb-5">
                    <i class="fa-solid {{ $s['icon'] }} text-[#BA9965] text-[18px]"></i>
                </div>
                <div class="text-[11px] font-bold text-[#BA9965] tracking-widest mb-2">STEP {{ $s['step'] }}</div>
                <h3 class="text-[15px] font-bold text-[#1e293b] mb-3">{{ $s['title'] }}</h3>
                <p class="text-[12px] text-[#64748b] leading-relaxed">{{ $s['body'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ═══════════════════════════════ PROBLEM SECTION ═══════════════════════════════ --}}
<section class="py-20 bg-[#f8fafc] border-t border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-3">THE PROBLEM</div>
            <h2 class="text-[32px] font-serif leading-tight text-[#1e293b]">Your Crypto Has a Massive Problem</h2>
            <p class="text-[13px] text-[#64748b] mt-3 max-w-2xl mx-auto leading-relaxed">
                Without a proper trust, your digital assets face obstacles that traditional estate planning never anticipated.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['icon' => 'fa-ban',          'color' => '#BA9965', 'title' => 'No Guarantee',   'body' => 'Without a trust, there is no legal guarantee your crypto reaches your chosen beneficiaries. Courts decide.'],
                ['icon' => 'fa-eye',          'color' => '#BA9965', 'title' => 'Public Record',   'body' => 'Probate is public. Anyone can look up what you owned, who received it, and how much it was worth.'],
                ['icon' => 'fa-dollar-sign',  'color' => '#BA9965', 'title' => '3–7% Probate',   'body' => 'Probate fees typically consume 3–7% of the estate value — costing families tens of thousands in legal costs.'],
                ['icon' => 'fa-triangle-exclamation', 'color' => '#BA9965', 'title' => 'Not Your Trust', 'body' => 'Generic wills and trusts contain no provisions for private keys, wallets, or multi-signature custody.'],
            ] as $p)
            <div class="bg-white border border-gray-100 rounded-2xl p-8 text-center shadow-sm hover:shadow-md transition-shadow">
                <div class="w-14 h-14 rounded-full bg-[#BA9965]/10 flex items-center justify-center mx-auto mb-5">
                    <i class="fa-solid {{ $p['icon'] }} text-[#BA9965] text-[22px]"></i>
                </div>
                <h4 class="text-[15px] font-bold text-[#1e293b] mb-3">{{ $p['title'] }}</h4>
                <p class="text-[12px] text-[#64748b] leading-relaxed">{{ $p['body'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ═══════════════════════════════ WHAT A LIVING TRUST ACTUALLY DOES ═══════════════════════════════ --}}
<section class="py-20 bg-white border-t border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Left: text --}}
            <div>
                <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-4">THE SOLUTION</div>
                <h2 class="text-[32px] font-serif leading-tight mb-5">What a Living Trust <span class="italic text-[#BA9965]">Actually Does</span></h2>
                <p class="text-[13px] text-[#64748b] leading-relaxed mb-8">
                    A properly structured living trust is a legal entity that holds your assets during your lifetime and transfers them to your beneficiaries upon death — without going through probate court. For crypto holders, this means your private keys, wallet access, and digital holdings can be documented, protected, and passed on exactly as you intend.
                </p>
                <ul class="space-y-4">
                    @foreach([
                        'Bypasses probate entirely — faster, private transfers',
                        'Names a successor trustee who can act immediately',
                        'Includes crypto wallet access and private key protocols',
                        'Covers incapacity — protects you while you\'re still alive',
                        'Harder to contest than a standard will',
                        'Works across multiple states and asset classes',
                    ] as $point)
                    <li class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-[#BA9965]/10 text-[#BA9965] flex items-center justify-center shrink-0 mt-0.5 border border-[#BA9965]/20">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-[13px] text-[#475569] font-medium">{{ $point }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>

            {{-- Right: image --}}
            <div class="flex justify-center lg:justify-end">
                <div class="w-full max-w-[460px] rounded-2xl overflow-hidden shadow-lg border border-gray-100">
                    <img src="{{ asset('front-img/startup-funding-deal-room.jpg') }}"
                         alt="Living Trust Planning"
                         class="w-full h-[400px] object-cover">
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ═══════════════════════════════ DARK QUOTE BANNER ═══════════════════════════════ --}}
<section class="relative py-28 bg-[#111827] overflow-hidden">
    <div class="absolute inset-0 opacity-20"
         style="background-image: url('{{ asset('front-img/office-windows.jpg') }}'); background-size: cover; background-position: center;"></div>
    <div class="relative z-10 max-w-[860px] mx-auto px-4 text-center">
        <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-[0.3em] mb-6">THE ESTATE PLANNING GAP</div>
        <h2 class="text-[36px] sm:text-[48px] font-serif text-white leading-[1.2] mb-6">
            A lot of <span class="italic text-[#BA9965]">crypto holders</span><br>make the same mistake.
        </h2>
        <p class="text-[14px] text-gray-400 leading-relaxed max-w-2xl mx-auto mb-10">
            They assume a standard will covers their digital assets. It doesn't. Without a living trust with crypto-specific provisions, your family faces probate, privacy exposure, and the very real risk of permanently losing access to your holdings.
        </p>
        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-[#BA9965] hover:bg-[#a68850] text-white font-bold rounded-full text-[13px] transition-colors shadow-lg">
            <span>&rarr;</span> Protect Your Assets Now
        </a>
    </div>
</section>


{{-- ═══════════════════════════════ HOW DAG HELPS ═══════════════════════════════ --}}
<section class="py-20 bg-white border-t border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Left: text --}}
            <div>
                {{-- Stars --}}
                <div class="inline-flex flex-col items-start border border-gray-200 rounded-xl px-5 py-2.5 mb-8 bg-white shadow-sm">
                    <div class="flex text-[#BA9965] mb-0.5 gap-1">
                        <i class="fa-solid fa-star text-[13px]"></i>
                        <i class="fa-solid fa-star text-[13px]"></i>
                        <i class="fa-solid fa-star text-[13px]"></i>
                        <i class="fa-solid fa-star text-[13px]"></i>
                        <i class="fa-solid fa-star text-[13px]"></i>
                    </div>
                    <span class="text-[11px] font-medium text-[#64748b]">Five Star Service</span>
                </div>
                <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-4">OUR APPROACH</div>
                <h2 class="text-[32px] font-serif leading-tight mb-5">How <span class="italic text-[#BA9965]">DAG Helps</span></h2>
                <p class="text-[13px] text-[#64748b] leading-relaxed mb-6">
                    Digital Ascension Group specialises in estate planning for the digital age. Our team understands both the legal requirements of a valid living trust and the unique technical realities of crypto ownership — private keys, hardware wallets, seed phrases, multi-sig arrangements, and DeFi positions.
                </p>
                <p class="text-[13px] text-[#64748b] leading-relaxed mb-8">
                    We work with you to document everything correctly so that your successor trustee can access and manage your digital estate without losing a single asset.
                </p>
                <div class="grid grid-cols-2 gap-4">
                    @foreach(['Crypto-Native Drafting', 'Successor Trustee Guidance', 'Wallet Access Protocols', 'Ongoing Support'] as $feat)
                    <div class="flex items-center gap-2 text-[12px] text-[#475569] font-semibold">
                        <i class="fa-solid fa-check text-[#BA9965] text-[10px]"></i> {{ $feat }}
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: image --}}
            <div class="flex justify-center lg:justify-end">
                <div class="w-full max-w-[440px] rounded-2xl overflow-hidden shadow-lg border border-gray-100">
                    <img src="{{ asset('front-img/charles-deluvio-Lks7vei-eAg-unsplash-scaled.jpg') }}"
                         alt="How DAG Helps with Living Trust"
                         class="w-full h-[400px] object-cover">
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ═══════════════════════════════ FINAL CTA ═══════════════════════════════ --}}
<section class="py-24 bg-[#1e293b] text-center">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-[0.3em] mb-5">TAKE ACTION TODAY</div>
        <h2 class="text-[34px] font-serif text-white leading-tight mb-4">
            Protect Your Family<br>and Your <span class="italic text-[#BA9965]">Crypto</span>
        </h2>
        <p class="text-[13px] text-gray-400 mb-10 max-w-xl mx-auto leading-relaxed">
            Your assets deserve more than a boilerplate will. Form a crypto-specific living trust today and ensure your digital wealth reaches the people you love.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('register') }}" class="px-8 py-4 bg-[#BA9965] hover:bg-[#a68850] text-white font-bold rounded-full text-[13px] transition-colors shadow-lg">
                Start Your Trust &rarr;
            </a>
            <a href="{{ route('get-consultation') }}" class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-full text-[13px] transition-colors border border-white/20">
                Book a Consultation
            </a>
        </div>
    </div>
</section>

@endsection

