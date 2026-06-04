<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Complete Payment | {{ \App\Helpers\Branding::name() }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|playfair-display:400,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#0f172a] text-gray-200 min-h-screen flex flex-col">

    <!-- Top Navigation -->
    <header class="bg-[#0f172a] border-b border-slate-800">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ \App\Helpers\Branding::logo() }}" alt="DAG Logo" class="h-8 w-8">
                <span class="text-white font-semibold text-lg tracking-wide">{{ \App\Helpers\Branding::abbr() }} for Business</span>
            </div>
            <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('dashboard') }}" class="text-gray-300 hover:text-white transition-colors">Home</a>
                <span class="text-gray-400 border-l border-slate-700 pl-6">
                    Welcome, <span class="text-white">{{ auth()->user()->name ?? 'User' }}</span>
                </span>
                <button class="bg-[#0088cc] hover:bg-[#0099e6] text-white px-4 py-1.5 rounded-md flex items-center gap-2 text-xs font-bold transition-colors">
                    {{ \App\Helpers\Branding::abbr() }} Trading <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </button>
            </div>
        </div>
    </header>

    <main class="flex-grow px-4 py-10">

        <!-- Back link -->
        <div class="max-w-5xl mx-auto mb-6">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Dashboard
            </a>
        </div>

        <!-- Progress Steps (matching onboarding style) -->
        <div class="max-w-5xl mx-auto mb-10">
            <div class="bg-slate-900/50 border border-slate-800 rounded-xl p-5 shadow-xl">
                <div class="relative flex justify-between">
                    <!-- Line behind steps -->
                    <div class="absolute top-4 left-0 w-full h-[2px] bg-slate-700"></div>
                    <div class="absolute top-4 left-0 w-full h-[2px] bg-green-500" style="width: 75%;"></div>

                    @foreach(['Your Information' => true, 'Choose Your Path' => true, 'Terms & Conditions' => true, 'Payment' => false] as $label => $done)
                        <div class="flex flex-col items-center gap-2 relative z-10">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold
                                {{ $done ? 'bg-green-500 text-white shadow-[0_0_8px_rgba(34,197,94,0.4)]' : 'bg-[#0088cc] text-white shadow-[0_0_15px_rgba(0,136,204,0.5)]' }}">
                                @if($done)
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                @else
                                    4
                                @endif
                            </div>
                            <span class="text-[10px] font-medium uppercase tracking-wider {{ !$done ? 'text-[#0088cc]' : 'text-slate-400' }}">{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Blocked: pending payment already exists --}}
        @if($hasPending)
            <div class="max-w-2xl mx-auto text-center">
                <div class="bg-[#151c2c] border border-yellow-700/40 rounded-2xl p-10 shadow-xl">
                    <div class="w-16 h-16 mx-auto bg-yellow-900/30 rounded-full flex items-center justify-center mb-6 text-yellow-400">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h2 class="text-xl font-bold text-white mb-3">Payment Under Review</h2>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">
                        You already have a payment submission that is currently awaiting verification. Our team will review it within 24 hours. You will be notified by email once it is approved.
                    </p>
                    <div class="bg-slate-800/50 border border-slate-700 rounded-lg p-4 text-left mb-8">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-400">Payment Status</span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-yellow-900/40 border border-yellow-700/50 text-yellow-400 text-xs font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse"></span>
                                Awaiting Approval
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-700 hover:bg-slate-600 text-white text-sm font-semibold rounded-lg transition-colors">
                        Return to Dashboard
                    </a>
                </div>
            </div>

        @else
            {{-- Payment form --}}
            <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Left: Order Summary + Wallet Addresses -->
                <div class="bg-[#151c2c] border border-slate-800 rounded-2xl p-8 shadow-xl space-y-8">
                    <!-- Order Summary -->
                    <div>
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-3">Order Summary</p>
                        <h2 class="text-2xl font-bold text-white mb-2">Wyoming Digital Asset LLC Formation</h2>
                        <p class="text-sm text-[#0088cc] leading-relaxed">A complete, done-for-you formation service designed for digital asset investors.</p>
                    </div>

                    <div class="border-t border-slate-800 pt-6 space-y-3">
                        @foreach([
                            'Digital Asset LLC Formation & State Filings',
                            'Annual Renewal Service',
                            'Registered Agent Service',
                            '{{ \App\Helpers\Branding::abbr() }} LLC Compliance',
                            '{{ \App\Helpers\Branding::abbr() }} Trading Powered by Uphold',
                            'Digital Banking & Exchange Guidance',
                            'Dedicated Support Specialist',
                        ] as $feature)
                            <div class="flex items-center gap-3 text-sm text-gray-300">
                                <svg class="w-4 h-4 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                {{ $feature }}
                            </div>
                        @endforeach
                    </div>

                    <!-- Wallet Addresses -->
                    <div class="border-t border-slate-800 pt-6">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Send Exactly <span class="text-white">${{ number_format($requiredAmount, 2) }}</span> to one of:</p>
                        <div class="space-y-3">
                            @foreach([
                                ['label' => 'BTC',  'icon' => '₿', 'address' => 'bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh', 'color' => 'text-orange-400'],
                                ['label' => 'ETH',  'icon' => 'Ξ', 'address' => '0x71C7656EC7ab88b098defB751B7401B5f6d8976F', 'color' => 'text-purple-400'],
                                ['label' => 'USDT (TRC20)', 'icon' => '₮', 'address' => 'TN3W4H6rK2ce4vX9YnFQHwKENnHjoxb3m1', 'color' => 'text-green-400'],
                                ['label' => 'XRP',  'icon' => 'X', 'address' => 'rPT1Sjq2YGrBMTttX4GZHjKu9dyfzbpAYe', 'color' => 'text-sky-400'],
                            ] as $wallet)
                                <div class="bg-slate-900/60 border border-slate-700 rounded-xl p-4">
                                    <div class="flex items-center gap-2 mb-1.5">
                                        <span class="text-lg font-bold {{ $wallet['color'] }}">{{ $wallet['icon'] }}</span>
                                        <span class="text-xs font-bold text-gray-300 uppercase tracking-wider">{{ $wallet['label'] }}</span>
                                    </div>
                                    <p class="text-[11px] text-gray-400 font-mono break-all leading-relaxed">{{ $wallet['address'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right: Payment Form -->
                <div class="bg-[#151c2c] border border-slate-800 rounded-2xl p-8 shadow-xl flex flex-col">
                    <h2 class="text-2xl font-bold text-white mb-2">Complete Your Payment</h2>
                    <p class="text-sm text-gray-400 mb-8">Proceed to verify your payment by entering your transaction details and uploading proof below.</p>

                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-900/30 border border-green-700/50 rounded-lg text-green-400 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 p-4 bg-red-900/30 border border-red-700/50 rounded-lg text-red-400 text-sm space-y-1">
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('payment.submit') }}" enctype="multipart/form-data" class="space-y-6 flex-grow">
                        @csrf

                        <!-- Amount display -->
                        <div class="text-center py-6 border border-slate-700 rounded-xl bg-slate-900/40">
                            <p class="text-4xl font-bold text-white">${{ number_format($requiredAmount, 2) }}</p>
                            <p class="text-xs text-gray-400 mt-1">One-time fee · No hidden costs</p>
                        </div>

                        <!-- Currency Selector -->
                        <div>
                            <label for="currency" class="block text-xs font-semibold text-gray-300 mb-2">Cryptocurrency Used <span class="text-red-500">*</span></label>
                            <select id="currency" name="currency" required
                                    class="w-full bg-[#0b101a] border border-slate-700 text-white rounded-lg px-4 py-3 focus:ring-[#0088cc] focus:border-[#0088cc] text-sm transition-colors appearance-none">
                                <option value="">Select currency...</option>
                                <option value="BTC"  {{ old('currency') == 'BTC'  ? 'selected' : '' }}>Bitcoin (BTC)</option>
                                <option value="ETH"  {{ old('currency') == 'ETH'  ? 'selected' : '' }}>Ethereum (ETH)</option>
                                <option value="USDT" {{ old('currency') == 'USDT' ? 'selected' : '' }}>Tether USDT (TRC20)</option>
                                <option value="XRP"  {{ old('currency') == 'XRP'  ? 'selected' : '' }}>Ripple (XRP)</option>
                            </select>
                            @error('currency') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Transaction Hash -->
                        <div>
                            <label for="tx_hash" class="block text-xs font-semibold text-gray-300 mb-2">Transaction Hash / ID <span class="text-red-500">*</span></label>
                            <input type="text" id="tx_hash" name="tx_hash" value="{{ old('tx_hash') }}" required
                                   placeholder="e.g. 0x4c3b7e9f..."
                                   class="w-full bg-[#0b101a] border border-slate-700 text-white font-mono rounded-lg px-4 py-3 focus:ring-[#0088cc] focus:border-[#0088cc] text-sm transition-colors">
                            @error('tx_hash') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Proof Upload -->
                        <div>
                            <label for="proof" class="block text-xs font-semibold text-gray-300 mb-2">Upload Proof of Payment <span class="text-red-500">*</span></label>
                            <label for="proof" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-slate-700 hover:border-[#0088cc] rounded-lg cursor-pointer bg-slate-900/40 hover:bg-[#0088cc]/5 transition-all group">
                                <svg class="w-8 h-8 text-gray-500 group-hover:text-[#0088cc] mb-2 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span class="text-xs text-gray-400 group-hover:text-gray-300 transition-colors">Click to upload screenshot</span>
                                <span class="text-[10px] text-gray-600 mt-1">JPG, PNG, PDF · Max 2MB</span>
                            </label>
                            <input type="file" id="proof" name="proof" accept=".jpg,.jpeg,.png,.pdf" required class="sr-only">
                            @error('proof') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="pt-4 grid grid-cols-2 gap-4">
                            <button type="button" onclick="window.history.back()" class="py-3.5 bg-slate-700 hover:bg-slate-600 text-white text-sm font-semibold rounded-lg transition-colors">
                                Change Bundle
                            </button>
                            <button type="submit" class="py-3.5 bg-[#0088cc] hover:bg-[#0099e6] text-white text-sm font-bold rounded-lg transition-colors shadow-lg shadow-blue-900/20">
                                Proceed to Payment
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        @endif

    </main>

    <!-- Footer -->
    <footer class="bg-[#0b101a] border-t border-slate-800 py-6 mt-auto">
        <div class="max-w-[1400px] mx-auto px-4 flex justify-center gap-6 text-xs text-gray-500">
            <span>&copy; {{ date('Y') }} {{ \App\Helpers\Branding::name() }}</span>
            <a href="{{ route('terms') }}" class="hover:text-gray-300 transition-colors">Terms of Service</a>
            <a href="#" class="hover:text-gray-300 transition-colors">SMS messaging terms</a>
            <a href="{{ route('privacy') }}" class="hover:text-gray-300 transition-colors">Privacy Policy</a>
            <a href="{{ route('support') }}" class="hover:text-gray-300 transition-colors">Support</a>
        </div>
    </footer>

    <script>
        // Show filename after file selected
        document.getElementById('proof').addEventListener('change', function() {
            const label = this.previousElementSibling;
            const file  = this.files[0];
            if (file) {
                const span = label.querySelector('span');
                span.textContent = file.name;
            }
        });
    </script>

</body>
</html>
