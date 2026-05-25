<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filter = $request->query('filter', 'all');

        $query = $user->notifications();

        if ($filter === 'unread') {
            $query->whereNull('read_at');
        } elseif ($filter === 'slow_learner_flagged') {
            $query->where(function ($q) {
                $q->where('type', 'like', '%LowAttendance%')
                  ->orWhere('type', 'like', '%PerformanceWarning%')
                  ->orWhere('data->type', 'low-attendance-alert')
                  ->orWhere('data->type', 'performance-warning')
                  ->orWhere('data->type', 'slow_learner_flagged');
            });
        } elseif ($filter === 'remedial_task_assigned') {
            $query->where(function ($q) {
                $q->where('type', 'like', '%Remedial%')
                  ->orWhere('data->type', 'remedial-task-reminder')
                  ->orWhere('data->type', 'remedial_task_assigned');
            });
        } elseif ($filter === 'marks_entered') {
            $query->where(function ($q) {
                $q->where('type', 'like', '%Marks%')
                  ->orWhere('data->type', 'marks_entered');
            });
        } elseif ($filter === 'approval_status') {
            $query->where(function ($q) {
                $q->where('type', 'like', '%Approval%')
                  ->orWhere('data->type', 'approval_status');
            });
        } elseif ($filter === 'system_alert') {
            $query->where(function ($q) {
                $q->where('type', 'not like', '%LowAttendance%')
                  ->where('type', 'not like', '%PerformanceWarning%')
                  ->where('type', 'not like', '%Remedial%')
                  ->where('type', 'not like', '%Marks%')
                  ->where('type', 'not like', '%Approval%')
                  ->where('data->type', '!=', 'low-attendance-alert')
                  ->where('data->type', '!=', 'performance-warning')
                  ->where('data->type', '!=', 'slow_learner_flagged')
                  ->where('data->type', '!=', 'remedial-task-reminder')
                  ->where('data->type', '!=', 'remedial_task_assigned')
                  ->where('data->type', '!=', 'marks_entered')
                  ->where('data->type', '!=', 'approval_status');
            });
        }

        return view('notifications.index', [
            'notifications' => $query->latest()->paginate(20)->withQueryString(),
            'unreadCount' => $user->unreadNotifications()->count(),
            'currentFilter' => $filter,
        ]);
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'All notifications marked as read.');
    }

    public function markAsRead(Request $request, string $notification): RedirectResponse
    {
        $item = $request->user()->notifications()->whereKey($notification)->firstOrFail();
        $item->markAsRead();

        return back()->with('success', 'Notification marked as read.');
    }

    public function destroy(Request $request, string $notification): RedirectResponse
    {
        $item = $request->user()->notifications()->whereKey($notification)->firstOrFail();
        $item->delete();

        return back()->with('success', 'Notification deleted successfully.');
    }
}
