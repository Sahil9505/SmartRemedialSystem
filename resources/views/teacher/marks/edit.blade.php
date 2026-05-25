@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Edit Marks Record')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <a href="{{ route($routeBase . '.index') }}" class="text-sky-400 hover:text-sky-300 font-semibold mb-4 inline-flex items-center gap-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to List
            </a>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Edit {{ $moduleLabel ?? 'Record' }}</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Update the mark details, subject, or date for this record.</p>
            </div>
        </div>
    </div>
</div>

<!-- Form Card -->
<div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl p-6 md:p-8 shadow-2xl">
    <form action="{{ route($routeBase . '.update', $mark) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Student Info Header -->
        <div class="mb-6 pb-6 border-b border-white/10 grid gap-2">
            <p class="text-sm text-slate-400">Student: <span class="text-white font-semibold">{{ $mark->student->name }}</span></p>
            <p class="text-sm text-slate-400">Subject: <span class="text-white font-semibold">{{ $mark->subject->name }}</span></p>
        </div>

        <!-- Student Selection -->
        <div>
            <label for="student_id" class="block text-sm font-semibold text-slate-300 mb-2">Student</label>
            <select id="student_id" name="student_id" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
                <option value="">Select a student...</option>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}" @if (old('student_id', $mark->student_id) == $student->id) selected @endif>{{ $student->name }} ({{ $student->email }})</option>
                @endforeach
            </select>
            @error('student_id')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Subject Selection -->
        <div>
            <label for="subject_id" class="block text-sm font-semibold text-slate-300 mb-2">Subject</label>
            <select id="subject_id" name="subject_id" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
                <option value="">Select a subject...</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}" @if (old('subject_id', $mark->subject_id) == $subject->id) selected @endif>{{ $subject->name }}</option>
                @endforeach
            </select>
            @error('subject_id')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Score -->
        <div>
            <label for="score" class="block text-sm font-semibold text-slate-300 mb-2">Score Obtained</label>
            <input type="number" id="score" name="score" value="{{ old('score', $mark->score) }}" step="0.01" placeholder="Enter score obtained" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            @error('score')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Max Score -->
        <div>
            <label for="max_score" class="block text-sm font-semibold text-slate-300 mb-2">Maximum Score</label>
            <input type="number" id="max_score" name="max_score" value="{{ old('max_score', $mark->max_score) }}" step="0.01" placeholder="Total marks for this test" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            @error('max_score')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Date -->
        <div>
            <label for="recorded_at" class="block text-sm font-semibold text-slate-300 mb-2">Date</label>
            <input type="date" id="recorded_at" name="recorded_at" value="{{ old('recorded_at', $mark->recorded_at->format('Y-m-d')) }}" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            @error('recorded_at')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Notes -->
        <div>
            <label for="notes" class="block text-sm font-semibold text-slate-300 mb-2">Notes (Optional)</label>
            <textarea id="notes" name="notes" rows="3" placeholder="Add any notes or comments about this mark..." class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">{{ old('notes', $mark->notes) }}</textarea>
            @error('notes')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="flex gap-4 pt-6 border-t border-white/10">
            <button type="submit" class="flex-1 inline-flex items-center justify-center rounded-full bg-gradient-to-r from-blue-500 via-cyan-500 to-sky-600 px-6 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition duration-200 hover:-translate-y-0.5">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Update Record
            </button>
            <a href="{{ route($routeBase . '.index') }}" class="flex-1 inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10">
                Cancel
            </a>
        </div>
    </form>

    <!-- Delete Section -->
    <div class="mt-8 pt-8 border-t border-white/10">
        <h3 class="text-lg font-bold text-white mb-2">Delete Record</h3>
        <p class="text-sm text-slate-400 mb-4">Permanently delete this academic mark record. This action is irreversible.</p>
        <form method="POST" action="{{ route($routeBase . '.destroy', $mark) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this record?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center justify-center rounded-full bg-red-600 px-6 py-3 font-bold text-white shadow-lg shadow-red-500/20 transition duration-200 hover:-translate-y-0.5 hover:bg-red-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Delete Record
            </button>
        </form>
    </div>
</div>
@endsection
