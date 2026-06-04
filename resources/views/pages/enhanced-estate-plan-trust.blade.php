@extends('layouts.frontend')

@section('title', 'Enhanced Estate Plan & Trust | Digital Ascension Group')
@section('meta_description', 'A comprehensive estate plan built for crypto holders — living trust, pour-over will, healthcare directives, crypto succession protocols, and generational wealth transfer.')

@section('content')

{{-- ══════════════════════ HERO ══════════════════════ --}}
<section class="relative bg-[#eeeef0] pt-16 pb-20 overflow-hidden">
    <div class="absolute inset-y-0 right-0 w-[50%] z-0 opacity-[0.10]"
         style="background-image: url('{{ asset('front-img/startup-funding-deal-room.jpg') }}'); background-size: cover; background-position: center; filter: grayscale(100%);"></div>

    <div class="relative z-10 max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="max-w-[580px]">
                <div class="inline-block px-3 py-1 bg-white border border-gray-200 text-[#64748b] rounded-md text-[10px] font-bold tracking-widest uppercase mb-6 shadow-sm">
                    Estate Planning
                </div>
                <h1 class="text-[40px] sm:text-[50px] leading-[1.1] font-bold text-[#1e293b] tracking-tight mb-4">
                    Enhanced Estate<br>Plan <span class="italic text-[#BA9965]">&amp; Trust</span>
                </h1>
                <div class="h-[3px] w-full bg-[#b8933f] mb-6"></div>
                <p class="text-[13px] text-[#64748b] leading-[1.85] mb-8 max-w-[480px]">
                    Our most comprehensive estate planning solution. A full legal framework — living trust, pour-over will, powers of attorney, healthcare directives, and crypto-specific succession protocols — engineered for families building generational digital wealth.
                </p>
                <div class="flex flex-wrap gap-3 mb-8">
                    <a href="{{ route('register') }}" class="px-7 py-3 bg-[#BA9965] hover:bg-[#a68850] text-white font-bold rounded-full text-[12px] transition-colors shadow-sm flex items-center gap-2">
                        <span>&rarr;</span> Get Started
                    </a>
                    <a href="{{ route('get-consultation') }}" class="px-7 py-3 bg-[#1e293b] hover:bg-[#0f172a] text-white font-semibold rounded-full text-[12px] transition-colors shadow-sm flex items-center gap-2">
                        <span>&rarr;</span> Book a Consultation
                    </a>
                </div>
                <div class="flex flex-wrap gap-6 text-[11px] font-semibold text-[#94a3b8]">
                    <span class="flex items-center gap-1.5"><span class="text-[#1e293b] font-bold text-sm">&#10003;</span> Full Document Suite</span>
                    <span class="flex items-center gap-1.5"><span class="text-[#1e293b] font-bold text-sm">&#10003;</span> Crypto-Specific Provisions</span>
                    <span class="flex items-center gap-1.5"><span class="text-[#1e293b] font-bold text-sm">&#10003;</span> Generational Planning</span>
                </div>
            </div>
            <div class="flex justify-center lg:justify-end">
                <div class="relative w-full max-w-[440px] rounded-2xl overflow-hidden shadow-xl border border-gray-200">
                    <img src="{{ asset('front-img/startup-funding-deal-room.jpg') }}"
                         alt="Enhanced Estate Plan & Trust"
                         class="w-full h-[380px] object-cover">
                    <div class="absolute top-4 left-4 bg-[#BA9965] text-white text-[10px] font-bold uppercase tracking-widest px-3 py-1.5 rounded">
                        Enhanced Plan
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 bg-[#1e293b]/90 backdrop-blur-sm px-6 py-4 flex items-center justify-between">
                        <div>
                            <p class="text-white font-bold text-[13px]">Digital Ascension Group</p>
                            <p class="text-gray-400 text-[11px]">Generational Wealth &amp; Estate Planning</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-[#BA9965] flex items-center justify-center">
                            <i class="fa-solid fa-scale-balanced text-white text-[14px]"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════ TWO PLAN CARDS ══════════════════════ --}}
