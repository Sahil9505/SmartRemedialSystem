<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAssignmentSubmissionRequest;
use App\Models\AssignmentSubmission;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AssignmentSubmissionController extends Controller
{
    public function update(UpdateAssignmentSubmissionRequest $request, AssignmentSubmission $submission, ActivityLogService $logs): RedirectResponse
    {
        $data = $request->validated();
        $data['reviewed_at'] = now();

        $submission->update($data);

        $logs->record('assignment.submission.reviewed', $submission, [
            'grade' => $submission->grade,
            'status' => $submission->status,
        ], $request);

        return back()->with('success', 'Submission reviewed successfully.');
    }
}
