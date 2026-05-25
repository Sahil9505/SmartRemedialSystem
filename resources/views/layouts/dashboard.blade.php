@php
    $user = auth()->user();
    $role = $user?->role;
    $isTeacher = $user?->isTeacher();
    $isStudent = $user?->isStudent();
    $unreadCount = $user?->unreadNotifications()->count() ?? 0;
    $dashboardTitle = $isTeacher ? 'Teacher Workspace' : ($isStudent ? 'Student Hub' : 'Dashboard');
    $dashboardLabel = $isTeacher ? 'Instructor Portal' : ($isStudent ? 'Student Portal' : 'Dashboard');

    if (!function_exists('dashboardNotificationType')) {
        function dashboardNotificationType($notification) {
            $class = $notification->type;
            $type = $notification->data['type'] ?? '';

            if (str_contains($class, 'LowAttendance') || str_contains($class, 'PerformanceWarning') || $type === 'low-attendance-alert' || $type === 'performance-warning' || $type === 'slow_learner_flagged') {
                return 'slow_learner_flagged';
            }
            if (str_contains($class, 'Remedial') || $type === 'remedial-task-reminder' || $type === 'remedial_task_assigned') {
                return 'remedial_task_assigned';
            }
            if (str_contains($class, 'Marks') || $type === 'marks_entered') {
                return 'marks_entered';
            }
            if (str_contains($class, 'Approval') || $type === 'approval_status') {
                return 'approval_status';
            }

            return 'system_alert';
        }
    }

    $lastNotifications = $user?->notifications()->latest()->take(8)->get() ?? collect();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Uplift') }} - {{ $dashboardTitle }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-950 text-slate-100 min-h-screen">
        <div x-data="{ mobileMenuOpen: false }" class="relative min-h-screen flex">
            <div x-show="mobileMenuOpen" x-transition.opacity.duration.300 @click="mobileMenuOpen = false" class="fixed inset-0 z-40 bg-slate-950/70 backdrop-blur-sm lg:hidden"></div>

            <aside class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-white/10 bg-slate-900 shadow-2xl transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:shrink-0 lg:translate-x-0" :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'">
                <div class="flex h-16 items-center justify-between border-b border-white/10 px-6">
                    <a href="{{ route($isTeacher ? 'teacher.dashboard' : 'student.dashboard') }}" class="flex items-center space-x-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-tr from-sky-500 to-indigo-600 shadow-md shadow-sky-500/20">
                            <svg class="h-4.5 w-4.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-black uppercase tracking-[0.22em] text-white">Uplift</p>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.28em] text-slate-400">{{ $dashboardLabel }}</p>
                        </div>
                    </a>
                    <button @click="mobileMenuOpen = false" class="lg:hidden text-slate-400 hover:text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto space-y-6 px-4 py-6">
                    <div>
                        <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Overview</div>
                        <div class="space-y-1">
                            <a href="{{ route($isTeacher ? 'teacher.dashboard' : 'student.dashboard') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs($isTeacher ? 'teacher.dashboard' : 'student.dashboard') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />
                                </svg>
                                <span>{{ $isTeacher ? 'Teacher Dashboard' : 'Student Dashboard' }}</span>
                            </a>
                        </div>
                    </div>

                    @if($isTeacher)
                        <div>
                            <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Students</div>
                            <div class="space-y-1">
                                <a href="{{ route('teacher.students.index') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.students.*') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <span>My Students</span>
                                </a>
                                <a href="{{ route('teacher.slow-learners') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.slow-learners') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <span>Slow Learners</span>
                                </a>
                                <a href="{{ route('teacher.attendance.index') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.attendance.*') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                    </svg>
                                    <span>Attendance</span>
                                </a>
                            </div>
                        </div>

                        <div>
                            <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Academics</div>
                            <div class="space-y-1">
                                <a href="{{ route('teacher.marks.index') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.marks.*') && ! request()->routeIs('teacher.assignments.*') && ! request()->routeIs('teacher.quizzes.*') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span>Marks</span>
                                </a>
                                <a href="{{ route('teacher.subjects.index') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.subjects.*') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    <span>Subjects</span>
                                </a>
                                <a href="{{ route('teacher.assignments.index') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.assignments.*') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    <span>Assignments</span>
                                </a>
                                <a href="{{ route('teacher.quizzes.index') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.quizzes.*') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Quizzes</span>
                                </a>
                            </div>
                        </div>

                        <div>
                            <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Support</div>
                            <div class="space-y-1">
                                <a href="{{ route('teacher.remedial-plans.index') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.remedial-plans.*') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <span>Remedial Plans</span>
                                </a>
                                <a href="{{ route('remedial-supports.index') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('remedial-supports.*') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <span>Remedial Support</span>
                                </a>
                            </div>
                        </div>

                        <div>
                            <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Reports</div>
                            <div class="space-y-1">
                                <a href="{{ route('teacher.reports') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.reports') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 2v-6m-9-3h12a2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V9a2 2 0 012-2z" />
                                    </svg>
                                    <span>My Reports</span>
                                </a>
                            </div>
                        </div>
                    @else
                        <div>
                            <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Learning</div>
                            <div class="space-y-1">
                                <a href="{{ route('student.performance') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('student.performance') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                    <span>My Performance</span>
                                </a>
                                <a href="{{ route('student.weak-subjects') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('student.weak-subjects') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <span>Weak Subjects</span>
                                </a>
                                <a href="{{ route('student.recommendations') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('student.recommendations') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                    </svg>
                                    <span>Recommendations</span>
                                </a>
                                <a href="{{ route('student.quizzes') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('student.quizzes') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Quizzes</span>
                                </a>
                            </div>
                        </div>

                        <div>
                            <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Support</div>
                            <div class="space-y-1">
                                <a href="{{ route('student.resources') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('student.resources') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    <span>Study Resources</span>
                                </a>
                                <a href="{{ route('student.progress') }}" class="flex items-center space-x-3 rounded-xl border px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('student.progress') ? 'border-sky-500/20 bg-sky-500/10 text-sky-400' : 'border-transparent text-slate-400 hover:bg-white/5 hover:text-white' }}">
                                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                    <span>Progress Tracker</span>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="border-t border-white/10 p-4 bg-slate-950/40">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold text-rose-400 transition hover:bg-rose-500/10">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </aside>

            <div class="flex-1 flex min-w-0 flex-col min-h-screen">
                <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-white/10 bg-slate-950/75 px-6 backdrop-blur-xl">
                    <div class="flex items-center space-x-4">
                        <button @click="mobileMenuOpen = true" class="lg:hidden text-slate-400 hover:text-white focus:outline-none">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-500">{{ $dashboardTitle }}</p>
                            <h1 class="text-sm font-bold text-slate-200">@yield('page_title', 'Dashboard')</h1>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        @if($user?->must_change_password)
                            <a href="{{ route('setup.password') }}" class="hidden sm:inline-flex items-center gap-2 rounded-full border border-amber-400/20 bg-amber-400/10 px-3 py-2 text-xs font-semibold text-amber-200 transition hover:border-amber-300/30 hover:bg-amber-400/15">
                                <span class="h-2 w-2 rounded-full bg-amber-300"></span>
                                Update password
                            </a>
                        @endif

                        <div x-data="{
                            open: false,
                            unreadCount: {{ $unreadCount }},
                            async markAllRead() {
                                this.unreadCount = 0;
                                try {
                                    await fetch('{{ route('notifications.mark-all-read') }}', {
                                        method: 'PATCH',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Content-Type': 'application/json',
                                            'Accept': 'application/json'
                                        }
                                    });
                                } catch (e) {
                                    console.error('Error marking notifications read:', e);
                                }
                            }
                        }"
                        x-init="$watch('open', value => { if (value && unreadCount > 0) { markAllRead(); } })"
                        class="relative"
                        @click.away="open = false"
                        >
                            <button @click="open = !open" class="relative rounded-2xl border border-white/10 bg-white/5 p-2.5 text-slate-400 transition duration-200 hover:border-sky-400/20 hover:bg-white/10 hover:text-white focus:outline-none">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                                <template x-if="unreadCount > 0">
                                    <span class="absolute -top-0.5 -right-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full border-2 border-slate-950 bg-rose-500 text-[9px] font-bold text-white animate-pulse" x-text="unreadCount"></span>
                                </template>
                            </button>

                            <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4" class="absolute right-0 z-50 mt-3 w-80 overflow-hidden rounded-2xl border border-white/10 bg-slate-950/95 shadow-2xl shadow-slate-950/60 backdrop-blur-xl" style="display: none;">
                                <div class="flex items-center justify-between border-b border-white/10 px-4 py-3">
                                    <h3 class="text-sm font-semibold text-white">Notifications</h3>
                                    <template x-if="unreadCount > 0">
                                        <button @click="markAllRead()" class="text-[11px] font-semibold text-sky-400 transition hover:text-sky-300">Mark all read</button>
                                    </template>
                                </div>
                                <div class="max-h-80 overflow-y-auto divide-y divide-white/5">
                                    @forelse($lastNotifications as $notification)
                                        @php
                                            $type = dashboardNotificationType($notification);
                                            $message = $notification->data['message'] ?? '';
                                            $title = $notification->data['title'] ?? 'Notification';
                                            $routeUrl = $notification->data['route_url'] ?? '#';
                                        @endphp
                                        <a href="{{ $routeUrl }}" class="flex items-start gap-3 p-4 transition duration-150 hover:bg-white/5">
                                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border {{ $type === 'slow_learner_flagged' ? 'border-red-500/20 bg-red-500/15 text-red-400' : ($type === 'remedial_task_assigned' ? 'border-blue-500/20 bg-blue-500/15 text-blue-400' : ($type === 'marks_entered' ? 'border-emerald-500/20 bg-emerald-500/15 text-emerald-400' : 'border-teal-500/20 bg-teal-500/15 text-teal-400')) }}">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                </svg>
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-white">{{ $title }}</p>
                                                <p class="mt-1 line-clamp-2 text-xs leading-6 text-slate-400">{{ $message }}</p>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="px-4 py-8 text-center text-sm text-slate-400">No notifications yet.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    @if($user?->must_change_password)
                        <section class="mb-6 rounded-[1.5rem] border border-amber-400/20 bg-[radial-gradient(circle_at_top_right,_rgba(251,191,36,0.18),_transparent_35%),linear-gradient(135deg,rgba(15,23,42,0.98),rgba(30,41,59,0.94))] p-5 shadow-xl shadow-slate-950/20 backdrop-blur-xl sm:p-6">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                                <div class="space-y-2">
                                    <p class="text-xs font-semibold uppercase tracking-[0.3em] text-amber-200/80">Security Notice</p>
                                    <h2 class="text-xl font-bold text-white">Please update your password.</h2>
                                    <p class="max-w-2xl text-sm leading-7 text-slate-300">Your account is active, but a password update is still recommended. The dashboard remains available while you complete it.</p>
                                </div>
                                <a href="{{ route('setup.password') }}" class="inline-flex items-center justify-center rounded-2xl bg-amber-400 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-amber-500/20 transition hover:bg-amber-300">
                                    Update Password
                                </a>
                            </div>
                        </section>
                    @endif

                    @if (session('status'))
                        <div class="mb-6 rounded-2xl border border-sky-400/20 bg-sky-400/10 px-4 py-3 text-sm text-sky-100">
                            {{ session('status') }}
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
