@extends('layouts.student')

@section('page_title', 'Weak Subjects')

@section('content')
<div class="space-y-8 pb-8">
        <!-- Alert Banner -->
        @if (count($weakSubjects ?? []) > 0)
            <div class="rounded-3xl border border-rose-400/20 bg-rose-400/10 p-6 text-rose-200">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold">Weak Subjects Detected</h3>
                        <p class="mt-1 text-sm">You have {{ count($weakSubjects) }} subject(s) below the recovery threshold (below 40%). We recommend enrolling in remedial support to improve your performance.</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Weak Subjects Cards -->
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($weakSubjects ?? [] as $subject)
                <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Subject</p>
                            <h3 class="mt-2 text-xl font-semibold text-white">{{ $subject['subject_name'] }}</h3>
                            <p class="mt-2 text-sm text-slate-400">{{ $subject['subject_code'] ?? 'N/A' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-3xl font-bold text-red-300">{{ number_format($subject['average'], 1) }}%</p>
                            <span class="inline-flex mt-2 rounded-full bg-red-400/10 px-3 py-1 text-xs font-semibold text-red-300">Below threshold</span>
                        </div>
                    </div>

                    <div class="mt-4 space-y-2 border-t border-white/10 pt-4">
                        <p class="text-sm text-slate-400">Recommended study hours: {{ $subject['recommended_hours'] }} per week</p>
                        <div class="space-y-3 text-sm text-slate-300">
                            <div>
                                <p class="font-semibold text-white">Why weak</p>
                                <ul class="mt-2 list-disc space-y-1 pl-5 text-slate-400">
                                    @foreach ($subject['why_weak'] as $reason)
                                        <li>{{ $reason }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div>
                                <p class="font-semibold text-white">Tips</p>
                                <ul class="mt-2 list-disc space-y-1 pl-5 text-slate-400">
                                    @foreach ($subject['improvement_tips'] as $tip)
                                        <li>{{ $tip }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div>
                                <p class="font-semibold text-white">Common mistakes</p>
                                <ul class="mt-2 list-disc space-y-1 pl-5 text-slate-400">
                                    @foreach ($subject['common_mistakes'] as $mistake)
                                        <li>{{ $mistake }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <p class="text-slate-400"><span class="font-semibold text-white">Practice strategy:</span> {{ $subject['practice_strategy'] }}</p>
                        </div>
                        <a href="{{ route('student.resources') }}" class="inline-flex rounded-2xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-400">
                            Get remedial support
                        </a>
                    </div>
                </article>
            @empty
                <x-empty-state
                    color="green"
                    title="All subjects are performing well!"
                    message="Excellent work — none of your subjects are below the 40% recovery threshold. Keep revising consistently to maintain this standard and push towards higher scores."
                    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'
                />
            @endforelse
        </div>

        <!-- Strong Subjects -->
        @if (count($strongSubjects ?? []) > 0)
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-emerald-300">Strength areas</p>
                <h3 class="mt-2 text-xl font-semibold text-white">Your best subjects</h3>
                <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($strongSubjects ?? [] as $subject)
                        <div class="rounded-2xl border border-white/10 bg-slate-900/70 p-4">
                            <p class="font-semibold text-white">{{ $subject['subject_name'] }}</p>
                            <p class="mt-2 text-2xl font-bold text-emerald-300">{{ number_format($subject['average'], 1) }}%</p>
                            <p class="mt-1 text-sm text-slate-400">Keep it up!</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
