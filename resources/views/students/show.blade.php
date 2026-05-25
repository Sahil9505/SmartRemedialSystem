@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Student Profile: ' . $student->name)

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Student analytics</p>
            <h2 class="mt-2 text-3xl font-bold tracking-tight text-white">{{ $student->name }}</h2>
            <p class="mt-2 max-w-3xl text-sm text-slate-400">
                Detailed performance profile, weak subject detection, remedial support progress, and improvement history.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <span class="rounded-full bg-white/5 px-4 py-2 text-sm font-semibold text-slate-200 ring-1 ring-white/10">{{ $student->class_name ?? 'No class assigned' }}</span>
            <span class="rounded-full {{ $riskBadge }} px-4 py-2 text-sm font-semibold">{{ $riskLevel }}</span>
            <a href="{{ route('reports.student-performance') }}" class="rounded-full bg-sky-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-400">Download report</a>
        </div>
    </div>
</div>

@php
    $riskScore = (float) ($riskPrediction->risk_score ?? 0);
    $riskTone = match (true) {
        $riskScore <= 25 => 'emerald',
        $riskScore <= 50 => 'yellow',
        $riskScore <= 75 => 'orange',
        default => 'rose',
    };

    $styleLabel = $learningProfile['learning_style'] ?? 'Not detected yet';
    $styleConfidence = (int) ($learningProfile['confidence'] ?? 0);
    $capacityProgress = (int) ($capacityPlan?->progress ?? 0);
    $capacityGoal = $capacityPlan?->goal ?? 'No active capacity building goal';
    $guardianTone = $guardianNotificationStatus['tone'] ?? 'slate';
    $guardianToneClass = match ($guardianTone) {
        'emerald' => 'text-emerald-300',
        'amber' => 'text-amber-300',
        'rose' => 'text-rose-300',
        default => 'text-slate-300',
    };
    $riskToneClass = match ($riskTone) {
        'emerald' => 'border-emerald-500/20 bg-emerald-500/10 text-emerald-300',
        'yellow' => 'border-yellow-500/20 bg-yellow-500/10 text-yellow-300',
        'orange' => 'border-orange-500/20 bg-orange-500/10 text-orange-300',
        default => 'border-rose-500/20 bg-rose-500/10 text-rose-300',
    };
@endphp

