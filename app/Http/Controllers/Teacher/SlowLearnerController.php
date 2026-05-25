<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Services\SlowLearnerService;
use Illuminate\View\View;

class SlowLearnerController extends Controller
{
    public function index(SlowLearnerService $service): View
    {
        $dashboard = $service->buildDashboard();

        return view('teacher.slow-learners.index', [
            'pageTitle' => 'Slow Learner Dashboard',
            'roleLabel' => 'Teacher analytics',
            'summaryText' => 'Identify students who need intervention by combining marks, attendance, and assignment performance into a single risk score.',
            'statCards' => [
                ['label' => 'Students tracked', 'value' => count($dashboard['students'])],
                ['label' => 'Slow learners', 'value' => $dashboard['slowLearnerCount']],
                ['label' => 'Average score', 'value' => number_format($dashboard['averageScore'], 1) . '%'],
                ['label' => 'Good performers', 'value' => $dashboard['goodCount']],
            ],
        ] + $dashboard + ['chartTitle' => 'Slow learner risk trend']);
    }
}
