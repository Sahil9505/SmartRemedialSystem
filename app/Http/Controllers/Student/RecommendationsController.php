<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AIRecommendation;
use App\Services\AIRecommendationService;
use App\Services\StudentInsightsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RecommendationsController extends Controller
{
    public function index(
        AIRecommendationService $aiService,
        StudentInsightsService  $insights,
    ): View {
        $student = Auth::guard('student')->user();
        abort_unless($student, 403);

        $dashboard = $insights->buildDashboard($student);

        // Pull AI-generated cards. Falls back gracefully if the API is down.
        $recommendations = $aiService->recommendationsFor($student);

        return view('student.recommendations', [
            'riskLevel'             => $dashboard['riskLevel'],
            'priorityCount'         => $dashboard['weakSubjectsCount'],
            'improvementPotential'  => max(0, 100 - (int) round($dashboard['overallPerformance'])),
            'recommendations'       => $recommendations,
            'isAiGenerated'         => true, // flag used in the Blade view
        ]);
    }

    /**
     * Force-refresh AI recommendations (teacher or student can trigger this).
     */
    public function refresh(AIRecommendationService $aiService): RedirectResponse
    {
        $student = Auth::guard('student')->user();
        abort_unless($student, 403);

        $aiService->refreshFor($student);

        return back()->with('status', 'Recommendations refreshed with latest data.');
    }

    public function resolve(Request $request, AIRecommendation $recommendation): RedirectResponse
    {
        $student = $request->user('student');
        abort_unless($student && $recommendation->student_id === $student->id, 403);

        $recommendation->markAsResolved();

        return back()->with('status', 'Recommendation marked as resolved.');
    }
}
