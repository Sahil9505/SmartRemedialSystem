@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Add Remedial Plan')

@section('content')
<div class="space-y-4 mb-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Teacher intervention</p>
        <h2 class="mt-2 text-3xl font-bold tracking-tight text-white">Add Remedial Plan</h2>
    </div>
</div>

<div class="mx-auto max-w-5xl py-4">
    <form method="POST" action="{{ route('teacher.remedial-plans.store') }}" class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
        @csrf
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">Student</label>
                <select name="student_id" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0">
                    <option value="">Select student</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>{{ $student->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">Subject</label>
                <select name="subject_id" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0">
                    <option value="">Select subject</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected(old('subject_id') == $subject->id)>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">Status</label>
                <select name="status" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0">
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">Started at</label>
                <input type="date" name="started_at" value="{{ old('started_at') }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0" />
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-300">Recommendation</label>
                <textarea name="recommendation" rows="4" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0">{{ old('recommendation') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-300">Progress notes</label>
                <textarea name="progress_notes" rows="4" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0">{{ old('progress_notes') }}</textarea>
            </div>
        </div>
        <div class="mt-6 flex flex-wrap gap-3">
            <button type="submit" class="rounded-full bg-sky-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-400">Save Plan</button>
            <a href="{{ route('teacher.remedial-plans.index') }}" class="rounded-full border border-white/10 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-white/5">Cancel</a>
        </div>
    </form>
</div>
@endsection
