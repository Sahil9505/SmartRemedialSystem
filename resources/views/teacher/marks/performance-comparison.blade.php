@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Student Performance Comparison')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
                Comparative Analytics
            </div>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Performance Comparison</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Compare learner performance across marks, attendance, and category classifications.</p>
            </div>
        </div>
        <div>
            <a href="{{ route($routeBase . '.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3.5 font-semibold text-white transition hover:bg-white/10">
                Back to List
            </a>
        </div>
    </div>
</div>

<div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl overflow-hidden shadow-2xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-white/10 bg-slate-900/70">
                    <th class="px-6 py-4 text-sm font-semibold text-slate-300">Student</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-slate-300">Marks</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-slate-300">Attendance</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-slate-300">Performance Summary</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @forelse ($students as $student)
                    <tr class="hover:bg-white/5 transition">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-white">{{ $student->name }}</p>
                            <p class="text-xs text-slate-400">{{ $student->email }}</p>
                        </td>
                        <td class="px-6 py-4 text-center font-bold text-slate-200">
                            {{ number_format($student->performanceSummary?->overall_marks_percentage ?? 0, 1) }}%
                        </td>
                        <td class="px-6 py-4 text-center font-semibold text-slate-300">
                            {{ number_format($student->performanceSummary?->overall_attendance_percentage ?? 0, 1) }}%
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-white/5 border border-white/10 text-slate-300">
                                {{ $student->performanceSummary?->performance_category ?? 'No summary yet' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-slate-400">No students available for comparison.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection