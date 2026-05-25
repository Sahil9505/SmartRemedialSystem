<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CapacityBuildingPlan;
use App\Services\CapacityBuildingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CapacityBuildingController extends Controller
{
    public function studentIndex(CapacityBuildingService $service)
    {
        $student = Auth::guard('student')->user();
        abort_unless($student, 403);

        $plan = $service->studentActivePlan($student);

        return view('student.capacity-building', [
            'student' => $student,
            'plan' => $plan,
        ]);
    }

    public function assign(Request $request, User $student, CapacityBuildingService $service)
    {
        // Teacher assigns a plan to a student

        $data = $request->validate([
            'goal' => 'required|string',
            'strategy' => 'nullable|string',
            'daily_activity' => 'nullable|string',
            'target_score' => 'nullable|integer',
            'deadline' => 'nullable|date',
        ]);

        $plan = $service->generateFor($student, $data['goal'] ?? 'General', $data);

        return redirect()->back()->with('status', 'Capacity building plan assigned.');
    }

    public function updateProgress(Request $request, CapacityBuildingPlan $plan, CapacityBuildingService $service)
    {
        $user = Auth::user();
        if (! ($user && $user->id === $plan->student_id)) {
            abort(403);
        }

        $data = $request->validate([
            'progress' => 'required|integer|min:0|max:100',
        ]);

        $service->updateProgress($plan, (int) $data['progress']);

        return response()->json(['success' => true]);
    }
}
