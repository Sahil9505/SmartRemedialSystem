@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.teacher')

@section('page_title', 'Attendance Dashboard')

@section('content')
<div class="space-y-6 pb-8" x-data="{ 
    showBulkModal: false, 
    selectedSubject: '', 
    selectedStudent: '',
    totalClasses: '',
    attendedClasses: '',
    errorMsg: '',
    get percentage() {
        let t = parseInt(this.totalClasses);
        let a = parseInt(this.attendedClasses);
        if (t > 0 && a >= 0 && a <= t) {
            return Math.round((a / t) * 100);
        }
        return 0;
    },
    validateAndOpen() {
        if (!this.selectedSubject) {
            alert('Please select a subject first.');
            return;
        }
        if (!this.selectedStudent) {
            alert('Please select a student first.');
            return;
        }
        this.errorMsg = '';
        this.showBulkModal = true;
    },
    submitForm(e) {
        let t = parseInt(this.totalClasses);
        let a = parseInt(this.attendedClasses);
        if (isNaN(t) || t <= 0) {
            this.errorMsg = 'Total classes must be greater than 0';
            e.preventDefault();
            return false;
        }
        if (isNaN(a) || a < 0) {
            this.errorMsg = 'Attended classes cannot be negative';
            e.preventDefault();
            return false;
        }
        if (a > t) {
            this.errorMsg = 'Attended classes cannot exceed total classes';
            e.preventDefault();
            return false;
        }
        return true;
    }
}">

    {{-- ── Success message ─────────────────────────────────────────────── --}}
    @if ($message = Session::get('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm font-semibold text-emerald-300">
            <svg class="h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ $message }}
        </div>
    @endif

    {{-- ── Page Header ─────────────────────────────────────────────────── --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-sky-400"></span>
                Real-time Analytics
            </div>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Attendance Dashboard</h1>
                <p class="mt-2 text-sm leading-7 text-slate-400">
                    School-wide attendance overview — trends, subject performance, and slow-learner indicators.
                </p>
            </div>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('teacher.attendance.index') }}"
               class="inline-flex items-center justify-center gap-2 rounded-full border border-white/10 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Full Analytics
            </a>
            <a href="{{ route('teacher.attendance.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-6 py-3 font-bold text-white shadow-lg shadow-sky-500/20 transition hover:-translate-y-0.5">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Mark Attendance
            </a>
        </div>
    </div>

    {{-- ── Bulk Cumulative Attendance Section ────────────────────────────────── --}}
    <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between mb-4 border-b border-white/10 pb-4">
            <div>
                <h3 class="text-lg font-black tracking-tight text-white">Bulk Cumulative Attendance</h3>
                <p class="text-xs text-slate-400">Directly enter the overall cumulative attendance for a student in a specific subject.</p>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3 md:items-end">
            {{-- Subject Selector --}}
            <div>
                <label for="bulk_subject_id" class="mb-2 block text-sm font-semibold text-slate-300">
                    Select Subject
                </label>
                <select id="bulk_subject_id" x-model="selectedSubject"
                        class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:outline-none focus:ring-0">
                    <option value="">Choose a subject...</option>
                    @foreach ($subjects as $subj)
                        <option value="{{ $subj->id }}">{{ $subj->name }} ({{ $subj->code }})</option>
                    @endforeach
                </select>
            </div>

            {{-- Student Selector --}}
            <div>
                <label for="bulk_student_id" class="mb-2 block text-sm font-semibold text-slate-300">
                    Select Student
                </label>
                <select id="bulk_student_id" x-model="selectedStudent"
                        class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:outline-none focus:ring-0">
                    <option value="">Choose a student...</option>
                    @foreach ($students as $stud)
                        <option value="{{ $stud->id }}">{{ $stud->name }} ({{ $stud->studentProfile?->roll_number ?? $stud->email }})</option>
                    @endforeach
                </select>
            </div>

            {{-- Trigger Button --}}
            <div>
                <button type="button" @click="validateAndOpen"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-violet-500 via-purple-500 to-indigo-600 px-6 py-3 font-bold text-white shadow-lg shadow-violet-500/20 transition hover:-translate-y-0.5">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Update Attendance
                </button>
            </div>
        </div>
    </div>

    {{-- ── School-wide Overview Card ────────────────────────────────────── --}}
    @if (! empty($attendanceSummary))
        <div class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
            {{-- Circular progress --}}
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl backdrop-blur">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-xl space-y-4">
                        <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
                            School-wide Summary
                        </div>
                        <div>
                            <h2 class="text-3xl font-black tracking-tight text-white">Overall Attendance</h2>
                            <p class="mt-2 text-sm leading-7 text-slate-300">{{ $attendanceSummary['summaryText'] ?? 'Calculating school-wide attendance.' }}</p>
                        </div>
                        <span class="inline-flex items-center gap-2 rounded-full border px-3 py-2 text-sm font-semibold {{ $attendanceSummary['statusColor'] ?? 'border-sky-400/20 bg-sky-400/10 text-sky-300' }}">
                            <span class="h-2.5 w-2.5 rounded-full {{ $attendanceSummary['statusIndicator'] ?? 'bg-sky-400' }}"></span>
                            {{ $attendanceSummary['attendanceStatus'] ?? 'Calculating' }}
                        </span>
                    </div>
                    <div class="relative mx-auto flex h-52 w-52 flex-shrink-0 items-center justify-center lg:mx-0">
                        <div class="absolute inset-0 rounded-full bg-slate-950/70 ring-1 ring-white/10"></div>
                        <div class="absolute inset-4 rounded-full bg-slate-900/95 shadow-inner shadow-slate-950/40"></div>
                        <div class="absolute inset-0 rounded-full"
                             style="background: conic-gradient(from 180deg, rgba(56,189,248,0.95) 0% {{ $attendanceSummary['progress'] ?? 0 }}%, rgba(15,23,42,0.28) {{ $attendanceSummary['progress'] ?? 0 }}% 100%);">
                        </div>
                        <div class="absolute inset-6 rounded-full border border-white/5 bg-slate-950/80"></div>
                        <div class="relative text-center">
                            <p class="text-5xl font-black text-white">{{ number_format($attendanceSummary['overallAttendance'] ?? 0, 1) }}%</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-[0.3em] text-slate-400">Overall</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Classification cards --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-3xl border border-emerald-500/20 bg-emerald-500/5 p-5 shadow-xl backdrop-blur">
                    <p class="text-xs font-semibold text-emerald-400">Excellent (&gt;90%)</p>
                    <p class="mt-2 text-4xl font-black text-emerald-300">{{ $classification['excellent'] ?? 0 }}</p>
                    <p class="mt-1 text-xs text-slate-500">students</p>
                </div>
                <div class="rounded-3xl border border-sky-500/20 bg-sky-500/5 p-5 shadow-xl backdrop-blur">
                    <p class="text-xs font-semibold text-sky-400">Good (75–90%)</p>
                    <p class="mt-2 text-4xl font-black text-sky-300">{{ $classification['good'] ?? 0 }}</p>
                    <p class="mt-1 text-xs text-slate-500">students</p>
                </div>
                <div class="rounded-3xl border border-amber-500/20 bg-amber-500/5 p-5 shadow-xl backdrop-blur">
                    <p class="text-xs font-semibold text-amber-400">Needs Help (50–74%)</p>
                    <p class="mt-2 text-4xl font-black text-amber-300">{{ $classification['needs_improvement'] ?? 0 }}</p>
                    <p class="mt-1 text-xs text-slate-500">students</p>
                </div>
                <div class="rounded-3xl border border-rose-500/20 bg-rose-500/5 p-5 shadow-xl backdrop-blur">
                    <p class="text-xs font-semibold text-rose-400">Critical (&lt;50%)</p>
                    <p class="mt-2 text-4xl font-black text-rose-300">{{ $classification['critical'] ?? 0 }}</p>
                    <p class="mt-1 text-xs text-slate-500">students</p>
                </div>
            </div>
        </div>
    @endif

    {{-- ── Analytics Summary Cards ──────────────────────────────────────── --}}
    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">Total Students</p>
            <p class="mt-2 text-3xl font-black text-white">{{ $analyticsCards['total_students'] ?? 0 }}</p>
        </div>
        <div class="rounded-3xl border border-sky-400/10 bg-sky-400/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-sky-400">Avg Attendance</p>
            <p class="mt-2 text-3xl font-black text-sky-300">{{ number_format($analyticsCards['average_attendance'] ?? 0, 1) }}%</p>
        </div>
        <div class="rounded-3xl border border-rose-400/10 bg-rose-400/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-rose-400">Critical Students</p>
            <p class="mt-2 text-3xl font-black text-rose-300">{{ $analyticsCards['critical_students'] ?? 0 }}</p>
        </div>
        <div class="rounded-3xl border border-amber-400/10 bg-amber-400/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-amber-400">Warning Students</p>
            <p class="mt-2 text-3xl font-black text-amber-300">{{ $analyticsCards['warning_students'] ?? 0 }}</p>
        </div>
        <div class="rounded-3xl border border-emerald-400/10 bg-emerald-400/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-400">Healthy Students</p>
            <p class="mt-2 text-3xl font-black text-emerald-300">{{ $analyticsCards['healthy_students'] ?? 0 }}</p>
        </div>
        <div class="rounded-3xl border border-violet-400/10 bg-violet-400/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-violet-400">Tracked Subjects</p>
            <p class="mt-2 text-3xl font-black text-violet-300">{{ $analyticsCards['tracked_subjects'] ?? 0 }}</p>
        </div>
    </div>

    {{-- ── Subject Attendance Trend ─────────────────────────────────────── --}}
    <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-2xl backdrop-blur">
        <div class="border-b border-white/10 p-6">
            <h2 class="text-xl font-bold text-white">Subject Attendance Trend</h2>
            <p class="mt-1 text-sm text-slate-400">Average attendance per subject — subjects below 75% need remedial focus.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left">
                <thead class="border-b border-white/10 bg-slate-900/60">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Subject</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Students</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Avg Attendance</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Progress</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Risk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.06]">
                    @forelse ($subjectAttendanceTrends ?? [] as $trend)
                        <tr class="transition hover:bg-white/[0.03]">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-white">{{ $trend['subject_name'] }}</p>
                                <p class="text-xs text-slate-500">{{ $trend['subject_code'] }}</p>
                            </td>
                            <td class="px-6 py-4 text-center text-slate-300">{{ $trend['students'] }}</td>
                            <td class="px-6 py-4 text-center text-lg font-black text-white">{{ number_format($trend['average'], 1) }}%</td>
                            <td class="px-6 py-4">
                                <div class="mx-auto h-2 w-32 overflow-hidden rounded-full bg-white/10">
                                    <div class="h-full rounded-full transition-all
                                                {{ $trend['average'] >= 75 ? 'bg-emerald-400' : ($trend['average'] >= 60 ? 'bg-amber-400' : 'bg-rose-400') }}"
                                         style="width: {{ min(100, $trend['average']) }}%">
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="rounded-full border px-3 py-1 text-xs font-bold
                                             {{ $trend['average'] < 60 ? 'border-rose-400/20 bg-rose-400/10 text-rose-300' : ($trend['average'] < 75 ? 'border-amber-400/20 bg-amber-400/10 text-amber-300' : 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300') }}">
                                    {{ $trend['average'] < 60 ? 'Critical Risk' : ($trend['average'] < 75 ? 'Warning' : 'Healthy') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-400">
                                No subject trends available. Mark attendance to generate data.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── Low Attendance Students ──────────────────────────────────────── --}}
    <div class="overflow-hidden rounded-3xl border border-rose-500/20 bg-white/5 shadow-2xl backdrop-blur">
        <div class="border-b border-white/10 bg-rose-500/5 p-6">
            <div class="flex items-center gap-3">
                <div class="h-8 w-1 rounded-full bg-gradient-to-b from-rose-400 to-rose-600"></div>
                <div>
                    <h2 class="text-xl font-bold text-white">Students Needing Attention <span class="text-rose-400">(&lt;75%)</span></h2>
                    <p class="mt-0.5 text-xs text-slate-400">Top 10 students with lowest attendance — remedial teaching candidates.</p>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left">
                <thead class="border-b border-white/10 bg-slate-900/60">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Student</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Subject</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Total Classes</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Attended</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Attendance %</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.06]">
                    @forelse ($lowAttendanceStudents as $record)
                        <tr class="transition hover:bg-white/[0.03]">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-white">{{ $record->student->name }}</p>
                                <p class="text-xs text-slate-500">{{ $record->student->studentProfile?->roll_number ?? $record->student->email }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-300">{{ $record->subject->name }}</td>
                            <td class="px-6 py-4 text-center text-slate-300">{{ $record->total_classes }}</td>
                            <td class="px-6 py-4 text-center text-emerald-300 font-semibold">{{ $record->classes_attended }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-xl font-black {{ $record->attendance_percentage < 60 ? 'text-rose-400' : 'text-amber-400' }}">
                                    {{ number_format($record->attendance_percentage, 1) }}%
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="rounded-full border px-3 py-1 text-xs font-bold
                                             {{ $record->attendance_percentage < 60 ? 'border-rose-400/20 bg-rose-400/10 text-rose-300' : 'border-amber-400/20 bg-amber-400/10 text-amber-300' }}">
                                    {{ $record->attendance_percentage < 60 ? '🔴 Critical' : '⚠️ Warning' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="mx-auto mb-3 h-12 w-12 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-sm text-slate-400">All students have attendance above 75%. Great work!</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- ── Dialog Box Modal ─────────────────────────────────────────────── --}}
<div x-show="showBulkModal" 
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm"
     style="display: none;"
     x-transition.opacity>
     
    <div @click.away="showBulkModal = false"
         class="w-full max-w-md overflow-hidden rounded-3xl border border-white/10 bg-slate-900 shadow-2xl"
         x-transition.scale>
         
        <div class="border-b border-white/10 px-6 py-4 flex items-center justify-between bg-slate-950/40">
            <h3 class="text-lg font-black text-white">Cumulative Attendance Details</h3>
            <button type="button" @click="showBulkModal = false" class="text-slate-400 hover:text-white">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('teacher.attendance.bulk-cumulative') }}" @submit="submitForm($event)" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="subject_id" :value="selectedSubject">
            <input type="hidden" name="student_id" :value="selectedStudent">

            <div class="rounded-2xl border border-sky-400/20 bg-sky-400/5 p-4 text-xs text-sky-200">
                <p class="font-bold">Subject: <span class="font-normal text-white" x-text="document.querySelector('#bulk_subject_id option[value=\''+selectedSubject+'\']')?.text || ''"></span></p>
                <p class="font-bold mt-1">Student: <span class="font-normal text-white" x-text="document.querySelector('#bulk_student_id option[value=\''+selectedStudent+'\']')?.text || ''"></span></p>
            </div>

            {{-- Inputs --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="attended_classes" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-400">Attended Classes</label>
                    <input type="number" id="attended_classes" name="attended_classes" x-model="attendedClasses" required min="0"
                           placeholder="e.g. 40"
                           class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white focus:border-sky-400 focus:outline-none">
                </div>
                <div>
                    <label for="total_classes" class="mb-1 block text-xs font-bold uppercase tracking-wider text-slate-400">Total Classes</label>
                    <input type="number" id="total_classes" name="total_classes" x-model="totalClasses" required min="1"
                           placeholder="e.g. 50"
                           class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-white focus:border-sky-400 focus:outline-none">
                </div>
            </div>

            {{-- Validation message --}}
            <div x-show="errorMsg" class="rounded-xl border border-rose-500/20 bg-rose-500/10 p-3 text-xs text-rose-300 font-semibold" style="display: none;" x-text="errorMsg"></div>

            {{-- Visual progress --}}
            <div x-show="totalClasses > 0" class="pt-2">
                <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">
                    <span>Calculated Attendance</span>
                    <span class="text-white" x-text="percentage + '%'"></span>
                </div>
                <div class="h-2 w-full overflow-hidden rounded-full bg-white/10">
                    <div class="h-full rounded-full transition-all duration-300"
                         :class="percentage >= 75 ? 'bg-emerald-400' : (percentage >= 60 ? 'bg-amber-400' : 'bg-rose-400')"
                         :style="'width: ' + percentage + '%'">
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 pt-4">
                <button type="button" @click="showBulkModal = false"
                        class="w-1/2 rounded-2xl border border-white/10 bg-white/5 py-3 font-semibold text-white transition hover:bg-white/10">
                    Cancel
                </button>
                <button type="submit"
                        class="w-1/2 rounded-2xl bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 py-3 font-bold text-white shadow-lg shadow-sky-500/20 transition hover:-translate-y-0.5">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
