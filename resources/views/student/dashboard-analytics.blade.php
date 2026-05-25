@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Performance Analytics')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">My Performance Dashboard</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Your personalized learning analytics and AI recommendations.</p>
            </div>
        </div>
    </div>
</div>

@php
    $attendanceSummary = $attendanceSummary ?? [];
@endphp

<!-- Overview Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Overall Attendance -->
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur-xl hover:border-cyan-500/30 hover:bg-white/10 transition duration-300">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sky-400 text-sm font-semibold tracking-wider uppercase">Overall Attendance</p>
                <p class="text-4xl font-black text-white mt-3">{{ $performanceSummary->overall_attendance_percentage ?? 0 }}%</p>
                <p class="text-sky-300 text-xs mt-2 font-medium bg-sky-500/10 px-2.5 py-1 rounded-full border border-sky-500/20 inline-block">{{ $performanceSummary->attendance_status ?? 'N/A' }}</p>
            </div>
            <div class="p-3 bg-sky-500/10 text-sky-400 rounded-2xl border border-sky-500/20 shadow-inner">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Overall Marks -->
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur-xl hover:border-emerald-500/30 hover:bg-white/10 transition duration-300">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-emerald-400 text-sm font-semibold tracking-wider uppercase">Overall Marks</p>
                <p class="text-4xl font-black text-white mt-3">{{ $performanceSummary->overall_marks_percentage ?? 0 }}%</p>
                <p class="text-emerald-300 text-xs mt-2 font-medium bg-emerald-500/10 px-2.5 py-1 rounded-full border border-emerald-500/20 inline-block">{{ $performanceSummary->performance_category ?? 'N/A' }}</p>
            </div>
            <div class="p-3 bg-emerald-500/10 text-emerald-400 rounded-2xl border border-emerald-500/20 shadow-inner">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- GPA -->
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur-xl hover:border-purple-500/30 hover:bg-white/10 transition duration-300">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-purple-400 text-sm font-semibold tracking-wider uppercase">GPA Score</p>
                <p class="text-4xl font-black text-white mt-3">{{ $performanceSummary->gpa ?? 0 }}/4.0</p>
                <p class="text-purple-300 text-xs mt-2 font-medium bg-purple-500/10 px-2.5 py-1 rounded-full border border-purple-500/20 inline-block">Grade Point Average</p>
            </div>
            <div class="p-3 bg-purple-500/10 text-purple-400 rounded-2xl border border-purple-500/20 shadow-inner">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Weak Subjects -->
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur-xl hover:border-rose-500/30 hover:bg-white/10 transition duration-300">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-rose-400 text-sm font-semibold tracking-wider uppercase">Areas to Improve</p>
                <p class="text-4xl font-black text-white mt-3">{{ $performanceSummary->weak_subjects_count ?? 0 }}</p>
                <p class="text-rose-300 text-xs mt-2 font-medium bg-rose-500/10 px-2.5 py-1 rounded-full border border-rose-500/20 inline-block">{{ $performanceSummary->is_slow_learner ? 'Slow Learner Program Active' : 'On Track' }}</p>
            </div>
            <div class="p-3 bg-rose-500/10 text-rose-400 rounded-2xl border border-rose-500/20 shadow-inner">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Analytics Section -->
