<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubjectRequest;
use App\Http\Requests\UpdateSubjectRequest;
use App\Models\Subject;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $viewer = $request->user();
        $query = Subject::query()->with(['teacher'])->withCount(['performanceRecords', 'remedialPlans', 'remedialSupports']);

        if ($viewer?->isTeacher()) {
            $query->where('teacher_id', $viewer->id);
        }

        if ($request->filled('search')) {
            $search = '%'.$request->string('search').'%';
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', $search)
                    ->orWhere('code', 'like', $search);
            });
        }

        $subjects = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('subjects.index', [
            'subjects' => $subjects,
            'search' => $request->string('search')->toString(),
            'routeBase' => $request->routeIs('teacher.subjects.*') ? 'teacher.subjects' : 'subjects',
            'isTeacher' => $viewer?->isTeacher() ?? false,
        ]);
    }

    public function create(): View
    {
        return view('subjects.create', [
            'teachers' => User::query()->where('role', User::ROLE_TEACHER)->orderBy('name')->get(),
            'isTeacher' => auth()->user()?->isTeacher() ?? false,
            'routeBase' => request()->routeIs('teacher.subjects.*') ? 'teacher.subjects' : 'subjects',
        ]);
    }

    public function store(StoreSubjectRequest $request, ActivityLogService $logs)
    {
        $data = $request->validated();
        $viewer = $request->user();

        if ($viewer?->isTeacher()) {
            $data['teacher_id'] = $viewer->id;
        }

        $subject = Subject::create($data);
        $logs->record('subject.created', $subject, ['code' => $subject->code], $request);

        return redirect()->route($request->routeIs('teacher.subjects.*') ? 'teacher.subjects.index' : 'subjects.index')
            ->with('success', 'Subject created successfully.');
    }

    public function edit(Subject $subject): View
    {
        abort_unless(auth()->user()?->isAdmin() || $subject->teacher_id === auth()->id(), 403);

        return view('subjects.edit', [
            'subject' => $subject->load('teacher'),
            'teachers' => User::query()->where('role', User::ROLE_TEACHER)->orderBy('name')->get(),
            'isTeacher' => auth()->user()?->isTeacher() ?? false,
            'routeBase' => request()->routeIs('teacher.subjects.*') ? 'teacher.subjects' : 'subjects',
        ]);
    }

    public function update(UpdateSubjectRequest $request, Subject $subject, ActivityLogService $logs)
    {
        abort_unless(auth()->user()?->isAdmin() || $subject->teacher_id === auth()->id(), 403);

        $data = $request->validated();
        if (auth()->user()?->isTeacher()) {
            $data['teacher_id'] = auth()->id();
        }

        $subject->update($data);
        $logs->record('subject.updated', $subject, ['code' => $subject->code], $request);

        return redirect()->route($request->routeIs('teacher.subjects.*') ? 'teacher.subjects.index' : 'subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject, Request $request, ActivityLogService $logs)
    {
        abort_unless(auth()->user()?->isAdmin() || $subject->teacher_id === auth()->id(), 403);

        $metadata = ['code' => $subject->code, 'name' => $subject->name];
        $subject->delete();
        $logs->record('subject.deleted', null, $metadata, $request);

        return redirect()->route($request->routeIs('teacher.subjects.*') ? 'teacher.subjects.index' : 'subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }
}