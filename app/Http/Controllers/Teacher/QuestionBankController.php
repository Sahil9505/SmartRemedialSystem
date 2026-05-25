<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\QuestionBank;
use App\Models\Subject;
use Illuminate\Http\Request;

class QuestionBankController extends Controller
{
    public function index(Request $request)
    {
        $subjects = Subject::where('teacher_id', auth()->id())->orderBy('name')->get();

        $query = QuestionBank::with('subject')
            ->whereHas('subject', fn ($q) => $q->where('teacher_id', auth()->id()));

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }
        if ($request->filled('search')) {
            $query->where('question_text', 'like', '%' . $request->search . '%');
        }

        $questions = $query->latest()->paginate(15)->withQueryString();

        return view('teacher.question-bank.index', compact('questions', 'subjects'));
    }

    public function create()
    {
        $subjects = Subject::where('teacher_id', auth()->id())->orderBy('name')->get();
        return view('teacher.question-bank.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id'     => 'required|exists:subjects,id',
            'question_text'  => 'required|string',
            'option_a'       => 'required|string|max:500',
            'option_b'       => 'required|string|max:500',
            'option_c'       => 'required|string|max:500',
            'option_d'       => 'required|string|max:500',
            'correct_option' => 'required|in:A,B,C,D',
            'marks'          => 'required|integer|min:1|max:100',
            'difficulty'     => 'required|in:easy,medium,hard',
            'explanation'    => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();
        QuestionBank::create($validated);

        return redirect()->route('teacher.question-bank.index')
            ->with('success', 'Question added to bank successfully.');
    }

    public function edit(QuestionBank $questionBank)
    {
        $subjects = Subject::where('teacher_id', auth()->id())->orderBy('name')->get();
        return view('teacher.question-bank.edit', compact('questionBank', 'subjects'));
    }

    public function update(Request $request, QuestionBank $questionBank)
    {
        $validated = $request->validate([
            'subject_id'     => 'required|exists:subjects,id',
            'question_text'  => 'required|string',
            'option_a'       => 'required|string|max:500',
            'option_b'       => 'required|string|max:500',
            'option_c'       => 'required|string|max:500',
            'option_d'       => 'required|string|max:500',
            'correct_option' => 'required|in:A,B,C,D',
            'marks'          => 'required|integer|min:1|max:100',
            'difficulty'     => 'required|in:easy,medium,hard',
            'explanation'    => 'nullable|string',
        ]);

        $questionBank->update($validated);

        return redirect()->route('teacher.question-bank.index')
            ->with('success', 'Question updated successfully.');
    }

    public function destroy(QuestionBank $questionBank)
    {
        $questionBank->delete();
        return redirect()->route('teacher.question-bank.index')
            ->with('success', 'Question deleted.');
    }
}
