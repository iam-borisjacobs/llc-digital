@extends('onboarding.layout')

@section('content')

@php
    $s1 = $onboardingData['step1'] ?? [];
    $s2 = $onboardingData['step2'] ?? [];
    $s3 = $onboardingData['step3'] ?? [];
@endphp

<!-- Review Card -->
<div class="bg-[#151c2c] border border-slate-800 rounded-2xl p-8 shadow-lg">

    <div class="mb-8">
        <h2 class="text-lg font-bold text-white mb-1">Review Your Information</h2>
        <p class="text-sm text-gray-400">Please confirm all details are correct before continuing. You can go back to edit any section.</p>
    </div>

    <!-- Personal Info Section -->
    <div class="mb-6 bg-[#0d1117] border border-slate-800 rounded-xl p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xs font-bold text-[#0088cc] uppercase tracking-widest">Personal Information</h3>
            <a href="{{ route('onboarding.step', 1) }}" class="text-xs text-gray-500 hover:text-[#0088cc] transition-colors flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
            </a>
        </div>
        <div class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
            <div>
                <p class="text-xs text-gray-500 mb-0.5">First Name</p>
                <p class="text-white font-medium">{{ $s1['first_name'] ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-0.5">Middle Name</p>
                <p class="text-white font-medium">{{ $s1['middle_name'] ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-0.5">Last Name</p>
                <p class="text-white font-medium">{{ $s1['last_name'] ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-0.5">Date of Birth</p>
                <p class="text-white font-medium">{{ $s1['dob'] ? \Carbon\Carbon::parse($s1['dob'])->format('M d, Y') : '—' }}</p>
            </div>
            @if(!empty($s1['suffix']))
            <div>
                <p class="text-xs text-gray-500 mb-0.5">Suffix</p>
                <p class="text-white font-medium">{{ $s1['suffix'] }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Contact Section -->
    <div class="mb-6 bg-[#0d1117] border border-slate-800 rounded-xl p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xs font-bold text-[#0088cc] uppercase tracking-widest">Contact Information</h3>
            <a href="{{ route('onboarding.step', 2) }}" class="text-xs text-gray-500 hover:text-[#0088cc] transition-colors flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
            </a>
        </div>
        <div class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
            <div>
                <p class="text-xs text-gray-500 mb-0.5">Email</p>
                <p class="text-white font-medium">{{ $s2['email'] ?? auth()->user()->email }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-0.5">Phone</p>
                <p class="text-white font-medium">{{ $s2['phone'] ?? '—' }}</p>
            </div>
        </div>
    </div>

    <!-- Address Section -->
    <div class="mb-8 bg-[#0d1117] border border-slate-800 rounded-xl p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xs font-bold text-[#0088cc] uppercase tracking-widest">Personal Address</h3>
            <a href="{{ route('onboarding.step', 3) }}" class="text-xs text-gray-500 hover:text-[#0088cc] transition-colors flex items-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit
            </a>
        </div>
        <div class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
            <div class="col-span-2">
                <p class="text-xs text-gray-500 mb-0.5">Street Address</p>
                <p class="text-white font-medium">{{ $s3['address'] ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-0.5">City</p>
                <p class="text-white font-medium">{{ $s3['city'] ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-0.5">State / Province</p>
                <p class="text-white font-medium">{{ $s3['state'] ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-0.5">ZIP / Postal Code</p>
                <p class="text-white font-medium">{{ $s3['zip'] ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-0.5">Country</p>
                <p class="text-white font-medium">{{ $s3['country'] ?? '—' }}</p>
            </div>
        </div>
    </div>

    <!-- Confirm & Continue -->
    <form method="POST" action="{{ route('onboarding.step', 4) }}">
        @csrf
        <div class="flex justify-between items-center">
            <a href="{{ route('onboarding.step', 3) }}" class="px-8 py-2.5 bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold rounded-lg transition-colors border border-slate-700">
                Back
            </a>
            <button type="submit" class="px-10 py-2.5 bg-[#0088cc] hover:bg-[#0099e6] text-white text-sm font-semibold rounded-lg transition-colors shadow-lg shadow-blue-900/20">
                Confirm & Continue
            </button>
        </div>
    </form>

</div>

@endsection
