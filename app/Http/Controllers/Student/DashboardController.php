<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\AttendanceAnalysisService;
use App\Services\LearnerAnalyticsService;
use App\Services\LearningStyleService;
use App\Services\StudentRewardService;
use App\Services\StudentInsightsService;
use App\Services\MarksAnalysisService;
use App\Services\SlowLearnerService;
use App\Models\AIRecommendation;
use App\Models\ActivityLog;
use App\Models\PerformanceRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(StudentInsightsService $insights, SlowLearnerService $slowLearnerService, LearningStyleService $learningStyleService, \App\Services\CapacityBuildingService $capacityService, \App\Services\InnovativeTeachingService $innovativeService, StudentRewardService $studentRewardService, AttendanceAnalysisService $attendanceAnalysisService): View
    {
        $student = Auth::guard('student')->user();

        abort_unless($student, 403);

        // 1. Time-based Greeting
        $hour = now()->hour;
        $greeting = ($hour < 12) ? 'Good morning' : (($hour < 17) ? 'Good afternoon' : 'Good evening');

        // 2. Daily Activity Streak
        $dates = ActivityLog::where('actor_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn($log) => $log->created_at->toDateString())
            ->unique()
            ->values()
            ->map(fn($d) => Carbon::parse($d));

        $streak = 0;
        if ($dates->isNotEmpty()) {
            $today = Carbon::today();
            $yesterday = Carbon::yesterday();
            
            $firstDate = $dates->first();
            if ($firstDate->equalTo($today) || $firstDate->equalTo($yesterday)) {
                $streak = 1;
                $currentDate = $firstDate;
                
                foreach ($dates->slice(1) as $date) {
                    $diff = $currentDate->diffInDays($date);
                    if (abs((int) $diff) === 1) {
                        $streak++;
                        $currentDate = $date;
                    } elseif (abs((int) $diff) > 1) {
                        break;
                    }
                }
            }
        }

        // 3. Top AI Recommendation
        $topRecommendation = AIRecommendation::where('student_id', $student->id)
            ->where('status', 'active')
            ->orderByDesc('priority_score')
            ->with('relatedSubject')
            ->first();

        // 4. Performance Rings: marks%, attendance%, assignments%
        $records = PerformanceRecord::where('student_id', $student->id)->get();
        
        $marksAvg = round((float) ($records->where('category', PerformanceRecord::CATEGORY_MARKS)->avg('percentage') ?? 0), 1);
        $attendanceAvg = round((float) ($records->where('category', PerformanceRecord::CATEGORY_ATTENDANCE)->avg('percentage') ?? 0), 1);
        $assignmentsAvg = round((float) ($records->where('category', PerformanceRecord::CATEGORY_ASSIGNMENT)->avg('percentage') ?? 0), 1);

        $performanceRings = [
            'marks' => $marksAvg,
            'attendance' => $attendanceAvg,
            'assignments' => $assignmentsAvg,
        ];

        // 5. Weak Subjects (average below 60%)
        $subjectProfiles = $insights->subjectProfiles($student);
        $weakSubjects = $subjectProfiles
            ->filter(fn($profile) => ! ($profile['has_data'] ?? true) || $profile['average'] < 60)
            ->take(3)
            ->values();

        // 6. Recent Quizzes (last 3 quiz category records)
        $recentQuizzes = PerformanceRecord::where('student_id', $student->id)
            ->where('category', PerformanceRecord::CATEGORY_QUIZ)
            ->with('subject')
            ->latest('recorded_at')
            ->take(3)
            ->get();

        // 7. Progress Goal Percentage & Message
        $goalPercentage = min(100, max(0, (int) round(($marksAvg + $attendanceAvg + $assignmentsAvg) / 3)));

        // 8. Slow Learner Status
        $slowLearnerSummary = $slowLearnerService->summarizeStudent($student);
        $isSlowLearner = $slowLearnerSummary['status'] === 'Slow Learner';
        $learningProfile = $learningStyleService->profileFor($student);
        $capacityPlan = $capacityService->studentActivePlan($student);
        $teachingRecommendations = $innovativeService->getForStudent($student);
        $gamification = $studentRewardService->syncFor($student);
        $subjectAttendance = $attendanceAnalysisService->getSubjectWiseAttendance($student->id)->take(4);
        
        $latestMarks = \App\Models\Mark::where('student_id', $student->id)
            ->with('subject')
            ->get()
            ->groupBy('subject_id')
            ->map(function ($marks) {
                return $marks->sortByDesc('recorded_at')->first();
            })
            ->values();

        return view('student.dashboard', [
            'greeting' => $greeting,
            'streak' => $streak,
            'topRecommendation' => $topRecommendation,
            'performanceRings' => $performanceRings,
            'weakSubjects' => $weakSubjects,
            'recentQuizzes' => $recentQuizzes,
            'goalPercentage' => $goalPercentage,
            'isSlowLearner' => $isSlowLearner,
            'student' => $student,
            'learningProfile' => $learningProfile,
            'capacityPlan' => $capacityPlan,
            'teachingRecommendations' => $teachingRecommendations,
            'gamification' => $gamification,
            'subjectAttendance' => $subjectAttendance,
            'latestMarks' => $latestMarks,
        ]);
    }

    /**
     * Show advanced analytics dashboard with AI recommendations
     */
    public function analytics(MarksAnalysisService $marksService, AttendanceAnalysisService $attendanceAnalysisService): View
    {
        $student = Auth::guard('student')->user();

        abort_unless($student, 403);
        
        $performanceSummary = $student->performanceSummary ?? $student->performanceSummary()->create([
            'last_updated_at' => now()->toDateString(),
        ]);
        $attendanceSummary = $attendanceAnalysisService->buildStudentAttendanceAnalytics($student->id);

        $recommendations = $student->aiRecommendations()
            ->where('status', 'active')
            ->orderByDesc('priority_score')
            ->get();

        $subjectWiseMarks = $marksService->getSubjectWiseMarks($student->id);

        return view('student.dashboard-analytics', [
            'performanceSummary' => $performanceSummary,
            'recommendations' => $recommendations,
            'subjectWiseMarks' => $subjectWiseMarks,
            'attendanceSummary' => $attendanceSummary,
        ]);
    }
}
