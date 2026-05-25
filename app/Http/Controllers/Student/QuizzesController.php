<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\PerformanceRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuizzesController extends Controller
{
    public function index(): View
    {
        $user = Auth::guard('student')->user();

        abort_unless($user, 403);

        $quizzes = PerformanceRecord::where('student_id', $user->id)
            ->where('category', PerformanceRecord::CATEGORY_QUIZ)
            ->with('subject')
            ->orderBy('recorded_at', 'desc')
            ->get()
            ->map(fn ($q) => [
                'subject_name' => $q->subject?->name ?? 'General',
                'title' => $q->notes ?? 'Quiz',
                'score' => round($q->score, 1),
                'max_score' => round($q->max_score, 1),
                'percentage' => round($q->percentage, 1),
                'recorded_at' => optional($q->recorded_at)->format('M d, Y'),
            ])
            ->toArray();

        $totalQuizzes = count($quizzes);
        $averageScore = $totalQuizzes > 0 ? array_sum(array_column($quizzes, 'percentage')) / $totalQuizzes : 0;
        $highestScore = $totalQuizzes > 0 ? max(array_column($quizzes, 'percentage')) : 0;
        $lowestScore = $totalQuizzes > 0 ? min(array_column($quizzes, 'percentage')) : 0;

        return view('student.quizzes', [
            'quizzes' => $quizzes,
            'totalQuizzes' => $totalQuizzes,
            'averageQuizScore' => round($averageScore, 1),
            'highestScore' => round($highestScore, 1),
            'lowestScore' => round($lowestScore, 1),
        ]);
    }
}
