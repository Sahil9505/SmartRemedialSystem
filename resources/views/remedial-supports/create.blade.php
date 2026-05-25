@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Assign Remedial Support')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="space-y-2 mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-500">Teacher workspace</p>
            <h2 class="text-3xl font-bold tracking-tight text-white">Assign Remedial Support</h2>
            <p class="max-w-3xl text-sm text-slate-400">Create a task, attach resources, assign a quiz, and add a recommendation for the student.</p>
        </div>

        <div class="grid gap-8 xl:grid-cols-3">
            <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur xl:col-span-2">
                <form action="{{ route('remedial-supports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">Student</label>
                            <select name="student_id" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                                <option value="">Select student</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>{{ $student->name }}</option>
                                @endforeach
                            </select>
                            @error('student_id')<p class="mt-2 text-sm text-rose-300">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">Subject</label>
                            <select name="subject_id" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                                <option value="">Select subject</option>
                                @foreach ($subjects as $subject)
                                    <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>{{ $subject->name }}</option>
                                @endforeach
                            </select>
                            @error('subject_id')<p class="mt-2 text-sm text-rose-300">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">Task Title</label>
                        <input type="text" name="task_title" value="{{ old('task_title') }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400" placeholder="Example: DBMS revision plan">
                        @error('task_title')<p class="mt-2 text-sm text-rose-300">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">Task Details</label>
                        <textarea name="task_details" rows="5" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400" placeholder="Describe what the student should do">{{ old('task_details') }}</textarea>
                        @error('task_details')<p class="mt-2 text-sm text-rose-300">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-300">Recommendation</label>
                        <textarea name="recommendation" rows="4" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400" placeholder="Add a personalized recommendation">{{ old('recommendation') }}</textarea>
                        @error('recommendation')<p class="mt-2 text-sm text-rose-300">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">Resource Title</label>
                            <input type="text" name="resource_title" value="{{ old('resource_title') }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400" placeholder="Beginner notes, worksheet, guide...">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">Resource File</label>
                            <input type="file" name="resource_file" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition file:mr-4 file:rounded-full file:border-0 file:bg-sky-500/10 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-sky-300 hover:file:bg-sky-500/20">
                        </div>
                    </div>

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">Quiz Title</label>
                            <input type="text" name="quiz_title" value="{{ old('quiz_title') }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400" placeholder="Weekly DBMS quiz">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">Quiz URL</label>
                            <input type="url" name="quiz_url" value="{{ old('quiz_url') }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400" placeholder="https://...">
                        </div>
                    </div>

                    <div class="grid gap-6 md:grid-cols-3">
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">Progress %</label>
                            <input type="number" name="progress_percent" min="0" max="100" value="{{ old('progress_percent', 0) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">Status</label>
                            <select name="status" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                                <option value="assigned" @selected(old('status', 'assigned') === 'assigned')>Assigned</option>
                                <option value="in_progress" @selected(old('status') === 'in_progress')>In Progress</option>
                                <option value="completed" @selected(old('status') === 'completed')>Completed</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-300">Due Date</label>
                            <input type="date" name="due_date" value="{{ old('due_date') }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400">
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <button type="submit" class="rounded-full bg-sky-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-400">Save support task</button>
                        <a href="{{ route('remedial-supports.index') }}" class="rounded-full border border-white/10 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:border-sky-400 hover:text-sky-300">Cancel</a>
                    </div>
                </form>
            </section>

            <aside class="space-y-6 xl:sticky xl:top-6 xl:self-start">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-300">Weak subject hints</p>
                    <h3 class="mt-2 text-xl font-semibold text-white">Suggestions to target</h3>
                    <div class="mt-4 space-y-3">
                        @forelse ($weakAreas as $student)
                            <div class="rounded-2xl border border-white/10 bg-slate-900/60 p-4 text-sm text-slate-300">
                                <p class="font-semibold text-white">{{ $student['student_name'] }}</p>
                                <p class="text-slate-400">{{ count($student['weak_subjects']) }} weak subject(s)</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-400">No weak areas detected yet.</p>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
