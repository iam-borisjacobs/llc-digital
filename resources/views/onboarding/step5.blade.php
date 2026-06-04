@extends('onboarding.layout')

@section('content')

<!-- What would you like to do? -->
<div class="bg-[#151c2c] border border-slate-800 rounded-2xl p-10 shadow-lg max-w-2xl mx-auto">

    <h2 class="text-2xl font-bold text-white mb-2">What would you like to do?</h2>
    <p class="text-sm text-gray-400 mb-8">Choose how you'd like to get started with DAG.</p>

    <form method="POST" action="{{ route('onboarding.step', 5) }}" id="step5-form">
        @csrf

        <div class="space-y-4 mb-10">
            <!-- Option: Start a New Business -->
            <label class="relative cursor-pointer group block">
                <input type="radio" name="business_type" value="new" class="peer sr-only" required {{ old('business_type', $stepData['business_type'] ?? '') == 'new' ? 'checked' : '' }}>
                <div class="flex items-center gap-5 bg-[#0d1117] border-2 border-slate-800 rounded-xl p-6 transition-all hover:border-slate-600 peer-checked:border-[#0088cc] peer-checked:bg-[#0088cc]/5">
                    <div class="w-10 h-10 bg-blue-900/20 rounded-lg flex items-center justify-center text-[#0088cc] shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white mb-1">Start a New Business</h3>
                        <p class="text-xs text-gray-400 leading-relaxed">Form a new LLC from scratch. We'll guide you through the agreement, payment, and business formation process.</p>
                    </div>
                </div>
            </label>

            <!-- Option: Import an Existing Business -->
            <label class="relative cursor-pointer group block">
                <input type="radio" name="business_type" value="import" class="peer sr-only" required {{ old('business_type', $stepData['business_type'] ?? '') == 'import' ? 'checked' : '' }}>
                <div class="flex items-center gap-5 bg-[#0d1117] border-2 border-slate-800 rounded-xl p-6 transition-all hover:border-slate-600 peer-checked:border-[#0088cc] peer-checked:bg-[#0088cc]/5">
                    <div class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center text-gray-400 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white mb-1">Import an Existing Business</h3>
                        <p class="text-xs text-gray-400 leading-relaxed">Already have an LLC? Import your existing business information and documents.</p>
                    </div>
                </div>
            </label>
        </div>

        @error('business_type')
            <div class="text-red-400 text-sm text-center mb-6">{{ $message }}</div>
        @enderror

        <!-- Action Buttons -->
        <div class="flex justify-between items-center">
            <a href="{{ route('onboarding.step', 4) }}" class="px-8 py-2.5 bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold rounded-lg transition-colors border border-slate-700">
                Back
            </a>
            <button type="submit" class="px-10 py-2.5 bg-[#0088cc] hover:bg-[#0099e6] text-white text-sm font-semibold rounded-lg transition-colors shadow-lg shadow-blue-900/20">
                Next
            </button>
        </div>
    </form>
</div>

@endsection
