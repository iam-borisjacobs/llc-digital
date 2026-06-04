<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html-root">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- Dynamic page title --}}
        <title>@hasSection('title') @yield('title') — {{ config('app.name', \App\Helpers\Branding::abbr() . ' for Business') }} @else {{ config('app.name', \App\Helpers\Branding::abbr() . ' for Business') }} — Dashboard @endif</title>


        {{-- SEO meta --}}
        <meta name="description" content="{{ \App\Helpers\Branding::abbr() }} for Business — Wyoming LLC Formation for Digital Asset Investors.">
        <meta name="robots" content="noindex, nofollow">
        
        <link rel="icon" href="{{ \App\Helpers\Branding::favicon() }}">

        {{-- Fonts --}}
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">

        {{-- Vite assets --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{-- Theme init: apply saved preference BEFORE paint to avoid flash --}}
        <script>
            (function() {
                var theme = localStorage.getItem('dag-theme') || 'light';
                if (theme === 'light') document.documentElement.classList.add('light');
            })();
        </script>

        {{-- Page-level head extras --}}
        @stack('head')
    </head>
    <body class="font-sans antialiased bg-[#0d1117] text-gray-200 min-h-screen flex flex-col">

        @include('layouts.navigation')

        {{-- Flash messages (global) --}}
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                 class="fixed top-4 right-4 z-[9999] max-w-sm px-5 py-3.5 bg-green-900/90 border border-green-700/60 rounded-xl text-green-300 text-sm font-medium shadow-xl backdrop-blur-sm flex items-center gap-3">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
                <button @click="show = false" class="ml-auto text-green-400 hover:text-green-200">✕</button>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
                 class="fixed top-4 right-4 z-[9999] max-w-sm px-5 py-3.5 bg-red-900/90 border border-red-700/60 rounded-xl text-red-300 text-sm font-medium shadow-xl backdrop-blur-sm flex items-center gap-3">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                {{ session('error') }}
                <button @click="show = false" class="ml-auto text-red-400 hover:text-red-200">✕</button>
            </div>
        @endif

        {{-- Page Content --}}
        <main class="flex-grow bg-[#0d1117]">
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <footer class="bg-[#0d1117] border-t border-slate-800/60 py-5 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-center items-center gap-3 sm:gap-8 text-xs text-gray-600">
                <span>© {{ date('Y') }} {{ \App\Helpers\Branding::name() }}. All rights reserved.</span>
                <div class="flex gap-6">
                    <a href="{{ route('terms') }}" class="hover:text-gray-400 transition-colors">Terms of Service</a>
                    <a href="{{ route('privacy') }}" class="hover:text-gray-400 transition-colors">Privacy Policy</a>
                    <a href="{{ route('support') }}" class="hover:text-gray-400 transition-colors">Support</a>
                </div>
            </div>
        </footer>

        {{-- Page-level scripts --}}
        @stack('scripts')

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
