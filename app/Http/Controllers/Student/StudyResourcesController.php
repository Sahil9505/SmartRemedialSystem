<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\ResourceRecommendationService;
use App\Services\StudentInsightsService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudyResourcesController extends Controller
{
    public function index(StudentInsightsService $insights, ResourceRecommendationService $resourceRecommendationService): View
    {
        $student = Auth::guard('student')->user();

        abort_unless($student, 403);

        return view('student.study-resources', [
            'resourcePacks' => $insights->studyResources($student),
            'resourceRecommendations' => $resourceRecommendationService->recommendationsFor($student),
        ]);
    }
}