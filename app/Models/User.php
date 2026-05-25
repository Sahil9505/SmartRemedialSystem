<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_TEACHER = 'teacher';

    public const ROLE_STUDENT = 'student';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'class_name',
        'avatar_path',
        'phone',
        'address',
        'bio',
        'status',
        'must_change_password',
        'profile_completed',
        'date_of_birth',
        'section',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
            'profile_completed' => 'boolean',
        ];
    }

    public function performanceRecords()
    {
        return $this->hasMany(PerformanceRecord::class, 'student_id');
    }

    public function learningProfile(): HasOne
    {
        return $this->hasOne(LearningProfile::class, 'student_id');
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class, 'student_id');
    }

    public function studentProfile(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function teacherProfile(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    public function remedialPlans()
    {
        return $this->hasMany(RemedialPlan::class, 'student_id');
    }

    public function reviewedRemedialPlans()
    {
        return $this->hasMany(RemedialPlan::class, 'reviewed_by');
    }

    public function remedialSupports()
    {
        return $this->hasMany(RemedialSupport::class, 'student_id');
    }

    public function studentReward(): HasOne
    {
        return $this->hasOne(StudentReward::class, 'student_id');
    }

    public function recommendedResources(): HasMany
    {
        return $this->hasMany(RecommendedResource::class, 'student_id');
    }

    public function createdRemedialSupports()
    {
        return $this->hasMany(RemedialSupport::class, 'created_by');
    }

    public function assignmentSubmissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class, 'student_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'actor_id');
    }

    public function generatedReports(): HasMany
    {
        return $this->hasMany(Report::class, 'generated_by');
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class, 'student_id');
    }

    public function attendanceSummaries(): HasMany
    {
        return $this->hasMany(AttendanceSummary::class, 'student_id');
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class, 'teacher_id');
    }

    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class, 'student_id');
    }

    public function aiRecommendations(): HasMany
    {
        return $this->hasMany(AIRecommendation::class, 'student_id');
    }

    public function performanceSummary(): HasOne
    {
        return $this->hasOne(StudentPerformanceSummary::class, 'student_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && $this->is_active !== false;
    }

    public function isTeacher(): bool
    {
        return $this->role === self::ROLE_TEACHER;
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }
}
