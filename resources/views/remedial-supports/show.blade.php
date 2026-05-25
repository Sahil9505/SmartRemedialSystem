@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Support details: ' . $support->task_title)

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="space-y-2 mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-500">Support detail</p>
            <h2 class="text-3xl font-bold tracking-tight text-white">{{ $support->task_title }}</h2>
            <p class="max-w-3xl text-sm text-slate-400">{{ $support->student?->name }} · {{ $support->subject?->name }}</p>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-emerald-300">{{ session('success') }}</div>
        @endif

        <div class="grid gap-8 xl:grid-cols-3">
            <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-sm text-slate-400">Status</p>
                        <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $support->status === 'completed' ? 'bg-emerald-400/10 text-emerald-300' : ($support->status === 'in_progress' ? 'bg-amber-400/10 text-amber-300' : 'bg-sky-400/10 text-sky-300') }}">
                            {{ str_replace('_', ' ', $support->status) }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-400">Progress: <span class="font-semibold text-white">{{ $support->progress_percent }}%</span></p>
                </div>

                <div class="mt-6 space-y-4 text-sm text-slate-300">
                    <p><span class="font-semibold text-white">Task:</span> {{ $support->task_details }}</p>
                    <p><span class="font-semibold text-white">Recommendation:</span> {{ $support->recommendation }}</p>
                    @if ($support->student_notes)
                        <p><span class="font-semibold text-white">Student notes:</span> {{ $support->student_notes }}</p>
                    @endif
                    @if ($support->resource_title || $support->resource_path)
                        <p><span class="font-semibold text-white">Resource:</span>
                            @if ($support->resource_title)
                                {{ $support->resource_title }}
                            @endif
                            @if ($support->resource_path)
                                <a href="{{ Storage::url($support->resource_path) }}" target="_blank" class="text-sky-300">Open file</a>
                            @endif
                        </p>
                    @endif
                    @if ($support->student_attachment_path)
                        <p><span class="font-semibold text-white">Student upload:</span> <a href="{{ Storage::url($support->student_attachment_path) }}" target="_blank" class="text-sky-300">Open uploaded file</a></p>
                    @endif
                    @if ($support->quiz_title)
                        <p><span class="font-semibold text-white">Quiz:</span> {{ $support->quiz_title }} @if ($support->quiz_url) <a href="{{ $support->quiz_url }}" target="_blank" class="text-sky-300">Open quiz</a> @endif</p>
                    @endif
                </div>

                @if (auth()->user()?->isStudent() && $support->student_id === auth()->id())
                    <form method="POST" action="{{ route('remedial-supports.update', $support) }}" enctype="multipart/form-data" class="mt-8 space-y-4 rounded-2xl border border-white/10 bg-slate-900/60 p-5">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">Progress %</label>
                            <input type="number" name="progress_percent" min="0" max="100" value="{{ old('progress_percent', $support->progress_percent) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">Completion status</label>
                            <select name="status" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                                <option value="assigned" @selected($support->status === 'assigned')>Assigned</option>
                                <option value="in_progress" @selected($support->status === 'in_progress')>In Progress</option>
                                <option value="completed" @selected($support->status === 'completed')>Completed</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">Student notes</label>
                            <textarea name="student_notes" rows="4" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">{{ old('student_notes', $support->student_notes) }}</textarea>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">Upload assignment / evidence</label>
                            <input type="file" name="student_attachment" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                        </div>

                        <button type="submit" class="rounded-full bg-sky-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-400">Save progress</button>
                    </form>
                @endif
            </section>

            <aside class="space-y-6">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-300">Weak subject snapshot</p>
                    <div class="mt-4 space-y-3">
                        @forelse (($support->weak_subject_snapshot['weak_subjects'] ?? []) as $subject)
                            <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4 text-sm text-slate-300">
                                <p class="font-semibold text-white">{{ $subject['subject_name'] }}</p>
                                <p class="text-slate-400">{{ number_format($subject['average_score'], 1) }}%</p>
                                <p class="mt-2 text-xs text-slate-400">{{ $subject['recommendation'] }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-400">No weak subject snapshot stored.</p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-300">Recommendations</p>
                    <div class="mt-4 space-y-3 text-sm text-slate-300">
                        @forelse ($recommendations as $recommendation)
                            <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">{{ $recommendation }}</div>
                        @empty
                            <p class="text-slate-400">No recommendations available.</p>
                        @endforelse
                    </div>
                </div>

                @if (auth()->user()?->isTeacher())
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                        <div class="flex gap-3">
                            <a href="{{ route('remedial-supports.edit', $support) }}" class="rounded-full bg-sky-500/10 px-4 py-2 text-sm font-semibold text-sky-300 ring-1 ring-sky-400/20 transition hover:bg-sky-500/20">Edit</a>
                            <form method="POST" action="{{ route('remedial-supports.destroy', $support) }}" onsubmit="return confirm('Delete this remedial support?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full bg-rose-500/10 px-4 py-2 text-sm font-semibold text-rose-300 ring-1 ring-rose-400/20 transition hover:bg-rose-500/20">Delete</button>
                            </form>
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
