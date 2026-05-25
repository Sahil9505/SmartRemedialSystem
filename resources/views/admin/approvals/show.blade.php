@extends('layouts.admin')

@section('page_title', 'Application Details')

@section('content')
    <div class="mx-auto max-w-[1200px] px-4 py-6 sm:px-6 lg:px-8" x-data="{ note: '' }">
        <!-- Header -->
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between mb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Admin panel</p>
                <h2 class="mt-2 text-3xl font-bold tracking-tight text-white">Application Details</h2>
                <p class="mt-2 max-w-3xl text-sm text-slate-400">Detailed overview of self-registration application.</p>
            </div>
            <a href="{{ route('admin.approvals.index') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-300 transition hover:bg-white/10">
                Back to List
            </a>
        </div>
        
        @if ($errors->any())
            <div class="mb-6 rounded-3xl border border-rose-500/20 bg-rose-500/10 p-5 text-sm text-rose-300">
                <div class="flex items-center gap-2 font-bold mb-1 text-rose-400">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    Action Failed
                </div>
                <ul class="list-disc pl-5 text-xs text-rose-400/90 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">
            
            <!-- User Core Information -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Registration Application Summary -->
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                    <div class="flex flex-col sm:flex-row items-center gap-4 border-b border-white/10 pb-6 mb-6">
                        @if($user->avatar_path)
                            <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-2xl border border-sky-400/30 object-cover">
                        @else
                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 via-cyan-500 to-blue-600 text-2xl font-black text-white shadow-lg shadow-sky-500/20">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif

                        <div class="text-center sm:text-left min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                <h3 class="text-xl font-bold text-white">{{ $user->name }}</h3>
                                @if ($user->role === 'student')
                                    <span class="inline-flex items-center rounded-full border border-sky-500/20 bg-sky-500/10 px-2.5 py-0.5 text-xs font-semibold text-sky-300">Student</span>
                                @else
                                    <span class="inline-flex items-center rounded-full border border-indigo-500/20 bg-indigo-500/10 px-2.5 py-0.5 text-xs font-semibold text-indigo-300">Teacher</span>
                                @endif
                            </div>
                            <p class="text-sm text-slate-400 mt-1">{{ $user->email }}</p>
                        </div>
                        
                        <div class="shrink-0 text-center sm:text-right">
                            <span class="text-xs text-slate-500 block uppercase tracking-wider">Application Status</span>
                            <div class="mt-1">
                                @if ($user->status === 'pending')
                                    <span class="inline-flex items-center rounded-full border border-amber-500/20 bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-300">Pending Review</span>
                                @elseif ($user->status === 'active')
                                    <span class="inline-flex items-center rounded-full border border-emerald-500/20 bg-emerald-500/10 px-3 py-1 text-xs font-semibold text-emerald-300">Approved</span>
                                @elseif ($user->status === 'rejected')
                                    <span class="inline-flex items-center rounded-full border border-rose-500/20 bg-rose-500/10 px-3 py-1 text-xs font-semibold text-rose-300">Rejected</span>
                                @elseif ($user->status === 'info_requested')
                                    <span class="inline-flex items-center rounded-full border border-indigo-500/20 bg-indigo-500/10 px-3 py-1 text-xs font-semibold text-indigo-300">Info Requested</span>
                                @else
                                    <span class="inline-flex items-center rounded-full border border-slate-500/20 bg-slate-500/10 px-3 py-1 text-xs font-semibold text-slate-300">{{ ucfirst($user->status) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Role Profile Dynamic Section -->
                    @if ($user->role === 'student')
                        <div class="space-y-6">
                            <h4 class="text-sm font-semibold uppercase tracking-wider text-slate-400">Student Profile Information</h4>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="rounded-2xl border border-white/[0.06] bg-slate-950/40 p-4">
                                    <p class="text-xs text-slate-500 uppercase tracking-wider">Class / Year</p>
                                    <p class="mt-1 text-sm font-medium text-white">{{ $user->class_name ?? 'Not specified' }}</p>
                                </div>
                                <div class="rounded-2xl border border-white/[0.06] bg-slate-950/40 p-4">
                                    <p class="text-xs text-slate-500 uppercase tracking-wider">Roll Number</p>
                                    <p class="mt-1 text-sm font-medium text-white">{{ $user->studentProfile?->roll_number ?? 'Not specified' }}</p>
                                </div>
                            </div>
                            
                            <!-- Student Photo Display -->
                            <div class="rounded-2xl border border-white/[0.06] bg-slate-950/40 p-4">
                                <p class="text-xs text-slate-500 uppercase tracking-wider mb-2">Student Photo</p>
                                @if($user->studentProfile?->photo_path)
                                    <img src="{{ asset('storage/' . $user->studentProfile->photo_path) }}" alt="Student Photo" class="max-w-[200px] rounded-xl border border-white/10 shadow-lg object-cover">
                                @else
                                    <div class="inline-flex items-center gap-3 rounded-xl border border-white/5 bg-slate-950/80 px-4 py-3 text-xs text-slate-400">
                                        <svg class="h-5 w-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        No student photo uploaded.
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <!-- Teacher Profile -->
                        <div class="space-y-6">
                            <h4 class="text-sm font-semibold uppercase tracking-wider text-slate-400">Teacher Profile Information</h4>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="rounded-2xl border border-white/[0.06] bg-slate-950/40 p-4">
                                    <p class="text-xs text-slate-500 uppercase tracking-wider">Employee Code</p>
                                    <p class="mt-1 text-sm font-medium text-white">{{ $user->teacherProfile?->employee_code ?? 'Not specified' }}</p>
                                </div>
                                <div class="rounded-2xl border border-white/[0.06] bg-slate-950/40 p-4">
                                    <p class="text-xs text-slate-500 uppercase tracking-wider">Department</p>
                                    <p class="mt-1 text-sm font-medium text-white">{{ $user->teacherProfile?->department ?? 'Not specified' }}</p>
                                </div>
                            </div>

                            <!-- Uploaded Documents Placeholder List -->
                            <div class="rounded-2xl border border-white/[0.06] bg-slate-950/40 p-4 space-y-3">
                                <p class="text-xs text-slate-500 uppercase tracking-wider">Uploaded Documents</p>
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between rounded-xl border border-white/5 bg-slate-950/80 px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <svg class="h-5 w-5 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                            </svg>
                                            <div class="text-xs">
                                                <p class="font-medium text-slate-200">Employment_Contract.pdf</p>
                                                <p class="text-[10px] text-slate-500">1.4 MB • Verification Document</p>
                                            </div>
                                        </div>
                                        <span class="text-[10px] font-bold text-sky-400 uppercase tracking-wider bg-sky-500/10 px-2 py-0.5 rounded border border-sky-500/20">Mocked</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-xl border border-white/5 bg-slate-950/80 px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <svg class="h-5 w-5 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                            </svg>
                                            <div class="text-xs">
                                                <p class="font-medium text-slate-200">Teacher_License.pdf</p>
                                                <p class="text-[10px] text-slate-500">890 KB • Identification File</p>
                                            </div>
                                        </div>
                                        <span class="text-[10px] font-bold text-sky-400 uppercase tracking-wider bg-sky-500/10 px-2 py-0.5 rounded border border-sky-500/20">Mocked</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Administrative Approval Panel -->
            <div class="space-y-6">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur space-y-4">
                    <h3 class="text-lg font-bold text-white">Application Review</h3>
                    
                    <!-- note field -->
                    <div class="space-y-1.5">
                        <label for="admin-note" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Administrator Note
                        </label>
                        <textarea 
                            id="admin-note" 
                            x-model="note"
                            class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:ring-0"
                            rows="5"
                            placeholder="Provide reason for rejection or details needed for request info..."
                        ></textarea>
                    </div>

                    @if($user->status === 'pending' || $user->status === 'info_requested')
                        <div class="space-y-2 pt-2">
                            <!-- Approve Form -->
                            <form method="POST" action="{{ route('admin.approvals.approve', $user) }}">
                                @csrf
                                <button 
                                    type="submit" 
                                    class="w-full rounded-2xl bg-emerald-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-400"
                                >
                                    Approve Registration
                                </button>
                            </form>

                            <!-- Reject Form -->
                            <form method="POST" action="{{ route('admin.approvals.reject', $user) }}">
                                @csrf
                                <input type="hidden" name="reason" :value="note">
                                <button 
                                    type="submit" 
                                    ::disabled="!note.trim()"
                                    class="w-full rounded-2xl bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/20 px-4 py-3 text-sm font-semibold text-rose-300 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    Reject Application
                                </button>
                            </form>

                            <!-- Request Info Form -->
                            <form method="POST" action="{{ route('admin.approvals.request-info', $user) }}">
                                @csrf
                                <input type="hidden" name="message" :value="note">
                                <button 
                                    type="submit" 
                                    ::disabled="!note.trim()"
                                    class="w-full rounded-2xl bg-amber-500/10 hover:bg-amber-500/20 border border-amber-500/20 px-4 py-3 text-sm font-semibold text-amber-300 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                >
                                    Request More Info
                                </button>
                            </form>
                        </div>

                        <p class="text-[11px] text-slate-500 text-center leading-relaxed">
                            Note: Rejecting or Requesting Info requires a note message. The note will be emailed directly to the user.
                        </p>
                    @else
                        <div class="rounded-2xl border border-white/5 bg-slate-950/80 p-4 text-center text-xs text-slate-400">
                            This application has already been processed and is no longer editable.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
@endsection
