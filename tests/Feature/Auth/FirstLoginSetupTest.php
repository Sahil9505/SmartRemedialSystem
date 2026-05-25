<?php

namespace Tests\Feature\Auth;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FirstLoginSetupTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/setup/password');
        $response->assertRedirect('/login');

        $response = $this->get('/setup/profile');
        $response->assertRedirect('/login');
    }

    public function test_user_needing_password_change_sees_dashboard_banner(): void
    {
        $student = User::factory()->needsPasswordChange()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student, 'student')->get('/student/dashboard');
        $response->assertOk();
        $response->assertSee('Please update your password');
    }

    public function test_password_can_be_updated_with_strength_validation(): void
    {
        $student = User::factory()->needsPasswordChange()->create([
            'role' => User::ROLE_STUDENT,
            'password' => Hash::make('password'),
        ]);

        // Fail validation (no uppercase, no number)
        $response = $this->actingAs($student, 'student')->post('/setup/password', [
            'current_password' => 'password',
            'password' => 'weakpass',
            'password_confirmation' => 'weakpass',
        ]);
        $response->assertSessionHasErrors(['password']);

        // Success password change
        $response = $this->actingAs($student, 'student')->post('/setup/password', [
            'current_password' => 'password',
            'password' => 'StrongPassword123',
            'password_confirmation' => 'StrongPassword123',
        ]);

        $response->assertRedirect(route('setup.profile'));
        $student->refresh();
        $this->assertFalse($student->must_change_password);
        $this->assertTrue(Hash::check('StrongPassword123', $student->password));
    }

    public function test_admin_created_user_can_bypass_current_password_requirement(): void
    {
        $teacher = User::factory()->needsPasswordChange()->create([
            'role' => User::ROLE_TEACHER,
            'password' => Hash::make('password'),
        ]);

        // Email OTP is missing (signifying admin-created)
        $response = $this->actingAs($teacher, 'teacher')->post('/setup/password', [
            'current_password' => 'admin-bypass',
            'password' => 'SecurePass987',
            'password_confirmation' => 'SecurePass987',
        ]);

        $response->assertRedirect(route('setup.profile'));
        $teacher->refresh();
        $this->assertFalse($teacher->must_change_password);
        $this->assertTrue(Hash::check('SecurePass987', $teacher->password));
    }

    public function test_user_needing_profile_completion_is_redirected_to_profile_setup(): void
    {
        $student = User::factory()->needsProfileSetup()->create([
            'role' => User::ROLE_STUDENT,
        ]);

        $response = $this->actingAs($student, 'student')->get('/student/dashboard');
        $response->assertRedirect(route('setup.profile'));
    }

    public function test_student_can_complete_profile(): void
    {
        Storage::fake('public');

        $student = User::factory()->needsProfileSetup()->create([
            'role' => User::ROLE_STUDENT,
        ]);
        $student->studentProfile()->create([
            'roll_number' => 'S12345',
        ]);

        $avatar = UploadedFile::fake()->image('avatar.jpg');

        $response = $this->actingAs($student, 'student')->post('/setup/profile', [
            'avatar' => $avatar,
            'phone' => '1234567890',
            'date_of_birth' => '2005-05-15',
            'class_name' => 'Grade 11',
            'section' => 'A',
            'guardian_name' => 'John Doe',
            'guardian_contact' => '9876543210',
        ]);

        $response->assertRedirect(route('dashboard'));

        $student->refresh();
        $this->assertTrue($student->profile_completed);
        $this->assertEquals('1234567890', $student->phone);
        $this->assertEquals('2005-05-15', $student->date_of_birth);
        $this->assertEquals('Grade 11', $student->class_name);
        $this->assertEquals('A', $student->section);
        $this->assertNotNull($student->avatar_path);
        Storage::disk('public')->assertExists($student->avatar_path);

        $profile = $student->studentProfile;
        $this->assertEquals('John Doe', $profile->guardian_name);
        $this->assertEquals('9876543210', $profile->guardian_contact);
    }

    public function test_teacher_can_complete_profile_with_subject_assignments(): void
    {
        $teacher = User::factory()->needsProfileSetup()->create([
            'role' => User::ROLE_TEACHER,
        ]);
        $teacher->teacherProfile()->create([
            'employee_code' => 'T1001',
        ]);

        $subject1 = Subject::create([
            'name' => 'Math',
            'code' => 'MATH101',
            'semester' => 1,
            'credits' => 4,
        ]);

        $subject2 = Subject::create([
            'name' => 'Science',
            'code' => 'SCI101',
            'semester' => 1,
            'credits' => 3,
        ]);

        $response = $this->actingAs($teacher, 'teacher')->post('/setup/profile', [
            'phone' => '9998887770',
            'date_of_birth' => '1985-10-10',
            'qualifications' => 'Ph.D in Education',
            'bio' => 'Passionate about teaching.',
            'subjects' => [$subject1->id, $subject2->id],
        ]);

        $response->assertRedirect(route('dashboard'));

        $teacher->refresh();
        $this->assertTrue($teacher->profile_completed);
        $this->assertEquals('Ph.D in Education', $teacher->teacherProfile->qualifications);
        $this->assertEquals('Passionate about teaching.', $teacher->bio);

        $this->assertEquals($teacher->id, $subject1->refresh()->teacher_id);
        $this->assertEquals($teacher->id, $subject2->refresh()->teacher_id);
    }
}
