<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Models\Subject;
use App\Models\PerformanceRecord;
use App\Models\ActivityLog;
use App\Models\AIRecommendation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_student_dashboard(): void
    {
        $response = $this->get('/student/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_student_dashboard_passes_all_required_variables_to_view(): void
    {
        // 1. Create a student with must_change_password=false and profile_completed=true to bypass setup middleware
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        // 2. Create teacher and subjects
        $teacher = User::factory()->create([
            'role' => User::ROLE_TEACHER,
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        $subject = Subject::create([
            'name' => 'Database Management Systems',
            'code' => 'CS-301',
            'teacher_id' => $teacher->id,
            'semester' => 5,
            'credits' => 4,
        ]);

        // 3. Create some performance records
        // Marks record
        PerformanceRecord::create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'category' => PerformanceRecord::CATEGORY_MARKS,
            'score' => 75.5,
            'max_score' => 100,
            'recorded_at' => now(),
            'created_by' => $teacher->id,
        ]);

        // Attendance record
        PerformanceRecord::create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'category' => PerformanceRecord::CATEGORY_ATTENDANCE,
            'score' => 88.0,
            'max_score' => 100,
            'recorded_at' => now(),
            'created_by' => $teacher->id,
        ]);

        // Assignment record
        PerformanceRecord::create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'category' => PerformanceRecord::CATEGORY_ASSIGNMENT,
            'score' => 92.5,
            'max_score' => 100,
            'recorded_at' => now(),
            'created_by' => $teacher->id,
        ]);

        // Quiz record
        PerformanceRecord::create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'category' => PerformanceRecord::CATEGORY_QUIZ,
            'score' => 95.0,
            'max_score' => 100,
            'recorded_at' => now(),
            'created_by' => $teacher->id,
            'notes' => 'Midterm quiz 1',
        ]);

        // 4. Create ActivityLogs to verify streak
        $log1 = new ActivityLog([
            'actor_id' => $student->id,
            'action' => 'login',
        ]);
        $log1->timestamps = false;
        $log1->created_at = now();
        $log1->save();

        $log2 = new ActivityLog([
            'actor_id' => $student->id,
            'action' => 'submit_assignment',
        ]);
        $log2->timestamps = false;
        $log2->created_at = now()->subDay();
        $log2->save();

        // 5. Create active AI Recommendation
        AIRecommendation::create([
            'student_id' => $student->id,
            'recommendation_type' => 'marks',
            'title' => 'Focus on normalization',
            'description' => 'Your database normalisation score is low.',
            'action_steps' => ['Read Boyce-Codd Normal Form notes', 'Solve 5 normalisation problems'],
            'priority_score' => 90,
            'status' => 'active',
            'related_subject_id' => $subject->id,
            'generated_at' => now(),
        ]);

        // 6. Act as student and request dashboard
        $response = $this->actingAs($student, 'student')->get('/student/dashboard');

        $response->assertOk();
        $response->assertViewIs('student.dashboard');

        // 7. Verify all variables are passed and populated
        $response->assertViewHas('greeting');
        $response->assertViewHas('streak', 2);
        $response->assertViewHas('topRecommendation');
        $response->assertViewHas('performanceRings');
        $response->assertViewHas('weakSubjects');
        $response->assertViewHas('recentQuizzes');
        $response->assertViewHas('goalPercentage');
        $response->assertViewHas('isSlowLearner');

        // 8. Assert rendered content
        $response->assertSee('Focus on normalization');
        $response->assertSee('Study Streak');
        $response->assertSee('Academic Marks');
        $response->assertSee('Database Management Systems');
    }
}
