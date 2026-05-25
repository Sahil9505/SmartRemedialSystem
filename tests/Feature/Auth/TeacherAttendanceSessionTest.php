<?php

namespace Tests\Feature\Auth;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\AttendanceSummary;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherAttendanceSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_can_save_subject_wise_class_attendance_session(): void
    {
        $teacher = User::factory()->create([
            'role' => User::ROLE_TEACHER,
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        $presentStudent = User::factory()->create([
            'role' => User::ROLE_STUDENT,
            'class_name' => 'BCA 6A',
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        $absentStudent = User::factory()->create([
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

        $response = $this->actingAs($teacher, 'teacher')->post(route('teacher.attendance.store'), [
            'class_name' => 'BCA 6A',
            'subject_id' => $subject->id,
            'date' => '2026-05-24',
            'statuses' => [
                $presentStudent->id => 'Present',
                $absentStudent->id => 'Absent',
            ],
        ]);

        $response->assertRedirect(route('teacher.attendance.create', [
            'class_name' => 'BCA 6A',
            'subject_id' => $subject->id,
            'date' => '2026-05-24',
        ], false));

        $this->assertDatabaseHas('attendance_sessions', [
            'teacher_id' => $teacher->id,
            'subject_id' => $subject->id,
            'class_name' => 'BCA 6A',
            'date' => '2026-05-24 00:00:00',
            'total_students' => 2,
        ]);

        $this->assertDatabaseHas('attendance_records', [
            'student_id' => $presentStudent->id,
            'subject_id' => $subject->id,
            'recorded_at' => '2026-05-24 00:00:00',
            'attended_classes' => 1,
            'total_classes' => 1,
            'daily_status' => 'Present',
        ]);

        $this->assertDatabaseHas('attendance_records', [
            'student_id' => $absentStudent->id,
            'subject_id' => $subject->id,
            'recorded_at' => '2026-05-24 00:00:00',
            'attended_classes' => 0,
            'total_classes' => 1,
            'daily_status' => 'Absent',
        ]);

        $this->assertDatabaseHas('attendance_summaries', [
            'student_id' => $presentStudent->id,
            'subject_id' => $subject->id,
            'classes_attended' => 1,
            'total_classes' => 1,
            'attendance_percentage' => 100,
        ]);

        $this->assertDatabaseHas('attendance_summaries', [
            'student_id' => $absentStudent->id,
            'subject_id' => $subject->id,
            'classes_attended' => 0,
            'total_classes' => 1,
            'attendance_percentage' => 0,
        ]);

        $this->assertSame(1, AttendanceSession::count());
        $this->assertSame(2, AttendanceRecord::count());
        $this->assertSame(2, AttendanceSummary::count());
    }
}
