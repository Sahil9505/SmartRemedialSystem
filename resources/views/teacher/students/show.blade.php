@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', $student->name)

@section('content')
@php
    $score       = $summary['score'] ?? 0;
    $risk        = strtolower($riskLevel ?? 'low');
    $riskColor   = match(true) {
        str_contains($risk, 'critical') => ['text' => 'text-rose-300',   'bg' => 'bg-rose-500/10',   'border' => 'border-rose-500/25',  'dot' => 'bg-rose-400',   'glow' => 'shadow-rose-500/20'],
        str_contains($risk, 'high')     => ['text' => 'text-orange-300', 'bg' => 'bg-orange-500/10', 'border' => 'border-orange-500/25','dot' => 'bg-orange-400', 'glow' => 'shadow-orange-500/20'],
        str_contains($risk, 'medium')   => ['text' => 'text-amber-300',  'bg' => 'bg-amber-500/10',  'border' => 'border-amber-500/25', 'dot' => 'bg-amber-400',  'glow' => 'shadow-amber-500/20'],
        default                         => ['text' => 'text-green-300',  'bg' => 'bg-green-500/10',  'border' => 'border-green-500/25', 'dot' => 'bg-green-400',  'glow' => 'shadow-green-500/20'],
    };
    $scoreColor = $score < 50 ? ['ring'=>'ring-rose-500/30','track'=>'#f43f5e','glow'=>'0 0 24px rgba(244,63,94,0.3)']
                : ($score <= 70 ? ['ring'=>'ring-amber-500/30','track'=>'#f59e0b','glow'=>'0 0 24px rgba(245,158,11,0.3)']
                : ['ring'=>'ring-green-500/30','track'=>'#22c55e','glow'=>'0 0 24px rgba(34,197,94,0.3)']);
    $routeBase = request()->routeIs('teacher.*') ? 'teacher.students' : 'students';
    $learningStyle = $learningProfile['style'] ?? $learningProfile['learning_style'] ?? null;
    $styleIcon = match(strtolower($learningStyle ?? '')) {
        'visual'      => 'M15 10l4.553-2.069A1 1 0 0121 8.87V15.13a1 1 0 01-1.447.9L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z',
        'auditory'    => 'M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3',
        'kinesthetic' => 'M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11',
        'reading'     => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13',
        default       => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z',
    };
    $guardianStatus = $guardianNotificationStatus ?? null;
    $weakSubjects = $weakSubjectAnalysis['weak_subjects'] ?? [];
@endphp

