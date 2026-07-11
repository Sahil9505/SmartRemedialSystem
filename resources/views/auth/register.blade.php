@extends('layouts.guest')

@section('content')
<div 
    x-data="{ 
        role: '{{ old('role', $defaultRole ?? 'student') }}', 
        loading: false 
    }"
    class="relative min-h-screen flex items-center justify-center overflow-hidden bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.15),_transparent_45%),linear-gradient(135deg,_#030712_0%,_#0b1329_50%,_#030712_100%)] px-4 py-12 sm:px-6 lg:px-8"
>
    <!-- Background subtle animations & visual elements -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <!-- Floating ambient light 1 -->
        <div class="absolute left-[-10%] top-[-10%] h-[500px] w-[500px] rounded-full bg-sky-500/10 blur-[120px] animate-pulse" style="animation-duration: 10s;"></div>
        <!-- Floating ambient light 2 -->
        <div class="absolute right-[-10%] bottom-[-10%] h-[500px] w-[500px] rounded-full bg-indigo-500/10 blur-[120px] animate-pulse" style="animation-duration: 15s;"></div>
        
        <!-- Elegant grid layout -->
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.015)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.015)_1px,transparent_1px)] bg-[size:48px_48px] opacity-40"></div>
    </div>

    <!-- Center Card Container -->
    <div class="relative z-10 grid w-full max-w-6xl gap-6 lg:grid-cols-[0.9fr_1.1fr]">
        <div class="overflow-hidden rounded-[2rem] border border-white/[0.08] bg-slate-950/45 p-8 shadow-[0_32px_64px_-16px_rgba(0,0,0,0.6)] backdrop-blur-xl lg:p-10">
            <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-tr from-sky-500 to-indigo-600 shadow-lg shadow-sky-500/20 mb-5 ring-1 ring-white/15">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
            </div>

            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Create your account</p>
            <h1 class="mt-3 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                Join Uplift
            </h1>
            <p class="mt-3 max-w-xl text-sm leading-7 text-slate-400">
                Set up a student or teacher account and start using the platform with the correct role from the first screen.
            </p>

            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-white/[0.08] bg-slate-950/40 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Students</p>
                    <p class="mt-2 text-sm font-semibold text-white">Register with class and roll number details.</p>
                    <p class="mt-2 text-xs leading-6 text-slate-400">Use the student tab to create the right account structure for learning analytics.</p>
                </div>
                <div class="rounded-2xl border border-white/[0.08] bg-slate-950/40 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Teachers</p>
                    <p class="mt-2 text-sm font-semibold text-white">Register with employee code and department.</p>
                    <p class="mt-2 text-xs leading-6 text-slate-400">Use the teacher tab to create a teaching profile connected to the school workspace.</p>
                </div>
            </div>

            <div class="mt-8 rounded-2xl border border-sky-500/20 bg-sky-500/10 p-4 text-sm text-sky-100">
                You can switch roles before submitting. The page will keep the selected tab and validate the matching fields.
            </div>
        </div>

        <div class="overflow-hidden rounded-[2rem] border border-white/[0.08] bg-slate-950/40 p-8 shadow-[0_32px_64px_-16px_rgba(0,0,0,0.6)] backdrop-blur-xl lg:p-10">
            
            <!-- Role Selector Cards (Toggle layout) -->
            <div class="grid grid-cols-2 gap-4 mb-8">
                <!-- Student Card Toggle -->
                <button 
                    type="button" 
                    @click="role = 'student'"
                    class="flex flex-col items-center justify-center p-4 rounded-2xl border text-center transition duration-200 focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                    :class="role === 'student' ? 'border-sky-500 bg-sky-500/10 text-white shadow-lg shadow-sky-500/5' : 'border-white/[0.08] bg-slate-950/40 text-slate-400 hover:text-slate-200'"
                >
                    <svg class="h-6 w-6 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                    <span class="text-sm font-semibold">I am a Student</span>
                </button>

                <!-- Teacher Card Toggle -->
                <button 
                    type="button" 
                    @click="role = 'teacher'"
                    class="flex flex-col items-center justify-center p-4 rounded-2xl border text-center transition duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    :class="role === 'teacher' ? 'border-indigo-500 bg-indigo-500/10 text-white shadow-lg shadow-indigo-500/5' : 'border-white/[0.08] bg-slate-950/40 text-slate-400 hover:text-slate-200'"
                >
                    <svg class="h-6 w-6 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 012 2v8a2 2 0 01-2 2h-5a2 2 0 01-2-2v-5m3-3h3m-3 3h3" />
                    </svg>
                    <span class="text-sm font-semibold">I am a Teacher</span>
                </button>
            </div>

            <!-- Registration Form -->
            <form 
                method="POST" 
                action="{{ route('register') }}" 
                @submit="loading = true"
                class="space-y-4"
            >
                @csrf
                <input type="hidden" name="role" :value="role">

                <!-- Full Name Input -->
                <div class="space-y-1.5">
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Full Name
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name') }}"
                        required 
                        autofocus
                        class="w-full rounded-xl border border-white/[0.08] bg-slate-950/60 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10"
                        placeholder="John Doe"
                    >
                    @error('name')
                        <p class="text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email Input -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Email Address
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required
                        class="w-full rounded-xl border border-white/[0.08] bg-slate-950/60 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10"
                        placeholder="you@email.com"
                    >
                    @error('email')
                        <p class="text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Student specific fields -->
                <div x-show="role === 'student'" x-transition class="space-y-4">
                    <div class="space-y-1.5">
                        <label for="class_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Class / Year
                        </label>
                        <input 
                            type="text" 
                            id="class_name" 
                            name="class_name" 
                            value="{{ old('class_name') }}"
                            x-bind:required="role === 'student'"
                            class="w-full rounded-xl border border-white/[0.08] bg-slate-950/60 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10"
                            placeholder="Grade 10 / B.Tech 3rd Year"
                        >
                        @error('class_name')
                            <p class="text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="roll_number" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Roll Number
                        </label>
                        <input 
                            type="text" 
                            id="roll_number" 
                            name="roll_number" 
                            value="{{ old('roll_number') }}"
                            x-bind:required="role === 'student'"
                            class="w-full rounded-xl border border-white/[0.08] bg-slate-950/60 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10"
                            placeholder="e.g. 10245"
                        >
                        @error('roll_number')
                            <p class="text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Teacher specific fields -->
                <div x-show="role === 'teacher'" x-transition class="space-y-4" style="display: none;">
                    <div class="space-y-1.5">
                        <label for="employee_code" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Employee Code
                        </label>
                        <input 
                            type="text" 
                            id="employee_code" 
                            name="employee_code" 
                            value="{{ old('employee_code') }}"
                            x-bind:required="role === 'teacher'"
                            class="w-full rounded-xl border border-white/[0.08] bg-slate-950/60 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none transition duration-200 focus:border-indigo-400/50 focus:ring-4 focus:ring-indigo-500/10"
                            placeholder="e.g. EMP-9921"
                        >
                        @error('employee_code')
                            <p class="text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label for="department" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Department
                        </label>
                        <input 
                            type="text" 
                            id="department" 
                            name="department" 
                            value="{{ old('department') }}"
                            x-bind:required="role === 'teacher'"
                            class="w-full rounded-xl border border-white/[0.08] bg-slate-950/60 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none transition duration-200 focus:border-indigo-400/50 focus:ring-4 focus:ring-indigo-500/10"
                            placeholder="e.g. Computer Science"
                        >
                        @error('department')
                            <p class="text-xs text-rose-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Password Input -->
                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Password
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        autocomplete="new-password"
                        class="w-full rounded-xl border border-white/[0.08] bg-slate-950/60 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10"
                        placeholder="••••••••"
                    >
                    @error('password')
                        <p class="text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password Input -->
                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Confirm Password
                    </label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        class="w-full rounded-xl border border-white/[0.08] bg-slate-950/60 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10"
                        placeholder="••••••••"
                    >
                    @error('password_confirmation')
                        <p class="text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit"
                    :disabled="loading"
                    class="w-full mt-4 overflow-hidden rounded-xl bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/10 transition duration-200 hover:-translate-y-0.5 active:translate-y-0 focus:outline-none focus:ring-2 focus:ring-sky-500/20 disabled:opacity-75 disabled:cursor-not-allowed"
                >
                    <span x-show="loading" class="flex items-center justify-center gap-2" style="display: none;">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Creating Account...
                    </span>
                    <span x-show="!loading">
                        Register
                    </span>
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-xs text-slate-400 hover:text-sky-400 transition">
                    Already registered? <span class="font-medium text-sky-400">Login</span>
                </a>
            </div>
        </div>
        
        <!-- Footer Info -->
        <p class="mt-6 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Uplift Learning Inc. All rights reserved.
        </p>
    </div>
</div>
@endsection
