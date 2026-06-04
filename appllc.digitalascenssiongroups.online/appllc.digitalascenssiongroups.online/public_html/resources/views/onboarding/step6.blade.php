@extends('onboarding.layout')

@section('content')

<!-- Terms Card -->
<div class="bg-[#151c2c] border border-slate-800 rounded-2xl shadow-lg max-w-2xl mx-auto overflow-hidden">

    <!-- Card Header -->
    <div class="px-8 pt-8 pb-6 border-b border-slate-800">
        <p class="text-xs font-bold text-[#0088cc] uppercase tracking-widest mb-2">You're almost there</p>
        <p class="text-xs text-gray-500 mb-1">— just review and accept to continue.</p>
        <h2 class="text-2xl font-bold text-white">Client Agreement and Acknowledgment</h2>
    </div>

    <!-- Scrollable Terms Body -->
    <div class="px-8 py-6">
        <div class="bg-[#0d1117] border border-slate-800 rounded-xl p-6 h-72 overflow-y-auto text-sm text-gray-300 leading-relaxed space-y-5 mb-6 scroll-smooth" id="terms-scroll-box">

            <div>
                <h3 class="text-sm font-bold text-white mb-2">1. PAYMENT REQUIRED BEFORE SERVICES BEGIN</h3>
                <p class="text-gray-400">Services will only commence once payment is received and confirmed. No filing or related work will begin until payment is received and confirmed.</p>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white mb-2">2. CLIENT RESPONSIBILITY</h3>
                <p class="text-gray-400">I must accurately complete all business entity forms after payment. I am solely responsible for the accuracy and completeness of information provided.</p>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white mb-2">3. SCOPE OF SERVICES</h3>
                <p class="text-gray-400">DAG provides business formation, structuring, and consulting services. DAG is not a law or accounting firm and does not provide legal or tax advice unless otherwise agreed in writing.</p>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white mb-2">4. AUTHORIZATION TO PROCEED</h3>
                <p class="text-gray-400">Upon payment, I authorize DAG to proceed with LLC formation and related filings. I understand that processing times and outcomes depend on state agencies.</p>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white mb-2">5. NO GUARANTEE OF OUTCOME</h3>
                <p class="text-gray-400">DAG will exercise reasonable care and diligence but cannot guarantee approval, timing, or results of any filing, application, or business registration with any state or federal agency.</p>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white mb-2">6. REFUND POLICY</h3>
                <p class="text-gray-400">Fees are non-refundable once services have commenced. In the event DAG is unable to perform services, a full refund will be issued within 30 days.</p>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white mb-2">7. CRYPTOCURRENCY & DIGITAL ASSET RISK</h3>
                <p class="text-gray-400">Digital asset trading is highly speculative and involves significant risk, including the potential loss of your entire investment. DAG does not provide investment advice.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('onboarding.step', 6) }}" id="step6-form">
            @csrf

            <!-- Agreement Checkbox -->
            <div class="mb-8">
                <label class="flex items-start gap-3 cursor-pointer group" id="terms-label">
                    <div class="pt-0.5 shrink-0">
                        <input type="checkbox" name="agreed" id="agreed-checkbox" value="1" required {{ old('agreed', $stepData['agreed'] ?? '') ? 'checked' : '' }}
                               class="w-4 h-4 rounded bg-slate-800 border-slate-600 text-[#0088cc] focus:ring-[#0088cc] focus:ring-offset-slate-900 transition-colors">
                    </div>
                    <span class="text-sm text-gray-300 group-hover:text-white transition-colors leading-snug">
                        I have read, understand, and agree to the <a href="{{ route('terms') }}" target="_blank" class="text-[#0088cc] hover:underline">{{ \App\Helpers\Branding::name() }} Client Agreement and Acknowledgment</a>. I understand that payment is required before my LLC application will be processed, and that I am responsible for accurately completing the LLC business entity form after payment.
                    </span>
                </label>
                @error('agreed')
                    <p class="text-red-400 text-xs mt-2 ml-7">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Button -->
            <button type="submit" id="continue-btn"
                class="w-full py-3 bg-[#0088cc] hover:bg-[#0099e6] text-white text-sm font-bold rounded-lg transition-colors shadow-lg shadow-blue-900/20">
                Continue to Payment
            </button>
        </form>
    </div>
</div>

<!-- Back link below card -->
<div class="text-center mt-4">
    <a href="{{ route('onboarding.step', 5) }}" class="text-xs text-gray-500 hover:text-gray-300 transition-colors">
        ← Go back
    </a>
</div>

@endsection
