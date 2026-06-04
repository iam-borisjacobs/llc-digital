<x-app-layout>
<div class="bg-[#0f172a] min-h-screen pt-12 pb-24 flex justify-center px-4">
    <div class="w-full max-w-3xl">
        <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-300 bg-slate-800 hover:bg-slate-700 px-4 py-2 rounded-lg transition-colors mb-8">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Dashboard
        </a>

        <div class="bg-[#151c2c] border border-slate-800 rounded-xl p-8 sm:p-12 shadow-xl">
            <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">DIGITAL ASCENSION GROUP</p>
            <h1 class="text-3xl font-bold text-white tracking-tight mb-2">Master Client Agreement and Terms of Use</h1>
            <p class="text-sm text-gray-400 mb-10">Effective date: April 7, 2026</p>

            <div class="space-y-8 text-sm text-gray-300 leading-relaxed">
                <section>
                    <h2 class="text-lg font-bold text-white mb-3">1. Scope of Services</h2>
                    <p>DAG provides access to a platform through which Clients may obtain various services, including but not limited to business formation, document preparation, LLC protection services, EIN facilitation, and access to third-party banking and digital asset trading services. Services may be modified, expanded, or discontinued at any time.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">2. Strong Disclaimer – No Professional Services</h2>
                    <p class="mb-3">DAG is not a law firm, accounting firm, investment advisor, broker-dealer, or fiduciary.</p>
                    <p class="mb-3">DAG does not provide:</p>
                    <ul class="list-disc pl-5 space-y-1 mb-4 text-gray-400">
                        <li>Legal advice</li>
                        <li>Tax advice</li>
                        <li>Investment advice</li>
                        <li>Corporate governance oversight</li>
                        <li>Fiduciary services</li>
                    </ul>
                    <p class="mb-3">Nothing provided through the Services, including but not limited to documents, templates, communications, or platform features, shall be deemed to constitute legal advice, tax advice, investment advice, corporate governance oversight, or fiduciary services.</p>
                    <p>All Services are administrative, technological, and informational in nature. You are solely responsible for obtaining independent professional advice from qualified legal, tax, and financial advisors.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">3. Cryptocurrency Risk Disclosure</h2>
                    <p class="mb-3">You acknowledge that cryptocurrency and digital asset trading is highly speculative and involves significant risk, including the potential loss of your entire investment.</p>
                    <p class="mb-3">You expressly agree that:</p>
                    <ul class="list-disc pl-5 space-y-1 mb-4 text-gray-400">
                        <li>You are engaging in digital asset activities at your own risk</li>
                        <li>DAG does not provide investment recommendations or advice</li>
                        <li>DAG is not responsible for any trading decisions, losses, or outcomes</li>
                    </ul>
                    <p>By using the Services, you knowingly and voluntarily assume all risks associated with digital asset ownership, custody, and trading.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">4. Limitation of Liability</h2>
                    <p>To the maximum extent permitted by law, DAG's total liability shall not exceed the total fees paid by you in the twelve (12) months preceding the claim. DAG shall not be liable for indirect, incidental, or consequential damages.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">5. Arbitration and Class Action Waiver</h2>
                    <p>All disputes shall be resolved through binding arbitration. You waive any right to participate in class actions or collective proceedings.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">6. Acceptance</h2>
                    <p>By using the platform, you acknowledge and agree to these terms.</p>
                </section>
                
                <div class="pt-6 border-t border-slate-800">
                    <a href="{{ route('dashboard') }}" class="text-[#0088cc] hover:text-[#0099e6] font-medium transition-colors text-sm">Back to home</a>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>

