<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <title>{{ \App\Helpers\Branding::name() }} | Form a Wyoming LLC</title>
        <link rel="icon" href="{{ \App\Helpers\Branding::favicon() }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|playfair-display:400,400i,600,600i,700&display=swap" rel="stylesheet" />
        <style>
            .font-serif { font-family: 'Playfair Display', serif; }
            
            /* FORCE OVERRIDE OLD APP.CSS WITHOUT REBUILDING */
            body.welcome-page {
                color: #111827 !important;
            }
            body.welcome-page h2, 
            body.welcome-page h3, 
            body.welcome-page h4, 
            body.welcome-page p, 
            body.welcome-page li, 
            body.welcome-page td {
                color: #111827 !important;
            }
            body.welcome-page nav {
                background-color: #ffffff !important;
            }
            body.welcome-page nav a, 
            body.welcome-page nav button {
                color: #000000 !important;
            }
            
            /* Preserve specific colors */
            body.welcome-page .text-\[\#0066cc\] { color: #0066cc !important; }
            body.welcome-page .text-blue-200 { color: #bfdbfe !important; }
            body.welcome-page .text-white,
            body.welcome-page .text-\[\#ffffff\] { color: #ffffff !important; }
            body.welcome-page .text-gray-400,
            body.welcome-page .text-gray-500,
            body.welcome-page .text-\[\#9ca3af\] { color: #6b7280 !important; }
            
            /* Buttons */
            body.welcome-page .bg-\[\#0066cc\] { background-color: #0066cc !important; color: #ffffff !important; }
            body.welcome-page .bg-\[\#2a303c\] { background-color: #2a303c !important; color: #ffffff !important; }
        </style>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="welcome-page font-sans antialiased text-gray-900 bg-white selection:bg-[#0066cc] selection:text-white">
        
        <x-navbar />

        <!-- HERO SECTION -->
        <section class="bg-[#181d25] pt-24 pb-32 text-center border-b-[8px] border-gray-100">
            <div class="max-w-[1000px] mx-auto px-6">
                <!-- Badge -->
                <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-[#1e2530] border border-gray-700 text-[10px] font-bold text-gray-400 mb-8 uppercase tracking-[0.15em] shadow-sm">
                    <span class="text-[#0066cc]">WYOMING LLC</span><span class="text-white ml-1.5">FORMATION</span>
                </div>
                
                <!-- Title -->
                <h1 class="text-4xl md:text-5xl lg:text-[60px] leading-[1.1] font-serif text-white mb-6">
                    Form a Wyoming LLC Built<br>for <span class="italic text-[#0066cc]">Digital Asset Investors</span>
                </h1>
                
                <!-- Subtitle -->
                <p class="text-gray-400 text-[16px] max-w-2xl mx-auto mb-10 leading-relaxed font-medium">
                    A complete, done-for-you LLC formation service engineered specifically for crypto and digital assets. Privacy, protection, and purpose-built legal structure.
                </p>
                
                <!-- CTA Button -->
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-[#0066cc] hover:bg-blue-600 text-white font-bold rounded text-[14px] transition-colors shadow-lg shadow-blue-900/20">
                    Start Your Formation &rarr;
                </a>
                
                <!-- Checkmarks -->
                <div class="mt-20 flex flex-wrap justify-center gap-10 text-[12px] font-medium text-gray-400">
                    <div class="flex items-center gap-2">
                        <span class="text-white font-bold text-sm">&check;</span> 5-7 Day Formation
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-white font-bold text-sm">&check;</span> All-Inclusive Pricing
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-white font-bold text-sm">&check;</span> Crypto-Specific Documents
                    </div>
                </div>
            </div>
        </section>

        <!-- SEC 1: WHY A STANDARD LLC ISN'T ENOUGH -->
        <section class="py-24 bg-white relative">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
                    
                    <!-- Left side -->
                    <div>
                        <div class="text-[10px] font-bold text-[#0066cc] uppercase tracking-widest mb-4">THE PROBLEM</div>
                        <h2 class="text-[34px] font-serif leading-tight mb-4">Why a Standard LLC Isn't Enough<br>for <span class="text-[#0066cc] italic">Digital Assets</span></h2>
                        <p class="text-[14px] text-gray-700 mb-10 leading-relaxed font-medium">Generic LLC services were built for brick-and-mortar businesses - not for investors managing private keys, staking positions, and multi-signature custody.</p>
                        
                        <div class="space-y-4">
                            <!-- Item 1 -->
                            <div class="flex gap-5 items-start p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                                <div class="w-6 h-6 rounded-full bg-blue-50 text-[#0066cc] flex items-center justify-center shrink-0 border border-[#0066cc]/20">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-[14px] font-bold text-gray-900 mb-1">No rules for private key control</h4>
                                    <p class="text-[13px] text-gray-600 font-medium">Standard operating agreements contain zero provisions for who controls digital wallets, private keys, or multi-signature arrangements.</p>
                                </div>
                            </div>
                            <!-- Item 2 -->
                            <div class="flex gap-5 items-start p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                                <div class="w-6 h-6 rounded-full bg-blue-50 text-[#0066cc] flex items-center justify-center shrink-0 border border-[#0066cc]/20">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-[14px] font-bold text-gray-900 mb-1">No guidance for staking & multisig custody</h4>
                                    <p class="text-[13px] text-gray-600 font-medium">Staking rewards, multisig setups, and third-party custody arrangements aren't addressed in boilerplate agreements.</p>
                                </div>
                            </div>
                            <!-- Item 3 -->
                            <div class="flex gap-5 items-start p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                                <div class="w-6 h-6 rounded-full bg-blue-50 text-[#0066cc] flex items-center justify-center shrink-0 border border-[#0066cc]/20">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-[14px] font-bold text-gray-900 mb-1">No digital asset succession planning</h4>
                                    <p class="text-[13px] text-gray-600 font-medium">Without crypto-specific succession clauses, your digital assets may become permanently inaccessible upon death or incapacitation.</p>
                                </div>
                            </div>
                            <!-- Item 4 -->
                            <div class="flex gap-5 items-start p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                                <div class="w-6 h-6 rounded-full bg-blue-50 text-[#0066cc] flex items-center justify-center shrink-0 border border-[#0066cc]/20">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-[14px] font-bold text-gray-900 mb-1">Banks may reject crypto-related LLCs</h4>
                                    <p class="text-[13px] text-gray-600 font-medium">Without proper structure and documentation, many banks will decline to open accounts for LLCs that name crypto as a primary business activity.</p>
                                </div>
                            </div>
                            <!-- Item 5 -->
                            <div class="flex gap-5 items-start p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                                <div class="w-6 h-6 rounded-full bg-blue-50 text-[#0066cc] flex items-center justify-center shrink-0 border border-[#0066cc]/20">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-[14px] font-bold text-gray-900 mb-1">Operating agreements miss digital assets entirely</h4>
                                    <p class="text-[13px] text-gray-600 font-medium">Generic templates don't define digital assets as property, fail to address DeFi positions, and leave NFT holdings in a legal gray zone.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right side card -->
                    <div class="lg:-mt-[120px] relative z-10 sticky top-32">
                        <div class="bg-white rounded-xl shadow-[0_20px_50px_rgba(0,0,0,0.08)] border border-gray-100 p-8">
                            <!-- Top Badge -->
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 border border-blue-100 rounded text-[10px] font-bold text-[#0066cc] uppercase tracking-widest mb-6">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path></svg>
                                LIMITED OFFER
                            </div>
                            
                            <h3 class="text-[20px] font-serif leading-tight mb-2">Complete Wyoming Digital Asset LLC<br>Formation</h3>
                            <p class="text-[12px] text-gray-500 font-medium mb-6">One-time, all-inclusive fee. No hidden costs.</p>
                            
                            <div class="mb-8 border-b border-gray-100 pb-8">
                                <div class="text-[42px] font-light tracking-tight text-[#0066cc] leading-none mb-2">${{ number_format(\App\Helpers\Branding::onboardingFee()) }}</div>
                                <div class="text-[12px] text-gray-500 font-medium">One-time fee · No hidden filing fees</div>
                                <div class="text-[12px] text-gray-500 font-medium mt-1">$100/month</div>
                            </div>

                            <ul class="space-y-4 mb-8">
                                <li class="flex items-center gap-3">
                                    <svg class="w-3 h-3 text-[#0066cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-[13px] text-gray-700 font-medium">LLC Formation & State Filings</span>
                                </li>
                                <div class="h-px w-full bg-gray-50"></div>
                                <li class="flex items-center gap-3">
                                    <svg class="w-3 h-3 text-[#0066cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-[13px] text-gray-700 font-medium">Crypto-Specific Operating Agreement</span>
                                </li>
                                <div class="h-px w-full bg-gray-50"></div>
                                <li class="flex items-center gap-3">
                                    <svg class="w-3 h-3 text-[#0066cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-[13px] text-gray-700 font-medium">{{ \App\Helpers\Branding::abbr() }} Trading powered by Uphold</span>
                                </li>
                                <div class="h-px w-full bg-gray-50"></div>
                                <li class="flex items-center gap-3">
                                    <svg class="w-3 h-3 text-[#0066cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-[13px] text-gray-700 font-medium">{{ \App\Helpers\Branding::abbr() }} LLC Compliance</span>
                                </li>
                                <div class="h-px w-full bg-gray-50"></div>
                                <li class="flex items-center gap-3">
                                    <svg class="w-3 h-3 text-[#0066cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-[13px] text-gray-700 font-medium">Indefinite Renewals</span>
                                </li>
                                <div class="h-px w-full bg-gray-50"></div>
                                <li class="flex items-center gap-3">
                                    <svg class="w-3 h-3 text-[#0066cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-[13px] text-gray-700 font-medium">EIN Filing</span>
                                </li>
                                <div class="h-px w-full bg-gray-50"></div>
                                <li class="flex items-center gap-3">
                                    <svg class="w-3 h-3 text-[#0066cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-[13px] text-gray-700 font-medium">Registered Agent + Virtual Mail (1 yr)</span>
                                </li>
                                <div class="h-px w-full bg-gray-50"></div>
                                <li class="flex items-center gap-3">
                                    <svg class="w-3 h-3 text-[#0066cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-[13px] text-gray-700 font-medium">Banking & Exchange Guidance</span>
                                </li>
                                <div class="h-px w-full bg-gray-50"></div>
                                <li class="flex items-center gap-3">
                                    <svg class="w-3 h-3 text-[#0066cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                    <span class="text-[13px] text-gray-700 font-medium">Digital Asset Succession Planning</span>
                                </li>
                            </ul>

                            <a href="{{ route('register') }}" class="block text-center w-full py-4 bg-[#0066cc] hover:bg-blue-600 text-white font-medium rounded text-[14px] transition-colors mb-4">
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

        <!-- SEC 2: WHY WYOMING -->
        <section class="py-24 bg-white border-t border-gray-100">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-[10px] font-bold text-[#0066cc] uppercase tracking-widest mb-4">THE SOLUTION</div>
                <h2 class="text-[34px] font-serif leading-tight mb-4">Why Wyoming for <span class="text-[#0066cc] italic">Digital Asset LLCs</span></h2>
                <p class="text-[14px] text-gray-700 mb-16 max-w-2xl font-medium">Wyoming was the first U.S. state to pass comprehensive digital asset legislation - purpose-built for crypto investors.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl">
                    <div class="border border-gray-200 rounded-lg p-10 hover:border-gray-300 transition-colors bg-white shadow-sm">
                        <div class="text-[20px] font-light text-blue-200 mb-4 tracking-widest">01</div>
                        <h4 class="text-[16px] font-bold text-gray-900 mb-3">Strong Privacy Protections</h4>
                        <p class="text-[13px] text-gray-600 font-medium leading-relaxed">Member names are not required in public filings. Your ownership structure stays confidential, shielding you from public scrutiny and litigation targeting.</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-10 hover:border-gray-300 transition-colors bg-white shadow-sm">
                        <div class="text-[20px] font-light text-blue-200 mb-4 tracking-widest">02</div>
                        <h4 class="text-[16px] font-bold text-gray-900 mb-3">Charging Order Protection</h4>
                        <p class="text-[13px] text-gray-600 font-medium leading-relaxed">Wyoming provides some of the nation's strongest charging order protections, limiting creditors' ability to seize LLC interests or force distributions.</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-10 hover:border-gray-300 transition-colors bg-white shadow-sm">
                        <div class="text-[20px] font-light text-blue-200 mb-4 tracking-widest">03</div>
                        <h4 class="text-[16px] font-bold text-gray-900 mb-3">Legal Recognition of Digital Assets</h4>
                        <p class="text-[13px] text-gray-600 font-medium leading-relaxed">Wyoming statute explicitly recognizes digital assets as a distinct asset class, giving your LLC genuine legal standing most states simply don't provide.</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-10 hover:border-gray-300 transition-colors bg-white shadow-sm">
                        <div class="text-[20px] font-light text-blue-200 mb-4 tracking-widest">04</div>
                        <h4 class="text-[16px] font-bold text-gray-900 mb-3">DAO-Friendly Legal Environment</h4>
                        <p class="text-[13px] text-gray-600 font-medium leading-relaxed">Wyoming was the first state to legally recognize DAOs as LLCs, signaling a forward-thinking regulatory posture that supports all digital asset activity.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SEC 3: EVERYTHING INCLUDED -->
        <section class="py-24 bg-white border-t border-gray-100">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-[10px] font-bold text-[#0066cc] uppercase tracking-widest mb-4">ALL-INCLUSIVE</div>
                <h2 class="text-[34px] font-serif leading-tight mb-4">Everything Included in Your <span class="text-[#0066cc] italic">LLC Formation</span></h2>
                <p class="text-[14px] text-gray-700 mb-16 max-w-2xl font-medium">Every element needed for a complete, legally sound digital asset LLC - nothing outsourced, nothing left to chance.</p>

                <div class="max-w-4xl space-y-8 border-t border-gray-100 pt-8">
                    <div class="flex items-start gap-5">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-[#0066cc] flex items-center justify-center shrink-0 mt-0.5 border border-[#0066cc]/20">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="pb-8 w-full border-b border-gray-100">
                            <h4 class="text-[14px] font-bold text-gray-900 mb-2">Wyoming LLC Formation & State Filings</h4>
                            <p class="text-[13px] text-gray-600 font-medium">We handle all state filing requirements, Articles of Organization, and official documentation on your behalf.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-5">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-[#0066cc] flex items-center justify-center shrink-0 mt-0.5 border border-[#0066cc]/20">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="pb-8 w-full border-b border-gray-100">
                            <h4 class="text-[14px] font-bold text-gray-900 mb-2">Crypto-Specific Operating Agreement</h4>
                            <p class="text-[13px] text-gray-600 font-medium">Purpose-built provisions for private key control, digital asset definitions, staking, multisig, and succession planning.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-5">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-[#0066cc] flex items-center justify-center shrink-0 mt-0.5 border border-[#0066cc]/20">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="pb-8 w-full border-b border-gray-100">
                            <h4 class="text-[14px] font-bold text-gray-900 mb-2">EIN Filing</h4>
                            <p class="text-[13px] text-gray-600 font-medium">Your Employer Identification Number from the IRS - required for banking, exchange accounts, and tax compliance.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-5">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-[#0066cc] flex items-center justify-center shrink-0 mt-0.5 border border-[#0066cc]/20">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="pb-8 w-full border-b border-gray-100">
                            <h4 class="text-[14px] font-bold text-gray-900 mb-2">Registered Agent + Virtual Mail (1 Year)</h4>
                            <p class="text-[13px] text-gray-600 font-medium">A Wyoming registered agent address and virtual mail service for your first year - everything needed to maintain a physical presence.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-5">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-[#0066cc] flex items-center justify-center shrink-0 mt-0.5 border border-[#0066cc]/20">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="pb-8 w-full border-b border-gray-100">
                            <h4 class="text-[14px] font-bold text-gray-900 mb-2">Banking & Exchange Guidance</h4>
                            <p class="text-[13px] text-gray-600 font-medium">Expert guidance on opening business accounts at crypto-friendly institutions aligned with your LLC structure.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-5">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-[#0066cc] flex items-center justify-center shrink-0 mt-0.5 border border-[#0066cc]/20">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="pb-8 w-full border-b border-gray-100">
                            <h4 class="text-[14px] font-bold text-gray-900 mb-2">Digital Asset Succession Planning</h4>
                            <p class="text-[13px] text-gray-600 font-medium">Clauses addressing wallet control, access credentials, and asset transfer in the event of death or incapacity.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-5">
                        <div class="w-5 h-5 rounded-full bg-blue-50 text-[#0066cc] flex items-center justify-center shrink-0 mt-0.5 border border-[#0066cc]/20">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div class="pb-8 w-full border-b-0">
                            <h4 class="text-[14px] font-bold text-gray-900 mb-2">Dedicated Support Specialist</h4>
                            <p class="text-[13px] text-gray-600 font-medium">A single point of contact who manages your entire formation process and ensures nothing falls through the cracks.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SEC 4: TABLE -->
        <section class="py-24 bg-white border-t border-gray-100">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-[34px] font-serif leading-tight mb-16">Generic Services vs. <span class="text-[#0066cc] italic">{{ \App\Helpers\Branding::name() }}</span></h2>
                
                <div class="max-w-4xl border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                                <th class="p-6 border-b border-gray-200 w-1/2">FEATURE</th>
                                <th class="p-6 border-b border-gray-200 text-center w-1/4">GENERIC SERVICES</th>
                                <th class="p-6 border-b border-blue-100 bg-[#eef7ff] text-[#0066cc] text-center w-1/4 shadow-inner">DIGITAL ASCENSION</th>
                            </tr>
                        </thead>
                        <tbody class="text-[13px] font-semibold text-gray-800">
                            <tr>
                                <td class="p-6 border-b border-gray-100">Digital Asset Operating Agreement</td>
                                <td class="p-6 border-b border-gray-100 text-center text-red-400 font-bold">X</td>
                                <td class="p-6 border-b border-blue-100 bg-[#eef7ff] text-center text-[#0066cc] font-bold">✓</td>
                            </tr>
                            <tr>
                                <td class="p-6 border-b border-gray-100">Private Key Custody Provisions</td>
                                <td class="p-6 border-b border-gray-100 text-center text-red-400 font-bold">X</td>
                                <td class="p-6 border-b border-blue-100 bg-[#eef7ff] text-center text-[#0066cc] font-bold">✓</td>
                            </tr>
                            <tr>
                                <td class="p-6 border-b border-gray-100">Crypto Succession Planning</td>
                                <td class="p-6 border-b border-gray-100 text-center text-red-400 font-bold">X</td>
                                <td class="p-6 border-b border-blue-100 bg-[#eef7ff] text-center text-[#0066cc] font-bold">✓</td>
                            </tr>
                            <tr>
                                <td class="p-6 border-b border-gray-100">Crypto Banking Guidance</td>
                                <td class="p-6 border-b border-gray-100 text-center text-red-400 font-bold">X</td>
                                <td class="p-6 border-b border-blue-100 bg-[#eef7ff] text-center text-[#0066cc] font-bold">✓</td>
                            </tr>
                            <tr>
                                <td class="p-6">Dedicated Specialist</td>
                                <td class="p-6 text-center text-red-400 font-bold">X</td>
                                <td class="p-6 border-blue-100 bg-[#eef7ff] text-center text-[#0066cc] font-bold">✓</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- SEC 5: FAQ -->
        <section class="py-24 bg-white border-t border-gray-100">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-[34px] font-serif leading-tight mb-12">Frequently Asked <span class="text-[#0066cc] italic">Questions</span></h2>
                <div class="max-w-4xl border-t border-gray-200">
                    <x-faq-item question="Do I need to live in the U.S. to form a Wyoming LLC?">
                        No. A large percentage of our clients are international founders. You do not need a US Social Security Number or a physical US address to form the entity, as we provide the registered agent address.
                    </x-faq-item>
                    <x-faq-item question="How long does the formation process take?">
                        Standard processing typically takes 3-5 business days. We also offer a 24-hour expedited service for an additional fee during checkout.
                    </x-faq-item>
                    <x-faq-item question="What if I already have an LLC?">
                        We can assist with migrating your existing LLC to Wyoming or restructuring your operating agreement to be crypto-native. Please contact our support team for a custom assessment.
                    </x-faq-item>
                    <x-faq-item question="Is this service right for me?">
                        If you hold, stake, or transact with digital assets, yes. Standard LLCs do not protect you against the unique liabilities and succession issues present in crypto.
                    </x-faq-item>
                    <x-faq-item question="What happens after I pay?">
                        You will immediately receive access to your secure client portal where you can track the status of your state filing, EIN acquisition, and operating agreement drafting.
                    </x-faq-item>
                    <x-faq-item question="Can I talk to someone before purchasing?">
                        Absolutely. You can reach out to our team at any time using the "Contact Us" link in the navigation to schedule a brief consultation.
                    </x-faq-item>
                </div>
            </div>
        </section>

        <!-- SEC 6: HOW IT WORKS -->
        <section class="bg-[#2a303c] py-28 text-center border-y border-gray-800">
            <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">SIMPLE PROCESS</div>
                <h2 class="text-[36px] font-serif text-white leading-tight mb-4">How It <span class="italic">Works</span></h2>
                <p class="text-[14px] text-gray-400 mb-20 max-w-2xl mx-auto font-medium">Four steps. Done-for-you from start to finish.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 max-w-6xl mx-auto text-center">
                    <!-- Step 1 -->
                    <div class="bg-[#1f242d] rounded-xl p-10 border border-gray-800 shadow-lg">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-sm font-bold text-black mb-8 mx-auto">1</div>
                        <h4 class="text-[15px] font-bold text-white mb-3">Create Your Account</h4>
                        <p class="text-[13px] text-gray-400 font-medium leading-relaxed">Takes less than 60 seconds. Your progress is saved so you can return anytime.</p>
                    </div>
                    <!-- Step 2 -->
                    <div class="bg-[#1f242d] rounded-xl p-10 border border-gray-800 shadow-lg">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-sm font-bold text-black mb-8 mx-auto">2</div>
                        <h4 class="text-[15px] font-bold text-white mb-3">Complete Your Purchase</h4>
                        <p class="text-[13px] text-gray-400 font-medium leading-relaxed">Secure checkout. One-time fee, no subscriptions, no hidden costs.</p>
                    </div>
                    <!-- Step 3 -->
                    <div class="bg-[#1f242d] rounded-xl p-10 border border-gray-800 shadow-lg">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-sm font-bold text-black mb-8 mx-auto">3</div>
                        <h4 class="text-[15px] font-bold text-white mb-3">Answer a Few Questions</h4>
                        <p class="text-[13px] text-gray-400 font-medium leading-relaxed">A short questionnaire to personalize your formation - takes about 10 minutes.</p>
                    </div>
                    <!-- Step 4 -->
                    <div class="bg-[#1f242d] rounded-xl p-10 border border-gray-800 shadow-lg">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-sm font-bold text-black mb-8 mx-auto">4</div>
                        <h4 class="text-[15px] font-bold text-white mb-3">We Handle the Rest</h4>
                        <p class="text-[13px] text-gray-400 font-medium leading-relaxed">Your specialist files everything. Documents delivered in 5-7 business days.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SEC 7: CTA -->
        <section class="py-24 bg-white text-center">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-[36px] font-serif leading-tight mb-6">Ready to Protect Your <span class="text-[#0066cc] italic">Digital Assets?</span></h2>
                <p class="text-[14px] text-gray-700 mb-10 max-w-2xl mx-auto font-medium">Form your Wyoming digital asset LLC today. Complete, done-for-you service with crypto-specific legal provisions.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-0 border border-[#0066cc] rounded max-w-fit mx-auto overflow-hidden shadow-sm">
                    <a href="{{ route('register') }}" class="px-8 py-3.5 bg-[#0066cc] hover:bg-blue-600 text-white font-bold text-[13px] transition-colors flex items-center justify-center">
                        Start Your Formation &rarr;
                    </a>
                    <a href="#" class="px-8 py-3.5 bg-[#f8fafc] hover:bg-gray-100 text-gray-700 font-medium text-[13px] transition-colors border-l border-gray-300">
                        Book a Consultation
                    </a>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <x-footer />
        
    </body>
</html>
