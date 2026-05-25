<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAssignmentSubmissionRequest;
use App\Models\AssignmentSubmission;
use App\Models\PerformanceRecord;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user('student');

        abort_unless($student, 403);

        $assignments = PerformanceRecord::query()
            ->with(['subject', 'creator', 'submissions' => fn ($q) => $q->where('student_id', $student->id)])
            ->where('category', PerformanceRecord::CATEGORY_ASSIGNMENT)
            ->orderByDesc('recorded_at')
            ->paginate(10)
            ->withQueryString();

        return view('student.assignments.index', [
            'assignments' => $assignments,
        ]);
    }

    public function submit(StoreAssignmentSubmissionRequest $request, PerformanceRecord $assignment, ActivityLogService $logs): RedirectResponse
    {
        abort_if($assignment->category !== PerformanceRecord::CATEGORY_ASSIGNMENT, 404);

        $student = $request->user('student');
        abort_unless($student, 403);
        $data = $request->validated();

        $submission = AssignmentSubmission::query()->firstOrNew([
            'assignment_record_id' => $assignment->id,
            'student_id' => $student->id,
        ]);

        if ($request->hasFile('submission_file')) {
            if ($submission->submission_file_path) {
                Storage::disk('public')->delete($submission->submission_file_path);
            }

            $submission->submission_file_path = $request->file('submission_file')->store('assignment-submissions', 'public');
        }

        $submission->student_comment = $data['student_comment'] ?? null;
        $submission->status = 'submitted';
        $submission->submitted_at = now();
        $submission->save();

        $logs->record('assignment.submitted', $submission, [
            'assignment_id' => $assignment->id,
        ], $request);

        return back()->with('success', 'Assignment submitted successfully.');
    }
}
