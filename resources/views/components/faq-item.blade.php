@props(['question'])

<div x-data="{ open: false }" class="border-b border-gray-200 last:border-0">
    <button @click="open = !open" class="w-full py-6 flex justify-between items-center text-left focus:outline-none rounded-lg group">
        <span class="text-[15px] font-bold text-gray-900">{{ $question }}</span>
        <span class="ml-6 flex items-center">
            <svg class="w-5 h-5 text-gray-400 transform transition-transform duration-200 group-hover:text-black" :class="{'rotate-180': open}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </span>
    </button>
    <div x-show="open" x-collapse x-cloak style="display: none;" class="pb-6 pr-4 md:pr-12">
        <div class="text-[14px] text-gray-500 leading-relaxed font-medium">
            {{ $slot }}
        </div>
    </div>
</div>