{{-- ══════════════════════════════════════════════════ --}}
{{-- HERO HEADER                                        --}}
{{-- ══════════════════════════════════════════════════ --}}
<div class="relative mb-6 overflow-hidden rounded-[2rem] border border-white/10 bg-[radial-gradient(ellipse_at_top_right,rgba(99,102,241,0.18),transparent_50%),linear-gradient(135deg,rgba(2,6,23,0.97),rgba(15,23,42,0.93))] p-6 shadow-2xl backdrop-blur-xl sm:p-8">
    {{-- ambient glow orbs --}}
    <div class="pointer-events-none absolute -right-20 -top-20 h-60 w-60 rounded-full bg-indigo-500/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -left-10 bottom-0 h-40 w-40 rounded-full bg-teal-500/8 blur-2xl"></div>

    <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        {{-- Back + identity --}}
        <div class="flex items-start gap-5">
            {{-- Avatar --}}
            <div class="relative shrink-0">
                @if($student->photo_path ?? $student->studentProfile?->photo_path)
                    <img src="{{ asset('storage/' . ($student->photo_path ?? $student->studentProfile?->photo_path)) }}" alt="{{ $student->name }}" class="h-20 w-20 rounded-2xl object-cover ring-2 {{ $scoreColor['ring'] }} ring-offset-2 ring-offset-slate-950"/>
                @else
                    <div class="h-20 w-20 rounded-2xl bg-gradient-to-br from-indigo-500 via-teal-500 to-indigo-700 flex items-center justify-center text-3xl font-black text-white ring-2 {{ $scoreColor['ring'] }} ring-offset-2 ring-offset-slate-950 shadow-lg {{ $scoreColor['ring'] }}">
                        {{ substr($student->name, 0, 1) }}
                    </div>
                @endif
                {{-- Risk dot --}}
                <span class="absolute -bottom-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full {{ $riskColor['bg'] }} {{ $riskColor['border'] }} border">
                    <span class="h-2 w-2 rounded-full {{ $riskColor['dot'] }}"></span>
                </span>
            </div>

            {{-- Name + meta --}}
            <div>
                <a href="{{ route($routeBase . '.index') }}" class="mb-2 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400 hover:text-indigo-300 transition">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    Students
                </a>
                <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">{{ $student->name }}</h1>
                <div class="mt-2 flex flex-wrap items-center gap-3">
                    <span class="text-xs text-slate-400">{{ $student->email }}</span>
                    <span class="text-slate-600">·</span>
                    <span class="badge badge-info">{{ $student->class_name ?? 'Unassigned' }}</span>
                    <span class="text-slate-600">·</span>
                    <span class="badge {{ $riskColor['bg'] }} {{ $riskColor['border'] }} {{ $riskColor['text'] }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $riskColor['dot'] }} inline-block"></span>
                        {{ ucfirst($riskLevel) }} Risk
                    </span>
                    @if($trendDelta ?? null)
                        <span class="text-xs font-bold {{ $trendDelta > 0 ? 'text-green-400' : 'text-rose-400' }}">
                            {{ $trendDelta > 0 ? '▲' : '▼' }} {{ abs($trendDelta) }}% trend
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-wrap gap-2 lg:shrink-0">
            <a href="{{ route($routeBase . '.edit', $student) }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-500/15 border border-indigo-500/25 px-4 py-2.5 text-sm font-bold text-indigo-300 hover:bg-indigo-500/25 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit Profile
            </a>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════ --}}
{{-- KPI STAT CARDS                                     --}}
{{-- ══════════════════════════════════════════════════ --}}
<div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

    {{-- Performance Score (radial ring) --}}
    <div class="group relative overflow-hidden rounded-2xl border {{ $riskColor['border'] }} {{ $riskColor['bg'] }} p-5 shadow-xl transition hover:scale-[1.02]">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Performance Score</p>
                <p class="mt-2 text-4xl font-black {{ $riskColor['text'] }}">{{ number_format($score, 1) }}<span class="text-xl">%</span></p>
                <p class="mt-1 text-[11px] text-slate-500">Weighted composite index</p>
            </div>
            {{-- Mini radial SVG --}}
            <svg class="h-16 w-16 shrink-0 -rotate-90" viewBox="0 0 56 56">
                <circle cx="28" cy="28" r="22" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="5"/>
                <circle cx="28" cy="28" r="22" fill="none" stroke="{{ $scoreColor['track'] }}" stroke-width="5"
                    stroke-linecap="round"
                    stroke-dasharray="{{ round(2 * 3.14159 * 22, 1) }}"
                    stroke-dashoffset="{{ round(2 * 3.14159 * 22 * (1 - $score / 100), 1) }}"
                    style="filter: drop-shadow({{ $scoreColor['glow'] }})"/>
            </svg>
        </div>
    </div>

    {{-- Marks --}}
    <div class="rounded-2xl border border-white/8 bg-slate-900/50 p-5 shadow-xl transition hover:scale-[1.02]">
        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Avg Marks</p>
        <p class="mt-2 text-4xl font-black text-teal-300">{{ number_format($summary['marks'] ?? 0, 1) }}<span class="text-xl">%</span></p>
        <div class="mt-3 h-1.5 w-full rounded-full bg-slate-800">
            <div class="h-1.5 rounded-full bg-gradient-to-r from-teal-500 to-indigo-500 transition-all duration-700" style="width:{{ min($summary['marks'] ?? 0, 100) }}%"></div>
        </div>
        <p class="mt-1.5 text-[11px] text-slate-500">Subject average</p>
    </div>

    {{-- Attendance --}}
    <div class="rounded-2xl border border-white/8 bg-slate-900/50 p-5 shadow-xl transition hover:scale-[1.02]">
        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Attendance</p>
        <p class="mt-2 text-4xl font-black {{ ($summary['attendance'] ?? 0) >= 75 ? 'text-green-300' : 'text-amber-300' }}">{{ number_format($summary['attendance'] ?? 0, 1) }}<span class="text-xl">%</span></p>
        <div class="mt-3 h-1.5 w-full rounded-full bg-slate-800">
            <div class="h-1.5 rounded-full {{ ($summary['attendance'] ?? 0) >= 75 ? 'bg-green-500' : 'bg-amber-500' }} transition-all duration-700" style="width:{{ min($summary['attendance'] ?? 0, 100) }}%"></div>
        </div>
        <p class="mt-1.5 text-[11px] {{ ($summary['attendance'] ?? 0) >= 75 ? 'text-green-600' : 'text-amber-600' }}">{{ ($summary['attendance'] ?? 0) < 75 ? 'Below 75% threshold' : 'Attendance healthy' }}</p>
    </div>

    {{-- Roll / Class --}}
    <div class="rounded-2xl border border-white/8 bg-slate-900/50 p-5 shadow-xl transition hover:scale-[1.02]">
        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Identity</p>
        <p class="mt-2 text-xl font-black text-white">{{ $student->studentProfile?->roll_number ?? $student->roll_number ?? '—' }}</p>
        <p class="mt-1 text-xs text-slate-400">Roll No</p>
        <div class="mt-3 flex items-center gap-2">
            <span class="badge badge-info text-[10px]">{{ $student->class_name ?? 'Unassigned' }}</span>
            <span class="text-[10px] text-slate-500">Since {{ $student->created_at->format('M Y') }}</span>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════ --}}
{{-- ROW 2: Learning Style + Risk + Guardian           --}}
{{-- ══════════════════════════════════════════════════ --}}
<div class="mb-6 grid gap-6 xl:grid-cols-3">

    {{-- Learning Style --}}
    <div class="rounded-2xl border border-teal-500/20 bg-teal-500/5 p-6 shadow-xl backdrop-blur">
        <div class="flex items-center gap-3 mb-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-500/15 border border-teal-500/25">
                <svg class="h-5 w-5 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $styleIcon }}"/>
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-teal-400">AI Detected</p>
                <h3 class="text-sm font-bold text-white">Learning Style</h3>
            </div>
        </div>
        @if($learningStyle)
            <div class="rounded-xl border border-teal-500/15 bg-slate-900/50 p-4">
                <p class="text-2xl font-black text-white capitalize">{{ $learningStyle }}</p>
                <p class="mt-1 text-xs text-slate-400 leading-relaxed">
                    @php
                        $styleDesc = [
                            'visual'      => 'Learns best through diagrams, charts, and visual representations.',
                            'auditory'    => 'Retains information better through listening and verbal explanation.',
                            'kinesthetic' => 'Engages deeply with hands-on activities and physical experiences.',
                            'reading'     => 'Thrives with text-based resources, notes, and written materials.',
                        ];
                    @endphp
                    {{ $styleDesc[strtolower($learningStyle)] ?? 'Custom learning approach detected by AI profiling.' }}
                </p>
                @if($learningProfile['confidence'] ?? null)
                    <div class="mt-3">
                        <div class="flex justify-between text-[10px] text-slate-400 mb-1">
                            <span>AI Confidence</span><span>{{ round($learningProfile['confidence'] * 100) }}%</span>
                        </div>
                        <div class="h-1 w-full rounded-full bg-slate-800">
                            <div class="h-1 rounded-full bg-teal-400" style="width:{{ round($learningProfile['confidence'] * 100) }}%"></div>
                        </div>
                    </div>
                @endif
            </div>
            @if($teachingRecommendations ?? null)
                <div class="mt-3 space-y-1.5">
                    @foreach(array_slice((array)$teachingRecommendations, 0, 2) as $tr)
                        <div class="flex items-start gap-2 text-xs text-slate-300">
                            <span class="mt-0.5 h-1.5 w-1.5 rounded-full bg-teal-400 shrink-0"></span>
                            {{ is_string($tr) ? $tr : ($tr['recommendation'] ?? $tr['method'] ?? '') }}
                        </div>
                    @endforeach
                </div>
            @endif
        @else
            <x-empty-state color="teal" title="Style not detected yet" message="AI needs quiz and assignment data to classify this student's learning style." icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>'/>
        @endif
    </div>

    {{-- Risk Prediction --}}
    <div class="rounded-2xl border {{ $riskColor['border'] }} {{ $riskColor['bg'] }} p-6 shadow-xl backdrop-blur">
        <div class="flex items-center gap-3 mb-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $riskColor['bg'] }} border {{ $riskColor['border'] }}">
                <svg class="h-5 w-5 {{ $riskColor['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] {{ $riskColor['text'] }}">AI Risk Engine</p>
                <h3 class="text-sm font-bold text-white">Risk Assessment</h3>
            </div>
        </div>

        {{-- Gauge bars --}}
        <div class="space-y-3">
            @php
                $dims = [
                    ['label' => 'Marks',       'val' => $summary['marks'] ?? 0,      'color' => 'bg-indigo-400'],
                    ['label' => 'Attendance',  'val' => $summary['attendance'] ?? 0, 'color' => 'bg-teal-400'],
                    ['label' => 'Assignments', 'val' => $summary['assignments'] ?? 0,'color' => 'bg-amber-400'],
                ];
            @endphp
            @foreach($dims as $dim)
                <div>
                    <div class="flex justify-between text-[11px] mb-1">
                        <span class="text-slate-400">{{ $dim['label'] }}</span>
                        <span class="font-bold {{ $dim['val'] < 50 ? 'text-rose-400' : 'text-slate-300' }}">{{ number_format($dim['val'], 1) }}%</span>
                    </div>
                    <div class="h-2 w-full rounded-full bg-slate-800/80">
                        <div class="h-2 rounded-full {{ $dim['color'] }} transition-all duration-700" style="width:{{ min($dim['val'], 100) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Risk verdict --}}
        <div class="mt-4 rounded-xl {{ $riskColor['bg'] }} border {{ $riskColor['border'] }} p-3 flex items-center justify-between">
            <div>
                <p class="text-[10px] text-slate-400 uppercase tracking-wider">Final Verdict</p>
                <p class="text-base font-black capitalize {{ $riskColor['text'] }}">{{ ucfirst($riskLevel) }} Risk</p>
            </div>
            @if($riskPrediction['dropout_probability'] ?? null)
                <div class="text-right">
                    <p class="text-[10px] text-slate-400">Dropout prob.</p>
                    <p class="text-lg font-black {{ $riskColor['text'] }}">{{ round($riskPrediction['dropout_probability'] * 100) }}%</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Guardian Status --}}
    <div class="rounded-2xl border border-white/8 bg-slate-900/50 p-6 shadow-xl backdrop-blur">
        <div class="flex items-center gap-3 mb-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-800 border border-white/10">
                <svg class="h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Parent Comms</p>
                <h3 class="text-sm font-bold text-white">Guardian Status</h3>
            </div>
        </div>

        @if($guardianStatus)
            <div class="space-y-3">
                <div class="rounded-xl bg-slate-800/60 border border-white/5 p-3">
                    <p class="text-[10px] text-slate-400 uppercase tracking-wider">Guardian Email</p>
                    <p class="mt-1 text-sm font-semibold text-white truncate">{{ $guardianStatus['email'] ?? '—' }}</p>
                </div>
                <div class="rounded-xl bg-slate-800/60 border border-white/5 p-3 flex items-center justify-between">
                    <div>
                        <p class="text-[10px] text-slate-400 uppercase tracking-wider">Notifications</p>
                        <p class="mt-0.5 text-sm font-bold {{ ($guardianStatus['sent_count'] ?? 0) > 0 ? 'text-green-300' : 'text-slate-400' }}">
                            {{ $guardianStatus['sent_count'] ?? 0 }} sent
                        </p>
                    </div>
                    @if($guardianStatus['last_sent'] ?? null)
                        <div class="text-right">
                            <p class="text-[10px] text-slate-400">Last alert</p>
                            <p class="text-xs font-semibold text-white">{{ \Carbon\Carbon::parse($guardianStatus['last_sent'])->diffForHumans() }}</p>
                        </div>
                    @endif
                </div>
                <div class="rounded-xl p-3 flex items-center gap-2 {{ ($guardianStatus['opted_out'] ?? false) ? 'bg-rose-500/8 border border-rose-500/15' : 'bg-green-500/8 border border-green-500/15' }}">
                    <span class="h-2 w-2 rounded-full {{ ($guardianStatus['opted_out'] ?? false) ? 'bg-rose-400' : 'bg-green-400' }}"></span>
                    <p class="text-xs font-bold {{ ($guardianStatus['opted_out'] ?? false) ? 'text-rose-300' : 'text-green-300' }}">
                        {{ ($guardianStatus['opted_out'] ?? false) ? 'Opted out of alerts' : 'Receiving alerts' }}
                    </p>
                </div>
            </div>
        @else
            <div class="rounded-xl border border-dashed border-white/10 p-6 text-center">
                <p class="text-sm font-semibold text-white">No guardian linked</p>
                <p class="mt-1 text-xs text-slate-400">Edit profile to add guardian email for alert notifications.</p>
            </div>
        @endif
    </div>
