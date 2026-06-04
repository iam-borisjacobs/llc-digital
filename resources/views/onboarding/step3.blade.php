@extends('onboarding.layout')

@section('content')

<!-- Form Card -->
<div class="bg-[#151c2c] border border-slate-800 rounded-2xl p-8 shadow-lg relative pb-24">
    <h2 class="text-xl font-bold text-white mb-2">Personal Address</h2>
    <p class="text-sm text-gray-400 mb-8">Please provide your primary residential address for verification.</p>

    <form method="POST" action="{{ route('onboarding.step', 3) }}" id="step3-form">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Country -->
            <div>
                <label for="country" class="block text-xs font-semibold text-gray-300 mb-2">Country <span class="text-red-500">*</span></label>
                <select id="country" name="country" required
                        class="w-full bg-[#0b101a] border border-slate-700 text-white rounded-md px-4 py-2.5 focus:ring-[#0088cc] focus:border-[#0088cc] text-sm transition-colors appearance-none">
                    <option value="">Select Country</option>
                    <option value="US" {{ old('country', $stepData['country'] ?? '') == 'US' ? 'selected' : '' }}>United States</option>
                    <option value="CA" {{ old('country', $stepData['country'] ?? '') == 'CA' ? 'selected' : '' }}>Canada</option>
                    <option value="UK" {{ old('country', $stepData['country'] ?? '') == 'UK' ? 'selected' : '' }}>United Kingdom</option>
                    <option value="AU" {{ old('country', $stepData['country'] ?? '') == 'AU' ? 'selected' : '' }}>Australia</option>
                    <!-- Add more as needed -->
                </select>
                @error('country') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Address Line 1 -->
            <div>
                <label for="address" class="block text-xs font-semibold text-gray-300 mb-2">Street Address <span class="text-red-500">*</span></label>
                <input type="text" id="address" name="address" value="{{ old('address', $stepData['address'] ?? '') }}" required
                       placeholder="123 Main St"
                       class="w-full bg-[#0b101a] border border-slate-700 text-white rounded-md px-4 py-2.5 focus:ring-[#0088cc] focus:border-[#0088cc] text-sm transition-colors">
                @error('address') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- City -->
            <div>
                <label for="city" class="block text-xs font-semibold text-gray-300 mb-2">City <span class="text-red-500">*</span></label>
                <input type="text" id="city" name="city" value="{{ old('city', $stepData['city'] ?? '') }}" required
                       class="w-full bg-[#0b101a] border border-slate-700 text-white rounded-md px-4 py-2.5 focus:ring-[#0088cc] focus:border-[#0088cc] text-sm transition-colors">
                @error('city') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- State/Province -->
            <div>
                <label for="state" class="block text-xs font-semibold text-gray-300 mb-2">State / Province <span class="text-red-500">*</span></label>
                <input type="text" id="state" name="state" value="{{ old('state', $stepData['state'] ?? '') }}" required
                       class="w-full bg-[#0b101a] border border-slate-700 text-white rounded-md px-4 py-2.5 focus:ring-[#0088cc] focus:border-[#0088cc] text-sm transition-colors">
                @error('state') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- ZIP / Postal Code -->
            <div>
                <label for="zip" class="block text-xs font-semibold text-gray-300 mb-2">ZIP / Postal Code <span class="text-red-500">*</span></label>
                <input type="text" id="zip" name="zip" value="{{ old('zip', $stepData['zip'] ?? '') }}" required
                       class="w-full bg-[#0b101a] border border-slate-700 text-white rounded-md px-4 py-2.5 focus:ring-[#0088cc] focus:border-[#0088cc] text-sm transition-colors">
                @error('zip') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Footer Buttons -->
        <div class="absolute bottom-0 left-0 w-full p-6 border-t border-slate-800 flex justify-between items-center bg-[#151c2c] rounded-b-2xl mt-8">
            <a href="{{ route('onboarding.step', 2) }}" class="px-8 py-2.5 bg-slate-700 hover:bg-slate-600 text-white text-sm font-semibold rounded-md transition-colors">
                Back
            </a>
            <button type="submit" class="px-10 py-2.5 bg-[#0088cc] hover:bg-[#0099e6] text-white text-sm font-semibold rounded-md transition-colors shadow-lg shadow-blue-900/20">
                Next
            </button>
        </div>
    </form>
</div>

@endsection
