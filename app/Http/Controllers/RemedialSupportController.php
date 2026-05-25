<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRemedialSupportRequest;
use App\Http\Requests\UpdateRemedialSupportRequest;
use App\Jobs\NotifyGuardianJob;
use App\Models\RemedialSupport;
use App\Models\User;
use App\Services\NotificationDispatchService;
use App\Services\WeakSubjectAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RemedialSupportController extends Controller
{
    public function index(Request $request, WeakSubjectAnalysisService $analysis): View
    {
        $viewer = $request->user();

        $query = RemedialSupport::query()->with(['student', 'subject', 'creator'])->latest();
        $baseQuery = clone $query;

        if ($viewer?->isStudent()) {
            $query->where('student_id', $viewer->id);
            $baseQuery->where('student_id', $viewer->id);
        }

        $supports = $query->paginate(8)->withQueryString();
        $weakAreas = $viewer?->isStudent() ? $analysis->analyzeStudent($viewer)['weak_subjects'] : $analysis->analyzeAllStudents();
        $statCards = [
            ['label' => 'Active tasks', 'value' => $baseQuery->count()],
            ['label' => 'Completed', 'value' => (clone $baseQuery)->where('status', 'completed')->count()],
            ['label' => 'In progress', 'value' => (clone $baseQuery)->where('status', 'in_progress')->count()],
            ['label' => 'Average progress', 'value' => round((float) ((clone $baseQuery)->avg('progress_percent') ?? 0), 1) . '%'],
        ];

        return view('remedial-supports.index', [
            'supports' => $supports,
            'weakAreas' => $weakAreas,
            'statCards' => $statCards,
            'pageTitle' => $viewer?->isStudent() ? 'My Remedial Support' : 'Remedial Support Management',
            'roleLabel' => $viewer?->isStudent() ? 'Student workspace' : 'Teacher workspace',
            'summaryText' => $viewer?->isStudent()
                ? 'Track your assigned tasks, progress, and learning resources.'
                : 'Assign targeted tasks, notes, quizzes, and recommendations for learners who need support.',
            'isTeacher' => $viewer?->isTeacher() ?? false,
            'isStudent' => $viewer?->isStudent() ?? false,
        ]);
    }

    public function create(WeakSubjectAnalysisService $analysis): View
    {
        abort_unless(auth()->user()?->isTeacher(), 403);

        return view('remedial-supports.create', [
            'students' => User::query()->where('role', User::ROLE_STUDENT)->orderBy('name')->get(),
            'subjects' => $analysis->subjectOptions(),
            'weakAreas' => $analysis->analyzeAllStudents(),
        ]);
    }

    public function store(StoreRemedialSupportRequest $request, WeakSubjectAnalysisService $analysis, NotificationDispatchService $notifications)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();
        $data['weak_subject_snapshot'] = $analysis->snapshotForStudent(User::findOrFail($data['student_id']));
        $data['resource_path'] = $request->file('resource_file')?->store('remedial-supports', 'public');
        unset($data['resource_file']);

        $support = RemedialSupport::create($data)->load(['student', 'subject', 'creator']);
        $notifications->remindRemedialTask($support);

        // Queue guardian email for the remedial task assignment
        if ($support->student) {
            NotifyGuardianJob::dispatch($support->student, 'remedial_task', [
                'task_title'   => $support->task_title,
                'task_details' => $support->task_details,
                'due_date'     => $support->due_date?->format('d M Y'),
            ]);
        }

        return redirect()->route('remedial-supports.index')->with('success', 'Remedial support task created and guardian notified.');
    }

    public function show(RemedialSupport $remedialSupport, WeakSubjectAnalysisService $analysis): View
    {
        $viewer = auth()->user();

        abort_unless($viewer && ($viewer->isTeacher() || $remedialSupport->student_id === $viewer->id), 403);

        $remedialSupport->load(['student', 'subject', 'creator']);

        return view('remedial-supports.show', [
            'support' => $remedialSupport,
            'recommendations' => $remedialSupport->weak_subject_snapshot['recommendations'] ?? $analysis->analyzeStudent($remedialSupport->student)['recommendations'],
        ]);
    }

    public function edit(RemedialSupport $remedialSupport, WeakSubjectAnalysisService $analysis): View
    {
        abort_unless(auth()->user()?->isTeacher(), 403);

        return view('remedial-supports.edit', [
            'support' => $remedialSupport->load(['student', 'subject']),
            'students' => User::query()->where('role', User::ROLE_STUDENT)->orderBy('name')->get(),
            'subjects' => $analysis->subjectOptions(),
        ]);
    }

    public function update(UpdateRemedialSupportRequest $request, RemedialSupport $remedialSupport, NotificationDispatchService $notifications)
    {
        $viewer = auth()->user();

        abort_unless($viewer && ($viewer->isTeacher() || $viewer->id === $remedialSupport->student_id), 403);

        $data = $request->validated();

        if ($viewer->isStudent()) {
            $data = array_intersect_key($data, array_flip(['progress_percent', 'student_notes', 'status']));
            if ($request->hasFile('student_attachment')) {
                if ($remedialSupport->student_attachment_path) {
                    Storage::disk('public')->delete($remedialSupport->student_attachment_path);
                }

                $data['student_attachment_path'] = $request->file('student_attachment')->store('remedial-supports/student-uploads', 'public');
            }
            if (($data['status'] ?? null) === 'completed') {
                $data['completed_at'] = now();
            }
        } else {
            $data['resource_path'] = $request->file('resource_file') ? $request->file('resource_file')->store('remedial-supports', 'public') : $remedialSupport->resource_path;
            unset($data['resource_file']);
            if (($data['status'] ?? null) === 'completed') {
                $data['completed_at'] = now();
            }
        }

        $remedialSupport->update($data);
        $remedialSupport->refresh()->load(['student', 'subject', 'creator']);

        if ($remedialSupport->student) {
            $notifications->remindRemedialTask($remedialSupport);
        }

        return redirect()->route('remedial-supports.show', $remedialSupport)->with('success', 'Remedial support updated successfully.');
    }

    public function destroy(RemedialSupport $remedialSupport)
    {
        abort_unless(auth()->user()?->isTeacher(), 403);

        if ($remedialSupport->resource_path) {
            Storage::disk('public')->delete($remedialSupport->resource_path);
        }

        $remedialSupport->delete();

        return redirect()->route('remedial-supports.index')->with('success', 'Remedial support deleted successfully.');
    }
}
