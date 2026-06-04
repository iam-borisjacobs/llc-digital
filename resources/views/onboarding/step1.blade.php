@extends('onboarding.layout')

@section('content')



<!-- Form Card -->
<div class="bg-[#151c2c] border border-slate-800 rounded-2xl p-8 shadow-lg relative pb-24">
    <h2 class="text-xl font-bold text-white mb-8">Investor or Authorized Representative</h2>

    <form method="POST" action="{{ route('onboarding.step', 1) }}" id="step1-form">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- First Name -->
            <div>
                <label for="first_name" class="block text-xs font-semibold text-gray-300 mb-2">First Name <span class="text-red-500">*</span></label>
                <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $stepData['first_name'] ?? '') }}" required
                       class="w-full bg-[#0b101a] border border-slate-700 text-white rounded-md px-4 py-2.5 focus:ring-[#0088cc] focus:border-[#0088cc] text-sm transition-colors">
                @error('first_name') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Middle Name -->
            <div>
                <label for="middle_name" class="block text-xs font-semibold text-gray-300 mb-2">Middle Name</label>
                <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name', $stepData['middle_name'] ?? '') }}"
                       class="w-full bg-[#0b101a] border border-slate-700 text-white rounded-md px-4 py-2.5 focus:ring-[#0088cc] focus:border-[#0088cc] text-sm transition-colors">
            </div>

            <!-- Last Name -->
            <div>
                <label for="last_name" class="block text-xs font-semibold text-gray-300 mb-2">Last Name <span class="text-red-500">*</span></label>
                <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $stepData['last_name'] ?? '') }}" required
                       class="w-full bg-[#0b101a] border border-slate-700 text-white rounded-md px-4 py-2.5 focus:ring-[#0088cc] focus:border-[#0088cc] text-sm transition-colors">
                @error('last_name') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Suffix -->
            <div>
                <label for="suffix" class="block text-xs font-semibold text-gray-300 mb-2">Suffix</label>
                <select id="suffix" name="suffix" class="w-full bg-[#0b101a] border border-slate-700 text-white rounded-md px-4 py-2.5 focus:ring-[#0088cc] focus:border-[#0088cc] text-sm transition-colors appearance-none">
                    <option value="">Select...</option>
                    <option value="Jr." {{ old('suffix', $stepData['suffix'] ?? '') == 'Jr.' ? 'selected' : '' }}>Jr.</option>
                    <option value="Sr." {{ old('suffix', $stepData['suffix'] ?? '') == 'Sr.' ? 'selected' : '' }}>Sr.</option>
                    <option value="II" {{ old('suffix', $stepData['suffix'] ?? '') == 'II' ? 'selected' : '' }}>II</option>
                    <option value="III" {{ old('suffix', $stepData['suffix'] ?? '') == 'III' ? 'selected' : '' }}>III</option>
                </select>
            </div>

            <!-- Date of Birth -->
            <div class="md:col-span-2">
                <label for="dob" class="block text-xs font-semibold text-gray-300 mb-2">Date of Birth <span class="text-red-500">*</span></label>
                <input type="date" id="dob" name="dob" value="{{ old('dob', $stepData['dob'] ?? '') }}" required
                       class="w-full md:w-1/2 bg-[#0b101a] border border-slate-700 text-white rounded-md px-4 py-2.5 focus:ring-[#0088cc] focus:border-[#0088cc] text-sm transition-colors [color-scheme:dark]">
                @error('dob') <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Footer Buttons -->
        <div class="absolute bottom-0 left-0 w-full p-6 border-t border-slate-800 flex justify-between items-center bg-[#151c2c] rounded-b-2xl mt-8">
            <a href="{{ route('dashboard') }}" class="px-8 py-2.5 bg-slate-700 hover:bg-slate-600 text-white text-sm font-semibold rounded-md transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-10 py-2.5 bg-[#0088cc] hover:bg-[#0099e6] text-white text-sm font-semibold rounded-md transition-colors shadow-lg shadow-blue-900/20">
                Next
            </button>
        </div>
    </form>
</div>

@endsection
