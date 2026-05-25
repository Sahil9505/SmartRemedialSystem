<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\PasswordSetupController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store'])
        ->name('register.store');

    Route::get('verify-otp', [OtpVerificationController::class, 'show'])
        ->name('verification.otp');

    Route::post('verify-otp', [OtpVerificationController::class, 'verify'])
        ->name('verification.otp.verify');

    Route::post('verify-otp/resend', [OtpVerificationController::class, 'resend'])
        ->name('verification.otp.resend');

    Route::get('pending-approval', function () {
        return view('auth.pending-approval');
    })->name('pending-approval');

    // Single public login page — UI remains clean and role is detected on login.
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');

    // Dedicated admin login route.
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('login', [AuthenticatedSessionController::class, 'create'])
            ->defaults('guard', 'admin')
            ->name('login');

        Route::post('login', [AuthenticatedSessionController::class, 'store'])
            ->defaults('guard', 'admin')
            ->middleware('throttle:5,1')
            ->name('login.store');
    });

    // Dedicated student login route.
    Route::get('student/login', [AuthenticatedSessionController::class, 'create'])
        ->defaults('guard', 'student')
        ->name('student.login');

    Route::post('student/login', [AuthenticatedSessionController::class, 'store'])
        ->defaults('guard', 'student')
        ->name('student.login.store');

    // Dedicated teacher login route.
    Route::get('teacher/login', [AuthenticatedSessionController::class, 'create'])
        ->defaults('guard', 'teacher')
        ->name('teacher.login');

    Route::post('teacher/login', [AuthenticatedSessionController::class, 'store'])
        ->defaults('guard', 'teacher')
        ->name('teacher.login.store');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

// Logout routes - MUST be outside guest middleware
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->defaults('guard', 'admin')
        ->name('logout');
});

Route::middleware('auth:teacher')->prefix('teacher')->name('teacher.')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->defaults('guard', 'teacher')
        ->name('logout');
});

Route::middleware('auth:student')->prefix('student')->name('student.')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->defaults('guard', 'student')
        ->name('logout');
});

Route::middleware('auth:web,admin,teacher,student')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

Route::get('auth/setup-password', [PasswordSetupController::class, 'show'])
    ->name('password.setup');

Route::post('auth/setup-password', [PasswordSetupController::class, 'store'])
    ->name('password.setup.store');
