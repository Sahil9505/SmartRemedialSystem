@extends('layouts.student')

@section('page_title', 'My Subjects')

@section('content')
<div class="space-y-6 pb-8">
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($subjectProfiles ?? [] as $subject)
                <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">{{ $subject['subject_code'] }}</p>
                            <h3 class="mt-2 text-xl font-semibold text-white">{{ $subject['subject_name'] }}</h3>
                            <p class="mt-2 text-sm text-slate-400">Teacher: {{ $subject['teacher_name'] }}</p>
                            <p class="mt-1 text-xs text-slate-500">Semester {{ $subject['semester'] ?? '—' }} · {{ $subject['credits'] ?? '—' }} credits</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $subject['status'] === 'Good' ? 'bg-emerald-400/10 text-emerald-300' : ($subject['status'] === 'Moderate' || $subject['status'] === 'No data' ? 'bg-amber-400/10 text-amber-300' : 'bg-rose-400/10 text-rose-300') }}">{{ $subject['status'] }}</span>
                    </div>

                    @if($subject['has_data'] ?? true)
                        <div class="mt-5 space-y-3 text-sm">
                            <div class="flex items-center justify-between text-slate-300"><span>Marks</span><span>{{ number_format($subject['marks'], 1) }}%</span></div>
                            <div class="flex items-center justify-between text-slate-300"><span>Attendance</span><span>{{ number_format($subject['attendance'], 1) }}%</span></div>
                            <div class="flex items-center justify-between text-slate-300"><span>Assignments</span><span>{{ number_format($subject['assignments'], 1) }}%</span></div>
                            <div class="flex items-center justify-between text-slate-300"><span>Quizzes</span><span>{{ number_format($subject['quizzes'], 1) }}%</span></div>
                        </div>

                        <div class="mt-5">
                            <div class="h-2 rounded-full bg-white/10">
                                <div class="h-2 rounded-full {{ $subject['status'] === 'Good' ? 'bg-emerald-400' : ($subject['status'] === 'Moderate' ? 'bg-amber-400' : 'bg-rose-400') }}" style="width: {{ min(100, max(0, $subject['average'])) }}%"></div>
                            </div>
                            <p class="mt-2 text-xs text-slate-500">Overall subject average: {{ number_format($subject['average'], 1) }}%</p>
                        </div>
                    @else
                        <p class="mt-5 rounded-2xl border border-amber-400/10 bg-amber-400/5 px-4 py-3 text-sm text-amber-200">This subject has been added, but no marks, attendance, assignments, or quizzes have been recorded yet.</p>
                    @endif
                </article>
            @empty
                <div class="rounded-3xl border border-dashed border-white/10 bg-white/5 p-10 text-center text-slate-400 md:col-span-2 xl:col-span-3">No subjects have been added yet.</div>
            @endforelse
        </div>
    </div>
@endsection
