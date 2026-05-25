<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\NotificationDispatchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminApprovalController extends Controller
{
    protected ActivityLogService $logs;

    public function __construct(ActivityLogService $logs)
    {
        $this->logs = $logs;
    }

    /**
     * Display approvals queue.
     */
    public function index(Request $request): View
    {
        // Stats
        $pendingCount = User::where('status', 'pending')->count();
        $approvedTodayCount = User::where('status', 'active')
            ->whereDate('updated_at', today())
            ->count();
        $rejectedTodayCount = User::where('status', 'rejected')
            ->whereDate('updated_at', today())
            ->count();

        // Query setup
        $query = User::query()
            ->whereIn('role', [User::ROLE_STUDENT, User::ROLE_TEACHER])
            ->with(['studentProfile', 'teacherProfile']);

        // Filter tabs
        $filter = $request->string('filter', 'all')->toString();
        
        switch ($filter) {
            case 'students':
                $query->where('role', User::ROLE_STUDENT);
                break;
            case 'teachers':
                $query->where('role', User::ROLE_TEACHER);
                break;
            case 'pending':
                $query->where('status', 'pending');
                break;
            case 'approved':
                $query->where('status', 'active');
                break;
            case 'rejected':
                $query->where('status', 'rejected');
                break;
        }

        // Pagination
        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.approvals.index', [
            'users' => $users,
            'filter' => $filter,
            'pendingCount' => $pendingCount,
            'approvedTodayCount' => $approvedTodayCount,
            'rejectedTodayCount' => $rejectedTodayCount,
        ]);
    }

    /**
     * Display details of a registration application.
     */
    public function show(User $user): View
    {
        abort_if($user->isAdmin(), 403);

        $user->load(['studentProfile', 'teacherProfile']);

        return view('admin.approvals.show', [
            'user' => $user,
        ]);
    }

    /**
     * Approve user account.
     */
    public function approve(User $user, Request $request)
    {
        abort_if($user->isAdmin(), 403);

        $user->update([
            'status' => 'active',
            'is_active' => true,
            'must_change_password' => true,
        ]);

        app(NotificationDispatchService::class)->dispatchApprovalNotification($user, 'approved');

        $this->logs->record('admin.approval.approve', $user, ['email' => $user->email], $request);

        return redirect()->route('admin.approvals.index')
            ->with('success', "Account for {$user->name} has been approved and activated.");
    }

    /**
     * Reject user account.
     */
    public function reject(User $user, Request $request)
    {
        abort_if($user->isAdmin(), 403);

        $request->validate([
            'reason' => 'required|string',
        ]);

        $reason = $request->input('reason');

        $user->update([
            'status' => 'rejected',
            'is_active' => false,
        ]);

        app(NotificationDispatchService::class)->dispatchApprovalNotification($user, 'rejected', $reason);

        $this->logs->record('admin.approval.reject', $user, [
            'email' => $user->email,
            'reason' => $reason
        ], $request);

        return redirect()->route('admin.approvals.index')
            ->with('success', "Account application for {$user->name} has been rejected.");
    }

    /**
     * Request more verification info from user.
     */
    public function requestInfo(User $user, Request $request)
    {
        abort_if($user->isAdmin(), 403);

        $request->validate([
            'message' => 'required|string',
        ]);

        $message = $request->input('message');

        $user->update([
            'status' => 'info_requested',
        ]);

        app(NotificationDispatchService::class)->dispatchApprovalNotification($user, 'info_requested', $message);

        $this->logs->record('admin.approval.request_info', $user, [
            'email' => $user->email,
            'message' => $message
        ], $request);

        return redirect()->route('admin.approvals.index')
            ->with('success', "Verification details request has been sent to {$user->name}.");
    }

    /**
     * Bulk approve or reject action.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:users,id',
            'action' => 'required|in:approve,reject',
            'reason' => 'nullable|string',
        ]);

        $ids = $request->input('ids');
        $action = $request->input('action');
        $reason = $request->input('reason') ?? 'Bulk processed by administrator.';

        $users = User::whereIn('id', $ids)->get();
        $processedCount = 0;

        foreach ($users as $user) {
            if ($user->isAdmin()) {
                continue;
            }

            if ($action === 'approve') {
                $user->update([
                    'status' => 'active',
                    'is_active' => true,
                    'must_change_password' => true,
                ]);

                app(NotificationDispatchService::class)->dispatchApprovalNotification($user, 'approved');

                $this->logs->record('admin.approval.approve', $user, [
                    'email' => $user->email,
                    'bulk' => true
                ], $request);
            } else {
                $user->update([
                    'status' => 'rejected',
                    'is_active' => false,
                ]);

                app(NotificationDispatchService::class)->dispatchApprovalNotification($user, 'rejected', $reason);

                $this->logs->record('admin.approval.reject', $user, [
                    'email' => $user->email,
                    'reason' => $reason,
                    'bulk' => true
                ], $request);
            }

            $processedCount++;
        }

        return redirect()->route('admin.approvals.index')
            ->with('success', "Successfully processed {$processedCount} accounts.");
    }
}
