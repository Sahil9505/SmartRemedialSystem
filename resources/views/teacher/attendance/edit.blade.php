@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Edit Attendance')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <a href="{{ route('teacher.attendance.index') }}" class="text-sky-400 hover:text-sky-300 font-semibold mb-4 inline-flex items-center gap-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Attendance
            </a>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Edit Attendance</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Update attendance percentage, dates, or notes for this record.</p>
            </div>
        </div>
    </div>
</div>

<!-- Form Card -->
<div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl p-6 md:p-8 shadow-2xl">
    <form action="{{ route('teacher.attendance.update', $attendance) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Attendance Info Header -->
        <div class="mb-6 pb-6 border-b border-white/10 grid gap-2">
            <p class="text-sm text-slate-400">Student: <span class="text-white font-semibold">{{ $attendance->student->name }}</span></p>
            <p class="text-sm text-slate-400">Subject: <span class="text-white font-semibold">{{ $attendance->subject->name }}</span></p>
            <p class="text-sm text-slate-400">Current Record: <span class="text-sky-300 font-bold bg-sky-500/10 px-2 py-0.5 rounded-full border border-sky-500/20">{{ number_format($attendance->percentage, 1) }}%</span></p>
        </div>

        <!-- Student Selection -->
        <div>
            <label for="student_id" class="block text-sm font-semibold text-slate-300 mb-2">Student</label>
            <select id="student_id" name="student_id" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
                <option value="">Select a student...</option>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}" @if (old('student_id', $attendance->student_id) == $student->id) selected @endif>{{ $student->name }} ({{ $student->email }})</option>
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
                    <option value="{{ $subject->id }}" @if (old('subject_id', $attendance->subject_id) == $subject->id) selected @endif>{{ $subject->name }}</option>
                @endforeach
            </select>
            @error('subject_id')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Attendance Percentage -->
        <div>
            <label for="score" class="block text-sm font-semibold text-slate-300 mb-2">Attendance Percentage</label>
            <div class="relative">
                <input type="number" id="score" name="score" value="{{ old('score', $attendance->score) }}" min="0" max="100" step="0.01" placeholder="Enter attendance percentage (0-100)" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
                <span class="absolute right-4 top-3 text-slate-400 text-lg font-bold">%</span>
            </div>
            @error('score')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
            <p class="mt-2 text-xs text-slate-400">Enter a value between 0 and 100</p>
        </div>

        <!-- Attendance Progress Indicator -->
        <div class="bg-slate-900/50 border border-white/10 rounded-2xl p-4">
            <p class="text-sm font-semibold text-slate-300 mb-3 font-bold uppercase tracking-wider">Attendance Scale:</p>
            <div class="space-y-2">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-emerald-500 rounded-full mr-2"></div>
                    <span class="text-sm text-slate-300">75-100% - Good Attendance</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></div>
                    <span class="text-sm text-slate-300">50-74% - Fair Attendance</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                    <span class="text-sm text-slate-300">0-49% - Poor Attendance</span>
                </div>
            </div>
        </div>

        <!-- Date -->
        <div>
            <label for="recorded_at" class="block text-sm font-semibold text-slate-300 mb-2">Date</label>
            <input type="date" id="recorded_at" name="recorded_at" value="{{ old('recorded_at', $attendance->recorded_at->format('Y-m-d')) }}" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            @error('recorded_at')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Notes -->
        <div>
            <label for="notes" class="block text-sm font-semibold text-slate-300 mb-2">Notes (Optional)</label>
            <textarea id="notes" name="notes" rows="3" placeholder="Add any notes or comments about attendance..." class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">{{ old('notes', $attendance->notes) }}</textarea>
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
                Update Attendance
            </button>
            <a href="{{ route('teacher.attendance.index') }}" class="flex-1 inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10">
                Cancel
            </a>
        </div>
    </form>

    <!-- Delete Section -->
    <div class="mt-8 pt-8 border-t border-white/10">
        <h3 class="text-lg font-bold text-white mb-2">Delete Attendance Record</h3>
        <p class="text-sm text-slate-400 mb-4">Permanently delete this attendance record from the database. This action is irreversible.</p>
        <form method="POST" action="{{ route('teacher.attendance.destroy', $attendance) }}" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this attendance record?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center justify-center rounded-full bg-red-600 px-6 py-3 font-bold text-white shadow-lg shadow-red-500/20 transition duration-200 hover:-translate-y-0.5 hover:bg-red-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Delete Attendance
            </button>
        </form>
    </div>
</div>
@endsection
