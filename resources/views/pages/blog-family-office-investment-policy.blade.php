@extends('layouts.frontend')

@section('content')

<!-- BLOG HERO BANNER -->
<section class="bg-[#1a1a2e] bg-gradient-to-br from-[#1a1a2e] to-[#16213e] pt-32 pb-16 relative overflow-hidden">
    <div class="absolute inset-0 z-0">
        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-[#a68c5b] opacity-10 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/3"></div>
    </div>
    
    <div class="relative z-10 max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="text-[14px] text-gray-400 font-bold uppercase tracking-widest">
            How to Create a Family Office Investment Policy
        </p>
    </div>
</section>

<!-- BLOG POST -->
<section class="py-24 bg-[#fafafa]">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <!-- MAIN CONTENT (Col span 8) -->
            <div class="lg:col-span-8">
                
                <article class="bg-white rounded-2xl p-8 sm:p-10 border border-gray-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)]">
                    
                    <!-- Featured Image -->
                    <div class="rounded-xl overflow-hidden mb-8 h-[300px] sm:h-[400px]">
                        <img src="https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Investment Policy" class="w-full h-full object-cover">
                    </div>

                    <!-- Meta -->
                    <div class="flex flex-wrap items-center gap-6 mb-8 text-[13px] text-gray-500 font-bold border-b border-gray-100 pb-6">
                        <span class="flex items-center gap-2"><i class="fa-regular fa-user text-[#a68c5b]"></i> Jake Claver</span>
                        <span class="flex items-center gap-2"><i class="fa-regular fa-clock text-[#a68c5b]"></i> February 12, 2024</span>
                        <span class="flex items-center gap-2"><i class="fa-regular fa-folder text-[#a68c5b]"></i> Family Office</span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-[32px] sm:text-[40px] font-serif font-bold text-[#202736] leading-tight mb-8">
                        How to Create a Family Office Investment Policy
                    </h1>

                    <!-- Body Content -->
                    <div class="prose prose-lg max-w-none prose-p:text-gray-600 prose-p:leading-relaxed prose-p:text-[16px] prose-p:mb-6 prose-h2:text-[24px] prose-h2:font-serif prose-h2:font-bold prose-h2:text-[#202736] prose-h2:mt-10 prose-h2:mb-6">
                        
                        <p>
                            For families holding significant wealth in both traditional and digital assets, an Investment Policy Statement (IPS) serves as the foundational document guiding all investment decisions. It defines your objectives, establishes risk parameters, sets allocation targets, and creates accountability frameworks for everyone involved in managing your wealth.
                        </p>

                        <p>
                            Without a formal investment policy, families often make reactive decisions driven by market sentiment rather than strategic objectives. This is particularly dangerous in the digital asset space, where volatility, FOMO, and rapidly evolving opportunities can lead to decisions that undermine long-term wealth preservation goals.
                        </p>

                        <!-- Quote/Callout -->
                        <div class="bg-[#f8fafc] border-l-4 border-[#1a3a6b] p-6 rounded-r-xl my-8">
                            <p class="text-[16px] text-gray-600 font-medium italic !mb-0">
                                "An investment policy isn't just a document—it's the governance framework that ensures your family's wealth strategy survives beyond any single investment decision, market cycle, or generational transition."
                            </p>
                        </div>

                        <h2>Why Most Investment Policies Become Paperwork</h2>

                        <p>
                            The uncomfortable truth is that most family office investment policies fail not because they're poorly written, but because they're never properly implemented. They sit in binders, referenced occasionally during quarterly reviews, but disconnected from the day-to-day decisions that actually shape portfolio outcomes.
                        </p>

                        <p>
                            An effective IPS for a crypto-forward family office needs to be a living document—one that acknowledges the unique realities of digital assets while maintaining the discipline that traditional wealth management demands. It must be specific enough to prevent emotional decision-making but flexible enough to capture opportunities in a rapidly evolving market.
                        </p>

                        <h2>A Three-Bucket Structure That Creates Clarity</h2>

                        <p>
                            We recommend organizing your family's investment policy around three distinct buckets: Preserve, Grow, and Explore. The Preserve bucket holds stable, liquid assets designed to maintain purchasing power and fund lifestyle needs—typically including cash, treasuries, and stablecoins. The Grow bucket contains core holdings with proven track records—blue-chip stocks, real estate, Bitcoin, and Ethereum. The Explore bucket is where calculated risks are taken—emerging tokens, DeFi protocols, venture investments, and speculative positions.
                        </p>

                        <p>
                            Each bucket should have clearly defined allocation targets, rebalancing triggers, and risk parameters. The key insight is that your IPS should specify not just what percentage goes into each bucket, but the conditions under which those percentages should change.
                        </p>

                        <h2>Drawdown Triggers That Take Emotion Out of Crisis Decisions</h2>

                        <p>
                            One of the most valuable components of a crypto-inclusive IPS is a clearly defined drawdown management plan. Pre-established triggers remove the emotional paralysis that often accompanies significant market movements. For example, if your Explore bucket drops 30%, the IPS might specify an automatic rebalance from the Preserve bucket rather than a panic-driven total liquidation.
                        </p>

                        <p>
                            These triggers should be calibrated to your family's specific risk tolerance and liquidity needs. A family with significant ongoing expenses needs tighter drawdown triggers than a family with minimal lifestyle requirements. The IPS should document these calculations transparently so that all stakeholders understand the reasoning.
                        </p>

                        <h2>Liquidity Constraints That Prevent Cash Crunches</h2>

                        <p>
                            Digital assets introduce unique liquidity considerations that traditional IPS frameworks don't address. Staked assets may have unbonding periods. DeFi positions may carry impermanent loss risk. Certain tokens may have limited exchange listings or shallow order books that make large sales impractical without significant price impact.
                        </p>

                        <p>
                            Your IPS should establish minimum liquidity requirements—always maintaining a specified number of months of lifestyle expenses in immediately accessible funds. It should also categorize each position by its liquidity profile: instant (exchange-held majors), short-term (can be liquidated within 48 hours), medium-term (requires unbonding or lock-up periods), and illiquid (venture investments, locked tokens).
                        </p>

                        <h2>Why Monitoring is Where Most Policies Fall Apart</h2>

                        <p>
                            A policy without monitoring is just words on paper. The IPS should specify exactly how performance is tracked, how often reviews occur, and what metrics trigger an emergency review outside the normal schedule. For crypto-inclusive portfolios, monthly reviews are a minimum given the pace of market changes.
                        </p>

                        <p>
                            Reports should include total portfolio value, allocation drift from targets, drawdown levels relative to high-water marks, tax implications of potential rebalancing trades, and upcoming liquidity events (staking unlocks, vesting schedules, etc.). Dashboard-style reporting that provides real-time visibility increases the likelihood that the IPS actually drives behavior.
                        </p>

                        <h2>When the Framework Proves its Worth</h2>

                        <p>
                            The true value of a well-crafted investment policy reveals itself during periods of market stress. When Bitcoin drops 40% in a week, when a DeFi protocol gets exploited, or when regulatory announcements create uncertainty—these are the moments when having pre-established rules prevents the emotional decisions that destroy wealth. Families with clear, agreed-upon policies don't panic. They execute their plan. And over multiple market cycles, that discipline is the single greatest determinant of long-term wealth preservation and growth.
                        </p>

                    </div>

                    <!-- Share -->
                    <div class="mt-12 pt-8 border-t border-gray-100 flex items-center justify-between">
                        <span class="text-[14px] font-bold text-[#202736]">Share this article</span>
                        <div class="flex gap-3">
                            <a href="#" class="w-10 h-10 rounded-full bg-[#f8fafc] border border-gray-100 flex items-center justify-center text-[#202736] hover:bg-[#202736] hover:text-white transition-colors shadow-sm">
                                <i class="fa-brands fa-facebook-f text-[14px]"></i>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-[#f8fafc] border border-gray-100 flex items-center justify-center text-[#202736] hover:bg-[#202736] hover:text-white transition-colors shadow-sm">
                                <i class="fa-brands fa-x-twitter text-[14px]"></i>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-[#f8fafc] border border-gray-100 flex items-center justify-center text-[#202736] hover:bg-[#202736] hover:text-white transition-colors shadow-sm">
                                <i class="fa-brands fa-linkedin-in text-[14px]"></i>
                            </a>
                        </div>
                    </div>

                </article>

                <!-- RELATED POSTS -->
                <div class="mt-16">
                    <h3 class="text-[24px] font-serif font-bold text-[#202736] mb-8 text-center">Related Posts</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        
                        <a href="{{ route('blog-wills-trusts-digital-assets') }}" class="group bg-white rounded-xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-shadow block">
                            <div class="h-[150px] overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Related" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-5">
                                <span class="text-[10px] font-bold text-[#a68c5b] uppercase tracking-wider mb-2 block">Estate Planning</span>
                                <h4 class="text-[14px] font-bold text-[#202736] leading-snug group-hover:text-[#a68c5b] transition-colors">
                                    Wills, Trusts and Digital Assets
                                </h4>
                            </div>
                        </a>

                        <a href="{{ route('blog-probate-letters-testamentary') }}" class="group bg-white rounded-xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-shadow block">
                            <div class="h-[150px] overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1628624747186-a941c476b7ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Related" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-5">
                                <span class="text-[10px] font-bold text-[#a68c5b] uppercase tracking-wider mb-2 block">Legal</span>
                                <h4 class="text-[14px] font-bold text-[#202736] leading-snug group-hover:text-[#a68c5b] transition-colors">
                                    Navigating Probate and Letters Testamentary
                                </h4>
                            </div>
                        </a>

                        <a href="{{ route('blog') }}" class="group bg-white rounded-xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-shadow block">
                            <div class="h-[150px] overflow-hidden">
                                <img src="{{ asset('front-img/crypto-investment-wealth-digital-assets-12.jpg') }}" alt="Related" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-5">
                                <span class="text-[10px] font-bold text-[#a68c5b] uppercase tracking-wider mb-2 block">Wealth</span>
                                <h4 class="text-[14px] font-bold text-[#202736] leading-snug group-hover:text-[#a68c5b] transition-colors">
                                    Estate Planning for Digital Professionals
                                </h4>
                            </div>
                        </a>

                    </div>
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

                <!-- Get Started -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h4 class="text-[16px] font-bold text-[#202736] mb-4">Get Started</h4>
                    <div class="rounded-xl overflow-hidden shadow-sm group">
                        <div class="h-[120px] overflow-hidden">
                            <img src="{{ asset('front-img/Digital-Ascension-Group-Mountain.jpg') }}" alt="Get Started" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        </div>
                        <div class="bg-[#202736] p-5 text-white">
                            <p class="text-[11px] text-gray-400 font-bold uppercase tracking-widest mb-1">Start Now</p>
                            <h4 class="text-[16px] font-bold mb-4">Ready to take the next step?</h4>
                            <a href="{{ route('get-consultation') }}" class="inline-flex items-center gap-2 text-[13px] font-bold text-[#a68c5b] hover:text-white transition-colors">
                                Book a Call <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Posts -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h4 class="text-[16px] font-bold text-[#202736] mb-4">Recent Posts</h4>
                    <ul class="space-y-4">
                        <li>
                            <a href="{{ route('blog-wills-trusts-digital-assets') }}" class="text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors leading-relaxed block">
                                Will Contests and Digital Assets: Protecting Your Crypto Inheritance
                            </a>
                        </li>
                        <li class="border-t border-gray-100 pt-4">
                            <a href="{{ route('blog-family-office-investment-policy') }}" class="text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors leading-relaxed block">
                                How to Create a Family Office Investment Policy
                            </a>
                        </li>
                        <li class="border-t border-gray-100 pt-4">
                            <a href="{{ route('blog-probate-letters-testamentary') }}" class="text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors leading-relaxed block">
                                How Crypto Holders Should Navigate Probate
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Social Links -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h4 class="text-[16px] font-bold text-[#202736] mb-4">Social Links</h4>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 rounded-full bg-[#f8fafc] border border-gray-100 flex items-center justify-center text-[#202736] hover:bg-[#202736] hover:text-white transition-colors shadow-sm">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-[#f8fafc] border border-gray-100 flex items-center justify-center text-[#202736] hover:bg-[#202736] hover:text-white transition-colors shadow-sm">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-[#f8fafc] border border-gray-100 flex items-center justify-center text-[#202736] hover:bg-[#202736] hover:text-white transition-colors shadow-sm">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

            </aside>

        </div>
    </div>
</section>

@endsection

