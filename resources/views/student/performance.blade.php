@extends('layouts.student')

@section('page_title', 'My Performance')

@section('content')
<div class="space-y-8 pb-8">
        <!-- Stats Cards -->
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Overall Score</p>
                <p class="mt-3 text-3xl font-bold text-white">{{ number_format($performanceScore ?? 0, 1) }}%</p>
                <p class="mt-2 text-xs text-slate-500">Performance index</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Average Marks</p>
                <p class="mt-3 text-3xl font-bold text-white">{{ number_format($marksAverage ?? 0, 1) }}%</p>
                <p class="mt-2 text-xs text-slate-500">Across subjects</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Attendance</p>
                <p class="mt-3 text-3xl font-bold text-white">{{ number_format($attendancePercentage ?? 0, 1) }}%</p>
                <p class="mt-2 text-xs text-slate-500">Overall presence</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Assignments</p>
                <p class="mt-3 text-3xl font-bold text-white">{{ number_format($assignmentsAverage ?? 0, 1) }}%</p>
                <p class="mt-2 text-xs text-slate-500">Completion rate</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Quiz Score</p>
                <p class="mt-3 text-3xl font-bold text-white">{{ number_format($quizzesAverage ?? 0, 1) }}%</p>
                <p class="mt-2 text-xs text-slate-500">Quick checks</p>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid gap-8 xl:grid-cols-3">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Performance history</p>
                <h3 class="mt-2 text-xl font-semibold text-white">Monthly trend</h3>
                <div class="mt-6 h-80">
                    <canvas id="performanceChart"></canvas>
                </div>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Category breakdown</p>
                <h3 class="mt-2 text-xl font-semibold text-white">Score distribution</h3>
                <div class="mt-6 h-80">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Comparison chart</p>
                <h3 class="mt-2 text-xl font-semibold text-white">Subject averages</h3>
                <div class="mt-6 h-80">
                    <canvas id="comparisonChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Subject-wise Breakdown -->
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Subjects</p>
            <h3 class="mt-2 text-xl font-semibold text-white">Performance by subject</h3>
            <div class="mt-6 overflow-x-auto">
                <table class="w-full min-w-full divide-y divide-white/10">
                    <thead class="bg-slate-900/70">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-slate-400">Subject</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase text-slate-400">Marks</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase text-slate-400">Internal</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase text-slate-400">Quiz</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase text-slate-400">Attendance</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase text-slate-400">Assignments</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase text-slate-400">Average</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($subjectPerformance ?? [] as $subject)
                            <tr class="hover:bg-white/5">
                                <td class="px-6 py-4 text-sm font-medium text-white">{{ $subject['name'] }}</td>
                                @if($subject['has_data'] ?? true)
                                    <td class="px-6 py-4 text-center text-sm">
                                        <span class="font-semibold {{ $subject['marks'] >= 70 ? 'text-emerald-300' : ($subject['marks'] >= 50 ? 'text-yellow-300' : 'text-red-300') }}">
                                            {{ number_format($subject['marks'], 1) }}%
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-sm">
                                        <span class="font-semibold {{ $subject['internal'] >= 70 ? 'text-emerald-300' : ($subject['internal'] >= 50 ? 'text-yellow-300' : 'text-red-300') }}">
                                            {{ number_format($subject['internal'], 1) }}%
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-sm">
                                        <span class="font-semibold {{ $subject['quiz'] >= 70 ? 'text-emerald-300' : ($subject['quiz'] >= 50 ? 'text-yellow-300' : 'text-red-300') }}">
                                            {{ number_format($subject['quiz'], 1) }}%
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-sm">
                                        <span class="font-semibold {{ $subject['attendance'] >= 75 ? 'text-emerald-300' : ($subject['attendance'] >= 50 ? 'text-yellow-300' : 'text-red-300') }}">
                                            {{ number_format($subject['attendance'], 1) }}%
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-sm">
                                        <span class="font-semibold {{ $subject['assignments'] >= 70 ? 'text-emerald-300' : ($subject['assignments'] >= 50 ? 'text-yellow-300' : 'text-red-300') }}">
                                            {{ number_format($subject['assignments'], 1) }}%
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-sm font-bold text-white">
                                        {{ number_format($subject['average'], 1) }}%
                                    </td>
                                @else
                                    <td colspan="6" class="px-6 py-4 text-center text-sm font-semibold text-amber-300">No records yet</td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center text-sm text-slate-400">No performance data available yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Performance Chart
        const perfCtx = document.getElementById('performanceChart')?.getContext('2d');
        if (perfCtx) {
            new Chart(perfCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($monthlyLabels ?? []) !!},
                    datasets: [{
                        label: 'Performance Score (%)',
                        data: {!! json_encode($monthlyValues ?? []) !!},
                        borderColor: '#0ea5e9',
                        backgroundColor: 'rgba(14, 165, 233, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 5,
                        pointBackgroundColor: '#0ea5e9'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, max: 100, grid: { color: 'rgba(255, 255, 255, 0.1)' } }
                    }
                }
            });
        }

        // Category Chart
        const catCtx = document.getElementById('categoryChart')?.getContext('2d');
        if (catCtx) {
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Marks', 'Attendance', 'Assignments', 'Quizzes', 'Internal'],
                    datasets: [{
                        data: [{{ $marksAverage ?? 0 }}, {{ $attendancePercentage ?? 0 }}, {{ $assignmentsAverage ?? 0 }}, {{ $quizzesAverage ?? 0 }}, {{ $internalAverage ?? 0 }}],
                        backgroundColor: ['#3b82f6', '#8b5cf6', '#ec4899', '#14b8a6', '#f59e0b'],
                        borderColor: 'rgba(15, 23, 42, 1)',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { color: '#cbd5e1' } } }
                }
            });
        }

        const comparisonCtx = document.getElementById('comparisonChart')?.getContext('2d');
        if (comparisonCtx) {
            new Chart(comparisonCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($comparisonLabels ?? []) !!},
                    datasets: [{
                        label: 'Average %',
                        data: {!! json_encode($comparisonValues ?? []) !!},
                        backgroundColor: 'rgba(56, 189, 248, 0.85)',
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
        }
    </script>
@endsection
