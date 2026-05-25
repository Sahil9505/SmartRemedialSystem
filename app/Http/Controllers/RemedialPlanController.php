<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRemedialPlanRequest;
use App\Http\Requests\UpdateRemedialPlanRequest;
use App\Models\RemedialPlan;
use App\Models\Subject;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RemedialPlanController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(auth()->user()?->isTeacher() || auth()->user()?->isAdmin(), 403);

        $query = RemedialPlan::query()->with(['student', 'subject', 'reviewer'])->latest();

        if ($request->filled('search')) {
            $search = '%'.$request->string('search').'%';
            $query->whereHas('student', function ($builder) use ($search) {
                $builder->where('name', 'like', $search)->orWhere('email', 'like', $search);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $plans = $query->paginate(10)->withQueryString();

        return view('remedial-plans.index', [
            'plans' => $plans,
            'search' => $request->string('search')->toString(),
            'status' => $request->string('status')->toString(),
        ]);
    }

    public function create(): View
    {
        abort_unless(auth()->user()?->isTeacher() || auth()->user()?->isAdmin(), 403);

        return view('remedial-plans.create', [
            'students' => User::query()->where('role', User::ROLE_STUDENT)->orderBy('name')->get(),
            'subjects' => Subject::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreRemedialPlanRequest $request, ActivityLogService $logs)
    {
        $plan = RemedialPlan::create([
            ...$request->validated(),
            'reviewed_by' => auth()->id(),
        ]);

        if ($plan->status === 'completed') {
            $plan->update(['completed_at' => now()]);
        }

        $logs->record('remedial-plan.created', $plan, ['status' => $plan->status], $request);

        return redirect()->route('teacher.remedial-plans.index')->with('success', 'Remedial plan created successfully.');
    }

    public function edit(RemedialPlan $remedialPlan): View
    {
        abort_unless(auth()->user()?->isTeacher() || auth()->user()?->isAdmin(), 403);

        return view('remedial-plans.edit', [
            'plan' => $remedialPlan->load(['student', 'subject']),
            'students' => User::query()->where('role', User::ROLE_STUDENT)->orderBy('name')->get(),
            'subjects' => Subject::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateRemedialPlanRequest $request, RemedialPlan $remedialPlan, ActivityLogService $logs)
    {
        $data = $request->validated();

        if (($data['status'] ?? $remedialPlan->status) === 'completed' && ! $remedialPlan->completed_at) {
            $data['completed_at'] = now();
        }

        $remedialPlan->update($data);
        $logs->record('remedial-plan.updated', $remedialPlan, ['status' => $remedialPlan->status], $request);

        return redirect()->route('teacher.remedial-plans.index')->with('success', 'Remedial plan updated successfully.');
    }

    public function destroy(RemedialPlan $remedialPlan, Request $request, ActivityLogService $logs)
    {
        abort_unless(auth()->user()?->isTeacher() || auth()->user()?->isAdmin(), 403);

        $metadata = ['student_id' => $remedialPlan->student_id, 'subject_id' => $remedialPlan->subject_id];
        $remedialPlan->delete();
        $logs->record('remedial-plan.deleted', null, $metadata, $request);

        return redirect()->route('teacher.remedial-plans.index')->with('success', 'Remedial plan deleted successfully.');
    }
}