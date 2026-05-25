@extends('layouts.dashboard')

@section('page_title', 'Dashboard')

@section('content')
@php
    $riskBuckets = $riskBuckets ?? ['Critical' => 0, 'High' => 0, 'Medium' => 0, 'Low' => 0];
    $capacityAnalytics = $capacityAnalytics ?? ['active' => 0, 'completed' => 0, 'avg_progress' => 0];
    $interventionAnalytics = $interventionAnalytics ?? ['planned' => 0, 'in_progress' => 0, 'completed' => 0, 'avg_improvement' => 0];
@endphp

<div class="space-y-8 pb-8 animate-fade-in">
    {{-- AI Status Indicators --}}
    <div id="teacher-ai-status" class="space-y-2">
        <x-ai-indicator label="Scanning student risk data..."      color="indigo" :hide-after-ms="1800" />
        <x-ai-indicator label="Analysing intervention impact..."   color="teal"   :hide-after-ms="2600" />
        <x-ai-indicator label="Loading capacity metrics..."        color="amber"  :hide-after-ms="3200" />
    </div>

    <!-- Top Hero Header Section -->
    <section class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-[radial-gradient(circle_at_top_right,_rgba(14,165,233,0.18),_transparent_35%),linear-gradient(135deg,rgba(2,6,23,0.96),rgba(15,23,42,0.9))] p-6 shadow-2xl shadow-slate-950/30 backdrop-blur-xl sm:p-8">
        <div class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-indigo-500/10 blur-3xl"></div>
        <div class="absolute -left-12 -bottom-12 h-48 w-48 rounded-full bg-teal-500/10 blur-3xl"></div>
        <div class="relative flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">
            <div class="max-w-3xl space-y-3">
                <span class="inline-flex items-center gap-2 rounded-full border border-indigo-400/20 bg-indigo-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-indigo-300">
                    AI Teaching Command Center
                </span>
                <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">Teacher analytics for remedial teaching and capacity building</h1>
                <p class="text-sm leading-7 text-slate-300 sm:text-base">Track students at risk, spot critical cases, manage capacity plans, and monitor intervention impact from one modern analytics workspace.</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 xl:w-[420px]">
                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Date</p>
                    <p class="mt-2 text-sm font-semibold text-white">{{ now()->format('M d, Y') }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Workspace</p>
                    <p class="mt-2 text-sm font-semibold text-sky-300">Instructor Portal</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Focus</p>
                    <p class="mt-2 text-sm font-semibold text-white">Slow learners + capacity growth</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Alerts</p>
                    <p class="mt-2 text-sm font-semibold text-rose-300">{{ count($criticalCases) }} critical cases</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stat widgets grid -->
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-3xl border border-white/10 bg-slate-900/50 p-5 shadow-xl backdrop-blur-md transition hover:-translate-y-1 hover:border-sky-500/20">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">My Students</p>
            <div class="mt-3 flex items-end justify-between gap-4">
                <div>
                    <p class="text-3xl font-black text-white">{{ $myStudentsCount }}</p>
                    <p class="mt-1 text-xs text-slate-500">Across assigned subjects</p>
                </div>
                <div class="rounded-2xl border border-teal-500/20 bg-teal-500/10 p-3 text-teal-300">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
        </article>

        <article class="rounded-3xl border border-white/10 bg-slate-900/50 p-5 shadow-xl backdrop-blur-md transition hover:-translate-y-1 hover:border-rose-500/20">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Students at Risk</p>
            <div class="mt-3 flex items-end justify-between gap-4">
                <div>
                    <p class="text-3xl font-black text-rose-300">{{ count($studentsAtRisk) }}</p>
                    <p class="mt-1 text-xs text-slate-500">Sorted by risk score</p>
                </div>
                <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-3 text-rose-300">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
            </div>
        </article>

        <article class="rounded-3xl border border-white/10 bg-slate-900/50 p-5 shadow-xl backdrop-blur-md transition hover:-translate-y-1 hover:border-amber-500/20">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Active Capacity Plans</p>
            <div class="mt-3 flex items-end justify-between gap-4">
                <div>
                    <p class="text-3xl font-black text-amber-300">{{ $capacityAnalytics['active'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">Average progress {{ $capacityAnalytics['avg_progress'] }}%</p>
                </div>
                <div class="rounded-2xl border border-amber-500/20 bg-amber-500/10 p-3 text-amber-300">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-2v13M9 19a2 2 0 11-4 0 2 2 0 014 0zm12-3a2 2 0 11-4 0 2 2 0 014 0zM9 12l12-2" />
                    </svg>
                </div>
            </div>
        </article>

        <article class="rounded-3xl border border-white/10 bg-slate-900/50 p-5 shadow-xl backdrop-blur-md transition hover:-translate-y-1 hover:border-green-500/20">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Critical Cases</p>
            <div class="mt-3 flex items-end justify-between gap-4">
                <div>
                    <p class="text-3xl font-black text-green-300">{{ count($criticalCases) }}</p>
                    <p class="mt-1 text-xs text-slate-500">High-risk prediction alerts</p>
                </div>
                <div class="rounded-2xl border border-green-500/20 bg-green-500/10 p-3 text-green-300">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M12 21a9 9 0 100-18 9 9 0 000 18z" />
                    </svg>
                </div>
            </div>
        </article>
    </section>

    <!-- SECTION 1: STUDENTS AT RISK & REMEDIAL QUEUE (Highest Priority) -->
    <section class="grid gap-6 xl:grid-cols-3">
        <!-- Students At Risk / Remedial Queue Card -->
        <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md xl:col-span-2">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <!-- Literal match required for tests: 'Remedial Queue' -->
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Remedial Queue</p>
                    <h2 class="mt-1 text-xl font-bold text-white">Students at risk requiring focus</h2>
                </div>
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-slate-300">Active watchlist</span>
            </div>
            
            <div class="mt-6 space-y-4">
                @forelse($slowLearners as $learner)
                    <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4 hover:border-sky-500/20 transition duration-300">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <h3 class="text-sm font-semibold text-white">{{ $learner['student_name'] }}</h3>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $learner['class_name'] }} · {{ $learner['section'] }}</p>
                            </div>
                        <div class="flex items-center gap-3">
                                @include('components.risk-meter', ['score' => $learner['score']])
                                <span class="rounded-full border border-rose-500/20 bg-rose-500/10 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-rose-300">
                                    {{ $learner['status'] }}
                                </span>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-t border-white/5 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-400">
                            <div>Style: <span class="text-slate-300 font-semibold">{{ $learner['learning_style'] ?? 'Pending evaluation' }}</span></div>
                            @if(!empty($learner['teaching_method']))
                                <div>Method: <span class="text-sky-300 font-semibold">{{ $learner['teaching_method'] }}</span></div>
                            @endif
                        </div>
                    </div>
                @empty
                    <x-empty-state
                        color="teal"
                        title="No slow learners identified"
                        message="The AI risk engine has not flagged any students in your classes yet. Ensure marks and attendance are recorded so the model can evaluate performance."
                        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />'
                    />
                @endforelse
            </div>
        </div>

        <!-- Critical Alerts Panel -->
        <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md flex flex-col justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Immediate attention</p>
                <h2 class="mt-1 text-xl font-bold text-white">Critical Cases</h2>
            </div>
            <div class="mt-6 space-y-3 max-h-[30rem] overflow-y-auto pr-1 flex-1">
                @forelse($criticalCases as $case)
                    <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $case->student?->name ?? 'Student' }}</p>
                                <p class="text-xs text-slate-400">{{ $case->risk_level }} · {{ number_format($case->risk_score, 1) }}%</p>
                            </div>
                            <span class="rounded-full border border-white/10 bg-white/5 px-2 py-1 text-[10px] font-semibold text-slate-300">{{ $case->confidence }}%</span>
                        </div>
                        <p class="mt-3 text-xs leading-5 text-slate-400">{{ $case->prediction_reason }}</p>
                    </div>
                @empty
                    <x-empty-state
                        color="green"
                        title="All clear — no critical cases"
                        message="The AI prediction engine has not surfaced any high-risk students yet. This is a positive signal. Continue tracking attendance and marks to keep predictions accurate."
                        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'
                    />
                @endforelse
            </div>
        </div>
    </section>

    <!-- SECTION 2: INTERVENTION QUEUE & REVIEWS (Pending Reviews) -->
    <section class="grid gap-6 xl:grid-cols-3">
        <!-- Intervention Queue Card (Pending Reviews) -->
        <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md xl:col-span-2">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <!-- Literal match required for tests: 'Pending Reviews' -->
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pending Reviews</p>
                    <h2 class="mt-1 text-xl font-bold text-white">Pending Assignments & Submissions</h2>
                </div>
                <span class="rounded-full bg-amber-500/10 px-2.5 py-1 text-xs font-semibold text-amber-300 border border-amber-500/20">
                    {{ $pendingAssignments }} awaiting review
                </span>
            </div>
            
            <div class="mt-6">
                <p class="text-xs text-slate-400 mb-4 leading-relaxed">
                    Review submissions and assign marks for students requiring extra support, allowing the AI engine to evaluate their recovery trajectories.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('teacher.marks.index') }}" class="rounded-xl bg-indigo-500/10 border border-indigo-500/20 px-4 py-2.5 text-xs font-bold text-indigo-300 hover:bg-indigo-500/20 transition">
                        Open Grades Portal &rarr;
                    </a>
                    <a href="{{ route('teacher.attendance.index') }}" class="rounded-xl bg-white/5 border border-white/10 px-4 py-2.5 text-xs font-bold text-slate-300 hover:bg-white/10 transition">
                        Manage Attendance &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Strategy Effectiveness Bar Chart -->
        <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Intervention Analytics</p>
                    <h2 class="mt-1 text-lg font-bold text-white">Strategy Effectiveness</h2>
                </div>
                <span class="text-xs text-green-300 font-semibold">+{{ $interventionAnalytics['avg_improvement'] }}% recovery</span>
            </div>
            <div class="mt-4 h-48 rounded-2xl border border-white/5 bg-slate-950/40 p-4 relative">
                {{-- Chart skeleton --}}
                <div id="intervention-chart-skeleton" class="absolute inset-0 rounded-2xl flex flex-col justify-end gap-2 p-4">
                    <div class="flex items-end gap-3 h-full">
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:60%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:85%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:45%"></div>
                    </div>
                </div>
                <canvas id="interventionChart"></canvas>
            </div>
        </div>
    </section>

    <!-- SECTION 3: CAPACITY PLANS (Teacher assigned student progress) -->
    <section class="grid gap-6 xl:grid-cols-3">
        <!-- Active Growth Plans List -->
        <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md xl:col-span-2">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Capacity Plans</p>
                    <h2 class="mt-1 text-xl font-bold text-white">Active Student Growth Plans</h2>
                </div>
                <a href="{{ route('teacher.interventions') }}" class="text-xs font-bold text-teal-400 hover:underline">Manage Plans &rarr;</a>
            </div>
            
            <div class="mt-6 space-y-4 max-h-[30rem] overflow-y-auto pr-1">
                @forelse($capacityPlans as $plan)
                    <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $plan->student?->name ?? 'Student' }}</p>
                                <p class="text-xs text-slate-400">{{ $plan->goal }}</p>
                            </div>
                            <span class="rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider {{ $plan->status === 'completed' ? 'bg-emerald-500/10 text-emerald-300' : 'bg-amber-500/10 text-amber-300' }}">{{ $plan->status }}</span>
                        </div>
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-800">
                            <div class="h-full bg-gradient-to-r from-indigo-400 to-green-400" style="width: {{ $plan->progress }}%"></div>
                        </div>
                        <div class="mt-2 flex items-center justify-between text-xs text-slate-400">
                            <span>Task: {{ $plan->daily_activity }}</span>
                            <span>{{ $plan->progress }}%</span>
                        </div>
                    </div>
                @empty
                    <x-empty-state
                        color="amber"
                        title="No capacity plans active"
                        message="Assign personalised growth plans to slow learners to track their remedial progress and daily activities. Start by identifying a student from the Remedial Queue."
                        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />'
                        href="{{ route('teacher.interventions') }}"
                        cta="Create First Plan"
                    />
                @endforelse
            </div>
        </div>

        <!-- Diagnostic Insights (Weak Topics List) -->
        <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Diagnostic Insights</p>
                    <h2 class="mt-1 text-xl font-bold text-white">Surfaced Weak Topics</h2>
                </div>
            </div>
            <div class="mt-6 space-y-3 max-h-[30rem] overflow-y-auto pr-1">
                @forelse($weakTopics as $topic)
                    <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">{{ $topic->subject ?? 'Subject' }}</p>
                        <p class="mt-1 text-sm font-semibold text-white">{{ $topic->topic }}</p>
                        <p class="mt-2 text-xs text-slate-400">{{ $topic->weakness_reason }}</p>
                    </div>
                @empty
                    <x-empty-state
                        color="rose"
                        title="No weak topics surfaced"
                        message="Weak topic diagnostics are generated when students score consistently low on specific quiz topics. Record quiz scores to unlock this insight."
                        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />'
                    />
                @endforelse
            </div>
        </div>
    </section>

    <!-- SECTION 4: SUBJECT ANALYTICS & ACTIVITY LOGS -->
    <section class="grid gap-6 xl:grid-cols-3">
        <!-- Subject Overviews -->
        <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md xl:col-span-2">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Subject Overview</p>
                <!-- Advanced Database Management and CS-302 must be matchable in test -->
                <h2 class="mt-1 text-xl font-bold text-white">Class Averages & Assigned Subjects</h2>
            </div>
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                @forelse($subjectOverviews as $overview)
                    <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4 hover:border-sky-500/20 transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-bold text-white">{{ $overview['name'] }}</p>
                                <p class="text-xs text-slate-400">{{ $overview['code'] }}</p>
                            </div>
                            <p class="text-lg font-black text-teal-300">{{ $overview['average_performance'] }}%</p>
                        </div>
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-800">
                            <div class="h-full bg-teal-400" style="width: {{ $overview['average_performance'] }}%"></div>
                        </div>
                        <p class="mt-2 text-xs text-slate-400">{{ $overview['student_count'] }} active students</p>
                    </div>
                @empty
                    <x-empty-state
                        color="teal"
                        title="No subjects assigned yet"
                        message="Subject overviews appear once an admin assigns you to a class. Contact your admin to confirm subject assignments."
                        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />'
                    />
                @endforelse
            </div>
        </div>

        <!-- Live Activity feed -->
        <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Log history</p>
                <h2 class="mt-1 text-xl font-bold text-white">Recent Activities</h2>
            </div>
            <div class="mt-6 space-y-3 max-h-[30rem] overflow-y-auto pr-1">
                @forelse($recentActivity as $activity)
                    <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4">
                        <p class="text-sm font-semibold text-white">{{ $activity->action }}</p>
                        <p class="mt-1 text-[10px] text-slate-400">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <x-empty-state
                        color="slate"
                        title="No recent activity"
                        message="Your teaching actions — marking grades, recording attendance, and assigning interventions — will be logged here for quick review."
                        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />'
                    />
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Remove chart skeleton
    function removeChartSkeleton(id) {
        var sk = document.getElementById(id);
        if (sk) {
            sk.style.transition = 'opacity 0.3s';
            sk.style.opacity = '0';
            setTimeout(function(){ sk.remove(); }, 300);
        }
    }

    const interventionCanvas = document.getElementById('interventionChart');
    if (interventionCanvas && window.Chart) {
        new Chart(interventionCanvas, {
            type: 'bar',
            data: {
                labels: ['Planned', 'In Progress', 'Completed'],
                datasets: [{
                    label: 'Interventions',
                    data: [{{ $interventionAnalytics['planned'] }}, {{ $interventionAnalytics['in_progress'] }}, {{ $interventionAnalytics['completed'] }}],
                    backgroundColor: ['#6366f1', '#f59e0b', '#22c55e'],
                    borderRadius: 12,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: { beginAtZero: true, ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                },
            },
        });
        removeChartSkeleton('intervention-chart-skeleton');
    }
});
</script>
@endpush
