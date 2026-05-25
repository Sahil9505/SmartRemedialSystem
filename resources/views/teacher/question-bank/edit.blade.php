@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Edit Question')

@section('content')
<div class="space-y-4 mb-6 max-w-4xl mx-auto">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
                Question Builder
            </div>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Edit Question Details</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Update options, difficulty, correct answer, or explanation for this question.</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white/5 border border-white/10 rounded-3xl p-6 md:p-8 shadow-2xl backdrop-blur max-w-4xl mx-auto">
    <form action="{{ route('teacher.question-bank.update', $questionBank) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Subject, Marks, and Difficulty -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Subject Selection -->
            <div>
                <label class="block text-slate-300 font-semibold mb-3">
                    Select Subject <span class="text-red-400">*</span>
                </label>
                <select name="subject_id" required class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                    <option value="">-- Choose Subject --</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ old('subject_id', $questionBank->subject_id) == $subject->id ? 'selected' : '' }}>
                            {{ $subject->name }} ({{ $subject->code }})
                        </option>
                    @endforeach
                </select>
                @error('subject_id')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Marks -->
            <div>
                <label class="block text-slate-300 font-semibold mb-3">
                    Question Marks <span class="text-red-400">*</span>
                </label>
                <input type="number" name="marks" required min="1" max="100" value="{{ old('marks', $questionBank->marks) }}" placeholder="1" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                @error('marks')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Difficulty -->
            <div>
                <label class="block text-slate-300 font-semibold mb-3">
                    Difficulty Level <span class="text-red-400">*</span>
                </label>
                <select name="difficulty" required class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                    <option value="easy" {{ old('difficulty', $questionBank->difficulty) == 'easy' ? 'selected' : '' }}>Easy</option>
                    <option value="medium" {{ old('difficulty', $questionBank->difficulty) == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="hard" {{ old('difficulty', $questionBank->difficulty) == 'hard' ? 'selected' : '' }}>Hard</option>
                </select>
                @error('difficulty')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Question Text -->
        <div>
            <label class="block text-slate-300 font-semibold mb-3">
                Question Text <span class="text-red-400">*</span>
            </label>
            <textarea name="question_text" required rows="3" placeholder="Type the question content here..." class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">{{ old('question_text', $questionBank->question_text) }}</textarea>
            @error('question_text')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- MCQ Options Grid -->
        <div class="mt-8 pt-6 border-t border-white/10">
            <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                <span class="w-1.5 h-6 bg-gradient-to-b from-sky-400 to-cyan-300 rounded-full mr-3"></span>
                Define Multiple-Choice Options
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Option A -->
                <div>
                    <label class="block text-slate-300 font-semibold mb-3">Option A <span class="text-red-400">*</span></label>
                    <input type="text" name="option_a" required value="{{ old('option_a', $questionBank->option_a) }}" placeholder="Answer choice A" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                    @error('option_a')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Option B -->
                <div>
                    <label class="block text-slate-300 font-semibold mb-3">Option B <span class="text-red-400">*</span></label>
                    <input type="text" name="option_b" required value="{{ old('option_b', $questionBank->option_b) }}" placeholder="Answer choice B" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                    @error('option_b')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Option C -->
                <div>
                    <label class="block text-slate-300 font-semibold mb-3">Option C <span class="text-red-400">*</span></label>
                    <input type="text" name="option_c" required value="{{ old('option_c', $questionBank->option_c) }}" placeholder="Answer choice C" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                    @error('option_c')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Option D -->
                <div>
                    <label class="block text-slate-300 font-semibold mb-3">Option D <span class="text-red-400">*</span></label>
                    <input type="text" name="option_d" required value="{{ old('option_d', $questionBank->option_d) }}" placeholder="Answer choice D" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                    @error('option_d')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6 border-t border-white/10">
            <!-- Correct Option -->
            <div class="md:col-span-1">
                <label class="block text-slate-300 font-semibold mb-3">
                    Correct Option <span class="text-red-400">*</span>
                </label>
                <select name="correct_option" required class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">
                    <option value="">-- Choose Option --</option>
                    <option value="A" {{ old('correct_option', $questionBank->correct_option) == 'A' ? 'selected' : '' }}>Option A</option>
                    <option value="B" {{ old('correct_option', $questionBank->correct_option) == 'B' ? 'selected' : '' }}>Option B</option>
                    <option value="C" {{ old('correct_option', $questionBank->correct_option) == 'C' ? 'selected' : '' }}>Option C</option>
                    <option value="D" {{ old('correct_option', $questionBank->correct_option) == 'D' ? 'selected' : '' }}>Option D</option>
                </select>
                @error('correct_option')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Explanation -->
            <div class="md:col-span-2">
                <label class="block text-slate-300 font-semibold mb-3">
                    Explanation
                </label>
                <textarea name="explanation" rows="2" placeholder="Add explanation detailing why the selected option is correct..." class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 transition">{{ old('explanation', $questionBank->explanation) }}</textarea>
                @error('explanation')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/5">
            <a href="{{ route('teacher.question-bank.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10 text-sm">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-6 py-3 font-semibold text-white shadow-lg shadow-sky-500/20 transition hover:-translate-y-0.5 text-sm">
                Update Question
            </button>
        </div>
    </form>
</div>
@endsection
