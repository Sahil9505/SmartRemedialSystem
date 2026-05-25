@extends('layouts.guest')

@section('content')
<div class="relative min-h-screen flex items-center justify-center overflow-hidden bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.15),_transparent_45%),linear-gradient(135deg,_#030712_0%,_#0b1329_50%,_#030712_100%)] px-4 py-12 sm:px-6 lg:px-8">
    
    <!-- Background subtle animations & visual elements -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute left-[-10%] top-[-10%] h-[500px] w-[500px] rounded-full bg-sky-500/10 blur-[120px] animate-pulse" style="animation-duration: 10s;"></div>
        <div class="absolute right-[-10%] bottom-[-10%] h-[500px] w-[500px] rounded-full bg-indigo-500/10 blur-[120px] animate-pulse" style="animation-duration: 15s;"></div>
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.015)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.015)_1px,transparent_1px)] bg-[size:48px_48px] opacity-40"></div>
    </div>

    <!-- Center Card Container -->
    <div 
        class="relative w-full max-w-[600px] z-10"
        x-data="{ 
            step: 1,
            phone: '{{ old('phone') }}',
            dob: '{{ old('date_of_birth') }}',
            isStep1Valid() {
                return this.phone.trim() !== '' && this.dob.trim() !== '';
            }
        }"
    >
        <!-- Branding Logo & Header -->
        <div class="mb-6 text-center">
            <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-tr from-sky-500 to-indigo-600 shadow-lg shadow-sky-500/20 mb-4 ring-1 ring-white/15">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <h2 class="text-3xl font-extrabold tracking-tight text-white">Complete Your Profile</h2>
            <p class="mt-2 text-sm text-slate-400">Let's finish setting up your account to give you access to Uplift.</p>
        </div>

        <!-- Wizard Progress Bar -->
        <div class="mb-8">
            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-400 mb-3 px-1">
                <span :class="step === 1 ? 'text-sky-400' : 'text-slate-500'">Step 1: General Info</span>
                <span :class="step === 2 ? 'text-sky-400' : 'text-slate-500'">Step 2: Role Details</span>
            </div>
            <div class="h-2 w-full bg-slate-900 border border-white/5 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-sky-500 to-indigo-600 transition-all duration-500 rounded-full" :style="{ width: (step === 1 ? 50 : 100) + '%' }"></div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-2xl shadow-slate-950/50 backdrop-blur-md">
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-xs text-rose-300">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('setup.profile') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- STEP 1: GENERAL INFO -->
                <div x-show="step === 1" class="space-y-5">
                    
                    <!-- Profile Photo -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Profile Photo</label>
                        <div class="flex items-center space-x-4">
                            <div class="h-16 w-16 rounded-2xl border-2 border-dashed border-white/20 bg-slate-950/40 flex items-center justify-center text-slate-400 overflow-hidden relative" id="avatar-preview">
                                <svg class="h-8 w-8 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <input 
                                    type="file" 
                                    name="avatar" 
                                    id="avatar" 
                                    accept="image/*"
                                    class="block w-full text-xs text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-white/10 file:text-white file:cursor-pointer hover:file:bg-white/15"
                                    onchange="document.getElementById('avatar-preview').innerHTML = '<span class=\'text-[10px] text-sky-400 font-bold\'>Selected</span>'"
                                >
                                <p class="text-[10px] text-slate-500 mt-1.5">Max size 2MB (JPG, PNG, WebP)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Phone Number -->
                    <div class="space-y-1.5">
                        <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Phone Number</label>
                        <input 
                            id="phone" 
                            type="text" 
                            name="phone" 
                            x-model="phone"
                            required 
                            class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:ring-0" 
                            placeholder="+1 (555) 000-0000"
                        >
                    </div>

                    <!-- Date of Birth -->
                    <div class="space-y-1.5">
                        <label for="date_of_birth" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Date of Birth</label>
                        <input 
                            id="date_of_birth" 
                            type="date" 
                            name="date_of_birth" 
                            x-model="dob"
                            required 
                            max="{{ date('Y-m-d') }}"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:ring-0"
                        >
                    </div>

                    <button 
                        type="button" 
                        @click="if(isStep1Valid()) step = 2"
                        :disabled="!isStep1Valid()"
                        class="w-full rounded-2xl bg-gradient-to-r from-sky-500 to-indigo-600 py-3 text-sm font-bold text-white transition hover:opacity-90 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-sky-500/15"
                    >
                        Continue to Step 2
                    </button>
                </div>

                <!-- STEP 2: ROLE DETAILS -->
                <div x-show="step === 2" class="space-y-5">
                    
                    @if($user->isStudent())
                        <!-- Student Profile Fields -->
                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label for="class_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Class/Year</label>
                                    <input 
                                        id="class_name" 
                                        type="text" 
                                        name="class_name" 
                                        value="{{ old('class_name', $user->class_name) }}"
                                        required 
                                        class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:ring-0" 
                                        placeholder="e.g. Grade 10"
                                    >
                                </div>
                                <div class="space-y-1.5">
                                    <label for="section" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Section</label>
                                    <input 
                                        id="section" 
                                        type="text" 
                                        name="section" 
                                        value="{{ old('section') }}"
                                        required 
                                        class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:ring-0" 
                                        placeholder="e.g. Section A"
                                    >
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label for="guardian_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Parent/Guardian Name</label>
                                <input 
                                    id="guardian_name" 
                                    type="text" 
                                    name="guardian_name" 
                                    value="{{ old('guardian_name') }}"
                                    required 
                                    class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:ring-0" 
                                    placeholder="Full Name"
                                >
                            </div>

                            <div class="space-y-1.5">
                                <label for="guardian_contact" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Parent/Guardian Contact Number</label>
                                <input 
                                    id="guardian_contact" 
                                    type="text" 
                                    name="guardian_contact" 
                                    value="{{ old('guardian_contact') }}"
                                    required 
                                    class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:ring-0" 
                                    placeholder="Parent Phone Number"
                                >
                            </div>
                        </div>
                    @elseif($user->isTeacher())
                        <!-- Teacher Profile Fields -->
                        <div class="space-y-4">
                            <div class="space-y-1.5">
                                <label for="qualifications" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Qualifications</label>
                                <textarea 
                                    id="qualifications" 
                                    name="qualifications" 
                                    required 
                                    rows="3"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:ring-0 resize-none" 
                                    placeholder="e.g. Master of Science in Mathematics, 5+ Years experience"
                                >{{ old('qualifications') }}</textarea>
                            </div>

                            <div class="space-y-1.5">
                                <label for="bio" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Short Bio</label>
                                <textarea 
                                    id="bio" 
                                    name="bio" 
                                    required 
                                    rows="3"
                                    class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:ring-0 resize-none" 
                                    placeholder="Tell your students about yourself..."
                                >{{ old('bio') }}</textarea>
                            </div>

                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Subjects Taught</label>
                                @if($subjects->isEmpty())
                                    <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4 text-center">
                                        <p class="text-xs text-slate-500">No subjects currently available in system.</p>
                                    </div>
                                @else
                                    <div class="grid grid-cols-2 gap-2.5 max-h-48 overflow-y-auto pr-1">
                                        @foreach($subjects as $subject)
                                            <label class="flex items-center space-x-2 text-xs text-slate-300 bg-slate-950/40 p-2 rounded-xl border border-white/5 hover:border-sky-500/20 cursor-pointer transition">
                                                <input 
                                                    type="checkbox" 
                                                    name="subjects[]" 
                                                    value="{{ $subject->id }}" 
                                                    class="rounded text-sky-500 focus:ring-0 bg-slate-950 border-white/10"
                                                >
                                                <span class="truncate">{{ $subject->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <!-- Administrator / Fallback -->
                        <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-6 text-center">
                            <p class="text-sm text-slate-300 font-semibold">General configuration profile setup.</p>
                            <p class="text-xs text-slate-500 mt-1">Press Complete Setup to access the main dashboard.</p>
                        </div>
                    @endif

                    <div class="flex space-x-3 mt-4">
                        <button 
                            type="button" 
                            @click="step = 1"
                            class="w-1/3 rounded-2xl border border-white/10 bg-white/5 py-3 text-sm font-semibold text-white transition hover:bg-white/10"
                        >
                            Back
                        </button>
                        <button 
                            type="submit" 
                            class="flex-1 rounded-2xl bg-gradient-to-r from-sky-500 to-indigo-600 py-3 text-sm font-bold text-white transition hover:opacity-90 shadow-lg shadow-sky-500/15"
                        >
                            Complete Setup
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
