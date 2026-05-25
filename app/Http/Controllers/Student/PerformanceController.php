<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\PerformanceRecord;
use App\Services\StudentInsightsService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PerformanceController extends Controller
{
    public function index(StudentInsightsService $insights): View
    {
        $user = Auth::guard('student')->user();

        abort_unless($user, 403);

        $profiles = $insights->subjectProfiles($user);
        $trackedProfiles = $profiles->filter(fn (array $profile) => $profile['has_data'] ?? true);

        $marksAvg = round((float) ($trackedProfiles->avg('marks') ?? 0), 1);
        $attendanceAvg = round((float) ($trackedProfiles->avg('attendance') ?? 0), 1);
        $assignmentsAvg = round((float) ($trackedProfiles->avg('assignments') ?? 0), 1);
        $quizzesAvg = round((float) ($trackedProfiles->avg('quizzes') ?? 0), 1);
        $internalAvg = round(($assignmentsAvg + $quizzesAvg) / 2, 1);
        $performanceScore = round(($marksAvg * 0.45) + ($attendanceAvg * 0.25) + ($assignmentsAvg * 0.15) + ($quizzesAvg * 0.15), 1);

        $monthlyData = PerformanceRecord::where('student_id', $user->id)
            ->selectRaw('DATE_FORMAT(recorded_at, \'%Y-%m\') as month, AVG((score / max_score) * 100) as avg')
            ->groupBy(DB::raw('DATE_FORMAT(recorded_at, \'%Y-%m\')'))
            ->orderBy('month')
            ->get();

        $monthlyLabels = $monthlyData->pluck('month')->map(fn ($d) => date('M', strtotime($d)))->toArray();
        $monthlyValues = $monthlyData->pluck('avg')->map(fn ($v) => round($v, 1))->toArray();

        $subjectPerformance = $profiles->map(fn (array $subject) => [
            'name' => $subject['subject_name'],
            'marks' => $subject['marks'],
            'internal' => round(($subject['assignments'] + $subject['quizzes']) / 2, 1),
            'quiz' => $subject['quizzes'],
            'attendance' => $subject['attendance'],
            'assignments' => $subject['assignments'],
            'average' => $subject['average'],
            'has_data' => $subject['has_data'] ?? true,
        ])->values()->toArray();

        $trackedSubjectPerformance = array_values(array_filter($subjectPerformance, fn (array $subject) => $subject['has_data']));
        $comparisonLabels = array_column($trackedSubjectPerformance, 'name');
        $comparisonValues = array_column($trackedSubjectPerformance, 'average');

        return view('student.performance', [
            'marksAverage' => round($marksAvg, 1),
            'attendancePercentage' => round($attendanceAvg, 1),
            'assignmentsAverage' => round($assignmentsAvg, 1),
            'quizzesAverage' => round($quizzesAvg, 1),
            'internalAverage' => round($internalAvg, 1),
            'performanceScore' => round($performanceScore, 1),
            'monthlyLabels' => $monthlyLabels,
            'monthlyValues' => $monthlyValues,
            'subjectPerformance' => $subjectPerformance,
            'comparisonLabels' => $comparisonLabels,
            'comparisonValues' => $comparisonValues,
        ]);
    }
}
