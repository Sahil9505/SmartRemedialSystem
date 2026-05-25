<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subject;
use App\Models\AttendanceRecord;
use App\Models\AssignmentSubmission;
use App\Models\ActivityLog;
use App\Models\CapacityBuildingPlan;
use App\Models\Intervention;
use App\Models\RiskPrediction;
use App\Models\PerformanceRecord;
use App\Services\SlowLearnerService;
use App\Services\LearningStyleService;
use App\Services\CapacityBuildingService;
use App\Services\InterventionService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(SlowLearnerService $slowLearnerService, LearningStyleService $learningStyleService, CapacityBuildingService $capacityBuildingService, InterventionService $interventionService): View
    {
        $teacher = auth()->user();
        $subjectIds = Subject::where('teacher_id', $teacher->id)->pluck('id');
        $myStudentIds = PerformanceRecord::whereIn('subject_id', $subjectIds)->distinct()->pluck('student_id');

        // 1. My Students count (students with records in teacher's subjects, fallback to all students)
        $myStudentsCount = $myStudentIds->isNotEmpty()
            ? User::where('role', User::ROLE_STUDENT)->whereIn('id', $myStudentIds)->count()
            : User::where('role', User::ROLE_STUDENT)->count();

        // 2. Slow Learners (top 5 and count)
        $allStudents = User::where('role', User::ROLE_STUDENT)->with('performanceRecords.subject')->get();
        $studentSummaries = $allStudents->map(fn($student) => $slowLearnerService->summarizeStudent($student));

        $mySummaries = $myStudentIds->isNotEmpty()
            ? $studentSummaries->filter(fn($s) => in_array($s['student_id'], $myStudentIds->toArray()))
            : $studentSummaries;

        $slowLearners = $mySummaries->sortBy('score')->take(5)->values()->map(function($s) {
            $studentUser = User::find($s['student_id']);
            $s['class_name'] = $studentUser?->class_name ?? 'N/A';
            $s['section'] = $studentUser?->section ?? 'N/A';
            return $s;
        })->map(function (array $learner) use ($learningStyleService) {
            $studentUser = User::find($learner['student_id']);

            if ($studentUser) {
                $learningProfile = $learningStyleService->profileFor($studentUser);
                $learner['learning_style'] = $learningProfile['learning_style'];
                $learner['learning_confidence'] = $learningProfile['confidence'];
                $learner['learning_method'] = $learningProfile['recommended_method'];
            }

            return $learner;
        })->all();
        $slowLearnerCount = $mySummaries->filter(fn($s) => $s['status'] === 'Slow Learner')->count();

        // 3. Pending Assignments to Review count
        $pendingAssignments = 0;
        if ($subjectIds->isNotEmpty()) {
            $pendingAssignments = AssignmentSubmission::where('status', 'submitted')
                ->whereHas('assignment', function ($query) use ($subjectIds) {
                    $query->whereIn('subject_id', $subjectIds);
                })->count();
        }

        // 4. Attendance Recorded Today (yes/no)
        $todayAttendanceDone = AttendanceRecord::where('recorded_by', $teacher->id)
            ->where(function ($query) {
                $query->whereDate('created_at', now()->toDateString())
                      ->orWhere('recorded_at', now()->toDateString());
            })
            ->exists();

        // 5. Subject Overviews
        $subjects = Subject::where('teacher_id', $teacher->id)->get();
        $subjectOverviews = [];
        foreach ($subjects as $subject) {
            $subStudentCount = PerformanceRecord::where('subject_id', $subject->id)
                ->distinct('student_id')
                ->count('student_id');

            $averagePerformance = PerformanceRecord::where('subject_id', $subject->id)
                ->selectRaw('AVG(CASE WHEN max_score > 0 THEN (score / max_score) * 100 ELSE 0 END) as average_percentage')
                ->value('average_percentage') ?? 0;

            $subjectOverviews[] = [
                'name' => $subject->name,
                'code' => $subject->code,
                'student_count' => $subStudentCount,
                'average_performance' => round($averagePerformance, 1),
            ];
        }

        // 6. Recent Activity from ActivityLog
        $recentActivity = ActivityLog::where('actor_id', $teacher->id)
            ->latest()
            ->take(5)
            ->get();

        // Add teaching recommendation confidence where available
        $slowLearners = collect($slowLearners)->map(function ($learner) {
            $student = \App\Models\User::find($learner['student_id']);
            if ($student) {
                $rec = \App\Models\TeachingRecommendation::where('student_id', $student->id)->orderByDesc('confidence_score')->first();
                $learner['teaching_confidence'] = $rec?->confidence_score ?? null;
                $learner['teaching_method'] = $rec?->method ?? null;
            }
            return $learner;
        })->all();

        // Students at risk for quick view
        $studentsAtRisk = app(\App\Services\RiskPredictionService::class)->studentsAtRisk(8);
        // Latest weak topics from diagnostics
        $weakTopics = app(\App\Services\DiagnosticQuizService::class)->latestWeakTopics(6);

        $myStudentIdsArray = $myStudentIds->isNotEmpty() ? $myStudentIds->all() : User::where('role', User::ROLE_STUDENT)->pluck('id')->all();
        $criticalCases = RiskPrediction::with('student')
            ->whereIn('student_id', $myStudentIdsArray)
            ->where('risk_score', '>=', 75)
            ->orderByDesc('risk_score')
            ->take(6)
            ->get();

        $capacityPlans = CapacityBuildingPlan::with('student')
            ->whereIn('student_id', $myStudentIdsArray)
            ->orderByDesc('updated_at')
            ->take(6)
            ->get();

        $interventions = Intervention::with('student')
            ->whereIn('student_id', $myStudentIdsArray)
            ->orderByDesc('date')
            ->take(8)
            ->get();

        $interventionAnalytics = [
            'planned' => $interventions->where('status', 'planned')->count(),
            'in_progress' => $interventions->where('status', 'in_progress')->count(),
            'completed' => $interventions->where('status', 'completed')->count(),
            'avg_improvement' => round((float) ($interventions->avg('improvement_score') ?? 0), 1),
        ];

        $capacityAnalytics = [
            'active' => $capacityPlans->where('status', 'active')->count(),
            'completed' => $capacityPlans->where('status', 'completed')->count(),
            'avg_progress' => round((float) ($capacityPlans->avg('progress') ?? 0), 1),
        ];

        $riskBuckets = [
            'Critical' => $studentsAtRisk->where('risk_level', 'CRITICAL')->count(),
            'High' => $studentsAtRisk->where('risk_level', 'HIGH')->count(),
            'Medium' => $studentsAtRisk->where('risk_level', 'MEDIUM')->count(),
            'Low' => $studentsAtRisk->where('risk_level', 'LOW')->count(),
        ];

        return view('teacher.dashboard', [
            'myStudentsCount' => $myStudentsCount,
            'slowLearnerCount' => $slowLearnerCount,
            'slowLearners' => $slowLearners,
            'studentsAtRisk' => $studentsAtRisk,
            'weakTopics' => $weakTopics,
            'criticalCases' => $criticalCases,
            'capacityPlans' => $capacityPlans,
            'capacityAnalytics' => $capacityAnalytics,
            'interventions' => $interventions,
            'interventionAnalytics' => $interventionAnalytics,
            'riskBuckets' => $riskBuckets,
            'pendingAssignments' => $pendingAssignments,
            'todayAttendanceDone' => $todayAttendanceDone,
            'subjectOverviews' => $subjectOverviews,
            'recentActivity' => $recentActivity,
        ]);
    }
}