<div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl p-6 md:p-8 shadow-2xl mb-8">
    <div class="flex items-center justify-between mb-6 pb-6 border-b border-white/10">
        <h2 class="text-2xl font-bold text-white flex items-center">
            <span class="w-1.5 h-8 bg-gradient-to-b from-green-400 to-emerald-400 rounded-full mr-3"></span>
            Overall Attendance Analytics
        </h2>
        <span class="text-xs bg-emerald-900/50 text-emerald-300 px-3 py-1 rounded-full font-semibold border border-emerald-500/30">Live attendance</span>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.05fr_0.95fr]">
        <div class="rounded-2xl border border-white/10 bg-slate-900/40 p-6 shadow-xl shadow-slate-950/20">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-xl space-y-4">
                    <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-emerald-200">
                        Overall Attendance
                    </div>
                    <div>
                        <h3 class="text-3xl font-black tracking-tight text-white">{{ number_format($attendanceSummary['overallAttendance'] ?? 0, 1) }}%</h3>
                        <p class="mt-2 text-sm leading-7 text-slate-300">{{ $attendanceSummary['summaryText'] ?? 'Attendance analytics are loading.' }}</p>
                    </div>
                    <span class="inline-flex items-center gap-2 rounded-full border px-3 py-2 text-sm font-semibold {{ $attendanceSummary['statusColor'] ?? 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300' }}">
                        <span class="h-2.5 w-2.5 rounded-full {{ $attendanceSummary['statusIndicator'] ?? 'bg-emerald-400' }}"></span>
                        {{ $attendanceSummary['attendanceStatus'] ?? 'Calculating' }}
                    </span>
                </div>

                <div class="relative mx-auto flex h-48 w-48 items-center justify-center lg:mx-0">
                    <div class="absolute inset-0 rounded-full bg-slate-950/70 ring-1 ring-white/10"></div>
                    <div class="absolute inset-4 rounded-full bg-slate-900/95 shadow-inner shadow-slate-950/40"></div>
                    <div class="absolute inset-0 rounded-full" style="background: conic-gradient(from 180deg, rgba(16, 185, 129, 0.95) 0% {{ $attendanceSummary['progress'] ?? 0 }}%, rgba(15, 23, 42, 0.28) {{ $attendanceSummary['progress'] ?? 0 }}% 100%);"></div>
                    <div class="absolute inset-6 rounded-full border border-white/5 bg-slate-950/80"></div>
                    <div class="relative text-center">
                        <p class="text-4xl font-black text-white">{{ number_format($attendanceSummary['overallAttendance'] ?? 0, 1) }}%</p>
                        <p class="mt-2 text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Attendance</p>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @forelse (($attendanceSummary['aiSuggestions'] ?? []) as $suggestion)
                    <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4 text-sm leading-6 text-slate-300 shadow-inner">{{ $suggestion }}</div>
                @empty
                    <div class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">No attendance suggestions available yet.</div>
                @endforelse
            </div>
        </div>

        <div class="grid gap-4">
            <div class="rounded-2xl border border-white/10 bg-slate-900/40 p-6 shadow-xl shadow-slate-950/20">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-cyan-300">Monthly trend</p>
                <h3 class="mt-2 text-lg font-bold text-white">Overall attendance graph</h3>
                <div class="mt-5 h-64">
                    <canvas id="attendanceAnalyticsChart"></canvas>
                </div>
            </div>

            <div class="rounded-2xl border border-white/10 bg-slate-900/40 p-6 shadow-xl shadow-slate-950/20">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-amber-300">Weak subject detection</p>
                <h3 class="mt-2 text-lg font-bold text-white">Subjects below target</h3>
                <div class="mt-4 space-y-2">
                    @forelse ($attendanceSummary['weakSubjectLabels'] ?? [] as $index => $label)
                        <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-slate-950/40 px-4 py-3 text-sm text-slate-300">
                            <span>{{ $label }}</span>
                            <span class="text-rose-300 font-bold bg-rose-500/10 px-2 py-0.5 rounded-full border border-rose-500/20">{{ number_format($attendanceSummary['weakSubjectValues'][$index] ?? 0, 1) }}%</span>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">No weak attendance subjects detected.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- AI Recommendations Section -->
