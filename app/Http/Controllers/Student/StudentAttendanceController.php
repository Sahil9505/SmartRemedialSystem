<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\AttendanceAnalysisService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentAttendanceController extends Controller
{
    public function index(AttendanceAnalysisService $attendanceAnalysisService): View
    {
        $user = Auth::guard('student')->user();

        abort_unless($user, 403);
        $analytics = $attendanceAnalysisService->buildStudentAttendanceAnalytics($user->id);

        return view('student.attendance', [
            'overallAttendance' => $analytics['overallAttendance'],
            'presentClasses' => $analytics['presentClasses'],
            'absentClasses' => $analytics['absentClasses'],
            'attendanceTrend' => $analytics['attendanceStatus'],
            'monthlyLabels' => $analytics['monthlyLabels'],
            'monthlyAttendance' => $analytics['monthlyValues'],
            'subjectAttendance' => $analytics['subjectAttendance'],
            'attendanceSummary' => $analytics,
        ]);
    }
}
