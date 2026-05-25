<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Tests\TestCase;

class NotificationPolishTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_notifications_index()
    {
        $user = User::factory()->create(['role' => User::ROLE_STUDENT, 'status' => 'approved']);

        $response = $this->actingAs($user)->get(route('notifications.index'));

        $response->assertStatus(200);
        $response->assertViewIs('notifications.index');
        $response->assertViewHas('currentFilter', 'all');
    }

    public function test_user_can_filter_notifications()
    {
        $user = User::factory()->create(['role' => User::ROLE_TEACHER, 'status' => 'approved']);

        $response = $this->actingAs($user)->get(route('notifications.index', ['filter' => 'slow_learner_flagged']));

        $response->assertStatus(200);
        $response->assertViewHas('currentFilter', 'slow_learner_flagged');
    }

    public function test_user_can_delete_notification()
    {
        $user = User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => 'approved']);
        
        $notification = DatabaseNotification::create([
            'id' => '11111111-1111-1111-1111-111111111111',
            'type' => 'App\Notifications\SlowLearnerFlagged',
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
            'data' => [
                'type' => 'slow_learner_flagged',
                'title' => 'Student Flagged',
                'message' => 'Attendance is critical',
                'route_url' => '#'
            ],
            'read_at' => null
        ]);

        $response = $this->actingAs($user)->delete(route('notifications.destroy', $notification->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('notifications', [
            'id' => $notification->id
        ]);
    }
}
