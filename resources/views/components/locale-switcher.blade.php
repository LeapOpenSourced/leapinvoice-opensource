@props(['style' => 'default']) {{-- default style if none passed --}}

@php
    $isSidebar = $style === 'sidebar';
@endphp

<div x-data="{ open: false }" class="{{ $isSidebar ? 'relative w-full' : 'relative' }}">
    <!-- Trigger -->
    <button @click="open = !open"
        class="flex items-center gap-2 px-2 py-1 rounded-xl transition
               {{ $isSidebar
                   ? 'w-full justify-start bg-slate-800 text-slate-300 hover:bg-slate-700'
                   : 'bg-white border shadow-sm hover:bg-gray-50' }}">
        <span class="text-base emoji">{!! $flags[$current] !!}</span>
        <span class="uppercase text-xs font-medium">{{ $current }}</span>
        <svg class="w-3 h-3 {{ $isSidebar ? 'text-slate-300' : 'text-gray-500' }}" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <!-- Dropdown -->
    <div x-show="open" @click.outside="open = false" x-transition x-cloak
        class="absolute right-0 mt-1 w-28 rounded-xl shadow-lg z-50
                {{ $isSidebar ? 'bg-slate-800 border-slate-700' : 'bg-white border' }}">
        @php
            $routeName = request()->route()?->getName();
            $params = request()->route()?->parameters() ?? [];
        @endphp

        @foreach ($locales as $locale)
            <a href="{{ $routeName ? route($routeName, array_merge($params, ['locale' => $locale])) : url($locale) }}"
                class="flex items-center gap-1 px-3 py-1 text-xs transition
                      {{ $isSidebar
                          ? ($locale === $current
                              ? 'bg-teal-600 text-white'
                              : 'hover:bg-slate-700 text-slate-300')
                          : ($locale === $current
                              ? 'bg-teal-600 text-white'
                              : 'hover:bg-gray-100 text-gray-700') }}">
                <span class="text-base emoji">{{ $flags[$locale] ?? '🌐' }}</span>
                <span class="uppercase">{{ $locale }}</span>
            </a>
        @endforeach
    </div>
</div>
