@if ($paginator->hasPages())
<nav role="navigation" aria-label="Pagination" class="flex flex-col sm:flex-row items-center justify-between gap-4 px-1 py-2">

    {{-- Result summary --}}
    <p class="text-xs text-slate-500 shrink-0">
        Showing
        <span class="font-semibold text-slate-300">{{ $paginator->firstItem() }}</span>
        &ndash;
        <span class="font-semibold text-slate-300">{{ $paginator->lastItem() }}</span>
        of
        <span class="font-semibold text-slate-300">{{ $paginator->total() }}</span>
        results
    </p>

    {{-- Page buttons --}}
    <div class="flex items-center gap-1">

        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="inline-flex items-center justify-center h-8 w-8 rounded-xl border border-white/5 bg-white/3 text-slate-600 cursor-not-allowed select-none">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center h-8 w-8 rounded-xl border border-white/10 bg-white/5 text-slate-300 hover:bg-indigo-500/15 hover:border-indigo-500/30 hover:text-indigo-300 transition-all duration-150" aria-label="Previous page">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
        @endif

        {{-- Page numbers --}}
        @foreach ($elements as $element)
            {{-- Separator --}}
            @if (is_string($element))
                <span class="inline-flex items-center justify-center h-8 w-8 rounded-xl text-slate-500 text-xs font-semibold select-none">
                    &hellip;
                </span>
            @endif

            {{-- Page links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="inline-flex items-center justify-center h-8 w-8 rounded-xl border border-indigo-500/30 bg-indigo-500/15 text-indigo-300 text-xs font-bold shadow-sm shadow-indigo-500/10 select-none">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}" class="inline-flex items-center justify-center h-8 w-8 rounded-xl border border-white/8 bg-white/4 text-slate-400 text-xs font-semibold hover:bg-indigo-500/10 hover:border-indigo-500/20 hover:text-indigo-300 transition-all duration-150">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center h-8 w-8 rounded-xl border border-white/10 bg-white/5 text-slate-300 hover:bg-indigo-500/15 hover:border-indigo-500/30 hover:text-indigo-300 transition-all duration-150" aria-label="Next page">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @else
            <span class="inline-flex items-center justify-center h-8 w-8 rounded-xl border border-white/5 bg-white/3 text-slate-600 cursor-not-allowed select-none">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </span>
        @endif
    </div>
</nav>
@endif
