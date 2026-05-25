<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Intervention;
use App\Services\InterventionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InterventionController extends Controller
{
    public function teacherIndex(InterventionService $service)
    {
        $teacher = Auth::user();
        abort_unless($teacher && $teacher->isTeacher(), 403);

        $students = User::where('role', User::ROLE_STUDENT)->orderBy('name')->get();
        $interventions = Intervention::with('student', 'teacher')->orderByDesc('date')->paginate(12);

        return view('teacher.interventions', [
            'students' => $students,
            'interventions' => $interventions,
        ]);
    }

    public function store(Request $request, InterventionService $service)
    {
        $teacher = Auth::user();
        abort_unless($teacher && $teacher->isTeacher(), 403);

        $data = $request->validate([
            'student_id' => 'required|exists:users,id',
            'strategy' => 'required|string',
            'notes' => 'nullable|string',
            'date' => 'nullable|date',
        ]);

        $data['teacher_id'] = $teacher->id;

        $intervention = $service->createIntervention($data);

        return redirect()->back()->with('success', 'Intervention recorded');
    }

    public function recordImprovement(Request $request, InterventionService $service, Intervention $intervention)
    {
        $teacher = Auth::user();
        abort_unless($teacher && $teacher->isTeacher(), 403);

        $data = $request->validate([
            'improvement_score' => 'required|numeric|min:0|max:100',
            'status' => 'required|string',
        ]);

        $service->recordImprovement($intervention, (float) $data['improvement_score'], $data['status']);

        return redirect()->back()->with('success', 'Intervention updated');
    }
}