<div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl p-6 md:p-8 shadow-2xl mb-8">
    <div class="flex items-center justify-between mb-6 pb-6 border-b border-white/10">
        <h2 class="text-2xl font-bold text-white flex items-center">
            <span class="w-1.5 h-8 bg-gradient-to-b from-cyan-400 to-blue-400 rounded-full mr-3"></span>
            AI-Powered Learning Recommendations
        </h2>
        <span class="text-xs bg-cyan-900/50 text-cyan-300 px-3 py-1 rounded-full font-semibold border border-cyan-500/30">Smart Analytics</span>
    </div>

    @if ($recommendations->isEmpty())
        <div class="text-center py-12">
            <svg class="w-16 h-16 mx-auto mb-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-slate-400 text-lg">No recommendations yet. Keep up your performance!</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($recommendations as $recommendation)
                <div class="bg-slate-900/40 border border-white/10 rounded-2xl p-6 hover:border-cyan-400/50 transition hover:shadow-lg hover:shadow-cyan-500/10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-lg font-bold text-slate-200">{{ $recommendation->title }}</h3>
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full
                                    @if ($recommendation->priority_score >= 80)
                                        bg-red-900/80 text-red-300 border border-red-500/30
                                    @elseif ($recommendation->priority_score >= 60)
                                        bg-yellow-900/80 text-yellow-300 border border-yellow-500/30
                                    @else
                                        bg-blue-900/80 text-blue-300 border border-blue-500/30
                                    @endif
                                ">
                                    Priority: {{ $recommendation->priority_score }}%
                                </span>
                            </div>
                            <p class="text-slate-400 text-sm leading-relaxed">{{ $recommendation->description }}</p>
                        </div>
                    </div>

                    @if ($recommendation->action_steps && count($recommendation->action_steps) > 0)
                        <div class="mt-4 pt-4 border-t border-white/10">
                            <p class="text-slate-300 font-semibold text-sm mb-3">Action Steps:</p>
                            <ul class="space-y-2">
                                @foreach ($recommendation->action_steps as $index => $step)
                                    <li class="flex items-start text-slate-400 text-sm">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-cyan-900/50 text-cyan-300 text-xs font-bold mr-3 flex-shrink-0">
                                            {{ $index + 1 }}
                                        </span>
                                        <span class="leading-relaxed">{{ $step }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-white/5">
                        <span class="text-xs text-slate-500 font-semibold uppercase tracking-wider">{{ $recommendation->recommendation_type }}</span>
                        <form action="{{ route('student.recommendations.resolve', $recommendation) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 transition duration-150">Mark as Done →</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Subject Performance Cards -->
<div class="mb-8">
    <h2 class="text-2xl font-bold text-white mb-4 flex items-center">
        <span class="w-1.5 h-6 bg-gradient-to-b from-blue-400 to-cyan-300 rounded-full mr-3"></span>
        Subject-wise Performance
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($subjectWiseMarks as $subject)
            <div class="bg-slate-900/40 border border-white/10 rounded-2xl p-6 hover:border-blue-400/50 transition">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-slate-200">{{ $subject['subject_name'] }}</h3>
                        <p class="text-slate-400 text-xs mt-1">Grade: <span class="bg-slate-800 px-2 py-0.5 rounded border border-white/5 text-slate-300 font-bold ml-1">{{ $subject['grade'] ?? '--' }}</span></p>
                    </div>
                    <span class="text-2xl font-black text-sky-400">{{ $subject['avg_percentage'] }}%</span>
                </div>

                <!-- Progress Bar -->
                <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden border border-white/5">
                    <div class="bg-gradient-to-r from-blue-500 via-cyan-400 to-sky-400 h-full rounded-full" style="width: {{ min($subject['avg_percentage'], 100) }}%"></div>
                </div>

                <p class="text-slate-500 text-xs mt-3">Average: <span class="text-slate-300 font-semibold">{{ round($subject['avg_marks'], 2) }}</span> marks</p>
            </div>
        @empty
            <div class="col-span-full text-center py-8 text-slate-400">
                No marks recorded yet
            </div>
        @endforelse
    </div>
</div>

<!-- Action Buttons -->
<div class="flex gap-4">
    <a href="{{ route('student.attendance') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10">
        View Attendance Details
    </a>
    <a href="{{ route('student.performance') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-blue-500 via-cyan-500 to-sky-600 px-8 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition duration-200 hover:-translate-y-0.5">
        View Full Performance Report
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const attendanceAnalyticsCtx = document.getElementById('attendanceAnalyticsChart')?.getContext('2d');
    if (attendanceAnalyticsCtx) {
        new Chart(attendanceAnalyticsCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($attendanceSummary['monthlyLabels'] ?? []) !!},
                datasets: [{
                    label: 'Attendance %',
                    data: {!! json_encode($attendanceSummary['monthlyValues'] ?? []) !!},
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.14)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#10b981'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#cbd5e1' } } },
                scales: {
                    x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.06)' } },
                    y: { beginAtZero: true, max: 100, ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.06)' } }
                }
            }
        });
    }
</script>
@endsection
