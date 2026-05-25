<?php

// ============================================================
// routes/web.php — SECURED AND MERGED
// Changes:
//   1. /reports/* moved inside auth:admin,teacher guard (Fix #2 security)
//   2. student.recommendations.refresh route added (Fix #1 AI refresh)
//   3. Debug route REMOVED (Fix from audit)
// ============================================================

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Admin\TeacherController as AdminTeacherController;
use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Teacher\AssignmentSubmissionController;
use App\Http\Controllers\Teacher\MarkController;
use App\Http\Controllers\Teacher\SlowLearnerController;
use App\Http\Controllers\RemedialSupportController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Student\AssignmentController as StudentAssignmentController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\LearningProfileController;
use App\Http\Controllers\CapacityBuildingController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\ExamController;
use App\Http\Controllers\Teacher\QuestionBankController;
use App\Http\Controllers\Teacher\QuizAutoGradeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\PerformanceController;
use App\Http\Controllers\Student\StudentAttendanceController;
use App\Http\Controllers\Student\QuizzesController;
use App\Http\Controllers\Student\WeakSubjectsController;
use App\Http\Controllers\Student\RecommendationsController;
use Illuminate\Support\Facades\Auth;

// ── Root redirect based on logged-in guard ───────────────────────────────────
Route::get('/', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }
    if (Auth::guard('teacher')->check()) {
        return redirect()->route('teacher.dashboard');
    }
    if (Auth::guard('student')->check()) {
        return redirect()->route('student.dashboard');
    }
    return view('welcome');
});

// ── Admin-only routes ────────────────────────────────────────────────────────
Route::middleware(['admin.guard', 'auth:admin', 'role:admin', 'first.login.setup'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/analytics', [AdminDashboardController::class, 'index'])->name('analytics');
        Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('/users', fn () => redirect()->route('students.index'))->name('users.index');
        Route::get('/settings', fn () => redirect()->route('profile.edit'))->name('settings');
        Route::resource('teachers', AdminTeacherController::class)->except(['show']);
        Route::post('teachers/{teacher}/deactivate', [AdminTeacherController::class, 'deactivate'])->name('teachers.deactivate');
        Route::post('teachers/{teacher}/reset-password', [AdminTeacherController::class, 'resetPassword'])->name('teachers.reset-password');
        Route::post('teachers/{teacher}/resend-setup-link', [AdminTeacherController::class, 'resendSetupLink'])->name('teachers.resend-setup-link');

        Route::get('/approvals', [\App\Http\Controllers\Admin\AdminApprovalController::class, 'index'])->name('approvals.index');
        Route::get('/approvals/{user}', [\App\Http\Controllers\Admin\AdminApprovalController::class, 'show'])->name('approvals.show');
        Route::post('/approvals/{user}/approve', [\App\Http\Controllers\Admin\AdminApprovalController::class, 'approve'])->name('approvals.approve');
        Route::post('/approvals/{user}/reject', [\App\Http\Controllers\Admin\AdminApprovalController::class, 'reject'])->name('approvals.reject');
        Route::post('/approvals/{user}/request-info', [\App\Http\Controllers\Admin\AdminApprovalController::class, 'requestInfo'])->name('approvals.request-info');
        Route::post('/approvals/bulk', [\App\Http\Controllers\Admin\AdminApprovalController::class, 'bulkAction'])->name('approvals.bulk');
    });

Route::middleware(['admin.guard', 'auth:admin', 'role:admin', 'first.login.setup'])->resource('students', StudentController::class);
Route::middleware(['admin.guard', 'auth:admin', 'role:admin', 'first.login.setup'])->resource('subjects', SubjectController::class)->except(['show']);

// ── Authenticated area (any valid guard) ─────────────────────────────────────
Route::middleware(['auth:web,admin,teacher,student'])->group(function () {
    Route::get('/setup/password', [\App\Http\Controllers\SetupController::class, 'showPasswordSetup'])->name('setup.password');
    Route::post('/setup/password', [\App\Http\Controllers\SetupController::class, 'updatePassword']);
    Route::get('/setup/profile', [\App\Http\Controllers\SetupController::class, 'showProfileSetup'])->name('setup.profile');
    Route::post('/setup/profile', [\App\Http\Controllers\SetupController::class, 'updateProfile']);
});