</div>

{{-- ══════════════════════════════════════════════════ --}}
{{-- ROW 3: Weak Areas + Strength Areas                --}}
{{-- ══════════════════════════════════════════════════ --}}
<div class="mb-6 grid gap-6 xl:grid-cols-2">

    {{-- Weak Areas --}}
    <div class="rounded-2xl border border-rose-500/15 bg-rose-500/5 p-6 shadow-xl backdrop-blur">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-500/15 border border-rose-500/20">
                    <svg class="h-4.5 w-4.5 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-white">Weak Areas</h3>
            </div>
            <span class="badge badge-slow">{{ count($weakSubjects) }} flagged</span>
        </div>

        @if(count($weakSubjects) > 0)
            <div class="space-y-3">
                @foreach($weakSubjects as $subject)
                    @php $avg = $subject['average'] ?? $subject['score'] ?? 0; @endphp
                    <div class="rounded-xl border border-white/5 bg-slate-900/60 p-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-semibold text-white">{{ $subject['name'] ?? $subject['subject_name'] ?? '—' }}</span>
                            <span class="text-sm font-black text-rose-400">{{ number_format($avg, 1) }}%</span>
                        </div>
                        {{-- Progress bar showing how far below threshold --}}
                        <div class="relative h-2 w-full rounded-full bg-slate-800">
                            <div class="absolute inset-0 rounded-full">
                                <div class="h-2 rounded-full bg-gradient-to-r from-rose-500 to-orange-400 transition-all duration-700" style="width:{{ min($avg, 100) }}%"></div>
                            </div>
                            {{-- 50% threshold marker --}}
                            <div class="absolute top-0 bottom-0 w-px bg-amber-400/60" style="left:50%"></div>
                        </div>
                        <div class="flex justify-between mt-1.5 text-[10px]">
                            <span class="text-slate-500">0%</span>
                            <span class="text-amber-400/80">50% threshold</span>
                            <span class="text-slate-500">100%</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state color="green" title="No weak subjects" message="All subjects are performing above the recovery threshold. Keep up the consistent work!" icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'/>
        @endif
    </div>

    {{-- Strength Areas --}}
    <div class="rounded-2xl border border-green-500/15 bg-green-500/5 p-6 shadow-xl backdrop-blur">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-green-500/15 border border-green-500/20">
                    <svg class="h-4.5 w-4.5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-white">Strength Areas</h3>
            </div>
            <span class="badge badge-good">{{ count($strengthAreas ?? []) }} strong</span>
        </div>

        @if(($strengthAreas ?? null) && count($strengthAreas) > 0)
            <div class="space-y-3">
                @foreach($strengthAreas as $area)
                    @php $saScore = $area['score'] ?? $area['average'] ?? 0; @endphp
                    <div class="rounded-xl border border-white/5 bg-slate-900/60 p-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-semibold text-white">{{ $area['subject_name'] ?? $area['name'] ?? '—' }}</span>
                            <span class="text-sm font-black text-green-400">{{ number_format($saScore, 1) }}%</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-slate-800">
                            <div class="h-2 rounded-full bg-gradient-to-r from-green-500 to-teal-400 transition-all duration-700" style="width:{{ min($saScore, 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state color="teal" title="Strength data pending" message="Strength areas are identified when a student scores consistently above 70% in a subject." icon='<path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>'/>
        @endif
    </div>
