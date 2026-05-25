@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Add New Student')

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
                <h1 class="text-4xl font-black tracking-tight text-white">Add New Student</h1>
                <p class="mt-3 text-sm leading-7 text-slate-400">Create a new student profile and set up their login credentials.</p>
            </div>
        </div>
    </div>
</div>

<!-- Form Card -->
<div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl p-6 md:p-8 shadow-2xl">
    <form action="{{ route($routeBase . '.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Name Field -->
        <div>
            <label for="name" class="block text-sm font-semibold text-slate-300 mb-2">Student Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter student's full name" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            @error('name')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Field -->
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-300 mb-2">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter student's email" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            @error('email')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Class Field -->
        <div>
            <label for="class_name" class="block text-sm font-semibold text-slate-300 mb-2">Class</label>
            <input type="text" id="class_name" name="class_name" value="{{ old('class_name') }}" placeholder="e.g. DBMS-1, CS-A" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            <p class="mt-1.5 text-xs text-slate-400">Optional, used for class-wise filtering and analytics.</p>
            @error('class_name')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Roll Number -->
        <div>
            <label for="roll_number" class="block text-sm font-semibold text-slate-300 mb-2">Roll Number</label>
            <input type="text" id="roll_number" name="roll_number" value="{{ old('roll_number') }}" placeholder="e.g. 2026-CS-101" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            @error('roll_number')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Photo -->
        <div>
            <label for="photo" class="block text-sm font-semibold text-slate-300 mb-2">Photo</label>
            <input type="file" id="photo" name="photo" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-white/10 file:text-white hover:file:bg-white/20">
            @error('photo')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Field -->
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-300 mb-2">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter a strong password (min. 8 characters)" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            <p class="mt-1.5 text-xs text-slate-400">Password must be at least 8 characters long</p>
            @error('password')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Confirmation Field -->
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-slate-300 mb-2">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter the password" class="w-full bg-slate-900/70 border border-white/10 text-white rounded-2xl py-3 px-4 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition">
            @error('password_confirmation')
                <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Actions -->
        <div class="flex gap-4 pt-6 border-t border-white/10">
            <button type="submit" class="flex-1 inline-flex items-center justify-center rounded-full bg-gradient-to-r from-blue-500 via-cyan-500 to-sky-600 px-6 py-3 font-bold text-white shadow-lg shadow-cyan-500/20 transition duration-200 hover:-translate-y-0.5">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Create Student
            </button>
            <a href="{{ route($routeBase . '.index') }}" class="flex-1 inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
