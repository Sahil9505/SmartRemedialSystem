@extends('layouts.student')

@section('page_title', 'Quizzes')

@section('content')
<div class="space-y-8 pb-8">
        <!-- Quiz Summary -->
        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Total Quizzes</p>
                <p class="mt-3 text-3xl font-bold text-white">{{ $totalQuizzes ?? 0 }}</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Average Score</p>
                <p class="mt-3 text-3xl font-bold text-sky-300">{{ number_format($averageQuizScore ?? 0, 1) }}%</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Highest Score</p>
                <p class="mt-3 text-3xl font-bold text-emerald-300">{{ number_format($highestScore ?? 0, 1) }}%</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Lowest Score</p>
                <p class="mt-3 text-3xl font-bold text-red-300">{{ number_format($lowestScore ?? 0, 1) }}%</p>
            </div>
        </div>

        <!-- Quiz Results Table -->
        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur overflow-hidden">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Results</p>
            <h3 class="mt-2 text-xl font-semibold text-white">Your quizzes</h3>
            <div class="mt-6 overflow-x-auto">
                <div class="uplift-table-wrap">
                <div class="uplift-table-scroll">
                    <table class="uplift-table min-w-full">
                        <thead>
                            <tr>
                                <th class="text-left">Subject</th>
                                <th class="text-left">Exam</th>
                                <th class="text-left">Score</th>
                                <th class="text-left">Status</th>
                                <th class="text-left">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($quizzes ?? [] as $quiz)
                            @php
                                $pct = (float) ($quiz['percentage'] ?? 0);
                                if ($pct >= 75)      { $bc = 'badge badge-excellent'; $label = 'Excellent'; }
                                elseif ($pct >= 50)  { $bc = 'badge badge-good';      $label = 'Pass'; }
                                else                 { $bc = 'badge badge-slow';       $label = 'Below Pass'; }
                            @endphp
                            <tr>
                                <td><span class="font-semibold text-white text-sm">{{ $quiz['subject_name'] ?? '—' }}</span></td>
                                <td class="text-slate-400">{{ $quiz['title'] ?? 'Quiz' }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="font-bold {{ $pct >= 50 ? 'text-green-400' : 'text-rose-400' }}">
                                            {{ number_format($quiz['score'] ?? 0, 1) }}/{{ number_format($quiz['max_score'] ?? 0, 1) }}
                                        </span>
                                        <div class="w-20 bg-slate-800 rounded-full h-1.5">
                                            <div class="h-1.5 rounded-full {{ $pct >= 75 ? 'bg-green-400' : ($pct >= 50 ? 'bg-amber-400' : 'bg-rose-400') }}" style="width:{{ min($pct, 100) }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="{{ $bc }}">{{ $label }}</span></td>
                                <td class="text-slate-500 text-xs">{{ $quiz['recorded_at'] ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-500/10 text-indigo-400">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-semibold text-white">No quiz records found</p>
                                        <p class="max-w-xs text-xs text-slate-400 leading-relaxed">Your quiz scores will appear here once your teacher records your assessment results. Complete your assigned quizzes to see your progress.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection
