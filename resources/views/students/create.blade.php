@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Add Student')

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
        <h1 class="text-3xl font-bold text-white mt-2">Add New Student</h1>
        <p class="mt-2 text-sm text-slate-400">Create a new student account and set their login credentials</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white/5 rounded-3xl border border-white/10 p-8 shadow-2xl backdrop-blur">
        <form action="{{ route($routeBase . '.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Name Field -->
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-300 mb-2">Student Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter student's full name" class="w-full px-4 py-3 bg-slate-900 border @error('name') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition duration-200">
                @error('name')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email Field -->
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-300 mb-2">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter student's email" class="w-full px-4 py-3 bg-slate-900 border @error('email') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition duration-200">
                @error('email')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Class Field -->
            <div>
                <label for="class_name" class="block text-sm font-semibold text-slate-300 mb-2">Class</label>
                <input type="text" id="class_name" name="class_name" value="{{ old('class_name') }}" placeholder="e.g. DBMS-1, CS-A" class="w-full px-4 py-3 bg-slate-900 border @error('class_name') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition duration-200">
                <p class="mt-1.5 text-xs text-slate-400">Optional, used for class-wise filtering and analytics.</p>
                @error('class_name')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="roll_number" class="block text-sm font-semibold text-slate-300 mb-2">Roll Number</label>
                <input type="text" id="roll_number" name="roll_number" value="{{ old('roll_number') }}" placeholder="e.g. 2026-CS-101" class="w-full px-4 py-3 bg-slate-900 border @error('roll_number') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition duration-200">
                @error('roll_number')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="photo" class="block text-sm font-semibold text-slate-300 mb-2">Photo</label>
                <input type="file" id="photo" name="photo" class="w-full px-4 py-2 bg-slate-900 border @error('photo') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white focus:outline-none focus:border-sky-400 transition duration-200">
                @error('photo')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Field -->
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-300 mb-2">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter a strong password (min. 8 characters)" class="w-full px-4 py-3 bg-slate-900 border @error('password') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition duration-200">
                <p class="mt-1.5 text-xs text-slate-400">Password must be at least 8 characters long</p>
                @error('password')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Confirmation Field -->
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-300 mb-2">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter the password" class="w-full px-4 py-3 bg-slate-900 border @error('password_confirmation') border-rose-500 @else border-white/10 @enderror rounded-2xl text-white placeholder-slate-500 focus:outline-none focus:border-sky-400 transition duration-200">
                @error('password_confirmation')
                    <p class="mt-1 text-sm text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex gap-4 pt-6 border-t border-white/10">
                <button type="submit" class="flex-1 px-6 py-3 bg-sky-500 hover:bg-sky-400 text-white font-semibold rounded-full transition duration-200 flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Create Student
                </button>
                <a href="{{ route($routeBase . '.index') }}" class="flex-1 px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-full transition duration-200 flex items-center justify-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
