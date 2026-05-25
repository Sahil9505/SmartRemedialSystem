<?php

namespace Tests\Feature\Auth;

use App\Mail\ApprovalNotificationMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminApprovalTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $studentApplicant;
    private User $teacherApplicant;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => 'active',
        ]);

        $this->studentApplicant = User::factory()->create([
            'role' => User::ROLE_STUDENT,
            'status' => 'pending',
            'is_active' => false,
        ]);

        $this->teacherApplicant = User::factory()->create([
            'role' => User::ROLE_TEACHER,
            'status' => 'pending',
            'is_active' => false,
        ]);
    }

    public function test_admin_can_access_approvals_index(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.approvals.index'));

        $response->assertStatus(200);
        $response->assertSee('Registration Approvals');
        $response->assertSee($this->studentApplicant->name);
        $response->assertSee($this->teacherApplicant->name);
    }

    public function test_admin_can_filter_approvals(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.approvals.index', ['filter' => 'students']));

        $response->assertStatus(200);
        $response->assertSee($this->studentApplicant->name);
        $response->assertDontSee($this->teacherApplicant->name);
    }

    public function test_non_admin_cannot_access_approvals(): void
    {
        $response = $this->actingAs($this->studentApplicant, 'student')->get(route('admin.approvals.index'));
        $response->assertForbidden();

        $response = $this->actingAs($this->studentApplicant, 'student')
            ->post(route('admin.approvals.approve', $this->teacherApplicant));
        $response->assertForbidden();
    }

    public function test_admin_can_approve_application(): void
    {
        Mail::fake();

        $response = $this->actingAs($this->admin, 'admin')
            ->post(route('admin.approvals.approve', $this->studentApplicant));

        $response->assertRedirect(route('admin.approvals.index'));
        $response->assertSessionHas('success');

        $this->studentApplicant->refresh();
        $this->assertEquals('active', $this->studentApplicant->status);
        $this->assertTrue($this->studentApplicant->is_active);

        Mail::assertQueued(ApprovalNotificationMail::class, function ($mail) {
            return $mail->hasTo($this->studentApplicant->email) && $mail->status === 'approved';
        });

        $this->assertDatabaseHas('activity_logs', [
            'actor_id' => $this->admin->id,
            'action' => 'admin.approval.approve',
            'target_type' => User::class,
            'target_id' => $this->studentApplicant->id,
        ]);
    }

    public function test_admin_can_reject_application_with_reason(): void
    {
        Mail::fake();

        $response = $this->actingAs($this->admin, 'admin')
            ->post(route('admin.approvals.reject', $this->studentApplicant), [
                'reason' => 'Invalid student documentation provided.',
            ]);

        $response->assertRedirect(route('admin.approvals.index'));

        $this->studentApplicant->refresh();
        $this->assertEquals('rejected', $this->studentApplicant->status);
        $this->assertFalse($this->studentApplicant->is_active);

        Mail::assertQueued(ApprovalNotificationMail::class, function ($mail) {
            return $mail->hasTo($this->studentApplicant->email)
                && $mail->status === 'rejected'
                && $mail->reason === 'Invalid student documentation provided.';
        });

        $this->assertDatabaseHas('activity_logs', [
            'actor_id' => $this->admin->id,
            'action' => 'admin.approval.reject',
        ]);
    }

    public function test_admin_can_request_additional_information(): void
    {
        Mail::fake();

        $response = $this->actingAs($this->admin, 'admin')
            ->post(route('admin.approvals.request-info', $this->studentApplicant), [
                'message' => 'Please provide a copy of your student ID card.',
            ]);

        $response->assertRedirect(route('admin.approvals.index'));

        $this->studentApplicant->refresh();
        $this->assertEquals('info_requested', $this->studentApplicant->status);

        Mail::assertQueued(ApprovalNotificationMail::class, function ($mail) {
            return $mail->hasTo($this->studentApplicant->email)
                && $mail->status === 'info_requested'
                && $mail->reason === 'Please provide a copy of your student ID card.';
        });

        $this->assertDatabaseHas('activity_logs', [
            'actor_id' => $this->admin->id,
            'action' => 'admin.approval.request_info',
        ]);
    }

    public function test_admin_can_bulk_approve_applications(): void
    {
        Mail::fake();

        $response = $this->actingAs($this->admin, 'admin')
            ->post(route('admin.approvals.bulk'), [
                'ids' => [$this->studentApplicant->id, $this->teacherApplicant->id],
                'action' => 'approve',
            ]);

        $response->assertRedirect(route('admin.approvals.index'));

        $this->studentApplicant->refresh();
        $this->teacherApplicant->refresh();

        $this->assertEquals('active', $this->studentApplicant->status);
        $this->assertEquals('active', $this->teacherApplicant->status);

        Mail::assertQueued(ApprovalNotificationMail::class, 2);
    }

    public function test_admin_can_bulk_reject_applications(): void
    {
        Mail::fake();

        $response = $this->actingAs($this->admin, 'admin')
            ->post(route('admin.approvals.bulk'), [
                'ids' => [$this->studentApplicant->id, $this->teacherApplicant->id],
                'action' => 'reject',
                'reason' => 'Invalid bulk applications.',
            ]);

        $response->assertRedirect(route('admin.approvals.index'));

        $this->studentApplicant->refresh();
        $this->teacherApplicant->refresh();

        $this->assertEquals('rejected', $this->studentApplicant->status);
        $this->assertEquals('rejected', $this->teacherApplicant->status);

        Mail::assertQueued(ApprovalNotificationMail::class, 2);
    }
}
