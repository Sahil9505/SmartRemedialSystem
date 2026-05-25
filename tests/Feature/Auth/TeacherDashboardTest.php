<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Models\Subject;
use App\Models\AttendanceRecord;
use App\Models\AssignmentSubmission;
use App\Models\PerformanceRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/teacher/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_teacher_dashboard_is_accessible_and_shows_widgets(): void
    {
        // 1. Create a Teacher
        $teacher = User::factory()->create([
            'role' => User::ROLE_TEACHER,
            'status' => 'active',
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        // 2. Create Subjects for the Teacher
        $subject = Subject::create([
            'name' => 'Advanced Database Management',
            'code' => 'CS-302',
            'semester' => '6',
            'credits' => 4,
            'teacher_id' => $teacher->id,
            'description' => 'Advanced DB courses',
        ]);

        // 3. Create Students
        $student1 = User::factory()->create([
            'role' => User::ROLE_STUDENT,
            'class_name' => 'Class A',
            'section' => 'Section 1',
        ]);

        $student2 = User::factory()->create([
            'role' => User::ROLE_STUDENT,
            'class_name' => 'Class B',
            'section' => 'Section 2',
        ]);

        // 4. Create Performance records for the subjects (to register enrollment)
        PerformanceRecord::create([
            'student_id' => $student1->id,
            'subject_id' => $subject->id,
            'category' => PerformanceRecord::CATEGORY_MARKS,
            'score' => 45,
            'max_score' => 100,
            'percentage' => 45.0,
            'recorded_at' => now()->toDateString(),
            'created_by' => $teacher->id,
        ]);

        PerformanceRecord::create([
            'student_id' => $student2->id,
            'subject_id' => $subject->id,
            'category' => PerformanceRecord::CATEGORY_MARKS,
            'score' => 88,
            'max_score' => 100,
            'percentage' => 88.0,
            'recorded_at' => now()->toDateString(),
            'created_by' => $teacher->id,
        ]);

        // 5. Create a submission
        $assignmentRecord = PerformanceRecord::create([
            'student_id' => $student1->id,
            'subject_id' => $subject->id,
            'category' => PerformanceRecord::CATEGORY_ASSIGNMENT,
            'score' => 0,
            'max_score' => 50,
            'percentage' => 0,
            'recorded_at' => now()->toDateString(),
            'created_by' => $teacher->id,
        ]);

        AssignmentSubmission::create([
            'assignment_record_id' => $assignmentRecord->id,
            'student_id' => $student1->id,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        // Create assignment for student 2 to ensure high average
        PerformanceRecord::create([
            'student_id' => $student2->id,
            'subject_id' => $subject->id,
            'category' => PerformanceRecord::CATEGORY_ASSIGNMENT,
            'score' => 90,
            'max_score' => 100,
            'percentage' => 90.0,
            'recorded_at' => now()->toDateString(),
            'created_by' => $teacher->id,
        ]);

        // 6. Record attendance
        AttendanceRecord::create([
            'student_id' => $student1->id,
            'subject_id' => $subject->id,
            'total_classes' => 10,
            'attended_classes' => 8,
            'attendance_percentage' => 80.0,
            'attendance_status' => 'Good',
            'recorded_at' => now()->toDateString(),
            'recorded_by' => $teacher->id,
        ]);

        // Record high attendance for student 2
        AttendanceRecord::create([
            'student_id' => $student2->id,
            'subject_id' => $subject->id,
            'total_classes' => 10,
            'attended_classes' => 9,
            'attendance_percentage' => 90.0,
            'attendance_status' => 'Excellent',
            'recorded_at' => now()->toDateString(),
            'recorded_by' => $teacher->id,
        ]);

        // 7. Hit the dashboard
        $response = $this->actingAs($teacher, 'teacher')->get('/teacher/dashboard');

        $response->assertOk();
        $response->assertViewHas('myStudentsCount', 2);
        $response->assertViewHas('slowLearnerCount', 1); // Student 1 has score 45% (under 50%) -> Slow Learner
        $response->assertViewHas('pendingAssignments', 1);
        $response->assertViewHas('todayAttendanceDone', true);
        $response->assertViewHas('subjectOverviews');

        // Check if the HTML contains the teacher metrics and labels
        $response->assertSee('Advanced Database Management');
        $response->assertSee('CS-302');
        $response->assertSee('Remedial Queue');
        $response->assertSee('Pending Reviews');
    }
}
