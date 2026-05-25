<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::withCount('marks')
            ->orderBy('exam_date', 'desc')
            ->paginate(15);

        return view('teacher.exams.index', compact('exams'));
    }

    public function create()
    {
        return view('teacher.exams.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'exam_code'   => 'required|string|max:50|unique:exams,exam_code',
            'description' => 'nullable|string',
            'exam_date'   => 'nullable|date',
            'max_marks'   => 'required|numeric|min:1',
            'is_active'   => 'boolean',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['is_active']  = $request->boolean('is_active', true);

        Exam::create($validated);

        return redirect()->route('teacher.exams.index')
            ->with('success', 'Exam "' . $validated['name'] . '" created successfully.');
    }

    public function edit(Exam $exam)
    {
        return view('teacher.exams.edit', compact('exam'));
    }

    public function update(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'exam_code'   => 'required|string|max:50|unique:exams,exam_code,' . $exam->id,
            'description' => 'nullable|string',
            'exam_date'   => 'nullable|date',
            'max_marks'   => 'required|numeric|min:1',
            'is_active'   => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', false);
        $exam->update($validated);

        return redirect()->route('teacher.exams.index')
            ->with('success', 'Exam updated successfully.');
    }

    public function destroy(Exam $exam)
    {
        $name = $exam->name;
        $exam->delete();

        return redirect()->route('teacher.exams.index')
            ->with('success', "Exam \"{$name}\" deleted.");
    }
}
