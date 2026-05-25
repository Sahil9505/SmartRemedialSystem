<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\AttendanceRecord;
use App\Models\Mark;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use App\Models\PerformanceRecord;
use App\Services\ActivityLogService;
use App\Services\AttendanceAnalysisService;
use App\Services\MarksAnalysisService;
use App\Services\SlowLearnerService;
use App\Services\CapacityBuildingService;
use App\Services\InnovativeTeachingService;
use App\Services\InterventionService;
use App\Services\LearningStyleService;
use App\Services\RiskPredictionService;
use App\Services\WeakSubjectAnalysisService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, SlowLearnerService $slowLearnerService)
    {
        $routeBase = $request->routeIs('teacher.*') ? 'teacher.students' : 'students';

        // Build a query for student users and basic profile info. We'll compute
        // performance scores dynamically using the SlowLearnerService to ensure
        // the aggregated score reflects the latest synced PerformanceRecord data.
        $query = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->with(['studentProfile', 'performanceRecords']);

        if ($request->filled('search')) {
            $search = '%'.$request->string('search').'%';
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('name', 'like', $search)
                    ->orWhere('email', 'like', $search);
            });
        }

        if ($request->filled('class_name')) {
            $query->where('class_name', $request->string('class_name'));
        }

        if ($request->filled('subject_id')) {
            $query->whereHas('performanceRecords', function ($builder) use ($request) {
                $builder->where('subject_id', $request->integer('subject_id'));
            });
        }

        $performance = $request->string('performance');

        $sort = $request->string('sort')->toString() ?: 'name';
        $direction = $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc';

        if ($sort !== 'performance') {
            $query->orderByRaw(match ($sort) {
                'class' => 'class_name ' . $direction,
                'created' => 'users.created_at ' . $direction,
                default => 'name ' . $direction,
            });
        }

        // Load matching students and compute per-student summaries
        $all = $query->get();

        $rows = $all->map(function (User $student) use ($slowLearnerService) {
            $summary = $slowLearnerService->summarizeStudent($student);

            // Attach a computed performance_score for list views
            $student->performance_score = $summary['score'] ?? 0;
            $student->marks_score = $summary['marks'] ?? 0;
            $student->attendance_score = $summary['attendance'] ?? 0;
            $student->assignments_score = $summary['assignments'] ?? 0;

            return $student;
        });

        if ($performance->isNotEmpty()) {
            $rows = $rows->filter(function ($student) use ($performance) {
                $score = $student->performance_score;
                return match ($performance->toString()) {
                    'excellent' => $score >= 80,
                    'good' => $score >= 70 && $score < 80,
                    'average' => $score >= 50 && $score < 70,
                    'poor' => $score < 50,
                    default => true,
                };
            });
        }

        if ($request->has('slow_learner') && $request->boolean('slow_learner')) {
            $rows = $rows->filter(fn($student) => $student->performance_score < 50);
        }

        if ($sort === 'performance') {
            $rows = $direction === 'desc'
                ? $rows->sortByDesc('performance_score')
                : $rows->sortBy('performance_score');
        }

        // Paginate the mapped collection
        $perPage = 10;
        $page = $request->get('page', 1);
        $offset = ($page - 1) * $perPage;
        $students = new \Illuminate\Pagination\LengthAwarePaginator(
            $rows->slice($offset, $perPage)->values()->all(),
            $rows->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $classes = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->whereNotNull('class_name')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        $subjects = DB::table('subjects')->select('id', 'name')->orderBy('name')->get();

        $statusCounts = $slowLearnerService->buildDashboard();
        $improvement = 0;

        if (count($students) > 0) {
            $monthlyValues = collect($students->items())->pluck('performance_score')->filter()->values();
            if ($monthlyValues->count() >= 2) {
                $improvement = round((float) ($monthlyValues->last() - $monthlyValues->first()), 1);
            }
        }

        // Select the appropriate view based on route
        $view = $request->routeIs('teacher.*') ? 'teacher.students.index' : 'students.index';

        return view($view, [
            'students' => $students,
            'classes' => $classes,
            'subjects' => $subjects,
            'search' => $request->string('search')->toString(),
            'selectedClass' => $request->string('class_name')->toString(),
            'selectedSubject' => $request->integer('subject_id') ?: '',
            'selectedPerformance' => $request->string('performance')->toString(),
            'selectedSlowLearner' => $request->boolean('slow_learner'),
            'selectedSort' => $sort,
            'selectedDirection' => $direction,
            'studentStats' => [
                'total' => $students->total(),
                'slowLearners' => $statusCounts['slowLearnerCount'],
                'improvement' => $improvement,
            ],
            'routeBase' => $routeBase,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $routeBase = request()->routeIs('teacher.*') ? 'teacher.students' : 'students';
        $view = request()->routeIs('teacher.*') ? 'teacher.students.create' : 'students.create';

        return view($view, compact('routeBase'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request, ActivityLogService $logs)
    {
        $validated = $request->validated();
        $rollNumber = $validated['roll_number'];
        $photo = $request->file('photo');
        unset($validated['roll_number'], $validated['photo']);

        $validated['role'] = 'student';
        $validated['password'] = bcrypt($validated['password']);

        $student = User::create($validated);

        Student::query()->create([
            'user_id' => $student->id,
            'roll_number' => $rollNumber,
            'photo_path' => $photo?->store('students/photos', 'public'),
        ]);

        $logs->record('student.created', $student, ['email' => $student->email], $request);

        return redirect()->route(request()->routeIs('teacher.*') ? 'teacher.students.index' : 'students.index')
            ->with('success', 'Student created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(
        User $student,
        SlowLearnerService $slowLearnerService,
        WeakSubjectAnalysisService $weakSubjectAnalysis,
        AttendanceAnalysisService $attendanceAnalysis,
        MarksAnalysisService $marksAnalysis,
        LearningStyleService $learningStyleService,
        RiskPredictionService $riskPredictionService,
        CapacityBuildingService $capacityBuildingService,
        InnovativeTeachingService $innovativeTeachingService,
        InterventionService $interventionService
    )
    {
        $viewer = auth()->user();

        abort_unless($viewer && ($viewer->isAdmin() || $viewer->isTeacher() || $viewer->id === $student->id), 403);
        abort_if($student->role !== User::ROLE_STUDENT, 404);

        $student->load([
            'studentProfile',
            'performanceRecords.subject',
            'remedialPlans.subject',
            'remedialSupports.subject',
            'quizAttempts',
            'assignmentSubmissions',
        ]);

        $student->setAttribute('roll_number', $student->studentProfile?->roll_number);
        $student->setAttribute('photo_path', $student->studentProfile?->photo_path);

        $summary = $slowLearnerService->summarizeStudent($student);
        $weakSubjectAnalysis = $weakSubjectAnalysis->analyzeStudent($student);
        $learningProfile = $learningStyleService->profileFor($student);

        $performanceRecords = $student->performanceRecords->sortBy('recorded_at')->values();
        $monthlyProgress = $performanceRecords->groupBy(fn (PerformanceRecord $record) => $record->recorded_at?->format('M'))
            ->map(fn ($records) => round((float) $records->avg(fn (PerformanceRecord $record) => $record->percentage) ?? 0, 1))
            ->all();

        $subjectAverages = $student->performanceRecords
            ->groupBy(fn (PerformanceRecord $record) => $record->subject?->name ?? 'Unassigned')
            ->map(function ($records, string $subjectName) {
                $average = round((float) $records->avg('percentage'), 1);

                return [
                    'subject_name' => $subjectName,
                    'average' => $average,
                    'trend' => $records->sortBy('recorded_at')->pluck('percentage')->values()->toArray(),
                ];
            })
            ->sortByDesc('average')
            ->values();

        $strengthAreas = $subjectAverages
            ->filter(fn (array $subject) => $subject['average'] >= 70)
            ->take(4)
            ->values();

        $monthlyValues = array_values($monthlyProgress);
        $trendDelta = count($monthlyValues) >= 2
            ? round((float) ($monthlyValues[count($monthlyValues) - 1] - $monthlyValues[0]), 1)
            : 0.0;

        $quizAverage = round((float) ($student->quizAttempts->avg('percentage') ?? 0), 1);
        $engagementScore = min(100, (int) (($student->quizAttempts->count() * 12) + ($student->assignmentSubmissions->count() * 10)));

        $riskPrediction = $riskPredictionService->predictFor($student, [
            'attendance' => $summary['attendance'] ?? 0,
            'marks' => $summary['marks'] ?? 0,
            'assignments' => $summary['assignments'] ?? 0,
            'quiz' => $quizAverage > 0 ? $quizAverage : ($summary['marks'] ?? 0),
            'trend' => max(0, min(100, 50 + ($trendDelta * 2))),
            'engagement' => $engagementScore,
        ]);

        $capacityPlan = $capacityBuildingService->studentActivePlan($student);
        $teachingRecommendations = $innovativeTeachingService->getForStudent($student);
        $interventionHistory = $interventionService->historyForStudent($student);
        $currentIntervention = $interventionHistory->firstWhere('status', '!=', 'completed') ?? $interventionHistory->first();

        $guardianEmail = $student->studentProfile?->guardian_email;
        $guardianNotificationStatus = blank($guardianEmail)
            ? ['label' => 'Not configured', 'tone' => 'rose', 'detail' => 'No guardian email is saved for this student.']
            : (filter_var($guardianEmail, FILTER_VALIDATE_EMAIL)
                ? ['label' => 'Configured', 'tone' => 'emerald', 'detail' => 'Guardian alerts can be sent to ' . $guardianEmail . '.']
                : ['label' => 'Invalid email', 'tone' => 'amber', 'detail' => 'Guardian email exists but is not a valid address.']);

        $subjects = Subject::orderBy('name')->get();
        $attendanceRecords = AttendanceRecord::query()
            ->with('subject')
            ->where('student_id', $student->id)
            ->orderBy('recorded_at')
            ->get();
        $marksRecords = Mark::query()
            ->with('subject', 'exam')
            ->where('student_id', $student->id)
            ->orderBy('recorded_at')
            ->get();

        $attendanceBySubject = $subjects->mapWithKeys(function (Subject $subject) use ($attendanceRecords) {
            $subjectRecords = $attendanceRecords->where('subject_id', $subject->id);
            $latestRecord = $subjectRecords->sortByDesc('recorded_at')->first();

            return [$subject->id => [
                'subject_name' => $subject->name,
                'subject_code' => $subject->code,
                'percentage' => $subjectRecords->isNotEmpty() ? round((float) $subjectRecords->avg('attendance_percentage'), 1) : null,
                'attended_classes' => (int) $subjectRecords->sum('attended_classes'),
                'total_classes' => (int) $subjectRecords->sum('total_classes'),
                'recorded_at' => $latestRecord?->recorded_at,
            ]];
        });

        $marksBySubject = $subjects->mapWithKeys(function (Subject $subject) use ($marksRecords) {
            $subjectRecords = $marksRecords->where('subject_id', $subject->id);
            $latestRecord = $subjectRecords->sortByDesc('recorded_at')->first();

            return [$subject->id => [
                'subject_name' => $subject->name,
                'subject_code' => $subject->code,
                'percentage' => $subjectRecords->isNotEmpty() ? round((float) $subjectRecords->avg('percentage'), 1) : null,
                'marks_obtained' => $latestRecord?->marks_obtained,
                'max_marks' => $latestRecord?->max_marks,
                'grade' => $latestRecord?->grade,
                'recorded_at' => $latestRecord?->recorded_at,
            ]];
        });

        $overallAttendance = $attendanceAnalysis->calculateOverallAttendance($student->id);
        $overallMarks = $marksAnalysis->calculateOverallMarksPercentage($student->id);

        $view = request()->routeIs('teacher.*') ? 'teacher.students.show' : 'students.show';

        return view($view, [
            'student' => $student,
            'summary' => $summary,
            'overallAttendance' => $overallAttendance,
            'overallMarks' => $overallMarks,
            'attendanceBySubject' => $attendanceBySubject,
            'marksBySubject' => $marksBySubject,
            'weakSubjectAnalysis' => $weakSubjectAnalysis,
            'monthlyLabels' => array_keys($monthlyProgress),
            'monthlyValues' => array_values($monthlyProgress),
            'recordsByCategory' => [
                'marks' => $student->performanceRecords->where('category', PerformanceRecord::CATEGORY_MARKS)->values(),
                'attendance' => $student->performanceRecords->where('category', PerformanceRecord::CATEGORY_ATTENDANCE)->values(),
                'assignments' => $student->performanceRecords->where('category', PerformanceRecord::CATEGORY_ASSIGNMENT)->values(),
                'quizzes' => $student->performanceRecords->where('category', PerformanceRecord::CATEGORY_QUIZ)->values(),
            ],
            'remedialPlans' => $student->remedialPlans->sortByDesc('updated_at')->values(),
            'remedialSupports' => $student->remedialSupports->sortByDesc('updated_at')->values(),
            'attendanceRecords' => $attendanceRecords,
            'marksRecords' => $marksRecords,
            'recentRecords' => $performanceRecords->take(8)->reverse()->values(),
            'riskLevel' => $summary['status'],
            'riskBadge' => $slowLearnerService->badgeClassForStatus($summary['status']),
            'recommendations' => $weakSubjectAnalysis['recommendations'],
            'interventions' => $interventionHistory,
            'currentIntervention' => $currentIntervention,
            'learningProfile' => $learningProfile,
            'riskPrediction' => $riskPrediction,
            'strengthAreas' => $strengthAreas,
            'subjectAverages' => $subjectAverages,
            'capacityPlan' => $capacityPlan,
            'teachingRecommendations' => $teachingRecommendations,
            'guardianNotificationStatus' => $guardianNotificationStatus,
            'trendDelta' => $trendDelta,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $student)
    {
        // Ensure only students are edited
        abort_if($student->role !== 'student', 403);

        $student->load('studentProfile');
        $student->setAttribute('roll_number', $student->studentProfile?->roll_number);
        $student->setAttribute('photo_path', $student->studentProfile?->photo_path);

        $routeBase = request()->routeIs('teacher.*') ? 'teacher.students' : 'students';
        $view = request()->routeIs('teacher.*') ? 'teacher.students.edit' : 'students.edit';

        return view($view, [
            'student' => $student,
            'routeBase' => $routeBase,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, User $student, ActivityLogService $logs)
    {
        // Ensure only students are updated
        abort_if($student->role !== 'student', 403);

        $validated = $request->validated();
        $rollNumber = $validated['roll_number'];
        $photo = $request->file('photo');
        unset($validated['roll_number'], $validated['photo']);

        // Only update password if provided
        if (! empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $student->update($validated);

        $profile = $student->studentProfile()->firstOrCreate([
            'user_id' => $student->id,
        ], [
            'roll_number' => $rollNumber,
        ]);

        $profile->roll_number = $rollNumber;

        if ($photo) {
            if ($profile->photo_path) {
                Storage::disk('public')->delete($profile->photo_path);
            }

            $profile->photo_path = $photo->store('students/photos', 'public');
        }

        $profile->save();
        $logs->record('student.updated', $student, ['email' => $student->email], $request);

        return redirect()->route(request()->routeIs('teacher.*') ? 'teacher.students.index' : 'students.index')
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $student, Request $request, ActivityLogService $logs)
    {
        // Ensure only students are deleted
        abort_if($student->role !== 'student', 403);

        $name = $student->name;
        $student->delete();
        $logs->record('student.deleted', null, ['name' => $name], $request);

        return redirect()->route(request()->routeIs('teacher.*') ? 'teacher.students.index' : 'students.index')
            ->with('success', "Student '{$name}' deleted successfully.");
    }

    public function resetPassword(User $student, Request $request, ActivityLogService $logs)
    {
        abort_if($student->role !== 'student', 403);

        $temp = \Illuminate\Support\Str::random(8);
        $student->update(['password' => bcrypt($temp)]);

        $logs->record('student.password_reset', $student, ['email' => $student->email], $request);

        return redirect()->route(request()->routeIs('teacher.*') ? 'teacher.students.index' : 'students.index')
            ->with('success', "Student password reset. Temporary password: {$temp}");
    }
}
