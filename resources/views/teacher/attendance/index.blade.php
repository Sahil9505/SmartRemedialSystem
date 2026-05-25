@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.teacher')

@section('page_title', 'Attendance Analytics')

@section('content')
<div class="space-y-6 pb-8" x-data="{
    showBulkModal: {{ $errors->any() ? 'true' : 'false' }}, 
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

    {{-- ── Page Header ─────────────────────────────────────────────────── --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-violet-200">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Attendance Analytics
            </div>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Attendance Analytics</h1>
                <p class="mt-2 text-sm leading-7 text-slate-400">
                    Subject-wise attendance report — identify slow learners, track remedial needs, and support capacity building.
                </p>
            </div>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row">
            <button type="button" @click="showBulkModal = true"
               class="inline-flex items-center justify-center gap-2 rounded-full border border-white/10 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Bulk Attendance
            </button>
            <a href="{{ route('teacher.attendance.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-6 py-3 font-bold text-white shadow-lg shadow-sky-500/20 transition hover:-translate-y-0.5">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Mark Attendance
            </a>
        </div>
    </div>

    {{-- ── Flash message ────────────────────────────────────────────────── --}}
    @if ($message = Session::get('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm font-semibold text-emerald-300">
            <svg class="h-5 w-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ $message }}
        </div>
    @endif

    {{-- ── Analytics Cards ──────────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 gap-4 xl:grid-cols-5">

        {{-- Total Students --}}
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">Total Students</p>
            <p class="mt-2 text-3xl font-black text-white">{{ $analyticsCards['students'] ?? 0 }}</p>
            <p class="mt-1 text-xs text-slate-500">with recorded attendance</p>
        </div>

        {{-- Average Attendance --}}
        <div class="rounded-3xl border border-sky-400/10 bg-sky-400/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-sky-400">Average Attendance</p>
            <p class="mt-2 text-3xl font-black text-sky-300">{{ number_format($analyticsCards['overall_average'] ?? 0, 1) }}%</p>
            <p class="mt-1 text-xs text-slate-500">across all subjects</p>
        </div>

        {{-- Critical --}}
        <div class="rounded-3xl border border-rose-400/10 bg-rose-400/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-rose-400">Critical</p>
            <p class="mt-2 text-3xl font-black text-rose-300">{{ $analyticsCards['critical'] ?? 0 }}</p>
            <p class="mt-1 text-xs text-slate-500">students below 60%</p>
        </div>

        {{-- Warning --}}
        <div class="rounded-3xl border border-amber-400/10 bg-amber-400/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-amber-400">Warning</p>
            <p class="mt-2 text-3xl font-black text-amber-300">{{ $analyticsCards['warning'] ?? 0 }}</p>
            <p class="mt-1 text-xs text-slate-500">students 60–74%</p>
        </div>

        {{-- Healthy --}}
        <div class="rounded-3xl border border-emerald-400/10 bg-emerald-400/5 p-5 shadow-xl backdrop-blur">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-400">Healthy</p>
            <p class="mt-2 text-3xl font-black text-emerald-300">{{ $analyticsCards['healthy'] ?? 0 }}</p>
            <p class="mt-1 text-xs text-slate-500">students at 75%+</p>
        </div>

    </div>

    {{-- ── Filters ───────────────────────────────────────────────────────── --}}
    <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
        <form method="GET" action="{{ route('teacher.attendance.index') }}"
              class="grid gap-3 sm:grid-cols-2 xl:grid-cols-[1fr_180px_180px_180px_180px_auto] xl:items-end">

            {{-- Search --}}
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-400">Search Student</label>
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Name, email, or roll no…"
                       class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:border-sky-400 focus:outline-none">
            </div>

            {{-- Subject --}}
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-400">Subject</label>
                <select name="subject_id" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-2.5 text-sm text-white focus:border-sky-400 focus:outline-none">
                    <option value="">All Subjects</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected((int) ($selectedSubject ?? 0) === $subject->id)>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Class --}}
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-400">Class</label>
                <select name="class_name" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-2.5 text-sm text-white focus:border-sky-400 focus:outline-none">
                    <option value="">All Classes</option>
                    @foreach ($classes as $className)
                        <option value="{{ $className }}" @selected(($selectedClass ?? '') === $className)>{{ $className }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Status --}}
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-400">Status</label>
                <select name="status" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-2.5 text-sm text-white focus:border-sky-400 focus:outline-none">
                    <option value="">All Status</option>
                    <option value="Healthy"  @selected($status === 'Healthy')>✅ Healthy (≥75%)</option>
                    <option value="Warning"  @selected($status === 'Warning')>⚠️ Warning (60–74%)</option>
                    <option value="Critical" @selected($status === 'Critical')>🔴 Critical (&lt;60%)</option>
                </select>
            </div>

            {{-- Sort --}}
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-400">Sort by %</label>
                <select name="sort" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-2.5 text-sm text-white focus:border-sky-400 focus:outline-none">
                    <option value=""    @selected(($sort ?? '') === '')>Default</option>
                    <option value="asc" @selected(($sort ?? '') === 'asc')>↑ Ascending</option>
                    <option value="desc" @selected(($sort ?? '') === 'desc')>↓ Descending</option>
                </select>
            </div>

            {{-- Actions --}}
            <div class="flex gap-2">
                <button type="submit"
                        class="rounded-2xl bg-sky-500 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-sky-500/20 transition hover:bg-sky-400">
                    Filter
                </button>
                @if ($search || $status || $selectedSubject || $selectedClass || ($sort ?? ''))
                    <a href="{{ route('teacher.attendance.index') }}"
                       class="rounded-2xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-white/10">
                        Clear
                    </a>
                @endif
            </div>

        </form>
    </div>

    {{-- ── Attendance Table ─────────────────────────────────────────────── --}}
    <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-2xl backdrop-blur">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px] text-left">
                <thead class="border-b border-white/10 bg-slate-950/80">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Student</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Subject</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Classes Attended</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Total Classes</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Attendance %</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.06]">
                    @forelse ($attendance as $row)
                        <tr class="transition hover:bg-white/[0.03]">

                            {{-- Student --}}
                            <td class="px-6 py-5">
                                <p class="font-semibold text-white">{{ $row['student']?->name ?? '—' }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ $row['student']?->studentProfile?->roll_number ?? $row['student']?->email }}
                                </p>
                            </td>

                            {{-- Subject --}}
                            <td class="px-6 py-5">
                                <p class="font-semibold text-slate-200">{{ $row['subject']?->name ?? '—' }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $row['subject']?->code }}</p>
                            </td>

                            {{-- Classes Attended --}}
                            <td class="px-6 py-5 text-center text-base font-bold text-emerald-300">
                                {{ $row['present'] }}
                            </td>

                            {{-- Total Classes --}}
                            <td class="px-6 py-5 text-center text-base font-bold text-slate-300">
                                {{ $row['total'] }}
                            </td>

                            {{-- Attendance % with mini bar --}}
                            <td class="px-6 py-5 text-center">
                                <p class="text-lg font-black text-white">{{ number_format($row['percentage'], 1) }}%</p>
                                <div class="mx-auto mt-1.5 h-1.5 w-16 overflow-hidden rounded-full bg-white/10">
                                    <div class="h-full rounded-full transition-all
                                                {{ $row['percentage'] >= 75 ? 'bg-emerald-400' : ($row['percentage'] >= 60 ? 'bg-amber-400' : 'bg-rose-400') }}"
                                         style="width: {{ min(100, $row['percentage']) }}%">
                                    </div>
                                </div>
                            </td>

                            {{-- Status Badge --}}
                            <td class="px-6 py-5 text-center">
                                <span class="inline-flex rounded-full border px-3 py-1 text-xs font-bold {{ $row['status_class'] }}">
                                    @if($row['status'] === 'Healthy')   ✅
                                    @elseif($row['status'] === 'Warning') ⚠️
                                    @else                               🔴
                                    @endif
                                    {{ $row['status'] }}
                                </span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <svg class="mx-auto mb-3 h-12 w-12 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="text-sm text-slate-400">No attendance records found.</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    @if ($search || $status || $selectedSubject)
                                        Try clearing filters.
                                    @else
                                        Start by <a href="{{ route('teacher.attendance.create') }}" class="text-sky-400 underline">marking attendance</a>.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($attendance->hasPages())
            <div class="border-t border-white/10 px-6 py-4">
                {{ $attendance->links() }}
            </div>
        @endif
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
            <h3 class="text-lg font-black text-white">Bulk Cumulative Attendance</h3>
            <button type="button" @click="showBulkModal = false" class="text-slate-400 hover:text-white">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('teacher.attendance.bulk-cumulative') }}" @submit="submitForm($event)" class="p-6 space-y-4">
            @csrf

            @if ($errors->any())
                <div class="rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-xs text-rose-300 font-semibold">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            {{-- Subject Selector --}}
            <div>
                <label for="bulk_subject_id" class="mb-2 block text-sm font-semibold text-slate-300">
                    Select Subject <span class="text-rose-400">*</span>
                </label>
                <select id="bulk_subject_id" name="subject_id" x-model="selectedSubject" required
                        class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:outline-none focus:ring-0">
                    <option value="">Choose a subject...</option>
                    @foreach ($mySubjects as $subj)
                        <option value="{{ $subj->id }}">{{ $subj->name }} ({{ $subj->code }})</option>
                    @endforeach
                </select>
            </div>

            {{-- Student Selector --}}
            <div>
                <label for="bulk_student_id" class="mb-2 block text-sm font-semibold text-slate-300">
                    Select Student <span class="text-rose-400">*</span>
                </label>
                <select id="bulk_student_id" name="student_id" x-model="selectedStudent" required
                        class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white focus:border-sky-400 focus:outline-none focus:ring-0">
                    <option value="">Choose a student...</option>
                    @foreach ($students as $stud)
                        <option value="{{ $stud->id }}">{{ $stud->name }} ({{ $stud->studentProfile?->roll_number ?? $stud->email }})</option>
                    @endforeach
                </select>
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
</div>
@endsection
