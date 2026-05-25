<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\Mark;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherMarksEntryTest extends TestCase
{
    use RefreshDatabase;

    protected User $teacher;
    protected User $student;
    protected Subject $subject;

    protected function setUp(): void
    {
        parent::setUp();

        // Create teacher
        $this->teacher = User::factory()->create([
            'role' => User::ROLE_TEACHER,
            'status' => 'active',
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        // Create student
        $this->student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
            'class_name' => 'BCA6A',
            'status' => 'active',
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        // Create subject owned by teacher
        $this->subject = Subject::create([
            'name' => 'Database Management Systems',
            'code' => 'DBMS101',
            'teacher_id' => $this->teacher->id,
            'semester' => 6,
            'credits' => 4,
        ]);
    }

    /** @test */
    public function teacher_can_view_enter_marks_page()
    {
        $response = $this->actingAs($this->teacher, 'teacher')
            ->get(route('teacher.marks.create'));

        $response->assertStatus(200)
            ->assertSee('Enter Academic Marks')
            ->assertSee('Database Management Systems');
    }

    /** @test */
    public function teacher_can_load_students_table()
    {
        $response = $this->actingAs($this->teacher, 'teacher')
            ->get(route('teacher.marks.create', [
                'subject_id' => $this->subject->id,
                'class_name' => 'BCA6A',
                'assessment_type' => 'Quiz',
                'assessment_title' => 'Quiz 1',
                'max_marks' => 100,
            ]));

        $response->assertStatus(200)
            ->assertSee($this->student->name)
            ->assertSee('Save All Marks')
            ->assertSee('Reset All');
    }

    /** @test */
    public function marks_cannot_exceed_maximum_marks_on_validation()
    {
        $response = $this->actingAs($this->teacher, 'teacher')
            ->post(route('teacher.marks.store'), [
                'subject_id' => $this->subject->id,
                'class_name' => 'BCA6A',
                'assessment_type' => 'Quiz',
                'assessment_title' => 'Quiz 1',
                'max_marks' => 50,
                'recorded_at' => now()->toDateString(),
                'marks' => [
                    $this->student->id => [
                        'marks_obtained' => 60, // Exceeds max_marks (50)
                    ]
                ]
            ]);

        $response->assertSessionHasErrors('marks');
        $this->assertDatabaseEmpty('marks');
    }

    /** @test */
    public function teacher_can_bulk_save_marks_successfully()
    {
        $response = $this->actingAs($this->teacher, 'teacher')
            ->post(route('teacher.marks.store'), [
                'subject_id' => $this->subject->id,
                'class_name' => 'BCA6A',
                'assessment_type' => 'Quiz',
                'assessment_title' => 'Quiz 1',
                'max_marks' => 100,
                'recorded_at' => now()->toDateString(),
                'marks' => [
                    $this->student->id => [
                        'marks_obtained' => 87, // 87% (Grade A+ under new scale)
                    ]
                ]
            ]);

        $response->assertRedirect(route('teacher.marks.index'));
        $this->assertDatabaseHas('marks', [
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'marks_obtained' => 87,
            'max_marks' => 100,
            'percentage' => 87.00,
            'grade' => 'A+',
        ]);
    }

    /** @test */
    public function duplicate_assessments_are_blocked_unless_edit_mode()
    {
        // Save marks once
        $examCode = 'dbms101-bca6a-quiz-1';
        $exam = Exam::create([
            'name' => 'Quiz 1',
            'exam_code' => $examCode,
            'description' => 'Quiz',
            'max_marks' => 100,
            'is_active' => true,
        ]);

        Mark::create([
            'student_id' => $this->student->id,
            'subject_id' => $this->subject->id,
            'exam_id' => $exam->id,
            'marks_obtained' => 95,
            'max_marks' => 100,
            'recorded_by' => $this->teacher->id,
            'recorded_at' => now()->toDateString(),
        ]);

        // Load the create page with same assessment settings (no edit mode)
        $response = $this->actingAs($this->teacher, 'teacher')
            ->get(route('teacher.marks.create', [
                'subject_id' => $this->subject->id,
                'class_name' => 'BCA6A',
                'assessment_type' => 'Quiz',
                'assessment_title' => 'Quiz 1',
                'max_marks' => 100,
            ]));

        $response->assertStatus(200)
            ->assertSee('Marks already exist for this assessment.')
            ->assertSee('Edit Existing Marks');

        // Load page in edit mode
        $editResponse = $this->actingAs($this->teacher, 'teacher')
            ->get(route('teacher.marks.create', [
                'subject_id' => $this->subject->id,
                'class_name' => 'BCA6A',
                'assessment_type' => 'Quiz',
                'assessment_title' => 'Quiz 1',
                'max_marks' => 100,
                'mode' => 'edit',
            ]));

        $editResponse->assertStatus(200)
            ->assertSee('Editing Existing Marks Mode')
            ->assertDontSee('Marks already exist for this assessment.');
    }
}
