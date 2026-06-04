@extends('onboarding.layout')

@section('content')

<!-- Form Card -->
<div class="bg-[#151c2c] border border-slate-800 rounded-2xl p-8 shadow-lg relative pb-24">
    <h2 class="text-xl font-bold text-white mb-2">Contact Information</h2>
    <p class="text-sm text-gray-400 mb-8">How should we reach you regarding your formation process?</p>

    <form method="POST" action="{{ route('onboarding.step', 2) }}" id="step2-form">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Email Address (Readonly) -->
            <div>
                <label for="email" class="block text-xs font-semibold text-gray-300 mb-2">Email Address</label>
                <input type="email" id="email" name="email" value="{{ auth()->user()->email }}" readonly
                       class="w-full bg-slate-800/50 border border-slate-700 text-gray-400 rounded-md px-4 py-2.5 text-sm cursor-not-allowed">
                <p class="text-[11px] text-gray-500 mt-1.5">Your email is tied to your account and cannot be changed here.</p>
            </div>

            <!-- Phone Number -->
            <div>
                <label for="phone" class="block text-xs font-semibold text-gray-300 mb-2">Phone Number <span class="text-red-500">*</span></label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', $stepData['phone'] ?? '') }}" required
                       placeholder="+1 (555) 000-0000"
                       class="w-full bg-[#0b101a] border border-slate-700 text-white rounded-md px-4 py-2.5 focus:ring-[#0088cc] focus:border-[#0088cc] text-sm transition-colors">
                @error('phone') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Footer Buttons -->
        <div class="absolute bottom-0 left-0 w-full p-6 border-t border-slate-800 flex justify-between items-center bg-[#151c2c] rounded-b-2xl mt-8">
            <a href="{{ route('onboarding.step', 1) }}" class="px-8 py-2.5 bg-slate-700 hover:bg-slate-600 text-white text-sm font-semibold rounded-md transition-colors">
                Back
            </a>
            <button type="submit" class="px-10 py-2.5 bg-[#0088cc] hover:bg-[#0099e6] text-white text-sm font-semibold rounded-md transition-colors shadow-lg shadow-blue-900/20">
                Next
            </button>
        </div>
    </form>
</div>

@endsection
