@extends($layout)

@section('page_title', 'Learning Profile')

@section('content')
<div class="space-y-8 pb-8">
    {{-- AI loading indicator --}}
    <x-ai-indicator
        label="Analyzing learning profile..."
        color="teal"
        :hide-after-ms="2200"
    />

    <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-6 shadow-2xl backdrop-blur-xl sm:p-8 relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(14,165,233,0.14),_transparent_35%)]"></div>
        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="space-y-3">
                <a href="{{ $backRoute }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sky-300 hover:text-sky-200 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    {{ $backLabel }}
                </a>
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.25em] text-sky-300">
                        Learning Style Detection
                    </span>
                    <h1 class="mt-4 text-3xl font-black tracking-tight text-white sm:text-4xl">
                        {{ $student->name }}
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm text-slate-300">
                        This profile identifies the teaching approach most likely to help the student recover gaps and build stronger study habits.
                    </p>
                </div>
            </div>

            <div class="rounded-3xl border border-white/10 bg-slate-950/60 p-5 min-w-[220px] text-center">
                <div class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Confidence</div>
                <div class="mt-2 text-5xl font-black text-white">{{ number_format($learningProfile['confidence'] ?? 0, 0) }}%</div>
                <div class="mt-2 text-xs text-slate-400">Based on quiz, assignment, and attendance signals</div>
            </div>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl border border-white/10 bg-slate-900/40 p-5 shadow-xl">
            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-slate-500">Learning Style</p>
            <p class="mt-3 text-2xl font-black text-white">{{ $learningProfile['learning_style'] ?? 'Reading/Writing Learner' }}</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-slate-900/40 p-5 shadow-xl">
            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-slate-500">Attention Span</p>
            <p class="mt-3 text-2xl font-black text-sky-300">{{ number_format($learningProfile['attention_span'] ?? 0, 0) }}/100</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-slate-900/40 p-5 shadow-xl">
            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-slate-500">Quiz Preference</p>
            <p class="mt-3 text-sm font-semibold leading-relaxed text-white">{{ $learningProfile['quiz_preference'] ?? 'Guided written practice' }}</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-slate-900/40 p-5 shadow-xl">
            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-slate-500">Resource Preference</p>
            <p class="mt-3 text-sm font-semibold leading-relaxed text-white">{{ $learningProfile['resource_preference'] ?? 'Text notes and question banks' }}</p>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
        <div class="rounded-[2rem] border border-sky-500/20 bg-sky-500/5 p-6 shadow-xl">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-500/10 text-sky-300 border border-sky-500/20">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-6-6h12" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-sky-300/80">Suggested Teaching Method</p>
                    <h2 class="text-xl font-black text-white">What teachers should do</h2>
                </div>
            </div>
            <p class="mt-4 text-sm leading-relaxed text-slate-200">
                {{ $learningProfile['recommended_method'] ?? 'Use structured notes, summaries, and frequent written recall checks.' }}
            </p>
        </div>

        <div class="rounded-[2rem] border border-emerald-500/20 bg-emerald-500/5 p-6 shadow-xl">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500/10 text-emerald-300 border border-emerald-500/20">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-emerald-300/80">Recommended Study Strategy</p>
                    <h2 class="text-xl font-black text-white">What the student should do</h2>
                </div>
            </div>
            <p class="mt-4 text-sm leading-relaxed text-slate-200">
                {{ $learningProfile['study_strategy'] ?? 'Rewrite the notes in your own words and turn each page into short questions.' }}
            </p>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-[2rem] border border-white/10 bg-slate-900/40 p-6 shadow-xl xl:col-span-2">
            <h2 class="text-xl font-black text-white">Why this style was chosen</h2>
            <p class="mt-2 text-sm text-slate-400">These signals are derived from the performance data already stored in the application.</p>
            <div class="mt-5 space-y-3">
                @forelse(($learningProfile['signals'] ?? []) as $signal)
                    <div class="rounded-2xl border border-white/5 bg-slate-950/50 px-4 py-3 text-sm text-slate-200">
                        {{ $signal }}
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-white/10 px-4 py-6 text-center text-slate-400">
                        No learning signals were available yet.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="rounded-[2rem] border border-white/10 bg-slate-900/40 p-6 shadow-xl">
            <h2 class="text-xl font-black text-white">Profile Summary</h2>
            <div class="mt-5 space-y-4 text-sm text-slate-300">
                <div class="flex items-center justify-between gap-4">
                    <span>Student ID</span>
                    <span class="font-semibold text-white">{{ $student->id }}</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span>Class</span>
                    <span class="font-semibold text-white">{{ $student->class_name ?? 'Not assigned' }}</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span>Section</span>
                    <span class="font-semibold text-white">{{ $student->section ?? 'N/A' }}</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span>Last updated</span>
                    <span class="font-semibold text-white">{{ $learningProfile['profile']->updated_at?->format('M d, Y') ?? now()->format('M d, Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection