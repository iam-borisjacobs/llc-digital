<x-app-layout>
<div class="bg-[#0f172a] min-h-screen pt-10 pb-24 flex justify-center px-4">
    <div class="w-full max-w-3xl">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-gray-300 bg-slate-800 hover:bg-slate-700 px-4 py-2 rounded-lg transition-colors mb-8">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Dashboard
        </a>

        <div class="bg-[#151c2c] border border-slate-800 rounded-xl p-8 sm:p-12 shadow-xl">
            <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">DIGITAL ASCENSION GROUP</p>
            <h1 class="text-3xl font-bold text-white tracking-tight mb-2">Privacy Policy</h1>
            <p class="text-sm text-gray-400 mb-10">Effective date: April 7, 2026</p>

            <div class="text-sm text-gray-300 leading-relaxed space-y-1 mb-8">
                <p>{{ \App\Helpers\Branding::name() }} ("DAG," "we," "us," or "our") respects your privacy and is committed to protecting the personal information you share with us. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our website, platform, and related services (collectively, the "Services").</p>
            </div>

            <div class="space-y-8 text-sm text-gray-300 leading-relaxed">
                <section>
                    <h2 class="text-lg font-bold text-white mb-3">1. Information We Collect</h2>
                    <p class="mb-3">We collect information that you provide directly to us, such as when you create an account, complete a profile, request services, or communicate with us. This may include:</p>
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-400 mb-3">
                        <li>Identity information (name, date of birth, citizenship, government-issued ID)</li>
                        <li>Contact information (email address, phone number, mailing address)</li>
                        <li>Business information (entity name, formation details, ownership structure)</li>
                        <li>Financial information (payment details, banking information, transaction history)</li>
                        <li>Documents and records you upload to the platform</li>
                    </ul>
                    <p>We also automatically collect certain information when you use the Services, including device identifiers, IP address, browser type, pages visited, and usage activity through cookies and similar technologies.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">2. How We Use Your Information</h2>
                    <p class="mb-3">We use the information we collect to:</p>
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-400">
                        <li>Provide, operate, and maintain the Services</li>
                        <li>Process transactions and facilitate business formation, banking, and related services</li>
                        <li>Verify your identity and comply with KYC, AML, and other legal requirements</li>
                        <li>Communicate with you about your account, requests, and service updates</li>
                        <li>Improve, personalize, and develop the Services</li>
                        <li>Detect, investigate, and prevent fraudulent or unauthorized activity</li>
                        <li>Comply with applicable laws and legal obligations</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">3. How We Share Your Information</h2>
                    <p class="mb-3">We do not sell your personal information. We may share your information with:</p>
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-400">
                        <li>Service providers and third-party vendors who perform services on our behalf (including payment processors, banking partners, identity verification providers, and document signing services)</li>
                        <li>Government agencies and regulators, where required by law or to facilitate business formation and compliance</li>
                        <li>Professional advisors, such as legal counsel and auditors</li>
                        <li>Other parties in connection with a corporate transaction, such as a merger, acquisition, or sale of assets</li>
                        <li>Other parties when you direct us to share your information or consent to such sharing</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">4. Data Security</h2>
                    <p>We implement reasonable administrative, technical, and physical safeguards designed to protect your information. However, no method of transmission over the Internet or electronic storage is completely secure, and we cannot guarantee absolute security.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">5. Data Retention</h2>
                    <p>We retain your personal information for as long as necessary to provide the Services, comply with our legal obligations, resolve disputes, and enforce our agreements. Retention periods may vary depending on the nature of the information and applicable legal requirements.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">6. Your Rights and Choices</h2>
                    <p>Depending on your jurisdiction, you may have certain rights regarding your personal information, including the right to access, correct, delete, or restrict the processing of your information. You may also have the right to object to certain processing or to withdraw your consent. To exercise these rights, please contact us using the information below.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">7. Cookies and Tracking Technologies</h2>
                    <p>We use cookies and similar tracking technologies to operate and improve the Services, remember your preferences, and analyze usage. You can control cookies through your browser settings, but disabling them may affect certain features of the Services.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">8. Children's Privacy</h2>
                    <p>The Services are not directed to children under the age of 18, and we do not knowingly collect personal information from children. If you believe we have collected information from a child, please contact us so we can take appropriate action.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">9. International Users</h2>
                    <p>The Services are operated in the United States. If you access the Services from outside the United States, you understand that your information may be transferred to, stored, and processed in the United States, where data protection laws may differ from those in your jurisdiction.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">10. Changes to This Privacy Policy</h2>
                    <p>We may update this Privacy Policy from time to time. When we make material changes, we will notify you by posting the updated policy on our platform and updating the effective date above. Your continued use of the Services after such changes constitutes your acceptance of the updated policy.</p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-white mb-3">11. Contact Us</h2>
                    <p>If you have any questions about this Privacy Policy or our privacy practices, please contact us at <a href="mailto:support@digitalascensiongroup.com" class="text-[#0088cc] hover:underline">support@digitalascensiongroup.com</a>.</p>
                </section>

                <div class="pt-6 border-t border-slate-800">
                    <a href="{{ route('dashboard') }}" class="text-[#0088cc] hover:text-[#0099e6] font-medium transition-colors text-sm">Back to home</a>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>

