@extends('layouts.frontend')

@section('title', 'Crypto Tax Preparation | Digital Ascension Group')
@section('meta_description', 'Crypto tax preparation that gets it right. Expert filing for individuals, businesses, DeFi, NFTs, and complex situations — reconciled from on-chain data.')

@section('content')

{{-- ══════════════════════ HERO ══════════════════════ --}}
<section class="bg-[#1e293b] py-16 text-center">
    <div class="max-w-[860px] mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-[32px] sm:text-[40px] font-bold text-white leading-tight tracking-tight mb-4">
            Crypto Tax Preparation That Gets It Right
        </h1>
        <div class="w-20 h-[3px] bg-[#BA9965] mx-auto"></div>
    </div>
</section>


{{-- ══════════════════════ INTRO TWO-COLUMN ══════════════════════ --}}
<section class="py-20 bg-white">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-start">
            <div class="rounded-xl overflow-hidden shadow-md">
                <img src="{{ asset('front-img/tax-information-digital-ascension-group-crypto-taxes-2048x1291.jpg') }}"
                     alt="Crypto tax preparation"
                     class="w-full h-full object-cover">
            </div>
            <div>
                <h2 class="text-[26px] font-bold text-[#1e293b] leading-snug mb-6">
                    Your Accountant Processed Bitcoin As Standard Income
                </h2>
                <div class="space-y-4 text-[13px] text-[#475569] leading-relaxed">
                    <p>Most traditional accountants treat cryptocurrency like ordinary income — because that is the only framework they know. The result: missed deductions, incorrect cost basis calculations, wash sale misclassifications, and IRS exposure that compounds year after year.</p>
                    <p>Crypto taxation is a distinct discipline. Every trade, swap, staking reward, NFT sale, DeFi yield event, and airdrop has its own tax implications under current IRS guidance. Filing incorrectly doesn't just cost money now — it creates liability that follows you forward.</p>
                    <p>Digital Ascension Group employs crypto-specialist tax professionals who understand blockchain data, on-chain transaction history, and the full spectrum of digital asset activity. We reconcile your full transaction history, calculate accurate cost basis across all wallets and exchanges, and file returns that are both accurate and defensible.</p>
                    <p>Whether you are an individual holder, an active trader, a DeFi participant, a miner, or a business accepting crypto payments — we handle it correctly.</p>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════ SERVICES GRID ══════════════════════ --}}
<section class="py-20 bg-[#f5f5f3] border-t border-gray-100">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-[28px] font-bold text-[#1e293b] text-center mb-14">Crypto Tax Services</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['title' => 'Individual Crypto Tax Return',  'price' => '$1,500',  'icon' => 'fa-file-alt',          'desc' => 'Complete 1040 preparation with all crypto schedules, Form 8949, and FinCEN/FBAR if applicable.'],
                ['title' => 'Business Crypto Tax Return',    'price' => '$3,500',  'icon' => 'fa-building',          'desc' => 'Entity-level filing for LLCs, S-Corps, and C-Corps accepting or holding digital assets.'],
                ['title' => 'DeFi & Yield Tax Report',       'price' => '$2,500',  'icon' => 'fa-chart-line',        'desc' => 'Full reconciliation of lending, liquidity pools, yield farming, staking, and protocol rewards.'],
                ['title' => 'NFT Sales & Royalties',         'price' => '$1,800',  'icon' => 'fa-image',             'desc' => 'Proper classification, cost basis, and Schedule D reporting for NFT creation, sale, and royalty income.'],
                ['title' => 'Mining Income Report',          'price' => '$2,000',  'icon' => 'fa-microchip',         'desc' => 'Schedule C preparation for mining activity including equipment depreciation and electricity expenses.'],
                ['title' => 'Multi-Year Back Filing',        'price' => '$4,500+', 'icon' => 'fa-clock-rotate-left', 'desc' => 'Corrective filing for prior years with amended returns, penalty abatement analysis, and IRS communication.'],
            ] as $svc)
            <div class="bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col">
                <div class="bg-[#111827] flex items-center justify-center py-12">
                    <i class="fa-solid {{ $svc['icon'] }} text-[#BA9965] text-[48px]"></i>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <h3 class="text-[14px] font-bold text-[#1e293b] mb-2">{{ $svc['title'] }}</h3>
                    <p class="text-[12px] text-[#64748b] leading-relaxed flex-grow">{{ $svc['desc'] }}</p>
                    <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                        <span class="text-[15px] font-bold text-[#BA9965]">{{ $svc['price'] }}</span>
                        <i class="fa-solid fa-chevron-right text-[#94a3b8] text-[13px]"></i>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ══════════════════════ ADDRESSING COMPLEXITY ══════════════════════ --}}
