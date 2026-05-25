<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Uplift');
        $response->assertSee('Identify Every Slow Learner');
    }

    public function test_admin_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->actingAs($admin, 'admin')->get('/');

        $response->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_teacher_is_redirected_to_teacher_dashboard(): void
    {
        $teacher = User::factory()->create([
            'role' => User::ROLE_TEACHER,
        ]);

        $response = $this->actingAs($teacher, 'teacher')->get('/');

        $response->assertRedirect(route('teacher.dashboard', absolute: false));
    }

    public function test_student_is_redirected_to_student_dashboard(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student, 'student')->get('/');

        $response->assertRedirect(route('student.dashboard', absolute: false));
    }
}