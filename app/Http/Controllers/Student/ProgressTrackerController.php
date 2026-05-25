<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\StudentInsightsService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProgressTrackerController extends Controller
{
    public function index(StudentInsightsService $insights): View
    {
        $student = Auth::guard('student')->user();

        abort_unless($student, 403);

        return view('student.progress-tracker', [
            'tracker' => $insights->progressTracker($student),
        ]);
    }
}