Route::middleware(['auth:web,admin,teacher,student', 'first.login.setup'])->group(function () {

    // Generic /dashboard redirect (role-aware)
    Route::get('/dashboard', function () {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        if (Auth::guard('teacher')->check()) {
            return redirect()->route('teacher.dashboard');
        }
        if (Auth::guard('student')->check()) {
            return redirect()->route('student.dashboard');
        }

        $user = request()->user();
        if ($user?->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        if ($user?->isTeacher()) {
            return redirect()->route('teacher.dashboard');
        }
        return redirect()->route('student.dashboard');
    })->name('dashboard');

    // ── Teacher-only routes ──────────────────────────────────────────────────
    Route::middleware(['auth:teacher', 'teacher.guard'])
        ->prefix('teacher')
        ->name('teacher.')
        ->group(function () {
            Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
            Route::get('/students/{student}/learning-profile', [LearningProfileController::class, 'teacher'])->name('students.learning-profile');
            Route::post('/students/{student}/capacity-building', [CapacityBuildingController::class, 'assign'])->name('students.capacity-building.assign');
            Route::resource('students', StudentController::class);
            Route::post('students/{student}/reset-password', [StudentController::class, 'resetPassword'])->name('students.reset-password');
            Route::resource('subjects', SubjectController::class)->except(['show']);
            
            // Exams CRUD
            Route::resource('exams', ExamController::class);

            // Bulk Marks Upload
            Route::get('/marks/bulk-upload', [MarkController::class, 'bulkUploadForm'])->name('marks.bulk-upload');
            Route::post('/marks/bulk-upload', [MarkController::class, 'bulkUpload'])->name('marks.bulk-upload.store');
            Route::get('/marks/download-template', [MarkController::class, 'downloadTemplate'])->name('marks.download-template');
            
            Route::resource('marks', MarkController::class);
            Route::get('/marks/dashboard', [MarkController::class, 'dashboard'])->name('marks.dashboard');
            Route::get('/marks/performance-comparison', [MarkController::class, 'performanceComparison'])->name('marks.performance-comparison');
            
            // Bulk Attendance Upload
            Route::get('/attendance/bulk-upload', [AttendanceController::class, 'bulkUploadForm'])->name('attendance.bulk-upload');
            Route::post('/attendance/bulk-upload', [AttendanceController::class, 'bulkUpload'])->name('attendance.bulk-upload.store');
            Route::get('/attendance/download-template', [AttendanceController::class, 'downloadTemplate'])->name('attendance.download-template');
            Route::post('/attendance/bulk-cumulative', [AttendanceController::class, 'storeBulkCumulative'])->name('attendance.bulk-cumulative');
            
            Route::resource('attendance', AttendanceController::class);
            Route::get('/attendance/dashboard', [AttendanceController::class, 'dashboard'])->name('attendance.dashboard');

            // Question Bank
            Route::resource('question-bank', QuestionBankController::class);

            // Quiz Auto Grading
            Route::get('/quiz-sessions/{quiz_session}/results', [QuizAutoGradeController::class, 'results'])->name('quiz-sessions.results');
            Route::post('/quiz-sessions/{quiz_session}/bulk-grade', [QuizAutoGradeController::class, 'bulkGrade'])->name('quiz-sessions.bulk-grade');
            Route::post('/quiz-attempts/{quiz_attempt}/grade', [QuizAutoGradeController::class, 'gradeAttempt'])->name('quiz-attempts.grade');
            Route::resource('quiz-sessions', QuizAutoGradeController::class)->except(['show', 'edit', 'update']);

            Route::prefix('assignments')->name('assignments.')->group(function () {
                Route::get('/', [MarkController::class, 'index'])->name('index')->defaults('category', 'assignment');
                Route::get('/create', [MarkController::class, 'create'])->name('create')->defaults('category', 'assignment');
                Route::post('/', [MarkController::class, 'store'])->name('store')->defaults('category', 'assignment');
                Route::get('/{mark}', [MarkController::class, 'show'])->name('show')->defaults('category', 'assignment');
                Route::get('/{mark}/edit', [MarkController::class, 'edit'])->name('edit')->defaults('category', 'assignment');
                Route::put('/{mark}', [MarkController::class, 'update'])->name('update')->defaults('category', 'assignment');
                Route::delete('/{mark}', [MarkController::class, 'destroy'])->name('destroy')->defaults('category', 'assignment');
            });

            Route::prefix('quizzes')->name('quizzes.')->group(function () {
                Route::get('/', [MarkController::class, 'index'])->name('index')->defaults('category', 'quiz');
                Route::get('/create', [MarkController::class, 'create'])->name('create')->defaults('category', 'quiz');
                Route::post('/', [MarkController::class, 'store'])->name('store')->defaults('category', 'quiz');
                Route::get('/{mark}', [MarkController::class, 'show'])->name('show')->defaults('category', 'quiz');
                Route::get('/{mark}/edit', [MarkController::class, 'edit'])->name('edit')->defaults('category', 'quiz');
                Route::put('/{mark}', [MarkController::class, 'update'])->name('update')->defaults('category', 'quiz');
                Route::delete('/{mark}', [MarkController::class, 'destroy'])->name('destroy')->defaults('category', 'quiz');
            });

            Route::resource('remedial-plans', \App\Http\Controllers\RemedialPlanController::class)->except(['show']);
            Route::patch('assignment-submissions/{submission}', [AssignmentSubmissionController::class, 'update'])->name('assignment-submissions.update');
            Route::get('/slow-learners', [SlowLearnerController::class, 'index'])->name('slow-learners');
            Route::get('/interventions', [\App\Http\Controllers\InterventionController::class, 'teacherIndex'])->name('interventions');
            Route::post('/interventions', [\App\Http\Controllers\InterventionController::class, 'store'])->name('interventions.store');
            Route::patch('/interventions/{intervention}/improvement', [\App\Http\Controllers\InterventionController::class, 'recordImprovement'])->name('interventions.improvement');
            Route::get('/reports', fn () => view('teacher.reports.index'))->name('reports');
        });

    // ── Student-only routes ──────────────────────────────────────────────────
    Route::middleware(['auth:student', 'student.guard'])
        ->prefix('student')
        ->name('student.')
        ->group(function () {
            Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
            Route::get('/learning-profile', [LearningProfileController::class, 'student'])->name('learning-profile');
            Route::get('/capacity-building', [CapacityBuildingController::class, 'studentIndex'])->name('capacity-building');
            Route::get('/teaching-methods', [\App\Http\Controllers\TeachingMethodsController::class, 'studentIndex'])->name('teaching-methods');
            Route::get('/diagnostic-analysis', [\App\Http\Controllers\DiagnosticAnalysisController::class, 'studentIndex'])->name('diagnostic-analysis');
            Route::get('/capacity-building', [CapacityBuildingController::class, 'studentIndex'])->name('capacity-building');
            Route::get('/profile', fn () => redirect()->route('profile.edit'))->name('profile');
            Route::get('/settings', fn () => redirect()->route('profile.edit'))->name('settings');
            Route::get('/subjects', [\App\Http\Controllers\Student\MySubjectsController::class, 'index'])->name('subjects');
            Route::get('/analytics', [StudentDashboardController::class, 'analytics'])->name('analytics');
            Route::get('/my-performance', [PerformanceController::class, 'index'])->name('performance');
            Route::get('/attendance', [StudentAttendanceController::class, 'index'])->name('attendance');
            Route::get('/assignments', [StudentAssignmentController::class, 'index'])->name('assignments');
            Route::post('/assignments/{assignment}/submit', [StudentAssignmentController::class, 'submit'])->name('assignments.submit');
            Route::get('/quizzes', [QuizzesController::class, 'index'])->name('quizzes');
            Route::get('/weak-subjects', [WeakSubjectsController::class, 'index'])->name('weak-subjects');
            Route::get('/recommendations', [RecommendationsController::class, 'index'])->name('recommendations');
            Route::post('/recommendations/refresh', [RecommendationsController::class, 'refresh'])->name('recommendations.refresh'); // Fix #1 addition
            // Student can update progress on their active capacity building plan
            Route::patch('/capacity-building/{plan}/progress', [CapacityBuildingController::class, 'updateProgress'])->name('capacity-building.progress');
            Route::get('/study-resources', [\App\Http\Controllers\Student\StudyResourcesController::class, 'index'])->name('resources');
            Route::get('/progress-tracker', [\App\Http\Controllers\Student\ProgressTrackerController::class, 'index'])->name('progress');
            Route::get('/remedial-plans', [\App\Http\Controllers\RemedialSupportController::class, 'index'])->name('remedial-plans');
            Route::patch('/recommendations/{recommendation}/resolve', [RecommendationsController::class, 'resolve'])->name('recommendations.resolve');
        });

    // ── Reports — SECURED: admin and teacher only (Fix #2) ───────────────────
    // Previously these were inside auth:web,admin,teacher,student letting
    // students download full class performance and slow learner PDFs.
    Route::middleware(['auth:admin,teacher'])
        ->name('reports.')
        ->group(function () {
            Route::get('/reports', [ReportController::class, 'index'])->name('index');
            Route::get('/reports/student-performance', [ReportController::class, 'studentPerformance'])->name('student-performance');
            Route::get('/reports/slow-learners', [ReportController::class, 'slowLearners'])->name('slow-learners');
            Route::get('/reports/attendance', [ReportController::class, 'attendance'])->name('attendance');
            Route::get('/reports/remedial-progress', [ReportController::class, 'remedialProgress'])->name('remedial-progress');
        });

    // ── Notifications (all authenticated users) ──────────────────────────────
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // ── Remedial supports (teacher creates, student views own) ───────────────
    Route::resource('remedial-supports', RemedialSupportController::class);

    // ── Profile (all roles) ──────────────────────────────────────────────────
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
