@extends('layouts.student')

@section('page_title', 'Dashboard')

@section('content')
<div class="space-y-8 pb-8 animate-fade-in">

    {{-- AI Status Indicators: auto-hide after load --}}
    <div id="student-ai-status" class="space-y-2">
        <x-ai-indicator label="Analyzing learning profile..."  color="teal"   :hide-after-ms="2000" />
        <x-ai-indicator label="Generating recommendations..."  color="indigo" :hide-after-ms="2800" />
        <x-ai-indicator label="Building capacity plan..."       color="amber"  :hide-after-ms="3400" />
    </div>

    <!-- Conditional Password Change Banner (Required for test compatibility) -->
    @if(auth()->user()->must_change_password)
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-3xl border border-rose-500/20 bg-rose-500/10 p-5 text-rose-300 shadow-xl backdrop-blur-md">
            <div class="flex items-center gap-3">
                <svg class="h-6 w-6 text-rose-400 shrink-0 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <div class="text-sm">
                    <span class="font-bold">Security Alert:</span> Please update your password to secure your account.
                </div>
            </div>
            <a href="{{ route('setup.password') }}" class="rounded-xl bg-rose-500/20 px-4 py-2 text-xs font-bold text-white border border-rose-500/30 hover:bg-rose-500/30 transition self-start sm:self-auto">
                Change Password &rarr;
            </a>
        </div>
    @endif

    <!-- SECTION 1: GREETING, RISK STATUS & LEARNING STYLE (Top Priority) -->
    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Greeting & Risk Status Panel -->
        <div class="lg:col-span-2 relative overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/60 p-6 md:p-8 shadow-2xl backdrop-blur-md">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-indigo-500/5 blur-3xl"></div>
            <div class="absolute -left-10 -bottom-10 h-40 w-40 rounded-full bg-teal-500/5 blur-3xl"></div>
            
            <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6 h-full justify-center">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="rounded-full bg-indigo-500/10 px-3 py-1 text-xs font-semibold text-indigo-400 border border-indigo-500/20 uppercase tracking-wider">
                            Academic Status Overview
                        </span>
                        @if($isSlowLearner)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-500/10 px-3 py-1 text-xs font-bold text-rose-400 border border-rose-500/20 animate-pulse">
                                <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                                Focus Mode Active (High Risk)
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-green-500/10 px-3 py-1 text-xs font-bold text-green-400 border border-green-500/20">
                                <span class="h-2 w-2 rounded-full bg-green-500"></span>
                                Steady Progress (Low Risk)
                            </span>
                        @endif
                    </div>
                    <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight">
                        {{ $greeting }}, <span class="bg-gradient-to-r from-indigo-200 via-teal-200 to-indigo-100 bg-clip-text text-transparent">{{ $student->name }}</span>!
                    </h1>
                    <p class="max-w-xl text-sm text-slate-400 leading-relaxed">
                        Track your academic dashboard signals, review personalized recommendations, and complete daily micro-actions to level up your study performance.
                    </p>
                </div>

                <!-- Study Streak Block -->
                <div class="shrink-0 flex items-center gap-4 bg-slate-950/60 border border-white/10 px-6 py-4 rounded-2xl shadow-inner self-start md:self-auto">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-500/10 border border-orange-500/20 text-orange-500">
                        <svg class="h-7 w-7 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-white leading-none">{{ $streak }} {{ Str::plural('Day', $streak) }}</div>
                        <div class="text-[10px] uppercase font-bold text-orange-400 tracking-wider mt-1">Study Streak</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Learning Style Detection Card -->
        <div class="rounded-[2rem] border border-white/10 bg-slate-900/60 p-6 shadow-2xl backdrop-blur-md flex flex-col justify-between hover:border-teal-500/20 transition-all duration-300">
            <div class="space-y-4">
                <span class="inline-flex items-center gap-2 rounded-full border border-teal-400/20 bg-teal-400/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-teal-300">
                    Learning Style Detection
                </span>
                <h3 class="text-xl font-extrabold text-white leading-tight">
                    {{ $learningProfile['learning_style'] ?? 'Reading/Writing Learner' }}
                </h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Personalized teaching strategies are mapped directly to your visual, auditory, and kinesthetic quiz and assignment logs.
                </p>
            </div>
            <div class="mt-4 pt-4 border-t border-white/5 flex items-center justify-between">
                <div>
                    <p class="text-[9px] font-bold uppercase tracking-wider text-slate-500">Confidence</p>
                    <p class="text-lg font-black text-teal-300">{{ number_format($learningProfile['confidence'] ?? 0, 0) }}%</p>
                </div>
                <a href="{{ route('student.learning-profile') }}" class="rounded-xl border border-teal-500/20 bg-teal-500/10 px-3.5 py-2 text-xs font-bold text-teal-300 hover:bg-teal-500/20 transition">
                    Profile Detail &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- SECTION: ACADEMIC SCORES & GRADES -->
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-white tracking-tight flex items-center gap-2">
            <svg class="h-5 w-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Academic Scores & Grades
        </h2>
        
        <div class="grid gap-6 sm:grid-cols-3">
            @forelse($latestMarks as $m)
                @php
                    $gradeColor = match ($m->grade) {
                        'O' => 'border-purple-500/20 bg-purple-500/5 text-purple-300',
                        'A+' => 'border-blue-500/20 bg-blue-500/5 text-blue-300',
                        'A' => 'border-cyan-500/20 bg-cyan-500/5 text-cyan-300',
                        'B+' => 'border-emerald-500/20 bg-emerald-500/5 text-emerald-300',
                        'B' => 'border-yellow-500/20 bg-yellow-500/5 text-yellow-300',
                        'C' => 'border-orange-500/20 bg-orange-500/5 text-orange-300',
                        default => 'border-rose-500/20 bg-rose-500/5 text-rose-300'
                    };
                    $badgeClass = match ($m->grade) {
                        'O' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
                        'A+' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                        'A' => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20',
                        'B+' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                        'B' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                        'C' => 'bg-orange-500/10 text-orange-400 border-orange-500/20',
                        default => 'bg-rose-500/10 text-rose-400 border-rose-500/20'
                    };
                @endphp
                <div class="rounded-3xl border p-5 shadow-lg flex flex-col justify-between space-y-4 hover:-translate-y-1 transition duration-300 {{ $gradeColor }}">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider opacity-85">{{ $m->subject?->code }}</span>
                            <span class="text-sm font-black">{{ number_format($m->percentage, 1) }}%</span>
                        </div>
                        <h3 class="text-lg font-bold text-white tracking-tight">{{ $m->subject?->name }}</h3>
                        
                        <div class="flex items-center justify-between pt-2">
                            <span class="text-xs text-slate-400">Score: <strong class="text-white">{{ number_format($m->marks_obtained, 1) }}/{{ number_format($m->max_marks, 1) }}</strong></span>
                            <span class="inline-block text-[11px] font-extrabold px-3 py-1 rounded-full border {{ $badgeClass }}">
                                Grade: {{ $m->grade }}
                            </span>
                        </div>
                    </div>
                    
                    @if($m->grade === 'F')
                        <div class="rounded-xl bg-rose-500/10 border border-rose-500/20 p-3 text-center animate-pulse">
                            <span class="text-xs font-black text-rose-400 flex items-center justify-center gap-1.5">
                                <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                                Weak Subject Warning
                            </span>
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-3 p-8 rounded-3xl border border-white/10 bg-slate-900/40 text-center">
                    <p class="text-slate-400 text-sm font-semibold">No academic marks recorded yet.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- SECTION 2: WEAK AREAS ALERTS (High Importance) -->
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-white tracking-tight flex items-center gap-2">
            <svg class="h-5 w-5 text-rose-400 {{ $weakSubjects->isNotEmpty() ? 'animate-pulse' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            Subject Performance & Weak Areas
        </h2>
        
        <div class="grid gap-6 sm:grid-cols-3">
            @forelse($weakSubjects as $subject)
                <!-- Weak subject card -->
                <div class="rounded-3xl border border-rose-500/20 bg-rose-500/5 p-5 shadow-lg flex flex-col justify-between space-y-4 hover:border-rose-500/30 hover:bg-rose-500/10 transition-all duration-300 hover:-translate-y-1">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-rose-400 uppercase tracking-wider">{{ $subject['subject_code'] }}</span>
                            <span class="text-sm font-black text-rose-300">
                                @if($subject['has_data'] ?? true)
                                    {{ number_format($subject['average'], 1) }}%
                                @else
                                    New
                                @endif
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-white tracking-tight mt-2">{{ $subject['subject_name'] }}</h3>
                        <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">Instructor: {{ $subject['teacher_name'] }}</p>
                        @unless($subject['has_data'] ?? true)
                            <p class="text-[11px] text-amber-300 mt-2 leading-relaxed">No performance records have been added yet.</p>
                        @endunless
                    </div>
                    <a href="{{ route('student.resources') }}" class="w-full text-center block text-xs font-bold bg-rose-500/10 text-rose-300 border border-rose-500/20 rounded-xl py-2 hover:bg-rose-500/20 transition">
                        Start practicing &rarr;
                    </a>
                </div>
            @empty
                <x-empty-state
                    color="green"
                    title="All subjects are on track!"
                    message="Every subject is scoring above the 60% threshold. Keep up the great momentum — consistency is the key to lasting academic growth."
                    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'
                />
            @endforelse
        </div>
    </div>

    <!-- SECTION 3: CAPACITY BUILDING PROGRESS (Action-oriented goal tracking) -->
    @if(($subjectAttendance ?? collect())->isNotEmpty())
        <div class="rounded-3xl border border-white/10 bg-slate-900/40 p-6 shadow-xl">
            <div class="mb-5 flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.3em] text-cyan-300">Subject Attendance</p>
                    <h2 class="mt-2 text-lg font-bold text-white">Attendance by Subject</h2>
                </div>
                <a href="{{ route('student.attendance') }}" class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-xs font-bold text-slate-300 hover:bg-white/10">View all</a>
            </div>
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @foreach($subjectAttendance as $attendance)
                    <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-white">{{ $attendance['subject_name'] }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $attendance['attended_classes'] }}/{{ $attendance['total_classes'] }}</p>
                            </div>
                            <span class="text-lg font-black {{ $attendance['attendance_percentage'] < 60 ? 'text-rose-300' : ($attendance['attendance_percentage'] < 75 ? 'text-amber-300' : 'text-emerald-300') }}">{{ number_format($attendance['attendance_percentage'], 1) }}%</span>
                        </div>
                        <div class="mt-3 h-2 rounded-full bg-white/10">
                            <div class="h-2 rounded-full {{ $attendance['attendance_percentage'] < 60 ? 'bg-rose-400' : ($attendance['attendance_percentage'] < 75 ? 'bg-amber-400' : 'bg-emerald-400') }}" style="width: {{ min(100, max(0, $attendance['attendance_percentage'])) }}%"></div>
                        </div>
                        <p class="mt-2 text-[11px] font-semibold {{ $attendance['attendance_percentage'] < 60 ? 'text-rose-300' : ($attendance['attendance_percentage'] < 75 ? 'text-amber-300' : 'text-slate-400') }}">{{ $attendance['risk_label'] ?? 'Healthy' }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if(!empty($capacityPlan))
        <div class="rounded-3xl border border-white/10 bg-slate-900/40 p-6 md:p-8 shadow-xl relative overflow-hidden">
            <div class="absolute right-0 top-0 h-40 w-40 rounded-full bg-green-500/5 blur-3xl"></div>
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="space-y-3 max-w-2xl">
                    <span class="rounded-full border border-green-400/20 bg-green-400/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-green-300">
                        Active Capacity Building Goal
                    </span>
                    <h3 class="text-xl font-bold text-white tracking-tight">{{ $capacityPlan->goal }}</h3>
                    <p class="text-sm text-slate-400 leading-relaxed">{{ $capacityPlan->strategy }}</p>
                </div>
                
                <div class="shrink-0 w-full md:w-64 bg-slate-950/50 border border-white/5 p-5 rounded-2xl">
                    <div class="flex justify-between text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <span>Progress</span>
                        <span class="text-white">{{ $capacityPlan->progress }}%</span>
                    </div>
                    <div class="w-full bg-slate-950 rounded-full h-3 p-0.5 border border-white/5 shadow-inner mt-2">
                        <div class="bg-gradient-to-r from-indigo-500 to-green-400 h-2 rounded-full transition-all duration-1000" style="width: {{ $capacityPlan->progress }}%"></div>
                    </div>
                    <div class="mt-3 text-[10px] text-slate-500 leading-tight">
                        Daily task: <span class="text-slate-300 font-semibold">{{ $capacityPlan->daily_activity }}</span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- SECTION 4: AI RECOMMENDATIONS & STUDY SMARTS (2-Column Dashboard Center) -->
    <div class="grid gap-8 lg:grid-cols-3">
        <!-- AI Recommendations (2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-[2.5rem] border border-indigo-500/20 bg-slate-900/60 p-6 md:p-8 shadow-2xl relative overflow-hidden" style="background: linear-gradient(135deg, rgba(15,23,42,0.95), rgba(15,23,42,0.8))">
                <div class="absolute right-0 top-0 h-48 w-48 rounded-full bg-indigo-500/10 blur-3xl"></div>
                <div class="flex items-center gap-2 text-indigo-400 text-xs font-bold tracking-wider uppercase mb-4">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                    AI Learning Assistant Recommendations
                </div>

                @if($topRecommendation)
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h3 class="text-xl font-bold text-white tracking-tight">{{ $topRecommendation->title }}</h3>
                            <div class="flex items-center gap-2">
                                @if($topRecommendation->relatedSubject)
                                    <span class="rounded-full border border-teal-400/20 bg-teal-400/10 px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-teal-300">
                                        {{ $topRecommendation->relatedSubject->name }}
                                    </span>
                                @endif
                                <span class="rounded-full px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                    Priority Score: {{ (int)$topRecommendation->priority_score }}
                                </span>
                            </div>
                        </div>

                        <p class="text-sm text-slate-300 leading-relaxed">{{ $topRecommendation->description }}</p>

                        @if($topRecommendation->action_steps)
                            <div class="bg-slate-950/40 rounded-xl p-4 border border-white/5 space-y-2">
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Recommended Actions</span>
                                <ul class="space-y-1.5">
                                    @foreach(array_slice((array)$topRecommendation->action_steps, 0, 3) as $step)
                                        <li class="flex items-start gap-2 text-xs text-slate-300">
                                            <span class="text-indigo-400 font-bold shrink-0">•</span>
                                            <span>{{ $step }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="flex items-center justify-between pt-2">
                            <span class="text-xs text-slate-400">
                                Generated on {{ $topRecommendation->generated_at?->format('M d, Y') ?? now()->format('M d, Y') }}
                            </span>
                            <a href="{{ route('student.recommendations') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-400 hover:text-indigo-300 transition group">
                                View full plan
                                <svg class="h-4 w-4 transform transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="py-6 text-center">
                        <p class="text-sm text-slate-400 font-medium">Your AI study plan is being prepared</p>
                        <p class="text-xs text-slate-500 mt-1">Check back soon for tailored recommendations and daily goals.</p>
                    </div>
                @endif
            </div>

            <!-- Performance Rings Cards -->
            <div class="space-y-4">
                <h2 class="text-base font-bold text-slate-400 uppercase tracking-wider flex items-center gap-2">
                    <svg class="h-5 w-5 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    Performance Rings
                </h2>

                {{-- Skeleton for rings while JS initialises --}}
                <div id="rings-skeleton" class="grid gap-4 sm:grid-cols-3">
                    <x-skeleton-card :lines="2" height="h-20" />
                    <x-skeleton-card :lines="2" height="h-20" />
                    <x-skeleton-card :lines="2" height="h-20" />
                </div>
                
                <div class="grid gap-4 sm:grid-cols-3">
                    <!-- Ring 1: Marks -->
                    <div class="rounded-2xl border border-white/10 bg-slate-900/40 p-5 flex flex-col items-center justify-center text-center shadow-lg relative overflow-hidden group hover:border-teal-500/20 transition-all duration-300">
                        <div class="absolute -right-8 -top-8 h-16 w-16 bg-teal-500/5 rounded-full blur-2xl group-hover:bg-teal-500/10 transition-colors"></div>
                        <div class="relative w-24 h-24 flex items-center justify-center">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                <circle cx="50" cy="50" r="40" stroke="rgba(255,255,255,0.06)" stroke-width="8" fill="transparent" />
                                <circle cx="50" cy="50" r="40" stroke="#14b8a6" stroke-width="8" fill="transparent"
                                        stroke-dasharray="251.2" stroke-dashoffset="{{ 251.2 - (251.2 * min(100, max(0, $performanceRings['marks']))) / 100 }}"
                                        stroke-linecap="round" class="transition-all duration-1000 ease-out" />
                            </svg>
                            <div class="absolute text-center">
                                <span class="text-lg font-black text-white leading-none">{{ number_format($performanceRings['marks'], 0) }}%</span>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-slate-300 uppercase tracking-widest mt-4">Academic Marks</span>
                    </div>

                    <!-- Ring 2: Attendance -->
                    <div class="rounded-2xl border border-white/10 bg-slate-900/40 p-5 flex flex-col items-center justify-center text-center shadow-lg relative overflow-hidden group hover:border-green-500/20 transition-all duration-300">
                        <div class="absolute -right-8 -top-8 h-16 w-16 bg-green-500/5 rounded-full blur-2xl group-hover:bg-green-500/10 transition-colors"></div>
                        <div class="relative w-24 h-24 flex items-center justify-center">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                <circle cx="50" cy="50" r="40" stroke="rgba(255,255,255,0.06)" stroke-width="8" fill="transparent" />
                                <circle cx="50" cy="50" r="40" stroke="#22c55e" stroke-width="8" fill="transparent"
                                        stroke-dasharray="251.2" stroke-dashoffset="{{ 251.2 - (251.2 * min(100, max(0, $performanceRings['attendance']))) / 100 }}"
                                        stroke-linecap="round" class="transition-all duration-1000 ease-out" />
                            </svg>
                            <div class="absolute text-center">
                                <span class="text-lg font-black text-white leading-none">{{ number_format($performanceRings['attendance'], 0) }}%</span>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-slate-300 uppercase tracking-widest mt-4">Class Attendance</span>
                    </div>

                    <!-- Ring 3: Assignments -->
                    <div class="rounded-2xl border border-white/10 bg-slate-900/40 p-5 flex flex-col items-center justify-center text-center shadow-lg relative overflow-hidden group hover:border-violet-500/20 transition-all duration-300">
                        <div class="absolute -right-8 -top-8 h-16 w-16 bg-violet-500/5 rounded-full blur-2xl group-hover:bg-violet-500/10 transition-colors"></div>
                        <div class="relative w-24 h-24 flex items-center justify-center">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                <circle cx="50" cy="50" r="40" stroke="rgba(255,255,255,0.06)" stroke-width="8" fill="transparent" />
                                <circle cx="50" cy="50" r="40" stroke="#a78bfa" stroke-width="8" fill="transparent"
                                        stroke-dasharray="251.2" stroke-dashoffset="{{ 251.2 - (251.2 * min(100, max(0, $performanceRings['assignments']))) / 100 }}"
                                        stroke-linecap="round" class="transition-all duration-1000 ease-out" />
                            </svg>
                            <div class="absolute text-center">
                                <span class="text-lg font-black text-white leading-none">{{ number_format($performanceRings['assignments'], 0) }}%</span>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-slate-300 uppercase tracking-widest mt-4">Assignments Done</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quizzes & Study Tips (1 col) -->
        <div class="space-y-6">
            <!-- Quizzes Panel -->
            <div class="rounded-3xl border border-white/10 bg-slate-900/40 p-6 shadow-xl space-y-4">
                <div>
                    <h2 class="text-lg font-bold text-white tracking-tight flex items-center gap-2">
                        <svg class="h-5 w-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        Recent Quizzes
                    </h2>
                    <p class="text-[11px] text-slate-400 mt-1">Your latest assessment scores and grades</p>
                </div>

                <div class="space-y-3">
                    @forelse($recentQuizzes as $quiz)
                        <div class="rounded-xl border border-white/5 bg-slate-950/30 p-4 hover:border-indigo-500/20 transition-all duration-300">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">
                                    {{ $quiz->subject?->name ?? 'Quiz Score' }}
                                </span>
                                @if($quiz->percentage >= 70)
                                    <span class="rounded-full bg-green-500/10 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-green-400 border border-green-500/20">
                                        Pass
                                    </span>
                                @elseif($quiz->percentage >= 50)
                                    <span class="rounded-full bg-amber-500/10 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-amber-400 border border-amber-500/20">
                                        Needs Work
                                    </span>
                                @else
                                    <span class="rounded-full bg-rose-500/10 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-rose-400 border border-rose-500/20">
                                        Critical
                                    </span>
                                @endif
                            </div>
                            <h3 class="text-sm font-bold text-white truncate">{{ $quiz->notes ?: 'Quiz Performance' }}</h3>
                            <div class="flex items-center justify-between mt-3 text-xs">
                                <span class="text-slate-400">{{ $quiz->recorded_at?->format('M d, Y') ?? 'N/A' }}</span>
                                <span class="text-white font-black">{{ number_format($quiz->percentage, 0) }}%</span>
                            </div>
                        </div>
                    @empty
                        <x-empty-state
                            color="indigo"
                            title="No quizzes yet"
                            message="Your quiz scores will appear here once your teacher records your assessment results. Try completing your next assigned quiz!"
                            icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />'
                        />
                    @endforelse
                </div>

                @if($recentQuizzes->isNotEmpty())
                    <a href="{{ route('student.quizzes') }}" class="w-full text-center block text-xs font-bold bg-white/5 text-slate-300 border border-white/10 rounded-xl py-2.5 hover:bg-white/10 transition">
                        View All Quiz Performance &rarr;
                    </a>
                @endif
            </div>

            <!-- Smart Tips -->
            <div class="rounded-3xl border border-white/10 bg-slate-900/40 p-6 shadow-xl space-y-4">
                <h2 class="text-base font-bold text-white tracking-tight flex items-center gap-2">
                    <svg class="h-5 w-5 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Study Smart Tips
                </h2>
                
                <div class="space-y-3">
                    <div class="flex gap-3 text-xs leading-relaxed text-slate-300">
                        <span class="text-indigo-400 font-bold select-none">1.</span>
                        <p><strong>Use Active Recall:</strong> Turn your study guide into micro-questions and answer them without looking at notes.</p>
                    </div>
                    <div class="flex gap-3 text-xs leading-relaxed text-slate-300">
                        <span class="text-indigo-400 font-bold select-none">2.</span>
                        <p><strong>Practice MCQs:</strong> Self-testing is proven to build stronger retrieval paths than simple page highlighting.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION 5: ENGAGEMENT & REWARDS (Gamification dashboard card) -->
    @if(!empty($gamification))
        <div class="rounded-3xl border border-amber-500/20 bg-slate-900/50 p-6 md:p-8 shadow-xl relative overflow-hidden">
            <div class="absolute -right-12 -top-12 h-36 w-36 rounded-full bg-amber-500/10 blur-3xl"></div>
            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="rounded-full border border-amber-400/20 bg-amber-400/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-amber-300">Gamification</span>
                        <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-300">Capacity builder</span>
                    </div>
                    <h2 class="text-2xl font-black tracking-tight text-white">{{ $gamification['badge'] ?? 'Bronze Learner Badge' }}</h2>
                    <p class="max-w-2xl text-sm text-slate-400 leading-relaxed">XP points, streaks, and milestones are tracked from your learning activity and capacity-building progress so the dashboard rewards consistency, not just test scores.</p>
                </div>

                <div class="grid gap-3 sm:grid-cols-3 lg:min-w-[520px]">
                    <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4 text-center">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">XP Points</div>
                        <div class="mt-2 text-3xl font-black text-white">{{ number_format($gamification['points'] ?? 0) }}</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4 text-center">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Daily Streak</div>
                        <div class="mt-2 text-3xl font-black text-amber-300">{{ number_format($gamification['streak'] ?? 0) }}</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4 text-center">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Next Milestone</div>
                        <div class="mt-2 text-sm font-semibold text-white">{{ $gamification['nextMilestone']['name'] ?? 'Gold Learner Badge' }}</div>
                        @if(!empty($gamification['nextMilestone']))
                            <div class="mt-2 text-[10px] text-slate-400">{{ $gamification['nextMilestone']['threshold'] - ($gamification['points'] ?? 0) }} XP to unlock</div>
                        @else
                            <div class="mt-2 text-[10px] text-green-300">All milestones unlocked</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <div class="flex items-center justify-between text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">
                    <span>Progress to next milestone</span>
                    <span>{{ $gamification['progressToNextMilestone'] ?? 0 }}%</span>
                </div>
                <div class="mt-3 h-3 rounded-full bg-slate-950/60 p-0.5 border border-white/5">
                    <div class="h-2 rounded-full bg-gradient-to-r from-amber-400 via-teal-400 to-green-400 transition-all duration-1000" style="width: {{ $gamification['progressToNextMilestone'] ?? 0 }}%"></div>
                </div>
            </div>
        </div>
    @endif

    <!-- SECTION 6: GOAL MOTIVATOR PROGRESS -->
    <div class="rounded-2xl border border-white/10 bg-slate-900/40 p-6 shadow-xl space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Goal Progress</span>
                <h3 class="text-base font-bold text-white tracking-tight mt-0.5">
                    You are {{ $goalPercentage }}% of the way to your monthly goal
                </h3>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 self-start">
                Level 1 Target
            </span>
        </div>

        <div class="w-full bg-slate-950 rounded-full h-3 p-0.5 border border-white/5 shadow-inner">
            <div class="bg-gradient-to-r from-indigo-500 to-teal-400 h-2 rounded-full transition-all duration-1000" style="width: {{ $goalPercentage }}%"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Remove rings skeleton, reveal real rings
    var skeleton = document.getElementById('rings-skeleton');
    var realRings = skeleton ? skeleton.nextElementSibling : null;
    if (skeleton) {
        skeleton.style.transition = 'opacity 0.3s ease';
        skeleton.style.opacity = '0';
        setTimeout(function () { skeleton.remove(); }, 300);
    }
    // Collapse AI status banner area after all indicators have removed themselves
    setTimeout(function () {
        var banner = document.getElementById('student-ai-status');
        if (banner) {
            banner.style.transition = 'max-height 0.5s ease, opacity 0.4s ease';
            banner.style.overflow = 'hidden';
        }
    }, 3800);
});
</script>
@endpush
