@extends('layouts.frontend')

@section('content')

<!-- FAQ PAGE HERO -->
<section class="bg-[#f8fafc] pt-24 pb-12 border-b border-gray-100">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-[36px] sm:text-[48px] font-serif font-bold text-[#202736] leading-tight mb-4">
            Frequently Asked Questions
        </h1>
        <div class="h-[3px] w-16 bg-[#a68c5b] mx-auto"></div>
    </div>
</section>

<!-- FAQ CONTENT -->
<section class="py-16 bg-white">
    <div class="max-w-[1350px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
            
            <!-- SIDEBAR (Col span 4) -->
            <aside class="lg:col-span-4 space-y-8 lg:sticky lg:top-24">
                
                <!-- Search -->
                <div class="bg-[#f8fafc] rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h4 class="text-[16px] font-bold text-[#202736] mb-4">Search</h4>
                    <div class="relative">
                        <input type="text" placeholder="Search for something..." class="w-full h-[45px] pl-4 pr-12 rounded-lg bg-white border border-gray-200 text-[14px] text-gray-700 focus:outline-none focus:border-[#a68c5b] focus:ring-1 focus:ring-[#a68c5b] transition-colors">
                        <button class="absolute right-0 top-0 h-full px-4 text-gray-400 hover:text-[#a68c5b] transition-colors">
                            <i class="fa-solid fa-search"></i>
                        </button>
                    </div>
                </div>

                <!-- Get Started -->
                <div class="bg-[#f8fafc] rounded-2xl p-6 border border-gray-100 shadow-sm">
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
                <div class="bg-[#f8fafc] rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h4 class="text-[16px] font-bold text-[#202736] mb-4">Recent Posts</h4>
                    <ul class="space-y-4">
                        <li>
                            <a href="{{ route('blog-wills-trusts-digital-assets') }}" class="text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors leading-relaxed block">
                                Will Contests and Digital Assets: Protecting Your Crypto Inheritance
                            </a>
                        </li>
                        <li class="border-t border-gray-200 pt-4">
                            <a href="{{ route('blog-family-office-investment-policy') }}" class="text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors leading-relaxed block">
                                How to Create a Family Office Investment Policy
                            </a>
                        </li>
                        <li class="border-t border-gray-200 pt-4">
                            <a href="{{ route('blog-probate-letters-testamentary') }}" class="text-[14px] text-gray-600 font-medium hover:text-[#a68c5b] transition-colors leading-relaxed block">
                                How Crypto Holders Should Navigate Probate and Letters Testamentary
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Social Links -->
                <div class="bg-[#f8fafc] rounded-2xl p-6 border border-gray-100 shadow-sm">
                    <h4 class="text-[16px] font-bold text-[#202736] mb-4">Social Links</h4>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-[#202736] hover:bg-[#202736] hover:text-white hover:border-[#202736] transition-colors shadow-sm">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-[#202736] hover:bg-[#202736] hover:text-white hover:border-[#202736] transition-colors shadow-sm">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-[#202736] hover:bg-[#202736] hover:text-white hover:border-[#202736] transition-colors shadow-sm">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

            </aside>

            <!-- MAIN FAQ CONTENT (Col span 8) -->
            <div class="lg:col-span-8 space-y-12">

                <!-- CATEGORY 1 -->
                <div x-data="{ active: null }">
                    <h2 class="text-[24px] font-serif font-bold text-[#202736] pb-4 mb-6 border-b-2 border-gray-100">
                        Digital Family Office FAQ
                    </h2>

                    <div class="space-y-3">
                        <!-- Q1 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 1 }">
                            <button @click="active = active === 1 ? null : 1" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">Who can benefit from Digital Ascension Group's services?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 1 }"></i>
                            </button>
                            <div x-show="active === 1" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    Our services are designed for high-net-worth individuals and families who hold significant digital asset portfolios. Whether you're an early crypto adopter, a tech entrepreneur, or a family office looking to integrate digital assets into your existing wealth structure, our team provides tailored solutions to meet your unique needs.
                                </div>
                            </div>
                        </div>

                        <!-- Q2 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 2 }">
                            <button @click="active = active === 2 ? null : 2" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">How can I be proactive if I believe a Digital Asset Liquidity Event will happen to me in the future?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 2 }"></i>
                            </button>
                            <div x-show="active === 2" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    We recommend scheduling a consultation as early as possible. Our team can help you establish the proper entity structures, custody solutions, and estate planning frameworks before a liquidity event occurs. Proactive planning allows you to minimize tax exposure, protect assets, and ensure a smooth transition when gains are realized.
                                </div>
                            </div>
                        </div>

                        <!-- Q3 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 3 }">
                            <button @click="active = active === 3 ? null : 3" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">What Separates Digital Ascension Group from other options?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 3 }"></i>
                            </button>
                            <div x-show="active === 3" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    Unlike traditional family offices, we specialize exclusively in the intersection of digital assets and traditional wealth management. Our team understands blockchain technology, DeFi protocols, and crypto custody at a technical level, while also bringing decades of experience in traditional financial planning, entity formation, and estate structuring.
                                </div>
                            </div>
                        </div>

                        <!-- Q4 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 4 }">
                            <button @click="active = active === 4 ? null : 4" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">What should a Digital Family Office include?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 4 }"></i>
                            </button>
                            <div x-show="active === 4" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    A comprehensive digital family office should include: secure digital asset custody, portfolio management across both traditional and digital assets, entity structuring (LLCs, trusts), tax planning and optimization, estate and succession planning, lifestyle concierge services, and ongoing advisory relationships with specialized professionals.
                                </div>
                            </div>
                        </div>

                        <!-- Q5 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 5 }">
                            <button @click="active = active === 5 ? null : 5" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">Why should I build a Digital Family Office?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 5 }"></i>
                            </button>
                            <div x-show="active === 5" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    As digital assets grow in value and complexity, managing them alongside traditional wealth requires specialized expertise. A digital family office ensures your entire financial picture—crypto holdings, real estate, investments, business interests—is coordinated under a single strategic framework designed for protection, growth, and generational transfer.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CATEGORY 2 -->
                <div x-data="{ active: null }">
                    <h2 class="text-[24px] font-serif font-bold text-[#202736] pb-4 mb-6 border-b-2 border-gray-100">
                        Digital Asset Holding Company FAQs
                    </h2>

                    <div class="space-y-3">
                        <!-- Q6 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 1 }">
                            <button @click="active = active === 1 ? null : 1" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">What are the benefits of transferring Digital Assets to a LLC before price appreciation?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 1 }"></i>
                            </button>
                            <div x-show="active === 1" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    Transferring digital assets into an LLC before significant price appreciation allows you to potentially benefit from asset protection, streamlined estate planning, and more favorable tax treatment. The LLC structure can provide a legal layer of separation between your personal holdings and your digital assets, while also facilitating cleaner transfers to heirs or trusts.
                                </div>
                            </div>
                        </div>

                        <!-- Q7 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 2 }">
                            <button @click="active = active === 2 ? null : 2" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">Is it my understanding that transferring the crypto into the LLC triggers a taxable event?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 2 }"></i>
                            </button>
                            <div x-show="active === 2" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    Generally, transferring assets to a single-member LLC that is treated as a disregarded entity for tax purposes does not trigger a taxable event. However, multi-member LLCs and specific state regulations may create different tax implications. We strongly recommend consulting with a qualified tax professional to evaluate your specific situation before making any transfers.
                                </div>
                            </div>
                        </div>

                        <!-- Q8 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 3 }">
                            <button @click="active = active === 3 ? null : 3" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">I am contemplating forming an LLC for my crypto. Do I need a specific dollar amount to begin?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 3 }"></i>
                            </button>
                            <div x-show="active === 3" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    There is no minimum dollar amount required to form an LLC for your crypto holdings. However, the costs of formation, registered agent services, and ongoing compliance should be weighed against the benefits. Generally, individuals with portfolios of $50,000 or more in digital assets find that the protection and structural benefits justify the investment in proper entity formation.
                                </div>
                            </div>
                        </div>

                        <!-- Q9 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 4 }">
                            <button @click="active = active === 4 ? null : 4" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">Why it is better to transfer my digital assets to my LLC than personally holding the assets?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 4 }"></i>
                            </button>
                            <div x-show="active === 4" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    An LLC provides several key advantages: liability protection separating personal assets from digital holdings, potential tax benefits through proper structuring, easier estate planning and wealth transfer, enhanced privacy in some jurisdictions, and a professional framework for managing multiple wallets, exchanges, and DeFi positions.
                                </div>
                            </div>
                        </div>

                        <!-- Q10 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 5 }">
                            <button @click="active = active === 5 ? null : 5" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">How do I get a Letter of Good Standing?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 5 }"></i>
                            </button>
                            <div x-show="active === 5" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    A Letter (or Certificate) of Good Standing is obtained from the Secretary of State's office in the state where your LLC is registered. It confirms your entity is properly filed and current on all required filings and fees. Most states offer online ordering through their Secretary of State website, with processing times typically ranging from same-day to two weeks.
                                </div>
                            </div>
                        </div>

                        <!-- Q11 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 6 }">
                            <button @click="active = active === 6 ? null : 6" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">What is the Articles of Incorporation, haven't seen anything called that?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 6 }"></i>
                            </button>
                            <div x-show="active === 6" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    Articles of Incorporation are the formation documents filed with the state to create a corporation. For LLCs, the equivalent document is called "Articles of Organization." The terminology can vary by state—some states use "Certificate of Formation" or "Certificate of Organization." All serve the same fundamental purpose of legally establishing your entity with the state.
                                </div>
                            </div>
                        </div>

                        <!-- Q12 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 7 }">
                            <button @click="active = active === 7 ? null : 7" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">Once I complete my Operating Agreement, who will need it outside of myself and my brokerage?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 7 }"></i>
                            </button>
                            <div x-show="active === 7" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    Your Operating Agreement may be requested by banks when opening business accounts, exchanges and custodians for institutional accounts, attorneys during legal proceedings, tax professionals for annual filings, potential investors or partners during due diligence, and insurance companies when obtaining business policies. Keep multiple certified copies in secure locations.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CATEGORY 3 -->
                <div x-data="{ active: null }">
                    <h2 class="text-[24px] font-serif font-bold text-[#202736] pb-4 mb-6 border-b-2 border-gray-100">
                        Digital Asset Custody FAQs
                    </h2>

                    <div class="space-y-3">
                        <!-- Q13 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 1 }">
                            <button @click="active = active === 1 ? null : 1" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">What are the risks without crypto custody?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 1 }"></i>
                            </button>
                            <div x-show="active === 1" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    Without proper custody solutions, your digital assets face risks including loss of private keys (which means permanent loss of assets), exchange hacks and failures, phishing attacks, SIM swap fraud, physical theft, and lack of insurance coverage. Self-custody without proper security protocols has led to billions in lost crypto assets globally.
                                </div>
                            </div>
                        </div>

                        <!-- Q14 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 2 }">
                            <button @click="active = active === 2 ? null : 2" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">Is crypto custody only for institutions?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 2 }"></i>
                            </button>
                            <div x-show="active === 2" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    No. While institutional-grade custody originated in the financial services industry, these solutions are now available to individual investors and families. Digital Ascension Group provides custody solutions tailored for high-net-worth individuals who want institutional-level security without the complexity typically associated with enterprise custody platforms.
                                </div>
                            </div>
                        </div>

                        <!-- Q15 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 3 }">
                            <button @click="active = active === 3 ? null : 3" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">What is digital asset custody?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 3 }"></i>
                            </button>
                            <div x-show="active === 3" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    Digital asset custody refers to the secure storage and management of private keys that control access to digital assets on the blockchain. It encompasses the technology, processes, and governance frameworks used to safeguard cryptocurrencies and other blockchain-based assets from theft, loss, or unauthorized access.
                                </div>
                            </div>
                        </div>

                        <!-- Q16 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 4 }">
                            <button @click="active = active === 4 ? null : 4" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">How do I access my crypto in custody?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 4 }"></i>
                            </button>
                            <div x-show="active === 4" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    With institutional custody, you access your assets through a secure client portal with multi-factor authentication. Depending on the custody arrangement, transactions may require multi-signature approval, biometric verification, or time-delayed releases as additional security measures. Your dedicated advisor can facilitate access and transactions on your behalf when needed.
                                </div>
                            </div>
                        </div>

                        <!-- Q17 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 5 }">
                            <button @click="active = active === 5 ? null : 5" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">Why is crypto custody important?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 5 }"></i>
                            </button>
                            <div x-show="active === 5" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    Crypto custody is critical because digital assets operate on a "not your keys, not your coins" principle. Without proper custody, there is no recourse for lost or stolen assets. Professional custody solutions provide insurance coverage, regulatory compliance, multi-signature security, disaster recovery, and the peace of mind that comes with enterprise-grade protection.
                                </div>
                            </div>
                        </div>

                        <!-- Q18 -->
                        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden transition-shadow hover:shadow-md" :class="{ 'ring-1 ring-[#a68c5b] border-[#a68c5b]': active === 6 }">
                            <button @click="active = active === 6 ? null : 6" class="w-full flex items-center justify-between p-5 text-left bg-white focus:outline-none">
                                <span class="text-[15px] font-bold text-[#202736] pr-4">Where is the safest place to store crypto?</span>
                                <i class="fa-solid fa-plus text-[#a68c5b] transition-transform duration-300" :class="{ 'rotate-45': active === 6 }"></i>
                            </button>
                            <div x-show="active === 6" x-collapse>
                                <div class="px-5 pb-5 text-[14px] text-gray-500 font-medium leading-relaxed">
                                    The safest approach combines cold storage (offline hardware wallets or air-gapped computers) with institutional custody solutions that offer multi-signature authorization, geographic distribution of key material, insurance coverage, and SOC 2 audited security practices. For significant holdings, a hybrid approach using personal hardware wallets for small amounts and institutional custody for the majority of assets is recommended.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection

