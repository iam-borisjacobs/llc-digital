<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html-root">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Onboarding | {{ \App\Helpers\Branding::name() }}</title>
    <link rel="icon" href="{{ \App\Helpers\Branding::favicon() }}">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|playfair-display:400,600,700&display=swap" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Theme init: apply saved preference BEFORE paint to avoid flash --}}
    <script>
        (function() {
            var theme = localStorage.getItem('dag-theme') || 'light';
            if (theme === 'light') document.documentElement.classList.add('light');
        })();
    </script>
</head>
<body class="font-sans antialiased bg-[#0b0f17] text-gray-200 min-h-screen flex flex-col">

    <!-- Top Navigation -->
    <header class="bg-[#151c2c] border-b border-slate-800">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ \App\Helpers\Branding::logo() }}" alt="DAG Logo" class="h-8 w-8">
                <span class="text-white font-semibold text-lg tracking-wide">{{ \App\Helpers\Branding::abbr() }} for Business</span>
            </div>
            
            <div class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('dashboard') }}" class="text-gray-300 hover:text-white transition-colors">Home</a>
                <span class="text-gray-400 border-l border-slate-700 pl-6">
                    Welcome, <span class="text-white">{{ auth()->user()->name ?? 'User' }}</span> &or;
                </span>
                <button class="bg-[#0088cc] hover:bg-[#0099e6] text-white text-xs font-bold px-3.5 py-2 rounded-md flex items-center gap-1.5 transition-colors">
                    {{ \App\Helpers\Branding::abbr() }} Trading <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </button>

                <!-- Theme Toggle -->
                <button id="theme-toggle" onclick="toggleTheme()"
                        class="text-gray-400 hover:text-gray-200 transition-colors p-1 rounded-md ml-2" title="Toggle light/dark mode">
                    <!-- Sun (shown in dark mode to switch to light) -->
                    <svg id="theme-toggle-sun" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <!-- Moon (shown in light mode to switch to dark) -->
                    <svg id="theme-toggle-moon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col items-center pt-10 pb-20 px-4">
        
        <!-- Top Stepper (Major Phases) -->
        <div class="w-full max-w-2xl mb-8">
            <div class="bg-[#151c2c] border border-slate-800 rounded-xl px-8 py-5 shadow-sm">
                @php
                    $majorPhase = 1;
                    if (isset($step)) {
                        if ($step <= 4) $majorPhase = 1;
                        elseif ($step == 5) $majorPhase = 2;
                        elseif ($step == 6) $majorPhase = 3;
                    } elseif (Route::currentRouteName() == 'payment') {
                        $majorPhase = 4;
                    }
                    $majorSteps = [
                        1 => 'Your Information',
                        2 => 'Choose Your Path',
                        3 => 'Terms & Conditions',
                        4 => 'Payment'
                    ];
                @endphp

                <div class="flex items-start justify-between">
                    @foreach($majorSteps as $num => $label)
                        {{-- Step node --}}
                        <div class="flex flex-col items-center gap-2 flex-none">
                            @if($majorPhase > $num)
                                <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center shadow-[0_0_8px_rgba(34,197,94,0.4)]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <span class="text-[10px] font-bold text-green-500 uppercase tracking-wider text-center leading-tight w-16">{{ $label }}</span>
                            @elseif($majorPhase == $num)
                                <div class="w-8 h-8 rounded-full bg-[#0088cc] text-white flex items-center justify-center font-bold text-sm shadow-[0_0_12px_rgba(0,136,204,0.5)]">
                                    {{ $num }}
                                </div>
                                <span class="text-[10px] font-bold text-[#0088cc] uppercase tracking-wider text-center leading-tight w-16">{{ $label }}</span>
                            @else
                                <div class="w-8 h-8 rounded-full bg-[#0d1117] border border-slate-700 text-gray-500 flex items-center justify-center font-bold text-sm">
                                    {{ $num }}
                                </div>
                                <span class="text-[10px] font-medium text-slate-500 uppercase tracking-wider text-center leading-tight w-16">{{ $label }}</span>
                            @endif
                        </div>

                        {{-- Connector line between steps (not after last) --}}
                        @if(!$loop->last)
                            <div class="flex-1 h-[2px] mt-4 mx-2
                                {{ $majorPhase > $num ? 'bg-green-500' : 'bg-slate-700' }}">
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sub-Stepper (Only shown during Phase 1) -->
        @if(isset($step) && $step <= 4)
            <!-- Intro Card -->
            <div class="w-full max-w-3xl bg-[#151c2c] border border-slate-800 rounded-2xl p-8 shadow-sm mb-6">
                <h1 class="text-2xl font-bold text-white mb-2">Let's Get Started</h1>
                <p class="text-sm text-gray-400 mb-6">This only takes a few minutes. Your information is kept secure and is used solely for identity verification.</p>
                
                <div class="bg-yellow-900/10 border border-yellow-700/50 rounded-lg p-4 mb-8">
                    <p class="text-[13px] text-yellow-500/90 leading-relaxed font-medium">
                        We collect and verify your identity as part of our Know Your Customer (KYC) and Know Your Business (KYB) compliance process. Please ensure all information is accurate and matches your official documents.
                    </p>
                </div>

                <!-- Sub-Stepper Progress -->
                @php
                    $subSteps = [
                        1 => 'Personal Info',
                        2 => 'Contact',
                        3 => 'Personal Address',
                        4 => 'Review'
                    ];
                @endphp
                <div class="flex items-start justify-between">
                    @foreach($subSteps as $num => $label)
                        {{-- Sub-step node --}}
                        <div class="flex flex-col items-center gap-2 flex-none">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold transition-colors
                                {{ $step >= $num ? 'bg-[#0088cc] text-white shadow-[0_0_8px_rgba(0,136,204,0.3)]' : 'bg-[#0d1117] border border-slate-700 text-gray-500' }}">
                                {{ $num }}
                            </div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-center leading-tight w-20
                                {{ $step >= $num ? 'text-[#0088cc]' : 'text-slate-500' }}">
                                {{ $label }}
                            </span>
                        </div>

                        {{-- Connector line between sub-steps (not after last) --}}
                        @if(!$loop->last)
                            <div class="flex-1 h-[2px] mt-3 mx-2
                                {{ $step > $num ? 'bg-[#0088cc]' : 'bg-slate-700' }}">
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Step Content Area -->
        <div class="w-full max-w-3xl">
            @yield('content')
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-[#0b0f17] border-t border-slate-800 py-6 mt-auto">
        <div class="max-w-[1400px] mx-auto px-4 flex justify-center gap-6 text-xs text-gray-500">
            <span>&copy; {{ date('Y') }} {{ \App\Helpers\Branding::name() }}</span>
            <a href="{{ route('terms') }}" class="hover:text-gray-300 transition-colors">Terms of Service</a>
            <a href="#" class="hover:text-gray-300 transition-colors">SMS messaging terms</a>
            <a href="{{ route('privacy') }}" class="hover:text-gray-300 transition-colors">Privacy Policy</a>
            <a href="{{ route('support') }}" class="hover:text-gray-300 transition-colors">Support</a>
        </div>
    </footer>

    <script>
        function toggleTheme() {
            var html = document.documentElement;
            if (html.classList.contains('light')) {
                html.classList.remove('light');
                localStorage.setItem('dag-theme', 'dark');
            } else {
                html.classList.add('light');
                localStorage.setItem('dag-theme', 'light');
            }
        }
    </script>
</body>
</html>
