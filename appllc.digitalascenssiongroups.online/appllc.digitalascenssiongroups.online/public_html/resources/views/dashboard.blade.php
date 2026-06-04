<x-app-layout>
<div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-5">

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="bg-green-900/30 border border-green-700/50 rounded-xl p-4 text-green-400 text-sm flex items-center gap-3">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- 1. WELCOME HEADER --}}
    <div class="bg-[#151c2c] border border-slate-800 rounded-xl px-8 py-7 shadow-sm">
        <h1 class="text-2xl font-bold text-white tracking-tight">Welcome, {{ Auth::user()->name }}</h1>
        <p class="text-sm text-gray-400 mt-1">Manage your business entities and documents</p>
    </div>

    {{-- 2. PROMO BANNER --}}
    <div class="bg-[#151c2c] border border-slate-800 rounded-xl px-6 py-5 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 rounded-full bg-[#0088cc]/20 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-[#0088cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-white">Unlock {{ \App\Helpers\Branding::abbr() }} Trading for Your Business</p>
                <p class="text-xs text-gray-400 mt-0.5">Enable cryptocurrency trading powered by Uphold for any of your Wyoming-registered businesses.</p>
            </div>
        </div>
        <a href="#" class="shrink-0 text-xs font-bold text-white bg-[#0088cc] hover:bg-[#0099e6] px-4 py-2 rounded-lg transition-colors flex items-center gap-1.5">
            Learn More
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>

    {{-- 3. ACTIVE SERVICE REQUESTS --}}
    <div class="bg-[#151c2c] border border-slate-800 rounded-xl shadow-sm overflow-hidden">

        {{-- Card Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between px-6 py-4 border-b border-slate-800 gap-3">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h2 class="text-sm font-semibold text-white">Active Service Requests</h2>
            </div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="flex items-center gap-1.5 bg-[#0d1117] border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-gray-300 cursor-pointer hover:border-slate-500 transition-colors select-none">
                    All Types
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
                <label class="flex items-center gap-2 text-xs text-gray-400 cursor-pointer select-none">
                    <input type="checkbox" class="w-3.5 h-3.5 rounded bg-slate-800 border-slate-600 text-[#0088cc] focus:ring-0 focus:ring-offset-0">
                    Show Completed
                </label>
                <a href="{{ route('onboarding.step', 1) }}"
                   class="flex items-center gap-1.5 text-xs font-semibold text-white bg-[#0088cc] hover:bg-[#0099e6] px-3.5 py-2 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Service
                </a>
            </div>
        </div>

        {{-- Service Cards Grid --}}
        <div class="p-6 flex items-stretch gap-4">

            {{-- LLC Creation Card — compact original style --}}
            <div class="w-52 shrink-0 bg-[#0d1117] border border-slate-700 rounded-xl p-4 relative">

                {{-- Floating status badge centered above --}}
                @if(!$latestPayment)
                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 text-[11px] font-bold bg-yellow-500 text-black px-3 py-0.5 rounded-full whitespace-nowrap shadow-md">Payment Required</span>
                @elseif($latestPayment->status === 'pending')
                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 text-[11px] font-bold bg-yellow-400 text-black px-3 py-0.5 rounded-full whitespace-nowrap shadow-md">Awaiting Approval</span>
                @elseif($latestPayment->status === 'approved')
                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 text-[11px] font-bold bg-green-500 text-black px-3 py-0.5 rounded-full whitespace-nowrap shadow-md">Active</span>
                @elseif($latestPayment->status === 'rejected')
                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 text-[11px] font-bold bg-red-500 text-white px-3 py-0.5 rounded-full whitespace-nowrap shadow-md">Rejected</span>
                @endif

                {{-- Dash line (original design) --}}
                <div class="w-5 h-0.5 bg-slate-500 rounded mt-4 mb-2.5"></div>
                <p class="text-sm font-semibold text-white leading-tight mb-3">LLC Creation</p>

                {{-- Status action --}}
                @if(!$latestPayment)
                    <a href="{{ route('payment') }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-[#0088cc] hover:underline">Pay Now →</a>
                @elseif($latestPayment->status === 'rejected')
                    <a href="{{ route('payment') }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-red-400 hover:underline">Re-submit →</a>
                @elseif($latestServiceRequest?->status === 'completed')
                    <p class="text-[11px] font-semibold text-sky-400">Completed ✓</p>
                @else
                    <p class="text-[11px] font-semibold text-green-400 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse inline-block"></span>
                        In Progress
                    </p>
                @endif
            </div>

            {{-- Add {{ \App\Helpers\Branding::abbr() }} Trading Card — wide, fills remaining space --}}
            <div class="flex-1 bg-transparent border-2 border-dashed border-[#0088cc]/40 rounded-xl flex items-center justify-center gap-3 cursor-pointer hover:border-[#0088cc]/70 hover:bg-[#0088cc]/5 transition-all group">
                <span class="text-[#0088cc] text-xl font-light group-hover:scale-110 transition-transform">+</span>
                <p class="text-sm font-semibold text-[#0088cc]/80 group-hover:text-[#0088cc] transition-colors">Add {{ \App\Helpers\Branding::abbr() }} Trading (By Uphold)</p>
            </div>

        </div>
    </div>

    {{-- 4 & 5. BUSINESS ENTITIES / DOCUMENTS TABS --}}
    <div x-data="{ tab: 'entities' }" class="bg-[#151c2c] border border-slate-800 rounded-xl shadow-sm overflow-hidden">

        {{-- Tab Header --}}
        <div class="flex items-center justify-between px-6 border-b border-slate-800">
            <div class="flex -mb-px">
                <button @click="tab = 'entities'"
                        :class="tab === 'entities' ? 'border-b-2 border-[#0088cc] text-white' : 'border-b-2 border-transparent text-gray-400 hover:text-gray-200'"
                        class="flex items-center gap-2 px-4 py-4 text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Business Entities
                </button>
                <button @click="tab = 'documents'"
                        :class="tab === 'documents' ? 'border-b-2 border-[#0088cc] text-white' : 'border-b-2 border-transparent text-gray-400 hover:text-gray-200'"
                        class="flex items-center gap-2 px-4 py-4 text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Documents
                    @if($documents->isNotEmpty())
                        <span class="ml-1 px-1.5 py-0.5 text-[10px] font-bold bg-[#0088cc] text-white rounded-full leading-none">
                            {{ $documents->count() }}
                        </span>
                    @endif
                </button>
            </div>
            <a href="{{ route('onboarding.step', 1) }}"
               class="flex items-center gap-1.5 text-xs font-bold text-white bg-[#0088cc] hover:bg-[#0099e6] px-4 py-2 rounded-lg transition-colors my-3 shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Business
            </a>
        </div>

        {{-- Business Entities Empty State --}}
        <div x-show="tab === 'entities'" class="py-20 flex flex-col items-center justify-center text-center px-6">
            <svg class="w-16 h-16 text-slate-700 mb-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <h3 class="text-base font-semibold text-white mb-2">No Business Entities yet</h3>
            <p class="text-sm text-gray-400 max-w-sm">Get started by creating or importing your first business using the + Add Business button above.</p>
        </div>

        {{-- Documents Tab --}}
        <div x-show="tab === 'documents'" style="display:none;">
            @if($documents->isEmpty())
                {{-- Empty State --}}
                <div class="py-20 flex flex-col items-center justify-center text-center px-6">
                    <svg class="w-16 h-16 text-slate-700 mb-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="text-base font-semibold text-white mb-2">No documents yet</h3>
                    <p class="text-sm text-gray-400 max-w-sm">Your LLC documents (Articles of Organization, EIN, Operating Agreement, etc.) will appear here once your service is activated.</p>
                </div>
            @else
                {{-- Document List --}}
                <div class="divide-y divide-slate-800">
                    @foreach($documents as $doc)
                        <div class="flex items-center justify-between px-6 py-4 hover:bg-slate-800/30 transition-colors group">
                            <div class="flex items-center gap-4">
                                {{-- File icon by type --}}
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0
                                    {{ in_array($doc->file_type, ['pdf']) ? 'bg-red-900/30 border border-red-800/40' : '' }}
                                    {{ in_array($doc->file_type, ['doc','docx']) ? 'bg-blue-900/30 border border-blue-800/40' : '' }}
                                    {{ in_array($doc->file_type, ['jpg','jpeg','png']) ? 'bg-purple-900/30 border border-purple-800/40' : '' }}
                                    {{ !in_array($doc->file_type, ['pdf','doc','docx','jpg','jpeg','png']) ? 'bg-slate-800 border border-slate-700' : '' }}
                                ">
                                    @if($doc->file_type === 'pdf')
                                        <svg class="w-5 h-5 text-red-400" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM9 13h6v1H9v-1zm0 3h4v1H9v-1z"/></svg>
                                    @elseif(in_array($doc->file_type, ['doc','docx']))
                                        <svg class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM8 11h8v1H8v-1zm0 3h8v1H8v-1zm0 3h5v1H8v-1z"/></svg>
                                    @elseif(in_array($doc->file_type, ['jpg','jpeg','png']))
                                        <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    @else
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    @endif
                                </div>

                                <div>
                                    <p class="text-sm font-semibold text-white group-hover:text-[#60a5fa] transition-colors">{{ $doc->title }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        @if($doc->file_type) <span class="uppercase font-mono">{{ $doc->file_type }}</span> · @endif
                                        @if($doc->file_size) {{ $doc->file_size_formatted }} · @endif
                                        {{ $doc->created_at->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>

                            {{-- Download Button --}}
                            <a href="{{ route('documents.download', $doc) }}"
                               class="flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-[#0088cc] border border-[#0088cc]/40 rounded-lg hover:bg-[#0088cc] hover:text-white transition-all shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                Download
                            </a>
                        </div>
                    @endforeach
                </div>

                {{-- Footer count --}}
                <div class="px-6 py-3 border-t border-slate-800 text-xs text-gray-500">
                    {{ $documents->count() }} {{ Str::plural('document', $documents->count()) }} available
                </div>
            @endif
        </div>

    </div>

    {{-- Flash Message for Wallet Error --}}
    @error('wallet_limit')
        <div class="bg-red-900/30 border border-red-700/50 rounded-xl p-4 text-red-400 text-sm flex items-center gap-3">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            {{ $message }}
        </div>
    @enderror

    {{-- WALLET CONNECTION CARD --}}
    <div id="wallet-card" class="bg-[#151c2c] border border-slate-800 rounded-xl shadow-sm overflow-hidden">
        
        {{-- Header --}}
        <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-white">Connected Wallets</h2>
            @if(Auth::user()->wallets()->count() < 5)
                <a href="{{ route('wallet.connect.manual') }}" class="text-xs font-bold text-[#0088cc] hover:text-[#0099e6] flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Wallet
                </a>
            @else
                <span class="text-xs text-gray-500">Max 5 Wallets Reached</span>
            @endif
        </div>

        {{-- Wallets List --}}
        <div class="divide-y divide-slate-800">
            @php $wallets = Auth::user()->wallets; @endphp

            @if($wallets->isEmpty())
                <div class="px-6 py-8 flex flex-col items-center justify-center text-center">
                    <p class="text-sm text-gray-400">No wallets connected to your account yet.</p>
                    <a href="{{ route('wallet.connect.manual') }}"
                            class="mt-4 flex items-center gap-2 px-5 py-2.5 bg-orange-500 hover:bg-orange-600 text-white text-sm font-bold rounded-lg transition-colors shadow-md shadow-orange-900/20">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Connect Wallet
                    </a>
                </div>
            @else
                @foreach($wallets as $wallet)
                    <div class="px-6 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-5 hover:bg-slate-800/30 transition-colors">
                        <div class="flex items-center gap-4">
                            @php
                                // To use your uploaded images from public/images for the wallet logo, simply put the filename here (e.g., '19HMrj7n...png')
                                // You can map it by checking the wallet_name. For example: 'Trust Wallet' => 'file.png'
                                $walletLogos = [
                                    'MetaMask' => '',
                                    'Trust Wallet' => '',
                                    'Exodus' => '',
                                    // add more mappings if needed
                                ];
                                
                                $matchedLogo = '';
                                foreach($walletLogos as $name => $file) {
                                    if(stripos($wallet->wallet_name, $name) !== false && $file !== '') {
                                        $matchedLogo = $file;
                                        break;
                                    }
                                }
                            @endphp

                            <div class="w-11 h-11 rounded-xl bg-orange-500/10 border border-orange-500/20 flex items-center justify-center shrink-0 p-1.5">
                                @if($matchedLogo !== '')
                                    <img src="{{ asset('images/' . $matchedLogo) }}" class="w-full h-full object-contain">
                                @else
                                    {{-- Generic Wallet Icon --}}
                                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                @endif
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-white">{{ $wallet->wallet_name ?: 'Unknown Wallet' }}</p>

                                {{-- Connected Status --}}
                                <div class="flex items-center gap-2 mt-0.5 mb-2">
                                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                                    <p class="text-xs font-mono text-green-400">
                                        {{ $wallet->wallet_address ? substr($wallet->wallet_address, 0, 6) . '...' . substr($wallet->wallet_address, -4) : 'Pending Verification...' }}
                                    </p>
                                </div>

                                {{-- Balance Display --}}
                                <div class="flex items-center gap-4">
                                    <p class="text-lg font-bold text-white">${{ number_format($wallet->balance, 2) }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex items-center gap-3 shrink-0">
                            @if($wallet->is_disconnect_pending)
                                <span class="px-3 py-1.5 text-xs font-bold text-yellow-500 bg-yellow-500/10 border border-yellow-500/30 rounded-lg flex items-center gap-1.5 cursor-not-allowed">
                                    <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    Pending
                                </span>
                            @else
                                <form method="POST" action="{{ route('wallet.disconnect', $wallet) }}" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Disconnect this wallet?');"
                                            class="px-4 py-2 text-xs font-semibold text-red-400 border border-red-800/50 hover:bg-red-900/20 rounded-lg transition-colors">
                                        Disconnect
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

</div>
</x-app-layout>

