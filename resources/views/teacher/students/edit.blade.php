@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Edit Student')

@section('content')
<div class="space-y-4 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div class="space-y-2">
            <a href="{{ route($routeBase . '.index') }}" class="text-sky-400 hover:text-sky-300 font-semibold mb-4 inline-flex items-center gap-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Students
            </a>
            <div>
                <h1 class="text-4xl font-black tracking-tight text-white">Edit Student</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Update student profile details, update photo, or reset password.</p>
            </div>
        </div>
    </div>
</div>

<!-- Form Card -->
<div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl p-6 md:p-8 shadow-2xl">
    <form action="{{ route($routeBase . '.update', $student) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Student Info Header -->
        <div class="mb-6 pb-6 border-b border-white/10 grid gap-2">
            <p class="text-sm text-slate-400">Student ID: <span class="text-white font-semibold">{{ $student->id }}</span></p>
            <p class="text-sm text-slate-400">Registered On: <span class="text-white font-semibold">{{ $student->created_at->format('M d, Y H:i') }}</span></p>
        </div>

        <!-- Name Field -->
        <div>
            <label for="name" class="block text-sm font-semibold text-slate-300 mb-2">Student Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}" placeholder="Enter student's full name" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            @error('name')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Field -->
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-300 mb-2">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}" placeholder="Enter student's email" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            @error('email')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Class Field -->
        <div>
            <label for="class_name" class="block text-sm font-semibold text-slate-300 mb-2">Class</label>
            <input type="text" id="class_name" name="class_name" value="{{ old('class_name', $student->class_name) }}" placeholder="e.g. DBMS-1, CS-A" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            <p class="mt-1.5 text-xs text-slate-400">Optional, used for class-wise filtering and analytics.</p>
            @error('class_name')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Roll Number -->
        <div>
            <label for="roll_number" class="block text-sm font-semibold text-slate-300 mb-2">Roll Number</label>
            <input type="text" id="roll_number" name="roll_number" value="{{ old('roll_number', $student->roll_number) }}" placeholder="e.g. 2026-CS-101" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            @error('roll_number')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Photo -->
        <div>
            <label for="photo" class="block text-sm font-semibold text-slate-300 mb-2">Update Photo</label>
            <input type="file" id="photo" name="photo" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-white/10 file:text-white hover:file:bg-white/20">
            @error('photo')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Field (Optional for Update) -->
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-300 mb-2">New Password (Optional)</label>
            <input type="password" id="password" name="password" placeholder="Leave blank to keep current password" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            <p class="mt-1.5 text-xs text-slate-400">Leave blank to keep the current password, or enter a new one (min. 8 characters)</p>
            @error('password')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Confirmation Field -->
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-slate-300 mb-2">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter the new password" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            @error('password_confirmation')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="flex gap-4 pt-6 border-t border-white/10">
            <button type="submit" class="flex-1 inline-flex items-center justify-center rounded-full bg-gradient-to-r from-blue-500 via-cyan-500 to-sky-600 px-6 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition duration-200 hover:-translate-y-0.5">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Save Changes
            </button>
            <a href="{{ route($routeBase . '.index') }}" class="flex-1 inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10">
                Cancel
            </a>
        </div>
    </form>

    <!-- Delete Section -->
    <div class="mt-8 pt-8 border-t border-white/10">
        <h3 class="text-lg font-bold text-white mb-2">Danger Zone</h3>
        <p class="text-sm text-slate-400 mb-4">Permanently delete this student account. This action cannot be undone and will delete all related marks, attendance, and analytics records.</p>
        <form method="POST" action="{{ route($routeBase . '.destroy', $student) }}" class="inline-block" onsubmit="return confirm('Are you absolutely sure you want to permanently delete this student? This action cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center justify-center rounded-full bg-red-600 px-6 py-3 font-bold text-white shadow-lg shadow-red-500/20 transition duration-200 hover:-translate-y-0.5 hover:bg-red-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Delete Student Permanently
            </button>
        </form>
    </div>
</div>
@endsection
