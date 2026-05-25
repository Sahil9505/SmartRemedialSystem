<?php

namespace App\Services;

use App\Models\PerformanceRecord;
use App\Models\RemedialSupport;
use App\Models\User;
use Illuminate\Support\Collection;
use App\Services\SlowLearnerService;
use App\Services\WeakSubjectAnalysisService;
use App\Services\AttendanceAnalysisService;

class ReportService
{
    public function studentPerformance(User $viewer): array
    {
        $students = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->with(['performanceRecords.subject'])
            ->when($viewer->isStudent(), fn ($query) => $query->whereKey($viewer->id))
            ->orderBy('name')
            ->get();

        return [
            'title' => 'Student Performance Report',
            'subtitle' => 'Marks, attendance, assignments and quiz performance overview',
            'rows' => $students->map(fn (User $student) => $this->studentSummary($student))->all(),
        ];
    }

    public function slowLearnerReport(): array
    {
        $analysis = app(SlowLearnerService::class)->buildDashboard();

        return [
            'title' => 'Slow Learner Report',
            'subtitle' => 'Students scoring below the intervention threshold',
            'rows' => $analysis['slowLearners'],
            'averageScore' => $analysis['averageScore'],
            'totalStudents' => count($analysis['students']),
        ];
    }

    public function attendanceReport(): array
    {
        $students = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->with(['attendanceRecords.subject'])
            ->orderBy('name')
            ->get();

        $rows = $students->map(fn (User $student) => $this->attendanceSummary($student))->values()->all();

        return [
            'title' => 'Attendance Report',
            'subtitle' => 'Attendance percentages and monitoring summary',
            'rows' => $rows,
            'averageAttendance' => round((float) collect($rows)->avg('attendance'), 1),
            'overallAttendance' => round((float) collect($rows)->avg('overall_attendance'), 1),
        ];
    }

    public function remedialProgressReport(): array
    {
        $supports = RemedialSupport::query()->with(['student', 'subject', 'creator'])->latest()->get();

        return [
            'title' => 'Remedial Progress Report',
            'subtitle' => 'Support tasks, resources, quiz assignments, and completion tracking',
            'rows' => $supports->map(fn (RemedialSupport $support) => [
                'student_name' => $support->student?->name ?? 'Unknown learner',
                'subject_name' => $support->subject?->name ?? 'Unknown subject',
                'task_title' => $support->task_title,
                'status' => $support->status,
                'progress_percent' => $support->progress_percent,
                'due_date' => $support->due_date?->format('M d, Y') ?? 'Not set',
                'completed_at' => $support->completed_at?->format('M d, Y') ?? 'Not completed',
                'recommendation' => $support->recommendation,
            ])->values()->all(),
        ];
    }

    private function studentSummary(User $student): array
    {
        $records = $student->performanceRecords->groupBy('category');
        $marks = $this->categoryAverage($records, PerformanceRecord::CATEGORY_MARKS);
        $attendance = $this->categoryAverage($records, PerformanceRecord::CATEGORY_ATTENDANCE);
        $assignments = $this->categoryAverage($records, PerformanceRecord::CATEGORY_ASSIGNMENT);
        $quizzes = $this->categoryAverage($records, PerformanceRecord::CATEGORY_QUIZ);
        $performanceScore = app(SlowLearnerService::class)->calculatePerformanceScore($marks, $attendance, $assignments);
        $weakSubjects = app(WeakSubjectAnalysisService::class)->detectWeakSubjects($student->performanceRecords);

        return [
            'student_name' => $student->name,
            'class_name' => $student->class_name ?? 'Unassigned',
            'marks' => $marks,
            'attendance' => $attendance,
            'assignments' => $assignments,
            'quizzes' => $quizzes,
            'score' => $performanceScore,
            'status' => app(SlowLearnerService::class)->statusForScore($performanceScore),
            'weak_subject_text' => collect($weakSubjects)->pluck('subject_name')->implode(', ') ?: 'No weak subjects detected',
        ];
    }

    private function attendanceSummary(User $student): array
    {
        $attendanceService = app(AttendanceAnalysisService::class);
        $attendance = $attendanceService->calculateOverallAttendance($student->id);
        $subjectAttendance = $attendanceService->getSubjectWiseAttendance($student->id);

        return [
            'student_name' => $student->name,
            'class_name' => $student->class_name ?? 'Unassigned',
            'attendance' => $attendance,
            'overall_attendance' => $attendance,
            'status' => $attendanceService->buildStudentAttendanceAnalytics($student->id)['attendanceStatus'],
            'weak_subjects_text' => $subjectAttendance->filter(fn (array $subject) => $subject['attendance_percentage'] < 75)->pluck('subject_name')->implode(', ') ?: 'No weak subjects detected',
            'subjects' => $subjectAttendance->map(fn (array $subject) => [
                'subject_name' => $subject['subject_name'],
                'classes_attended' => $subject['attended_classes'],
                'total_classes' => $subject['total_classes'],
                'attendance_percentage' => $subject['attendance_percentage'],
                'risk_label' => $subject['risk_label'] ?? 'Healthy',
            ])->values()->all(),
        ];
    }

    private function categoryAverage(Collection $groupedRecords, string $category): float
    {
        $records = $groupedRecords->get($category, collect());

        return round((float) ($records->avg(fn (PerformanceRecord $record) => $record->percentage) ?? 0), 1);
    }
}
