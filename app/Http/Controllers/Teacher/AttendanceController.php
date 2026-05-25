<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\AttendanceSummary;
use App\Models\Subject;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\AttendanceAnalysisService;
use App\Services\NotificationDispatchService;
use App\Services\RiskPredictionService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    private AttendanceAnalysisService $analysisService;

    public function __construct(AttendanceAnalysisService $analysisService)
    {
        $this->analysisService = $analysisService;
    }

    // ─────────────────────────────────────────────────────────────────────────
    // MARK ATTENDANCE (Teacher workflow)
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Step 1: Show the selection form (subject, class, date).
     * Step 2: After selections are made via GET, load students for marking.
     * NO analytics / percentages shown here — only the marking table.
     */
    public function create(Request $request)
    {
        $classes = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->whereNotNull('class_name')
            ->where('class_name', '!=', '')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        $subjects = Subject::query()
            ->when(auth()->user()?->isTeacher(), fn ($q) => $q->where('teacher_id', auth()->id()))
            ->orderBy('name')
            ->get();

        $selectedClass   = $request->string('class_name', '__all')->toString() ?: '__all';
        $selectedSubject = $request->integer('subject_id') ?: null;
        $selectedDate    = $request->date('date')?->toDateString() ?? now()->toDateString();

        $students         = collect();
        $existingSession  = null;
        $duplicateError   = null;

        if ($selectedClass !== '' && $selectedSubject) {
            // Check for duplicate session BEFORE loading students
            $existingSession = AttendanceSession::where('subject_id', $selectedSubject)
                ->where('class_name', $this->classLabel($selectedClass))
                ->whereDate('date', $selectedDate)
                ->first();

            if ($existingSession) {
                $duplicateError = 'Attendance already marked for this class and subject on this date. Choose a different date or subject.';
            } else {
                // Load ALL students (no pagination on marking screen)
                $students = User::query()
                    ->where('role', User::ROLE_STUDENT)
                    ->when(
                        $selectedClass === '__unassigned',
                        fn ($q) => $q->where(fn ($cq) => $cq->whereNull('class_name')->orWhere('class_name', '')),
                        fn ($q) => $q->when($selectedClass !== '__all', fn ($cq) => $cq->where('class_name', $selectedClass))
                    )
                    ->with('studentProfile')
                    ->orderBy('name')
                    ->get();
            }
        }

        return view('teacher.attendance.create', [
            'classes'         => $classes,
            'subjects'        => $subjects,
            'students'        => $students,
            'selectedClass'   => $selectedClass,
            'selectedSubject' => $selectedSubject,
            'selectedDate'    => $selectedDate,
            'duplicateError'  => $duplicateError,
            'existingSession' => $existingSession,
        ]);
    }

    /**
     * Save attendance for a class session.
     * Handles the session-based bulk save (the primary workflow).
     */
    public function store(
        Request $request,
        NotificationDispatchService $notifications,
        ActivityLogService $logs,
        RiskPredictionService $riskPredictionService
    ) {
        $validated = $request->validate([
            'class_name' => ['required', 'string', 'max:255'],
            'subject_id' => [
                'required',
                'integer',
                Rule::exists('subjects', 'id')->where(
                    fn ($q) => $q->when(
                        auth()->user()?->isTeacher(),
                        fn ($tq) => $tq->where('teacher_id', auth()->id())
                    )
                ),
            ],
            'date'      => ['required', 'date'],
            'statuses'  => ['required', 'array', 'min:1'],
            'statuses.*' => ['required', 'in:Present,Absent'],
        ]);

        $subject   = Subject::findOrFail($validated['subject_id']);
        $classLabel = $this->classLabel($validated['class_name']);
        $date      = $validated['date'];

        // ── Duplicate session guard ─────────────────────────────────────────
        $sessionExists = AttendanceSession::where('subject_id', $subject->id)
            ->where('class_name', $classLabel)
            ->whereDate('date', $date)
            ->exists();

        if ($sessionExists) {
            return back()
                ->withErrors(['duplicate' => 'Attendance already marked for this class and subject on this date. Cannot save again.'])
                ->withInput();
        }

        // ── Load & validate students ────────────────────────────────────────
        $students = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->when(
                $validated['class_name'] === '__unassigned',
                fn ($q) => $q->where(fn ($cq) => $cq->whereNull('class_name')->orWhere('class_name', '')),
                fn ($q) => $q->when($validated['class_name'] !== '__all', fn ($cq) => $cq->where('class_name', $validated['class_name']))
            )
            ->whereIn('id', array_keys($validated['statuses']))
            ->get()
            ->keyBy('id');

        if ($students->isEmpty()) {
            return back()->withErrors(['class_name' => 'No students found for this attendance session.'])->withInput();
        }

        $lowAttendanceStudents = [];

        DB::transaction(function () use ($validated, $students, $subject, $classLabel, $date, &$lowAttendanceStudents): void {
            // Create the session record
            $session = AttendanceSession::create([
                'teacher_id'     => auth()->id(),
                'subject_id'     => $subject->id,
                'class_name'     => $classLabel,
                'date'           => $date,
                'total_students' => $students->count(),
            ]);

            foreach ($validated['statuses'] as $studentId => $dailyStatus) {
                $student = $students->get((int) $studentId);
                if (! $student) {
                    continue;
                }

                $attendedClasses = $dailyStatus === 'Present' ? 1 : 0;

                AttendanceRecord::updateOrCreate(
                    [
                        'student_id'            => $student->id,
                        'subject_id'            => $subject->id,
                        'recorded_at'           => $date,
                    ],
                    [
                        'attendance_session_id' => $session->id,
                        'total_classes'         => 1,
                        'attended_classes'      => $attendedClasses,
                        'attendance_percentage' => $attendedClasses * 100,
                        'attendance_status'     => $attendedClasses === 1 ? 'Good' : 'Critical',
                        'daily_status'          => $dailyStatus,
                        'recorded_by'           => auth()->id(),
                    ]
                );

                // Recalculate cumulative summary for this student+subject
                $summary = $this->analysisService->refreshSubjectSummary($student->id, $subject->id);
                $this->analysisService->updatePerformanceSummary($student->id);
                $this->analysisService->generateAttendanceRecommendations($student->id);

                if ((float) $summary->attendance_percentage < 75) {
                    $lowAttendanceStudents[] = [
                        'student'    => $student,
                        'subject'    => $subject,
                        'percentage' => (float) $summary->attendance_percentage,
                    ];
                }
            }
        });

        // ── Risk prediction for all students in session ─────────────────────
        foreach ($students as $student) {
            $summary = $student->performanceSummary()->first();
            $riskPredictionService->predictFor($student, [
                'attendance'  => (float) ($summary?->overall_attendance_percentage ?? $this->analysisService->calculateOverallAttendance($student->id)),
                'marks'       => (float) ($summary?->overall_marks_percentage ?? 0),
                'assignments' => (float) ($summary?->assignment_completion_rate ?? 0),
                'quiz'        => (float) ($summary?->quiz_average ?? 0),
                'trend'       => 50,
                'engagement'  => 50,
            ]);
        }

        // ── Low attendance notifications ────────────────────────────────────
        foreach ($lowAttendanceStudents as $data) {
            $notifications->alertLowAttendance($data['student'], $data['subject'], $data['percentage'], auth()->user());
        }

        $logs->record('attendance.session_recorded', null, [
            'class_name' => $validated['class_name'],
            'subject_id' => $subject->id,
            'date'       => $date,
            'students'   => $students->count(),
        ], $request);

        return redirect()
            ->route('teacher.attendance.create', [
                'class_name' => $validated['class_name'],
                'subject_id' => $subject->id,
                'date'       => $date,
            ])
            ->with('success', "Attendance saved for {$students->count()} students in {$subject->name} on {$date}.");
    }

    // ─────────────────────────────────────────────────────────────────────────
    // ANALYTICS (separate from marking)
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Attendance Analytics page.
     * Shows subject-wise attendance summary for all students with filters.
     */
    public function index(Request $request)
    {
        $search        = $request->string('search')->toString();
        $statusFilter  = $request->string('status')->toString();
        $subjectFilter = $request->integer('subject_id') ?: null;
        $classFilter   = $request->string('class_name')->toString();
        $sort          = $request->string('sort')->toString(); // 'asc' or 'desc'

        $subjects = Subject::query()->orderBy('name')->get();
        $mySubjects = Subject::query()
            ->when(auth()->user()?->isTeacher(), fn ($q) => $q->where('teacher_id', auth()->id()))
            ->orderBy('name')
            ->get();
        $classes  = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->whereNotNull('class_name')
            ->where('class_name', '!=', '')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        $summaryQuery = AttendanceSummary::query()
            ->with(['student.studentProfile', 'subject'])
            ->when($subjectFilter, fn ($q) => $q->where('subject_id', $subjectFilter))
            ->when($classFilter !== '', function ($q) use ($classFilter) {
                $q->whereHas('student', function ($sq) use ($classFilter) {
                    if ($classFilter === '__unassigned') {
                        $sq->where(fn ($cq) => $cq->whereNull('class_name')->orWhere('class_name', ''));
                    } elseif ($classFilter !== '__all') {
                        $sq->where('class_name', $classFilter);
                    }
                });
            });

        if ($search !== '') {
            $summaryQuery->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhereHas('studentProfile', fn ($pq) => $pq->where('roll_number', 'like', '%'.$search.'%'));
            });
        }

        $reportRows = $summaryQuery->get()
            ->map(function (AttendanceSummary $summary) {
                $percentage = (float) $summary->attendance_percentage;
                $status     = $this->reportStatus($percentage);

                return [
                    'student'      => $summary->student,
                    'subject'      => $summary->subject,
                    'present'      => (int) $summary->classes_attended,
                    'total'        => (int) $summary->total_classes,
                    'percentage'   => $percentage,
                    'status'       => $status,
                    'status_class' => $this->reportStatusClass($percentage),
                    'updated_at'   => $summary->updated_at,
                ];
            })
            ->filter(fn (array $row) => $statusFilter === '' || $row['status'] === $statusFilter)
            ->when($sort === 'asc',  fn ($c) => $c->sortBy('percentage'))
            ->when($sort === 'desc', fn ($c) => $c->sortByDesc('percentage'))
            ->when($sort === '',     fn ($c) => $c->sortBy(fn ($row) => [$row['student']?->name ?? '', $row['subject']?->name ?? '']))
            ->values();

        // Analytics cards
        $studentCount    = $reportRows->pluck('student.id')->filter()->unique()->count();
        $overallAverage  = $reportRows->count() > 0 ? round((float) $reportRows->avg('percentage'), 1) : 0.0;
        $criticalCount   = $reportRows->where('status', 'Critical')->pluck('student.id')->unique()->count();
        $warningCount    = $reportRows->where('status', 'Warning')->pluck('student.id')->unique()->count();
        $healthyCount    = $reportRows->where('status', 'Healthy')->pluck('student.id')->unique()->count();

        // Paginate
        $perPage = 20;
        $page    = $request->get('page', 1);
        $offset  = ($page - 1) * $perPage;
        $items   = $reportRows->slice($offset, $perPage);

        $attendance = new LengthAwarePaginator(
            $items->values()->all(),
            $reportRows->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $students = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->orderBy('name')
            ->get();

        return view('teacher.attendance.index', [
            'attendance'      => $attendance,
            'subjects'        => $subjects,
            'mySubjects'      => $mySubjects,
            'students'        => $students,
            'classes'         => $classes,
            'search'          => $search,
            'status'          => $statusFilter,
            'sort'            => $sort,
            'selectedSubject' => $subjectFilter,
            'selectedClass'   => $classFilter,
            'analyticsCards'  => [
                'students'        => $studentCount,
                'overall_average' => $overallAverage,
                'critical'        => $criticalCount,
                'warning'         => $warningCount,
                'healthy'         => $healthyCount,
            ],
        ]);
    }

    /**
     * Attendance Dashboard — school-wide overview with subject trends.
     */
    public function dashboard()
    {
        $classification       = $this->analysisService->classifyByAttendance();
        $attendanceSummary    = $this->analysisService->buildSchoolAttendanceSummary();
        $averageAttendance    = AttendanceSummary::query()->avg('attendance_percentage');
        $criticalCount        = AttendanceSummary::query()
            ->where('attendance_percentage', '<', 60)
            ->distinct('student_id')
            ->count('student_id');
        $warningCount         = AttendanceSummary::query()
            ->whereBetween('attendance_percentage', [60, 74.99])
            ->distinct('student_id')
            ->count('student_id');
        $healthyCount         = AttendanceSummary::query()
            ->where('attendance_percentage', '>=', 75)
            ->distinct('student_id')
            ->count('student_id');
        $totalStudents        = AttendanceSummary::query()->distinct('student_id')->count('student_id');

        $subjectAttendanceTrends = Subject::query()
            ->withAvg('attendanceSummaries', 'attendance_percentage')
            ->withCount('attendanceSummaries')
            ->orderBy('name')
            ->get()
            ->map(fn (Subject $subject) => [
                'subject_name' => $subject->name,
                'subject_code' => $subject->code,
                'average'      => round((float) ($subject->attendance_summaries_avg_attendance_percentage ?? 0), 1),
                'students'     => $subject->attendance_summaries_count,
            ]);

        $lowAttendanceStudents = AttendanceSummary::where('attendance_percentage', '<', 75)
            ->with(['student', 'subject'])
            ->orderBy('attendance_percentage')
            ->limit(10)
            ->get();

        $subjects = Subject::query()
            ->when(auth()->user()?->isTeacher(), fn ($q) => $q->where('teacher_id', auth()->id()))
            ->orderBy('name')
            ->get();

        $students = User::query()
            ->where('role', User::ROLE_STUDENT)
            ->orderBy('name')
            ->get();

        return view('teacher.attendance.dashboard', [
            'classification'         => $classification,
            'lowAttendanceStudents'  => $lowAttendanceStudents,
            'attendanceSummary'      => $attendanceSummary,
            'subjectAttendanceTrends' => $subjectAttendanceTrends,
            'subjects'               => $subjects,
            'students'               => $students,
            'analyticsCards'         => [
                'total_students'      => $totalStudents,
                'average_attendance'  => round((float) ($averageAttendance ?? 0), 1),
                'critical_students'   => $criticalCount,
                'warning_students'    => $warningCount,
                'healthy_students'    => $healthyCount,
                'tracked_subjects'    => $subjectAttendanceTrends->where('students', '>', 0)->count(),
            ],
        ]);
    }

    /**
     * Store bulk cumulative attendance for a single student in a subject.
     */
    public function storeBulkCumulative(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => [
                'required',
                'integer',
                Rule::exists('subjects', 'id')->where(
                    fn ($q) => $q->when(
                        auth()->user()?->isTeacher(),
                        fn ($tq) => $tq->where('teacher_id', auth()->id())
                    )
                ),
            ],
            'student_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', User::ROLE_STUDENT),
            ],
            'total_classes' => ['required', 'integer', 'min:1'],
            'attended_classes' => ['required', 'integer', 'min:0', 'lte:total_classes'],
        ]);

        $studentId = (int) $validated['student_id'];
        $subjectId = (int) $validated['subject_id'];
        $total = (int) $validated['total_classes'];
        $attended = (int) $validated['attended_classes'];

        $student = User::findOrFail($studentId);
        $subject = Subject::findOrFail($subjectId);

        DB::transaction(function () use ($studentId, $subjectId, $total, $attended): void {
            $today = now()->toDateString();

            // Check if there is already a record for this student and subject today
            $record = AttendanceRecord::where('student_id', $studentId)
                ->where('subject_id', $subjectId)
                ->whereDate('recorded_at', $today)
                ->first();

            if ($record) {
                // Add to existing record's classes to avoid violating unique constraint
                $newTotal = $record->total_classes + $total;
                $newAttended = $record->attended_classes + $attended;
                $percentage = ($newAttended / $newTotal) * 100;
                $status = match (true) {
                    $percentage > 90  => 'Excellent',
                    $percentage >= 75 => 'Good',
                    $percentage >= 50 => 'Needs Improvement',
                    default           => 'Critical',
                };

                $record->update([
                    'total_classes'         => $newTotal,
                    'attended_classes'      => $newAttended,
                    'attendance_percentage' => $percentage,
                    'attendance_status'     => $status,
                    'daily_status'          => $percentage >= 75 ? 'Present' : 'Absent',
                    'notes'                 => ($record->notes ? $record->notes . '; ' : '') . 'Added cumulative bulk entry by teacher',
                    'recorded_by'           => auth()->id(),
                ]);
            } else {
                // Create a single cumulative record representing the total attendance added today
                $percentage = ($attended / $total) * 100;
                $status = match (true) {
                    $percentage > 90  => 'Excellent',
                    $percentage >= 75 => 'Good',
                    $percentage >= 50 => 'Needs Improvement',
                    default           => 'Critical',
                };

                AttendanceRecord::create([
                    'student_id'            => $studentId,
                    'subject_id'            => $subjectId,
                    'total_classes'         => $total,
                    'attended_classes'      => $attended,
                    'attendance_percentage' => $percentage,
                    'attendance_status'     => $status,
                    'daily_status'          => $percentage >= 75 ? 'Present' : 'Absent',
                    'recorded_at'           => $today,
                    'recorded_by'           => auth()->id(),
                    'notes'                 => 'Cumulative bulk entry by teacher',
                ]);
            }

            // Refresh summary and AI recommendations
            $this->analysisService->refreshSubjectSummary($studentId, $subjectId);
            $this->analysisService->updatePerformanceSummary($studentId);
            $this->analysisService->generateAttendanceRecommendations($studentId);
        });

        return redirect()
            ->route('teacher.attendance.index')
            ->with('success', "Cumulative attendance updated for {$student->name} in {$subject->name} ({$attended}/{$total} classes).");
    }

    // ─────────────────────────────────────────────────────────────────────────
    // CRUD (show / edit / update / destroy) — kept for admin/edit use cases
    // ─────────────────────────────────────────────────────────────────────────

    public function show(AttendanceRecord $attendanceRecord)
    {
        $attendanceRecord->load('student', 'subject', 'recordedBy');

        return view('teacher.attendance.show', ['attendance' => $attendanceRecord]);
    }

    public function edit(AttendanceRecord $attendanceRecord)
    {
        $students = User::where('role', 'student')->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        return view('teacher.attendance.edit', [
            'attendance' => $attendanceRecord,
            'students'   => $students,
            'subjects'   => $subjects,
        ]);
    }

    public function update(Request $request, AttendanceRecord $attendanceRecord, ActivityLogService $logs)
    {
        $validated = $request->validate([
            'total_classes'    => 'required|integer|min:0',
            'attended_classes' => 'required|integer|min:0',
            'notes'            => 'nullable|string',
        ]);

        $attendanceRecord->update($validated);
        $attendanceRecord->refresh()->load('student', 'subject', 'recordedBy');
        $this->analysisService->refreshSubjectSummary($attendanceRecord->student_id, $attendanceRecord->subject_id);
        $this->analysisService->updatePerformanceSummary($attendanceRecord->student_id);
        $this->analysisService->generateAttendanceRecommendations($attendanceRecord->student_id);

        $logs->record('attendance.updated', $attendanceRecord, [], $request);

        return redirect()->route('teacher.attendance.index')
            ->with('success', 'Attendance record updated successfully.');
    }

    public function destroy(AttendanceRecord $attendanceRecord, Request $request, ActivityLogService $logs)
    {
        $studentName = $attendanceRecord->student->name;
        $subjectName = $attendanceRecord->subject->name;
        $studentId   = $attendanceRecord->student_id;
        $subjectId   = $attendanceRecord->subject_id;

        $attendanceRecord->delete();
        $this->analysisService->refreshSubjectSummary($studentId, $subjectId);
        $this->analysisService->updatePerformanceSummary($studentId);

        $logs->record('attendance.deleted', null, ['student' => $studentName, 'subject' => $subjectName], $request);

        return redirect()->route('teacher.attendance.index')
            ->with('success', "Attendance for {$studentName} in {$subjectName} deleted.");
    }

    // ─────────────────────────────────────────────────────────────────────────
    // BULK UPLOAD (CSV) — kept intact
    // ─────────────────────────────────────────────────────────────────────────

    public function bulkUploadForm()
    {
        return redirect()->route('teacher.attendance.create');
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="attendance_bulk_upload_template.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['student_email', 'subject_code', 'total_classes', 'attended_classes', 'recorded_at', 'notes']);
            fputcsv($file, ['student@example.com', 'CS101', '20', '18', date('Y-m-d'), 'Regular student']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function bulkUpload(Request $request, NotificationDispatchService $notifications, ActivityLogService $logs)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:4096',
        ]);

        $file     = $request->file('csv_file');
        $handle   = fopen($file->getRealPath(), 'r');

        if (! $handle) {
            return back()->withErrors(['csv_file' => 'Unable to open file.']);
        }

        $header = fgetcsv($handle);
        if (! $header) {
            fclose($handle);
            return back()->withErrors(['csv_file' => 'Empty CSV file.']);
        }

        $header   = array_map(fn ($h) => strtolower(trim($h)), $header);
        $required = ['student_email', 'subject_code', 'total_classes', 'attended_classes', 'recorded_at'];

        foreach ($required as $req) {
            if (! in_array($req, $header)) {
                fclose($handle);
                return back()->withErrors(['csv_file' => "Missing required column: {$req}"]);
            }
        }

        $successCount      = 0;
        $errorRows         = [];
        $rowNum            = 1;
        $updatedStudentIds = [];
        $lowAttendance     = [];

        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            if (count($row) < count($header)) {
                $row = array_pad($row, count($header), '');
            } elseif (count($row) > count($header)) {
                $row = array_slice($row, 0, count($header));
            }

            $data           = array_combine($header, $row);
            $studentEmail   = trim($data['student_email'] ?? '');
            $subjectCode    = trim($data['subject_code'] ?? '');
            $totalClasses   = filter_var($data['total_classes'] ?? '', FILTER_VALIDATE_INT);
            $attendedClasses = filter_var($data['attended_classes'] ?? '', FILTER_VALIDATE_INT);
            $recordedAt     = trim($data['recorded_at'] ?? '');
            $notes          = trim($data['notes'] ?? '');

            if (! $studentEmail || ! $subjectCode || $totalClasses === false || $attendedClasses === false || ! $recordedAt) {
                $errorRows[] = "Row {$rowNum}: Missing or invalid data.";
                continue;
            }

            if ($totalClasses < 0 || $attendedClasses < 0 || $attendedClasses > $totalClasses) {
                $errorRows[] = "Row {$rowNum}: Attended classes cannot exceed total classes.";
                continue;
            }

            $student = User::where('role', User::ROLE_STUDENT)->where('email', $studentEmail)->first();
            if (! $student) {
                $errorRows[] = "Row {$rowNum}: Student '{$studentEmail}' not found.";
                continue;
            }

            $subjectQuery = Subject::where('code', $subjectCode);
            if (auth()->user()?->isTeacher()) {
                $subjectQuery->where('teacher_id', auth()->id());
            }
            $subject = $subjectQuery->first();
            if (! $subject) {
                $errorRows[] = "Row {$rowNum}: Subject '{$subjectCode}' not found or you don't teach it.";
                continue;
            }

            $percentage = $totalClasses > 0 ? round(($attendedClasses / $totalClasses) * 100, 2) : 0;
            $status     = match (true) {
                $percentage > 90  => 'Excellent',
                $percentage >= 75 => 'Good',
                $percentage >= 50 => 'Needs Improvement',
                default           => 'Critical',
            };

            $record = AttendanceRecord::updateOrCreate(
                ['student_id' => $student->id, 'subject_id' => $subject->id, 'recorded_at' => $recordedAt],
                [
                    'total_classes'         => $totalClasses,
                    'attended_classes'      => $attendedClasses,
                    'attendance_percentage' => $percentage,
                    'attendance_status'     => $status,
                    'notes'                 => $notes ?: null,
                    'recorded_by'           => auth()->id(),
                ]
            );

            $this->analysisService->refreshSubjectSummary($student->id, $subject->id);
            $successCount++;
            $updatedStudentIds[$student->id] = true;

            if ($percentage < 75) {
                $lowAttendance[] = ['student' => $student, 'subject' => $subject, 'percentage' => $percentage];
            }

            $logs->record('attendance.created', $record, [
                'student_id' => $student->id,
                'subject_id' => $subject->id,
                'bulk_upload' => true,
            ], $request);
        }

        fclose($handle);

        foreach (array_keys($updatedStudentIds) as $studentId) {
            $this->analysisService->updatePerformanceSummary($studentId);
            $this->analysisService->generateAttendanceRecommendations($studentId);
        }

        foreach ($lowAttendance as $data) {
            $notifications->alertLowAttendance($data['student'], $data['subject'], $data['percentage'], auth()->user());
        }

        $message = "Successfully uploaded {$successCount} attendance record(s).";
        if (count($errorRows) > 0) {
            $message .= ' Some rows had errors.';
            return redirect()->route('teacher.attendance.index')->with('success', $message)->withErrors($errorRows);
        }

        return redirect()->route('teacher.attendance.index')->with('success', $message);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────────────────────────────────

    private function classLabel(string $className): string
    {
        return match ($className) {
            '__all'        => 'All Students',
            '__unassigned' => 'Unassigned Students',
            default        => $className,
        };
    }

    private function reportStatus(float $percentage): string
    {
        return match (true) {
            $percentage >= 75 => 'Healthy',
            $percentage >= 60 => 'Warning',
            default           => 'Critical',
        };
    }

    private function reportStatusClass(float $percentage): string
    {
        return match (true) {
            $percentage >= 75 => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300',
            $percentage >= 60 => 'border-amber-400/20 bg-amber-400/10 text-amber-300',
            default           => 'border-rose-400/20 bg-rose-400/10 text-rose-300',
        };
    }
}
