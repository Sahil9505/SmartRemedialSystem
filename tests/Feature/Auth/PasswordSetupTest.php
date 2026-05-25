<?php

namespace Tests\Feature\Auth;

use App\Mail\PasswordSetupMail;
use App\Mail\ApprovalNotificationMail;
use App\Models\PasswordSetupToken;
use App\Models\User;
use App\Services\CredentialProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordSetupTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_teacher_without_password_and_triggers_invitation(): void
    {
        Mail::fake();

        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $response = $this->actingAs($admin, 'admin')->post('/admin/teachers', [
            'name' => 'New Teacher User',
            'email' => 'newteacher@example.com',
            'employee_code' => 'EMP-T1',
            'department' => 'Mathematics',
        ]);

        $response->assertRedirect(route('admin.teachers.index'));

        $this->assertDatabaseHas('users', [
            'name' => 'New Teacher User',
            'email' => 'newteacher@example.com',
            'role' => User::ROLE_TEACHER,
            'must_change_password' => true,
            'profile_completed' => false,
        ]);

        $teacher = User::where('email', 'newteacher@example.com')->first();
        $this->assertNotNull($teacher);

        $this->assertDatabaseHas('teachers', [
            'user_id' => $teacher->id,
            'employee_code' => 'EMP-T1',
            'department' => 'Mathematics',
        ]);

        $this->assertDatabaseHas('password_setup_tokens', [
            'user_id' => $teacher->id,
            'used_at' => null,
        ]);

        Mail::assertSent(PasswordSetupMail::class, function ($mail) use ($teacher) {
            return $mail->hasTo($teacher->email) && str_contains($mail->setupUrl, '/auth/setup-password?token=');
        });
    }

    public function test_can_access_setup_password_page_with_valid_token(): void
    {
        Mail::fake();

        $teacher = User::factory()->create([
            'role' => User::ROLE_TEACHER,
        ]);

        $service = app(CredentialProvisioningService::class);
        $service->sendSetupLink($teacher);

        $tokenRecord = PasswordSetupToken::where('user_id', $teacher->id)->first();
        $this->assertNotNull($tokenRecord);

        // Find the raw token from the sent mail
        $rawToken = null;
        Mail::assertSent(PasswordSetupMail::class, function ($mail) use (&$rawToken) {
            $parts = parse_url($mail->setupUrl);
            parse_str($parts['query'], $query);
            $rawToken = $query['token'];
            return true;
        });

        $this->assertNotNull($rawToken);

        $response = $this->get('/auth/setup-password?token=' . $rawToken);
        $response->assertStatus(200);
        $response->assertSee('Welcome to Uplift!');
        $response->assertSee($teacher->name);
    }

    public function test_cannot_access_setup_password_page_with_expired_or_invalid_token(): void
    {
        // Invalid token
        $response = $this->get('/auth/setup-password?token=invalid_token_123');
        $response->assertStatus(200);
        $response->assertSee('This link has expired.');

        // Expired token
        $teacher = User::factory()->create(['role' => User::ROLE_TEACHER]);
        $expiredToken = PasswordSetupToken::create([
            'user_id' => $teacher->id,
            'token' => Hash::make('expired_raw_token'),
            'expires_at' => now()->subHours(1),
        ]);

        $response = $this->get('/auth/setup-password?token=expired_raw_token');
        $response->assertStatus(200);
        $response->assertSee('This link has expired.');
    }

    public function test_can_submit_password_setup_successfully(): void
    {
        Mail::fake();

        $teacher = User::factory()->create([
            'role' => User::ROLE_TEACHER,
            'must_change_password' => true,
        ]);

        $service = app(CredentialProvisioningService::class);
        $service->sendSetupLink($teacher);

        $rawToken = null;
        Mail::assertSent(PasswordSetupMail::class, function ($mail) use (&$rawToken) {
            $parts = parse_url($mail->setupUrl);
            parse_str($parts['query'], $query);
            $rawToken = $query['token'];
            return true;
        });

        $response = $this->post('/auth/setup-password', [
            'token' => $rawToken,
            'password' => 'SecurePass1',
            'password_confirmation' => 'SecurePass1',
        ]);

        $response->assertRedirect(route('setup.profile'));

        $this->assertAuthenticatedAs($teacher, 'teacher');

        $teacher->refresh();
        $this->assertTrue(Hash::check('SecurePass1', $teacher->password));
        $this->assertFalse($teacher->must_change_password);

        $this->assertDatabaseHas('password_setup_tokens', [
            'user_id' => $teacher->id,
            'used_at' => now()->toDateTimeString(),
        ]);
    }

    public function test_password_strength_requirements_are_enforced(): void
    {
        Mail::fake();

        $teacher = User::factory()->create(['role' => User::ROLE_TEACHER]);
        $service = app(CredentialProvisioningService::class);
        $service->sendSetupLink($teacher);

        $rawToken = null;
        Mail::assertSent(PasswordSetupMail::class, function ($mail) use (&$rawToken) {
            $parts = parse_url($mail->setupUrl);
            parse_str($parts['query'], $query);
            $rawToken = $query['token'];
            return true;
        });

        // Weak password (no number or uppercase, length < 8)
        $response = $this->post('/auth/setup-password', [
            'token' => $rawToken,
            'password' => 'weak',
            'password_confirmation' => 'weak',
        ]);
        $response->assertSessionHasErrors(['password']);

        // Missing number
        $response = $this->post('/auth/setup-password', [
            'token' => $rawToken,
            'password' => 'SecurePassNoNumber',
            'password_confirmation' => 'SecurePassNoNumber',
        ]);
        $response->assertSessionHasErrors(['password']);

        // Missing uppercase
        $response = $this->post('/auth/setup-password', [
            'token' => $rawToken,
            'password' => 'securepass123',
            'password_confirmation' => 'securepass123',
        ]);
        $response->assertSessionHasErrors(['password']);
    }

    public function test_admin_can_resend_setup_link(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $teacher = User::factory()->create([
            'role' => User::ROLE_TEACHER,
            'last_login_at' => null,
        ]);

        $response = $this->actingAs($admin, 'admin')->post("/admin/teachers/{$teacher->id}/resend-setup-link");
        $response->assertRedirect(route('admin.teachers.index'));

        $this->assertDatabaseHas('password_setup_tokens', [
            'user_id' => $teacher->id,
            'used_at' => null,
        ]);

        Mail::assertSent(PasswordSetupMail::class);
    }

    public function test_admin_approving_registration_triggers_setup_invitation(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $pendingUser = User::factory()->create([
            'role' => User::ROLE_TEACHER,
            'status' => 'pending',
            'is_active' => false,
        ]);

        $response = $this->actingAs($admin, 'admin')->post("/admin/approvals/{$pendingUser->id}/approve");
        $response->assertRedirect(route('admin.approvals.index'));

        $pendingUser->refresh();
        $this->assertEquals('active', $pendingUser->status);
        $this->assertTrue($pendingUser->is_active);

        $this->assertDatabaseHas('password_setup_tokens', [
            'user_id' => $pendingUser->id,
            'used_at' => null,
        ]);

        Mail::assertQueued(ApprovalNotificationMail::class, function ($mail) use ($pendingUser) {
            return $mail->hasTo($pendingUser->email) && $mail->status === 'approved';
        });
    }
}
