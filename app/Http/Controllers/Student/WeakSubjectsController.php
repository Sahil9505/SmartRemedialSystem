<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\StudentInsightsService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WeakSubjectsController extends Controller
{
    public function index(StudentInsightsService $insights): View
    {
        $user = Auth::guard('student')->user();

        abort_unless($user, 403);

        return view('student.weak-subjects', [
            'weakSubjects' => $insights->weakSubjectDetails($user),
            'strongSubjects' => $insights->subjectProfiles($user)
                ->filter(fn (array $profile) => ($profile['has_data'] ?? true) && $profile['average'] >= 50)
                ->sortByDesc('average')
                ->values(),
        ]);
    }
}