<section class="py-20 bg-white border-t border-gray-100">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-3">SPECIALIZED EXPERTISE</div>
            <h2 class="text-[28px] font-bold text-[#1e293b]">Addressing Crypto Tax Complexities</h2>
            <p class="text-[13px] text-[#64748b] mt-3 max-w-2xl mx-auto leading-relaxed">Cryptocurrency creates tax situations that require specialized knowledge, not general accounting frameworks.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['icon' => 'fa-book-open',  'title' => 'Guide to Reporting',     'body' => 'We map every on-chain event to the correct IRS reporting category — trades, swaps, airdrops, hard forks, gifts, and more — using current guidance and case law.'],
                ['icon' => 'fa-triangle-exclamation', 'title' => 'Complex Filing Needs', 'body' => 'Multi-exchange activity, cross-chain bridges, wrapped tokens, and protocol migrations all require specialist handling to avoid double-counting or missed events.'],
                ['icon' => 'fa-shield-halved', 'title' => 'IRS and Collections',  'body' => 'If you have received an IRS notice regarding crypto activity, we prepare the documentation and correspondence needed to respond accurately and professionally.'],
            ] as $card)
            <div class="bg-white border border-gray-100 rounded-xl p-8 shadow-sm flex flex-col items-center text-center">
                <div class="w-16 h-16 rounded-full bg-[#1e293b] flex items-center justify-center mb-5 shrink-0">
                    <i class="fa-solid {{ $card['icon'] }} text-[#BA9965] text-[22px]"></i>
                </div>
                <h4 class="text-[15px] font-bold text-[#1e293b] mb-3">{{ $card['title'] }}</h4>
                <p class="text-[13px] text-[#64748b] leading-relaxed">{{ $card['body'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ══════════════════════ INDIVIDUALS & BUSINESSES ══════════════════════ --}}
<section class="py-20 bg-[#f5f5f3] border-t border-gray-100">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-3">WHO WE SERVE</div>
            <h2 class="text-[28px] font-bold text-[#1e293b]">Tax Preparation for Individuals and Businesses</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach([
                ['icon' => 'fa-user', 'title' => 'Individual Tax Returns', 'body' => 'Full 1040 preparation with Schedule D, Form 8949, and all applicable crypto reporting. We reconcile every wallet and exchange, calculate accurate cost basis using FIFO, LIFO, or HIFO methodology, and produce a complete, IRS-compliant return.'],
                ['icon' => 'fa-building', 'title' => 'Business Tax Returns', 'body' => 'Whether your entity is an LLC, S-Corp, or C-Corp, we handle business returns that include crypto treasury activity, payment acceptance, payroll in digital assets, and cost basis tracking for business-held positions.'],
            ] as $card)
            <div class="bg-white border border-gray-100 rounded-xl p-8 shadow-sm flex flex-col items-center text-center">
                <div class="w-16 h-16 rounded-full bg-[#1e293b] flex items-center justify-center mb-5 shrink-0">
                    <i class="fa-solid {{ $card['icon'] }} text-[#BA9965] text-[22px]"></i>
                </div>
                <h4 class="text-[15px] font-bold text-[#1e293b] mb-3">{{ $card['title'] }}</h4>
                <p class="text-[13px] text-[#64748b] leading-relaxed">{{ $card['body'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ══════════════════════ COMPLEX SITUATIONS ══════════════════════ --}}
<section class="py-20 bg-white border-t border-gray-100">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-3">ADVANCED SCENARIOS</div>
            <h2 class="text-[28px] font-bold text-[#1e293b]">Complex Situations, Active Trading</h2>
            <p class="text-[13px] text-[#64748b] mt-3 max-w-2xl mx-auto">Standard tax software wasn't built for these scenarios. We were.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['icon' => 'fa-globe', 'title' => 'Non-Resident Americans / Expats', 'body' => 'US citizens living abroad face FBAR, FATCA, and foreign earned income exclusion considerations on top of crypto reporting. We handle the full international reporting stack.'],
                ['icon' => 'fa-map', 'title' => 'Multi-State and Cross-Border', 'body' => 'Activity across multiple states or countries requires jurisdiction-specific analysis. We determine tax nexus, apportion income correctly, and file across all required jurisdictions.'],
                ['icon' => 'fa-chart-line', 'title' => 'Active Trader and Investor', 'body' => 'High-frequency traders with thousands of transactions per year require automated reconciliation, optimized cost basis methods, and wash sale analysis to minimize liability legally.'],
            ] as $card)
            <div class="bg-white border border-gray-100 rounded-xl p-8 shadow-sm flex flex-col items-center text-center">
                <div class="w-16 h-16 rounded-full bg-[#1e293b] flex items-center justify-center mb-5 shrink-0">
                    <i class="fa-solid {{ $card['icon'] }} text-[#BA9965] text-[22px]"></i>
                </div>
                <h4 class="text-[15px] font-bold text-[#1e293b] mb-3">{{ $card['title'] }}</h4>
                <p class="text-[13px] text-[#64748b] leading-relaxed">{{ $card['body'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ══════════════════════ FILING PROCESS ══════════════════════ --}}
<section class="py-20 bg-[#f5f5f3] border-t border-gray-100">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-3">HOW IT WORKS</div>
            <h2 class="text-[28px] font-bold text-[#1e293b]">The Filing Process</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach([
                ['icon' => 'fa-file-alt', 'title' => 'Standard Tax Preparation', 'body' => 'For holders with buy/sell activity on major exchanges and straightforward reporting needs. We import your transaction history, calculate cost basis, and produce a complete Form 8949 and Schedule D filing.'],
                ['icon' => 'fa-scale-balanced', 'title' => 'Complex Tax Preparation', 'body' => 'For traders, DeFi participants, NFT creators, miners, stakers, and businesses. Full on-chain reconciliation across all wallets, DEX activity, and protocol interactions — reconciled against exchange records and chain data.'],
            ] as $card)
            <div class="bg-white border border-gray-100 rounded-xl p-8 shadow-sm flex flex-col items-center text-center">
                <div class="w-16 h-16 rounded-full bg-[#1e293b] flex items-center justify-center mb-5 shrink-0">
                    <i class="fa-solid {{ $card['icon'] }} text-[#BA9965] text-[22px]"></i>
                </div>
                <h4 class="text-[15px] font-bold text-[#1e293b] mb-3">{{ $card['title'] }}</h4>
                <p class="text-[13px] text-[#64748b] leading-relaxed">{{ $card['body'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ══════════════════════ WHY FILING INCORRECTLY CREATES PROBLEMS ══════════════════════ --}}
<section class="py-20 bg-white border-t border-gray-100">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-10 max-w-[900px] mx-auto">
            <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-4 text-center">RISK AWARENESS</div>
            <h2 class="text-[26px] font-bold text-[#1e293b] mb-8 text-center">Why Filing Incorrectly Creates Problems</h2>
            <div class="space-y-5 text-[13px] text-[#475569] leading-relaxed">
                <p>The IRS receives 1099-DA reports from exchanges. They cross-reference gross proceeds reported by exchanges against what appears on your return. If the numbers don't match — or if nothing appears on your return — it triggers automated notices and audit risk.</p>
                <p>Incorrect cost basis is the most common error. Using exchange-provided average cost instead of wallet-level FIFO, LIFO, or HIFO calculations overstates gains and understates losses. This means paying more tax than legally required — or, in the other direction, understating gains and creating liability.</p>
                <p>Missing transactions are another major issue. DeFi activity, cross-chain bridges, airdrops, hard forks, and liquidity pool events often aren't captured in standard exchange reports. If these aren't included on your return, they represent unreported income.</p>
                <p>Foreign account reporting obligations — FBAR (FinCEN 114) and FATCA (Form 8938) — apply to offshore exchange accounts over certain thresholds. Failure to file these carries penalties of $10,000 or more per year, per account, regardless of whether taxes were owed.</p>
                <p>The statute of limitations on crypto tax errors can extend to six years if more than 25% of income was omitted — and there is no statute of limitations for willful non-disclosure. Errors made years ago remain live exposure.</p>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════ HOW DAG HELPS ══════════════════════ --}}