<section class="py-20 bg-[#f5f5f3] border-t border-gray-100">
    <div class="max-w-[1100px] mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            {{-- LEFT CARD: THE FOUNDATION --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-10 flex flex-col">
                {{-- Tag --}}
                <div class="inline-flex items-center border border-gray-300 rounded px-3 py-1 text-[10px] font-bold text-[#64748b] uppercase tracking-widest mb-6 w-fit">
                    THE FOUNDATION
                </div>
                <h3 class="text-[24px] font-serif text-[#1e293b] leading-tight mb-1">DAG Legacy Revocable Living Trust</h3>
                <p class="text-[12px] text-[#94a3b8] mb-6">Attorney-drafted. Wyoming jurisdiction.</p>

                {{-- Price --}}
                <div class="mb-1">
                    <span class="text-[48px] font-light text-[#BA9965] leading-none tracking-tight">$5,000</span>
                </div>
                <p class="text-[11px] text-[#94a3b8] mb-8">One-time fee · Includes state-specific ancillary documents</p>

                {{-- Features --}}
                <ul class="divide-y divide-gray-100 mb-8 flex-grow">
                    @foreach([
                        ['check' => true,  'text' => 'Probate Avoidance'],
                        ['check' => true,  'text' => 'Wyoming Privacy Laws'],
                        ['check' => true,  'text' => 'Dynasty Planning (up to 1,000 years)'],
                        ['check' => true,  'text' => 'Incapacity Protection'],
                        ['check' => true,  'text' => 'Tax-Neutral Wyoming Administration'],
                        ['check' => false, 'text' => 'Creditor / Lawsuit Protection (Limited)'],
                    ] as $f)
                    <li class="flex items-center gap-3 py-3 text-[13px] text-[#475569]">
                        @if($f['check'])
                            <span class="text-[#BA9965] font-bold shrink-0">&#10003;</span>
                        @else
                            <span class="text-[#94a3b8] font-bold shrink-0">&mdash;</span>
                        @endif
                        {{ $f['text'] }}
                    </li>
                    @endforeach
                </ul>

                {{-- Best For --}}
                <p class="text-[11px] text-[#64748b] mb-6">
                    <span class="font-bold text-[#1e293b]">Best for:</span> Families, privacy seekers, and multi-state property owners.
                </p>

                {{-- CTA --}}
                <a href="{{ route('register') }}" class="block text-center w-full py-4 bg-[#1e293b] hover:bg-[#111827] text-white font-bold text-[13px] rounded-xl transition-colors">
                    Get Started · $5,000 &rarr;
                </a>
            </div>

            {{-- RIGHT CARD: THE FORTRESS --}}
            <div class="bg-white border border-[#BA9965]/40 rounded-2xl p-10 flex flex-col">
                {{-- Tag --}}
                <div class="inline-flex items-center border border-[#BA9965]/50 rounded px-3 py-1 text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-6 w-fit">
                    THE FORTRESS
                </div>
                <h3 class="text-[24px] font-serif text-[#1e293b] leading-tight mb-1">DAG Strategic Irrevocable Trust</h3>
                <p class="text-[12px] text-[#94a3b8] mb-6">Dual-jurisdiction. Wyoming &amp; Cook Islands.</p>

                {{-- Price --}}
                <div class="mb-1">
                    <span class="text-[48px] font-light text-[#BA9965] leading-none tracking-tight">$20,000</span>
                </div>
                <p class="text-[11px] text-[#94a3b8] mb-8">One-time fee · DAPT + IDGT + Trust Protector</p>

                {{-- Features --}}
                <ul class="divide-y divide-gray-100 mb-8 flex-grow">
                    @foreach([
                        'Everything in the Legacy Trust',
                        'Creditor / Lawsuit Protection (DAPT)',
                        'Estate Tax Mitigation (IDGT)',
                        'Offshore Backup (Cook Islands)',
                        'Trust Protector Role',
                        'Event of Duress Clause',
                    ] as $f)
                    <li class="flex items-center gap-3 py-3 text-[13px] text-[#475569]">
                        <span class="text-[#BA9965] font-bold shrink-0">&#10003;</span>
                        {{ $f }}
                    </li>
                    @endforeach
                </ul>

                {{-- Best For --}}
                <p class="text-[11px] text-[#64748b] mb-6">
                    <span class="font-bold text-[#1e293b]">Best for:</span> HNW individuals, high-risk professionals, and global investors.
                </p>

                {{-- CTA --}}
                <a href="{{ route('register') }}" class="block text-center w-full py-4 bg-[#BA9965] hover:bg-[#a68850] text-white font-bold text-[13px] rounded-xl transition-colors">
                    Get Started · $20,000 &rarr;
                </a>
            </div>

        </div>
    </div>
