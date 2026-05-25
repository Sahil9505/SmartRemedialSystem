@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Create Quiz Session')

@section('content')
<div class="space-y-4 mb-6 max-w-4xl mx-auto">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
                Evaluation Setup
            </div>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Create Quiz Session</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Configure quiz details and select questions from the repository for students to attempt.</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white/5 border border-white/10 rounded-3xl p-6 md:p-8 shadow-2xl backdrop-blur max-w-4xl mx-auto">
    <form action="{{ route('teacher.quiz-sessions.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Title, Subject & Time Limit -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Title -->
            <div class="md:col-span-2">
                <label class="block text-slate-300 font-semibold mb-3">
                    Quiz Title <span class="text-red-400">*</span>
                </label>
                <input type="text" name="title" required value="{{ old('title') }}" placeholder="e.g. Chapter 1 Assessment" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                @error('title')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Time Limit -->
            <div>
                <label class="block text-slate-300 font-semibold mb-3">
                    Time Limit (Minutes) <span class="text-red-400">*</span>
                </label>
                <input type="number" name="time_limit_minutes" required min="5" max="180" value="{{ old('time_limit_minutes', 30) }}" placeholder="30" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                @error('time_limit_minutes')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Subject Selection -->
            <div>
                <label class="block text-slate-300 font-semibold mb-3">
                    Select Subject <span class="text-red-400">*</span>
                </label>
                <select name="subject_id" id="subject-selector" required onchange="filterQuestions(this.value)" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                    <option value="">-- Choose Subject --</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }} ({{ $subject->code }})
                        </option>
                    @endforeach
                </select>
                @error('subject_id')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Starts At -->
            <div>
                <label class="block text-slate-300 font-semibold mb-3">
                    Available From (Starts At)
                </label>
                <input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                @error('starts_at')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Ends At -->
            <div>
                <label class="block text-slate-300 font-semibold mb-3">
                    Expires At (Ends At)
                </label>
                <input type="datetime-local" name="ends_at" value="{{ old('ends_at') }}" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                @error('ends_at')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Question Selection Segment -->
        <div class="mt-8 pt-6 border-t border-white/10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <span class="w-1.5 h-6 bg-gradient-to-b from-sky-400 to-cyan-300 rounded-full mr-3"></span>
                        Select Questions
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">Select one or more questions from the bank for this quiz session.</p>
                </div>
                <!-- Selection Stats -->
                <div class="flex items-center gap-4 bg-slate-950/60 border border-white/10 rounded-2xl px-4 py-2 text-xs font-semibold text-slate-300">
                    <div>Questions: <span id="selected-questions-count" class="text-sky-400 font-bold">0</span></div>
                    <div class="h-4 w-px bg-white/10"></div>
                    <div>Total Marks: <span id="selected-questions-marks" class="text-cyan-400 font-bold">0</span></div>
                </div>
            </div>

            <!-- Select All Checkbox -->
            <div id="select-all-container" class="hidden mb-4 p-3 bg-slate-900/40 border border-white/5 rounded-2xl flex items-center">
                <input type="checkbox" id="select-all-checkbox" onchange="toggleSelectAll(this.checked)" class="rounded border-white/10 bg-slate-950 text-sky-500 focus:ring-sky-400/20 h-4.5 w-4.5">
                <label for="select-all-checkbox" class="text-xs font-bold text-slate-300 ml-3 cursor-pointer select-none">
                    Select All Visible Questions
                </label>
            </div>

            <!-- Placeholder and Questions list -->
            <div id="questions-placeholder" class="p-8 text-center bg-slate-950/30 border border-dashed border-white/10 rounded-3xl text-slate-500 text-sm">
                Please select a subject to load questions.
            </div>

            <div id="questions-list" class="space-y-4 max-h-96 overflow-y-auto pr-2 hidden">
                @foreach ($questions as $subjectId => $subjectQuestions)
                    @foreach ($subjectQuestions as $q)
                        <div class="question-row bg-slate-900/30 hover:bg-slate-900/50 border border-white/5 hover:border-white/10 rounded-3xl p-5 transition flex items-start gap-4" 
                             data-subject-id="{{ $subjectId }}" 
                             data-marks="{{ $q->marks }}">
                            <div class="pt-1">
                                <input type="checkbox" 
                                       name="question_ids[]" 
                                       value="{{ $q->id }}" 
                                       id="q-{{ $q->id }}"
                                       onchange="updateStats()"
                                       class="question-checkbox rounded border-white/10 bg-slate-950 text-sky-500 focus:ring-sky-400/20 h-5 w-5">
                            </div>
                            <div class="flex-1 space-y-2">
                                <label for="q-{{ $q->id }}" class="block text-sm font-bold text-white cursor-pointer select-none">
                                    {{ $q->question_text }}
                                </label>
                                <div class="flex flex-wrap gap-2 items-center">
                                    <span class="text-[10px] font-semibold text-slate-400 bg-white/5 px-2 py-0.5 rounded border border-white/5">
                                        {{ $q->marks }} Marks
                                    </span>
                                    @if ($q->difficulty === 'easy')
                                        <span class="inline-flex items-center rounded bg-emerald-500/10 px-2 py-0.5 text-[9px] font-extrabold text-emerald-300 border border-emerald-500/20 uppercase">
                                            Easy
                                        </span>
                                    @elseif ($q->difficulty === 'medium')
                                        <span class="inline-flex items-center rounded bg-amber-500/10 px-2 py-0.5 text-[9px] font-extrabold text-amber-300 border border-amber-500/20 uppercase">
                                            Medium
                                        </span>
                                    @else
                                        <span class="inline-flex items-center rounded bg-rose-500/10 px-2 py-0.5 text-[9px] font-extrabold text-rose-300 border border-rose-500/20 uppercase">
                                            Hard
                                        </span>
                                    @endif
                                </div>
                                <div class="grid grid-cols-2 gap-2 mt-2 pt-2 border-t border-white/5 text-[11px] text-slate-400">
                                    <div>A: {{ $q->option_a }}</div>
                                    <div>B: {{ $q->option_b }}</div>
                                    <div>C: {{ $q->option_c }}</div>
                                    <div>D: {{ $q->option_d }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>
            @error('question_ids')
                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/5">
            <a href="{{ route('teacher.quiz-sessions.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10 text-sm">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-6 py-3 font-semibold text-white shadow-lg shadow-sky-500/20 transition hover:-translate-y-0.5 text-sm">
                Create Quiz
            </button>
        </div>
    </form>
</div>

<script>
    function filterQuestions(subjectId) {
        const placeholder = document.getElementById('questions-placeholder');
        const list = document.getElementById('questions-list');
        const selectAllContainer = document.getElementById('select-all-container');
        const selectAllCheckbox = document.getElementById('select-all-checkbox');
        const rows = document.querySelectorAll('.question-row');
        
        // Reset check state on all questions
        const checkboxes = document.querySelectorAll('.question-checkbox');
        checkboxes.forEach(cb => cb.checked = false);
        if (selectAllCheckbox) selectAllCheckbox.checked = false;

        if (!subjectId) {
            placeholder.textContent = 'Please select a subject to load questions.';
            placeholder.classList.remove('hidden');
            list.classList.add('hidden');
            selectAllContainer.classList.add('hidden');
            updateStats();
            return;
        }

        let visibleCount = 0;
        rows.forEach(row => {
            if (row.getAttribute('data-subject-id') == subjectId) {
                row.classList.remove('hidden');
                visibleCount++;
            } else {
                row.classList.add('hidden');
            }
        });

        if (visibleCount > 0) {
            placeholder.classList.add('hidden');
            list.classList.remove('hidden');
            selectAllContainer.classList.remove('hidden');
        } else {
            placeholder.textContent = 'No questions found in this subject. Please add questions to the Question Bank first.';
            placeholder.classList.remove('hidden');
            list.classList.add('hidden');
            selectAllContainer.classList.add('hidden');
        }

        updateStats();
    }

    function toggleSelectAll(checked) {
        const activeSubjectId = document.getElementById('subject-selector').value;
        if (!activeSubjectId) return;

        const visibleCheckboxes = document.querySelectorAll(`.question-row[data-subject-id="${activeSubjectId}"] .question-checkbox`);
        visibleCheckboxes.forEach(cb => cb.checked = checked);
        
        updateStats();
    }

    function updateStats() {
        const checkedBoxes = document.querySelectorAll('.question-checkbox:checked');
        const activeSubjectId = document.getElementById('subject-selector').value;
        
        let count = 0;
        let marks = 0;
        
        checkedBoxes.forEach(cb => {
            const row = cb.closest('.question-row');
            if (row && row.getAttribute('data-subject-id') == activeSubjectId) {
                count++;
                marks += parseFloat(row.getAttribute('data-marks') || 0);
            } else {
                // Uncheck checkboxes that are not under the active subject (in case they got left checked somehow)
                cb.checked = false;
            }
        });

        document.getElementById('selected-questions-count').textContent = count;
        document.getElementById('selected-questions-marks').textContent = marks;
        
        // Update the select all checkbox status
        const selectAllCheckbox = document.getElementById('select-all-checkbox');
        if (selectAllCheckbox && activeSubjectId) {
            const visibleCheckboxes = document.querySelectorAll(`.question-row[data-subject-id="${activeSubjectId}"] .question-checkbox`);
            if (visibleCheckboxes.length > 0) {
                selectAllCheckbox.checked = (visibleCheckboxes.length === count);
            } else {
                selectAllCheckbox.checked = false;
            }
        }
    }

    // Run filter on load to preserve old input state if validation failed
    window.addEventListener('DOMContentLoaded', () => {
        const val = document.getElementById('subject-selector').value;
        if (val) {
            filterQuestions(val);
            
            // Re-apply old checked state
            @if(old('question_ids'))
                @foreach(old('question_ids') as $id)
                    const cb = document.getElementById('q-{{ $id }}');
                    if (cb) cb.checked = true;
                @endforeach
                updateStats();
            @endif
        }
    });
</script>
@endsection
