{{--
  Empty State Component
  Props:
    $icon     - SVG path(s) as raw HTML string
    $title    - Short heading (required)
    $message  - Supportive description (required)
    $color    - tailwind color name: indigo | teal | green | amber | rose | slate (default: slate)
    $href     - optional CTA URL
    $cta      - optional CTA label
--}}
@props([
    'icon'    => null,
    'title'   => 'Nothing here yet',
    'message' => 'Data will appear here once it becomes available.',
    'color'   => 'slate',
    'href'    => null,
    'cta'     => null,
])

@php
$colorMap = [
    'indigo' => ['bg' => 'bg-indigo-500/10', 'icon' => 'text-indigo-400', 'border' => 'border-indigo-500/20', 'btn' => 'bg-indigo-500/10 border-indigo-500/20 text-indigo-300 hover:bg-indigo-500/20'],
    'teal'   => ['bg' => 'bg-teal-500/10',   'icon' => 'text-teal-400',   'border' => 'border-teal-500/20',   'btn' => 'bg-teal-500/10 border-teal-500/20 text-teal-300 hover:bg-teal-500/20'],
    'green'  => ['bg' => 'bg-green-500/10',  'icon' => 'text-green-400',  'border' => 'border-green-500/20',  'btn' => 'bg-green-500/10 border-green-500/20 text-green-300 hover:bg-green-500/20'],
    'amber'  => ['bg' => 'bg-amber-500/10',  'icon' => 'text-amber-400',  'border' => 'border-amber-500/20',  'btn' => 'bg-amber-500/10 border-amber-500/20 text-amber-300 hover:bg-amber-500/20'],
    'rose'   => ['bg' => 'bg-rose-500/10',   'icon' => 'text-rose-400',   'border' => 'border-rose-500/20',   'btn' => 'bg-rose-500/10 border-rose-500/20 text-rose-300 hover:bg-rose-500/20'],
    'slate'  => ['bg' => 'bg-white/5',       'icon' => 'text-slate-400',  'border' => 'border-white/10',      'btn' => 'bg-white/5 border-white/10 text-slate-300 hover:bg-white/10'],
];
$c = $colorMap[$color] ?? $colorMap['slate'];
@endphp

<div class="flex flex-col items-center justify-center rounded-2xl border border-dashed {{ $c['border'] }} bg-slate-950/30 px-6 py-10 text-center">
    @if($icon)
        <div class="flex h-12 w-12 items-center justify-center rounded-2xl {{ $c['bg'] }} {{ $c['icon'] }} mb-4">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                {!! $icon !!}
            </svg>
        </div>
    @endif
    <p class="text-sm font-semibold text-white">{{ $title }}</p>
    <p class="mt-1.5 max-w-xs text-xs leading-relaxed text-slate-400">{{ $message }}</p>
    @if($href && $cta)
        <a href="{{ $href }}" class="mt-4 inline-flex items-center gap-1.5 rounded-xl border px-4 py-2 text-xs font-bold transition {{ $c['btn'] }}">
            {{ $cta }} &rarr;
        </a>
    @endif
</div>
