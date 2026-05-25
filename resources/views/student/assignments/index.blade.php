@extends('layouts.student')

@section('page_title', 'Assignments')

@section('content')
<div class="space-y-6 pb-8">
        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-sm text-emerald-200">{{ session('success') }}</div>
        @endif

        <div class="space-y-4">
            @forelse ($assignments as $assignment)
                @php
                    $submission = $assignment->submissions->first();
                @endphp
                <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">{{ $assignment->subject?->name ?? 'General subject' }}</p>
                            <h3 class="mt-2 text-xl font-semibold text-white">Assignment: {{ number_format($assignment->score, 1) }}/{{ number_format($assignment->max_score, 1) }}</h3>
                            <p class="mt-2 text-sm text-slate-400">{{ $assignment->notes ?: 'No assignment instructions attached.' }}</p>
                        </div>
                        <span class="rounded-full bg-white/5 px-3 py-1 text-xs font-semibold text-slate-200">{{ $submission ? ucfirst(str_replace('_', ' ', $submission->status)) : 'Not Submitted' }}</span>
                    </div>

                    <div class="mt-4 grid gap-3 text-sm text-slate-300 md:grid-cols-3">
                        <div>
                            <p class="text-slate-500">Due/recorded date</p>
                            <p>{{ optional($assignment->recorded_at)->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-slate-500">Grade</p>
                            <p>{{ $submission?->grade !== null ? number_format((float) $submission->grade, 1) : 'Pending' }}</p>
                        </div>
                        <div>
                            <p class="text-slate-500">Teacher feedback</p>
                            <p>{{ $submission?->teacher_feedback ?: 'No feedback yet' }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('student.assignments.submit', $assignment) }}" enctype="multipart/form-data" class="mt-6 grid gap-3 md:grid-cols-3">
                        @csrf
                        <input type="file" name="submission_file" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white" />
                        <input type="text" name="student_comment" value="{{ old('student_comment', $submission?->student_comment) }}" placeholder="Submission comment" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white md:col-span-2" />
                        <button type="submit" class="rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-400 md:col-span-1">Submit / Update</button>
                    </form>
                </article>
            @empty
                <div class="rounded-3xl border border-dashed border-white/10 bg-white/5 p-10 text-center text-slate-400">No assignments available right now.</div>
            @endforelse
        </div>

        <div class="mt-6">{{ $assignments->links() }}</div>
    </div>
@endsection
