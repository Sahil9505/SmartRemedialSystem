@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Marks Analytics')

@section('content')
<div class="space-y-6 pb-8 animate-fade-in">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full border border-violet-400/20 bg-violet-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-violet-200">
                {{ $moduleLabel ?? 'Marks Management' }}
            </div>
            <h1 class="text-4xl font-black tracking-tight text-white mt-3">Marks Analytics</h1>
            <p class="mt-2 text-sm leading-7 text-slate-400">Read-only performance dashboard and comprehensive educational statistics.</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('teacher.marks.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 px-6 py-3.5 font-semibold text-white shadow-lg shadow-violet-500/20 transition duration-200 hover:-translate-y-0.5">
                <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
                </svg>
                Enter New Marks
            </a>
        </div>
    </div>

    <!-- Alert banner -->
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

    <!-- 6 Analytics Cards -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
        <!-- Average Marks -->
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 h-12 w-12 bg-violet-500/10 rounded-full blur-xl group-hover:bg-violet-500/25 transition"></div>
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Average Marks</p>
            <p class="mt-3 text-2xl font-black text-white">{{ number_format($analytics['average_marks'], 1) }}%</p>
            <p class="text-[9px] text-slate-500 mt-1">Matched class avg</p>
        </div>

        <!-- Pass Percentage -->
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 h-12 w-12 bg-emerald-500/10 rounded-full blur-xl group-hover:bg-emerald-500/25 transition"></div>
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Pass Rate</p>
            <p class="mt-3 text-2xl font-black text-emerald-400">{{ number_format($analytics['pass_percentage'], 1) }}%</p>
            <p class="text-[9px] text-slate-500 mt-1">Marks >= 40%</p>
        </div>

        <!-- Fail Percentage -->
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 h-12 w-12 bg-rose-500/10 rounded-full blur-xl group-hover:bg-rose-500/25 transition"></div>
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Fail Rate</p>
            <p class="mt-3 text-2xl font-black text-rose-400">{{ number_format($analytics['fail_percentage'], 1) }}%</p>
            <p class="text-[9px] text-slate-500 mt-1">Marks < 40%</p>
        </div>

        <!-- Highest Score -->
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 h-12 w-12 bg-cyan-500/10 rounded-full blur-xl group-hover:bg-cyan-500/25 transition"></div>
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Highest Score</p>
            <p class="mt-3 text-2xl font-black text-cyan-400">{{ number_format($analytics['highest_score'], 1) }}%</p>
            <p class="text-[9px] text-slate-500 mt-1">Best matched grade</p>
        </div>

        <!-- Lowest Score -->
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 h-12 w-12 bg-amber-500/10 rounded-full blur-xl group-hover:bg-amber-500/25 transition"></div>
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Lowest Score</p>
            <p class="mt-3 text-2xl font-black text-amber-400">{{ number_format($analytics['lowest_score'], 1) }}%</p>
            <p class="text-[9px] text-slate-500 mt-1">Lowest performance</p>
        </div>

        <!-- Critical Students -->
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 h-12 w-12 bg-red-500/10 rounded-full blur-xl group-hover:bg-red-500/25 transition"></div>
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Critical Students</p>
            <p class="mt-3 text-2xl font-black text-red-400">{{ $analytics['critical_students'] }}</p>
            <p class="text-[9px] text-slate-500 mt-1">With failing grade</p>
        </div>
    </div>

    <!-- Filters Panel -->
    <div class="bg-white/5 rounded-3xl p-6 border border-white/10 backdrop-blur">
        <form method="GET" action="{{ route($routeBase . '.index') }}" class="grid gap-4 md:grid-cols-2 lg:grid-cols-6 items-end">
            <!-- Search Student -->
            <div class="lg:col-span-2">
                <label class="mb-2 block text-xs font-semibold text-slate-300 uppercase tracking-wider">Search Student</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Student name or email..." class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white placeholder:text-slate-500 outline-none transition focus:border-violet-400">
            </div>

            <!-- Subject Filter -->
            <div>
                <label class="mb-2 block text-xs font-semibold text-slate-300 uppercase tracking-wider">Subject</label>
                <select name="subject_id" class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-violet-400">
                    <option value="">All Subjects</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected((string)$subject_id === (string)$subject->id)>
                            {{ $subject->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Class Filter -->
            <div>
                <label class="mb-2 block text-xs font-semibold text-slate-300 uppercase tracking-wider">Class</label>
                <select name="class_name" class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-violet-400">
                    <option value="">All Classes</option>
                    @foreach ($classes as $classOpt)
                        <option value="{{ $classOpt }}" @selected((string)$class_name === (string)$classOpt)>
                            {{ $classOpt }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Assessment Type Filter -->
            <div>
                <label class="mb-2 block text-xs font-semibold text-slate-300 uppercase tracking-wider">Assessment Type</label>
                <select name="assessment_type" class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-violet-400">
                    <option value="">All Types</option>
                    @foreach (['Quiz', 'Assignment', 'Mid Semester', 'Practical', 'Final Exam', 'Diagnostic Test', 'Remedial Assessment'] as $typeOpt)
                        <option value="{{ $typeOpt }}" @selected((string)$assessment_type === (string)$typeOpt)>
                            {{ $typeOpt }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Sort option -->
            <div>
                <label class="mb-2 block text-xs font-semibold text-slate-300 uppercase tracking-wider">Sort</label>
                <select name="sort" class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-sm text-white outline-none transition focus:border-violet-400">
                    <option value="recorded_at_desc" @selected($sort === 'recorded_at_desc')>Newest First</option>
                    <option value="marks_asc" @selected($sort === 'marks_asc')>Marks: Low to High</option>
                    <option value="marks_desc" @selected($sort === 'marks_desc')>Marks: High to Low</option>
                    <option value="grade" @selected($sort === 'grade')>Sort by Grade (A-Z)</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="lg:col-span-6 flex justify-end gap-2 pt-2">
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-violet-600 hover:bg-violet-500 px-6 py-3.5 text-sm font-bold text-white shadow-lg transition">
                    Apply Filters
                </button>
                @if ($search || $subject_id || $class_name || $assessment_type || $sort !== 'recorded_at_desc')
                    <a href="{{ route($routeBase . '.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Analytics Table -->
    <div class="bg-white/5 rounded-3xl border border-white/10 overflow-hidden shadow-2xl backdrop-blur">
        @if ($marks->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-white/10 bg-slate-900/70">
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-[0.2em] text-slate-400">Student</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-[0.2em] text-slate-400">Subject</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-[0.2em] text-slate-400">Assessment</th>
                            <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-[0.2em] text-slate-400 w-[120px]">Obtained</th>
                            <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-[0.2em] text-slate-400 w-[100px]">Max</th>
                            <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-[0.2em] text-slate-400 w-[120px]">%</th>
                            <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-[0.2em] text-slate-400 w-[140px]">Grade</th>
                            <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-[0.2em] text-slate-400 w-[120px]">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach ($marks as $mark)
                            @php
                                // Map grades to visual colors
                                $gradeColor = match ($mark->grade) {
                                    'O' => 'bg-purple-500/10 text-purple-300 border-purple-500/20',
                                    'A+' => 'bg-blue-500/10 text-blue-300 border-blue-500/20',
                                    'A' => 'bg-cyan-500/10 text-cyan-300 border-cyan-500/20',
                                    'B+' => 'bg-emerald-500/10 text-emerald-300 border-emerald-500/20',
                                    'B' => 'bg-yellow-500/10 text-yellow-300 border-yellow-500/20',
                                    'C' => 'bg-orange-500/10 text-orange-300 border-orange-500/20',
                                    default => 'bg-rose-500/10 text-rose-300 border-rose-500/20' // F or invalid
                                };
                                
                                $status = $mark->percentage >= 40 ? 'PASS' : 'FAIL';
                                $statusColor = $status === 'PASS'
                                    ? 'bg-emerald-500/10 text-emerald-300 border-emerald-500/20'
                                    : 'bg-rose-500/10 text-rose-300 border-rose-500/20';
                            @endphp
                            <tr class="hover:bg-white/5 transition duration-150">
                                <td class="px-6 py-4">
                                    <p class="text-sm font-semibold text-white">{{ $mark->student->name }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $mark->student->email }} | {{ $mark->student->class_name }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-300">
                                    {{ $mark->subject->name }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-300">
                                    <div class="font-semibold">{{ $mark->exam->name ?? 'N/A' }}</div>
                                    <div class="text-[10px] text-slate-400 font-bold uppercase">{{ $mark->exam->description ?? 'General' }}</div>
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-bold text-white">
                                    {{ number_format($mark->marks_obtained, 1) }}
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-bold text-slate-400">
                                    {{ number_format($mark->max_marks, 1) }}
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-black text-cyan-300">
                                    {{ number_format($mark->percentage, 1) }}%
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block text-[11px] font-extrabold px-3 py-1 rounded-full border {{ $gradeColor }}">
                                        {{ $mark->grade ?? 'F' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-block text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full border {{ $statusColor }}">
                                        {{ $status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="border-t border-white/10 px-6 py-4">
                {{ $marks->links() }}
            </div>
        @else
            <!-- Empty state -->
            <div class="px-6 py-16 text-center">
                <svg class="mx-auto h-12 w-12 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <h3 class="mt-4 text-lg font-bold text-white">No analytical records</h3>
                <p class="mt-2 text-slate-400 text-sm">No marks match your selected filters. Enter new marks or adjust filters.</p>
                <a href="{{ route('teacher.marks.create') }}" class="mt-5 inline-flex items-center rounded-2xl bg-gradient-to-r from-violet-600 to-indigo-600 px-5 py-3 font-semibold text-white shadow-lg transition">
                    Enter New Marks
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
