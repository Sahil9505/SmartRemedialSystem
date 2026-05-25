@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Edit Student')

@section('content')
<div class="mx-auto max-w-2xl px-4 py-6 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route($routeBase . '.index') }}" class="text-sky-400 hover:text-sky-300 font-semibold mb-4 inline-flex items-center text-sm">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Students
        </a>
        <h1 class="text-3xl font-bold text-white mt-2">Edit Student</h1>
        <p class="mt-2 text-sm text-slate-400">Update student account information</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white/5 rounded-3xl border border-white/10 p-8 shadow-2xl backdrop-blur">
        <form action="{{ route($routeBase . '.update', $student) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Student Info Display -->
            <div class="mb-6 pb-6 border-b border-white/10">
                <p class="text-sm text-slate-400">Student ID: <span class="text-white font-semibold">{{ $student->id }}</span></p>
                <p class="text-sm text-slate-400 mt-1">Registered: <span class="text-white font-semibold">{{ $student->created_at->format('M d, Y H:i') }}</span></p>
            </div>

            <!-- Name Field -->
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-300 mb-2">Student Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}" placeholder="Enter student's full name" class="w-full px-4 py-3 bg-slate-900 border @error('name') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition duration-200">
                @error('name')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email Field -->
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-300 mb-2">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}" placeholder="Enter student's email" class="w-full px-4 py-3 bg-slate-900 border @error('email') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition duration-200">
                @error('email')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Class Field -->
            <div>
                <label for="class_name" class="block text-sm font-semibold text-slate-300 mb-2">Class</label>
                <input type="text" id="class_name" name="class_name" value="{{ old('class_name', $student->class_name) }}" placeholder="e.g. DBMS-1, CS-A" class="w-full px-4 py-3 bg-slate-900 border @error('class_name') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition duration-200">
                <p class="mt-1.5 text-xs text-slate-400">Optional, used for class-wise filtering and analytics.</p>
                @error('class_name')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="roll_number" class="block text-sm font-semibold text-slate-300 mb-2">Roll Number</label>
                <input type="text" id="roll_number" name="roll_number" value="{{ old('roll_number', $student->roll_number) }}" placeholder="e.g. 2026-CS-101" class="w-full px-4 py-3 bg-slate-900 border @error('roll_number') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition duration-200">
                @error('roll_number')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="photo" class="block text-sm font-semibold text-slate-300 mb-2">Update Photo</label>
                <input type="file" id="photo" name="photo" class="w-full px-4 py-2 bg-slate-900 border @error('photo') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white focus:outline-none focus:border-sky-400 transition duration-200">
                @error('photo')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Field (Optional for Update) -->
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-300 mb-2">New Password (Optional)</label>
                <input type="password" id="password" name="password" placeholder="Leave blank to keep current password" class="w-full px-4 py-3 bg-slate-900 border @error('password') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition duration-200">
                <p class="mt-1.5 text-xs text-slate-400">Leave blank to keep the current password, or enter a new one (min. 8 characters)</p>
                @error('password')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Confirmation Field -->
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-300 mb-2">Confirm New Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter the new password" class="w-full px-4 py-3 bg-slate-900 border @error('password_confirmation') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition duration-200">
                @error('password_confirmation')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex gap-4 pt-6 border-t border-white/10">
                <button type="submit" class="flex-1 px-6 py-3 bg-sky-500 hover:bg-sky-400 text-white font-semibold rounded-full transition duration-200 flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Save Changes
                </button>
                <a href="{{ route($routeBase . '.index') }}" class="flex-1 px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-full transition duration-200 flex items-center justify-center">
                    Cancel
                </a>
            </div>
        </form>

        <!-- Delete Section -->
        <div class="mt-8 pt-8 border-t border-white/10">
            <h3 class="text-lg font-semibold text-white mb-4">Danger Zone</h3>
            <p class="text-sm text-slate-400 mb-4">Once you delete a student account, there is no going back. Please be certain.</p>
            <form method="POST" action="{{ route($routeBase . '.destroy', $student) }}" class="inline-block" onsubmit="return confirm('Are you absolutely sure you want to permanently delete this student? This action cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-6 py-3 bg-rose-500 hover:bg-rose-400 text-white font-semibold rounded-full transition duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Delete Student Permanently
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
