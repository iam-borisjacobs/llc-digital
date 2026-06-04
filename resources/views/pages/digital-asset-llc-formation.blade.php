@extends('layouts.frontend')

@section('title', 'Digital Asset LLC Formation | Digital Ascension Group')
@section('meta_description', 'Form a Wyoming LLC built for digital asset investors. Complete, done-for-you LLC formation with crypto-specific legal provisions, private key clauses, and succession planning.')

@section('content')

{{-- ═══════════════════════════════════════════════════════════
     HERO — New welcome.blade.php style
═══════════════════════════════════════════════════════════ --}}
<section class="relative bg-[#eeeef0] pt-16 pb-28 overflow-hidden">

    {{-- Background image (right side fade) --}}
    <div class="absolute inset-y-0 right-0 w-[55%] z-0 opacity-[0.12]"
         style="background-image: url('{{ asset('front-img/tax-information-digital-ascension-group-crypto-taxes-2048x1291.jpg') }}'); background-size: cover; background-position: left center; filter: grayscale(100%);"></div>

    <div class="relative z-10 max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            {{-- LEFT: Text --}}
            <div class="max-w-[600px]">
                {{-- Stars badge --}}
                <div class="inline-flex flex-col items-start border border-gray-200 rounded-xl px-5 py-2.5 mb-8 bg-white shadow-sm">
                    <div class="flex text-[#1e293b] mb-0.5 gap-1">
                        <i class="fa-solid fa-star text-[13px]"></i>
                        <i class="fa-solid fa-star text-[13px]"></i>
                        <i class="fa-solid fa-star text-[13px]"></i>
                        <i class="fa-solid fa-star text-[13px]"></i>
                        <i class="fa-solid fa-star text-[13px]"></i>
                    </div>
                    <span class="text-[11px] font-medium text-[#64748b]">Five Star Service</span>
                </div>

                {{-- Headline --}}
                <div class="mb-5">
                    <h1 class="text-[40px] sm:text-[50px] leading-[1.1] font-bold text-[#1e293b] tracking-tight mb-5">
                        Form a Wyoming LLC<br>Built for <span class="italic text-[#BA9965]">Digital Asset Investors</span>
                    </h1>
                    <div class="h-[3.5px] w-full bg-[#b8933f]"></div>
                </div>

                {{-- Sub heading & body --}}
                <h3 class="text-[15px] font-semibold text-[#334155] mb-2 mt-5">
                    A complete, done-for-you LLC formation service
                </h3>
                <p class="text-[12px] text-[#94a3b8] mb-10 leading-[1.85]">
                    Engineered specifically for crypto and digital assets. Privacy, protection, and purpose-built legal structure — all-inclusive, 5–7 day formation.
                </p>

                {{-- CTA Buttons --}}
                <div class="flex flex-row flex-wrap items-center gap-3 sm:gap-4 mb-6">
                    <a href="{{ route('register') }}" class="px-6 sm:px-8 py-3 bg-[#BA9965] hover:bg-[#a68850] text-white font-bold rounded-full text-[12px] transition-colors flex items-center gap-2 shadow-sm">
                        <span class="text-[14px] leading-none">&rarr;</span> Start Your Formation
                    </a>
                    <a href="{{ route('get-consultation') }}" class="px-6 sm:px-8 py-3 bg-[#1e293b] hover:bg-[#0f172a] text-white font-semibold rounded-full text-[12px] transition-colors flex items-center gap-2 shadow-sm">
                        <span class="text-[14px] leading-none">&rarr;</span> Book a Consultation
                    </a>
                </div>

                {{-- Trust line --}}
                <div class="flex flex-wrap gap-6 text-[11px] font-semibold text-[#94a3b8] mt-2">
                    <span class="flex items-center gap-1.5"><span class="text-[#1e293b] font-bold text-sm">&#10003;</span> 5–7 Day Formation</span>
                    <span class="flex items-center gap-1.5"><span class="text-[#1e293b] font-bold text-sm">&#10003;</span> All-Inclusive Pricing</span>
                    <span class="flex items-center gap-1.5"><span class="text-[#1e293b] font-bold text-sm">&#10003;</span> Crypto-Specific Documents</span>
                </div>
            </div>

            {{-- RIGHT: Video / Image panel --}}
            <div class="flex justify-center lg:justify-end">
                <div class="relative w-full max-w-[460px] rounded-2xl overflow-hidden shadow-xl border border-gray-200">
                    <img src="{{ asset('front-img/Digital-Ascension-Group-Blog-25-36.jpg') }}"
                         alt="Digital Ascension Group — Wyoming LLC Formation"
                         class="w-full h-full object-cover">
                    {{-- Overlay badge --}}
                    <div class="absolute top-4 left-4 bg-[#BA9965] text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1.5 rounded">
                        Wyoming LLC
                    </div>
                    {{-- Bottom info strip --}}
                    <div class="absolute bottom-0 left-0 right-0 bg-[#1e293b]/90 backdrop-blur-sm px-6 py-4 flex items-center justify-between">
                        <div>
                            <p class="text-white font-bold text-[13px]">Digital Ascension Group</p>
                            <p class="text-gray-400 text-[11px]">Wyoming LLC Formation Specialists</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-[#BA9965] flex items-center justify-center">
                            <i class="fa-solid fa-shield-halved text-white text-[14px]"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
     SEC 1: WHY A STANDARD LLC ISN'T ENOUGH
═══════════════════════════════════════════════════════════ --}}
<section class="py-24 bg-white relative">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">

            {{-- Left side: problem list --}}
            <div>
                <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-4">THE PROBLEM</div>
                <h2 class="text-[34px] font-serif leading-tight mb-4">
                    Why a Standard LLC Isn't Enough<br>for <span class="text-[#BA9965] italic">Digital Assets</span>
                </h2>
                <p class="text-[14px] text-gray-700 mb-10 leading-relaxed font-medium">
                    Generic LLC services were built for brick-and-mortar businesses — not for investors managing private keys, staking positions, and multi-signature custody.
                </p>

                <div class="space-y-4">
                    @foreach([
                        ['title' => 'No rules for private key control',             'body' => 'Standard operating agreements contain zero provisions for who controls digital wallets, private keys, or multi-signature arrangements.'],
                        ['title' => 'No guidance for staking & multisig custody',  'body' => 'Staking rewards, multisig setups, and third-party custody arrangements aren\'t addressed in boilerplate agreements.'],
                        ['title' => 'No digital asset succession planning',         'body' => 'Without crypto-specific succession clauses, your digital assets may become permanently inaccessible upon death or incapacitation.'],
                        ['title' => 'Banks may reject crypto-related LLCs',         'body' => 'Without proper structure and documentation, many banks will decline to open accounts for LLCs that name crypto as a primary business activity.'],
                        ['title' => 'Operating agreements miss digital assets entirely', 'body' => 'Generic templates don\'t define digital assets as property, fail to address DeFi positions, and leave NFT holdings in a legal gray zone.'],
                    ] as $item)
                    <div class="flex gap-5 items-start p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                        <div class="w-6 h-6 rounded-full bg-[#BA9965]/10 text-[#BA9965] flex items-center justify-center shrink-0 border border-[#BA9965]/20">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-[14px] font-bold text-gray-900 mb-1">{{ $item['title'] }}</h4>
                            <p class="text-[13px] text-gray-600 font-medium">{{ $item['body'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Right side: pricing card --}}
            <div class="lg:-mt-[120px] relative z-10 sticky top-32">
                <div class="bg-white rounded-xl shadow-[0_20px_50px_rgba(0,0,0,0.08)] border border-gray-100 p-8">
                    {{-- Badge --}}
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-[#BA9965]/10 border border-[#BA9965]/20 rounded text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-6">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path></svg>
                        LIMITED OFFER
                    </div>

                    <h3 class="text-[20px] font-serif leading-tight mb-2">Complete Wyoming Digital Asset LLC<br>Formation</h3>
                    <p class="text-[12px] text-gray-500 font-medium mb-6">One-time, all-inclusive fee. No hidden costs.</p>

                    <div class="mb-8 border-b border-gray-100 pb-8">
                        <div class="text-[42px] font-light tracking-tight text-[#BA9965] leading-none mb-2">${{ number_format(\App\Helpers\Branding::onboardingFee()) }}</div>
                        <div class="text-[12px] text-gray-500 font-medium">One-time fee · No hidden filing fees</div>
                        <div class="text-[12px] text-gray-500 font-medium mt-1">$100/month after</div>
                    </div>

                    <ul class="space-y-4 mb-8">
                        @foreach([
                            'LLC Formation & State Filings',
                            'Crypto-Specific Operating Agreement',
                            'EIN Filing',
                            'Registered Agent + Virtual Mail (1 yr)',
                            'Banking & Exchange Guidance',
                            'Digital Asset Succession Planning',
                            'Dedicated Support Specialist',
                        ] as $feature)
                        <li class="flex items-center gap-3">
                            <svg class="w-3 h-3 text-[#BA9965] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            <span class="text-[13px] text-gray-700 font-medium">{{ $feature }}</span>
                        </li>
                        @if(!$loop->last)<div class="h-px w-full bg-gray-50"></div>@endif
                        @endforeach
                    </ul>

                    <a href="{{ route('register') }}" class="block text-center w-full py-4 bg-[#BA9965] hover:bg-[#a68850] text-white font-medium rounded text-[14px] transition-colors mb-4">
                        Start Your Formation &rarr;
                    </a>
                    <p class="text-center text-[11px] text-gray-500 font-medium flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-gray-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                        Secure Checkout
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
     SEC 2: WHY WYOMING
═══════════════════════════════════════════════════════════ --}}
<section class="py-24 bg-white border-t border-gray-100">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-4">THE SOLUTION</div>
        <h2 class="text-[34px] font-serif leading-tight mb-4">Why Wyoming for <span class="text-[#BA9965] italic">Digital Asset LLCs</span></h2>
        <p class="text-[14px] text-gray-700 mb-16 max-w-2xl font-medium">Wyoming was the first U.S. state to pass comprehensive digital asset legislation — purpose-built for crypto investors.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl">
            @foreach([
                ['num' => '01', 'title' => 'Strong Privacy Protections',          'body' => 'Member names are not required in public filings. Your ownership structure stays confidential, shielding you from public scrutiny and litigation targeting.'],
                ['num' => '02', 'title' => 'Charging Order Protection',            'body' => 'Wyoming provides some of the nation\'s strongest charging order protections, limiting creditors\' ability to seize LLC interests or force distributions.'],
                ['num' => '03', 'title' => 'Legal Recognition of Digital Assets', 'body' => 'Wyoming statute explicitly recognizes digital assets as a distinct asset class, giving your LLC genuine legal standing most states simply don\'t provide.'],
                ['num' => '04', 'title' => 'DAO-Friendly Legal Environment',      'body' => 'Wyoming was the first state to legally recognize DAOs as LLCs, signaling a forward-thinking regulatory posture that supports all digital asset activity.'],
            ] as $card)
            <div class="border border-gray-200 rounded-lg p-10 hover:border-gray-300 transition-colors bg-white shadow-sm">
                <div class="text-[20px] font-light text-[#BA9965]/40 mb-4 tracking-widest">{{ $card['num'] }}</div>
                <h4 class="text-[16px] font-bold text-gray-900 mb-3">{{ $card['title'] }}</h4>
                <p class="text-[13px] text-gray-600 font-medium leading-relaxed">{{ $card['body'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
     SEC 3: EVERYTHING INCLUDED
═══════════════════════════════════════════════════════════ --}}
<section class="py-24 bg-white border-t border-gray-100">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-4">ALL-INCLUSIVE</div>
        <h2 class="text-[34px] font-serif leading-tight mb-4">Everything Included in Your <span class="text-[#BA9965] italic">LLC Formation</span></h2>
        <p class="text-[14px] text-gray-700 mb-16 max-w-2xl font-medium">Every element needed for a complete, legally sound digital asset LLC — nothing outsourced, nothing left to chance.</p>

        <div class="max-w-4xl space-y-8 border-t border-gray-100 pt-8">
            @foreach([
                ['title' => 'Wyoming LLC Formation & State Filings',      'body' => 'We handle all state filing requirements, Articles of Organization, and official documentation on your behalf.'],
                ['title' => 'Crypto-Specific Operating Agreement',         'body' => 'Purpose-built provisions for private key control, digital asset definitions, staking, multisig, and succession planning.'],
                ['title' => 'EIN Filing',                                  'body' => 'Your Employer Identification Number from the IRS — required for banking, exchange accounts, and tax compliance.'],
                ['title' => 'Registered Agent + Virtual Mail (1 Year)',    'body' => 'A Wyoming registered agent address and virtual mail service for your first year — everything needed to maintain a physical presence.'],
                ['title' => 'Banking & Exchange Guidance',                 'body' => 'Expert guidance on opening business accounts at crypto-friendly institutions aligned with your LLC structure.'],
                ['title' => 'Digital Asset Succession Planning',           'body' => 'Clauses addressing wallet control, access credentials, and asset transfer in the event of death or incapacity.'],
                ['title' => 'Dedicated Support Specialist',                'body' => 'A single point of contact who manages your entire formation process and ensures nothing falls through the cracks.'],
            ] as $item)
            <div class="flex items-start gap-5 {{ !$loop->last ? 'pb-8 border-b border-gray-100' : '' }}">
                <div class="w-5 h-5 rounded-full bg-[#BA9965]/10 text-[#BA9965] flex items-center justify-center shrink-0 mt-0.5 border border-[#BA9965]/20">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div>
                    <h4 class="text-[14px] font-bold text-gray-900 mb-2">{{ $item['title'] }}</h4>
                    <p class="text-[13px] text-gray-600 font-medium">{{ $item['body'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
     SEC 4: COMPARISON TABLE
═══════════════════════════════════════════════════════════ --}}
<section class="py-24 bg-white border-t border-gray-100">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-[34px] font-serif leading-tight mb-16">Generic Services vs. <span class="text-[#BA9965] italic">Digital Ascension</span></h2>

        <div class="max-w-4xl border border-gray-200 rounded-lg overflow-hidden shadow-sm">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                        <th class="p-6 border-b border-gray-200 w-1/2">Feature</th>
                        <th class="p-6 border-b border-gray-200 text-center w-1/4">Generic Services</th>
                        <th class="p-6 border-b border-[#BA9965]/20 bg-[#BA9965]/5 text-[#BA9965] text-center w-1/4 shadow-inner">Digital Ascension</th>
                    </tr>
                </thead>
                <tbody class="text-[13px] font-semibold text-gray-800">
                    @foreach([
                        'Digital Asset Operating Agreement',
                        'Private Key Custody Provisions',
                        'Crypto Succession Planning',
                        'Crypto Banking Guidance',
                        'Dedicated Specialist',
                    ] as $feature)
                    <tr>
                        <td class="p-6 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">{{ $feature }}</td>
                        <td class="p-6 {{ !$loop->last ? 'border-b border-gray-100' : '' }} text-center text-red-400 font-bold">&#10007;</td>
                        <td class="p-6 {{ !$loop->last ? 'border-b border-[#BA9965]/10' : '' }} bg-[#BA9965]/5 text-center text-[#BA9965] font-bold">&#10003;</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
     SEC 5: FAQ
═══════════════════════════════════════════════════════════ --}}
<section class="py-24 bg-white border-t border-gray-100" x-data="{ active: null }">
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-[34px] font-serif leading-tight mb-12">Frequently Asked <span class="text-[#BA9965] italic">Questions</span></h2>

        <div class="max-w-4xl border-t border-gray-200 divide-y divide-gray-100">
            @foreach([
                ['q' => 'Do I need to live in the U.S. to form a Wyoming LLC?',
                 'a' => 'No. A large percentage of our clients are international founders. You do not need a US Social Security Number or a physical US address to form the entity, as we provide the registered agent address.'],
                ['q' => 'How long does the formation process take?',
                 'a' => 'Standard processing typically takes 3–5 business days. We also offer a 24-hour expedited service for an additional fee during checkout.'],
                ['q' => 'What if I already have an LLC?',
                 'a' => 'We can assist with migrating your existing LLC to Wyoming or restructuring your operating agreement to be crypto-native. Please contact our support team for a custom assessment.'],
                ['q' => 'Is this service right for me?',
                 'a' => 'If you hold, stake, or transact with digital assets, yes. Standard LLCs do not protect you against the unique liabilities and succession issues present in crypto.'],
                ['q' => 'What happens after I pay?',
                 'a' => 'You will immediately receive access to your secure client portal where you can track the status of your state filing, EIN acquisition, and operating agreement drafting.'],
                ['q' => 'Can I talk to someone before purchasing?',
                 'a' => 'Absolutely. You can reach out to our team at any time using the "Contact Us" link in the navigation to schedule a brief consultation.'],
            ] as $i => $faq)
            <div>
                <button @click="active = active === {{ $i }} ? null : {{ $i }}"
                        class="w-full flex items-center justify-between py-6 text-left focus:outline-none">
                    <span class="text-[15px] font-bold text-gray-900 pr-6">{{ $faq['q'] }}</span>
                    <i class="fa-solid fa-plus text-[#BA9965] transition-transform duration-300 shrink-0"
                       :class="{ 'rotate-45': active === {{ $i }} }"></i>
                </button>
                <div x-show="active === {{ $i }}" x-collapse class="pb-6">
                    <p class="text-[14px] text-gray-600 font-medium leading-relaxed">{{ $faq['a'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════
     SEC 6: READY TO PROTECT YOUR DIGITAL ASSETS — CTA
═══════════════════════════════════════════════════════════ --}}
<section class="py-24 bg-white text-center border-t border-gray-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-[36px] font-serif leading-tight mb-6">Ready to Protect Your <span class="text-[#BA9965] italic">Digital Assets?</span></h2>
        <p class="text-[14px] text-gray-700 mb-10 max-w-2xl mx-auto font-medium">
            Form your Wyoming digital asset LLC today. Complete, done-for-you service with crypto-specific legal provisions.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-0 border border-[#BA9965] rounded max-w-fit mx-auto overflow-hidden shadow-sm">
            <a href="{{ route('register') }}" class="px-8 py-3.5 bg-[#BA9965] hover:bg-[#a68850] text-white font-bold text-[13px] transition-colors flex items-center justify-center">
                Start Your Formation &rarr;
            </a>
            <a href="{{ route('get-consultation') }}" class="px-8 py-3.5 bg-[#f8fafc] hover:bg-gray-100 text-gray-700 font-medium text-[13px] transition-colors border-l border-gray-300">
                Book a Consultation
            </a>
        </div>
    </div>
</section>

@endsection

