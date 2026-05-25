<?php

namespace Tests\Feature\Auth;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_login_does_not_authenticate_admin_credentials(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
            'guard' => 'admin',
        ])->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_admin_login_authenticates_only_through_admin_route_and_is_audited(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard', absolute: false));

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'admin.login.success',
            'target_type' => User::class,
            'target_id' => $admin->id,
        ]);
    }

    public function test_failed_admin_login_is_audited(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'admin.login.failed',
        ]);
    }

    public function test_admin_logout_invalidates_guard_and_is_audited(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->actingAs($admin, 'admin')
            ->post('/admin/logout')
            ->assertRedirect('/');

        $this->assertGuest('admin');
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'admin.logout',
            'target_type' => User::class,
            'target_id' => $admin->id,
        ]);
    }

    public function test_teacher_and_student_receive_forbidden_on_admin_routes(): void
    {
        $teacher = User::factory()->create([
            'role' => User::ROLE_TEACHER,
        ]);
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        foreach (['/admin/dashboard', '/admin/users', '/admin/settings'] as $path) {
            $this->actingAs($teacher, 'teacher')->get($path)->assertForbidden();
            $this->actingAs($student, 'student')->get($path)->assertForbidden();
        }
    }

    public function test_admin_login_is_rate_limited_after_five_attempts(): void
    {
        RateLimiter::clear('admin|missing@example.com|127.0.0.1');

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/admin/login', [
                'email' => 'missing@example.com',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/admin/login', [
            'email' => 'missing@example.com',
            'password' => 'wrong-password',
        ])->assertTooManyRequests();
    }

    public function test_admin_dashboard_shows_control_center_metrics_and_health(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'must_change_password' => false,
            'profile_completed' => true,
        ]);

        // Create some students to display metrics
        User::factory()->count(3)->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($admin, 'admin')->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Uplift Control Center');
        $response->assertSee('Total Students');
        $response->assertSee('Total Teachers');
        $response->assertSee('Pending Approvals');
        $response->assertSee('Slow Learners');
        $response->assertSee('Platform Infrastructure Health');
    }
}
