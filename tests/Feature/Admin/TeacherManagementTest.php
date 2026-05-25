<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TeacherManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'must_change_password' => false,
            'profile_completed' => true,
        ]);
    }

    public function test_admin_can_create_teacher_with_manual_password(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->post(route('admin.teachers.store'), [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'employee_code' => 'T1001',
            'department' => 'Science',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.teachers.index'));
        $response->assertSessionHas('success', 'Teacher created successfully with the specified password.');

        $teacher = User::where('email', 'johndoe@example.com')->firstOrFail();
        $this->assertEquals(User::ROLE_TEACHER, $teacher->role);
        $this->assertTrue(Hash::check('secret123', $teacher->password));
        $this->assertFalse($teacher->must_change_password);

        $profile = Teacher::where('user_id', $teacher->id)->firstOrFail();
        $this->assertEquals('T1001', $profile->employee_code);
        $this->assertEquals('Science', $profile->department);
    }

    public function test_admin_can_create_teacher_without_password_sends_setup_link(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->post(route('admin.teachers.store'), [
            'name' => 'Jane Smith',
            'email' => 'janesmith@example.com',
            'employee_code' => 'T1002',
            'department' => 'Maths',
            'password' => '',
        ]);

        $response->assertRedirect(route('admin.teachers.index'));
        $response->assertSessionHas('success', 'Teacher created and setup email sent successfully.');

        $teacher = User::where('email', 'janesmith@example.com')->firstOrFail();
        $this->assertEquals(User::ROLE_TEACHER, $teacher->role);
        $this->assertTrue($teacher->must_change_password);

        $profile = Teacher::where('user_id', $teacher->id)->firstOrFail();
        $this->assertEquals('T1002', $profile->employee_code);
    }

    public function test_admin_can_update_teacher_password_manually(): void
    {
        $teacher = User::factory()->create([
            'role' => User::ROLE_TEACHER,
            'must_change_password' => true,
        ]);

        $profile = Teacher::create([
            'user_id' => $teacher->id,
            'employee_code' => 'T1003',
            'department' => 'History',
        ]);

        $response = $this->actingAs($this->admin, 'admin')->put(route('admin.teachers.update', $teacher), [
            'name' => 'Updated Teacher',
            'email' => $teacher->email,
            'employee_code' => 'T1003',
            'department' => 'History',
            'password' => 'newpassword123',
        ]);

        $response->assertRedirect(route('admin.teachers.index'));
        $response->assertSessionHas('success', 'Teacher updated successfully.');

        $teacher->refresh();
        $this->assertTrue(Hash::check('newpassword123', $teacher->password));
        $this->assertFalse($teacher->must_change_password);
    }

    public function test_student_and_teacher_dashboard_redirects_resolve_correctly_when_unauthenticated(): void
    {
        $this->assertEquals(url('/student/login'), route('student.login'));
        $this->assertEquals(url('/teacher/login'), route('teacher.login'));

        $this->get(route('student.login'))->assertOk();
        $this->get(route('teacher.login'))->assertOk();
    }
}
