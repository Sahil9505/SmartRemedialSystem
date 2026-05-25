@extends('layouts.guest')

@section('content')
@php
    $isAdmin = ($guard === 'admin');
    $activeGuard = old('guard', $isAdmin ? 'admin' : ($guard === 'teacher' ? 'teacher' : 'student'));
    // Unified login endpoint — the guard is passed as a hidden input and server will auto-detect role.
    $loginAction = $isAdmin ? route('admin.login.store', absolute: false) : route('login.store', absolute: false);
@endphp

<div 
    x-data="{ 
        activeTab: '{{ $activeGuard }}', 
        showPassword: false, 
        loading: false,
        email: '{{ old('email') }}',
        password: '',
        errorsPresent: {{ $errors->any() ? 'true' : 'false' }}
    }"
    class="relative min-h-screen flex items-center justify-center overflow-hidden bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.15),_transparent_45%),linear-gradient(135deg,_#030712_0%,_#0b1329_50%,_#030712_100%)] px-4 py-12 sm:px-6 lg:px-8"
>
    <!-- Background subtle animations & visual elements -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <!-- Floating ambient light 1 -->
        <div class="absolute left-[-10%] top-[-10%] h-[500px] w-[500px] rounded-full bg-sky-500/10 blur-[120px] animate-pulse" style="animation-duration: 10s;"></div>
        <!-- Floating ambient light 2 -->
        <div class="absolute right-[-10%] bottom-[-10%] h-[500px] w-[500px] rounded-full bg-indigo-500/10 blur-[120px] animate-pulse" style="animation-duration: 15s;"></div>
        <!-- Floating ambient light 3 (Centered background glow) -->
        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 h-[350px] w-[350px] rounded-full bg-blue-500/5 blur-[90px]"></div>
        
        <!-- Elegant grid layout -->
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.015)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.015)_1px,transparent_1px)] bg-[size:48px_48px] opacity-40"></div>
    </div>

    <!-- Center Card Container -->
    <div class="relative w-full max-w-[460px] z-10 transition-all duration-300">
        
        <!-- Branding Logo & Header -->
        <div class="mb-8 text-center">
            <!-- Modern abstract logo -->
            <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-tr from-sky-500 to-indigo-600 shadow-lg shadow-sky-500/20 mb-4 ring-1 ring-white/15">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
            </div>
            
            <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Welcome to Uplift
            </h1>
            <p class="mt-2.5 text-sm text-slate-400">
                Enter your credentials to access your dashboard.
            </p>
        </div>

        <!-- Glassmorphism Card -->
        <div class="overflow-hidden rounded-3xl border border-white/[0.08] bg-slate-950/40 p-8 shadow-[0_32px_64px_-16px_rgba(0,0,0,0.6)] backdrop-blur-xl">
            
            @if (!$isAdmin)
                <!-- Modern Segmented Tab Control (Student / Teacher Toggle) -->
                <div class="relative flex rounded-xl bg-slate-950/80 p-1 border border-white/[0.06] mb-8">
                    <!-- Sliding active indicator background -->
                    <div 
                        class="absolute top-1 bottom-1 left-1 rounded-lg bg-white/[0.07] border border-white/[0.08] shadow-md transition-all duration-300 ease-out"
                        :style="activeTab === 'student' ? 'width: calc(50% - 4px); transform: translateX(0);' : 'width: calc(50% - 4px); transform: translateX(100%);'"
                    ></div>
                    
                    <!-- Student Option -->
                    <button 
                        type="button"
                        id="student-tab"
                        @click="activeTab = 'student'"
                        class="relative w-1/2 py-2.5 text-sm font-medium rounded-lg transition duration-200 focus:outline-none z-10"
                        :class="activeTab === 'student' ? 'text-white' : 'text-slate-400 hover:text-slate-200'"
                    >
                        <span class="flex items-center justify-center gap-2">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                            </svg>
                            Student
                        </span>
                    </button>
                    
                    <!-- Teacher Option -->
                    <button 
                        type="button"
                        id="teacher-tab"
                        @click="activeTab = 'teacher'"
                        class="relative w-1/2 py-2.5 text-sm font-medium rounded-lg transition duration-200 focus:outline-none z-10"
                        :class="activeTab === 'teacher' ? 'text-white' : 'text-slate-400 hover:text-slate-200'"
                    >
                        <span class="flex items-center justify-center gap-2">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 012 2v8a2 2 0 01-2 2h-5a2 2 0 01-2-2v-5m3-3h3m-3 3h3" />
                            </svg>
                            Teacher
                        </span>
                    </button>
                </div>
            @endif

            <!-- Unified Authentication Form -->
            <form 
                method="POST" 
                action="{{ $loginAction }}" 
                @submit="loading = true"
                class="space-y-6"
            >
                @csrf
                <!-- Dynamic Guard Attribute -->
                <input type="hidden" name="guard" value="{{ $isAdmin ? 'admin' : $activeGuard }}" :value="activeTab">

                <!-- Alert for General Validation Errors -->
                @if ($errors->any())
                    <div class="rounded-xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-300">
                        <div class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span class="font-semibold">Authentication failed</span>
                        </div>
                        <p class="mt-1 text-xs text-rose-400/90">Please review your credentials and try again.</p>
                    </div>
                @endif

                <!-- Email Input Group -->
                <div class="space-y-2">
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Email Address
                    </label>
                    <div class="relative">
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            x-model="email"
                            value="{{ old('email') }}"
                            required 
                            autofocus 
                            autocomplete="username"
                            class="w-full rounded-xl border bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 outline-none transition duration-200 focus:ring-4 disabled:opacity-50 disabled:cursor-not-allowed"
                            :class="errorsPresent ? 'border-rose-500/50 focus:border-rose-500 focus:ring-rose-500/10' : 'border-white/[0.08] focus:border-sky-400/50 focus:ring-sky-500/10'"
                            placeholder="you@example.com"
                        >
                    </div>
                    @error('email')
                        <p class="text-xs text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Input Group -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Password
                        </label>
                        @if (Route::has('password.request') && !$isAdmin)
                            <a href="{{ route('password.request') }}" class="text-xs font-medium text-sky-400 transition hover:text-sky-300">
                                Forgot password?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <input 
                            id="password" 
                            name="password" 
                            x-model="password"
                            :type="showPassword ? 'text' : 'password'"
                            required 
                            autocomplete="current-password"
                            class="w-full rounded-xl border bg-slate-950/60 pl-4 pr-11 py-3 text-sm text-white placeholder-slate-500 outline-none transition duration-200 focus:ring-4 disabled:opacity-50 disabled:cursor-not-allowed"
                            :class="errorsPresent ? 'border-rose-500/50 focus:border-rose-500 focus:ring-rose-500/10' : 'border-white/[0.08] focus:border-sky-400/50 focus:ring-sky-500/10'"
                            placeholder="••••••••"
                        >
                        <!-- Password Visibility Toggle -->
                        <button 
                            type="button"
                            id="password-toggle"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-200 transition focus:outline-none"
                        >
                            <!-- Eye icon -->
                            <svg x-show="!showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <!-- Eye off icon -->
                            <svg x-show="showPassword" class="h-4 w-4" style="display: none;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me Custom Styled Checkbox -->
                <div class="flex items-center">
                    <label class="relative flex items-center gap-2.5 cursor-pointer group">
                        <input 
                            type="checkbox" 
                            id="remember" 
                            name="remember"
                            class="peer sr-only"
                        >
                        <!-- Custom checkbox container -->
                        <div class="h-5 w-5 rounded border border-white/[0.12] bg-slate-950/80 transition duration-200 peer-checked:bg-sky-500 peer-checked:border-sky-400 flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-sky-500/20 group-hover:border-white/20">
                            <!-- Check icon -->
                            <svg class="h-3 w-3 text-white scale-0 transition-transform duration-200 peer-checked:scale-100" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span class="text-xs text-slate-400 group-hover:text-slate-300 transition select-none">
                            Keep me signed in
                        </span>
                    </label>
                </div>

                <!-- Login Submit Button -->
                <button 
                    type="submit"
                    :disabled="loading"
                    class="relative w-full overflow-hidden rounded-xl bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-sky-500/10 transition duration-200 hover:-translate-y-0.5 active:translate-y-0 focus:outline-none focus:ring-2 focus:ring-sky-500/20 disabled:opacity-75 disabled:cursor-not-allowed disabled:transform-none"
                >
                    <!-- Button Loading State -->
                    <span x-show="loading" class="flex items-center justify-center gap-2" style="display: none;">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Authenticating...
                    </span>
                    <span x-show="!loading">
                        Sign In
                    </span>
                </button>
            </form>
        </div>
        
        <!-- Footer Info -->
        <p class="mt-8 text-center text-xs text-slate-500 select-none">
            &copy; {{ date('Y') }} Uplift Learning Inc. All rights reserved.
        </p>
    </div>
</div>
@endsection
