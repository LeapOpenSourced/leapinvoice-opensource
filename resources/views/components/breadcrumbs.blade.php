@props([
    'items' => [], // [['label' => 'Dashboard', 'url' => route('dashboard')], ...]
])

<nav class="flex items-center text-sm text-slate-500 p-5" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-2">
        @foreach ($items as $index => $item)
            <li class="inline-flex items-center">
                @if ($index > 0)
                    <svg class="w-4 h-4 mx-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                @endif

                @if (!empty($item['url']))
                    <a href="{{ $item['url'] }}"
                        class="inline-flex items-center gap-1 hover:text-slate-900 transition-colors">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="font-medium text-slate-900 truncate max-w-[180px]">
                        {{ $item['label'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
