@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Edit Remedial Support')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="space-y-2 mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-500">Teacher workspace</p>
            <h2 class="text-3xl font-bold tracking-tight text-white">Edit Remedial Support</h2>
            <p class="max-w-3xl text-sm text-slate-400">Update the task, resources, quiz, recommendation, and progress details.</p>
        </div>

        <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <form action="{{ route('remedial-supports.update', $support) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">Student</label>
                        <select name="student_id" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" @selected(old('student_id', $support->student_id) == $student->id)>{{ $student->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">Subject</label>
                        <select name="subject_id" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}" @selected(old('subject_id', $support->subject_id) == $subject->id)>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">Task Title</label>
                        <input type="text" name="task_title" value="{{ old('task_title', $support->task_title) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">Resource Title</label>
                        <input type="text" name="resource_title" value="{{ old('resource_title', $support->resource_title) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-300">Task Details</label>
                    <textarea name="task_details" rows="5" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">{{ old('task_details', $support->task_details) }}</textarea>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-300">Recommendation</label>
                    <textarea name="recommendation" rows="4" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">{{ old('recommendation', $support->recommendation) }}</textarea>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">Resource File</label>
                        <input type="file" name="resource_file" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition file:mr-4 file:rounded-full file:border-0 file:bg-sky-500/10 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-sky-300 hover:file:bg-sky-500/20">
                        @if ($support->resource_path)
                            <p class="mt-2 text-xs text-slate-400">Current file: <a class="text-sky-300" href="{{ Storage::url($support->resource_path) }}" target="_blank">View resource</a></p>
                        @endif
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">Quiz Title</label>
                        <input type="text" name="quiz_title" value="{{ old('quiz_title', $support->quiz_title) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-3">
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">Quiz URL</label>
                        <input type="url" name="quiz_url" value="{{ old('quiz_url', $support->quiz_url) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">Progress %</label>
                        <input type="number" name="progress_percent" min="0" max="100" value="{{ old('progress_percent', $support->progress_percent) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">Status</label>
                        <select name="status" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                            <option value="assigned" @selected(old('status', $support->status) === 'assigned')>Assigned</option>
                            <option value="in_progress" @selected(old('status', $support->status) === 'in_progress')>In Progress</option>
                            <option value="completed" @selected(old('status', $support->status) === 'completed')>Completed</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-300">Due Date</label>
                    <input type="date" name="due_date" value="{{ old('due_date', optional($support->due_date)->format('Y-m-d')) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <button type="submit" class="rounded-full bg-sky-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-400">Update support task</button>
                    <a href="{{ route('remedial-supports.index') }}" class="rounded-full border border-white/10 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:border-sky-400 hover:text-sky-300">Cancel</a>
                </div>
            </form>
        </section>
    </div>
@endsection
