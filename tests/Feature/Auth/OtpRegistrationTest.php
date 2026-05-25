<?php

namespace Tests\Feature\Auth;

use App\Mail\OtpVerificationMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OtpRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_register_and_receives_otp(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Jane Student',
            'email' => 'jane@example.com',
            'role' => User::ROLE_STUDENT,
            'class_name' => 'Class 10-A',
            'roll_number' => 'STU-123',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('verification.otp'));
        $this->assertGuest();

        $this->assertDatabaseHas('users', [
            'email' => 'jane@example.com',
            'role' => User::ROLE_STUDENT,
            'status' => 'pending',
            'class_name' => 'Class 10-A',
        ]);

        $user = User::where('email', 'jane@example.com')->first();
        $this->assertNotNull($user);

        $this->assertDatabaseHas('students', [
            'user_id' => $user->id,
            'roll_number' => 'STU-123',
        ]);

        $this->assertDatabaseHas('email_otps', [
            'email' => 'jane@example.com',
            'verified_at' => null,
        ]);

        Mail::assertQueued(OtpVerificationMail::class, function ($mail) {
            return $mail->hasTo('jane@example.com') && strlen($mail->otp) === 6;
        });
    }

    public function test_teacher_can_register_and_receives_otp(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Professor Green',
            'email' => 'green@example.com',
            'role' => User::ROLE_TEACHER,
            'employee_code' => 'TCH-99',
            'department' => 'Science',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('verification.otp'));
        $this->assertGuest();

        $this->assertDatabaseHas('users', [
            'email' => 'green@example.com',
            'role' => User::ROLE_TEACHER,
            'status' => 'pending',
        ]);

        $user = User::where('email', 'green@example.com')->first();
        $this->assertNotNull($user);

        $this->assertDatabaseHas('teachers', [
            'user_id' => $user->id,
            'employee_code' => 'TCH-99',
            'department' => 'Science',
        ]);

        Mail::assertQueued(OtpVerificationMail::class, function ($mail) {
            return $mail->hasTo('green@example.com') && strlen($mail->otp) === 6;
        });
    }

    public function test_can_verify_correct_otp(): void
    {
        $user = User::factory()->create([
            'email' => 'verify@example.com',
            'status' => 'pending',
        ]);

        DB::table('email_otps')->insert([
            'email' => 'verify@example.com',
            'otp' => '123456',
            'expires_at' => now()->addMinutes(15),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Put email in session
        $response = $this->withSession(['register_email' => 'verify@example.com'])
            ->post('/verify-otp', [
                'email' => 'verify@example.com',
                'otp' => '123456',
            ]);

        $response->assertRedirect(route('pending-approval'));

        $this->assertDatabaseHas('email_otps', [
            'email' => 'verify@example.com',
            'otp' => '123456',
        ]);

        $record = DB::table('email_otps')->where('email', 'verify@example.com')->first();
        $this->assertNotNull($record->verified_at);

        $user->refresh();
        $this->assertEquals('pending', $user->status);
    }

    public function test_incorrect_otp_fails_verification(): void
    {
        DB::table('email_otps')->insert([
            'email' => 'fail@example.com',
            'otp' => '123456',
            'expires_at' => now()->addMinutes(15),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->withSession(['register_email' => 'fail@example.com'])
            ->post('/verify-otp', [
                'otp' => '000000',
            ]);

        $response->assertSessionHasErrors(['otp']);
    }

    public function test_otp_resend_is_throttled(): void
    {
        Mail::fake();

        DB::table('email_otps')->insert([
            'email' => 'resend@example.com',
            'otp' => '111111',
            'expires_at' => now()->addMinutes(15),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Attempting to resend immediately should fail due to 60s throttle limit
        $response = $this->withSession(['register_email' => 'resend@example.com'])
            ->post('/verify-otp/resend');

        $response->assertSessionHasErrors(['resend']);
        Mail::assertNothingSent();
    }

    public function test_pending_user_cannot_login_and_redirects_to_pending_approval(): void
    {
        $user = User::factory()->create([
            'email' => 'pending@example.com',
            'password' => bcrypt('password'),
            'status' => 'pending',
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->post('/login', [
            'email' => 'pending@example.com',
            'password' => 'password',
            'guard' => 'student',
        ]);

        $response->assertRedirect(route('pending-approval'));
        $this->assertGuest();
    }

    public function test_suspended_user_cannot_login_and_fails_validation(): void
    {
        $user = User::factory()->create([
            'email' => 'suspended@example.com',
            'password' => bcrypt('password'),
            'status' => 'suspended',
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->post('/login', [
            'email' => 'suspended@example.com',
            'password' => 'password',
            'guard' => 'student',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }
}
