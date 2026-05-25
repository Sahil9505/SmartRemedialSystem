{{--
  AI Processing Indicator Component
  Shows animated "Analyzing..." message for AI-heavy sections.
  Auto-hides after $hideAfterMs milliseconds (default: 2400).

  Props:
    $label      - The label text shown (e.g. "Analyzing learning profile...")
    $color      - indigo | teal | amber (default: indigo)
    $hideAfterMs - milliseconds before auto-hide (default: 2400, 0 = never)
    $id         - unique HTML id (auto-generated if empty)
--}}
@props([
    'label'       => 'Processing...',
    'color'       => 'indigo',
    'hideAfterMs' => 2400,
    'id'          => null,
])

@php
$uid = $id ?? 'ai-indicator-' . uniqid();
$colorMap = [
    'indigo' => ['bg' => 'bg-indigo-500/10', 'border' => 'border-indigo-500/20', 'text' => 'text-indigo-300', 'dot' => 'bg-indigo-400'],
    'teal'   => ['bg' => 'bg-teal-500/10',   'border' => 'border-teal-500/20',   'text' => 'text-teal-300',   'dot' => 'bg-teal-400'],
    'amber'  => ['bg' => 'bg-amber-500/10',  'border' => 'border-amber-500/20',  'text' => 'text-amber-300',  'dot' => 'bg-amber-400'],
];
$c = $colorMap[$color] ?? $colorMap['indigo'];
@endphp

<div
    id="{{ $uid }}"
    class="flex items-center gap-3 rounded-2xl border {{ $c['border'] }} {{ $c['bg'] }} px-4 py-3 text-xs font-semibold {{ $c['text'] }} transition-all duration-500"
    style="opacity:1"
>
    {{-- Spinning brain / AI icon --}}
    <svg class="h-4 w-4 shrink-0 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
    </svg>
    <span>{{ $label }}</span>
    {{-- Animated dot trail --}}
    <span class="flex items-center gap-0.5 ml-auto">
        <span class="ai-dot h-1.5 w-1.5 rounded-full {{ $c['dot'] }} inline-block"></span>
        <span class="ai-dot h-1.5 w-1.5 rounded-full {{ $c['dot'] }} inline-block"></span>
        <span class="ai-dot h-1.5 w-1.5 rounded-full {{ $c['dot'] }} inline-block"></span>
    </span>
</div>

@if($hideAfterMs > 0)
<script>
(function(){
    var el = document.getElementById('{{ $uid }}');
    if (!el) return;
    setTimeout(function(){
        el.style.opacity  = '0';
        el.style.maxHeight = '0';
        el.style.paddingTop = '0';
        el.style.paddingBottom = '0';
        el.style.marginTop = '0';
        el.style.marginBottom = '0';
        el.style.overflow = 'hidden';
        setTimeout(function(){ el.remove(); }, 500);
    }, {{ $hideAfterMs }});
})();
</script>
@endif
