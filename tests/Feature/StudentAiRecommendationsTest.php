<?php

namespace Tests\Feature;

use App\Models\AttendanceRecord;
use App\Models\PerformanceRecord;
use App\Models\Subject;
use App\Models\User;
use App\Services\AttendanceAnalysisService;
use App\Services\StudentInsightsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAiRecommendationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_builds_dbms_specific_guidance(): void
    {
        $student = $this->createStudent();
        $dbms = $this->createSubject('DBMS', 'CSE402');
        $os = $this->createSubject('Operating Systems', 'CSE404');

        $this->seedPerformanceRecord($student, $dbms, PerformanceRecord::CATEGORY_MARKS, 32, 100, '2026-03-01');
        $this->seedPerformanceRecord($student, $dbms, PerformanceRecord::CATEGORY_ATTENDANCE, 68, 100, '2026-03-02');
        $this->seedPerformanceRecord($student, $dbms, PerformanceRecord::CATEGORY_ASSIGNMENT, 55, 100, '2026-03-03');
        $this->seedPerformanceRecord($student, $dbms, PerformanceRecord::CATEGORY_QUIZ, 42, 100, '2026-03-04');

        $this->seedPerformanceRecord($student, $os, PerformanceRecord::CATEGORY_MARKS, 84, 100, '2026-03-01');
        $this->seedPerformanceRecord($student, $os, PerformanceRecord::CATEGORY_ATTENDANCE, 88, 100, '2026-03-02');
        $this->seedPerformanceRecord($student, $os, PerformanceRecord::CATEGORY_ASSIGNMENT, 81, 100, '2026-03-03');
        $this->seedPerformanceRecord($student, $os, PerformanceRecord::CATEGORY_QUIZ, 79, 100, '2026-03-04');

        $dashboard = app(StudentInsightsService::class)->buildDashboard($student);

        $dbmsCard = collect($dashboard['quickRecommendations'])->first(fn (array $card) => ($card['subject_name'] ?? null) === 'DBMS');

        $this->assertNotNull($dbmsCard);
        $this->assertSame('subject', $dbmsCard['type']);
        $this->assertStringContainsString('SQL', implode(' ', $dbmsCard['reasons']));
        $this->assertStringContainsString('2-3 weeks', $dbmsCard['expected_recovery_time']);
        $this->assertNotEmpty($dbmsCard['resources']);
        $this->assertStringContainsString('GeeksforGeeks DBMS', collect($dbmsCard['resources'])->pluck('title')->implode(' | '));
    }

    public function test_dashboard_highlights_low_attendance_quiz_and_improving_trend(): void
    {
        $student = $this->createStudent();
        $dbms = $this->createSubject('DBMS', 'CSE402');

        $this->seedPerformanceRecord($student, $dbms, PerformanceRecord::CATEGORY_MARKS, 38, 100, '2026-02-01');
        $this->seedPerformanceRecord($student, $dbms, PerformanceRecord::CATEGORY_MARKS, 44, 100, '2026-02-10');
        $this->seedPerformanceRecord($student, $dbms, PerformanceRecord::CATEGORY_MARKS, 67, 100, '2026-03-10');
        $this->seedPerformanceRecord($student, $dbms, PerformanceRecord::CATEGORY_MARKS, 78, 100, '2026-04-10');
        $this->seedPerformanceRecord($student, $dbms, PerformanceRecord::CATEGORY_QUIZ, 46, 100, '2026-04-11');
        $this->seedAttendanceRecord($student, $dbms, 18, 30, '2026-04-12');

        $dashboard = app(StudentInsightsService::class)->buildDashboard($student);

        $attendanceCard = collect($dashboard['quickRecommendations'])->first(fn (array $card) => ($card['type'] ?? null) === 'attendance');
        $quizCard = collect($dashboard['quickRecommendations'])->first(fn (array $card) => ($card['type'] ?? null) === 'quiz');
        $trendCard = collect($dashboard['quickRecommendations'])->first(fn (array $card) => ($card['type'] ?? null) === 'trend');

        $this->assertNotNull($attendanceCard);
        $this->assertStringContainsString('next 5 consecutive lectures', implode(' ', $attendanceCard['strategy']));
        $this->assertNotNull($quizCard);
        $this->assertStringContainsString('MCQs', implode(' ', $quizCard['strategy']));
        $this->assertNotNull($trendCard);
        $this->assertStringContainsString('improving', strtolower($trendCard['summary']));
    }

    public function test_attendance_service_generates_chatgpt_style_remedial_plan(): void
    {
        $student = $this->createStudent();
        $dbms = $this->createSubject('DBMS', 'CSE402');

        $this->seedAttendanceRecord($student, $dbms, 12, 30, '2026-04-12');
        $this->seedAttendanceRecord($student, $dbms, 10, 30, '2026-04-18');

        app(AttendanceAnalysisService::class)->generateAttendanceRecommendations($student->id);

        $this->assertDatabaseHas('ai_recommendations', [
            'student_id' => $student->id,
            'recommendation_type' => 'attendance',
            'title' => 'Attendance recovery sprint',
        ]);

        $latest = \App\Models\AIRecommendation::query()
            ->where('student_id', $student->id)
            ->where('recommendation_type', 'attendance')
            ->latest('id')
            ->first();

        $this->assertNotNull($latest);
        $this->assertStringContainsString('next 5 consecutive lectures', $latest->action_steps[0]);
        $this->assertStringContainsString('continuity', $latest->description);
    }

    public function test_student_pages_render_resource_links_and_expandable_guidance(): void
    {
        $student = $this->createStudent();
        $dbms = $this->createSubject('DBMS', 'CSE402');

        $this->seedPerformanceRecord($student, $dbms, PerformanceRecord::CATEGORY_MARKS, 30, 100, '2026-03-01');
        $this->seedPerformanceRecord($student, $dbms, PerformanceRecord::CATEGORY_ATTENDANCE, 64, 100, '2026-03-02');
        $this->seedPerformanceRecord($student, $dbms, PerformanceRecord::CATEGORY_ASSIGNMENT, 52, 100, '2026-03-03');
        $this->seedPerformanceRecord($student, $dbms, PerformanceRecord::CATEGORY_QUIZ, 41, 100, '2026-03-04');

        $this->actingAs($student, 'student');

        \Illuminate\Support\Facades\Http::fake([
            'https://api.anthropic.com/*' => \Illuminate\Support\Facades\Http::response([
                'content' => [
                    [
                        'type' => 'text',
                        'text' => json_encode([
                            [
                                'type' => 'subject',
                                'title' => 'DBMS SQL queries recovery',
                                'summary' => 'Your DBMS concepts need a sharper revision rhythm.',
                                'reasons' => ['SQL query practice is low', 'Normalization concepts are unclear'],
                                'strategy' => ['Practice 10 SQL queries daily.', 'Use active recall with SQL snippets.'],
                                'daily_goal' => 'Solve 5 SQL queries daily.',
                                'revision_technique' => 'Trace query execution plan.',
                                'expected_recovery_time' => '2-3 weeks',
                                'priority' => 'high',
                                'subject_name' => 'DBMS',
                                'resources' => [
                                    [
                                        'title' => 'Gate Smashers DBMS Playlist',
                                        'type' => 'YouTube playlist',
                                        'badge' => 'Video',
                                        'url' => 'https://www.youtube.com/results?search_query=Gate+Smashers+DBMS+playlist',
                                        'description' => 'Concept-first DBMS walkthroughs.'
                                    ],
                                    [
                                        'title' => 'HackerRank SQL',
                                        'type' => 'Practice website',
                                        'badge' => 'Practice',
                                        'url' => 'https://www.hackerrank.com/domains/sql',
                                        'description' => 'Daily SQL drills.'
                                    ]
                                ]
                            ]
                        ])
                    ]
                ]
            ], 200)
        ]);

        $recommendationsResponse = $this->get(route('student.recommendations'));
        $recommendationsResponse->assertOk();
        $recommendationsResponse->assertSee('Expand coaching notes', false);
        $recommendationsResponse->assertSee('DBMS', false);
        $recommendationsResponse->assertSee('Open study resources', false);

        $resourcesResponse = $this->get(route('student.resources'));
        $resourcesResponse->assertOk();
        $resourcesResponse->assertSee('Gate Smashers DBMS Playlist', false);
        $resourcesResponse->assertSee('HackerRank SQL', false);
        $resourcesResponse->assertSee('Open resource', false);
    }

    private function createStudent(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_STUDENT,
            'name' => 'Test Student',
            'email' => fake()->unique()->safeEmail(),
        ]);
    }

    private function createSubject(string $name, string $code): Subject
    {
        return Subject::query()->create([
            'name' => $name,
            'code' => $code,
            'semester' => 5,
            'credits' => 4,
            'description' => $name . ' course',
        ]);
    }

    private function seedPerformanceRecord(User $student, Subject $subject, string $category, float $score, float $maxScore, string $date): PerformanceRecord
    {
        return PerformanceRecord::query()->create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'category' => $category,
            'score' => $score,
            'max_score' => $maxScore,
            'recorded_at' => $date,
            'notes' => $category . ' signal',
        ]);
    }

    private function seedAttendanceRecord(User $student, Subject $subject, int $attended, int $total, string $date): AttendanceRecord
    {
        return AttendanceRecord::query()->create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'attended_classes' => $attended,
            'total_classes' => $total,
            'recorded_at' => $date,
            'notes' => 'Attendance signal',
        ]);
    }

    public function test_remedial_task_creation_dispatches_guardian_notification(): void
    {
        \Illuminate\Support\Facades\Queue::fake();

        $teacher = User::factory()->create(['role' => User::ROLE_TEACHER]);
        $student = $this->createStudent();
        
        \App\Models\Student::create([
            'user_id' => $student->id,
            'roll_number' => 'STU123',
            'guardian_name' => 'Guardian Name',
            'guardian_contact' => '1234567890',
            'guardian_email' => 'guardian@test.com',
        ]);

        $dbms = $this->createSubject('DBMS', 'CSE402');

        $this->actingAs($teacher);

        $response = $this->post(route('remedial-supports.store'), [
            'student_id' => $student->id,
            'subject_id' => $dbms->id,
            'task_title' => 'SQL Joins Practice',
            'task_details' => 'Complete 10 query exercises.',
            'recommendation' => 'Needs practical practice.',
            'status' => 'assigned',
            'due_date' => now()->addDays(7)->toDateString(),
        ]);

        $response->assertRedirect();
        
        \Illuminate\Support\Facades\Queue::assertPushed(\App\Jobs\NotifyGuardianJob::class, function ($job) use ($student) {
            $reflector = new \ReflectionClass($job);
            $studentProp = $reflector->getProperty('student');
            $studentProp->setAccessible(true);
            $jobStudent = $studentProp->getValue($job);

            $typeProp = $reflector->getProperty('alertType');
            $typeProp->setAccessible(true);
            $jobType = $typeProp->getValue($job);

            return $jobStudent->id === $student->id && $jobType === 'remedial_task';
        });
    }

    public function test_guardian_alert_job_sends_email(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $student = $this->createStudent();
        
        \App\Models\Student::create([
            'user_id' => $student->id,
            'roll_number' => 'STU1234',
            'guardian_name' => 'Mr. Parent',
            'guardian_contact' => '9876543210',
            'guardian_email' => 'parent@test.com',
        ]);

        $job = new \App\Jobs\NotifyGuardianJob($student, 'slow_learner');
        $job->handle(app(\App\Services\StudentInsightsService::class));

        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\GuardianAlertMail::class, function ($mail) {
            return $mail->hasTo('parent@test.com');
        });
    }
}