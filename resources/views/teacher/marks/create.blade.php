@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Enter Academic Marks')

@section('content')
<div class="space-y-6 pb-8 animate-fade-in">
    <div>
        <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
            {{ $moduleLabel ?? 'Marks Management' }}
        </div>
        <h1 class="text-4xl font-black tracking-tight text-white mt-3">Enter Academic Marks</h1>
        <p class="mt-2 text-sm leading-7 text-slate-400">Completely redesigned bulk marks entry system. Complete the progressive steps to load students.</p>
    </div>

    <!-- Error/Success Alerts -->
    @if ($errors->any())
        <div class="p-4 bg-rose-500/10 border border-rose-500/20 rounded-2xl text-rose-300">
            <h3 class="font-bold flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                Validation Error
            </h3>
            <ul class="list-disc list-inside text-sm text-rose-400 mt-2 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- STEP SELECTOR FORM (GET) -->
    <div class="bg-white/5 backdrop-blur border border-white/10 rounded-3xl p-6 md:p-8 shadow-2xl">
        <form method="GET" action="{{ route($routeBase . '.create') }}" class="space-y-6" id="progressive-form">
            <h3 class="text-xl font-bold text-white flex items-center">
                <span class="w-1.5 h-6 bg-gradient-to-b from-blue-400 to-cyan-300 rounded-full mr-3"></span>
                Select Assessment Settings
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5 xl:gap-6">
                <!-- Step 1: Select Subject -->
                <div class="space-y-2 min-w-0">
                    <label class="block text-slate-300 text-[11px] font-bold uppercase tracking-[0.18em] leading-4 whitespace-nowrap">
                        Step 1: Subject <span class="text-red-400">*</span>
                    </label>
                    <select name="subject_id" id="subject_id" required class="w-full min-w-0 bg-slate-900 border border-white/10 text-white rounded-2xl py-3 px-4 text-sm focus:outline-none focus:border-cyan-400 transition">
                        <option value="">-- Choose Subject --</option>
                        @foreach ($subjects as $sub)
                            <option value="{{ $sub->id }}" @selected((string)$subject_id === (string)$sub->id)>
                                {{ $sub->name }} ({{ $sub->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Step 2: Select Class -->
                <div class="space-y-2 min-w-0">
                    <label class="block text-slate-300 text-[11px] font-bold uppercase tracking-[0.18em] leading-4 whitespace-nowrap">
                        Step 2: Class <span class="text-red-400">*</span>
                    </label>
                    <select name="class_name" id="class_name" required {{ !$subject_id ? 'disabled' : '' }} class="w-full min-w-0 bg-slate-900 border border-white/10 text-white rounded-2xl py-3 px-4 text-sm focus:outline-none focus:border-cyan-400 transition disabled:opacity-50">
                        <option value="">-- Choose Class --</option>
                        @foreach ($classes as $classOpt)
                            <option value="{{ $classOpt }}" @selected($class_name === $classOpt)>
                                {{ $classOpt }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Step 3: Assessment Type -->
                <div class="space-y-2 min-w-0">
                    <label class="block text-slate-300 text-[11px] font-bold uppercase tracking-[0.18em] leading-4 whitespace-nowrap">
                        Step 3: Assessment Type <span class="text-red-400">*</span>
                    </label>
                    <select name="assessment_type" id="assessment_type" required {{ !$class_name ? 'disabled' : '' }} class="w-full min-w-0 bg-slate-900 border border-white/10 text-white rounded-2xl py-3 px-4 text-sm focus:outline-none focus:border-cyan-400 transition disabled:opacity-50">
                        <option value="">-- Choose Type --</option>
                        @foreach (['Quiz', 'Assignment', 'Mid Semester', 'Practical', 'Final Exam', 'Diagnostic Test', 'Remedial Assessment'] as $typeOpt)
                            <option value="{{ $typeOpt }}" @selected($assessment_type === $typeOpt)>
                                {{ $typeOpt }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Step 3 (Ext): Assessment Title -->
                <div class="space-y-2 min-w-0">
                    <label class="block text-slate-300 text-[11px] font-bold uppercase tracking-[0.18em] leading-4 whitespace-nowrap">
                        Step 4: Title / No. <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="assessment_title" id="assessment_title" required value="{{ $assessment_title }}" placeholder="e.g. Quiz 1" {{ !$assessment_type ? 'disabled' : '' }} class="w-full min-w-0 bg-slate-900 border border-white/10 text-white rounded-2xl py-3 px-4 text-sm focus:outline-none focus:border-cyan-400 transition disabled:opacity-50">
                </div>
            </div>

            <!-- Date selection (optional) -->
            <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_260px] gap-4 items-end pt-2">
                <div class="space-y-2 min-w-0">
                    <label class="block text-slate-300 text-[11px] font-bold uppercase tracking-[0.18em] leading-4 whitespace-nowrap">
                        Assessment Date
                    </label>
                    <input type="date" name="recorded_at" id="recorded_at" value="{{ request('recorded_at', date('Y-m-d')) }}" class="w-full min-w-0 bg-slate-900 border border-white/10 text-white rounded-2xl py-3 px-4 text-sm focus:outline-none focus:border-cyan-400 transition">
                </div>

                <div class="space-y-2 min-w-0">
                    <label class="block text-slate-300 text-[11px] font-bold uppercase tracking-[0.18em] leading-4 whitespace-nowrap">
                        Step 5: Max Marks <span class="text-red-400">*</span>
                    </label>
                    <input type="number" name="max_marks" id="max_marks" required min="1" step="0.5" value="{{ $max_marks }}" placeholder="e.g. 100" {{ !$assessment_title ? 'disabled' : '' }} class="w-full min-w-0 bg-slate-900 border border-white/10 text-white rounded-2xl py-3 px-4 text-sm focus:outline-none focus:border-cyan-400 transition disabled:opacity-50">
                </div>
                
                @if($mode === 'edit')
                    <input type="hidden" name="mode" value="edit">
                @endif

                <div class="flex items-end justify-end">
                    <button type="submit" id="load-students-btn" class="w-full inline-flex items-center justify-center gap-3 rounded-2xl border border-sky-400/20 bg-gradient-to-r from-sky-500 via-cyan-500 to-indigo-500 px-6 py-3.5 font-semibold text-white shadow-[0_18px_40px_rgba(14,165,233,0.22)] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_22px_48px_rgba(14,165,233,0.3)] focus:outline-none focus:ring-2 focus:ring-cyan-300/40">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/10">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89M9 11l3-3m0 0l3 3m-3-3v12" />
                            </svg>
                        </span>
                        <span class="flex flex-col items-start leading-tight">
                            <span class="text-sm font-bold">Load Students</span>
                            <span class="text-[11px] font-medium text-cyan-100/80">Build the class list below</span>
                        </span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- STUDENT MARKS ENTRY TABLE (POST) -->
    @if($students->isNotEmpty())
        <div class="bg-white/5 border border-white/10 rounded-3xl p-6 md:p-8 shadow-2xl relative overflow-hidden animate-slide-up">
            
            <!-- Warning/Duplicate Banners -->
            @if($isDuplicate)
                <div class="p-5 mb-6 rounded-2xl border border-rose-500/30 bg-rose-500/10 text-rose-300 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <svg class="h-6 w-6 text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div>
                            <p class="font-extrabold text-white">Marks already exist for this assessment.</p>
                            <p class="text-xs text-rose-400/90">Saving is currently blocked to prevent accidental overwrites.</p>
                        </div>
                    </div>
                    <a href="{{ request()->fullUrlWithQuery(['mode' => 'edit']) }}" class="rounded-xl bg-rose-500/20 hover:bg-rose-500/30 border border-rose-500/30 px-5 py-2.5 text-xs font-bold text-white transition self-start sm:self-auto text-center">
                        Edit Existing Marks
                    </a>
                </div>
            @elseif($mode === 'edit')
                <div class="p-4 mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-300 flex items-center gap-3">
                    <svg class="h-6 w-6 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="font-extrabold text-white">Editing Existing Marks Mode</p>
                        <p class="text-xs text-emerald-400/90">Pre-loaded values are active. Press "Save All Marks" to update them.</p>
                    </div>
                </div>
            @endif

            <!-- Overall Marks Submission Form -->
            <form action="{{ route($routeBase . '.store') }}" method="POST" id="marks-bulk-form" class="space-y-6">
                @csrf
                
                <!-- Hidden assessment context inputs -->
                <input type="hidden" name="subject_id" value="{{ $subject_id }}">
                <input type="hidden" name="class_name" value="{{ $class_name }}">
                <input type="hidden" name="assessment_type" value="{{ $assessment_type }}">
                <input type="hidden" name="assessment_title" value="{{ $assessment_title }}">
                <input type="hidden" name="max_marks" value="{{ $max_marks }}">
                <input type="hidden" name="recorded_at" value="{{ request('recorded_at', date('Y-m-d')) }}">

                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-4">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <svg class="w-5 h-5 mr-2 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Class Students Matrix ({{ $class_name }})
                    </h3>
                    <div class="flex gap-2 w-full sm:w-auto">
                        <button type="button" id="reset-all-btn" class="flex-1 sm:flex-none inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 hover:bg-white/10 px-5 py-3 font-semibold text-white transition">
                            Reset All
                        </button>
                        <button type="submit" id="save-all-btn" {{ $isDuplicate ? 'disabled' : '' }} class="flex-1 sm:flex-none inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 px-6 py-3 font-bold text-white shadow-lg shadow-emerald-500/10 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            Save All Marks
                        </button>
                    </div>
                </div>

                <!-- Bulk Validation Error Toast -->
                <div id="validation-toast" class="hidden p-4 rounded-xl border border-rose-500/20 bg-rose-500/15 text-rose-300 text-xs font-bold transition">
                    Obtained marks cannot exceed maximum marks. Please check highlighted fields.
                </div>

                <!-- Students Table -->
                <div class="overflow-x-auto rounded-2xl border border-white/10 bg-slate-950/40">
                    <table class="w-full text-left" id="marks-table">
                        <thead>
                            <tr class="border-b border-white/10 bg-slate-900/60">
                                <th class="px-6 py-4 text-xs font-bold uppercase tracking-[0.2em] text-slate-400 w-[150px]">Roll No</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase tracking-[0.2em] text-slate-400">Student Name</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase tracking-[0.2em] text-slate-400 w-[180px]">Marks Obtained</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-[0.2em] text-slate-400 w-[100px]">Max Marks</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-[0.2em] text-slate-400 w-[120px]">Percentage</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-[0.2em] text-slate-400 w-[130px]">Grade</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-[0.2em] text-slate-400 w-[120px]">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach ($students as $stud)
                                <tr class="student-row hover:bg-white/5 transition duration-150">
                                    <td class="px-6 py-4 font-semibold text-slate-300">
                                        {{ $stud->studentProfile?->roll_number ?? 'S' . str_pad($stud->id, 3, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-white">{{ $stud->name }}</div>
                                        <div class="text-xs text-slate-400">{{ $stud->email }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="relative">
                                            <input type="number" 
                                                name="marks[{{ $stud->id }}][marks_obtained]"
                                                step="0.01"
                                                min="0"
                                                max="{{ $max_marks }}"
                                                required
                                                value="{{ old('marks.' . $stud->id . '.marks_obtained', $stud->existing_mark) }}"
                                                placeholder="0.0"
                                                class="w-full bg-slate-900 border border-white/10 text-white rounded-xl py-2.5 px-3 focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400/20 transition marks-obtained-input">
                                            <p class="text-[10px] text-rose-400 mt-1 hidden error-msg">Obtained marks cannot exceed maximum marks.</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center font-bold text-slate-300 max-marks-cell">
                                        {{ number_format((float)$max_marks, 1) }}
                                    </td>
                                    <td class="px-6 py-4 text-center font-black text-cyan-300 percentage-cell">
                                        0.0%
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-block text-[11px] font-extrabold px-3 py-1 rounded-full border grade-badge">
                                            --
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-block text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full status-badge">
                                            --
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-end pt-4 border-t border-white/10 gap-3">
                    <a href="{{ route($routeBase . '.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-white/10 bg-white/5 hover:bg-white/10 px-6 py-3 font-semibold text-white transition">
                        Cancel
                    </a>
                    <button type="submit" id="save-all-bottom-btn" {{ $isDuplicate ? 'disabled' : '' }} class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 px-8 py-3.5 font-bold text-white shadow-lg shadow-emerald-500/10 transition disabled:opacity-50 disabled:cursor-not-allowed">
                        Save All Marks
                    </button>
                </div>
            </form>
        </div>
    @elseif($subject_id)
        <div class="p-16 border border-white/10 bg-white/5 rounded-3xl text-center shadow-xl backdrop-blur">
            <svg class="mx-auto h-12 w-12 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <h3 class="mt-4 text-lg font-bold text-white">No students found</h3>
            <p class="mt-2 text-slate-400 text-sm">There are no student accounts registered under class group "{{ $class_name }}".</p>
        </div>
    @endif
</div>

<!-- Progressive Workflow JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Progressive Field Activation Logic
    const subjectSelect = document.getElementById('subject_id');
    const classSelect = document.getElementById('class_name');
    const typeSelect = document.getElementById('assessment_type');
    const titleInput = document.getElementById('assessment_title');
    const maxMarksInput = document.getElementById('max_marks');
    const progressiveForm = document.getElementById('progressive-form');

    if(subjectSelect) {
        subjectSelect.addEventListener('change', function() {
            if (this.value) {
                classSelect.removeAttribute('disabled');
            } else {
                classSelect.setAttribute('disabled', 'true');
                classSelect.value = '';
                typeSelect.setAttribute('disabled', 'true');
                typeSelect.value = '';
                titleInput.setAttribute('disabled', 'true');
                titleInput.value = '';
                maxMarksInput.setAttribute('disabled', 'true');
                maxMarksInput.value = '';
            }
        });
    }

    if(classSelect) {
        classSelect.addEventListener('change', function() {
            if (this.value) {
                typeSelect.removeAttribute('disabled');
            } else {
                typeSelect.setAttribute('disabled', 'true');
                typeSelect.value = '';
                titleInput.setAttribute('disabled', 'true');
                titleInput.value = '';
                maxMarksInput.setAttribute('disabled', 'true');
                maxMarksInput.value = '';
            }
        });
    }

    if(typeSelect) {
        typeSelect.addEventListener('change', function() {
            if (this.value) {
                titleInput.removeAttribute('disabled');
                // Auto pre-populate title with type + serial number defaults
                if(!titleInput.value) {
                    titleInput.value = this.value + ' 1';
                }
            } else {
                titleInput.setAttribute('disabled', 'true');
                titleInput.value = '';
                maxMarksInput.setAttribute('disabled', 'true');
                maxMarksInput.value = '';
            }
        });
    }

    if(titleInput) {
        titleInput.addEventListener('input', function() {
            if (this.value.trim()) {
                maxMarksInput.removeAttribute('disabled');
                if(!maxMarksInput.value) {
                    maxMarksInput.value = '100';
                }
            } else {
                maxMarksInput.setAttribute('disabled', 'true');
                maxMarksInput.value = '';
            }
        });
    }

    // 2. Real-time Calculation and Live Client Validation
    const maxMarks = parseFloat("{{ (float)$max_marks }}") || 100.0;
    const isDuplicate = @json($isDuplicate);
    const saveBtn = document.getElementById('save-all-btn');
    const saveBtnBottom = document.getElementById('save-all-bottom-btn');
    const toast = document.getElementById('validation-toast');

    function calculateRow(row) {
        const input = row.querySelector('.marks-obtained-input');
        const percentageCell = row.querySelector('.percentage-cell');
        const gradeBadge = row.querySelector('.grade-badge');
        const statusBadge = row.querySelector('.status-badge');
        const errorMsg = row.querySelector('.error-msg');

        if (!input || !percentageCell || !gradeBadge || !statusBadge) return;

        const valStr = input.value;
        
        // Handle empty or blank marks
        if (valStr.trim() === '') {
            percentageCell.textContent = '0.0%';
            gradeBadge.textContent = '--';
            gradeBadge.className = 'inline-block text-[11px] font-extrabold px-3 py-1 rounded-full border grade-badge bg-slate-800 text-slate-400 border-slate-700';
            statusBadge.textContent = '--';
            statusBadge.className = 'inline-block text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full status-badge bg-slate-800 text-slate-400';
            errorMsg.classList.add('hidden');
            input.classList.remove('border-rose-500');
            return;
        }

        // Strip non-numeric, negative symbols, etc. from input
        let val = parseFloat(valStr);
        if (isNaN(val) || val < 0) {
            val = 0;
            input.value = '0';
        }

        // Validate Obtained <= Max Marks
        if (val > maxMarks) {
            input.classList.add('border-rose-500');
            errorMsg.classList.remove('hidden');
            percentageCell.textContent = '--';
            gradeBadge.textContent = 'Invalid';
            gradeBadge.className = 'inline-block text-[11px] font-extrabold px-3 py-1 rounded-full border grade-badge bg-rose-950/40 text-rose-300 border-rose-500/20';
            statusBadge.textContent = 'ERROR';
            statusBadge.className = 'inline-block text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full status-badge bg-rose-950/40 text-rose-300';
            return;
        }

        // Valid Obtained
        input.classList.remove('border-rose-500');
        errorMsg.classList.add('hidden');

        // Percentage
        const percentage = maxMarks > 0 ? ((val / maxMarks) * 100) : 0;
        percentageCell.textContent = percentage.toFixed(1) + '%';

        // Grading scale calculation
        let grade = 'F';
        let gradeClass = 'bg-red-900/40 text-red-300 border-red-500/20';
        
        if (percentage >= 90) {
            grade = 'O (Outstanding)';
            gradeClass = 'bg-purple-900/40 text-purple-300 border-purple-500/20';
        } else if (percentage >= 80) {
            grade = 'A+';
            gradeClass = 'bg-blue-900/40 text-blue-300 border-blue-500/20';
        } else if (percentage >= 70) {
            grade = 'A';
            gradeClass = 'bg-cyan-900/40 text-cyan-300 border-cyan-500/20';
        } else if (percentage >= 60) {
            grade = 'B+';
            gradeClass = 'bg-emerald-900/40 text-emerald-300 border-emerald-500/20';
        } else if (percentage >= 50) {
            grade = 'B';
            gradeClass = 'bg-yellow-900/40 text-yellow-300 border-yellow-500/20';
        } else if (percentage >= 40) {
            grade = 'C';
            gradeClass = 'bg-orange-900/40 text-orange-300 border-orange-500/20';
        }

        gradeBadge.textContent = grade;
        gradeBadge.className = 'inline-block text-[11px] font-extrabold px-3 py-1 rounded-full border grade-badge ' + gradeClass;

        // Status
        const pass = percentage >= 40;
        statusBadge.textContent = pass ? 'PASS' : 'FAIL';
        statusBadge.className = pass 
            ? 'inline-block text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full status-badge bg-emerald-500/10 text-emerald-300 border border-emerald-500/20'
            : 'inline-block text-[10px] font-black uppercase tracking-wider px-2.5 py-0.5 rounded-full status-badge bg-rose-500/10 text-rose-300 border border-rose-500/20';
    }

    function checkAllValidity() {
        if(isDuplicate) {
            if(saveBtn) saveBtn.setAttribute('disabled', 'true');
            if(saveBtnBottom) saveBtnBottom.setAttribute('disabled', 'true');
            return;
        }

        let hasError = false;
        let hasEmpty = false;
        
        document.querySelectorAll('.student-row').forEach(row => {
            const input = row.querySelector('.marks-obtained-input');
            if (input) {
                const val = parseFloat(input.value);
                if (input.value.trim() === '') {
                    hasEmpty = true;
                } else if (isNaN(val) || val < 0 || val > maxMarks) {
                    hasError = true;
                }
            }
        });

        // Show/hide validation error toast
        if (hasError) {
            if(toast) toast.classList.remove('hidden');
            if(saveBtn) saveBtn.setAttribute('disabled', 'true');
            if(saveBtnBottom) saveBtnBottom.setAttribute('disabled', 'true');
        } else {
            if(toast) toast.classList.add('hidden');
            
            // Blank marks prevention
            if(hasEmpty) {
                if(saveBtn) saveBtn.setAttribute('disabled', 'true');
                if(saveBtnBottom) saveBtnBottom.setAttribute('disabled', 'true');
            } else {
                if(saveBtn) saveBtn.removeAttribute('disabled');
                if(saveBtnBottom) saveBtnBottom.removeAttribute('disabled');
            }
        }
    }

    // Attach listeners
    document.querySelectorAll('.marks-obtained-input').forEach(input => {
        // Prevent letters & special characters at the event level (only allow digits and dot)
        input.addEventListener('keypress', function(e) {
            const allowed = /[0-9.]/;
            if (!allowed.test(e.key)) {
                e.preventDefault();
            }
        });

        // Calculate and validate on input / change
        input.addEventListener('input', function() {
            const row = this.closest('.student-row');
            calculateRow(row);
            checkAllValidity();
        });

        // Calculate initially
        const row = input.closest('.student-row');
        calculateRow(row);
    });

    checkAllValidity();

    // 3. Reset All Logic
    const resetBtn = document.getElementById('reset-all-btn');
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            if(confirm('Clear all student marks in the table?')) {
                document.querySelectorAll('.marks-obtained-input').forEach(input => {
                    input.value = '';
                    const row = input.closest('.student-row');
                    calculateRow(row);
                });
                checkAllValidity();
            }
        });
    }
});
</script>
@endsection
