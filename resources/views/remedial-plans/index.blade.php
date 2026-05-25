@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Remedial Plans')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Teacher intervention</p>
            <h2 class="mt-2 text-3xl font-bold tracking-tight text-white">Remedial Plans</h2>
            <p class="mt-2 max-w-3xl text-sm text-slate-400">Plan targeted intervention for students with weak subjects or low performance scores.</p>
        </div>
        <a href="{{ route('teacher.remedial-plans.create') }}" class="inline-flex items-center justify-center rounded-full bg-sky-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-400">Add Plan</a>
    </div>
</div>

<div class="mx-auto max-w-[1600px] py-4">
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
        <form method="GET" action="{{ route('teacher.remedial-plans.index') }}" class="grid gap-3 md:grid-cols-3">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search student" class="rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:ring-0" />
            <select name="status" class="rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-sm text-white focus:border-sky-400 focus:ring-0">
                <option value="">All statuses</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="in_progress" @selected($status === 'in_progress')>In Progress</option>
                <option value="completed" @selected($status === 'completed')>Completed</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-2xl bg-sky-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-400">Filter</button>
                <a href="{{ route('teacher.remedial-plans.index') }}" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-white/5">Reset</a>
            </div>
        </form>
    </div>

    <div class="mt-6 overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-2xl shadow-slate-950/20 backdrop-blur">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-white/10">
                <thead class="bg-slate-900/70">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Student</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Subject</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Progress</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @forelse ($plans as $plan)
                        @php
                            $progressPercent = match ($plan->status) {
                                'completed' => 100,
                                'in_progress' => 50,
                                default => 0,
                            };
                        @endphp
                        <tr class="hover:bg-white/5">
                            <td class="px-6 py-4 text-sm font-medium text-white">{{ $plan->student?->name ?? 'Unknown learner' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $plan->subject?->name ?? 'General support' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ str_replace('_', ' ', ucfirst($plan->status)) }}</td>
                            <td class="px-6 py-4 text-sm text-slate-300">{{ $progressPercent }}%</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('teacher.remedial-plans.edit', $plan) }}" class="rounded-full border border-white/10 px-4 py-2 text-xs font-semibold text-slate-200 transition hover:border-sky-400/60 hover:bg-sky-400/10">Edit</a>
                                    <form method="POST" action="{{ route('teacher.remedial-plans.destroy', $plan) }}" onsubmit="return confirm('Delete this remedial plan?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full border border-rose-400/20 bg-rose-400/10 px-4 py-2 text-xs font-semibold text-rose-200 transition hover:bg-rose-400/20">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-400">No remedial plans found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-white/10 px-6 py-4">{{ $plans->links() }}</div>
    </div>
</div>
@endsection
