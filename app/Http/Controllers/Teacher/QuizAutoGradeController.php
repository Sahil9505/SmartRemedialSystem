<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\QuestionBank;
use App\Models\QuizAttempt;
use App\Models\QuizSession;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class QuizAutoGradeController extends Controller
{
    public function index()
    {
        $sessions = QuizSession::where('teacher_id', auth()->id())
            ->with(['subject', 'attempts'])
            ->withCount('attempts')
            ->latest()
            ->paginate(15);

        return view('teacher.quiz-sessions.index', compact('sessions'));
    }

    public function create()
    {
        $subjects  = Subject::where('teacher_id', auth()->id())->orderBy('name')->get();
        $questions = QuestionBank::with('subject')
            ->whereHas('subject', fn ($q) => $q->where('teacher_id', auth()->id()))
            ->orderBy('subject_id')
            ->get()
            ->groupBy('subject_id');

        return view('teacher.quiz-sessions.create', compact('subjects', 'questions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'               => 'required|string|max:255',
            'subject_id'          => 'required|exists:subjects,id',
            'question_ids'        => 'required|array|min:1',
            'question_ids.*'      => 'exists:question_bank,id',
            'time_limit_minutes'  => 'required|integer|min:5|max:180',
            'starts_at'           => 'nullable|date',
            'ends_at'             => 'nullable|date|after:starts_at',
        ]);

        $validated['teacher_id'] = auth()->id();
        $validated['is_active']  = true;

        QuizSession::create($validated);

        return redirect()->route('teacher.quiz-sessions.index')
            ->with('success', 'Quiz session "' . $validated['title'] . '" created successfully.');
    }

    public function results(QuizSession $quizSession)
    {
        $quizSession->load(['subject', 'attempts.student']);
        $questions = QuestionBank::whereIn('id', $quizSession->question_ids ?? [])->get()->keyBy('id');

        return view('teacher.quiz-sessions.results', compact('quizSession', 'questions'));
    }

    public function gradeAttempt(QuizAttempt $quizAttempt)
    {
        $quizAttempt->autoGrade();

        return redirect()->back()
            ->with('success', "Attempt for {$quizAttempt->student->name} graded successfully.");
    }

    public function bulkGrade(QuizSession $quizSession)
    {
        $pending = $quizSession->attempts()
            ->where('auto_graded', false)
            ->whereNotNull('submitted_at')
            ->get();

        $count = $pending->count();
        $pending->each(fn ($attempt) => $attempt->autoGrade());

        return redirect()->route('teacher.quiz-sessions.results', $quizSession)
            ->with('success', "Auto-graded {$count} attempt(s) successfully.");
    }

    public function destroy(QuizSession $quizSession)
    {
        $title = $quizSession->title;
        $quizSession->delete();

        return redirect()->route('teacher.quiz-sessions.index')
            ->with('success', "Quiz session \"{$title}\" deleted.");
    }
}
