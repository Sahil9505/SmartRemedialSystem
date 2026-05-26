@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Students')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white">Students Management</h1>
            <p class="mt-2 text-slate-400">Monitor performance, attendance, and progress for all students</p>
        </div>
        <a href="{{ route($routeBase . '.create') }}" class="mt-4 sm:mt-0 inline-flex items-center px-6 py-3 bg-sky-500 hover:bg-sky-400 text-white font-semibold rounded-full transition duration-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Student
        </a>
    </div>
</div>

<div class="space-y-6">
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-sm text-slate-400">Total Students</p>
            <p class="mt-2 text-3xl font-black text-white">{{ $studentStats['total'] ?? $students->total() }}</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-sm text-slate-400">Slow Learners</p>
            <p class="mt-2 text-3xl font-black text-rose-400">{{ $studentStats['slowLearners'] ?? 0 }}</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-sm text-slate-400">Avg Performance</p>
            <p class="mt-2 text-3xl font-black text-emerald-400">{{ number_format($studentStats['averagePerformance'] ?? 0, 1) }}%</p>
        </div>
        <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl backdrop-blur">
            <p class="text-sm text-slate-400">Current Class</p>
            <p class="mt-2 text-lg font-bold text-white">{{ $selectedClass ?: 'All Classes' }}</p>
        </div>
    </div>

    <!-- Flash Messages -->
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

    @if ($message = Session::get('error'))
        <div class="p-4 bg-rose-500/10 border border-rose-500/20 rounded-2xl text-rose-300 flex items-start">
            <svg class="w-6 h-6 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
            <div>
                <h3 class="font-bold">Error</h3>
                <p class="text-sm text-rose-400/90">{{ $message }}</p>
            </div>
        </div>
    @endif

    <!-- Search and Filter Section -->
    <div class="bg-white/5 rounded-3xl p-6 border border-white/10 backdrop-blur">
        <form method="GET" action="{{ route($routeBase . '.index') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or email..." class="w-full px-4 py-3 bg-slate-900/70 border border-white/10 rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 focus:ring-0 transition duration-200">
            </div>
            <div class="lg:col-span-2">
                <select name="class_name" class="w-full px-4 py-3 bg-slate-900/70 border border-white/10 rounded-2xl text-white focus:outline-none focus:border-sky-400 focus:ring-0 transition duration-200">
                    <option value="">All classes</option>
                    @foreach ($classes as $className)
                        <option value="{{ $className }}" @selected($selectedClass === $className)>{{ $className }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <select name="subject_id" class="w-full px-4 py-3 bg-slate-900/70 border border-white/10 rounded-2xl text-white focus:outline-none focus:border-sky-400 focus:ring-0 transition duration-200">
                    <option value="">All subjects</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected((string) $selectedSubject === (string) $subject->id)>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <select name="performance" class="w-full px-4 py-3 bg-slate-900/70 border border-white/10 rounded-2xl text-white focus:outline-none focus:border-sky-400 focus:ring-0 transition duration-200">
                    <option value="">All performance</option>
                    <option value="excellent" @selected($selectedPerformance === 'excellent')>Excellent</option>
                    <option value="good" @selected($selectedPerformance === 'good')>Good</option>
                    <option value="average" @selected($selectedPerformance === 'average')>Average</option>
                    <option value="poor" @selected($selectedPerformance === 'poor')>Poor</option>
                </select>
            </div>
            <div class="lg:col-span-1">
                <select name="slow_learner" class="w-full px-4 py-3 bg-slate-900/70 border border-white/10 rounded-2xl text-white focus:outline-none focus:border-sky-400 focus:ring-0 transition duration-200">
                    <option value="" @selected(! $selectedSlowLearner)>All</option>
                    <option value="1" @selected($selectedSlowLearner)>Slow</option>
                </select>
            </div>
            <div class="lg:col-span-1">
                <select name="sort" class="w-full px-4 py-3 bg-slate-900/70 border border-white/10 rounded-2xl text-white focus:outline-none focus:border-sky-400 focus:ring-0 transition duration-200">
                    <option value="name" @selected($selectedSort === 'name')>Name</option>
                    <option value="class" @selected($selectedSort === 'class')>Class</option>
                    <option value="performance" @selected($selectedSort === 'performance')>Performance</option>
                    <option value="created" @selected($selectedSort === 'created')>Created</option>
                </select>
            </div>
            <div class="lg:col-span-1">
                <select name="direction" class="w-full px-4 py-3 bg-slate-900/70 border border-white/10 rounded-2xl text-white focus:outline-none focus:border-sky-400 focus:ring-0 transition duration-200">
                    <option value="asc" @selected($selectedDirection === 'asc')>Asc</option>
                    <option value="desc" @selected($selectedDirection === 'desc')>Desc</option>
                </select>
            </div>
            <div class="lg:col-span-12 flex flex-wrap gap-3 mt-2">
                <button type="submit" class="px-6 py-3 bg-sky-500 text-white font-semibold rounded-full hover:bg-sky-400 transition duration-200">
                    Apply Filters
                </button>
                <a href="{{ route($routeBase . '.index') }}" class="px-6 py-3 border border-white/10 text-slate-300 font-semibold rounded-full hover:bg-white/5 transition duration-200">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Students Table -->
    <div class="bg-white/5 rounded-3xl border border-white/10 overflow-hidden shadow-2xl backdrop-blur">
        @if ($students->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-900/70 border-b border-white/10">
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Name</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Roll</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Email</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Class</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Performance</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Created</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-[0.35em] text-slate-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach ($students as $student)
                            <tr class="hover:bg-white/5 transition duration-150">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        @if ($student->photo_path)
                                            <img src="{{ asset('storage/' . $student->photo_path) }}" alt="{{ $student->name }}" class="h-10 w-10 rounded-full object-cover" />
                                        @else
                                            <div class="w-10 h-10 bg-gradient-to-br from-sky-400 to-sky-600 rounded-full flex items-center justify-center flex-shrink-0">
                                                <span class="text-white font-bold text-sm">{{ substr($student->name, 0, 1) }}</span>
                                            </div>
                                        @endif
                                        <div class="ml-4">
                                            <a href="{{ route($routeBase . '.show', $student) }}" class="text-sm font-semibold text-white transition hover:text-sky-300">{{ $student->name }}</a>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-slate-300">{{ $student->roll_number ?? '--' }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-slate-300">{{ $student->email }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-slate-300">{{ $student->class_name ?? 'Unassigned' }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $score = $student->performance_score ?? 0;
                                        $badge = $score < 50 ? 'bg-rose-500/10 text-rose-300 ring-1 ring-rose-500/20' : ($score <= 70 ? 'bg-amber-500/10 text-amber-300 ring-1 ring-amber-500/20' : 'bg-emerald-500/10 text-emerald-300 ring-1 ring-emerald-500/20');
                                    @endphp
                                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $badge }}">
                                        {{ number_format($score, 1) }}% · {{ $score < 50 ? 'Slow' : ($score <= 70 ? 'Average' : 'Good') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-slate-400">{{ $student->created_at->format('M d, Y') }}</p>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route($routeBase . '.show', $student) }}" class="inline-flex items-center px-4 py-2 border border-white/10 hover:bg-white/5 text-slate-200 text-xs font-semibold rounded-full transition duration-200">
                                            View
                                        </a>
                                        <a href="{{ route($routeBase . '.edit', $student) }}" class="inline-flex items-center px-4 py-2 bg-sky-500 hover:bg-sky-400 text-white text-xs font-semibold rounded-full transition duration-200">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route($routeBase . '.destroy', $student) }}" class="inline-flex" onsubmit="return confirm('Delete this student?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 border border-rose-500/20 text-xs font-semibold rounded-full transition duration-200">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="border-t border-white/10 px-6 py-4">
                {{ $students->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <svg class="mx-auto h-12 w-12 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2 2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2 2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                </svg>
                <h3 class="mt-4 text-lg font-bold text-white">No students found</h3>
                <p class="mt-2 text-slate-400 text-sm">
                    @if ($search)
                        No students match your search criteria.
                    @else
                        Get started by adding your first student.
                    @endif
                </p>
                @if (!$search)
                    <a href="{{ route($routeBase . '.create') }}" class="mt-4 inline-flex items-center px-5 py-3 bg-sky-500 hover:bg-sky-400 text-white font-semibold rounded-full transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add Student
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
