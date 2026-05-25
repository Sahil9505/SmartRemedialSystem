@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', $pageTitle)

@section('content')
<div class="space-y-4 mb-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-500">{{ $roleLabel }}</p>
        <h2 class="text-3xl font-bold tracking-tight text-white mt-2">
            {{ $pageTitle }}
        </h2>
        <p class="mt-2 max-w-3xl text-sm text-slate-400">
            {{ $summaryText }}
        </p>
    </div>
</div>

<div class="space-y-6">
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($statCards as $card)
            <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm font-medium text-slate-300">{{ $card['label'] }}</p>
                <div class="mt-3 flex items-end justify-between gap-4">
                    <p class="text-3xl font-semibold text-white">{{ $card['value'] }}</p>
                    <span class="rounded-full bg-rose-400/10 px-3 py-1 text-xs font-semibold text-rose-300">Live</span>
                </div>
            </section>
        @endforeach
    </div>

    <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-300">Risk list</p>
                <h3 class="mt-2 text-xl font-semibold text-white">Students needing support</h3>
            </div>
            <span class="rounded-full bg-rose-400/10 px-3 py-1 text-xs font-semibold text-rose-300">
                {{ count($slowLearners) }} flagged
            </span>
        </div>

        <div class="mt-6 uplift-table-wrap">
            <div class="uplift-table-scroll" style="max-height:70vh;">
                <table class="uplift-table min-w-full">
                    <thead>
                        <tr>
                            <th class="text-left">Student</th>
                            <th class="text-left">Marks</th>
                            <th class="text-left">Attendance</th>
                            <th class="text-left">Assignments</th>
                            <th class="text-left">Score</th>
                            <th class="text-left">Status</th>
                            <th class="text-left">Weak Subjects</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td>
                                    <p class="font-semibold text-white text-sm">{{ $student['student_name'] }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $student['student_email'] }}</p>
                                </td>
                                <td>
                                    <span class="text-sm font-semibold {{ $student['marks'] < 50 ? 'text-rose-400' : 'text-slate-300' }}">{{ number_format($student['marks'], 1) }}%</span>
                                </td>
                                <td>
                                    <span class="text-sm font-semibold {{ $student['attendance'] < 75 ? 'text-amber-400' : 'text-slate-300' }}">{{ number_format($student['attendance'], 1) }}%</span>
                                </td>
                                <td class="text-sm text-slate-300">{{ number_format($student['assignments'], 1) }}%</td>
                                <td>
                                    <span class="text-base font-black {{ $student['score'] < 50 ? 'text-rose-400' : ($student['score'] <= 70 ? 'text-amber-400' : 'text-green-400') }}">{{ number_format($student['score'], 1) }}%</span>
                                </td>
                                <td>
                                    @php
                                        $sl = strtolower($student['status']);
                                        $bc = str_contains($sl, 'critical') ? 'badge badge-critical' : (str_contains($sl, 'slow') ? 'badge badge-slow' : (str_contains($sl, 'average') ? 'badge badge-average' : 'badge badge-good'));
                                    @endphp
                                    <span class="{{ $bc }}">{{ $student['status'] }}</span>
                                </td>
                                <td>
                                    @if (count($student['weak_subjects']) > 0)
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach ($student['weak_subjects'] as $subject)
                                                <span class="badge badge-average">{{ $subject['subject_name'] }} · {{ number_format($subject['score'], 1) }}%</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="badge badge-good">All Clear</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12">
                                    <x-empty-state
                                        color="teal"
                                        title="No flagged students yet"
                                        message="The AI risk engine will flag students here once marks and attendance data is sufficient to compute performance scores."
                                        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />'
                                    />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="grid gap-8 xl:grid-cols-2">
        <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-300">Scoring logic</p>
            <h3 class="mt-2 text-xl font-semibold text-white">Weighted performance score</h3>
            <div class="mt-6 space-y-4 text-sm text-slate-300">
                <p>Marks contribute 50% of the total score.</p>
                <p>Attendance contributes 30% of the total score.</p>
                <p>Assignments contribute 20% of the total score.</p>
                <p>Students scoring below 50 are flagged as Slow Learner, 50 to 70 as Average, and above 70 as Good.</p>
            </div>
        </article>

        <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-300">Intervention guide</p>
            <h3 class="mt-2 text-xl font-semibold text-white">Next steps for flagged students</h3>
            <div class="mt-6 space-y-4 text-sm text-slate-300">
                <p>Review the weakest subjects first and set focused remediation tasks.</p>
                <p>Use attendance follow-ups and assignment checkpoints to improve the weighted score.</p>
                <p>Recalculate after each assessment cycle to monitor improvement automatically.</p>
            </div>
        </article>
    </section>
</div>
@endsection
