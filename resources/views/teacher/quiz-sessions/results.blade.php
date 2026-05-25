@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Quiz Results')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
                Performance Analytics
            </div>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">{{ $quizSession->title }}</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Subject: <span class="text-white font-semibold">{{ $quizSession->subject->name }} ({{ $quizSession->subject->code }})</span></p>
            </div>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-3">
            @php
                $pendingCount = $quizSession->attempts->where('auto_graded', false)->whereNotNull('submitted_at')->count();
            @endphp
            @if ($pendingCount > 0)
                <form action="{{ route('teacher.quiz-sessions.bulk-grade', $quizSession) }}" method="POST" class="inline-block">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center rounded-full bg-gradient-to-r from-emerald-500 to-teal-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-emerald-500/20 transition duration-200 hover:-translate-y-0.5">
                        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                        Grade All Pending ({{ $pendingCount }})
                    </button>
                </form>
            @endif
            <a href="{{ route('teacher.quiz-sessions.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3.5 font-semibold text-white transition hover:bg-white/10">
                Back to Sessions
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

    <!-- Quiz Session Stats -->
    @php
        $attempts = $quizSession->attempts;
        $totalAttempts = $attempts->count();
        $gradedAttempts = $attempts->where('auto_graded', true);
        $gradedCount = $gradedAttempts->count();
        
        $avgScore = $gradedCount > 0 ? round($gradedAttempts->avg('percentage'), 1) : 0;
        $maxScore = $gradedCount > 0 ? round($gradedAttempts->max('percentage'), 1) : 0;
        $minScore = $gradedCount > 0 ? round($gradedAttempts->min('percentage'), 1) : 0;
    @endphp

    <div class="grid gap-4 md:grid-cols-4">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">Total Attempts</p>
            <p class="mt-2 text-3xl font-black text-white">{{ $totalAttempts }}</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">Class Average</p>
            <p class="mt-2 text-3xl font-black text-sky-400">{{ $avgScore }}%</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">Highest Score</p>
            <p class="mt-2 text-3xl font-black text-emerald-400">{{ $maxScore }}%</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">Pending Grading</p>
            <p class="mt-2 text-3xl font-black text-amber-400">{{ $pendingCount }}</p>
        </div>
    </div>

    <!-- Student Attempts Table -->
    <div class="bg-white/5 rounded-3xl border border-white/10 overflow-hidden shadow-2xl backdrop-blur">
        <div class="px-6 py-4 border-b border-white/10 bg-slate-900/40">
            <h3 class="text-sm font-bold text-white uppercase tracking-wider">Student Quiz Attempts</h3>
        </div>

        @if ($attempts->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-white/10 bg-slate-900/70">
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Student Details</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Score</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Percentage</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Grading Status</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Submitted At</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-[0.25em] text-slate-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach ($attempts as $attempt)
                            <tr class="hover:bg-white/5 transition">
                                <td class="px-6 py-5 align-top">
                                    <div>
                                        <p class="text-sm font-semibold text-white">{{ $attempt->student->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $attempt->student->email }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center align-top font-bold text-white">
                                    @if ($attempt->auto_graded)
                                        {{ $attempt->score }} <span class="text-slate-500 font-normal">/</span> {{ $attempt->max_score }}
                                    @else
                                        <span class="text-slate-500 font-normal">Pending</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 text-center align-top">
                                    @if ($attempt->auto_graded)
                                        @php
                                            $pct = $attempt->percentage;
                                            $pctColor = 'text-rose-400';
                                            if ($pct >= 85) $pctColor = 'text-emerald-400';
                                            elseif ($pct >= 70) $pctColor = 'text-sky-400';
                                            elseif ($pct >= 50) $pctColor = 'text-amber-400';
                                        @endphp
                                        <span class="text-sm font-black {{ $pctColor }}">{{ number_format($pct, 1) }}%</span>
                                    @else
                                        <span class="text-slate-500 font-normal">--</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 align-top">
                                    @if ($attempt->auto_graded)
                                        <span class="inline-flex items-center rounded-full bg-emerald-400/10 px-3 py-1 text-xs font-semibold text-emerald-300 border border-emerald-400/20">
                                            Graded
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-amber-400/10 px-3 py-1 text-xs font-semibold text-amber-300 border border-amber-400/20">
                                            Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 align-top text-xs text-slate-300">
                                    {{ $attempt->submitted_at ? \Carbon\Carbon::parse($attempt->submitted_at)->format('M d, Y H:i:s') : 'Not Submitted' }}
                                </td>
                                <td class="px-6 py-5 text-right align-top">
                                    @if (!$attempt->auto_graded && $attempt->submitted_at)
                                        <form action="{{ route('teacher.quiz-attempts.grade', $attempt) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3.5 py-1.5 text-xs font-semibold text-emerald-200 transition hover:bg-emerald-400/15">
                                                Grade Attempt
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-500">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-6 py-16 text-center text-slate-500">
                <svg class="mx-auto h-12 w-12 text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <h3 class="text-base font-bold text-white">No attempts yet</h3>
                <p class="text-xs text-slate-400 mt-1">Students have not yet submitted attempts for this quiz session.</p>
            </div>
        @endif
    </div>
</div>
@endsection
