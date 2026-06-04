<x-app-layout>
<div class="py-10 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">

    {{-- Hero Header --}}
    <div class="rounded-2xl overflow-hidden mb-8 bg-gradient-to-br from-[#0d1117] via-[#151c2c] to-[#0d1a2d] border border-slate-800 shadow-xl relative">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiMwMDg4Y2MiIGZpbGwtb3BhY2l0eT0iMC4wMyI+PHBhdGggZD0iTTM2IDM0di00aC0ydjRoLTR2Mmg0djRoMnYtNGg0di0yaC00em0wLTMwVjBoLTJ2NGgtNHYyaDR2NGgyVjZoNFY0aC00ek02IDM0di00SDR2NEgwdjJoNHY0aDJWNmg0VjRINnoiLz48L2c+PC9nPjwvc3ZnPg==')] opacity-30"></div>
        <div class="relative px-8 py-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
            <div>
                <div class="inline-flex items-center gap-2 bg-[#0088cc]/10 border border-[#0088cc]/20 rounded-full px-4 py-1.5 mb-4">
                    <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                    <span class="text-xs font-bold text-[#0088cc] uppercase tracking-wider">Support Center</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight mb-3">How can we help you?</h1>
                <p class="text-gray-400 text-base max-w-lg">Our team is ready to assist with LLC formation, digital banking, trading setup, and account management.</p>
            </div>
            {{-- Quick Contact Cards --}}
            <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                <a href="mailto:support@digitalascensiongroup.com" class="flex items-center gap-3 bg-[#151c2c] border border-slate-700 hover:border-[#0088cc]/50 rounded-xl px-5 py-4 transition-all group">
                    <div class="w-9 h-9 rounded-lg bg-[#0088cc]/10 flex items-center justify-center group-hover:bg-[#0088cc]/20 transition-colors">
                        <svg class="w-4 h-4 text-[#0088cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-500 font-semibold">Email Us</p>
                        <p class="text-xs text-white font-bold">support@dag.com</p>
                    </div>
                </a>
                <a href="#faq" class="flex items-center gap-3 bg-[#151c2c] border border-slate-700 hover:border-[#0088cc]/50 rounded-xl px-5 py-4 transition-all group">
                    <div class="w-9 h-9 rounded-lg bg-purple-500/10 flex items-center justify-center group-hover:bg-purple-500/20 transition-colors">
                        <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-500 font-semibold">FAQ</p>
                        <p class="text-xs text-white font-bold">Quick Answers</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

        {{-- LEFT: Ticket Form --}}
        <div class="lg:col-span-3 space-y-6">

            {{-- Success Flash --}}
            @if(session('success'))
                <div class="bg-green-900/30 border border-green-700/50 rounded-xl p-4 text-green-400 text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-[#151c2c] border border-slate-800 rounded-2xl overflow-hidden shadow-lg">
                <div class="px-8 py-6 border-b border-slate-800 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-[#0088cc]/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#0088cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-white">Submit a Support Ticket</h2>
                        <p class="text-xs text-gray-500">We typically respond within 1 business day.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('support.store') }}" class="p-8 space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        {{-- Category --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-2">Category <span class="text-red-400">*</span></label>
                            <select name="category" required class="w-full bg-[#0d1117] border border-slate-700 text-white rounded-lg px-4 py-2.5 text-sm focus:ring-1 focus:ring-[#0088cc] focus:border-[#0088cc] transition-colors appearance-none">
                                <option value="">Select a category...</option>
                                <option value="LLC Formation">LLC Formation</option>
                                <option value="Payment & Billing">Payment & Billing</option>
                                <option value="{{ \App\Helpers\Branding::abbr() }} Trading">{{ \App\Helpers\Branding::abbr() }} Trading</option>
                                <option value="Account & Profile">Account & Profile</option>
                                <option value="Wallet & Assets">Wallet & Assets</option>
                                <option value="Documents">Documents</option>
                                <option value="Other">Other</option>
                            </select>
                            @error('category')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        {{-- Priority --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-2">Priority <span class="text-red-400">*</span></label>
                            <select name="priority" required class="w-full bg-[#0d1117] border border-slate-700 text-white rounded-lg px-4 py-2.5 text-sm focus:ring-1 focus:ring-[#0088cc] focus:border-[#0088cc] transition-colors appearance-none">
                                <option value="low">Low — General inquiry</option>
                                <option value="medium" selected>Medium — Needs attention</option>
                                <option value="high">High — Blocking my progress</option>
                                <option value="urgent">Urgent — Critical issue</option>
                            </select>
                            @error('priority')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    {{-- Subject --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-2">Subject <span class="text-red-400">*</span></label>
                        <input type="text" name="subject" value="{{ old('subject') }}" required maxlength="200"
                               placeholder="Brief description of your issue..."
                               class="w-full bg-[#0d1117] border border-slate-700 text-white rounded-lg px-4 py-2.5 text-sm focus:ring-1 focus:ring-[#0088cc] focus:border-[#0088cc] transition-colors placeholder-gray-600">
                        @error('subject')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Message --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-2">Message <span class="text-red-400">*</span></label>
                        <textarea name="message" rows="6" required maxlength="5000"
                                  placeholder="Please describe your issue in detail. Include any relevant order numbers, wallet addresses, or screenshots..."
                                  class="w-full bg-[#0d1117] border border-slate-700 text-white rounded-lg px-4 py-2.5 text-sm focus:ring-1 focus:ring-[#0088cc] focus:border-[#0088cc] transition-colors resize-none placeholder-gray-600">{{ old('message') }}</textarea>
                        @error('message')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="w-full py-3 bg-[#0088cc] hover:bg-[#0099e6] text-white font-bold text-sm rounded-xl transition-colors shadow-lg shadow-blue-900/20 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Submit Ticket
                    </button>
                </form>
            </div>

            {{-- FAQ Section --}}
            <div id="faq" class="bg-[#151c2c] border border-slate-800 rounded-2xl p-8 shadow-lg">
                <h3 class="text-base font-bold text-white mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#0088cc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Frequently Asked Questions
                </h3>
                <div class="space-y-4" x-data="{ open: null }">
                    @foreach([
                        ['How long does LLC formation take?', 'Wyoming LLC formation typically takes 3–7 business days after your payment is approved and all documents are completed.'],
                        ['How do I set up {{ \App\Helpers\Branding::abbr() }} Trading?', 'Once your LLC is formed and active, you can connect your Uphold account through the {{ \App\Helpers\Branding::abbr() }} Trading section on your dashboard.'],
                        ['Can I add multiple wallets?', 'Yes — you can connect up to 5 wallets. Visit the Wallet section on your dashboard to add additional connections.'],
                        ['Where do I find my documents?', 'All formation documents are available in the Documents tab of your dashboard once your LLC is active.'],
                    ] as $i => [$q, $a])
                    <div class="border border-slate-800 rounded-xl overflow-hidden">
                        <button @click="open = open === {{ $i }} ? null : {{ $i }}" class="w-full flex justify-between items-center px-5 py-4 text-sm font-semibold text-white hover:bg-slate-800/50 transition-colors text-left">
                            {{ $q }}
                            <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform" :class="open === {{ $i }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open === {{ $i }}" x-collapse class="px-5 pb-4 text-sm text-gray-400 leading-relaxed border-t border-slate-800 pt-4">
                            {{ $a }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- RIGHT: My Tickets --}}
        <div class="lg:col-span-2">
            <div class="bg-[#151c2c] border border-slate-800 rounded-2xl shadow-lg overflow-hidden sticky top-6">
                <div class="px-6 py-5 border-b border-slate-800 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-white">My Tickets</h3>
                    <span class="text-xs font-bold text-[#0088cc] bg-[#0088cc]/10 px-2.5 py-1 rounded-full">{{ $tickets->count() }} total</span>
                </div>

                @if($tickets->isEmpty())
                    <div class="py-16 flex flex-col items-center justify-center text-center px-6">
                        <div class="w-14 h-14 rounded-full bg-slate-800 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                        </div>
                        <p class="text-sm text-gray-500">No tickets yet.</p>
                        <p class="text-xs text-gray-600 mt-1">Submit your first ticket using the form.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-800 max-h-[600px] overflow-y-auto">
                        @foreach($tickets as $ticket)
                        <div class="p-5">
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <p class="text-sm font-semibold text-white leading-tight flex-1">{{ $ticket->subject }}</p>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full shrink-0 {{
                                    match($ticket->status) {
                                        'open' => 'bg-blue-500/20 text-blue-400',
                                        'in_progress' => 'bg-yellow-500/20 text-yellow-400',
                                        'resolved' => 'bg-green-500/20 text-green-400',
                                        default => 'bg-slate-700 text-gray-400'
                                    }
                                }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-[11px] text-gray-500">
                                <span class="px-2 py-0.5 bg-slate-800 rounded-full">{{ $ticket->category }}</span>
                                <span>{{ $ticket->created_at->diffForHumans() }}</span>
                            </div>
                            @if($ticket->admin_reply)
                                <div class="mt-3 p-3 bg-[#0d1117] border border-slate-700 rounded-lg">
                                    <p class="text-[10px] font-bold text-[#0088cc] mb-1">Admin Reply</p>
                                    <p class="text-xs text-gray-300 leading-relaxed">{{ $ticket->admin_reply }}</p>
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
</x-app-layout>