</section>


{{-- ══════════════════════ DAILY LEGACY ACCELERATION PLAN ══════════════════════ --}}
<section class="py-20 bg-[#f8fafc] border-t border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            <div>
                <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-4">LEGACY PLANNING</div>
                <h2 class="text-[32px] font-serif leading-tight mb-5">Daily Legacy <span class="italic text-[#BA9965]">Acceleration Plan</span></h2>
                <p class="text-[13px] text-[#64748b] leading-relaxed mb-8">
                    This is not a one-time document drop. Our legacy acceleration program is an ongoing planning relationship — keeping your estate documents current as your crypto portfolio and life circumstances evolve.
                </p>
                <ul class="space-y-5">
                    @foreach([
                        ['icon' => 'fa-rotate',         'title' => 'Annual Document Reviews',         'body' => 'We review and update your trust, will, and directives every year to reflect changes in your assets, beneficiaries, or applicable law.'],
                        ['icon' => 'fa-coins',          'title' => 'Crypto Portfolio Syncing',         'body' => 'As you acquire new digital assets, wallets, or positions, your estate documents are updated to capture them within your trust structure.'],
                        ['icon' => 'fa-users',          'title' => 'Beneficiary Management',           'body' => 'Add, remove, or restructure beneficiaries with proper legal documentation — no more outdated designations.'],
                        ['icon' => 'fa-shield-halved',  'title' => 'Ongoing Compliance Support',      'body' => 'Stay ahead of regulatory changes affecting digital asset inheritance and estate tax thresholds.'],
                    ] as $item)
                    <li class="flex gap-4 items-start">
                        <div class="w-10 h-10 rounded-xl bg-[#BA9965]/10 flex items-center justify-center shrink-0">
                            <i class="fa-solid {{ $item['icon'] }} text-[#BA9965] text-[15px]"></i>
                        </div>
                        <div>
                            <h4 class="text-[14px] font-bold text-[#1e293b] mb-1">{{ $item['title'] }}</h4>
                            <p class="text-[12px] text-[#64748b] leading-relaxed">{{ $item['body'] }}</p>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
                <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-4">WHAT'S INCLUDED</div>
                <h3 class="text-[20px] font-serif text-[#1e293b] mb-6">Full Estate Plan Plus</h3>
                <div class="space-y-4">
                    @foreach([
                        ['cat' => 'Trust Documents',       'items' => ['Revocable Living Trust', 'Pour-Over Will', 'Trust Certificate']],
                        ['cat' => 'Powers of Attorney',    'items' => ['Financial Power of Attorney', 'Healthcare Power of Attorney', 'HIPAA Authorization']],
                        ['cat' => 'Healthcare Directives', 'items' => ['Living Will', 'Advance Healthcare Directive', 'Do Not Resuscitate (optional)']],
                        ['cat' => 'Digital Asset Docs',    'items' => ['Crypto Asset Inventory', 'Private Key Protocol', 'Multi-Sig Access Plan', 'DeFi Position Documentation']],
                    ] as $group)
                    <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                        <p class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-2">{{ $group['cat'] }}</p>
                        <ul class="space-y-1.5">
                            @foreach($group['items'] as $doc)
                            <li class="flex items-center gap-2 text-[12px] text-[#475569] font-medium">
                                <i class="fa-solid fa-check text-[#BA9965] text-[9px] shrink-0"></i> {{ $doc }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('register') }}" class="block text-center w-full mt-8 py-3.5 bg-[#BA9965] hover:bg-[#a68850] text-white font-bold rounded-full text-[12px] transition-colors">
                    Start Your Enhanced Plan &rarr;
                </a>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════ STATS ROW ══════════════════════ --}}
