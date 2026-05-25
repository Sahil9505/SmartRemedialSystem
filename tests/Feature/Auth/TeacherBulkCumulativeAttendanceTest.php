<?php

namespace Tests\Feature\Auth;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSummary;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherBulkCumulativeAttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_save_bulk_cumulative_attendance(): void
    {
        $teacher = User::factory()->create([
            'role' => User::ROLE_TEACHER,
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
            'class_name' => 'BCA 6A',
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        $subject = Subject::create([
            'name' => 'Mathematics',
            'code' => 'MATH-601',
            'teacher_id' => $teacher->id,
        ]);

        // Prior attendance records exist
        AttendanceRecord::create([
            'student_id'            => $student->id,
            'subject_id'            => $subject->id,
            'total_classes'         => 1,
            'attended_classes'      => 1,
            'attendance_percentage' => 100,
            'attendance_status'     => 'Excellent',
            'daily_status'          => 'Present',
            'recorded_at'           => '2026-05-20',
            'recorded_by'           => $teacher->id,
        ]);

        // Mark cumulative attendance (40 out of 50)
        $response = $this->actingAs($teacher, 'teacher')->post(route('teacher.attendance.bulk-cumulative'), [
            'subject_id' => $subject->id,
            'student_id' => $student->id,
            'total_classes' => 50,
            'attended_classes' => 40,
        ]);

        $response->assertRedirect(route('teacher.attendance.index'));
        $response->assertSessionHas('success');

        // Old attendance records should NOT be deleted. There should now be 2 records.
        $this->assertSame(2, AttendanceRecord::where('student_id', $student->id)->where('subject_id', $subject->id)->count());

        // The daily record (1 out of 1)
        $this->assertDatabaseHas('attendance_records', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'attended_classes' => 1,
            'total_classes' => 1,
        ]);

        // The new bulk record (40 out of 50)
        $this->assertDatabaseHas('attendance_records', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'attended_classes' => 40,
            'total_classes' => 50,
            'attendance_percentage' => 80.00,
        ]);

        // The summary should aggregate both: 1 + 40 = 41 attended out of 1 + 50 = 51 classes (80.39%)
        $this->assertDatabaseHas('attendance_summaries', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'classes_attended' => 41,
            'total_classes' => 51,
            'attendance_percentage' => 80.39,
        ]);
    }

    public function test_bulk_cumulative_attendance_validation(): void
    {
        $teacher = User::factory()->create([
            'role' => User::ROLE_TEACHER,
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        $subject = Subject::create([
            'name' => 'Mathematics',
            'code' => 'MATH-601',
            'teacher_id' => $teacher->id,
        ]);

        // Invalid: attended > total
        $response = $this->actingAs($teacher, 'teacher')->post(route('teacher.attendance.bulk-cumulative'), [
            'subject_id' => $subject->id,
            'student_id' => $student->id,
            'total_classes' => 50,
            'attended_classes' => 55, // Greater than total
        ]);

        $response->assertSessionHasErrors(['attended_classes']);
    }
}
