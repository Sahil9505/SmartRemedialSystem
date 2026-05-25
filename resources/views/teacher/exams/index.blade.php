@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Exams')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
                Academic Evaluations
            </div>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Exams Management</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Configure exams (Mid-terms, Finals, Unit Tests) and specify max scores to map marks to specific milestones.</p>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('teacher.exams.create') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-sky-500/20 transition duration-200 hover:-translate-y-0.5">
                <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Create Exam
            </a>
        </div>
    </div>
</div>

<div class="space-y-6">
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

    <div class="bg-white/5 rounded-3xl border border-white/10 overflow-hidden shadow-2xl backdrop-blur">
        @if ($exams->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-white/10 bg-slate-900/70">
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Exam Details</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Code</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Max Marks</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Linked Marks</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Date</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach ($exams as $exam)
                            <tr class="hover:bg-white/5 transition">
                                <td class="px-6 py-5 align-top">
                                    <div>
                                        <p class="text-sm font-semibold text-white">{{ $exam->name }}</p>
                                        @if($exam->description)
                                            <p class="text-xs text-slate-400 mt-1 max-w-sm">{{ $exam->description }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-5 align-top">
                                    <span class="inline-flex items-center rounded-md bg-sky-400/10 px-2.5 py-1 text-xs font-bold text-sky-300 border border-sky-400/20">
                                        {{ $exam->exam_code }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-center align-top font-bold text-white">
                                    {{ $exam->max_marks }}
                                </td>
                                <td class="px-6 py-5 text-center align-top text-slate-400 font-semibold">
                                    {{ $exam->marks_count }} records
                                </td>
                                <td class="px-6 py-5 align-top text-sm text-slate-300">
                                    {{ $exam->exam_date ? \Carbon\Carbon::parse($exam->exam_date)->format('M d, Y') : 'N/A' }}
                                </td>
                                <td class="px-6 py-5 align-top">
                                    @if ($exam->is_active)
                                        <span class="inline-flex items-center rounded-full bg-emerald-400/10 px-3 py-1 text-xs font-semibold text-emerald-300 border border-emerald-400/20">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-slate-400/10 px-3 py-1 text-xs font-semibold text-slate-400 border border-slate-400/20">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 text-right align-top">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('teacher.exams.edit', $exam) }}" class="inline-flex items-center rounded-full border border-sky-400/20 bg-sky-400/10 px-3 py-1.5 text-xs font-semibold text-sky-200 transition hover:bg-sky-400/15">
                                            Edit
                                        </a>
                                        <form action="{{ route('teacher.exams.destroy', $exam) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this exam? This will remove links from existing marks.')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center rounded-full border border-rose-500/20 bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 transition hover:bg-rose-500/15">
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

            @if($exams->hasPages())
                <div class="border-t border-white/10 px-6 py-4">
                    {{ $exams->links() }}
                </div>
            @endif
        @else
            <div class="px-6 py-16 text-center">
                <svg class="mx-auto h-12 w-12 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <h3 class="mt-4 text-lg font-bold text-white">No exams defined</h3>
                <p class="mt-2 text-slate-400 text-sm">Create an exam to categorize marks, tests, or final terms.</p>
                <a href="{{ route('teacher.exams.create') }}" class="mt-5 inline-flex items-center rounded-full bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-5 py-3 font-semibold text-white shadow-lg shadow-sky-500/20 transition hover:-translate-y-0.5">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Create Exam
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
