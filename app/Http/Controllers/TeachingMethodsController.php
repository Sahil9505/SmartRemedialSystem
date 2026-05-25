<?php

namespace App\Http\Controllers;

use App\Services\InnovativeTeachingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TeachingMethodsController extends Controller
{
    public function studentIndex(InnovativeTeachingService $service): View
    {
        $student = Auth::guard('student')->user();
        abort_unless($student, 403);

        $recommendations = $service->getForStudent($student);

        return view('student.teaching-methods', [
            'student' => $student,
            'recommendations' => $recommendations,
        ]);
    }
}