<section class="py-20 bg-[#f5f5f3] border-t border-gray-100">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">
            <div>
                <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-widest mb-4">OUR APPROACH</div>
                <h2 class="text-[28px] font-bold text-[#1e293b] leading-snug mb-5">
                    How Digital Ascension Group Helps
                </h2>
                <div class="space-y-4 text-[13px] text-[#475569] leading-relaxed mb-8">
                    <p>We begin with a full transaction history import from every exchange, wallet, and protocol you have used. Using specialist crypto tax software combined with manual review, we reconcile your entire on-chain history into a clean, categorized ledger.</p>
                    <p>From there, we calculate cost basis using the methodology most advantageous to your situation — and document every position so you have a defensible record if the IRS ever inquires.</p>
                    <p>We then prepare your complete return: Form 8949, Schedule D, Schedule 1, Schedule C (if applicable), FBAR, and FATCA filings — everything required for a fully compliant filing.</p>
                </div>
                <ul class="space-y-3">
                    @foreach([
                        'Full on-chain transaction reconciliation',
                        'Optimized cost basis methodology',
                        'Form 8949 & Schedule D preparation',
                        'FBAR and FATCA filing if applicable',
                        'IRS notice response support',
                        'Multi-year back-filing available',
                    ] as $point)
                    <li class="flex items-center gap-3 text-[13px] text-[#475569] font-medium">
                        <div class="w-5 h-5 rounded-full bg-[#BA9965]/10 text-[#BA9965] flex items-center justify-center shrink-0 border border-[#BA9965]/20">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        {{ $point }}
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-xl overflow-hidden shadow-lg border border-gray-100">
                <img src="{{ asset('front-img/Digital-Ascension-Group-UHNW-HNW-Family-Office-Services-3.jpg') }}"
                     alt="Digital Ascension Group"
                     class="w-full h-[420px] object-cover">
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════ CTA BANNER ══════════════════════ --}}
<section class="py-24 bg-[#1e293b] text-center">
    <div class="max-w-[700px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-[10px] font-bold text-[#BA9965] uppercase tracking-[0.3em] mb-5">GET STARTED</div>
        <h2 class="text-[30px] font-bold text-white mb-8">Get Your Crypto Taxes Filed Right</h2>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('register') }}" class="px-8 py-4 bg-[#BA9965] hover:bg-[#a68850] text-white font-bold rounded-full text-[13px] transition-colors shadow-lg">
                Get Started &rarr;
            </a>
            <a href="{{ route('get-consultation') }}" class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-full text-[13px] transition-colors border border-white/20">
                Book a Consultation
            </a>
        </div>
        <p class="text-[11px] text-gray-400 mt-5">No obligation consultation available</p>
    </div>
</section>

@endsection

