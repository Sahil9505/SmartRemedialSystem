@extends('layouts.student')

@section('page_title', 'Recommendations')

@section('content')
<div class="space-y-8 pb-8">
        {{-- AI indicators --}}
        <div class="space-y-2">
            <x-ai-indicator label="Generating recommendations..."         color="indigo" :hide-after-ms="1800" />
            <x-ai-indicator label="Computing improvement priorities..."   color="teal"   :hide-after-ms="2600" />
        </div>

        <!-- Performance Summary -->
        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Overall Status</p>
                <p class="mt-3 text-3xl font-bold {{ $riskLevel == 'Good' ? 'text-emerald-300' : ($riskLevel == 'Average' ? 'text-yellow-300' : 'text-red-300') }}">
                    {{ $riskLevel ?? 'Calculating...' }}
                </p>
                <p class="mt-2 text-xs text-slate-500">Performance classification</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Priority Areas</p>
                <p class="mt-3 text-3xl font-bold text-white">{{ $priorityCount ?? 0 }}</p>
                <p class="mt-2 text-xs text-slate-500">Subjects needing focus</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Potential Improvement</p>
                <p class="mt-3 text-3xl font-bold text-sky-300">{{ $improvementPotential ?? 0 }}%</p>
                <p class="mt-2 text-xs text-slate-500">With focused effort</p>
            </div>
        </div>

        <!-- Action Items -->
        <div class="space-y-6">
            @forelse ($recommendations ?? [] as $recommendation)
                <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-sky-500/20 text-sky-300">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.25em] text-slate-300">{{ strtoupper($recommendation['type'] ?? 'general') }}</span>
                                    @if (! empty($recommendation['subject_name']))
                                        <span class="rounded-full border border-sky-400/20 bg-sky-400/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.25em] text-sky-300">{{ $recommendation['subject_name'] }}</span>
                                    @endif
                                </div>
                                <h3 class="mt-3 text-lg font-semibold text-white">{{ $recommendation['title'] ?? 'Recommendation' }}</h3>
                                <p class="mt-2 text-slate-300">{{ $recommendation['summary'] ?? $recommendation['description'] ?? '' }}</p>
                                @if (! empty($recommendation['subject_code']))
                                    <p class="mt-2 text-xs uppercase tracking-[0.25em] text-slate-500">Subject: {{ $recommendation['subject_code'] }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="inline-flex rounded-full {{ ($recommendation['priority'] ?? 'normal') === 'high' ? 'bg-red-400/20 text-red-300' : (($recommendation['priority'] ?? 'normal') === 'medium' ? 'bg-yellow-400/20 text-yellow-300' : 'bg-emerald-400/20 text-emerald-300') }} px-3 py-1 text-xs font-semibold">
                                {{ ucfirst($recommendation['priority'] ?? 'normal') }}
                            </span>
                            @if (isset($recommendation['action_link']))
                                <a href="{{ $recommendation['action_link'] }}" class="inline-flex rounded-full bg-sky-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-400">
                                    {{ $recommendation['action_text'] ?? 'Take Action' }}
                                </a>
                            @endif
                        </div>
                    </div>

                    <details class="mt-5 rounded-2xl border border-white/10 bg-slate-950/40 p-4">
                        <summary class="cursor-pointer list-none text-sm font-semibold text-sky-300">Expand coaching notes</summary>
                        <div class="mt-4 space-y-4 text-sm text-slate-300">
                            @if (! empty($recommendation['reasons']))
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Why this was triggered</p>
                                    <ul class="mt-2 space-y-1.5">
                                        @foreach ($recommendation['reasons'] as $reason)
                                            <li>• {{ $reason }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if (! empty($recommendation['strategy']))
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Improvement strategy</p>
                                    <ul class="mt-2 space-y-1.5">
                                        @foreach ($recommendation['strategy'] as $step)
                                            <li>• {{ $step }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="grid gap-3 md:grid-cols-3">
                                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-3">
                                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Daily goal</p>
                                    <p class="mt-2 text-sm text-slate-200">{{ $recommendation['daily_goal'] ?? 'Keep following the plan.' }}</p>
                                </div>
                                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-3">
                                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Revision technique</p>
                                    <p class="mt-2 text-sm text-slate-200">{{ $recommendation['revision_technique'] ?? 'Use recall-based practice.' }}</p>
                                </div>
                                <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-3">
                                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Recovery estimate</p>
                                    <p class="mt-2 text-sm text-slate-200">{{ $recommendation['expected_recovery_time'] ?? '1-2 weeks with consistency.' }}</p>
                                </div>
                            </div>

                            @if (! empty($recommendation['resources']))
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Suggested links</p>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        @foreach ($recommendation['resources'] as $resource)
                                            <a href="{{ $resource['url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-slate-200 transition hover:border-sky-400/50 hover:bg-sky-400/10">
                                                <span class="rounded-full bg-sky-400/10 px-2 py-0.5 text-[10px] uppercase tracking-[0.3em] text-sky-300">{{ $resource['badge'] ?? $resource['type'] ?? 'Link' }}</span>
                                                {{ $resource['title'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </details>
                </article>
            @empty
                <x-empty-state
                    color="indigo"
                    title="You're on track — no active recommendations"
                    message="The AI coaching engine generates personalised recommendations based on your quiz scores, attendance, and subject performance. Recommendations will appear here as data is recorded."
                    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />'
                />
            @endforelse
        </div>

        <!-- Resources Section -->
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Support Resources</p>
            <h3 class="mt-2 text-xl font-semibold text-white">Available Help</h3>
            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <a href="{{ route('remedial-supports.index') }}" class="rounded-2xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-sky-400/60 hover:bg-sky-400/10">
                    <p class="font-semibold text-white">Remedial Support Tasks</p>
                    <p class="mt-1 text-sm text-slate-400">Access personalized remedial tasks tailored to your weak areas.</p>
                </a>
                <a href="{{ route('student.performance') }}" class="rounded-2xl border border-white/10 bg-slate-900/70 p-4 transition hover:border-sky-400/60 hover:bg-sky-400/10">
                    <p class="font-semibold text-white">My Performance</p>
                    <p class="mt-1 text-sm text-slate-400">Review your marks, attendance, and subject trends in one place.</p>
                </a>
            </div>
        </div>
    </div>
@endsection
