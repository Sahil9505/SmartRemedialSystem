<?php

namespace Tests\Feature\Auth;

use App\Models\PerformanceRecord;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentQuizzesTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_quizzes_page_renders_recorded_quiz_results(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        $teacher = User::factory()->create([
            'role' => User::ROLE_TEACHER,
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        $subject = Subject::create([
            'name' => 'Database Management Systems',
            'code' => 'CS-301',
            'teacher_id' => $teacher->id,
        ]);

        PerformanceRecord::create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'category' => PerformanceRecord::CATEGORY_QUIZ,
            'score' => 8,
            'max_score' => 10,
            'recorded_at' => now(),
            'notes' => 'Unit quiz 1',
            'created_by' => $teacher->id,
        ]);

        $response = $this->actingAs($student, 'student')->get('/student/quizzes');

        $response->assertOk();
        $response->assertViewIs('student.quizzes');
        $response->assertSee('Database Management Systems');
        $response->assertSee('Unit quiz 1');
        $response->assertSee('80.0%');
    }
}
