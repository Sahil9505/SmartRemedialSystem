@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Performance Dashboard')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 rounded-full border border-blue-400/20 bg-blue-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-blue-200">
                Analytics & Insights
            </div>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Performance Dashboard</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Student marks analytics, support indicators and overall academic insights.</p>
            </div>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('teacher.marks.create') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-blue-500 via-cyan-500 to-sky-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-cyan-500/20 transition duration-200 hover:-translate-y-0.5">
                Enter Marks
            </a>
            <a href="{{ route('teacher.marks.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3.5 font-semibold text-white transition hover:bg-white/10">
                View All Records
            </a>
        </div>
    </div>
</div>

<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
        <!-- Excellent Performers -->
        <div class="bg-gradient-to-br from-emerald-950/40 to-emerald-900/10 border border-emerald-500/20 rounded-3xl p-5 shadow-xl backdrop-blur">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-400 text-xs font-semibold uppercase tracking-[0.1em]">Excellent</p>
                    <p class="text-3xl font-black text-emerald-300 mt-2">{{ $classification['excellent'] ?? 0 }}</p>
                </div>
                <span class="text-2xl">🌟</span>
            </div>
        </div>

        <!-- Good Performers -->
        <div class="bg-gradient-to-br from-blue-950/40 to-blue-900/10 border border-blue-500/20 rounded-3xl p-5 shadow-xl backdrop-blur">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-400 text-xs font-semibold uppercase tracking-[0.1em]">Good</p>
                    <p class="text-3xl font-black text-blue-300 mt-2">{{ $classification['good'] ?? 0 }}</p>
                </div>
                <span class="text-2xl">✅</span>
            </div>
        </div>

        <!-- Average Students -->
        <div class="bg-gradient-to-br from-cyan-950/40 to-cyan-900/10 border border-cyan-500/20 rounded-3xl p-5 shadow-xl backdrop-blur">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-cyan-400 text-xs font-semibold uppercase tracking-[0.1em]">Average</p>
                    <p class="text-3xl font-black text-cyan-300 mt-2">{{ $classification['average'] ?? 0 }}</p>
                </div>
                <span class="text-2xl">📊</span>
            </div>
        </div>

        <!-- Needs Improvement -->
        <div class="bg-gradient-to-br from-yellow-950/40 to-yellow-900/10 border border-yellow-500/20 rounded-3xl p-5 shadow-xl backdrop-blur">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-400 text-xs font-semibold uppercase tracking-[0.1em]">Needs Help</p>
                    <p class="text-3xl font-black text-yellow-300 mt-2">{{ $classification['needs_improvement'] ?? 0 }}</p>
                </div>
                <span class="text-2xl">⚠️</span>
            </div>
        </div>

        <!-- Slow Learners -->
        <div class="bg-gradient-to-br from-red-950/40 to-red-900/10 border border-red-500/20 rounded-3xl p-5 shadow-xl backdrop-blur">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-400 text-xs font-semibold uppercase tracking-[0.1em]">Critical</p>
                    <p class="text-3xl font-black text-red-300 mt-2">{{ $classification['slow_learners'] ?? 0 }}</p>
                </div>
                <span class="text-2xl">🆘</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Top Performers -->
        <div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl overflow-hidden shadow-2xl">
            <div class="p-6 border-b border-white/10 bg-gradient-to-r from-emerald-500/10 to-transparent">
                <h2 class="text-xl font-bold text-slate-200 flex items-center">
                    <span class="w-1 h-6 bg-gradient-to-b from-emerald-400 to-emerald-300 rounded-full mr-3"></span>
                    Top Performing Students
                </h2>
            </div>

            <div class="divide-y divide-white/10">
                @forelse ($topPerformers as $performer)
                    <div class="px-6 py-4 hover:bg-white/5 transition">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="font-semibold text-slate-200">{{ $performer->student->user->name ?? 'N/A' }}</p>
                                <div class="flex gap-4 mt-2 text-sm">
                                    <span class="text-slate-400">Marks: <strong class="text-emerald-400 font-bold">{{ $performer->overall_marks_percentage }}%</strong></span>
                                    <span class="text-slate-400">GPA: <strong class="text-emerald-400 font-bold">{{ $performer->gpa }}/4.0</strong></span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 border border-emerald-500/20 text-emerald-300">
                                    {{ $performer->performance_category }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-slate-400">
                        No data yet
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Students Needing Support -->
        <div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl overflow-hidden shadow-2xl">
            <div class="p-6 border-b border-white/10 bg-gradient-to-r from-red-500/10 to-transparent">
                <h2 class="text-xl font-bold text-slate-200 flex items-center">
                    <span class="w-1 h-6 bg-gradient-to-b from-red-400 to-red-300 rounded-full mr-3"></span>
                    Students Needing Support
                </h2>
            </div>

            <div class="divide-y divide-white/10">
                @forelse ($studentsNeedingSupport as $student)
                    <div class="px-6 py-4 hover:bg-white/5 transition">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <p class="font-semibold text-slate-200">{{ $student->student->user->name ?? 'N/A' }}</p>
                                <div class="flex gap-4 mt-2 text-sm">
                                    <span class="text-slate-400">Marks: <strong class="text-red-400 font-bold">{{ $student->overall_marks_percentage }}%</strong></span>
                                    <span class="text-slate-400">Attendance: <strong class="text-red-400 font-bold">{{ $student->overall_attendance_percentage }}%</strong></span>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-red-500/10 border border-red-500/20 text-red-300">
                                    {{ $student->performance_category }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-slate-400">
                        All students are performing well! ✓
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
