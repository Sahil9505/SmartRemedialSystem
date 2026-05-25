@props(['items' => []])

@if(!empty($items))
    <nav class="flex items-center space-x-2 text-xs font-bold tracking-wider text-slate-400 uppercase font-sans" aria-label="Breadcrumb">
        @foreach($items as $index => $item)
            @if($index > 0)
                <svg class="h-3 w-3 text-slate-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            @endif
            @if($index === count($items) - 1 || empty($item['url']) || $item['url'] === '#')
                <span class="text-sky-400 truncate">{{ $item['label'] }}</span>
            @else
                <a href="{{ $item['url'] }}" class="hover:text-white transition duration-150 truncate">{{ $item['label'] }}</a>
            @endif
        @endforeach
    </nav>
@endif
