<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LearningStyleService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LearningProfileController extends Controller
{
    public function student(LearningStyleService $learningStyleService): View
    {
        $student = Auth::guard('student')->user();

        abort_unless($student, 403);

        return $this->renderProfile(
            $student,
            $learningStyleService,
            'student',
            route('student.dashboard'),
            'Back to Dashboard'
        );
    }

    public function teacher(User $student, LearningStyleService $learningStyleService): View
    {
        $viewer = auth()->user();

        abort_unless($viewer && ($viewer->isTeacher() || $viewer->isAdmin() || $viewer->id === $student->id), 403);
        abort_if($student->role !== User::ROLE_STUDENT, 404);

        return $this->renderProfile(
            $student,
            $learningStyleService,
            'teacher',
            route('teacher.dashboard'),
            'Back to Teacher Dashboard'
        );
    }

    private function renderProfile(User $student, LearningStyleService $learningStyleService, string $viewerRole, string $backRoute, string $backLabel): View
    {
        $learningProfile = $learningStyleService->profileFor($student);

        return view('student.learning-profile', [
            'student' => $student,
            'learningProfile' => $learningProfile,
            'viewerRole' => $viewerRole,
            'backRoute' => $backRoute,
            'backLabel' => $backLabel,
            'layout' => $viewerRole === 'teacher' ? 'layouts.teacher' : 'layouts.student',
        ]);
    }
}