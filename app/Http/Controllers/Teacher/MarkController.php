<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Mark;
use App\Models\Exam;
use App\Models\Subject;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\MarksAnalysisService;
use App\Services\NotificationDispatchService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

class MarkController extends Controller
{
    private MarksAnalysisService $analysisService;

    public function __construct(MarksAnalysisService $analysisService)
    {
        $this->analysisService = $analysisService;
    }

    /**
     * Display a listing of marks records.
     */
    /**
     * Display a listing of marks records (Marks Analytics).
     */
    public function index(Request $request)
    {
        $context = $this->moduleContext($request);
        $subjects = Subject::query()
            ->when(auth()->user()?->isTeacher(), fn ($query) => $query->where('teacher_id', auth()->id()))
            ->orderBy('name')
            ->get();
        $exams = Exam::where('is_active', true)->get();
        $classes = User::where('role', User::ROLE_STUDENT)
            ->whereNotNull('class_name')
            ->where('class_name', '<>', '')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        $query = Mark::query();

        // Apply filters
        if ($request->has('search') && $request->search !== '') {
            $search = '%'.$request->search.'%';
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', $search)
                  ->orWhere('email', 'like', $search);
            });
        }

        if ($request->has('subject_id') && $request->subject_id !== '') {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->has('class_name') && $request->class_name !== '') {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('class_name', $request->class_name);
            });
        }

        if ($request->has('assessment_type') && $request->assessment_type !== '') {
            $query->whereHas('exam', function ($q) use ($request) {
                $q->where('description', $request->assessment_type);
            });
        }

        // Apply context-specific filtering (for assignments/quizzes routes)
        if ($context['routeBase'] === 'teacher.assignments') {
            $query->whereHas('exam', function ($q) {
                $q->where('description', 'Assignment');
            });
        } elseif ($context['routeBase'] === 'teacher.quizzes') {
            $query->whereHas('exam', function ($q) {
                $q->where('description', 'Quiz');
            });
        }

        // Calculate stats cards (before sorting or pagination)
        $statsQuery = clone $query;
        $totalCount = $statsQuery->count();
        $averageMarks = 0.0;
        $passPercentage = 0.0;
        $failPercentage = 0.0;
        $highestScore = 0.0;
        $lowestScore = 0.0;
        $criticalStudentsCount = 0;

        if ($totalCount > 0) {
            $averageMarks = round((float) $statsQuery->avg('percentage'), 1);
            $passCount = (clone $statsQuery)->where('percentage', '>=', 40)->count();
            $failCount = (clone $statsQuery)->where('percentage', '<', 40)->count();
            $passPercentage = round(($passCount / $totalCount) * 100, 1);
            $failPercentage = round(($failCount / $totalCount) * 100, 1);
            $highestScore = round((float) $statsQuery->max('percentage'), 1);
            $lowestScore = round((float) $statsQuery->min('percentage'), 1);
            
            // Critical Students: count of unique students in the filtered set who have an F grade
            $criticalStudentsCount = $statsQuery->where('percentage', '<', 40)->distinct('student_id')->count('student_id');
        }

        // Apply sorting
        $sort = $request->get('sort', 'recorded_at_desc');
        if ($sort === 'marks_asc') {
            $query->orderBy('percentage', 'asc');
        } elseif ($sort === 'marks_desc') {
            $query->orderBy('percentage', 'desc');
        } elseif ($sort === 'grade') {
            $query->orderBy('grade', 'asc');
        } else {
            $query->orderBy('recorded_at', 'desc');
        }

        $marks = $query->with('student.studentProfile', 'subject', 'exam')
            ->paginate(15)
            ->withQueryString();

        return view($context['indexView'], [
            'marks' => $marks,
            'records' => $marks,
            'subjects' => $subjects,
            'exams' => $exams,
            'classes' => $classes,
            'search' => $request->search ?? '',
            'subject_id' => $request->subject_id ?? '',
            'class_name' => $request->class_name ?? '',
            'assessment_type' => $request->assessment_type ?? '',
            'sort' => $sort,
            'routeBase' => $context['routeBase'],
            'moduleLabel' => $context['moduleLabel'],
            'analytics' => [
                'average_marks' => $averageMarks,
                'pass_percentage' => $passPercentage,
                'fail_percentage' => $failPercentage,
                'highest_score' => $highestScore,
                'lowest_score' => $lowestScore,
                'critical_students' => $criticalStudentsCount,
            ],
        ]);
    }

    /**
     * Show form to bulk enter marks.
     */
    public function create()
    {
        $context = $this->moduleContext(request());
        
        // Distinct student class names
        $classes = User::where('role', User::ROLE_STUDENT)
            ->whereNotNull('class_name')
            ->where('class_name', '<>', '')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        $subjects = Subject::query()
            ->when(auth()->user()?->isTeacher(), fn ($query) => $query->where('teacher_id', auth()->id()))
            ->orderBy('name')
            ->get();

        $students = collect();
        $isDuplicate = false;
        $existingExam = null;

        // Step parameters check
        $subjectId = request('subject_id');
        $className = request('class_name');
        $assessmentType = request('assessment_type');
        $assessmentTitle = request('assessment_title');
        $maxMarks = request('max_marks');
        $mode = request('mode');

        if ($subjectId && $className && $assessmentType && $assessmentTitle && $maxMarks) {
            $subject = Subject::findOrFail($subjectId);
            $maxMarksFloat = (float) $maxMarks;
            
            // Check duplicate
            $examCode = strtolower($subject->code . '-' . str_replace(' ', '-', $className) . '-' . str_replace(' ', '-', $assessmentTitle));
            $existingExam = Exam::where('exam_code', $examCode)->first();
            
            if ($existingExam) {
                $hasMarks = Mark::where('exam_id', $existingExam->id)->exists();
                if ($hasMarks && $mode !== 'edit') {
                    $isDuplicate = true;
                }
            }

            // Load students
            $students = User::where('role', User::ROLE_STUDENT)
                ->where('class_name', $className)
                ->with(['studentProfile', 'marks' => function($q) use ($existingExam, $subjectId) {
                    if ($existingExam) {
                        $q->where('exam_id', $existingExam->id);
                    }
                    $q->where('subject_id', $subjectId);
                }])
                ->orderBy('name')
                ->get()
                ->map(function ($student) use ($subjectId, $existingExam) {
                    if ($existingExam) {
                        $student->existing_mark = $student->marks->first()?->marks_obtained;
                    } else {
                        $student->existing_mark = null;
                    }
                    return $student;
                });
        }

        return view('teacher.marks.create', [
            'classes' => $classes,
            'students' => $students,
            'subjects' => $subjects,
            'isDuplicate' => $isDuplicate,
            'existingExam' => $existingExam,
            'subject_id' => $subjectId,
            'class_name' => $className,
            'assessment_type' => $assessmentType,
            'assessment_title' => $assessmentTitle,
            'max_marks' => $maxMarks,
            'mode' => $mode,
            'routeBase' => $context['routeBase'],
            'moduleLabel' => $context['moduleLabel'],
        ]);
    }

    /**
     * Store bulk entered marks.
     */
    public function store(Request $request, NotificationDispatchService $notifications, ActivityLogService $logs)
    {
        $context = $this->moduleContext($request);
        
        $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'class_name' => 'required|string',
            'assessment_type' => 'required|string',
            'assessment_title' => 'required|string',
            'max_marks' => 'required|numeric|min:0.01',
            'recorded_at' => 'required|date',
            'marks' => 'required|array',
            'marks.*.marks_obtained' => 'required|numeric|min:0',
        ]);

        $subjectId = $request->subject_id;
        $className = $request->class_name;
        $assessmentType = $request->assessment_type;
        $assessmentTitle = $request->assessment_title;
        $maxMarks = (float) $request->max_marks;
        $recordedAt = $request->recorded_at;

        // Perform Obtained <= Max Marks validation
        foreach ($request->marks as $studentId => $markData) {
            $obtained = (float) ($markData['marks_obtained'] ?? 0);
            if ($obtained > $maxMarks) {
                return back()->withErrors(['marks' => "Obtained marks cannot exceed maximum marks."])->withInput();
            }
        }

        $subject = Subject::findOrFail($subjectId);
        $examCode = strtolower($subject->code . '-' . str_replace(' ', '-', $className) . '-' . str_replace(' ', '-', $assessmentTitle));

        // Create or update the Exam record
        $exam = Exam::updateOrCreate(
            ['exam_code' => $examCode],
            [
                'name' => $assessmentTitle,
                'description' => $assessmentType,
                'max_marks' => $maxMarks,
                'exam_date' => $recordedAt,
                'is_active' => true,
                'created_by' => auth()->id(),
            ]
        );

        $lowPerformanceSubjects = [];
        $createdCount = 0;

        foreach ($request->marks as $studentId => $markData) {
            $obtained = (float) ($markData['marks_obtained'] ?? 0);

            $mark = Mark::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'subject_id' => $subjectId,
                    'exam_id' => $exam->id,
                ],
                [
                    'marks_obtained' => $obtained,
                    'max_marks' => $maxMarks,
                    'recorded_at' => $recordedAt,
                    'recorded_by' => auth()->id(),
                ]
            );

            $createdCount++;

            // Track low performance subjects
            if ($mark->percentage < 40) {
                $lowPerformanceSubjects[] = [
                    'student_id' => $studentId,
                    'subject' => $subject,
                    'percentage' => $mark->percentage,
                ];
            }

            // Log each mark
            $logs->record(
                'marks.created',
                $mark,
                [
                    'student_id' => $studentId,
                    'exam_id' => $exam->id,
                    'subject_id' => $subjectId,
                    'marks_obtained' => $obtained,
                    'max_marks' => $maxMarks,
                ],
                $request
            );
        }

        // Update student performance summary
        foreach ($request->marks as $studentId => $markData) {
            $this->analysisService->updatePerformanceSummary($studentId);
            $this->analysisService->generateMarksRecommendations($studentId);
        }

        // Send notifications for low performance
        foreach ($lowPerformanceSubjects as $data) {
            $notifications->warnLowPerformance(
                User::find($data['student_id']),
                $data['subject'],
                $data['percentage'],
                auth()->user()
            );
        }

        $logs->record('marks.bulk_created', null, ['count' => $createdCount], $request);

        return redirect()->route($context['routeBase'] . '.index')
            ->with('success', 'Marks recorded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mark $mark)
    {
        $context = $this->moduleContext(request());
        $mark->load('student', 'subject', 'exam', 'recordedBy');

        return view('teacher.marks.show', [
            'mark' => $mark,
            'routeBase' => $context['routeBase'],
            'moduleLabel' => $context['moduleLabel'],
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mark $mark)
    {
        $context = $this->moduleContext(request());
        $students = User::where('role', 'student')->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $exams = Exam::where('is_active', true)->get();

        return view('teacher.marks.edit', [
            'mark' => $mark,
            'students' => $students,
            'subjects' => $subjects,
            'exams' => $exams,
            'routeBase' => $context['routeBase'],
            'moduleLabel' => $context['moduleLabel'],
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mark $mark, ActivityLogService $logs)
    {
        $context = $this->moduleContext($request);
        $validated = $request->validate([
            'marks_obtained' => 'required|numeric|min:0',
            'max_marks' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $mark->update($validated);
        $mark->refresh()->load('student', 'subject', 'exam', 'recordedBy');

        // Update performance summary
        $this->analysisService->updatePerformanceSummary($mark->student_id);
        $this->analysisService->generateMarksRecommendations($mark->student_id);

        $logs->record('marks.updated', $mark, [], $request);

        return redirect()->route($context['routeBase'] . '.index')
            ->with('success', 'Marks updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mark $mark, Request $request, ActivityLogService $logs)
    {
        $context = $this->moduleContext($request);
        $studentName = $mark->student->name;
        $subjectName = $mark->subject->name;
        $studentId = $mark->student_id;
        
        $mark->delete();
        
        // Update performance summary after deletion
        $this->analysisService->updatePerformanceSummary($studentId);
        
        $logs->record('marks.deleted', null, ['student' => $studentName, 'subject' => $subjectName], $request);

        return redirect()->route($context['routeBase'] . '.index')
            ->with('success', "Marks for {$studentName} in {$subjectName} deleted successfully.");
    }

    /**
     * Get dashboard analytics for marks and performance.
     */
    public function dashboard()
    {
        $classification = $this->analysisService->classifyByPerformance();
        $topPerformers = $this->analysisService->getTopPerformers(10);
        $studentsNeedingSupport = $this->analysisService->getStudentsNeedingSupport(10);

        return view('teacher.marks.dashboard', [
            'classification' => $classification,
            'topPerformers' => $topPerformers,
            'studentsNeedingSupport' => $studentsNeedingSupport,
        ]);
    }

    /**
     * Show student performance comparison.
     */
    public function performanceComparison(Request $request)
    {
        $students = User::where('role', 'student')
            ->with(['performanceSummary', 'marks', 'attendanceRecords'])
            ->orderBy('name')
            ->get();

        $context = $this->moduleContext($request);

        return view('teacher.marks.performance-comparison', [
            'students' => $students,
            'routeBase' => $context['routeBase'],
            'moduleLabel' => $context['moduleLabel'],
        ]);
    }

    private function moduleContext(Request $request): array
    {
        $routeName = $request->route()?->getName() ?? '';

        if (str_starts_with($routeName, 'teacher.assignments.')) {
            return [
                'routeBase' => 'teacher.assignments',
                'moduleLabel' => 'Assignments Management',
                'indexView' => 'teacher.marks.index',
            ];
        }

        if (str_starts_with($routeName, 'teacher.quizzes.')) {
            return [
                'routeBase' => 'teacher.quizzes',
                'moduleLabel' => 'Quizzes Management',
                'indexView' => 'teacher.marks.index',
            ];
        }

        return [
            'routeBase' => 'teacher.marks',
            'moduleLabel' => 'Marks Management',
            'indexView' => 'teacher.marks.index',
        ];
    }

    private function marksStatus(float $percentage): string
    {
        return match (true) {
            $percentage >= 90 => 'Excellent',
            $percentage >= 80 => 'Good',
            $percentage >= 70 => 'Average',
            $percentage >= 60 => 'Needs Improvement',
            default => 'Slow Learner',
        };
    }

    private function marksStatusClass(float $percentage): string
    {
        return match (true) {
            $percentage >= 90 => 'text-emerald-300',
            $percentage >= 80 => 'text-sky-300',
            $percentage >= 70 => 'text-cyan-300',
            $percentage >= 60 => 'text-amber-300',
            default => 'text-rose-300',
        };
    }

    private function marksStatusBadgeClass(float $percentage): string
    {
        return match (true) {
            $percentage >= 90 => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-200',
            $percentage >= 80 => 'border-sky-400/20 bg-sky-400/10 text-sky-200',
            $percentage >= 70 => 'border-cyan-400/20 bg-cyan-400/10 text-cyan-200',
            $percentage >= 60 => 'border-amber-400/20 bg-amber-400/10 text-amber-200',
            default => 'border-rose-400/20 bg-rose-400/10 text-rose-200',
        };
    }

    public function bulkUploadForm()
    {
        $context = $this->moduleContext(request());
        return view('teacher.marks.bulk-upload', [
            'routeBase' => $context['routeBase'],
            'moduleLabel' => $context['moduleLabel'],
        ]);
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="marks_bulk_upload_template.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'student_email',
                'subject_code',
                'exam_code',
                'marks_obtained',
                'max_marks',
                'recorded_at',
                'notes'
            ]);
            
            fputcsv($file, [
                'student@example.com',
                'CS101',
                'MID-2026',
                '85.50',
                '100.00',
                date('Y-m-d'),
                'Great progress'
            ]);
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function bulkUpload(Request $request, NotificationDispatchService $notifications, ActivityLogService $logs)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:4096',
        ]);

        $file = $request->file('csv_file');
        $filePath = $file->getRealPath();
        
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return back()->withErrors(['csv_file' => 'Unable to open file.']);
        }
        
        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return back()->withErrors(['csv_file' => 'Empty CSV file.']);
        }

        // Normalize headers
        $header = array_map(fn($h) => strtolower(trim($h)), $header);
        
        $required = ['student_email', 'subject_code', 'marks_obtained', 'max_marks', 'recorded_at'];
        foreach ($required as $req) {
            if (!in_array($req, $header)) {
                fclose($handle);
                return back()->withErrors(['csv_file' => "Missing required column: {$req}"]);
            }
        }
        
        $successCount = 0;
        $errorRows = [];
        $rowNum = 1;
        
        $updatedStudentIds = [];
        $lowPerformanceSubjects = [];
        
        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            // Pad or truncate row to match headers count to avoid array_combine mismatch
            if (count($row) < count($header)) {
                $row = array_pad($row, count($header), '');
            } elseif (count($row) > count($header)) {
                $row = array_slice($row, 0, count($header));
            }

            $data = array_combine($header, $row);
            
            $studentEmail = trim($data['student_email'] ?? '');
            $subjectCode = trim($data['subject_code'] ?? '');
            $examCode = isset($data['exam_code']) ? trim($data['exam_code']) : null;
            $marksObtained = filter_var($data['marks_obtained'] ?? '', FILTER_VALIDATE_FLOAT);
            $maxMarks = filter_var($data['max_marks'] ?? '', FILTER_VALIDATE_FLOAT);
            $recordedAt = trim($data['recorded_at'] ?? '');
            $notes = trim($data['notes'] ?? '');
            
            if (!$studentEmail || !$subjectCode || $marksObtained === false || $maxMarks === false || !$recordedAt) {
                $errorRows[] = "Row {$rowNum}: Missing or invalid data.";
                continue;
            }
            
            $student = User::where('role', User::ROLE_STUDENT)->where('email', $studentEmail)->first();
            if (!$student) {
                $errorRows[] = "Row {$rowNum}: Student with email '{$studentEmail}' not found.";
                continue;
            }
            
            $subjectQuery = Subject::where('code', $subjectCode);
            if (auth()->user()?->isTeacher()) {
                $subjectQuery->where('teacher_id', auth()->id());
            }
            $subject = $subjectQuery->first();
            if (!$subject) {
                $errorRows[] = "Row {$rowNum}: Subject '{$subjectCode}' not found or you don't teach it.";
                continue;
            }
            
            $examId = null;
            if ($examCode) {
                $exam = Exam::where('exam_code', $examCode)->first();
                if (!$exam) {
                    $errorRows[] = "Row {$rowNum}: Exam '{$examCode}' not found.";
                    continue;
                }
                $examId = $exam->id;
            }
            
            $mark = Mark::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'subject_id' => $subject->id,
                    'exam_id' => $examId,
                    'recorded_at' => $recordedAt,
                ],
                [
                    'marks_obtained' => $marksObtained,
                    'max_marks' => $maxMarks,
                    'notes' => $notes ?: null,
                    'recorded_by' => auth()->id(),
                ]
            );
            
            $successCount++;
            $updatedStudentIds[$student->id] = true;
            
            if ($mark->percentage < 40) {
                $lowPerformanceSubjects[] = [
                    'student' => $student,
                    'subject' => $subject,
                    'percentage' => $mark->percentage,
                ];
            }
            
            $logs->record(
                'marks.created',
                $mark,
                [
                    'student_id' => $student->id,
                    'exam_id' => $examId,
                    'subject_id' => $subject->id,
                    'marks_obtained' => $marksObtained,
                    'max_marks' => $maxMarks,
                    'bulk_upload' => true,
                ],
                $request
            );
        }
        
        fclose($handle);
        
        foreach (array_keys($updatedStudentIds) as $studentId) {
            $this->analysisService->updatePerformanceSummary($studentId);
            $this->analysisService->generateMarksRecommendations($studentId);
        }
        
        foreach ($lowPerformanceSubjects as $data) {
            $notifications->warnLowPerformance(
                $data['student'],
                $data['subject'],
                $data['percentage'],
                auth()->user()
            );
        }
        
        $message = "Successfully uploaded {$successCount} mark records.";
        if (count($errorRows) > 0) {
            $message .= " Errors encountered in some rows.";
            return redirect()->route('teacher.marks.index')->with('success', $message)->withErrors($errorRows);
        }
        
        return redirect()->route('teacher.marks.index')->with('success', $message);
    }
}
