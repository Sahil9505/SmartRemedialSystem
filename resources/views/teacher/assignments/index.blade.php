@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Assignments')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Assignments Management</h1>
            <p class="mt-2 text-slate-400">Create assignments, track submissions, and evaluate student work</p>
        </div>
        <a href="{{ route('teacher.assignments.create') }}" class="mt-4 sm:mt-0 inline-flex items-center px-6 py-3 bg-sky-500 hover:bg-sky-400 text-white font-semibold rounded-full transition duration-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Create Assignment
        </a>
    </div>
</div>

<div class="space-y-6">
    <!-- Stats Section -->
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-sm text-slate-400">Total Assignments</p>
            <p class="mt-2 text-3xl font-black text-white">{{ $marks->total() }}</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-sm text-slate-400">Avg Completion</p>
            <p class="mt-2 text-3xl font-black text-emerald-400">{{ number_format($marks->avg('percentage') ?? 0, 1) }}%</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-sm text-slate-400">Submissions</p>
            <p class="mt-2 text-3xl font-black text-sky-400">{{ $marks->sum('max_score') ?? 0 }}</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-sm text-slate-400">Filter</p>
            <p class="mt-2 text-lg font-bold text-white">{{ $subject_id ? 'By Subject' : 'All Subjects' }}</p>
        </div>
    </div>

    <!-- Flash Messages -->
    @if ($message = Session::get('success'))
        <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-2xl text-emerald-300 flex items-start">
            <svg class="w-6 h-6 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <div>
                <h3 class="font-bold">Success</h3>
                <p class="text-sm text-emerald-400/90">{{ $message }}</p>
            </div>
        </div>
    @endif

    <!-- Filter Section -->
    <div class="bg-white/5 rounded-3xl p-6 border border-white/10 backdrop-blur">
        <form method="GET" action="{{ route('teacher.assignments.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-2">Subject</label>
                <select name="subject_id" class="w-full px-4 py-3 bg-slate-900/70 border border-white/10 rounded-2xl text-white focus:outline-none focus:border-sky-400 focus:ring-0">
                    <option value="">All Subjects</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @if ($subject_id == $subject->id) selected @endif>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-300 mb-2">Search Student</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Name or email..." class="w-full px-4 py-3 bg-slate-900/70 border border-white/10 rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-0">
            </div>
            <div class="flex gap-2 items-end">
                <button type="submit" class="flex-1 py-3 bg-sky-500 text-white font-semibold rounded-2xl hover:bg-sky-400 transition duration-200">
                    Filter
                </button>
                @if ($search || $subject_id)
                    <a href="{{ route('teacher.assignments.index') }}" class="px-5 py-3 border border-white/10 text-slate-300 font-semibold rounded-2xl hover:bg-white/5 transition duration-200">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Assignments Table -->
    <div class="bg-white/5 rounded-3xl border border-white/10 overflow-hidden shadow-2xl backdrop-blur">
        @if ($marks->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-900/70 border-b border-white/10">
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Student</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Subject</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Score</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Completion %</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Submitted On</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach ($marks as $assignment)
                            <tr class="hover:bg-white/5 transition duration-150">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-semibold text-white">{{ $assignment->student->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $assignment->student->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-purple-500/10 text-purple-300 ring-1 ring-purple-500/20">
                                        {{ $assignment->subject->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-medium text-white">
                                    {{ number_format($assignment->score, 1) }} / {{ number_format($assignment->max_score, 1) }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-sm font-bold @if ($assignment->percentage >= 70) text-emerald-400 @elseif ($assignment->percentage >= 50) text-amber-400 @else text-rose-400 @endif">
                                        {{ number_format($assignment->percentage, 1) }}%
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-300">
                                    {{ $assignment->recorded_at->format('M d, Y H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $status = $assignment->percentage >= 70 ? 'Completed' : ($assignment->percentage >= 50 ? 'In Progress' : 'Needs Attention');
                                        $statusClass = $assignment->percentage >= 70 ? 'bg-emerald-500/10 text-emerald-300 ring-1 ring-emerald-500/20' : ($assignment->percentage >= 50 ? 'bg-amber-500/10 text-amber-300 ring-1 ring-amber-500/20' : 'bg-rose-500/10 text-rose-300 ring-1 ring-rose-500/20');
                                    @endphp
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('teacher.assignments.show', $assignment) }}" class="inline-flex items-center px-4 py-2 border border-white/10 hover:bg-white/5 text-slate-200 text-xs font-semibold rounded-full transition duration-200">
                                            View
                                        </a>
                                        <a href="{{ route('teacher.assignments.edit', $assignment) }}" class="inline-flex items-center px-4 py-2 bg-sky-500 hover:bg-sky-400 text-white text-xs font-semibold rounded-full transition duration-200">
                                            Grade
                                        </a>
                                        <form method="POST" action="{{ route('teacher.assignments.destroy', $assignment) }}" class="inline-flex" onsubmit="return confirm('Delete this assignment?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 border border-rose-500/20 text-xs font-semibold rounded-full transition duration-200">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="border-t border-white/10 px-6 py-4">
                {{ $marks->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <svg class="mx-auto h-12 w-12 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h3 class="mt-4 text-lg font-bold text-white">No assignments recorded</h3>
                <p class="mt-2 text-slate-400 text-sm">Start by creating your first assignment.</p>
                <a href="{{ route('teacher.assignments.create') }}" class="mt-4 inline-flex items-center px-5 py-3 bg-sky-500 hover:bg-sky-400 text-white font-semibold rounded-full transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Create Assignment
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
