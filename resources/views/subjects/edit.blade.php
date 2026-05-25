@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Edit Subject')

@section('content')
<div class="space-y-4 mb-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">{{ $isTeacher ? 'Teacher workspace' : 'Admin catalog' }}</p>
        <h2 class="mt-2 text-3xl font-bold tracking-tight text-white">Edit Subject</h2>
    </div>
</div>

<div class="mx-auto max-w-4xl py-4">
    <form method="POST" action="{{ route($routeBase . '.update', $subject) }}" class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
        @csrf
        @method('PUT')
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">Name</label>
                <input type="text" name="name" value="{{ old('name', $subject->name) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">Code</label>
                <input type="text" name="code" value="{{ old('code', $subject->code) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">Semester</label>
                <input type="number" name="semester" min="1" max="12" value="{{ old('semester', $subject->semester) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-300">Credits</label>
                <input type="number" name="credits" min="1" max="30" value="{{ old('credits', $subject->credits) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0" />
            </div>
            @if (! $isTeacher)
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-slate-300">Assign Teacher</label>
                    <select name="teacher_id" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0">
                        <option value="">Unassigned</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected(old('teacher_id', $subject->teacher_id) == $teacher->id)>{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <input type="hidden" name="teacher_id" value="{{ auth()->id() }}">
            @endif
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-300">Description</label>
                <textarea name="description" rows="4" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:ring-0">{{ old('description', $subject->description) }}</textarea>
            </div>
        </div>
        <div class="mt-6 flex flex-wrap gap-3">
            <button type="submit" class="rounded-full bg-sky-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-400">Update Subject</button>
            <a href="{{ route($routeBase . '.index') }}" class="rounded-full border border-white/10 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-white/5">Cancel</a>
        </div>
    </form>
</div>
@endsection
