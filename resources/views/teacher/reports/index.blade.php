@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Reports & Analytics')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 rounded-full border border-teal-400/20 bg-teal-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-teal-200">
                School-wide Reports
            </div>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Reports & Analytics</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Generate and review comprehensive student performance and attendance reports.</p>
            </div>
        </div>
        <button onclick="window.print()" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-teal-500/20 transition duration-200 hover:-translate-y-0.5">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
            </svg>
            Print Report
        </button>
    </div>
</div>

<div class="space-y-8">
    <!-- Report Cards Grid -->
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <!-- Student Performance Report -->
        <a href="{{ route('reports.student-performance') }}" class="group rounded-3xl border border-white/10 bg-white/5 p-6 hover:border-sky-400/50 hover:bg-white/10 transition duration-300 backdrop-blur shadow-xl">
            <div class="flex items-start justify-between mb-4">
                <div class="rounded-2xl bg-blue-500/10 border border-blue-500/20 p-3">
                    <svg class="h-6 w-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <span class="rounded-full bg-blue-500/10 px-3 py-1 text-xs font-semibold text-blue-300">Weekly</span>
            </div>
            <h3 class="text-lg font-bold text-white group-hover:text-sky-300 transition">Student Performance</h3>
            <p class="mt-2 text-sm text-slate-400 leading-relaxed">View detailed performance metrics, trends, and individual assessments</p>
            <div class="mt-6 inline-flex items-center gap-2 text-sky-400 text-sm font-semibold">
                <span>View Report</span>
                <svg class="h-4 w-4 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </a>

        <!-- Slow Learners Report -->
        <a href="{{ route('reports.slow-learners') }}" class="group rounded-3xl border border-white/10 bg-white/5 p-6 hover:border-rose-400/50 hover:bg-white/10 transition duration-300 backdrop-blur shadow-xl">
            <div class="flex items-start justify-between mb-4">
                <div class="rounded-2xl bg-rose-500/10 border border-rose-500/20 p-3">
                    <svg class="h-6 w-6 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9a3 3 0 100 6 3 3 0 000-6zm-9 9a9 9 0 1118 0 9 9 0 01-18 0z"></path>
                    </svg>
                </div>
                <span class="rounded-full bg-rose-500/10 px-3 py-1 text-xs font-semibold text-rose-300">Daily</span>
            </div>
            <h3 class="text-lg font-bold text-white group-hover:text-rose-300 transition">Slow Learners</h3>
            <p class="mt-2 text-sm text-slate-400 leading-relaxed">Identify and support students who need additional assistance</p>
            <div class="mt-6 inline-flex items-center gap-2 text-rose-400 text-sm font-semibold">
                <span>View Report</span>
                <svg class="h-4 w-4 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </a>

        <!-- Attendance Report -->
        <a href="{{ route('reports.attendance') }}" class="group rounded-3xl border border-white/10 bg-white/5 p-6 hover:border-emerald-400/50 hover:bg-white/10 transition duration-300 backdrop-blur shadow-xl">
            <div class="flex items-start justify-between mb-4">
                <div class="rounded-2xl bg-emerald-500/10 border border-emerald-500/20 p-3">
                    <svg class="h-6 w-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300">Monthly</span>
            </div>
            <h3 class="text-lg font-bold text-white group-hover:text-emerald-300 transition">Attendance Report</h3>
            <p class="mt-2 text-sm text-slate-400 leading-relaxed">Track attendance trends and identify students with low attendance</p>
            <div class="mt-6 inline-flex items-center gap-2 text-emerald-400 text-sm font-semibold">
                <span>View Report</span>
                <svg class="h-4 w-4 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </a>

        <!-- Remedial Progress Report -->
        <a href="{{ route('reports.remedial-progress') }}" class="group rounded-3xl border border-white/10 bg-white/5 p-6 hover:border-amber-400/50 hover:bg-white/10 transition duration-300 backdrop-blur shadow-xl">
            <div class="flex items-start justify-between mb-4">
                <div class="rounded-2xl bg-amber-500/10 border border-amber-500/20 p-3">
                    <svg class="h-6 w-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <span class="rounded-full bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-300">Ongoing</span>
            </div>
            <h3 class="text-lg font-bold text-white group-hover:text-amber-300 transition">Remedial Progress</h3>
            <p class="mt-2 text-sm text-slate-400 leading-relaxed">Monitor remedial support effectiveness and student improvement</p>
            <div class="mt-6 inline-flex items-center gap-2 text-amber-400 text-sm font-semibold">
                <span>View Report</span>
                <svg class="h-4 w-4 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </a>

        <!-- Marks Summary -->
        <a href="{{ route('teacher.marks.index') }}" class="group rounded-3xl border border-white/10 bg-white/5 p-6 hover:border-purple-400/50 hover:bg-white/10 transition duration-300 backdrop-blur shadow-xl">
            <div class="flex items-start justify-between mb-4">
                <div class="rounded-2xl bg-purple-500/10 border border-purple-500/20 p-3">
                    <svg class="h-6 w-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <span class="rounded-full bg-purple-500/10 px-3 py-1 text-xs font-semibold text-purple-300">Real-time</span>
            </div>
            <h3 class="text-lg font-bold text-white group-hover:text-purple-300 transition">Marks Summary</h3>
            <p class="mt-2 text-sm text-slate-400 leading-relaxed">Quick overview of all marks recorded across subjects</p>
            <div class="mt-6 inline-flex items-center gap-2 text-purple-400 text-sm font-semibold">
                <span>View Details</span>
                <svg class="h-4 w-4 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </a>

        <!-- Export Data -->
        <div class="group rounded-3xl border border-white/10 bg-white/5 p-6 hover:border-white/20 transition duration-355 backdrop-blur shadow-xl">
            <div class="flex items-start justify-between mb-4">
                <div class="rounded-2xl bg-white/10 border border-white/20 p-3">
                    <svg class="h-6 w-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                </div>
                <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-slate-300">Export</span>
            </div>
            <h3 class="text-lg font-bold text-white">Export Data</h3>
            <p class="mt-2 text-sm text-slate-400 leading-relaxed">Download performance data in CSV or Excel format</p>
            <div class="mt-6 inline-flex items-center gap-2 text-slate-400 text-sm font-semibold">
                <span>Coming Soon</span>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="bg-white/5 border border-white/10 rounded-3xl p-6 backdrop-blur shadow-xl">
        <h2 class="text-xl font-bold text-white mb-6">Quick Statistics</h2>
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl bg-slate-900/70 p-4 border border-white/5">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Students Tracked</p>
                <p class="mt-2 text-2xl font-black text-white">0</p>
                <p class="mt-1 text-[11px] text-slate-500">from performance records</p>
            </div>
            <div class="rounded-2xl bg-slate-900/70 p-4 border border-white/5">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Avg Performance</p>
                <p class="mt-2 text-2xl font-black text-emerald-400">0%</p>
                <p class="mt-1 text-[11px] text-slate-500">across all subjects</p>
            </div>
            <div class="rounded-2xl bg-slate-900/70 p-4 border border-white/5">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Records This Month</p>
                <p class="mt-2 text-2xl font-black text-blue-400">0</p>
                <p class="mt-1 text-[11px] text-slate-500">marks, assignments, quizzes</p>
            </div>
            <div class="rounded-2xl bg-slate-900/70 p-4 border border-white/5">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Slow Learners</p>
                <p class="mt-2 text-2xl font-black text-rose-400">0</p>
                <p class="mt-1 text-[11px] text-slate-500">needing support</p>
            </div>
        </div>
    </div>
</div>
@endsection
