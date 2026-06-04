@props(['name', 'price', 'highlighted' => false])

<div class="relative p-8 bg-slate-800 rounded-2xl shadow-xl flex flex-col transition-transform duration-300 {{ $highlighted ? 'ring-2 ring-blue-500 md:scale-105 z-10' : 'border border-slate-700' }}">
    @if($highlighted)
        <div class="absolute -top-4 inset-x-0 flex justify-center">
            <span class="bg-blue-600 text-white text-xs font-bold uppercase tracking-wider py-1 px-3 rounded-full shadow-lg shadow-blue-900/20">Most Popular</span>
        </div>
    @endif

    <div class="mb-6 border-b border-slate-700/50 pb-6">
        <h3 class="text-xl font-semibold text-white">{{ $name }}</h3>
        <div class="mt-4 flex items-baseline text-white">
            <span class="text-4xl font-extrabold tracking-tight">${{ $price }}</span>
            <span class="ml-1 text-lg font-medium text-gray-400">/one-time</span>
        </div>
    </div>

    <ul role="list" class="flex-1 space-y-4 text-sm text-gray-300 mb-8">
        {{ $slot }}
    </ul>

    <a href="{{ route('register') }}" class="mt-auto w-full block text-center py-3 px-4 rounded-xl font-semibold transition-all {{ $highlighted ? 'bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white shadow-lg shadow-blue-900/20' : 'bg-slate-700 hover:bg-slate-600 text-white' }}">
        Get Started
    </a>
</div>