<section class="py-16 bg-white border-t border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['num' => '$500k+',        'label' => 'Minimum Recommended Portfolio'],
                ['num' => 'Up to 5%',      'label' => 'Probate Fees Avoided'],
                ['num' => '1st Generation','label' => 'Generational Wealth Transfer'],
                ['num' => '100%',          'label' => 'Privacy — No Public Record'],
            ] as $stat)
            <div class="text-center p-8 border border-gray-100 rounded-2xl bg-[#f8fafc]">
                <div class="text-[32px] font-bold text-[#BA9965] font-serif leading-none mb-2">{{ $stat['num'] }}</div>
                <p class="text-[11px] text-[#64748b] font-medium leading-snug">{{ $stat['label'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ══════════════════════ DARK — INVEST IN GENERATIONAL PLANNING ══════════════════════ --}}
<section class="py-24 bg-[#1e293b]">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-[0.3em] mb-4">WHY IT MATTERS</div>
            <h2 class="text-[34px] font-serif text-white leading-tight">
                Invest In Your —<br><span class="italic text-[#BA9965]">Generational Planning</span>
            </h2>
            <p class="text-[13px] text-gray-400 mt-5 max-w-2xl mx-auto leading-relaxed">
                The families who preserve wealth across generations don't leave it to chance. A comprehensive estate plan is the single most impactful action a crypto holder can take to protect their family's financial future.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['icon' => 'fa-landmark',       'title' => 'Legal Foundation',          'body' => 'A living trust combined with a full suite of directives gives your estate a legally solid framework that courts and institutions respect.'],
                ['icon' => 'fa-key',            'title' => 'Crypto-Specific Access',    'body' => 'We document private key access, hardware wallet locations, seed phrases (secured), and exchange account protocols so nothing is lost.'],
                ['icon' => 'fa-people-roof',    'title' => 'Multi-Generation Transfer', 'body' => 'Structured properly, your trust can carry wealth across multiple generations — avoiding estate tax triggers and preserving purchasing power.'],
            ] as $col)
            <div class="bg-white/5 border border-white/10 rounded-2xl p-8 hover:bg-white/10 transition-colors">
                <div class="w-12 h-12 rounded-xl bg-[#BA9965]/20 flex items-center justify-center mb-6">
                    <i class="fa-solid {{ $col['icon'] }} text-[#BA9965] text-[20px]"></i>
                </div>
                <h4 class="text-[16px] font-bold text-white mb-3">{{ $col['title'] }}</h4>
                <p class="text-[12px] text-gray-400 leading-relaxed">{{ $col['body'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ══════════════════════ OUR SERVICES AND DELIVERABLES ══════════════════════ --}}
<section class="py-20 bg-white border-t border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
            <div>
                <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-4">DELIVERABLES</div>
                <h2 class="text-[32px] font-serif leading-tight mb-5">Our Services and <span class="italic text-[#BA9965]">Deliverables</span></h2>
                <p class="text-[13px] text-[#64748b] leading-relaxed mb-8">
                    Everything included in the Enhanced Estate Plan &amp; Trust is fully prepared, executed, and delivered digitally. No hidden fees, no outsourced drafting.
                </p>
                <div class="space-y-5">
                    @foreach([
                        ['icon' => 'fa-file-contract',     'title' => 'Full Document Package',          'body' => 'All legal documents drafted, reviewed, and certified — trust, will, POA, directives, and crypto-specific addenda.'],
                        ['icon' => 'fa-headset',           'title' => 'Dedicated Specialist',            'body' => 'A single point of contact manages your entire estate planning process from intake to final delivery.'],
                        ['icon' => 'fa-arrows-rotate',     'title' => 'Annual Update Service',          'body' => 'Your documents are reviewed and updated annually — ensuring they remain current and legally valid.'],
                        ['icon' => 'fa-lock',              'title' => 'Secure Digital Vault',           'body' => 'All executed documents are stored in your secure client portal for 24/7 access by you and designated trustees.'],
                        ['icon' => 'fa-chalkboard-user',   'title' => 'Trustee Education Session',      'body' => 'We walk your successor trustee through the documents and their responsibilities so they can act with confidence.'],
                    ] as $item)
                    <div class="flex gap-4 items-start pb-5 border-b border-gray-100 last:border-0 last:pb-0">
                        <div class="w-9 h-9 rounded-lg bg-[#BA9965]/10 flex items-center justify-center shrink-0">
                            <i class="fa-solid {{ $item['icon'] }} text-[#BA9965] text-[13px]"></i>
                        </div>
                        <div>
                            <h4 class="text-[13px] font-bold text-[#1e293b] mb-1">{{ $item['title'] }}</h4>
                            <p class="text-[12px] text-[#64748b] leading-relaxed">{{ $item['body'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-[#f8fafc] border border-gray-100 rounded-2xl p-8">
                <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-5">FAQ</div>
                <div class="space-y-5 divide-y divide-gray-100">
                    @foreach([
                        ['q' => 'Who is this plan designed for?',
                         'a' => 'Crypto holders with significant digital asset portfolios, especially those with dependants, complex ownership structures, or multi-generational wealth goals.'],
                        ['q' => 'How long does the process take?',
                         'a' => 'The full enhanced plan typically takes 2–3 weeks from intake to final executed documents, depending on asset complexity and responsiveness.'],
                        ['q' => 'Do I need an LLC to get this plan?',
                         'a' => 'No. The Enhanced Estate Plan works as a standalone or can be layered on top of your existing Wyoming LLC structure for maximum protection.'],
                        ['q' => 'What happens to my crypto if I become incapacitated?',
                         'a' => 'Your financial power of attorney and trust successor clauses allow your designated trustee to manage and access your digital assets immediately — no court order required.'],
                        ['q' => 'Can I update the plan as my portfolio grows?',
                         'a' => 'Yes. The annual update service ensures your trust always reflects your current asset holdings, beneficiaries, and life circumstances.'],
                    ] as $faq)
                    <div class="pt-5 first:pt-0">
                        <h4 class="text-[13px] font-bold text-[#1e293b] mb-2">{{ $faq['q'] }}</h4>
                        <p class="text-[12px] text-[#64748b] leading-relaxed">{{ $faq['a'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════ FINAL CTA ══════════════════════ --}}
<section class="py-24 bg-[#1e293b] text-center">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-[0.3em] mb-5">SECURE YOUR LEGACY</div>
        <h2 class="text-[34px] font-serif text-white leading-tight mb-4">
            Secure Your Financial <span class="italic text-[#BA9965]">Real Cliffe</span>
        </h2>
        <p class="text-[13px] text-gray-400 mb-10 max-w-xl mx-auto leading-relaxed">
            Don't wait for a crisis to start planning. The Enhanced Estate Plan &amp; Trust gives you and your family the legal certainty you need to protect your crypto wealth across generations.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('register') }}" class="px-8 py-4 bg-[#BA9965] hover:bg-[#a68850] text-white font-bold rounded-full text-[13px] transition-colors shadow-lg">
                Start Your Plan &rarr;
            </a>
            <a href="{{ route('get-consultation') }}" class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-full text-[13px] transition-colors border border-white/20">
                Book a Consultation
            </a>
        </div>
    </div>
</section>

@endsection

