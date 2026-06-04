<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Error @yield('code') — {{ \App\Helpers\Branding::abbr() }} for Business</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0d1117] min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full text-center">
        <div class="text-7xl font-black text-slate-800 mb-4">@yield('code')</div>
        <h1 class="text-2xl font-bold text-white mb-3">@yield('title')</h1>
        <p class="text-gray-400 text-sm mb-8">@yield('message')</p>
        <a href="{{ url('/dashboard') }}"
           class="inline-flex items-center gap-2 px-6 py-3 bg-[#0088cc] hover:bg-[#0099e6] text-white text-sm font-semibold rounded-lg transition-colors">
            ← Back to Dashboard
        </a>
    </div>
</body>
</html>
