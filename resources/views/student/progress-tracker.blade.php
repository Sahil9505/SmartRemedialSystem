@extends('layouts.student')

@section('page_title', 'Progress Tracker')

@section('content')
<div class="space-y-6 pb-8">

    {{-- AI loading indicator --}}
    <x-ai-indicator
        label="Tracking academic progress..."
        color="teal"
        :hide-after-ms="2000"
    />

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Weekly improvement</p>
                <p class="mt-3 text-4xl font-black text-white">{{ number_format($tracker['weeklyImprovement'] ?? 0, 1) }}%</p>
            </article>
            <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Radial progress</p>
                <p class="mt-3 text-4xl font-black text-white">{{ $tracker['radialScore'] ?? 0 }}%</p>
            </article>
            <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Marks trend points</p>
                <p class="mt-3 text-4xl font-black text-white">{{ count($tracker['marksTrendValues'] ?? []) }}</p>
            </article>
            <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Attendance trend points</p>
                <p class="mt-3 text-4xl font-black text-white">{{ count($tracker['attendanceTrendValues'] ?? []) }}</p>
            </article>
        </section>

        <section class="grid gap-6 xl:grid-cols-2">
            <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-teal-300">Marks trend</p>
                <div class="mt-5 h-80 relative">
                    {{-- Marks chart skeleton --}}
                    <div id="marks-chart-skeleton" class="absolute inset-0 flex items-end gap-2 pb-4 px-2">
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:55%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:70%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:45%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:80%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:60%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:90%"></div>
                    </div>
                    <canvas id="marksTrendChart"></canvas>
                </div>
            </article>
            <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-green-300">Attendance trend</p>
                <div class="mt-5 h-80 relative">
                    {{-- Attendance chart skeleton --}}
                    <div id="attendance-chart-skeleton" class="absolute inset-0 flex items-end gap-2 pb-4 px-2">
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:80%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:65%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:90%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:50%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:75%"></div>
                    </div>
                    <canvas id="attendanceTrendChart"></canvas>
                </div>
            </article>
        </section>

        <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-teal-300">Subject growth</p>
            <h3 class="mt-2 text-xl font-semibold text-white">Recovery momentum by subject</h3>
            <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($tracker['subjectGrowth'] ?? [] as $subject)
                    <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                        <p class="font-semibold text-white">{{ $subject['subject_name'] }}</p>
                        <p class="mt-1 text-sm text-slate-400">Average: {{ number_format($subject['average'], 1) }}%</p>
                        <p class="mt-2 text-sm text-green-300">Growth: +{{ number_format($subject['growth'], 1) }}%</p>
                    </div>
                @empty
                    <x-empty-state
                        color="teal"
                        title="No growth data yet"
                        message="Subject growth momentum is calculated from your mark history. Data will populate here once enough assessments have been recorded."
                        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />'
                        class="md:col-span-2 xl:col-span-3"
                    />
                @endforelse
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function removeSkeleton(id) {
            var el = document.getElementById(id);
            if (!el) return;
            el.style.transition = 'opacity 0.3s';
            el.style.opacity = '0';
            setTimeout(function(){ el.remove(); }, 300);
        }

        const marksCtx = document.getElementById('marksTrendChart')?.getContext('2d');
        if (marksCtx) {
            new Chart(marksCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($tracker['marksTrendLabels'] ?? []) !!},
                    datasets: [{
                        label: 'Marks %',
                        data: {!! json_encode($tracker['marksTrendValues'] ?? []) !!},
                        borderColor: '#14b8a6',
                        backgroundColor: 'rgba(20,184,166,0.12)',
                        tension: 0.4,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.06)' } },
                        y: { beginAtZero: true, max: 100, ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.06)' } }
                    }
                }
            });
            removeSkeleton('marks-chart-skeleton');
        }

        const attendanceCtx = document.getElementById('attendanceTrendChart')?.getContext('2d');
        if (attendanceCtx) {
            new Chart(attendanceCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($tracker['attendanceTrendLabels'] ?? []) !!},
                    datasets: [{
                        label: 'Attendance %',
                        data: {!! json_encode($tracker['attendanceTrendValues'] ?? []) !!},
                        backgroundColor: 'rgba(34,197,94,0.8)',
                        borderRadius: 14,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.06)' } },
                        y: { beginAtZero: true, max: 100, ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.06)' } }
                    }
                }
            });
            removeSkeleton('attendance-chart-skeleton');
        }
    </script>
@endsection