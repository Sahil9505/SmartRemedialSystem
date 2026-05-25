@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Quiz Grading')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
                Evaluation Hub
            </div>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Quiz Sessions & Grading</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Launch quiz sessions from the question bank, track student submissions, and auto-grade responses instantly.</p>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('teacher.quiz-sessions.create') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-sky-500/20 transition duration-200 hover:-translate-y-0.5">
                <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Create Quiz Session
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
        @if ($sessions->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-white/10 bg-slate-900/70">
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Quiz Title</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Subject</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Questions Count</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Time Limit</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Attempts</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Active Period</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach ($sessions as $session)
                            <tr class="hover:bg-white/5 transition">
                                <td class="px-6 py-5 align-top">
                                    <div>
                                        <p class="text-sm font-semibold text-white">{{ $session->title }}</p>
                                        <p class="text-[10px] text-slate-400 mt-1">Created {{ $session->created_at->diffForHumans() }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-5 align-top">
                                    <span class="inline-flex items-center rounded-md bg-sky-400/10 px-2.5 py-1 text-xs font-bold text-sky-300 border border-sky-400/20">
                                        {{ $session->subject->code }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-center align-top font-bold text-white">
                                    {{ count($session->question_ids ?? []) }}
                                </td>
                                <td class="px-6 py-5 text-center align-top text-slate-300">
                                    {{ $session->time_limit_minutes }} min
                                </td>
                                <td class="px-6 py-5 text-center align-top">
                                    <div class="inline-flex flex-col items-center">
                                        <span class="text-sm font-bold text-white">{{ $session->attempts_count }}</span>
                                        @php
                                            $pendingCount = $session->attempts->where('auto_graded', false)->count();
                                        @endphp
                                        @if($pendingCount > 0)
                                            <span class="text-[10px] text-amber-400 font-semibold mt-0.5">({{ $pendingCount }} pending)</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-5 align-top text-xs text-slate-300 space-y-1">
                                    <div><span class="text-slate-500 font-medium">Starts:</span> {{ $session->starts_at ? \Carbon\Carbon::parse($session->starts_at)->format('M d, Y H:i') : 'Immediate' }}</div>
                                    <div><span class="text-slate-500 font-medium">Ends:</span> {{ $session->ends_at ? \Carbon\Carbon::parse($session->ends_at)->format('M d, Y H:i') : 'Ongoing' }}</div>
                                </td>
                                <td class="px-6 py-5 text-right align-top">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('teacher.quiz-sessions.results', $session) }}" class="inline-flex items-center rounded-full border border-sky-400/20 bg-sky-400/10 px-3.5 py-1.5 text-xs font-semibold text-sky-200 transition hover:bg-sky-400/15">
                                            View Results
                                        </a>
                                        <form action="{{ route('teacher.quiz-sessions.destroy', $session) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this quiz session? This will delete all student attempts.')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center rounded-full border border-rose-500/20 bg-rose-500/10 px-3.5 py-1.5 text-xs font-semibold text-rose-300 transition hover:bg-rose-500/15">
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

            @if($sessions->hasPages())
                <div class="border-t border-white/10 px-6 py-4">
                    {{ $sessions->links() }}
                </div>
            @endif
        @else
            <div class="px-6 py-16 text-center">
                <svg class="mx-auto h-12 w-12 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
                <h3 class="mt-4 text-lg font-bold text-white">No quiz sessions scheduled</h3>
                <p class="mt-2 text-slate-400 text-sm">Create a quiz session by selecting questions from your question bank.</p>
                <a href="{{ route('teacher.quiz-sessions.create') }}" class="mt-5 inline-flex items-center rounded-full bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-5 py-3 font-semibold text-white shadow-lg shadow-sky-500/20 transition hover:-translate-y-0.5">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Create Quiz Session
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
