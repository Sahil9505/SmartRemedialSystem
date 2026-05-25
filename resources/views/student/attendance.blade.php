@extends('layouts.student')

@section('page_title', 'My Attendance')

@section('content')
@php
    $attendanceSummary  = $attendanceSummary ?? [];
    $attendanceProgress = (int) round($attendanceSummary['progress'] ?? $overallAttendance ?? 0);
    $subjectAttendance  = $subjectAttendance ?? [];
@endphp

<div class="space-y-8 pb-8">

    {{-- ── Page Header ─────────────────────────────────────────────────── --}}
    <div class="space-y-2">
        <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-sky-400"></span>
            My Attendance
        </div>
        <h1 class="text-3xl font-black tracking-tight text-white">Attendance Overview</h1>
        <p class="text-sm text-slate-400">Track your subject-wise attendance and identify areas that need improvement.</p>
    </div>

    {{-- ── Overall Attendance Hero Card ────────────────────────────────── --}}
    @if (! empty($attendanceSummary))
        <div class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
            {{-- Circular progress --}}
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-xl space-y-4">
                        <div class="inline-flex items-center rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-sky-200">
                            Overall Attendance
                        </div>
                        <div>
                            <h2 class="text-2xl font-black tracking-tight text-white">Your Attendance Summary</h2>
                            <p class="mt-2 text-sm leading-7 text-slate-300">{{ $attendanceSummary['summaryText'] ?? 'Your attendance data is loading.' }}</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center gap-2 rounded-full border px-3 py-2 text-sm font-semibold {{ $attendanceSummary['statusColor'] ?? 'border-sky-400/20 bg-sky-400/10 text-sky-300' }}">
                                <span class="h-2.5 w-2.5 rounded-full {{ $attendanceSummary['statusIndicator'] ?? 'bg-sky-400' }}"></span>
                                {{ $attendanceSummary['attendanceStatus'] ?? 'Calculating' }}
                            </span>
                            <span class="rounded-full border border-white/10 bg-white/5 px-3 py-2 text-sm text-slate-300">
                                {{ number_format($attendanceSummary['overallAttendance'] ?? 0, 1) }}% overall
                            </span>
                        </div>
                        <div class="flex flex-wrap gap-4 text-sm text-slate-400">
                            <span class="text-emerald-300">✓ <strong>{{ $attendanceSummary['presentClasses'] ?? 0 }}</strong> classes attended</span>
                            <span class="text-rose-300">✗ <strong>{{ $attendanceSummary['absentClasses'] ?? 0 }}</strong> classes absent</span>
                        </div>
                    </div>

                    {{-- Circular progress indicator --}}
                    <div class="relative mx-auto flex h-52 w-52 flex-shrink-0 items-center justify-center lg:mx-0">
                        <div class="absolute inset-0 rounded-full bg-slate-950/70 ring-1 ring-white/10"></div>
                        <div class="absolute inset-4 rounded-full bg-slate-900/95 shadow-inner shadow-slate-950/40"></div>
                        <div class="absolute inset-0 rounded-full"
                             style="background: conic-gradient(from 180deg,
                                    {{ $attendanceProgress >= 75 ? 'rgba(16,185,129,0.95)' : ($attendanceProgress >= 60 ? 'rgba(245,158,11,0.95)' : 'rgba(239,68,68,0.95)') }}
                                    0% {{ $attendanceProgress }}%,
                                    rgba(15,23,42,0.28) {{ $attendanceProgress }}% 100%);">
                        </div>
                        <div class="absolute inset-6 rounded-full border border-white/5 bg-slate-950/80"></div>
                        <div class="relative text-center">
                            <p class="text-5xl font-black text-white">{{ number_format($attendanceSummary['overallAttendance'] ?? 0, 1) }}%</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Overall</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- AI Suggestions panel --}}
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-cyan-300">AI Suggestions</p>
                <h3 class="mt-2 text-lg font-semibold text-white">Recommended next steps</h3>
                <div class="mt-4 space-y-3">
                    @forelse (($attendanceSummary['aiSuggestions'] ?? []) as $suggestion)
                        <div class="flex gap-3 rounded-2xl border border-white/10 bg-slate-900/70 p-4 text-sm leading-6 text-slate-300">
                            <span class="mt-0.5 h-2 w-2 flex-shrink-0 rounded-full bg-cyan-400"></span>
                            {{ $suggestion }}
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-white/10 p-4 text-center text-sm text-slate-500">
                            No suggestions yet. Keep attending regularly!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    {{-- ── Subject-wise Attendance Cards (with progress bars) ───────────── --}}
    <div>
        <div class="mb-4 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-slate-400">Subject-wise Breakdown</p>
                <h2 class="mt-1 text-xl font-black text-white">Attendance by Subject</h2>
            </div>
            @if (! empty($subjectAttendance))
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-semibold text-slate-400">
                    {{ count($subjectAttendance) }} subject{{ count($subjectAttendance) !== 1 ? 's' : '' }}
                </span>
            @endif
        </div>

        @if (! empty($subjectAttendance))
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($subjectAttendance as $attendance)
                    @php
                        $pct     = (float) $attendance['attendance_percentage'];
                        $color   = $pct >= 75 ? 'emerald' : ($pct >= 60 ? 'amber' : 'rose');
                        $label   = $pct >= 75 ? 'Healthy' : ($pct >= 60 ? 'Warning' : 'Critical');
                        $barW    = min(100, max(0, $pct));
                    @endphp
                    <div class="group rounded-3xl border
                                {{ $color === 'emerald' ? 'border-emerald-400/10 bg-emerald-400/[0.03] hover:border-emerald-400/20'
                                   : ($color === 'amber' ? 'border-amber-400/10 bg-amber-400/[0.03] hover:border-amber-400/20'
                                   : 'border-rose-400/10 bg-rose-400/[0.03] hover:border-rose-400/20') }}
                                p-5 shadow-xl backdrop-blur transition">

                        {{-- Subject name + badge --}}
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex-1 min-w-0">
                                <p class="truncate text-base font-bold text-white">{{ $attendance['subject_name'] }}</p>
                                <p class="text-xs text-slate-500">{{ $attendance['subject_code'] ?? '' }}</p>
                            </div>
                            <span class="flex-shrink-0 rounded-full border px-2.5 py-1 text-xs font-bold
                                         {{ $color === 'emerald' ? 'border-emerald-400/30 bg-emerald-400/10 text-emerald-300'
                                            : ($color === 'amber' ? 'border-amber-400/30 bg-amber-400/10 text-amber-300'
                                            : 'border-rose-400/30 bg-rose-400/10 text-rose-300') }}">
                                {{ $label }}
                            </span>
                        </div>

                        {{-- Attendance fraction --}}
                        <div class="mt-4 flex items-baseline gap-1">
                            <span class="text-3xl font-black
                                         {{ $color === 'emerald' ? 'text-emerald-300' : ($color === 'amber' ? 'text-amber-300' : 'text-rose-300') }}">
                                {{ number_format($pct, 1) }}%
                            </span>
                        </div>

                        <p class="mt-1 text-sm text-slate-400">
                            <span class="font-semibold text-white">{{ $attendance['attended_classes'] }}</span>
                            /
                            {{ $attendance['total_classes'] }} classes attended
                        </p>

                        {{-- Progress bar --}}
                        <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-white/10">
                            <div class="h-full rounded-full transition-all duration-500
                                         {{ $color === 'emerald' ? 'bg-emerald-400' : ($color === 'amber' ? 'bg-amber-400' : 'bg-rose-400') }}"
                                 style="width: {{ $barW }}%">
                            </div>
                        </div>

                        {{-- 75% threshold marker hint --}}
                        <p class="mt-2 text-xs {{ $pct >= 75 ? 'text-emerald-500' : 'text-slate-500' }}">
                            @if ($pct >= 75)
                                ✓ Above 75% requirement
                            @elseif ($pct >= 60)
                                {{ number_format(75 - $pct, 1) }}% more needed to reach 75%
                            @else
                                ⚠ Critically low — remedial attention needed
                            @endif
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-3xl border border-dashed border-white/10 bg-white/5 p-10 text-center">
                <svg class="mx-auto mb-3 h-12 w-12 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                <p class="text-sm text-slate-400">No subject attendance recorded yet.</p>
                <p class="mt-1 text-xs text-slate-500">Your teacher will mark attendance for each subject session.</p>
            </div>
        @endif
    </div>

    {{-- ── Monthly Trend Chart ──────────────────────────────────────────── --}}
    @if (! empty($monthlyLabels))
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-sky-300">Monthly Trend</p>
                    <h3 class="mt-1 text-xl font-semibold text-white">Attendance History</h3>
                </div>
            </div>
            <div class="h-64">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>
    @endif

    {{-- ── Quick Stats ──────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Overall Attendance</p>
            <p class="mt-2 text-2xl font-black text-white">{{ number_format($overallAttendance ?? 0, 1) }}%</p>
        </div>
        <div class="rounded-3xl border border-emerald-400/10 bg-emerald-400/5 p-5 shadow-xl backdrop-blur">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-400">Classes Present</p>
            <p class="mt-2 text-2xl font-black text-emerald-300">{{ $presentClasses ?? 0 }}</p>
        </div>
        <div class="rounded-3xl border border-rose-400/10 bg-rose-400/5 p-5 shadow-xl backdrop-blur">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-rose-400">Classes Absent</p>
            <p class="mt-2 text-2xl font-black text-rose-300">{{ $absentClasses ?? 0 }}</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Status</p>
            <p class="mt-2 text-2xl font-black text-white">{{ $attendanceSummary['attendanceStatus'] ?? 'N/A' }}</p>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('attendanceChart')?.getContext('2d');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyLabels ?? []) !!},
                datasets: [{
                    label: 'Attendance %',
                    data: {!! json_encode($monthlyAttendance ?? []) !!},
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16,185,129,0.08)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#065f46',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ctx.parsed.y.toFixed(1) + '%'
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: '#94a3b8' },
                        grid: { color: 'rgba(255,255,255,0.06)' }
                    },
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            color: '#94a3b8',
                            callback: v => v + '%'
                        },
                        grid: { color: 'rgba(255,255,255,0.06)' }
                    }
                }
            }
        });
    }
});
</script>
@endsection