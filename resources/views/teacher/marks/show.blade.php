<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">{{ $moduleLabel ?? 'Record details' }}</p>
            <h2 class="mt-2 text-3xl font-bold tracking-tight text-white">{{ $mark->student?->name ?? 'Learner record' }}</h2>
            <p class="mt-2 max-w-3xl text-sm text-slate-400">Detailed view of the selected academic record.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <p class="text-sm text-slate-400">Student</p>
                    <p class="mt-2 text-lg font-semibold text-white">{{ $mark->student?->name ?? 'Unknown learner' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-400">Subject</p>
                    <p class="mt-2 text-lg font-semibold text-white">{{ $mark->subject?->name ?? 'Unassigned subject' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-400">Score</p>
                    <p class="mt-2 text-lg font-semibold text-white">{{ number_format($mark->score, 1) }} / {{ number_format($mark->max_score, 1) }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-400">Percentage</p>
                    <p class="mt-2 text-lg font-semibold text-white">{{ number_format($mark->percentage, 1) }}%</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm text-slate-400">Notes</p>
                    <p class="mt-2 text-sm text-slate-200">{{ $mark->notes ?: 'No notes provided.' }}</p>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route($routeBase . '.index') }}" class="rounded-full border border-white/10 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-white/5">Back to list</a>
                <a href="{{ route($routeBase . '.edit', $mark) }}" class="rounded-full bg-sky-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-400">Edit record</a>
            </div>

            @if (! empty($isAssignment) && $isAssignment)
                <div class="mt-8 border-t border-white/10 pt-6">
                    <h3 class="text-lg font-semibold text-white">Student Submissions</h3>
                    <div class="mt-4 space-y-4">
                        @forelse ($mark->submissions as $submission)
                            <article class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-white">{{ $submission->student?->name ?? 'Unknown student' }}</p>
                                        <p class="text-xs text-slate-400">Submitted {{ optional($submission->submitted_at)->diffForHumans() }}</p>
                                    </div>
                                    <span class="rounded-full bg-white/5 px-3 py-1 text-xs font-semibold text-slate-200">{{ ucfirst(str_replace('_', ' ', $submission->status)) }}</span>
                                </div>

                                @if ($submission->student_comment)
                                    <p class="mt-3 text-sm text-slate-300">{{ $submission->student_comment }}</p>
                                @endif

                                @if ($submission->submission_file_path)
                                    <a href="{{ asset('storage/' . $submission->submission_file_path) }}" target="_blank" class="mt-3 inline-flex text-sm font-semibold text-sky-300 hover:text-sky-200">Open attachment</a>
                                @endif

                                <form method="POST" action="{{ route('teacher.assignment-submissions.update', $submission) }}" class="mt-4 grid gap-3 md:grid-cols-3">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="grade" step="0.01" min="0" value="{{ old('grade', $submission->grade) }}" placeholder="Grade" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white" />
                                    <select name="status" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white">
                                        <option value="submitted" @selected($submission->status === 'submitted')>Submitted</option>
                                        <option value="reviewed" @selected($submission->status === 'reviewed')>Reviewed</option>
                                        <option value="needs_revision" @selected($submission->status === 'needs_revision')>Needs Revision</option>
                                    </select>
                                    <input type="text" name="teacher_feedback" value="{{ old('teacher_feedback', $submission->teacher_feedback) }}" placeholder="Feedback" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm text-white md:col-span-2" />
                                    <button type="submit" class="rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-400 md:col-span-1">Save Review</button>
                                </form>
                            </article>
                        @empty
                            <p class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">No submissions have been uploaded for this assignment yet.</p>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
