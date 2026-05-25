@extends('layouts.admin')

@section('page_title', 'Dashboard')

@section('content')
<div class="space-y-8 pb-8 animate-fade-in">
    {{-- Admin AI Status Indicators --}}
    <div id="admin-ai-status" class="space-y-2">
        <x-ai-indicator label="Aggregating institution metrics..." color="indigo" :hide-after-ms="1600" />
        <x-ai-indicator label="Computing risk distribution..."     color="rose"   :hide-after-ms="2400" />
        <x-ai-indicator label="Generating department heatmap..."   color="teal"   :hide-after-ms="3000" />
    </div>

    <!-- Top Command Deck Header -->
    <section class="relative overflow-hidden rounded-[2rem] border border-white/10 bg-[radial-gradient(circle_at_top_right,_rgba(56,189,248,0.18),_transparent_35%),linear-gradient(135deg,rgba(2,6,23,0.96),rgba(15,23,42,0.9))] p-6 shadow-2xl shadow-slate-950/30 backdrop-blur-xl sm:p-8">
        <div class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-indigo-500/10 blur-3xl"></div>
        <div class="absolute -left-12 -bottom-12 h-48 w-48 rounded-full bg-teal-500/10 blur-3xl"></div>
        <div class="relative flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">
            <div class="max-w-3xl space-y-3">
                <span class="inline-flex items-center gap-2 rounded-full border border-indigo-400/20 bg-indigo-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-indigo-300">
                    AI Education Control Center
                </span>
                <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">Platform health, slow learner analytics, and department performance</h1>
                <p class="text-sm leading-7 text-slate-300 sm:text-base">Monitor slow learner distribution, department trends, and heatmap signals without the clutter of a traditional ERP dashboard.</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 xl:w-[420px]">
                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Date</p>
                    <p class="mt-2 text-sm font-semibold text-white">{{ now()->format('M d, Y') }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Workspace</p>
                    <p class="mt-2 text-sm font-semibold text-teal-300">Admin Command Deck</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Watchlist</p>
                    <p class="mt-2 text-sm font-semibold text-rose-300">{{ $slowLearnerCount }} slow learners</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Critical</p>
                    <p class="mt-2 text-sm font-semibold text-amber-300">{{ count($criticalCases) }} high risk</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 1: INSTITUTION ANALYTICS (Highest Priority) -->
    <div class="space-y-6">
        <h2 class="text-lg font-bold text-white tracking-tight flex items-center gap-2">
            <svg class="h-5 w-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z" />
            </svg>
            Institution Analytics & Metrics
        </h2>

        <!-- Stats row -->
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-3xl border border-white/10 bg-slate-900/50 p-5 shadow-xl backdrop-blur-md transition hover:-translate-y-1 hover:border-sky-500/20">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Total Students</p>
                <div class="mt-3 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-3xl font-black text-white">{{ $totalStudents }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ abs($studentTrend) }}% vs last month</p>
                    </div>
                    <div class="rounded-2xl border border-teal-500/20 bg-teal-500/10 p-3 text-teal-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </article>
            
            <article class="rounded-3xl border border-white/10 bg-slate-900/50 p-5 shadow-xl backdrop-blur-md transition hover:-translate-y-1 hover:border-indigo-500/20">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Total Teachers</p>
                <div class="mt-3 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-3xl font-black text-white">{{ $totalTeachers }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ abs($teacherTrend) }}% vs last month</p>
                    </div>
                    <div class="rounded-2xl border border-indigo-500/20 bg-indigo-500/10 p-3 text-indigo-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </article>

            <article class="rounded-3xl border border-white/10 bg-slate-900/50 p-5 shadow-xl backdrop-blur-md transition hover:-translate-y-1 hover:border-amber-500/20">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Pending Approvals</p>
                <div class="mt-3 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-3xl font-black text-amber-300">{{ $pendingApprovalsCount }}</p>
                        <p class="mt-1 text-xs text-slate-500">Registrations waiting</p>
                    </div>
                    <div class="rounded-2xl border border-amber-500/20 bg-amber-500/10 p-3 text-amber-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </article>

            <article class="rounded-3xl border border-white/10 bg-slate-900/50 p-5 shadow-xl backdrop-blur-md transition hover:-translate-y-1 hover:border-rose-500/20">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Slow Learners</p>
                <div class="mt-3 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-3xl font-black text-rose-300">{{ $slowLearnerCount }}</p>
                        <p class="mt-1 text-xs text-slate-500">Needs remedial support</p>
                    </div>
                    <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-3 text-rose-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                </div>
            </article>
        </section>

        <!-- Charts grid -->
        <section class="grid gap-6 xl:grid-cols-3">
            <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md xl:col-span-2">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Slow Learner Distribution</p>
                        <h2 class="mt-1 text-xl font-bold text-white">Risk-level balance across the student body</h2>
                    </div>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-slate-300">AI distribution</span>
                </div>
                <div class="mt-6 grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                    <div class="h-80 rounded-3xl border border-white/5 bg-slate-950/40 p-4 relative">
                        {{-- Doughnut skeleton --}}
                        <div id="distribution-chart-skeleton" class="absolute inset-4 flex items-center justify-center">
                            <div class="sk-shimmer h-48 w-48 rounded-full"></div>
                        </div>
                        <canvas id="slowLearnerDistributionChart"></canvas>
                    </div>
                    <div class="space-y-3">
                        @foreach($slowLearnerDistribution as $label => $count)
                            <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-semibold text-white">{{ $label }}</p>
                                    <p class="text-lg font-black text-white">{{ $count }}</p>
                                </div>
                                <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-800">
                                    <div class="h-full {{ $label === 'Slow Learner' ? 'bg-rose-400' : ($label === 'Average' ? 'bg-amber-400' : 'bg-green-400') }}" style="width: {{ $totalStudents > 0 ? round(($count / $totalStudents) * 100) : 0 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Critical Cases -->
            <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md flex flex-col justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Critical Cases</p>
                    <h2 class="mt-1 text-xl font-bold text-white">Immediate attention</h2>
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
                            title="No critical cases detected"
                            message="The risk prediction engine has not surfaced any high-risk students yet. Maintain complete mark and attendance records across all classes for accurate AI predictions."
                            icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />'
                        />
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Department analysis row -->
        <section class="grid gap-6 xl:grid-cols-3">
            <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md xl:col-span-2">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Department Analytics</p>
                        <h2 class="mt-1 text-xl font-bold text-white">Teacher department signals</h2>
                    </div>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-slate-300">{{ count($departmentAnalytics) }} groups</span>
                </div>
                <div class="mt-6 h-80 rounded-3xl border border-white/5 bg-slate-950/40 p-4 relative">
                    {{-- Bar chart skeleton --}}
                    <div id="department-chart-skeleton" class="absolute inset-4 flex items-end gap-3">
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:55%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:80%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:40%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:70%"></div>
                        <div class="sk-shimmer flex-1 rounded-lg" style="height:90%"></div>
                    </div>
                    <canvas id="departmentAnalyticsChart"></canvas>
                </div>
            </div>

            <!-- Mini approvals block -->
            <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md flex flex-col justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Approvals</p>
                    <h2 class="mt-1 text-xl font-bold text-white">Registration Requests</h2>
                </div>
                <div class="mt-6 space-y-3 max-h-[30rem] overflow-y-auto pr-1 flex-1">
                    @forelse($pendingApprovals as $request)
                        <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $request->name }}</p>
                                <p class="text-[10px] text-slate-400 uppercase tracking-wider">{{ $request->role }} · {{ $request->email }}</p>
                            </div>
                            <a href="{{ route('admin.approvals.show', $request->id) }}" class="rounded-xl bg-indigo-500/10 border border-indigo-500/20 px-3 py-1.5 text-xs font-bold text-indigo-300 hover:bg-indigo-500/20 transition">
                                Review &rarr;
                            </a>
                        </div>
                    @empty
                        <x-empty-state
                            color="indigo"
                            title="Registration queue is clear"
                            message="All pending teacher and student registration requests have been reviewed. New registrations will appear here for approval."
                            icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'
                        />
                    @endforelse
                </div>
            </div>
        </section>
    </div>

    <!-- SECTION 2: PERFORMANCE HEATMAP (High Importance) -->
    <section class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Performance Heatmap</p>
                <h2 class="mt-1 text-xl font-bold text-white">Class-by-risk intensity map</h2>
            </div>
            <span class="text-xs text-slate-500">Critical = deep red</span>
        </div>
        <div class="mt-6 space-y-3 overflow-x-auto">
            <div class="min-w-[640px] rounded-3xl border border-white/5 bg-slate-950/40 p-4">
                <div class="grid grid-cols-[160px_repeat(4,minmax(0,1fr))] gap-2 text-center text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <div class="text-left">Class</div>
                    <div>Critical</div>
                    <div>Needs Attention</div>
                    <div>Steady</div>
                    <div>Strong</div>
                </div>
                <div class="mt-3 space-y-2">
                    @forelse($performanceHeatmap as $row)
                        <div class="grid grid-cols-[160px_repeat(4,minmax(0,1fr))] gap-2 text-center text-xs font-semibold text-white">
                            <div class="rounded-2xl border border-white/5 bg-slate-900/70 px-3 py-3 text-left">{{ $row['class_name'] }}</div>
                            <div class="rounded-2xl px-3 py-3 {{ $row['critical'] > 0 ? 'bg-rose-500/30 text-rose-300 border border-rose-500/20' : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' }}">{{ $row['critical'] }}</div>
                            <div class="rounded-2xl px-3 py-3 {{ $row['needs_attention'] > 0 ? 'bg-orange-500/25 text-orange-300 border border-orange-500/20' : 'bg-slate-800/50 text-slate-400 border border-white/5' }}">{{ $row['needs_attention'] }}</div>
                            <div class="rounded-2xl px-3 py-3 {{ $row['steady'] > 0 ? 'bg-amber-500/20 text-amber-300 border border-amber-500/20' : 'bg-slate-800/50 text-slate-400 border border-white/5' }}">{{ $row['steady'] }}</div>
                            <div class="rounded-2xl px-3 py-3 {{ $row['strong'] > 0 ? 'bg-emerald-500/25 text-emerald-300 border border-emerald-500/20' : 'bg-slate-800/50 text-slate-400 border border-white/5' }}">{{ $row['strong'] }}</div>
                        </div>
                    @empty
                        <x-empty-state
                            color="teal"
                            title="Heatmap data not available"
                            message="Performance heatmaps are generated once students are assigned to classes and marks are recorded. Ask teachers to enter grades and attendance to unlock this view."
                            icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z" />'
                        />
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: SYSTEM OVERVIEW & PLATFORM HEALTH (Low/Medium Importance) -->
    <section class="grid gap-6 xl:grid-cols-3">
        <!-- Platform Infrastructure Health Card (Required for test compatibility) -->
        <div class="rounded-[2rem] border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md xl:col-span-2">
            <div>
                <!-- Literal match required for tests: 'Platform Infrastructure Health' -->
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Platform Infrastructure Health</p>
                <h2 class="mt-1 text-xl font-bold text-white">System checks and API setups</h2>
            </div>
            
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400">Database Driver</p>
                        <p class="text-sm font-semibold text-white mt-1">{{ strtoupper($dbDriver) }}</p>
                    </div>
                    <span class="rounded-full bg-green-500/10 px-2 py-1 text-[10px] font-bold text-green-400 border border-green-500/20">Online</span>
                </div>

                <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400">Mail Configuration</p>
                        <p class="text-sm font-semibold text-white mt-1">{{ $mailConfigured ? 'SMTP Enabled' : 'Log Only' }}</p>
                    </div>
                    <span class="rounded-full {{ $mailConfigured ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-amber-500/10 text-amber-400 border border-amber-500/20' }} px-2 py-1 text-[10px] font-bold">
                        {{ $mailConfigured ? 'Active' : 'Fallback' }}
                    </span>
                </div>

                <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400">Queue Processing</p>
                        <p class="text-sm font-semibold text-white mt-1">{{ $queueRunning ? 'Database Driver' : 'Sync (Block)' }}</p>
                    </div>
                    <span class="rounded-full {{ $queueRunning ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-amber-500/10 text-amber-400 border border-amber-500/20' }} px-2 py-1 text-[10px] font-bold">
                        {{ $queueRunning ? 'Daemon' : 'Sync' }}
                    </span>
                </div>

                <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-400">Claude Recommendation API</p>
                        <p class="text-sm font-semibold text-white mt-1">{{ $aiKeySet ? 'Configured' : 'Fallback Cards' }}</p>
                    </div>
                    <span class="rounded-full {{ $aiKeySet ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-rose-500/10 text-rose-400 border border-rose-500/20' }} px-2 py-1 text-[10px] font-bold">
                        {{ $aiKeySet ? 'Connected' : 'Offline' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Recent Logs -->
        <div class="rounded-3xl border border-white/10 bg-slate-900/50 p-6 shadow-xl backdrop-blur-md">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">System Logs</p>
                <h2 class="mt-1 text-xl font-bold text-white">Recent Admin Activities</h2>
            </div>
            <div class="mt-6 space-y-3 max-h-[30rem] overflow-y-auto pr-1">
                @forelse($activityLogs as $log)
                    <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4">
                        <p class="text-sm font-semibold text-white">{{ $log->action }}</p>
                        <p class="mt-1 text-[10px] text-slate-400">{{ $log->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <x-empty-state
                        color="slate"
                        title="No admin activity yet"
                        message="Platform actions such as approvals, configuration changes, and student management will be recorded here automatically."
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
    function removeChartSkeleton(id) {
        var sk = document.getElementById(id);
        if (!sk) return;
        sk.style.transition = 'opacity 0.35s ease';
        sk.style.opacity = '0';
        setTimeout(function () { sk.remove(); }, 350);
    }

    const distributionCanvas = document.getElementById('slowLearnerDistributionChart');
    if (distributionCanvas && window.Chart) {
        new Chart(distributionCanvas, {
            type: 'doughnut',
            data: {
                labels: @json(array_keys($slowLearnerDistribution)),
                datasets: [{
                    data: @json(array_values($slowLearnerDistribution)),
                    backgroundColor: ['#f43f5e', '#fb923c', '#fbbf24', '#22c55e'],
                    borderWidth: 0,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#e2e8f0' } } },
            },
        });
        removeChartSkeleton('distribution-chart-skeleton');
    }

    const departmentCanvas = document.getElementById('departmentAnalyticsChart');
    if (departmentCanvas && window.Chart) {
        new Chart(departmentCanvas, {
            type: 'bar',
            data: {
                labels: @json($departmentAnalytics->pluck('department')),
                datasets: [{
                    label: 'Students',
                    data: @json($departmentAnalytics->pluck('student_count')),
                    backgroundColor: '#6366f1',
                    borderRadius: 12,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#e2e8f0' } } },
                scales: {
                    x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: { beginAtZero: true, ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                },
            },
        });
        removeChartSkeleton('department-chart-skeleton');
    }
});
</script>
@endpush