<section class="mx-auto max-w-[1600px] px-4 pb-4 sm:px-6 lg:px-8">
    <div class="rounded-[2rem] border border-white/10 bg-slate-950/60 p-6 shadow-2xl shadow-slate-950/30 backdrop-blur-xl">
        <div class="flex flex-col gap-6 xl:flex-row xl:items-start xl:justify-between">
            <div class="space-y-2">
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Student overview</p>
                <h3 class="text-2xl font-bold text-white">Intelligence profile at a glance</h3>
                <p class="max-w-3xl text-sm text-slate-400">A consolidated view of learning style, risk, weak and strong areas, intervention history, and support recommendations.</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2 xl:w-[420px]">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-500">Student overview</p>
                    <p class="mt-2 text-sm font-semibold text-white">Roll {{ $student->roll_number ?? 'N/A' }}</p>
                    <p class="text-xs text-slate-400">{{ $student->class_name ?? 'No class assigned' }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.3em] text-slate-500">Guardian notification status</p>
                    <p class="mt-2 text-sm font-semibold {{ $guardianToneClass }}">{{ $guardianNotificationStatus['label'] ?? 'Unknown' }}</p>
                    <p class="text-xs text-slate-400">{{ $guardianNotificationStatus['detail'] ?? '' }}</p>
                </div>
            </div>
        </div>

        <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-sky-500/10 to-slate-900/40 p-5 shadow-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-sky-300">Slow learner probability</p>
                <div class="mt-4">
                    @include('components.risk-meter', ['score' => $riskScore])
                </div>
                <p class="mt-3 text-xs text-slate-400">Estimated risk score mirrors the probability of needing remedial support.</p>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Learning style</p>
                <p class="mt-3 text-2xl font-bold text-white">{{ $styleLabel }}</p>
                <div class="mt-4 h-2 rounded-full bg-slate-800 overflow-hidden">
                    <div class="h-full bg-cyan-400" style="width: {{ $styleConfidence }}%"></div>
                </div>
                <p class="mt-2 text-xs text-slate-400">Confidence {{ $styleConfidence }}%</p>
                <p class="mt-3 text-sm text-slate-300">{{ $learningProfile['recommended_method'] ?? 'Learning style is being inferred from ongoing activity.' }}</p>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Risk score</p>
                <div class="mt-3 flex items-end justify-between gap-4">
                    <div>
                        <p class="text-3xl font-black text-white">{{ number_format($riskScore, 1) }}%</p>
                        <p class="text-sm text-slate-400">{{ $riskPrediction->risk_level ?? 'LOW' }}</p>
                    </div>
                    <span class="rounded-full border px-3 py-1 text-xs font-semibold {{ $riskToneClass }}">{{ $riskPrediction->confidence ?? 0 }}% confidence</span>
                </div>
                <p class="mt-3 text-sm text-slate-300">{{ $riskPrediction->prediction_reason ?? 'No risk prediction available yet.' }}</p>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Capacity building goal</p>
                <p class="mt-3 text-lg font-bold text-white">{{ $capacityGoal }}</p>
                <div class="mt-4 h-2 rounded-full bg-slate-800 overflow-hidden">
                    <div class="h-full bg-emerald-400" style="width: {{ $capacityProgress }}%"></div>
                </div>
                <div class="mt-2 flex items-center justify-between text-xs text-slate-400">
                    <span>{{ $capacityPlan?->daily_activity ?? 'No active daily activity' }}</span>
                    <span>{{ $capacityProgress }}%</span>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="mx-auto max-w-[1600px] py-4">
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <p class="text-sm text-slate-400">Performance score</p>
            <p class="mt-3 text-3xl font-bold text-white">{{ number_format($summary['score'], 1) }}%</p>
            <p class="mt-2 text-xs text-slate-500">50% marks, 30% attendance, 20% assignments</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <p class="text-sm text-slate-400">Average marks</p>
            <p class="mt-3 text-3xl font-bold text-white">{{ number_format($summary['marks'], 1) }}%</p>
            <p class="mt-2 text-xs text-slate-500">Category benchmark</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <p class="text-sm text-slate-400">Attendance</p>
            <p class="mt-3 text-3xl font-bold text-white">{{ number_format($summary['attendance'], 1) }}%</p>
            <p class="mt-2 text-xs text-slate-500">Monthly attendance behavior</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <p class="text-sm text-slate-400">Weak subjects</p>
            <p class="mt-3 text-3xl font-bold text-white">{{ count($weakSubjectAnalysis['weak_subjects']) }}</p>
            <p class="mt-2 text-xs text-slate-500">Subjects below recovery threshold</p>
        </div>
    </div>

    <div class="mt-8 grid gap-4 xl:grid-cols-3">
        <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur xl:col-span-2">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-300">Weak areas</p>
                    <h3 class="mt-2 text-xl font-semibold text-white">Concepts that need remediation</h3>
                </div>
                <span class="rounded-full border border-rose-500/20 bg-rose-500/10 px-3 py-1 text-xs font-semibold text-rose-200">{{ count($weakSubjectAnalysis['weak_subjects']) }} flagged</span>
            </div>
            <div class="mt-6 space-y-3">
                @forelse (collect($weakSubjectAnalysis['weak_subjects'])->take(4) as $subject)
                    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="font-semibold text-white">{{ $subject['subject_name'] }}</p>
                                <p class="text-xs text-slate-400">{{ $subject['subject_code'] }}</p>
                            </div>
                            <p class="text-lg font-bold text-amber-300">{{ number_format($subject['average_score'], 1) }}%</p>
                        </div>
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-800">
                            <div class="h-full bg-rose-400" style="width: {{ max(0, min(100, (int) $subject['average_score'])) }}%"></div>
                        </div>
                        <p class="mt-3 text-sm text-slate-300">{{ $subject['recommendation'] }}</p>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">No weak areas detected yet.</div>
                @endforelse
            </div>
        </section>

        <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-emerald-300">Strength areas</p>
                    <h3 class="mt-2 text-xl font-semibold text-white">Topics already working well</h3>
                </div>
            </div>
            <div class="mt-6 space-y-3">
                @forelse ($strengthAreas as $subject)
                    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="font-semibold text-white">{{ $subject['subject_name'] }}</p>
                                <p class="text-xs text-slate-400">Strong performance trend</p>
                            </div>
                            <p class="text-lg font-bold text-emerald-300">{{ number_format($subject['average'], 1) }}%</p>
                        </div>
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-800">
                            <div class="h-full bg-emerald-400" style="width: {{ max(0, min(100, (int) $subject['average'])) }}%"></div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">No strong areas identified yet.</div>
                @endforelse
            </div>
        </section>

        <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur xl:col-span-2">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Current intervention</p>
                    <h3 class="mt-2 text-xl font-semibold text-white">Latest support strategy</h3>
                </div>
                <span class="rounded-full border border-white/10 px-3 py-1 text-xs font-semibold text-slate-300">{{ $currentIntervention?->status ?? 'No active intervention' }}</span>
            </div>
            @if($currentIntervention)
                <div class="mt-6 rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-white">{{ $currentIntervention->strategy }}</p>
                            <p class="text-xs text-slate-400">{{ $currentIntervention->date?->format('M d, Y') }} · {{ $currentIntervention->teacher?->name ?? 'Teacher' }}</p>
                        </div>
                        <div class="text-right text-xs text-slate-400">Improvement {{ number_format((float) ($currentIntervention->improvement_score ?? 0), 1) }}%</div>
                    </div>
                    <p class="mt-3 text-sm text-slate-300">{{ $currentIntervention->notes ?? 'No notes available yet.' }}</p>
                </div>
            @else
                <div class="mt-6 rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">No intervention is active right now.</div>
            @endif
        </section>

        <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-violet-300">Teaching method recommendation</p>
                <h3 class="mt-2 text-xl font-semibold text-white">What teaching approach fits best</h3>
            </div>
            <div class="mt-6 space-y-3">
                @forelse($teachingRecommendations->take(3) as $recommendation)
                    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="font-semibold text-white">{{ $recommendation->method }}</p>
                                <p class="text-xs text-slate-400">{{ $recommendation->subject }}</p>
                            </div>
                            <p class="text-sm font-semibold text-violet-300">{{ $recommendation->confidence_score }}%</p>
                        </div>
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-800">
                            <div class="h-full bg-violet-400" style="width: {{ (int) $recommendation->confidence_score }}%"></div>
                        </div>
                        <p class="mt-3 text-sm text-slate-300">{{ $recommendation->resource }}</p>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">No teaching recommendations yet.</div>
                @endforelse
            </div>
        </section>
    </div>

    <div x-data="{ tab: 'overview' }" class="mt-8 space-y-8">
        <div class="flex flex-wrap gap-2 rounded-3xl border border-white/10 bg-white/5 p-2 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <button @click="tab = 'overview'" :class="tab === 'overview' ? 'bg-sky-500 text-white' : 'text-slate-300 hover:bg-white/5'" class="rounded-2xl px-4 py-2 text-sm font-semibold transition">Overview</button>
            <button @click="tab = 'subjects'" :class="tab === 'subjects' ? 'bg-sky-500 text-white' : 'text-slate-300 hover:bg-white/5'" class="rounded-2xl px-4 py-2 text-sm font-semibold transition">Subjects</button>
            <button @click="tab = 'support'" :class="tab === 'support' ? 'bg-sky-500 text-white' : 'text-slate-300 hover:bg-white/5'" class="rounded-2xl px-4 py-2 text-sm font-semibold transition">Remedial support</button>
            <button @click="tab = 'timeline'" :class="tab === 'timeline' ? 'bg-sky-500 text-white' : 'text-slate-300 hover:bg-white/5'" class="rounded-2xl px-4 py-2 text-sm font-semibold transition">Timeline</button>
        </div>

        <div x-show="tab === 'overview'" class="grid gap-8 xl:grid-cols-3">
            <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur xl:col-span-2">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Performance trend</p>
                        <h3 class="mt-2 text-xl font-semibold text-white">Monthly average performance</h3>
                    </div>
                    <span class="rounded-full border border-white/10 px-3 py-1 text-xs font-medium text-slate-300">{{ count($monthlyLabels) }} periods</span>
                </div>
                <div class="mt-6 h-80">
                    <canvas id="studentProgressChart"></canvas>
                </div>
            </section>

            <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-300">Risk signals</p>
                    <h3 class="mt-2 text-xl font-semibold text-white">Weak subject recommendations</h3>
                </div>
                <div class="mt-6 space-y-3">
                    @forelse ($weakSubjectAnalysis['weak_subjects'] as $subject)
                        <article class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-semibold text-white">{{ $subject['subject_name'] }}</p>
                                    <p class="text-sm text-slate-400">{{ $subject['subject_code'] }}</p>
                                </div>
                                <p class="text-lg font-bold text-amber-300">{{ number_format($subject['average_score'], 1) }}%</p>
                            </div>
                            <p class="mt-3 text-sm text-slate-300">{{ $subject['recommendation'] }}</p>
                            <details class="mt-4 rounded-2xl border border-white/10 bg-slate-950/40 p-4">
                                <summary class="cursor-pointer list-none text-sm font-semibold text-sky-300">Show practice plan</summary>
                                <div class="mt-4 space-y-3 text-sm text-slate-300">
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Why this is weak</p>
                                        <ul class="mt-2 space-y-1.5">
                                            @foreach ($subject['why_weak'] as $reason)
                                                <li>• {{ $reason }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="grid gap-3 md:grid-cols-2">
                                        <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-3">
                                            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Daily goal</p>
                                            <p class="mt-2 text-sm text-slate-200">{{ $subject['daily_goal'] }}</p>
                                        </div>
                                        <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-3">
                                            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Recovery estimate</p>
                                            <p class="mt-2 text-sm text-slate-200">{{ $subject['recovery_estimate'] }}</p>
                                        </div>
                                    </div>
                                    <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-3">
                                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Revision technique</p>
                                        <p class="mt-2 text-sm text-slate-200">{{ $subject['revision_technique'] }}</p>
                                    </div>
                                </div>
                            </details>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">No intervention recommendations yet.</div>
                    @endforelse
                </div>
            </section>
        </div>

        <div x-show="tab === 'subjects'" class="grid gap-8 xl:grid-cols-2">
            <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Subject breakdown</p>
                        <h3 class="mt-2 text-xl font-semibold text-white">Latest subject averages</h3>
                    </div>
                </div>
                <div class="mt-6 h-80">
                    <canvas id="subjectBreakdownChart"></canvas>
                </div>
            </section>

            <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Weak subjects</p>
                    <h3 class="mt-2 text-xl font-semibold text-white">Subjects below 40%</h3>
                </div>
                <div class="mt-6 space-y-4">
                    @forelse ($weakSubjectAnalysis['weak_subjects'] as $subject)
                        <article class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-semibold text-white">{{ $subject['subject_name'] }}</p>
                                    <p class="text-sm text-slate-400">{{ $subject['subject_code'] }}</p>
                                </div>
                                <p class="text-lg font-bold text-amber-300">{{ number_format($subject['average_score'], 1) }}%</p>
                            </div>
                            <p class="mt-3 text-sm text-slate-300">{{ $subject['recommendation'] }}</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-slate-300">{{ $subject['daily_goal'] }}</span>
                                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-slate-300">{{ $subject['recovery_estimate'] }}</span>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">No weak subjects detected.</div>
                    @endforelse
                </div>
            </section>
        </div>

        <div x-show="tab === 'support'" class="grid gap-8 xl:grid-cols-2">
            <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Remedial plans</p>
                    <h3 class="mt-2 text-xl font-semibold text-white">Teacher-managed support workflow</h3>
                </div>
                <div class="mt-6 space-y-4">
                    @forelse ($remedialPlans as $plan)
                        @php
                            $planProgressPercent = match ($plan->status) {
                                'completed' => 100,
                                'in_progress' => 50,
                                default => 0,
                            };
                        @endphp
                        <article class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-semibold text-white">{{ $plan->subject?->name ?? 'General support' }}</p>
                                    <p class="text-sm text-slate-400">{{ str_replace('_', ' ', $plan->status) }}</p>
                                </div>
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $plan->status === 'completed' ? 'bg-emerald-400/10 text-emerald-300' : ($plan->status === 'in_progress' ? 'bg-amber-400/10 text-amber-300' : 'bg-sky-400/10 text-sky-300') }}">{{ $planProgressPercent }}%</span>
                            </div>
                            <p class="mt-3 text-sm text-slate-300">{{ $plan->recommendation }}</p>
                            @if ($plan->progress_notes)
                                <div class="mt-3 rounded-2xl border border-white/10 bg-slate-950/40 p-3 text-sm text-slate-300">
                                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Coach notes</p>
                                    <p class="mt-2">{{ $plan->progress_notes }}</p>
                                </div>
                            @endif
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">No remedial plans created yet.</div>
                    @endforelse
                </div>
            </section>

            <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Remedial tasks</p>
                    <h3 class="mt-2 text-xl font-semibold text-white">Student completion history</h3>
                </div>
                <div class="mt-6 space-y-4">
                    @forelse ($remedialSupports as $support)
                        <article class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-semibold text-white">{{ $support->task_title }}</p>
                                    <p class="text-sm text-slate-400">{{ $support->subject?->name ?? 'General' }}</p>
                                </div>
                                <span class="rounded-full bg-white/5 px-3 py-1 text-xs font-semibold text-slate-200">{{ ucfirst($support->status) }}</span>
                            </div>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-800">
                                <div class="h-2 rounded-full bg-sky-500" style="width: {{ max(0, min(100, (int) $support->progress_percent)) }}%"></div>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">No remedial tasks yet.</div>
                    @endforelse
                </div>
            </section>
        </div>

        <div x-show="tab === 'timeline'" class="grid gap-8 xl:grid-cols-2">
            <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Activity timeline</p>
                    <h3 class="mt-2 text-xl font-semibold text-white">Most recent academic events</h3>
                </div>
                <div class="mt-6 space-y-4">
                    @forelse ($recentRecords as $record)
                        <article class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="font-semibold text-white">{{ $record->subject?->name ?? 'Unassigned subject' }}</p>
                                    <p class="text-sm text-slate-400">{{ ucfirst($record->category) }} · {{ $record->recorded_at?->format('M d, Y') }}</p>
                                </div>
                                <span class="text-lg font-bold {{ $record->percentage >= 70 ? 'text-emerald-300' : ($record->percentage >= 50 ? 'text-amber-300' : 'text-rose-300') }}">{{ number_format($record->percentage, 1) }}%</span>
                            </div>
                            @if ($record->notes)
                                <p class="mt-3 text-sm text-slate-400">{{ $record->notes }}</p>
                            @endif
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">No records available yet.</div>
                    @endforelse
                </div>
            </section>

            <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Student summary</p>
                    <h3 class="mt-2 text-xl font-semibold text-white">Information and guidance</h3>
                </div>
                <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                        <dt class="text-xs uppercase tracking-[0.3em] text-slate-500">Email</dt>
                        <dd class="mt-2 text-sm text-white">{{ $student->email }}</dd>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                        <dt class="text-xs uppercase tracking-[0.3em] text-slate-500">Class</dt>
                        <dd class="mt-2 text-sm text-white">{{ $student->class_name ?? 'Unassigned' }}</dd>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                        <dt class="text-xs uppercase tracking-[0.3em] text-slate-500">Records</dt>
                        <dd class="mt-2 text-sm text-white">{{ $student->performanceRecords->count() }}</dd>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                        <dt class="text-xs uppercase tracking-[0.3em] text-slate-500">Support plans</dt>
                        <dd class="mt-2 text-sm text-white">{{ $remedialPlans->count() }}</dd>
                    </div>
                </dl>
            </section>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const buildChart = (canvasId, config) => {
                const canvas = document.getElementById(canvasId);

                if (!canvas || !window.Chart) {
                    return;
                }

                new window.Chart(canvas, config);
            };

            buildChart('studentProgressChart', {
                type: 'line',
                data: {
                    labels: @json($monthlyLabels),
                    datasets: [{
                        label: 'Average score',
                        data: @json($monthlyValues),
                        borderColor: '#38bdf8',
                        backgroundColor: 'rgba(56, 189, 248, 0.18)',
                        tension: 0.4,
                        fill: true,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { labels: { color: '#e2e8f0' } },
                    },
                    scales: {
                        x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                        y: { beginAtZero: true, ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    },
                },
            });

            buildChart('subjectBreakdownChart', {
                type: 'doughnut',
                data: {
                    labels: @json(collect($recordsByCategory)->map(fn ($records, $category) => ucfirst($category))->keys()),
                    datasets: [{
                        data: @json(collect($recordsByCategory)->map(fn ($records) => $records->count())->values()),
                        backgroundColor: ['#38bdf8', '#6366f1', '#f59e0b', '#10b981'],
                        borderWidth: 0,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { labels: { color: '#e2e8f0' } },
                    },
                },
            });
        });
    </script>
@endpush
@endsection
