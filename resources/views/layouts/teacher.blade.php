@php
    $user = auth()->user();
    $unreadCount = $user?->unreadNotifications()->count() ?? 0;

    if (!function_exists('getNotificationType')) {
        function getNotificationType($notification) {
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

    $last10Notifications = $user?->notifications()->latest()->take(10)->get() ?? collect();

    $groupedNotifications = [
        'Today' => [],
        'Yesterday' => [],
        'Older' => []
    ];

    foreach ($last10Notifications as $n) {
        if ($n->created_at->isToday()) {
            $groupedNotifications['Today'][] = $n;
        } elseif ($n->created_at->isYesterday()) {
            $groupedNotifications['Yesterday'][] = $n;
        } else {
            $groupedNotifications['Older'][] = $n;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Uplift') }} - Teacher Workspace</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-950 text-slate-100 min-h-screen">
        @include('partials.loading-system')
        @include('partials.table-styles')
        <div x-data="{ mobileMenuOpen: false }" class="relative min-h-screen flex">
            
            <!-- Mobile Menu Backdrop -->
            <div 
                x-show="mobileMenuOpen" 
                x-transition.opacity.duration.300
                @click="mobileMenuOpen = false" 
                class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm lg:hidden"
            ></div>

            <!-- Left Sidebar (Collapsible on mobile) -->
            <aside 
                class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-white/10 bg-slate-900 shadow-2xl transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:shrink-0 lg:translate-x-0"
                :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'"
            >
                <!-- Logo area -->
                <div class="flex h-16 items-center border-b border-white/10 px-6 justify-between">
                    <a href="{{ route('teacher.dashboard') }}" class="flex items-center space-x-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-tr from-sky-500 to-indigo-600 shadow-md shadow-sky-500/20">
                            <!-- Graduation cap icon -->
                            <svg class="h-4.5 w-4.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                            </svg>
                        </div>
                        <span class="text-sm font-black text-white tracking-wider uppercase">UPLIFT</span>
                    </a>
                    <button @click="mobileMenuOpen = false" class="lg:hidden text-slate-400 hover:text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <div class="flex-1 overflow-y-auto space-y-6 py-6 px-4">
                    
                    <!-- Overview section -->
                    <div>
                        <div class="px-3 mb-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Overview</div>
                        <div class="space-y-1">
                            <a href="{{ route('teacher.dashboard') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.dashboard') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />
                                </svg>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('profile.*') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19a3 3 0 11-6 0 3 3 0 016 0zM12 14.25a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                                </svg>
                                <span>Profile</span>
                            </a>
                        </div>
                    </div>

                    <!-- Students section -->
                    <div>
                        <div class="px-3 mb-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Students</div>
                        <div class="space-y-1">
                            <a href="{{ route('teacher.students.index') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.students.*') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span>My Students</span>
                            </a>
                            <a href="{{ route('teacher.slow-learners') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.slow-learners') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span>Slow Learners</span>
                            </a>
                            <a href="{{ route('teacher.attendance.index') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.attendance.*') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                <span>Attendance</span>
                            </a>
                        </div>
                    </div>

                    <!-- Academics section -->
                    <div>
                        <div class="px-3 mb-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Academics</div>
                        <div class="space-y-1">
                            <a href="{{ route('teacher.marks.create') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.marks.create') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                <span>Enter Marks</span>
                            </a>
                            <a href="{{ route('teacher.marks.index') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ (request()->routeIs('teacher.marks.index') || request()->routeIs('teacher.marks.show') || request()->routeIs('teacher.marks.edit')) && !request()->routeIs('teacher.assignments.*') && !request()->routeIs('teacher.quizzes.*') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                                <span>Marks Analytics</span>
                            </a>
                            <a href="{{ route('teacher.subjects.index') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.subjects.*') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm4 0v12m4-12v12m4-12v12" />
                                </svg>
                                <span>Subjects</span>
                            </a>
                            <a href="{{ route('teacher.assignments.index') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.assignments.*') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                                <span>Assignments</span>
                            </a>
                            <a href="{{ route('teacher.quizzes.index') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.quizzes.*') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Quizzes</span>
                            </a>
                            <a href="{{ route('teacher.exams.index') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.exams.*') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Exams</span>
                            </a>
                            <a href="{{ route('teacher.question-bank.index') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.question-bank.*') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                <span>Question Bank</span>
                            </a>
                            <a href="{{ route('teacher.quiz-sessions.index') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.quiz-sessions.*') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                <span>Quiz Grading</span>
                            </a>
                        </div>
                    </div>

                    <!-- Support section -->
                    <div>
                        <div class="px-3 mb-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Support</div>
                        <div class="space-y-1">
                            <a href="{{ route('teacher.remedial-plans.index') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('teacher.remedial-plans.*') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <span>Remedial Plans</span>
                            </a>
                            <a href="{{ route('remedial-supports.index') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('remedial-supports.*') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                <span>Remedial Support</span>
                            </a>
                        </div>
                    </div>

                    <!-- Reports section -->
                    <div>
                        <div class="px-3 mb-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Reports</div>
                        <div class="space-y-1">
                            <a href="{{ route('reports.index') }}" class="flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('reports.*') ? 'bg-sky-500/10 text-sky-400 border border-sky-500/20' : 'text-slate-400 hover:bg-white/5 hover:text-white border border-transparent' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 2v-6m-9-3h12a2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V9a2 2 0 012-2z" />
                                </svg>
                                <span>My Reports</span>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Footer with profile edit and logout -->
                <div class="border-t border-white/10 p-4 bg-slate-950/40">
                    @php
                        $logoutRoute = 'logout';
                        if (Auth::guard('admin')->check()) {
                            $logoutRoute = 'admin.logout';
                        } elseif (Auth::guard('teacher')->check()) {
                            $logoutRoute = 'teacher.logout';
                        } elseif (Auth::guard('student')->check()) {
                            $logoutRoute = 'student.logout';
                        }
                    @endphp
                    <form method="POST" action="{{ route($logoutRoute) }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center space-x-3 rounded-xl px-3 py-2 text-sm font-semibold text-rose-400 hover:bg-rose-500/10 transition">
                            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main Panel -->
            <div class="flex-1 flex flex-col min-h-screen min-w-0">
                <!-- Topbar -->
                <header class="sticky top-0 z-30 h-16 flex items-center justify-between border-b border-white/10 bg-slate-950/70 backdrop-blur-xl px-6">
                    <div class="flex items-center space-x-4">
                        <button @click="mobileMenuOpen = true" class="lg:hidden text-slate-400 hover:text-white focus:outline-none">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <span class="text-sm font-bold text-slate-400 tracking-wider">Teacher Workspace</span>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center space-x-4">
                        
                        <!-- Notifications Dropdown (Alpine.js) -->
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
                            <button @click="open = !open" class="relative rounded-2xl border border-white/10 bg-white/5 p-2.5 transition duration-200 hover:border-sky-400/20 hover:bg-white/10 text-slate-400 hover:text-white focus:outline-none">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                </svg>
                                <template x-if="unreadCount > 0">
                                    <span class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center w-5 h-5 text-[9px] font-bold text-white bg-rose-500 rounded-full border-2 border-slate-950 animate-pulse" x-text="unreadCount"></span>
                                </template>
                            </button>

                            <!-- Dropdown Panel -->
                            <div 
                                x-show="open"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 -translate-y-4"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 -translate-y-4"
                                class="absolute right-0 mt-3 w-80 overflow-hidden rounded-2xl border border-white/10 bg-slate-950/95 shadow-2xl shadow-slate-950/60 z-50 backdrop-blur-xl"
                                style="display: none;"
                            >
                                <div class="border-b border-white/10 px-4 py-3 flex items-center justify-between">
                                    <h3 class="text-sm font-semibold text-white font-outfit">Notifications</h3>
                                    <template x-if="unreadCount > 0">
                                        <button @click="markAllRead()" class="text-[11px] font-semibold text-sky-400 hover:text-sky-300 transition focus:outline-none">
                                            Mark all read
                                        </button>
                                    </template>
                                </div>

                                <div class="max-h-80 overflow-y-auto divide-y divide-white/5">
                                    @php $hasNotifications = false; @endphp
                                    @foreach(['Today', 'Yesterday', 'Older'] as $groupName)
                                        @if(!empty($groupedNotifications[$groupName]))
                                            @php $hasNotifications = true; @endphp
                                            <div class="bg-white/5 px-4 py-1.5 text-[9px] font-extrabold uppercase tracking-widest text-slate-400">
                                                {{ $groupName }}
                                            </div>
                                            @foreach($groupedNotifications[$groupName] as $n)
                                                @php
                                                    $type = getNotificationType($n);
                                                    $message = $n->data['message'] ?? '';
                                                    $title = $n->data['title'] ?? 'Notification';
                                                    $routeUrl = $n->data['route_url'] ?? '#';
                                                    $isUnread = is_null($n->read_at);
                                                @endphp
                                                <a href="{{ $routeUrl }}" class="flex items-start gap-3 p-4 hover:bg-white/5 transition duration-150 group relative">
                                                    @if($type === 'slow_learner_flagged')
                                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-red-500/15 text-red-400 border border-red-500/20">
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                                            </svg>
                                                        </span>
                                                    @elseif($type === 'remedial_task_assigned')
                                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-blue-500/15 text-blue-400 border border-blue-500/20">
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                            </svg>
                                                        </span>
                                                    @elseif($type === 'marks_entered')
                                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-400 border border-emerald-500/20">
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                                            </svg>
                                                        </span>
                                                    @elseif($type === 'approval_status')
                                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-teal-500/15 text-teal-400 border border-teal-500/20">
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                            </svg>
                                                        </span>
                                                    @else
                                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-amber-500/15 text-amber-400 border border-amber-500/20">
                                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                        </span>
                                                    @endif

                                                    <div class="flex-1 min-w-0">
                                                        <div class="flex items-center justify-between gap-1">
                                                            <p class="text-xs font-bold text-white group-hover:text-sky-300 transition truncate">{{ $title }}</p>
                                                            <span class="text-[9px] text-slate-500 whitespace-nowrap shrink-0">{{ $n->created_at->diffForHumans() }}</span>
                                                        </div>
                                                        <p class="mt-0.5 text-xs text-slate-400 leading-relaxed truncate">{{ $message }}</p>
                                                    </div>

                                                    @if($isUnread)
                                                        <span class="absolute top-5 right-4 h-2 w-2 rounded-full bg-sky-400 ring-4 ring-sky-400/20 shrink-0" x-show="unreadCount > 0"></span>
                                                    @endif
                                                </a>
                                            @endforeach
                                        @endif
                                    @endforeach

                                    @if(!$hasNotifications)
                                        <div class="py-10 px-6 flex flex-col items-center justify-center text-center">
                                            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-900 border border-white/5 text-slate-500 mb-3">
                                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                                </svg>
                                            </span>
                                            <p class="text-xs font-bold text-white">You're all caught up</p>
                                            <p class="text-[10px] text-slate-500 mt-0.5">No notifications at this moment</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="border-t border-white/10 bg-slate-950">
                                    <a href="{{ route('notifications.index') }}" class="flex items-center justify-center py-2.5 text-xs font-semibold text-slate-300 hover:text-white hover:bg-white/5 transition">
                                        View all notifications
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- User Profile Card -->
                        <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 border-l border-white/10 pl-4 pr-2 rounded-xl transition hover:bg-white/5">
                            @if(auth()->user()->avatar_path)
                                <img class="h-8 w-8 rounded-full border border-white/10 object-cover" src="{{ asset('storage/' . auth()->user()->avatar_path) }}" alt="Avatar">
                            @else
                                <div class="h-8 w-8 rounded-full bg-sky-500/20 border border-sky-500/30 flex items-center justify-center text-xs font-bold text-sky-400">
                                    {{ substr(auth()->user()->name, 0, 2) }}
                                </div>
                            @endif
                            <div class="hidden md:block text-left">
                                <p class="text-xs font-bold text-white leading-3">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] text-slate-400 font-medium">Instructor</p>
                            </div>
                        </a>
                    </div>
                </header>

                <!-- Page content wrapper -->
                <main 
                    x-data="{ showContent: false }" 
                    x-init="setTimeout(() => showContent = true, 50)"
                    x-show="showContent"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="flex-1 bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.06),_transparent_35%),linear-gradient(180deg,_#030712_0%,_#070d19_100%)] p-6"
                    style="display: none;"
                >
                    <!-- Breadcrumbs -->
                    <div class="mb-6">
                        @include('components.breadcrumb', ['items' => [
                            ['label' => 'Teacher', 'url' => route('teacher.dashboard')],
                            ['label' => $__env->yieldContent('page_title', 'Dashboard'), 'url' => '#']
                        ]])
                    </div>

                    <!-- Content slot -->
                    @yield('content')
                </main>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
