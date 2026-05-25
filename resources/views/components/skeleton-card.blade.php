{{--
  Skeleton Card Component
  Props:
    $lines  - number of text lines to show (default 3)
    $height - height class for the main block (default h-5)
    $wide   - whether the first line should be wide (default true)
    $avatar - show a circular avatar skeleton on the left (default false)
--}}
@props([
    'lines'  => 3,
    'height' => 'h-5',
    'wide'   => true,
    'avatar' => false,
])

<div class="rounded-2xl border border-white/5 bg-slate-900/50 p-5 animate-pulse">
    <div class="flex items-start gap-4">
        @if($avatar)
            <div class="sk-shimmer h-10 w-10 rounded-xl shrink-0"></div>
        @endif
        <div class="flex-1 space-y-3">
            {{-- First "title" line --}}
            <div class="sk-shimmer {{ $height }} {{ $wide ? 'w-3/4' : 'w-1/2' }} rounded-lg"></div>
            {{-- Body lines --}}
            @for($i = 1; $i < $lines; $i++)
                <div class="sk-shimmer h-3 {{ $i % 2 === 0 ? 'w-4/5' : 'w-2/3' }} rounded-lg"></div>
            @endfor
        </div>
    </div>
</div>
