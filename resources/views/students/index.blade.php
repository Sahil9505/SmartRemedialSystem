@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Students')

@section('content')
<div class="mx-auto max-w-[1600px] space-y-6 pb-8">

    {{-- Page header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-indigo-400">Student Registry</p>
            <h1 class="mt-1 text-2xl font-black tracking-tight text-white">Students</h1>
            <p class="mt-1 text-sm text-slate-400">Manage and track all enrolled student records</p>
        </div>
        <a href="{{ route($routeBase . '.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-500 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-400 transition-all shadow-lg shadow-indigo-500/20">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Add Student
        </a>
    </div>

    {{-- Stat cards --}}
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-white/8 bg-slate-900/50 p-5 backdrop-blur">
            <p class="text-xs text-slate-400">Total Students</p>
            <p class="mt-2 text-3xl font-black text-white">{{ $studentStats['total'] ?? $students->total() }}</p>
        </div>
        <div class="rounded-2xl border border-rose-500/15 bg-rose-500/5 p-5">
            <p class="text-xs text-slate-400">Slow Learners</p>
            <p class="mt-2 text-3xl font-black text-rose-400">{{ $studentStats['slowLearners'] ?? 0 }}</p>
        </div>
        <div class="rounded-2xl border border-green-500/15 bg-green-500/5 p-5">
            <p class="text-xs text-slate-400">Avg Improvement</p>
            <p class="mt-2 text-3xl font-black text-green-400">{{ number_format($studentStats['improvement'] ?? 0, 1) }}%</p>
        </div>
        <div class="rounded-2xl border border-white/8 bg-slate-900/50 p-5">
            <p class="text-xs text-slate-400">Active Filter</p>
            <p class="mt-2 text-lg font-bold text-white truncate">{{ $selectedClass ?: 'All Classes' }}</p>
        </div>
    </div>

    {{-- Flash messages --}}
    @if ($message = Session::get('success'))
        <div class="flex items-start gap-3 rounded-2xl border border-green-500/20 bg-green-500/10 p-4 text-green-300">
            <svg class="h-5 w-5 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <p class="text-sm">{{ $message }}</p>
        </div>
    @endif
    @if ($message = Session::get('error'))
        <div class="flex items-start gap-3 rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-rose-300">
            <svg class="h-5 w-5 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <p class="text-sm">{{ $message }}</p>
        </div>
    @endif

    {{-- Filter bar --}}
    <div class="uplift-filter-bar">
        <form method="GET" action="{{ route($routeBase . '.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12">
            {{-- Search --}}
            <div class="lg:col-span-4 uplift-search-wrap">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" id="student-search" name="search" value="{{ $search }}" placeholder="Search by name or email…" class="uplift-search">
            </div>
            <div class="lg:col-span-2">
                <select name="class_name" class="uplift-select">
                    <option value="">All classes</option>
                    @foreach ($classes as $className)
                        <option value="{{ $className }}" @selected($selectedClass === $className)>{{ $className }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <select name="subject_id" class="uplift-select">
                    <option value="">All subjects</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected((string) $selectedSubject === (string) $subject->id)>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <select name="performance" class="uplift-select">
                    <option value="">All performance</option>
                    <option value="excellent" @selected($selectedPerformance === 'excellent')>Excellent</option>
                    <option value="good"      @selected($selectedPerformance === 'good')>Good</option>
                    <option value="average"   @selected($selectedPerformance === 'average')>Average</option>
                    <option value="poor"      @selected($selectedPerformance === 'poor')>Slow Learner</option>
                </select>
            </div>
            <div class="lg:col-span-1">
                <select name="slow_learner" class="uplift-select">
                    <option value="" @selected(!$selectedSlowLearner)>All</option>
                    <option value="1" @selected($selectedSlowLearner)>Flagged</option>
                </select>
            </div>
            <div class="lg:col-span-1">
                <select name="sort" class="uplift-select">
                    <option value="name"        @selected($selectedSort === 'name')>Name</option>
                    <option value="class"       @selected($selectedSort === 'class')>Class</option>
                    <option value="performance" @selected($selectedSort === 'performance')>Score</option>
                    <option value="created"     @selected($selectedSort === 'created')>Date</option>
                </select>
            </div>
            <div class="lg:col-span-12 flex flex-wrap gap-2 pt-1">
                <button type="submit" class="rounded-xl bg-indigo-500/15 border border-indigo-500/25 px-5 py-2 text-xs font-bold text-indigo-300 hover:bg-indigo-500/25 transition">
                    Apply Filters
                </button>
                <a href="{{ route($routeBase . '.index') }}" class="rounded-xl bg-white/5 border border-white/10 px-5 py-2 text-xs font-bold text-slate-300 hover:bg-white/10 transition">
                    Clear
                </a>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="uplift-table-wrap">
        @if ($students->count() > 0)
            <div class="uplift-table-scroll" style="max-height: 72vh;">
                <table class="uplift-table min-w-full">
                    <thead>
                        <tr>
                            <th class="text-left w-64">Student</th>
                            <th class="text-left">Roll No.</th>
                            <th class="text-left">Email</th>
                            <th class="text-left">Class</th>
                            <th class="text-left">Risk / Score</th>
                            <th class="text-left">Enrolled</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            @php
                                $score = $student->performance_score ?? 0;
                                if ($score < 50)      { $badgeClass = 'badge badge-slow';    $label = 'Slow Learner'; }
                                elseif ($score <= 70) { $badgeClass = 'badge badge-average'; $label = 'Average'; }
                                else                  { $badgeClass = 'badge badge-good';    $label = 'Good'; }
                            @endphp
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        @if ($student->photo_path)
                                            <img src="{{ asset('storage/' . $student->photo_path) }}" alt="{{ $student->name }}" class="h-9 w-9 rounded-xl object-cover border border-white/10 shrink-0"/>
                                        @else
                                            <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-indigo-500 to-teal-600 flex items-center justify-center shrink-0 text-white font-bold text-sm">
                                                {{ substr($student->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <a href="{{ route($routeBase . '.show', $student) }}" class="font-semibold text-white hover:text-indigo-300 transition text-sm">
                                            {{ $student->name }}
                                        </a>
                                    </div>
                                </td>
                                <td class="font-mono text-slate-400">{{ $student->roll_number ?? '—' }}</td>
                                <td class="text-slate-400 max-w-[180px] truncate">{{ $student->email }}</td>
                                <td>
                                    <span class="badge badge-info">{{ $student->class_name ?? 'Unassigned' }}</span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <span class="{{ $badgeClass }}">{{ $label }}</span>
                                        <span class="text-xs font-bold {{ $score < 50 ? 'text-rose-400' : ($score <= 70 ? 'text-amber-400' : 'text-green-400') }}">
                                            {{ number_format($score, 1) }}%
                                        </span>
                                    </div>
                                </td>
                                <td class="text-slate-500 text-xs">{{ $student->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="flex justify-end items-center gap-1.5">
                                        <a href="{{ route($routeBase . '.show', $student) }}" class="rounded-lg border border-white/10 bg-white/5 hover:bg-white/10 px-3 py-1.5 text-[11px] font-semibold text-slate-300 transition">View</a>
                                        <a href="{{ route($routeBase . '.edit', $student) }}" class="rounded-lg border border-indigo-500/20 bg-indigo-500/8 hover:bg-indigo-500/15 px-3 py-1.5 text-[11px] font-semibold text-indigo-300 transition">Edit</a>
                                        <form method="POST" action="{{ route($routeBase . '.destroy', $student) }}" class="inline" onsubmit="return confirm('Delete this student?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-rose-500/20 bg-rose-500/8 hover:bg-rose-500/15 px-3 py-1.5 text-[11px] font-semibold text-rose-300 transition">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-white/6 px-5 py-3">
                {{ $students->links() }}
            </div>

        @else
            <div class="px-6 py-16 text-center">
                <x-empty-state
                    color="indigo"
                    title="No students found"
                    :message="$search ? 'No students match your search criteria. Try adjusting your filters.' : 'Get started by adding your first student to the platform.'"
                    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>'
                    href="{{ route($routeBase . '.create') }}"
                    cta="Add First Student"
                />
            </div>
        @endif
    </div>

</div>
@endsection