</div>

{{-- ══════════════════════════════════════════════════ --}}
{{-- ROW 4: Attendance + Marks tables                  --}}
{{-- ══════════════════════════════════════════════════ --}}
<div class="mb-6 grid gap-6 xl:grid-cols-2">

    {{-- Attendance by Subject --}}
    <div class="rounded-2xl border border-white/8 bg-slate-900/50 p-6 shadow-xl backdrop-blur">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-white">Attendance by Subject</h3>
            <span class="badge badge-info">{{ number_format($overallAttendance ?? 0, 1) }}% overall</span>
        </div>
        @if(($attendanceBySubject ?? collect())->count() > 0)
            <div class="uplift-table-wrap">
                <table class="uplift-table min-w-full">
                    <thead>
                        <tr>
                            <th class="text-left">Subject</th>
                            <th class="text-center">Attendance</th>
                            <th class="text-center">Classes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attendanceBySubject as $row)
                            @php $att = $row['percentage']; @endphp
                            <tr>
                                <td>
                                    <p class="font-semibold text-white text-sm">{{ $row['subject_name'] }}</p>
                                    <p class="text-[10px] text-slate-500 font-mono">{{ $row['subject_code'] }}</p>
                                </td>
                                <td class="text-center">
                                    @if($att !== null)
                                        <span class="font-black text-sm {{ $att >= 75 ? 'text-green-400' : ($att >= 60 ? 'text-amber-400' : 'text-rose-400') }}">{{ number_format($att, 1) }}%</span>
                                    @else
                                        <span class="text-slate-500">—</span>
                                    @endif
                                </td>
                                <td class="text-center text-sm text-slate-400">{{ $row['attended_classes'] }}/{{ $row['total_classes'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-empty-state color="teal" title="No attendance records" message="Attendance data will appear here once it is recorded by the teacher." icon='<path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>'/>
        @endif
    </div>

    {{-- Marks by Subject --}}
    <div class="rounded-2xl border border-white/8 bg-slate-900/50 p-6 shadow-xl backdrop-blur">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-white">Marks by Subject</h3>
            <span class="badge badge-excellent">{{ number_format($overallMarks ?? 0, 1) }}% overall</span>
        </div>
        @if(($marksBySubject ?? collect())->count() > 0)
            <div class="uplift-table-wrap">
                <table class="uplift-table min-w-full">
                    <thead>
                        <tr>
                            <th class="text-left">Subject</th>
                            <th class="text-center">Score</th>
                            <th class="text-center">%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($marksBySubject as $row)
                            @php $pct = $row['percentage']; @endphp
                            <tr>
                                <td>
                                    <p class="font-semibold text-white text-sm">{{ $row['subject_name'] }}</p>
                                    <p class="text-[10px] text-slate-500 font-mono">{{ $row['subject_code'] }}</p>
                                </td>
                                <td class="text-center text-sm text-slate-300">
                                    {{ $row['marks_obtained'] !== null ? number_format((float)$row['marks_obtained'], 1).' / '.number_format((float)$row['max_marks'], 1) : '—' }}
                                </td>
                                <td class="text-center">
                                    @if($pct !== null)
                                        <span class="font-black text-sm {{ $pct >= 70 ? 'text-green-400' : ($pct >= 50 ? 'text-amber-400' : 'text-rose-400') }}">{{ number_format($pct, 1) }}%</span>
                                    @else
                                        <span class="text-slate-500">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-empty-state color="indigo" title="No marks recorded" message="Subject marks will be displayed here once the teacher records assessment scores." icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>'/>
        @endif
    </div>
</div>

{{-- ══════════════════════════════════════════════════ --}}
{{-- ROW 5: Recommendations + Capacity Plan            --}}
{{-- ══════════════════════════════════════════════════ --}}
<div class="mb-6 grid gap-6 xl:grid-cols-2">

    {{-- Intervention Recommendations --}}
    <div class="rounded-2xl border border-amber-500/15 bg-amber-500/5 p-6 shadow-xl backdrop-blur">
        <div class="flex items-center gap-3 mb-5">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500/15 border border-amber-500/20">
                <svg class="h-4.5 w-4.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-white">Intervention Suggestions</h3>
        </div>
        @if(count($recommendations ?? []) > 0)
            <div class="space-y-2">
                @foreach($recommendations as $i => $rec)
                    <div class="flex items-start gap-3 rounded-xl border border-amber-500/10 bg-slate-900/60 p-3.5 transition hover:border-amber-500/20">
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-500/15 border border-amber-500/20 text-[10px] font-black text-amber-400">{{ $i + 1 }}</span>
                        <p class="text-sm text-slate-300 leading-relaxed">{{ $rec }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <x-empty-state color="amber" title="No recommendations yet" message="Recommendations are generated when weak subjects are identified. Ensure marks and attendance are recorded." icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>'/>
        @endif
    </div>

    {{-- Capacity Building Plan --}}
    <div class="rounded-2xl border border-indigo-500/15 bg-indigo-500/5 p-6 shadow-xl backdrop-blur">
        <div class="flex items-center gap-3 mb-5">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-500/15 border border-indigo-500/20">
                <svg class="h-4.5 w-4.5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-white">Capacity Building Plan</h3>
        </div>
        @if($capacityPlan ?? null)
            <div class="space-y-3">
                @if($capacityPlan->title ?? $capacityPlan['title'] ?? null)
                    <div class="rounded-xl border border-indigo-500/15 bg-slate-900/60 p-4">
                        <p class="text-xs text-indigo-400 uppercase tracking-wider">Active Plan</p>
                        <p class="mt-1 text-base font-bold text-white">{{ is_array($capacityPlan) ? $capacityPlan['title'] : $capacityPlan->title }}</p>
                        @if(is_array($capacityPlan) ? ($capacityPlan['description'] ?? null) : $capacityPlan->description ?? null)
                            <p class="mt-2 text-xs text-slate-400 leading-relaxed">{{ is_array($capacityPlan) ? $capacityPlan['description'] : $capacityPlan->description }}</p>
                        @endif
                    </div>
                @endif
                @if(is_array($capacityPlan) ? ($capacityPlan['progress'] ?? null) : ($capacityPlan->progress ?? null))
                    @php $prog = is_array($capacityPlan) ? $capacityPlan['progress'] : $capacityPlan->progress; @endphp
                    <div class="rounded-xl border border-white/5 bg-slate-900/60 p-4">
                        <div class="flex justify-between text-xs mb-2">
                            <span class="text-slate-400">Plan Progress</span>
                            <span class="font-bold text-indigo-300">{{ $prog }}%</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-slate-800">
                            <div class="h-2 rounded-full bg-gradient-to-r from-indigo-500 to-teal-400 transition-all duration-700" style="width:{{ min($prog, 100) }}%"></div>
                        </div>
                    </div>
                @endif
                @if(($remedialPlans ?? collect())->count() > 0)
                    <div class="space-y-2">
                        @foreach($remedialPlans->take(3) as $plan)
                            <div class="flex items-center justify-between rounded-xl border border-white/5 bg-slate-900/60 px-4 py-3">
                                <p class="text-sm text-white font-medium truncate">{{ $plan->title }}</p>
                                <span class="badge {{ $plan->status === 'completed' ? 'badge-good' : ($plan->status === 'in_progress' ? 'badge-info' : 'badge-pending') }} ml-2 shrink-0">{{ ucfirst(str_replace('_', ' ', $plan->status)) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <x-empty-state color="indigo" title="No capacity plan yet" message="Assign a capacity building plan from the Remedial Plans section to track structured student improvement." icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>'/>
        @endif
    </div>
</div>

{{-- ══════════════════════════════════════════════════ --}}
{{-- ROW 6: Intervention Timeline                      --}}
{{-- ══════════════════════════════════════════════════ --}}
@if(($interventions ?? collect())->count() > 0)
<div class="mb-6 rounded-2xl border border-white/8 bg-slate-900/50 p-6 shadow-xl backdrop-blur">
    <div class="flex items-center gap-3 mb-6">
        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-800 border border-white/10">
            <svg class="h-4.5 w-4.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h3 class="text-sm font-bold text-white">Intervention History</h3>
        <span class="badge badge-info ml-auto">{{ ($interventions)->count() }} records</span>
    </div>
    <div class="relative space-y-4 pl-6">
        {{-- Timeline line --}}
        <div class="absolute left-2.5 top-2 bottom-2 w-px bg-gradient-to-b from-indigo-500/40 via-white/10 to-transparent"></div>
        @foreach($interventions as $it)
            @php
                $itStatus = strtolower($it->status ?? '');
                $itBc = str_contains($itStatus,'complet') ? 'badge badge-good' : (str_contains($itStatus,'progress') ? 'badge badge-info' : 'badge badge-pending');
                $dotColor = str_contains($itStatus,'complet') ? 'bg-green-400' : (str_contains($itStatus,'progress') ? 'bg-indigo-400' : 'bg-amber-400');
            @endphp
            <div class="relative flex items-start gap-4">
                <div class="absolute -left-6 mt-1.5 h-3 w-3 rounded-full {{ $dotColor }} border-2 border-slate-950 shrink-0"></div>
                <div class="flex-1 rounded-xl border border-white/6 bg-slate-800/40 p-4 transition hover:border-white/10">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <p class="text-sm font-bold text-white">{{ $it->strategy }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">By {{ $it->teacher->name ?? 'Teacher' }} · {{ $it->date?->format('M d, Y') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($it->improvement_score ?? null)
                                <span class="text-xs font-bold text-green-400">+{{ $it->improvement_score }}pt</span>
                            @endif
                            <span class="{{ $itBc }}">{{ ucfirst($it->status ?? 'Planned') }}</span>
                        </div>
                    </div>
                    @if($it->notes)
                        <p class="mt-2 text-xs text-slate-400 leading-relaxed">{{ $it->notes }}</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- ══════════════════════════════════════════════════ --}}
{{-- ROW 7: Recent Performance Records Table           --}}
{{-- ══════════════════════════════════════════════════ --}}
<div class="rounded-2xl border border-white/8 bg-slate-900/50 shadow-xl overflow-hidden backdrop-blur">
    <div class="flex items-center justify-between border-b border-white/6 px-6 py-4">
        <h3 class="text-sm font-bold text-white">Recent Performance Records</h3>
        <span class="badge badge-info">{{ ($recentRecords ?? collect())->count() }} entries</span>
    </div>
    @if(($recentRecords ?? collect())->count() > 0)
        <div class="uplift-table-scroll" style="max-height:60vh;">
            <table class="uplift-table min-w-full">
                <thead>
                    <tr>
                        <th class="text-left">Category</th>
                        <th class="text-left">Subject</th>
                        <th class="text-center">Score</th>
                        <th class="text-center">%</th>
                        <th class="text-left">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentRecords as $record)
                        @php
                            $catBadge = match($record->category) {
                                'marks'      => 'badge badge-excellent',
                                'attendance' => 'badge badge-good',
                                'assignment' => 'badge badge-info',
                                'quiz'       => 'badge badge-average',
                                default      => 'badge',
                            };
                        @endphp
                        <tr>
                            <td><span class="{{ $catBadge }}">{{ ucfirst($record->category) }}</span></td>
                            <td class="font-medium text-white">{{ $record->subject?->name ?? '—' }}</td>
                            <td class="text-center text-slate-300">{{ number_format($record->score, 1) }}/{{ number_format($record->max_score, 1) }}</td>
                            <td class="text-center">
                                <div class="inline-flex items-center gap-2">
                                    <span class="font-black text-sm {{ $record->percentage >= 70 ? 'text-green-400' : ($record->percentage >= 50 ? 'text-amber-400' : 'text-rose-400') }}">{{ number_format($record->percentage, 1) }}%</span>
                                    <div class="w-12 h-1.5 rounded-full bg-slate-800">
                                        <div class="h-1.5 rounded-full {{ $record->percentage >= 70 ? 'bg-green-400' : ($record->percentage >= 50 ? 'bg-amber-400' : 'bg-rose-400') }}" style="width:{{ min($record->percentage, 100) }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-slate-500 text-xs">{{ $record->recorded_at->format('M d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="p-6">
            <x-empty-state color="slate" title="No performance records" message="Performance records are created automatically as marks, attendance, quiz scores and assignments are entered." icon='<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>'/>
        </div>
    @endif
</div>

@endsection
