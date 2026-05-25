@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Question Bank')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
                Quiz Repository
            </div>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Question Bank Management</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Manage a reusable repository of MCQs sorted by subject, difficulty, and marks. Reuse them across auto-graded Quizzes.</p>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('teacher.question-bank.create') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-sky-500/20 transition duration-200 hover:-translate-y-0.5">
                <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Question
            </a>
        </div>
    </div>
</div>

<div class="space-y-6">
    @if ($message = Session::get('success'))
        <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-2xl text-emerald-300 flex items-start">
            <svg class="w-6 h-6 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <div>
                <h3 class="font-bold">Success</h3>
                <p class="text-sm text-emerald-400/90">{{ $message }}</p>
            </div>
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white/5 rounded-3xl p-6 border border-white/10 backdrop-blur">
        <form method="GET" action="{{ route('teacher.question-bank.index') }}" class="grid gap-4 lg:grid-cols-[1fr_220px_220px_auto] lg:items-end">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">Search Questions</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search question text..." class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white placeholder:text-slate-500 outline-none transition focus:border-sky-400/40 focus:ring-0">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">Filter Subject</label>
                <select name="subject_id" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400/40 focus:ring-0">
                    <option value="">All Subjects</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected(request('subject_id') == $subject->id)>{{ $subject->name }} ({{ $subject->code }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">Filter Difficulty</label>
                <select name="difficulty" class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white outline-none transition focus:border-sky-400/40 focus:ring-0">
                    <option value="">All Difficulties</option>
                    <option value="easy" @selected(request('difficulty') == 'easy')>Easy</option>
                    <option value="medium" @selected(request('difficulty') == 'medium')>Medium</option>
                    <option value="hard" @selected(request('difficulty') == 'hard')>Hard</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-2xl bg-sky-500 px-5 py-3.5 font-semibold text-white shadow-lg shadow-sky-500/20 transition hover:bg-sky-400">Filter</button>
                @if (request('search') || request('subject_id') || request('difficulty'))
                    <a href="{{ route('teacher.question-bank.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 px-5 py-3.5 font-semibold text-white transition hover:bg-white/10">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Questions Grid -->
    @if ($questions->count() > 0)
        <div class="grid gap-6 md:grid-cols-2">
            @foreach ($questions as $question)
                <div class="bg-white/5 rounded-3xl p-6 border border-white/10 backdrop-blur relative overflow-hidden flex flex-col justify-between hover:border-white/20 transition duration-300">
                    <div class="absolute top-0 right-0 h-24 w-24 bg-sky-500/[0.03] rounded-full blur-2xl pointer-events-none"></div>

                    <!-- Card Header / Meta Badges -->
                    <div class="space-y-4">
                        <div class="flex flex-wrap gap-2 items-center justify-between">
                            <span class="inline-flex items-center rounded-md bg-sky-400/10 px-2.5 py-1 text-xs font-bold text-sky-300 border border-sky-400/20">
                                {{ $question->subject->code }}
                            </span>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold text-slate-400 bg-white/5 px-2.5 py-1 rounded-md border border-white/5">
                                    {{ $question->marks }} Marks
                                </span>
                                @if ($question->difficulty === 'easy')
                                    <span class="inline-flex items-center rounded-md bg-emerald-500/10 px-2.5 py-1 text-xs font-bold text-emerald-300 border border-emerald-500/20 uppercase">
                                        Easy
                                    </span>
                                @elseif ($question->difficulty === 'medium')
                                    <span class="inline-flex items-center rounded-md bg-amber-500/10 px-2.5 py-1 text-xs font-bold text-amber-300 border border-amber-500/20 uppercase">
                                        Medium
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-rose-500/10 px-2.5 py-1 text-xs font-bold text-rose-300 border border-rose-500/20 uppercase">
                                        Hard
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Question Text -->
                        <h3 class="text-base font-bold text-white leading-relaxed">
                            {{ $question->question_text }}
                        </h3>

                        <!-- MCQ Options -->
                        <div class="space-y-2 mt-4">
                            @foreach (['A' => $question->option_a, 'B' => $question->option_b, 'C' => $question->option_c, 'D' => $question->option_d] as $letter => $val)
                                @php
                                    $isCorrect = $question->correct_option === $letter;
                                @endphp
                                <div class="flex items-center p-3 rounded-2xl border text-xs font-medium {{ $isCorrect ? 'border-emerald-500/30 bg-emerald-500/10 text-emerald-200' : 'border-white/5 bg-slate-950/30 text-slate-300' }}">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-lg mr-3 font-bold {{ $isCorrect ? 'bg-emerald-500 text-slate-950' : 'bg-white/5 border border-white/10 text-slate-400' }}">
                                        {{ $letter }}
                                    </span>
                                    <span>{{ $val }}</span>
                                    @if ($isCorrect)
                                        <svg class="ml-auto w-4 h-4 text-emerald-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                        </svg>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <!-- Explanation -->
                        @if ($question->explanation)
                            <div class="mt-4 p-4 rounded-2xl bg-slate-900/60 border border-white/5 text-xs text-slate-400">
                                <span class="font-bold text-white block mb-1">Explanation:</span>
                                {{ $question->explanation }}
                            </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-2 mt-6 pt-4 border-t border-white/5">
                        <a href="{{ route('teacher.question-bank.edit', $question) }}" class="inline-flex items-center rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold text-sky-200 transition hover:bg-sky-400/15">
                            Edit Question
                        </a>
                        <form action="{{ route('teacher.question-bank.destroy', $question) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this question?')" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center rounded-full border border-rose-500/20 bg-rose-500/10 px-4 py-2 text-xs font-semibold text-rose-300 transition hover:bg-rose-500/15">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($questions->hasPages())
            <div class="mt-6 border-t border-white/10 pt-4">
                {{ $questions->links() }}
            </div>
        @endif
    @else
        <div class="bg-white/5 rounded-3xl border border-white/10 p-16 text-center">
            <svg class="mx-auto h-12 w-12 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="mt-4 text-lg font-bold text-white">No questions found</h3>
            <p class="mt-2 text-slate-400 text-sm">Add multiple-choice questions to build your question bank.</p>
            <a href="{{ route('teacher.question-bank.create') }}" class="mt-5 inline-flex items-center rounded-full bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-5 py-3 font-semibold text-white shadow-lg shadow-sky-500/20 transition hover:-translate-y-0.5">
                <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Question
            </a>
        </div>
    @endif
</div>
@endsection
