@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.teacher')

@section('page_title', 'Mark Attendance')

@section('content')
@php
    $hasSelection   = ($selectedClass ?? '') !== '' && ! empty($selectedSubject);
    $selectedSubjectModel = ($subjects ?? collect())->firstWhere('id', (int) ($selectedSubject ?? 0));
    $classDisplay   = match($selectedClass ?? '') {
        '__all'        => 'All Students',
        '__unassigned' => 'Unassigned Students',
        default        => $selectedClass ?? '',
    };
@endphp

<div class="space-y-6 pb-8">

    {{-- ── Page Header ─────────────────────────────────────────────────── --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
                <span class="h-1.5 w-1.5 rounded-full bg-sky-400 animate-pulse"></span>
                Mark Attendance
            </div>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Attendance Session</h1>
                <p class="mt-2 text-sm leading-7 text-slate-400">Select a subject, class, and date — then mark each student Present or Absent.</p>
            </div>
        </div>
        <a href="{{ route('teacher.attendance.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-full border border-white/10 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            Attendance Analytics
        </a>
    </div>

    {{-- ── Success message ─────────────────────────────────────────────── --}}
    @if ($message = Session::get('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm font-semibold text-emerald-300">
            <svg class="h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ $message }}
        </div>
    @endif

    {{-- ── Duplicate error ─────────────────────────────────────────────── --}}
    @if (! empty($duplicateError))
        <div class="flex items-start gap-3 rounded-2xl border border-rose-500/30 bg-rose-500/10 p-4 text-sm font-semibold text-rose-300">
            <svg class="mt-0.5 h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p>{{ $duplicateError }}</p>
                <p class="mt-1 font-normal text-rose-400">To view or edit existing attendance, go to <a href="{{ route('teacher.attendance.index') }}" class="underline">Attendance Analytics</a>.</p>
            </div>
        </div>
    @endif

    @if ($errors->has('duplicate'))
        <div class="flex items-start gap-3 rounded-2xl border border-rose-500/30 bg-rose-500/10 p-4 text-sm font-semibold text-rose-300">
            <svg class="mt-0.5 h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            {{ $errors->first('duplicate') }}
        </div>
    @endif

    @if ($errors->has('class_name'))
        <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-300">
            {{ $errors->first('class_name') }}
        </div>
    @endif

    {{-- ── Step 1: Selection Form ───────────────────────────────────────── --}}
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur">
        <p class="mb-4 text-xs font-bold uppercase tracking-[0.25em] text-slate-400">Step 1 — Select Date &amp; Subject</p>
        <form method="GET" action="{{ route('teacher.attendance.create') }}" id="filter-form">
            <div class="grid gap-4 lg:grid-cols-[200px_1fr_auto] lg:items-end">

                {{-- Date --}}
                <div>
                    <label for="date" class="mb-2 block text-sm font-semibold text-slate-300">
                        Date <span class="text-rose-400">*</span>
                    </label>
                    <input type="date" id="date" name="date"
                           value="{{ $selectedDate ?? now()->toDateString() }}"
                           max="{{ now()->toDateString() }}"
                           class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:outline-none focus:ring-0"
                           required>
                </div>

                {{-- Subject --}}
                <div>
                    <label for="subject_id" class="mb-2 block text-sm font-semibold text-slate-300">
                        Subject <span class="text-rose-400">*</span>
                    </label>
                    <select id="subject_id" name="subject_id"
                            class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:outline-none focus:ring-0"
                            required>
                        <option value="">Select subject…</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}"
                                    @selected((int) ($selectedSubject ?? 0) === $subject->id)>
                                {{ $subject->name }} ({{ $subject->code }})
                            </option>
                        @endforeach
                    </select>
                    @if ($subjects->isEmpty())
                        <p class="mt-2 text-xs text-amber-300">No subjects assigned to you yet.</p>
                    @endif
                </div>

                {{-- Hidden Class Input --}}
                <input type="hidden" id="class_name" name="class_name" value="__all">

                {{-- Load button --}}
                <button type="submit"
                        class="flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-6 py-3 font-bold text-white shadow-lg shadow-sky-500/20 transition hover:-translate-y-0.5">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Load Students
                </button>

            </div>
        </form>
    </div>

    {{-- ── Step 2: Marking Table (only shown after selection, no duplicate) --}}
    @if ($hasSelection && empty($duplicateError) && ! $errors->has('duplicate'))

        @if ($students->isEmpty())
            <div class="rounded-3xl border border-dashed border-white/10 bg-white/5 p-10 text-center">
                <svg class="mx-auto mb-3 h-12 w-12 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <p class="text-sm text-slate-400">No students found for <strong class="text-slate-300">{{ $classDisplay }}</strong>.</p>
            </div>
        @else

            <div class="rounded-3xl border border-white/10 bg-white/5 shadow-2xl backdrop-blur">

                {{-- Table header: session info + bulk actions --}}
                <div class="border-b border-white/10 p-5">
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.3em] text-cyan-300">
                                Step 2 — Mark Attendance
                            </p>
                            <h2 class="mt-1.5 text-xl font-black tracking-tight text-white">
                                {{ $classDisplay }}
                                &middot;
                                {{ $selectedSubjectModel?->name ?? 'Subject' }}
                                &middot;
                                {{ \Carbon\Carbon::parse($selectedDate)->format('D, d M Y') }}
                            </h2>
                            <p class="mt-1 text-xs text-slate-400">
                                {{ $students->count() }} student{{ $students->count() !== 1 ? 's' : '' }} · Saving adds 1 to Total Classes for each student
                            </p>
                        </div>

                        {{-- Bulk Actions --}}
                        <div class="flex flex-wrap gap-2">
                            <button type="button" id="mark-all-present"
                                    class="inline-flex items-center gap-2 rounded-2xl border border-emerald-400/30 bg-emerald-400/10 px-5 py-2.5 text-sm font-bold text-emerald-200 transition hover:bg-emerald-400/20">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Mark All Present
                            </button>
                            <button type="button" id="mark-all-absent"
                                    class="inline-flex items-center gap-2 rounded-2xl border border-rose-400/30 bg-rose-400/10 px-5 py-2.5 text-sm font-bold text-rose-200 transition hover:bg-rose-400/20">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Mark All Absent
                            </button>
                        </div>
                    </div>

                    {{-- Search --}}
                    <div class="mt-4">
                        <input id="student-search" type="search"
                               placeholder="Search by name or roll number…"
                               class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none">
                    </div>
                </div>

                {{-- Attendance form --}}
                <form id="attendance-form" method="POST" action="{{ route('teacher.attendance.store') }}">
                    @csrf
                    <input type="hidden" name="class_name" value="{{ $selectedClass }}">
                    <input type="hidden" name="subject_id" value="{{ $selectedSubject }}">
                    <input type="hidden" name="date" value="{{ $selectedDate }}">

                    {{-- Student table --}}
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[680px] text-left">
                            <thead class="sticky top-0 z-10 border-b border-white/10 bg-slate-950/95 backdrop-blur">
                                <tr>
                                    <th class="w-10 px-5 py-4">
                                        <input type="checkbox" id="select-all-check"
                                               class="h-4 w-4 rounded border-white/20 bg-slate-800 accent-sky-400"
                                               title="Select all">
                                    </th>
                                    <th class="px-5 py-4 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Roll No</th>
                                    <th class="px-5 py-4 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Student Name</th>
                                    <th class="px-5 py-4 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Attendance Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/[0.06]" id="student-tbody">
                                @foreach ($students as $student)
                                    <tr class="attendance-row transition hover:bg-white/[0.03]"
                                        data-search="{{ strtolower(($student->studentProfile?->roll_number ?? '') . ' ' . $student->name . ' ' . $student->email) }}">

                                        {{-- Checkbox --}}
                                        <td class="px-5 py-4">
                                            <input type="checkbox"
                                                   class="row-select h-4 w-4 rounded border-white/20 bg-slate-800 accent-sky-400"
                                                   data-student-id="{{ $student->id }}"
                                                   checked>
                                        </td>

                                        {{-- Roll No --}}
                                        <td class="px-5 py-4 text-sm font-bold text-slate-300">
                                            {{ $student->studentProfile?->roll_number ?? ('S' . str_pad($student->id, 3, '0', STR_PAD_LEFT)) }}
                                        </td>

                                        {{-- Name --}}
                                        <td class="px-5 py-4">
                                            <p class="text-sm font-semibold text-white">{{ $student->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $student->email }}</p>
                                        </td>

                                        {{-- Toggle Buttons for Present and Absent --}}
                                        <td class="px-5 py-4">
                                            {{-- Hidden radio inputs submitted with the form --}}
                                            <input type="radio" name="statuses[{{ $student->id }}]" value="Present"
                                                   class="status-radio sr-only" data-student="{{ $student->id }}" checked>
                                            <input type="radio" name="statuses[{{ $student->id }}]" value="Absent"
                                                   class="status-radio sr-only" data-student="{{ $student->id }}">

                                            <div class="flex items-center gap-2">
                                                <button type="button" 
                                                        class="attendance-btn btn-present px-4 py-2 text-xs font-black rounded-xl border transition-all duration-150 focus:outline-none border-emerald-500/30 bg-emerald-500/20 text-emerald-300 shadow-[0_0_10px_rgba(16,185,129,0.15)]"
                                                        data-student="{{ $student->id }}"
                                                        data-value="Present">
                                                    ✓ Present
                                                </button>
                                                <button type="button" 
                                                        class="attendance-btn btn-absent px-4 py-2 text-xs font-black rounded-xl border transition-all duration-150 focus:outline-none border-white/10 bg-white/5 text-slate-400 hover:text-rose-400 hover:border-rose-500/30"
                                                        data-student="{{ $student->id }}"
                                                        data-value="Absent">
                                                    ✗ Absent
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Footer: stats + save button --}}
                    <div class="flex flex-col items-center justify-between gap-4 border-t border-white/10 p-5 lg:flex-row">
                        <div class="flex items-center gap-6 text-sm text-slate-400">
                            <span>Total: <strong id="stat-total" class="text-white">{{ $students->count() }}</strong></span>
                            <span class="text-emerald-300">Present: <strong id="stat-present">{{ $students->count() }}</strong></span>
                            <span class="text-rose-300">Absent: <strong id="stat-absent">0</strong></span>
                        </div>
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-8 py-3.5 font-black text-white shadow-lg shadow-sky-500/25 transition hover:-translate-y-0.5 active:translate-y-0">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Save Attendance
                        </button>
                    </div>
                </form>
            </div>

        @endif

    @elseif (! $hasSelection)
        {{-- Placeholder when no selection made yet --}}
        <div class="rounded-3xl border border-dashed border-white/10 bg-white/5 p-12 text-center">
            <svg class="mx-auto mb-4 h-14 w-14 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <p class="text-base font-semibold text-slate-400">Select a subject, class, and date above, then click <strong class="text-white">Load Students</strong>.</p>
            <p class="mt-2 text-sm text-slate-500">All students will appear here for marking.</p>
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Set student status styling and input value ───────────────────────────
    function setStudentStatus(studentId, value) {
        const radio = document.querySelector(`.status-radio[data-student="${studentId}"][value="${value}"]`);
        if (radio) radio.checked = true;

        const btnPresent = document.querySelector(`.btn-present[data-student="${studentId}"]`);
        const btnAbsent = document.querySelector(`.btn-absent[data-student="${studentId}"]`);

        if (!btnPresent || !btnAbsent) return;

        if (value === 'Present') {
            btnPresent.className = "attendance-btn btn-present px-4 py-2 text-xs font-black rounded-xl border transition-all duration-150 focus:outline-none border-emerald-500/30 bg-emerald-500/20 text-emerald-300 shadow-[0_0_10px_rgba(16,185,129,0.15)]";
            btnAbsent.className = "attendance-btn btn-absent px-4 py-2 text-xs font-black rounded-xl border transition-all duration-150 focus:outline-none border-white/10 bg-white/5 text-slate-400 hover:text-rose-400 hover:border-rose-500/30";
        } else {
            btnAbsent.className = "attendance-btn btn-absent px-4 py-2 text-xs font-black rounded-xl border transition-all duration-150 focus:outline-none border-rose-500/30 bg-rose-500/20 text-rose-300 shadow-[0_0_10px_rgba(244,63,94,0.15)]";
            btnPresent.className = "attendance-btn btn-present px-4 py-2 text-xs font-black rounded-xl border transition-all duration-150 focus:outline-none border-white/10 bg-white/5 text-slate-400 hover:text-emerald-400 hover:border-emerald-500/30";
        }
    }

    // ── Bind button clicks ───────────────────────────────────────────────────
    document.querySelectorAll('.attendance-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            setStudentStatus(this.dataset.student, this.dataset.value);
            updateCounts();
        });
    });

    // ── Helper: set every visible student to a given value ───────────────────
    function setAllVisible(value) {
        document.querySelectorAll('.attendance-row:not(.hidden)').forEach(row => {
            const btn = row.querySelector('.attendance-btn');
            if (btn) {
                setStudentStatus(btn.dataset.student, value);
            }
        });
        updateCounts();
    }

    // ── Bulk buttons ──────────────────────────────────────────────────────────
    document.getElementById('mark-all-present')?.addEventListener('click', () => setAllVisible('Present'));
    document.getElementById('mark-all-absent')?.addEventListener('click',  () => setAllVisible('Absent'));

    // ── Live present / absent counter ─────────────────────────────────────────
    function updateCounts() {
        const statPresent = document.getElementById('stat-present');
        const statAbsent  = document.getElementById('stat-absent');
        if (!statPresent) return;
        let present = 0, absent = 0;
        document.querySelectorAll('.attendance-row:not(.hidden) .status-radio[value="Present"]').forEach(radio => {
            if (radio.checked) present++;
        });
        document.querySelectorAll('.attendance-row:not(.hidden) .status-radio[value="Absent"]').forEach(radio => {
            if (radio.checked) absent++;
        });
        statPresent.textContent = present;
        statAbsent.textContent  = absent;
    }

    // ── Select-all checkbox (row checkboxes, cosmetic only) ───────────────────
    document.getElementById('select-all-check')?.addEventListener('change', function () {
        document.querySelectorAll('.row-select').forEach(cb => cb.checked = this.checked);
    });

    // ── Student search filter ─────────────────────────────────────────────────
    document.getElementById('student-search')?.addEventListener('input', function () {
        const term = this.value.trim().toLowerCase();
        let visible = 0;
        document.querySelectorAll('.attendance-row').forEach(row => {
            const match = term === '' || row.dataset.search.includes(term);
            row.classList.toggle('hidden', !match);
            if (match) visible++;
        });
        document.getElementById('stat-total').textContent = visible;
        updateCounts();
    });

    // ── Initial count ─────────────────────────────────────────────────────────
    updateCounts();
});
</script>
@endsection
