<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CapacityBuildingPlan;
use App\Models\Intervention;
use App\Models\RiskPrediction;
use App\Models\User;
use App\Models\Teacher;
use App\Models\ActivityLog;
use App\Services\AttendanceAnalysisService;
use App\Services\LearnerAnalyticsService;
use App\Services\SlowLearnerService;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(LearnerAnalyticsService $analytics, SlowLearnerService $slowLearnerService, AttendanceAnalysisService $attendanceAnalysisService): View
    {
        // 1. Metric calculations
        $totalStudents = User::where('role', User::ROLE_STUDENT)->count();
        $studentsLastMonth = User::where('role', User::ROLE_STUDENT)->where('created_at', '<', now()->subMonth())->count();
        $studentTrend = $studentsLastMonth > 0 ? round((($totalStudents - $studentsLastMonth) / $studentsLastMonth) * 100, 1) : 0;

        $totalTeachers = User::where('role', User::ROLE_TEACHER)->count();
        $teachersLastMonth = User::where('role', User::ROLE_TEACHER)->where('created_at', '<', now()->subMonth())->count();
        $teacherTrend = $teachersLastMonth > 0 ? round((($totalTeachers - $teachersLastMonth) / $teachersLastMonth) * 100, 1) : 0;

        $pendingApprovalsCount = User::where('status', 'pending')->count();

        // 2. Slow Learner details
        $slowLearnerDashboard = $slowLearnerService->buildDashboard();
        $slowLearnerCount = $slowLearnerDashboard['slowLearnerCount'];

        // 3. Mini approval queue (limit 5)
        $pendingApprovals = User::where('status', 'pending')
            ->whereIn('role', [User::ROLE_STUDENT, User::ROLE_TEACHER])
            ->latest()
            ->take(5)
            ->get();

        // 4. Class Risks & Top At-Risk Students
        $allStudents = User::where('role', User::ROLE_STUDENT)->with('performanceRecords')->get();
        $studentSummaries = $allStudents->map(fn($student) => $slowLearnerService->summarizeStudent($student));
        
        $classRisks = [];
        $groupedByClass = $allStudents->groupBy('class_name');
        foreach ($groupedByClass as $className => $classStudents) {
            $className = $className ?: 'General';
            $classStudentIds = $classStudents->pluck('id')->toArray();
            $classSummaries = $studentSummaries->filter(fn($s) => in_array($s['student_id'], $classStudentIds));
            $totalInClass = $classSummaries->count();
            $atRiskInClass = $classSummaries->filter(fn($s) => $s['status'] === 'Slow Learner')->count();
            
            $classRisks[] = [
                'class_name' => $className,
                'total' => $totalInClass,
                'at_risk' => $atRiskInClass,
                'percentage' => $totalInClass > 0 ? round(($atRiskInClass / $totalInClass) * 100, 1) : 0,
            ];
        }
        usort($classRisks, fn($a, $b) => $b['percentage'] <=> $a['percentage']);

        $topAtRiskStudents = collect($studentSummaries)
            ->sortBy('score')
            ->take(5)
            ->values()
            ->all();

        $slowLearnerDistribution = [
            'Slow Learner' => collect($studentSummaries)->where('status', 'Slow Learner')->count(),
            'Average' => collect($studentSummaries)->where('status', 'Average')->count(),
            'Good' => collect($studentSummaries)->where('status', 'Good')->count(),
        ];

        $departmentAnalytics = Teacher::with('subjects')->get()->map(function (Teacher $teacher) use ($allStudents, $studentSummaries) {
            $subjectIds = $teacher->subjects->pluck('id');
            $teacherStudentIds = $allStudents->filter(fn (User $student) => $student->performanceRecords->whereIn('subject_id', $subjectIds)->isNotEmpty())->pluck('id');
            $teacherSummaries = $studentSummaries->filter(fn (array $summary) => in_array($summary['student_id'], $teacherStudentIds->toArray()));

            return [
                'department' => $teacher->department ?? 'General',
                'teacher_count' => 1,
                'subject_count' => $teacher->subjects->count(),
                'student_count' => $teacherStudentIds->count(),
                'slow_learner_count' => $teacherSummaries->where('status', 'Slow Learner')->count(),
                'avg_score' => round((float) ($teacherSummaries->avg('score') ?? 0), 1),
            ];
        })->groupBy('department')->map(function ($items, string $department) {
            return [
                'department' => $department,
                'teacher_count' => $items->sum('teacher_count'),
                'subject_count' => $items->sum('subject_count'),
                'student_count' => $items->sum('student_count'),
                'slow_learner_count' => $items->sum('slow_learner_count'),
                'avg_score' => round((float) $items->avg('avg_score'), 1),
            ];
        })->values();

        $performanceHeatmap = collect($allStudents->groupBy('class_name'))->map(function ($classStudents, $className) use ($studentSummaries) {
            $className = $className ?: 'General';
            $ids = $classStudents->pluck('id')->toArray();
            $summarySet = $studentSummaries->filter(fn (array $summary) => in_array($summary['student_id'], $ids));

            return [
                'class_name' => $className,
                'critical' => $summarySet->filter(fn (array $summary) => $summary['score'] < 40)->count(),
                'needs_attention' => $summarySet->filter(fn (array $summary) => $summary['score'] >= 40 && $summary['score'] < 60)->count(),
                'steady' => $summarySet->filter(fn (array $summary) => $summary['score'] >= 60 && $summary['score'] < 80)->count(),
                'strong' => $summarySet->filter(fn (array $summary) => $summary['score'] >= 80)->count(),
            ];
        })->sortByDesc('critical')->values();

        $capacityPlans = CapacityBuildingPlan::with('student')
            ->whereIn('student_id', $allStudents->pluck('id'))
            ->latest()
            ->take(6)
            ->get();

        $interventionAnalytics = [
            'total' => Intervention::count(),
            'planned' => Intervention::where('status', 'planned')->count(),
            'in_progress' => Intervention::where('status', 'in_progress')->count(),
            'completed' => Intervention::where('status', 'completed')->count(),
            'avg_improvement' => round((float) (Intervention::avg('improvement_score') ?? 0), 1),
        ];

        $criticalCases = RiskPrediction::with('student')
            ->orderByDesc('risk_score')
            ->take(8)
            ->get();

        // 5. Activity Log (limit 10)
        $activityLogs = ActivityLog::with('actor')->latest()->take(10)->get();

        // 6. Platform Health check
        $dbDriver = DB::connection()->getDriverName();
        $mailConfigured = config('mail.default') !== 'log' && !empty(config('mail.mailers.smtp.host'));
        $queueRunning = config('queue.default') !== 'sync';
        $aiKeySet = !empty(config('services.anthropic.key'));

        return view('admin.dashboard', [
            'totalStudents' => $totalStudents,
            'studentTrend' => $studentTrend,
            'totalTeachers' => $totalTeachers,
            'teacherTrend' => $teacherTrend,
            'pendingApprovalsCount' => $pendingApprovalsCount,
            'slowLearnerCount' => $slowLearnerCount,
            'pendingApprovals' => $pendingApprovals,
            'classRisks' => $classRisks,
            'topAtRiskStudents' => $topAtRiskStudents,
            'slowLearnerDistribution' => $slowLearnerDistribution,
            'departmentAnalytics' => $departmentAnalytics,
            'performanceHeatmap' => $performanceHeatmap,
            'capacityPlans' => $capacityPlans,
            'interventionAnalytics' => $interventionAnalytics,
            'criticalCases' => $criticalCases,
            'activityLogs' => $activityLogs,
            'dbDriver' => $dbDriver,
            'mailConfigured' => $mailConfigured,
            'queueRunning' => $queueRunning,
            'aiKeySet' => $aiKeySet,
        ]);
    }
}
