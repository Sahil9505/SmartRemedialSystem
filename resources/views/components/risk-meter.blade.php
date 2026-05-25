@props(['score' => 0])

@php
    $s = (float) $score;
    if ($s <= 25) {
        $color = 'bg-emerald-400';
        $label = 'Low';
    } elseif ($s <= 50) {
        $color = 'bg-yellow-400';
        $label = 'Medium';
    } elseif ($s <= 75) {
        $color = 'bg-orange-400';
        $label = 'High';
    } else {
        $color = 'bg-rose-500';
        $label = 'Critical';
    }
@endphp

<div class="flex items-center gap-3">
    <div class="w-36">
        <div class="relative h-3 w-full rounded-full bg-slate-800 overflow-hidden">
            <div class="h-full {{ $color }}" style="width: {{ $s }}%"></div>
        </div>
        <div class="mt-1 text-xs text-slate-400">Risk: {{ round($s) }}%</div>
    </div>
    <div class="text-xs font-bold {{ $s > 75 ? 'text-rose-400' : ($s > 50 ? 'text-orange-400' : ($s > 25 ? 'text-yellow-400' : 'text-emerald-400')) }}">{{ strtoupper($label) }}</div>
</div>
