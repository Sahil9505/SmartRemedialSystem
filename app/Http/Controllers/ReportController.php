<?php

namespace App\Http\Controllers;

use App\Services\AttendanceAnalysisService;
use App\Services\ReportService;
use App\Services\ActivityLogService;
use App\Services\ReportHistoryService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(AttendanceAnalysisService $attendanceAnalysisService): View
    {
        $user = request()->user();
        $attendanceSummary = $user?->isStudent()
            ? $attendanceAnalysisService->buildStudentAttendanceAnalytics($user->id)
            : $attendanceAnalysisService->buildSchoolAttendanceSummary();

        return view('reports.index', [
            'attendanceSummary' => $attendanceSummary,
            'reportCards' => [
                ['label' => 'PDF', 'title' => 'Student Performance', 'description' => 'Download a clean summary of marks, attendance, assignments, and quizzes.', 'url' => route('reports.student-performance')],
                ['label' => 'PDF', 'title' => 'Slow Learner', 'description' => 'Download the list of students below the intervention threshold.', 'url' => route('reports.slow-learners')],
                ['label' => 'PDF', 'title' => 'Attendance', 'description' => 'Download attendance trends and monitoring data.', 'url' => route('reports.attendance')],
                ['label' => 'PDF', 'title' => 'Remedial Progress', 'description' => 'Download task progress, reminders, and completion tracking.', 'url' => route('reports.remedial-progress')],
            ],
        ]);
    }

    public function studentPerformance(Request $request, ReportService $reports, ReportHistoryService $history, ActivityLogService $logs)
    {
        $viewer = $request->user();

        $fileName = 'student-performance-report.pdf';

        $history->remember('Student Performance Report', 'student-performance', $fileName, 'pdf');
        $logs->record('report.student-performance.downloaded', $viewer, [], $request);

        return Pdf::loadView('reports.pdf.student-performance', $reports->studentPerformance($viewer))
            ->download($fileName);
    }

    public function slowLearners(Request $request, ReportService $reports, ReportHistoryService $history, ActivityLogService $logs)
    {
        $viewer = $request->user();

        if ($viewer?->isStudent()) {
            abort(403);
        }

        $fileName = 'slow-learner-report.pdf';

        $history->remember('Slow Learner Report', 'slow-learners', $fileName, 'pdf');
        $logs->record('report.slow-learners.downloaded', $viewer, [], $request);

        return Pdf::loadView('reports.pdf.slow-learner', $reports->slowLearnerReport())
            ->download($fileName);
    }

    public function attendance(Request $request, ReportService $reports, ReportHistoryService $history, ActivityLogService $logs)
    {
        $viewer = $request->user();

        $fileName = 'attendance-report.pdf';

        $history->remember('Attendance Report', 'attendance', $fileName, 'pdf');
        $logs->record('report.attendance.downloaded', $viewer, [], $request);

        return Pdf::loadView('reports.pdf.attendance', $reports->attendanceReport())
            ->download($fileName);
    }

    public function remedialProgress(Request $request, ReportService $reports, ReportHistoryService $history, ActivityLogService $logs)
    {
        $viewer = $request->user();

        if ($viewer?->isStudent()) {
            abort(403);
        }

        $fileName = 'remedial-progress-report.pdf';

        $history->remember('Remedial Progress Report', 'remedial-progress', $fileName, 'pdf');
        $logs->record('report.remedial-progress.downloaded', $viewer, [], $request);

        return Pdf::loadView('reports.pdf.remedial-progress', $reports->remedialProgressReport())
            ->download($fileName);
    }
}
