@php
    $user = auth()->user();
    $unreadCount = $user?->unreadNotifications()->count() ?? 0;
    $pendingApprovalsCount = \App\Models\User::where('status', 'pending')->count();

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

    $navigation = match ($user?->role) {
        \App\Models\User::ROLE_ADMIN => [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'M3 13h8V3H3v10Zm10 8h8V3h-8v18ZM3 21h8v-6H3v6Zm10 0h8v-10h-8v10Z'],
            ['label' => 'Approvals', 'route' => 'admin.approvals.index', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
            ['label' => 'Manage Teachers', 'route' => 'admin.teachers.index', 'icon' => 'M17 20h5v-2a4 4 0 0 0-4-4h-1m-4 6h1a4 4 0 0 0 4-4v-1m-6 5v-6m0 0a4 4 0 1 0-8 0v6m8-6H9m0 0a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z'],
            ['label' => 'Manage Students', 'route' => 'students.index', 'icon' => 'M17 20h5v-2a4 4 0 0 0-4-4h-1m-4 6h1a4 4 0 0 0 4-4v-1m-6 5v-6m0 0a4 4 0 1 0-8 0v6m8-6H9m0 0a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z'],
            ['label' => 'Subjects', 'route' => 'subjects.index', 'icon' => 'M12 6.75v10.5m5.25-5.25H6.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
            ['label' => 'Reports', 'route' => 'reports.index', 'icon' => 'M12 6v12m6-6H6m12-8H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Z'],
        ],
        \App\Models\User::ROLE_TEACHER => [
            ['label' => 'Dashboard', 'route' => 'teacher.dashboard', 'icon' => 'M3 13h8V3H3v10Zm10 8h8V3h-8v18ZM3 21h8v-6H3v6Zm10 0h8v-10h-8v10Z'],
            ['label' => 'Subjects', 'route' => 'teacher.subjects.index', 'icon' => 'M12 6.75v10.5m5.25-5.25H6.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
            ['label' => 'Students', 'route' => 'teacher.students.index', 'icon' => 'M17 20h5v-2a4 4 0 0 0-4-4h-1m-4 6h1a4 4 0 0 0 4-4v-1m-6 5v-6m0 0a4 4 0 1 0-8 0v6m8-6H9m0 0a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z'],
            ['label' => 'Attendance', 'route' => 'teacher.attendance.index', 'icon' => 'M6.75 3v3.75m10.5-3.75v3.75M6 11.25h12M5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V8.25A2.25 2.25 0 0 0 18.75 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21Z'],
            ['label' => 'Marks', 'route' => 'teacher.marks.index', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Quizzes', 'route' => 'teacher.quizzes.index', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
            ['label' => 'Reports', 'route' => 'teacher.reports', 'icon' => 'M12 6v12m6-6H6m12-8H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Z'],
        ],
        default => [
            ['label' => 'Dashboard', 'route' => 'student.dashboard', 'icon' => 'M3 13h8V3H3v10Zm10 8h8V3h-8v18ZM3 21h8v-6H3v6Zm10 0h8v-10h-8v10Z'],
            ['label' => 'My Subjects', 'route' => 'student.subjects', 'icon' => 'M12 6.75v10.5m5.25-5.25H6.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
            ['label' => 'Attendance', 'route' => 'student.attendance', 'icon' => 'M6.75 3v3.75m10.5-3.75v3.75M6 11.25h12M5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V8.25A2.25 2.25 0 0 0 18.75 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21Z'],
            ['label' => 'Marks & Performance', 'route' => 'student.performance', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Weak Subjects', 'route' => 'student.weak-subjects', 'icon' => 'M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z'],
            ['label' => 'Recommendations', 'route' => 'student.recommendations', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
            ['label' => 'Remedial Plans', 'route' => 'remedial-supports.index', 'icon' => 'M6.75 3.75h10.5A2.25 2.25 0 0 1 19.5 6v12a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 18V6A2.25 2.25 0 0 1 6.75 3.75Zm1.5 5.25h7.5m-7.5 4.5h7.5m-7.5 4.5h4.5'],
            ['label' => 'Study Resources', 'route' => 'student.resources', 'icon' => 'M12 6.75v10.5m5.25-5.25H6.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
            ['label' => 'Progress Tracker', 'route' => 'student.progress', 'icon' => 'M3 13h8V3H3v10Zm10 8h8V3h-8v18ZM3 21h8v-6H3v6Zm10 0h8v-10h-8v10Z'],
            ['label' => 'Assignments', 'route' => 'student.assignments', 'icon' => 'M6.75 3.75h10.5A2.25 2.25 0 0 1 19.5 6v12a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 18V6A2.25 2.25 0 0 1 6.75 3.75Zm1.5 5.25h7.5m-7.5 4.5h7.5m-7.5 4.5h4.5'],
            ['label' => 'Quizzes', 'route' => 'student.quizzes', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
            ['label' => 'Profile', 'route' => 'profile.edit', 'icon' => 'M17 20h5v-2a4 4 0 0 0-4-4h-1m-4 6h1a4 4 0 0 0 4-4v-1m-6 5v-6m0 0a4 4 0 1 0-8 0v6m8-6H9m0 0a4 4 0 1 1 0-8 4 4 0 0 1 0 8Z'],
            ['label' => 'Settings', 'route' => 'profile.edit', 'icon' => 'M12 6.75v10.5m5.25-5.25H6.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
        ],
    };
@endphp

<!-- Sticky Glass Header -->
<header 
    x-data="{ isScrolled: false }" 
    x-init="window.addEventListener('scroll', () => { isScrolled = window.scrollY > 10 })"
    class="fixed top-0 right-0 left-0 z-40 border-b transition-all duration-300 lg:left-[280px]"
    :class="isScrolled ? 'border-white/10 bg-slate-950/80 backdrop-blur-xl py-3 shadow-lg shadow-slate-950/20' : 'border-transparent bg-transparent py-4'"
>
    <div class="flex items-center justify-between gap-4 px-4 sm:px-6">
        <!-- Left: Logo & Breadcrumbs -->
        <div class="flex items-center gap-3">
            <button 
                type="button" 
                class="inline-flex h-10 w-10 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-slate-300 transition hover:border-sky-400/20 hover:bg-white/10 lg:hidden focus:outline-none" 
                @click="mobileMenuOpen = !mobileMenuOpen" 
                aria-label="Toggle navigation"
            >
                <svg x-show="!mobileMenuOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg x-show="mobileMenuOpen" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <!-- Logo -->
            <a href="/" class="flex items-center gap-2 mr-2">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-tr from-sky-500 to-indigo-600 shadow-md shadow-sky-500/20">
                    <svg class="h-4.5 w-4.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                    </svg>
                </div>
                <span class="font-outfit font-black tracking-wider uppercase text-white text-sm hidden sm:inline">Uplift</span>
            </a>

            <!-- Breadcrumb component -->
            <div class="hidden md:block">
                @include('components.breadcrumb', ['items' => $breadcrumbs ?? [['label' => ucfirst($user?->role ?? 'Guest') . ' Panel', 'url' => '#']]])
            </div>
        </div>

        <!-- Right: Notifications & Profile -->
        <div class="flex items-center gap-3 sm:gap-4">
            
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
                                        <!-- Icon color-coded -->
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

                                        <!-- Unread indicator dot -->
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

            <!-- Divider -->
            <div class="h-6 w-px bg-white/10"></div>

            <!-- Profile Dropdown (Alpine.js) -->
            <div x-data="{ open: false }" class="relative" @click.away="open = false">
                <button @click="open = !open" class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-2.5 py-2 transition duration-200 hover:border-sky-400/20 hover:bg-white/10 focus:outline-none">
                    @if($user?->avatar_path)
                        <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}" class="h-8 w-8 rounded-full border border-sky-400/50 object-cover shadow-lg shadow-sky-500/10">
                    @else
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-sky-500 via-cyan-500 to-blue-600 text-[11px] font-bold text-white shadow-lg shadow-sky-500/20">
                            {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
                        </div>
                    @endif
                    <span class="hidden text-sm font-semibold text-slate-200 sm:inline-block">{{ $user?->name }}</span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <!-- Dropdown Menu -->
                <div 
                    x-show="open"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="absolute right-0 mt-3 w-60 overflow-hidden rounded-2xl border border-white/10 bg-slate-950/95 shadow-2xl shadow-slate-950/60 z-50 backdrop-blur-xl"
                    style="display: none;"
                >
                    <!-- User Details -->
                    <div class="border-b border-white/10 p-4">
                        <p class="text-sm font-semibold text-white truncate">{{ $user?->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ $user?->email }}</p>
                        <div class="mt-2">
                            @if($user?->isAdmin())
                                <span class="inline-flex items-center rounded-full border border-rose-500/20 bg-rose-500/10 px-2.5 py-0.5 text-[10px] font-semibold text-rose-300">Administrator</span>
                            @elseif($user?->isTeacher())
                                <span class="inline-flex items-center rounded-full border border-sky-500/20 bg-sky-500/10 px-2.5 py-0.5 text-[10px] font-semibold text-sky-300">Teacher</span>
                            @else
                                <span class="inline-flex items-center rounded-full border border-emerald-500/20 bg-emerald-500/10 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-300">Student</span>
                            @endif
                        </div>
                    </div>

                    <!-- Items -->
                    <div class="p-2 space-y-1">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-slate-300 transition duration-155 hover:bg-white/10 hover:text-white">
                            <svg class="w-4.5 h-4.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span>My Profile</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-slate-300 transition duration-155 hover:bg-white/10 hover:text-white">
                            <svg class="w-4.5 h-4.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            </svg>
                            <span>Settings</span>
                        </a>

                        <!-- Switch Role Submenu / Links -->
                        <div class="border-t border-white/5 my-1"></div>
                        <div class="px-3 py-1.5 text-[9px] font-bold text-slate-500 uppercase tracking-widest">Switch Role</div>
                        @if($user?->isAdmin())
                            <a href="{{ route('teacher.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2 text-xs text-sky-400 transition hover:bg-sky-500/10">
                                <span>Teacher View</span>
                            </a>
                            <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2 text-xs text-emerald-400 transition hover:bg-emerald-500/10">
                                <span>Student View</span>
                            </a>
                        @elseif($user?->isTeacher())
                            <a href="{{ route('student.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2 text-xs text-emerald-400 transition hover:bg-emerald-500/10">
                                <span>Student View</span>
                            </a>
                        @elseif($user?->isStudent())
                            <a href="{{ route('teacher.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2 text-xs text-sky-400 transition hover:bg-sky-500/10">
                                <span>Teacher View</span>
                            </a>
                        @endif
                    </div>

                    <!-- Sign Out -->
                    <div class="border-t border-white/10 p-2 bg-slate-900/50">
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
                            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-rose-400 transition duration-155 hover:bg-rose-500/10 hover:text-rose-300">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                <span>Sign Out</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</header>

<!-- Sidebar Navigation -->
<div class="fixed inset-0 z-40 bg-slate-950/80 backdrop-blur-sm transition-opacity lg:hidden" x-show="mobileMenuOpen" x-transition.opacity @click="mobileMenuOpen = false" style="display: none;"></div>

<aside class="fixed left-0 top-0 bottom-0 z-45 w-[280px] overflow-y-auto border-r border-slate-800/80 bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 p-4 pt-6 shadow-2xl transition-transform duration-300 lg:block" :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
    <div class="mb-6 flex items-center justify-between lg:hidden">
        <div class="text-xs font-semibold uppercase tracking-[0.24em] text-sky-300">Navigation</div>
        <button type="button" class="rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs text-slate-300" @click="mobileMenuOpen = false">Close</button>
    </div>
    <div class="mb-8 rounded-3xl border border-white/10 bg-white/5 p-4 shadow-lg shadow-slate-950/30">
        <div class="flex items-center gap-3">
            @if($user?->avatar_path)
                <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}" class="h-12 w-12 rounded-2xl border border-sky-400/30 object-cover">
            @else
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 via-cyan-500 to-blue-600 text-base font-black text-white shadow-lg shadow-sky-500/20">
                    {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
                </div>
            @endif
            <div class="min-w-0">
                <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-sky-300">{{ ucfirst($user?->role ?? 'guest') }} panel</p>
                <p class="truncate text-lg font-bold text-white">{{ $user?->name }}</p>
                <p class="truncate text-xs text-slate-400">{{ $user?->email }}</p>
            </div>
        </div>
    </div>
    <nav class="space-y-2">
        @foreach ($navigation as $item)
            @php
                $url = Route::has($item['route']) ? route($item['route']) : '#';
                $active = request()->routeIs($item['route'].'*');
            @endphp
            <a href="{{ $url }}" class="group flex items-center gap-3 rounded-2xl border px-3 py-3 transition duration-200 {{ $active ? 'border-sky-400/20 bg-sky-400/10 text-white shadow-lg shadow-sky-500/10' : 'border-transparent text-slate-300 hover:border-white/10 hover:bg-white/10 hover:text-white' }}" @click="mobileMenuOpen = false">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl {{ $active ? 'bg-sky-400/15 text-sky-300' : 'bg-white/5 text-slate-400 group-hover:text-sky-300' }}">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $item['icon'] }}"></path></svg>
                </span>
                <span class="flex-1 text-sm font-semibold">{{ $item['label'] }}</span>
                @if ($item['label'] === 'Approvals' && $pendingApprovalsCount > 0)
                    <span class="inline-flex items-center justify-center h-5 w-5 text-[9px] font-black text-white bg-amber-500 rounded-full shadow-md shadow-amber-500/20">
                        {{ $pendingApprovalsCount }}
                    </span>
                @endif
            </a>
        @endforeach
    </nav>
</aside>