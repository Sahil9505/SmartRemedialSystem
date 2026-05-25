@php
    $layout = match (auth()->user()?->role) {
        \App\Models\User::ROLE_ADMIN => 'layouts.admin',
        \App\Models\User::ROLE_TEACHER => 'layouts.teacher',
        \App\Models\User::ROLE_STUDENT => 'layouts.student',
        default => 'layouts.app',
    };

    if (!function_exists('getNotificationIndexType')) {
        function getNotificationIndexType($notification) {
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
@endphp

@extends($layout)

@section('page_title', 'Notifications')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <!-- Header Page Widget -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between rounded-3xl border border-white/10 bg-slate-900/60 p-6 backdrop-blur">
        <div>
            <h1 class="text-2xl font-black text-white font-outfit tracking-tight">Notification Center</h1>
            <p class="text-xs font-semibold text-slate-400 mt-1">Manage your alerts, reminders, and system updates</p>
        </div>
        <div class="flex items-center gap-3">
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.mark-all-read') }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center gap-2 rounded-2xl bg-sky-500/15 border border-sky-500/30 px-4 py-2 text-xs font-bold text-sky-400 hover:bg-sky-500/20 transition duration-150">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Filter Tabs Grid -->
    <div class="border-b border-white/10 pb-1">
        <nav class="flex flex-wrap gap-2" aria-label="Tabs">
            @php
                $tabs = [
                    'all' => 'All Alerts',
                    'unread' => 'Unread Only',
                    'slow_learner_flagged' => 'Slow Learners',
                    'remedial_task_assigned' => 'Remedial Plans',
                    'marks_entered' => 'Marks & Performance',
                    'approval_status' => 'Approvals',
                    'system_alert' => 'System Alerts',
                ];
            @endphp
            @foreach($tabs as $tabKey => $tabLabel)
                @php $isActive = $currentFilter === $tabKey; @endphp
                <a href="{{ route('notifications.index', ['filter' => $tabKey]) }}" class="rounded-xl px-3 py-2 text-xs font-bold transition duration-150 {{ $isActive ? 'bg-sky-400/10 border border-sky-400/20 text-sky-400 shadow-md shadow-sky-400/5' : 'border border-transparent text-slate-400 hover:text-white hover:bg-white/5' }}">
                    {{ $tabLabel }}
                </a>
            @endforeach
        </nav>
    </div>

    <!-- Notifications List -->
    <div class="space-y-4">
        @forelse ($notifications as $n)
            @php
                $type = getNotificationIndexType($n);
                $isUnread = is_null($n->read_at);
                $title = $n->data['title'] ?? 'Notification';
                $message = $n->data['message'] ?? '';
                $routeUrl = $n->data['route_url'] ?? '#';
            @endphp
            <article class="relative overflow-hidden rounded-3xl border transition duration-200 p-5 {{ $isUnread ? 'border-sky-500/20 bg-slate-900/40 shadow-lg shadow-sky-500/5' : 'border-white/5 bg-slate-950/20' }}">
                @if($isUnread)
                    <!-- Unread gradient glow border line -->
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-sky-500 to-indigo-600"></div>
                @endif
                <div class="flex flex-col sm:flex-row items-start gap-4 justify-between">
                    <div class="flex items-start gap-4 min-w-0">
                        <!-- Icon representation -->
                        @if($type === 'slow_learner_flagged')
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-red-500/15 text-red-400 border border-red-500/20 shadow-md shadow-red-500/5">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </span>
                        @elseif($type === 'remedial_task_assigned')
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-blue-500/15 text-blue-400 border border-blue-500/20 shadow-md shadow-blue-500/5">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </span>
                        @elseif($type === 'marks_entered')
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-emerald-500/15 text-emerald-400 border border-emerald-500/20 shadow-md shadow-emerald-500/5">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </span>
                        @elseif($type === 'approval_status')
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-teal-500/15 text-teal-400 border border-teal-500/20 shadow-md shadow-teal-500/5">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                        @else
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-amber-500/15 text-amber-400 border border-amber-500/20 shadow-md shadow-amber-500/5">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                        @endif

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ $routeUrl }}" class="text-sm font-bold text-white hover:text-sky-400 transition">{{ $title }}</a>
                                @if($isUnread)
                                    <span class="inline-flex items-center rounded-full bg-sky-500/10 px-2 py-0.5 text-[10px] font-bold text-sky-400 border border-sky-500/20">New</span>
                                @endif
                            </div>
                            <p class="mt-1.5 text-xs text-slate-300 leading-relaxed max-w-3xl">{{ $message }}</p>
                            <span class="mt-2 block text-[10px] font-medium text-slate-500 font-mono">{{ $n->created_at->diffForHumans() }} ({{ $n->created_at->format('M d, Y H:i') }})</span>
                        </div>
                    </div>

                    <!-- Card action buttons -->
                    <div class="flex items-center gap-2 self-end sm:self-center shrink-0">
                        @if($isUnread)
                            <form method="POST" action="{{ route('notifications.read', $n) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-white/5 border border-white/10 px-3 py-1.5 text-[11px] font-bold text-slate-200 hover:bg-white/10 hover:text-white transition duration-150">
                                    Mark read
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('notifications.destroy', $n) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure you want to delete this notification?')" class="inline-flex items-center justify-center rounded-xl bg-rose-500/10 border border-rose-500/20 p-1.5 text-rose-400 hover:bg-rose-500/20 transition duration-150" title="Delete">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="flex flex-col items-center justify-center text-center py-20 rounded-3xl border border-dashed border-white/10 bg-slate-950/20 p-8">
                <span class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-900 border border-white/5 text-slate-500 mb-4 shadow-inner">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </span>
                <h3 class="text-sm font-bold text-white">No notifications match this filter</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm">We couldn't find any notifications here. Try picking a different tab or check back later.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="pt-4">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
