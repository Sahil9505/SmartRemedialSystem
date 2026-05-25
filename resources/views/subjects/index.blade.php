@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Subjects')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">{{ $isTeacher ? 'Teacher workspace' : 'Admin catalog' }}</p>
            <h2 class="mt-2 text-3xl font-bold tracking-tight text-white">Subjects</h2>
            <p class="mt-2 max-w-3xl text-sm text-slate-400">Manage the subject catalog used across marks, attendance, remedial plans, and analytics.</p>
        </div>
        <a href="{{ route($routeBase . '.create') }}" class="inline-flex items-center justify-center rounded-full bg-sky-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-400">Add Subject</a>
    </div>
</div>

<div class="mx-auto max-w-[1600px] py-4">
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
        <form method="GET" action="{{ route($routeBase . '.index') }}" class="flex flex-col gap-3 md:flex-row">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search by name or code" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:ring-0" />
            <button class="rounded-2xl bg-sky-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-400" type="submit">Search</button>
            <a href="{{ route($routeBase . '.index') }}" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-white/5">Reset</a>
        </form>
    </div>

    <div class="mt-6 overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-2xl shadow-slate-950/20 backdrop-blur">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-white/10">
                <thead class="bg-slate-900/70">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Subject</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Code</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Semester</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Credits</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Teacher</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Usage</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($subjects as $subject)
                        <tr class="hover:bg-white/5">
                            <td class="px-6 py-4 text-sm font-medium text-white">{{ $subject->name }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $subject->code }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $subject->semester ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $subject->credits ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $subject->teacher?->name ?? 'Unassigned' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-400">{{ $subject->performance_records_count }} records · {{ $subject->remedial_plans_count }} plans</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route($routeBase . '.edit', $subject) }}" class="rounded-full border border-white/10 px-4 py-2 text-xs font-semibold text-slate-200 transition hover:border-sky-400/60 hover:bg-sky-400/10">Edit</a>
                                    <form method="POST" action="{{ route($routeBase . '.destroy', $subject) }}" onsubmit="return confirm('Delete this subject?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-full border border-rose-400/20 bg-rose-400/10 px-4 py-2 text-xs font-semibold text-rose-200 transition hover:bg-rose-400/20" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-slate-400">No subjects found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-white/10 px-6 py-4">{{ $subjects->links() }}</div>
    </div>
</div>
@endsection
