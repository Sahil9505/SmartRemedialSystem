<?php

namespace App\Http\Controllers;

use App\Services\DiagnosticQuizService;
use Illuminate\Support\Facades\Auth;

class DiagnosticAnalysisController extends Controller
{
    public function studentIndex(DiagnosticQuizService $service)
    {
        $student = Auth::guard('student')->user();
        abort_unless($student, 403);

        $analyses = \App\Models\DiagnosticAnalysis::where('student_id', $student->id)
            ->latest()
            ->get()
            ->groupBy('topic');

        // Prepare data for Chart.js
        $labels = $analyses->keys()->toArray();
        $scores = $analyses->map(fn($group) => round($group->first()->score,2))->values()->toArray();

        return view('student.diagnostic-analysis', [
            'analyses' => $analyses,
            'labels' => $labels,
            'scores' => $scores,
        ]);
    }
}
