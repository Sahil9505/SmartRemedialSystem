<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_authenticate_using_the_student_login_screen(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->post('/login', [
            'email' => $student->email,
            'password' => 'password',
            'guard' => 'student',
        ]);

        $response->assertRedirect(route('student.dashboard', absolute: false));
        $this->assertAuthenticated('student');
    }

    public function test_student_dashboard_is_accessible_for_student_guard(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student, 'student')->get('/student/dashboard');

        $response->assertOk();
    }
}
