@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'PDF Reports')

@section('content')
    @php
        $attendanceSummary = $attendanceSummary ?? [];
    @endphp

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-6 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="space-y-2 mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Reports</p>
            <h2 class="text-3xl font-bold tracking-tight text-white">PDF Reports</h2>
            <p class="max-w-3xl text-sm text-slate-400">Download professional PDF reports for student performance, slow learners, attendance, and remedial progress.</p>
        </div>

        @if (! empty($attendanceSummary))
            <section class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                <article class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur-xl">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Overall attendance</p>
                            <h3 class="mt-3 text-2xl font-bold text-white">{{ number_format($attendanceSummary['overallAttendance'] ?? 0, 1) }}%</h3>
                            <p class="mt-3 text-sm text-slate-400">{{ $attendanceSummary['summaryText'] ?? 'Attendance summary is loading.' }}</p>
                        </div>
                        <span class="rounded-full border px-3 py-2 text-sm font-semibold {{ $attendanceSummary['statusColor'] ?? 'border-sky-400/20 bg-sky-400/10 text-sky-300' }}">
                            {{ $attendanceSummary['attendanceStatus'] ?? 'Calculating' }}
                        </span>
                    </div>
                </article>

                <article class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur-xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-emerald-300">Attendance insight</p>
                    <h3 class="mt-3 text-2xl font-bold text-white">Live summary</h3>
                    <div class="mt-5 space-y-3">
                        @forelse (($attendanceSummary['aiSuggestions'] ?? []) as $suggestion)
                            <div class="rounded-2xl border border-white/10 bg-slate-950/40 p-4 text-sm text-slate-300">{{ $suggestion }}</div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">No extra attendance insights yet.</div>
                        @endforelse
                    </div>
                </article>
            </section>
        @endif

        <section class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($reportCards as $card)
                <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">{{ $card['label'] }}</p>
                    <h3 class="mt-3 text-xl font-semibold text-white">{{ $card['title'] }}</h3>
                    <p class="mt-3 text-sm text-slate-400">{{ $card['description'] }}</p>
                    <a href="{{ $card['url'] }}" class="mt-5 inline-flex rounded-full bg-sky-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-400">Download PDF</a>
                </article>
            @endforeach
        </section>
    </div>
@endsection