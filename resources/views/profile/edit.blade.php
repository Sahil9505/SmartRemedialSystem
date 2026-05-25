@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', 'Account Settings')

@section('content')
<div class="min-h-screen px-4 py-10 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-6xl">
        @php
            $attendanceSummary = $attendanceSummary ?? [];
        @endphp

        <!-- Header -->
        <div class="mb-8 rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur-xl sm:p-8">
            <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/20 bg-sky-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-sky-200">
                Profile management
            </div>
            <h1 class="mt-5 text-4xl font-black tracking-tight text-white">Account settings</h1>
            <p class="mt-3 max-w-2xl text-base leading-7 text-slate-300">Manage your profile, security, and preferences from a polished workspace built for daily use.</p>
        </div>

        <!-- Profile Grid -->
        <div class="grid gap-6 lg:grid-cols-[0.92fr_1.08fr]">
            <!-- Sidebar -->
            <div class="lg:sticky lg:top-24 lg:self-start">
                <!-- Profile Card -->
                <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-slate-950/10 backdrop-blur-xl">
                    <div class="mb-6 text-center">
                        @if($user->avatar_path)
                            <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}" class="mx-auto mb-4 h-28 w-28 rounded-[2rem] object-cover ring-4 ring-sky-400/20 shadow-2xl shadow-sky-500/10">
                        @else
                            <div class="mx-auto mb-4 flex h-28 w-28 items-center justify-center rounded-[2rem] bg-gradient-to-br from-sky-500 via-cyan-500 to-blue-600 text-4xl font-black text-white shadow-2xl shadow-sky-500/20 ring-4 ring-sky-400/20">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        
                        <h3 class="text-2xl font-bold text-white">{{ $user->name }}</h3>
                        <p class="mt-1 text-sm text-slate-400">{{ $user->email }}</p>
                        
                        <!-- Role Badge -->
                        <div class="mt-4 flex justify-center">
                            @if($user->isAdmin())
                                <span class="inline-flex items-center rounded-full border border-rose-500/20 bg-rose-500/10 px-4 py-2 text-xs font-semibold text-rose-300">
                                    <svg class="mr-1.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.5 1.5H3a1.5 1.5 0 00-1.5 1.5v12a1.5 1.5 0 001.5 1.5h14a1.5 1.5 0 001.5-1.5V11"></path></svg>
                                    Administrator
                                </span>
                            @elseif($user->isTeacher())
                                <span class="inline-flex items-center rounded-full border border-sky-500/20 bg-sky-500/10 px-4 py-2 text-xs font-semibold text-sky-300">
                                    <svg class="mr-1.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.5 1.5H3a1.5 1.5 0 00-1.5 1.5v12a1.5 1.5 0 001.5 1.5h14a1.5 1.5 0 001.5-1.5V11"></path></svg>
                                    Teacher
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full border border-emerald-500/20 bg-emerald-500/10 px-4 py-2 text-xs font-semibold text-emerald-300">
                                    <svg class="mr-1.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.5 1.5H3a1.5 1.5 0 00-1.5 1.5v12a1.5 1.5 0 001.5 1.5h14a1.5 1.5 0 001.5-1.5V11"></path></svg>
                                    Student
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-4 border-t border-white/10 pt-6">
                        <!-- Status -->
                        <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">Status</p>
                            <div class="mt-2 flex items-center">
                                <span class="inline-flex h-3 w-3 rounded-full {{ $user->status === 'active' ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                <span class="ml-2 text-sm text-slate-300 capitalize">{{ $user->status }}</span>
                            </div>
                        </div>

                        <!-- Member Since -->
                        <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-4">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">Member since</p>
                            <p class="mt-2 text-sm text-slate-300">{{ $user->created_at->format('M d, Y') }}</p>
                        </div>

                        @if (! empty($attendanceSummary))
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">Overall attendance</p>
                                <p class="mt-2 text-sm font-semibold text-white">{{ number_format($attendanceSummary['overallAttendance'] ?? 0, 1) }}%</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $attendanceSummary['attendanceStatus'] ?? 'Calculating' }}</p>
                            </div>
                        @endif

                        <!-- Last Login -->
                        @if($user->last_login_at)
                            <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">Last login</p>
                                <p class="mt-2 text-sm text-slate-300">{{ $user->last_login_at->diffForHumans() }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Logout Button -->
                    @php
                        $logoutRoute = 'logout';
                        if (Auth::guard('admin')->check()) {
                            $logoutRoute = 'admin.logout';
                        } elseif (Auth::guard('teacher')->check()) {
                            $logoutRoute = 'teacher.logout';
                        } elseif (Auth::guard('student')->check()) {
                            $logoutRoute = 'student.logout';
                        }
                    @endphp
                    <form method="POST" action="{{ route($logoutRoute) }}" class="mt-6">
                        @csrf
                        <button type="submit" class="flex w-full items-center justify-center rounded-2xl bg-gradient-to-r from-red-500 to-rose-600 px-4 py-3 font-semibold text-white shadow-lg shadow-red-500/20 transition duration-200 hover:-translate-y-0.5">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- Main Content -->
            <div class="space-y-6">
                <!-- Success Message -->
                @if(session('status') === 'profile-updated')
                    <div class="rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-4">
                        <p class="text-emerald-400 text-sm font-semibold">✓ Profile updated successfully</p>
                    </div>
                @endif

                <!-- Update Profile Information -->
                <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-slate-950/10 backdrop-blur-xl">
                    <div class="mb-5">
                        <h2 class="text-2xl font-bold text-white">Profile Information</h2>
                        <p class="mt-1 text-sm text-slate-400">Update your identity, contact details, and avatar</p>
                    </div>
                    
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <!-- Avatar Upload -->
                        <div class="rounded-2xl border border-white/10 bg-slate-950/30 p-4">
                            <label class="block text-sm font-semibold text-slate-300 mb-3">Profile Photo</label>
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                @if($user->avatar_path)
                                    <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}" class="h-20 w-20 rounded-2xl object-cover ring-4 ring-sky-400/20">
                                @else
                                    <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-sky-500 via-cyan-500 to-blue-600 text-xl font-black text-white shadow-lg shadow-sky-500/20">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                                
                                <div class="flex-1">
                                    <input type="file" name="avatar" accept="image/*" class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-300 file:mr-4 file:rounded-xl file:border-0 file:bg-sky-500 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:border-sky-400/30">
                                    <p class="mt-2 text-xs text-slate-400">JPG, PNG, GIF up to 2MB.</p>
                                </div>
                            </div>
                            @error('avatar')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-300 mb-2">Full Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10 @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-300 mb-2">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10 @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-slate-300 mb-2">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+1 (555) 000-0000" class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10 @error('phone') border-red-500 @enderror">
                            @error('phone')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div>
                            <label for="address" class="block text-sm font-semibold text-slate-300 mb-2">Address</label>
                            <textarea id="address" name="address" rows="3" class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10 @error('address') border-red-500 @enderror" placeholder="Street address, city, state">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Bio -->
                        <div>
                            <label for="bio" class="block text-sm font-semibold text-slate-300 mb-2">Bio</label>
                            <textarea id="bio" name="bio" rows="4" class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10 @error('bio') border-red-500 @enderror" placeholder="Tell us about yourself...">{{ old('bio', $user->bio) }}</textarea>
                            @error('bio')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Save Button -->
                        <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-sky-500 via-cyan-500 to-blue-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-sky-500/20 transition duration-200 hover:-translate-y-0.5">
                            Save Changes
                        </button>
                    </form>
                </div>

                <!-- Update Password -->
                <div class="rounded-[1.75rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-slate-950/10 backdrop-blur-xl">
                    <div class="mb-5">
                        <h2 class="text-2xl font-bold text-white">Change Password</h2>
                        <p class="mt-1 text-sm text-slate-400">Keep your account secure with a strong password</p>
                    </div>
                    
                    <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Current Password -->
                        <div>
                            <label for="current_password" class="block text-sm font-semibold text-slate-300 mb-2">Current Password</label>
                            <input type="password" id="current_password" name="current_password" class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10 @error('current_password') border-red-500 @enderror">
                            @error('current_password')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-300 mb-2">New Password</label>
                            <input type="password" id="password" name="password" class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10 @error('password') border-red-500 @enderror">
                            @error('password')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-slate-300 mb-2">Confirm Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-white outline-none transition duration-200 focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10 @error('password_confirmation') border-red-500 @enderror">
                            @error('password_confirmation')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Update Button -->
                        <button type="submit" class="w-full rounded-2xl border border-white/10 bg-white/5 px-6 py-3.5 font-semibold text-white transition duration-200 hover:border-sky-400/20 hover:bg-white/10">
                            Update Password
                        </button>
                    </form>
                </div>

                <!-- Danger Zone -->
                <div class="rounded-[1.75rem] border border-red-500/20 bg-red-500/10 p-6 shadow-xl shadow-slate-950/10 backdrop-blur-xl">
                    <h2 class="text-lg font-semibold text-red-400 mb-4">Danger Zone</h2>
                    <p class="text-gray-400 mb-4">Once you delete your account, there is no going back. Please be certain.</p>
                    
                    <form action="{{ route('profile.destroy') }}" method="POST" class="space-y-4" onsubmit="return confirm('Are you absolutely sure? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')

                        <input type="password" name="password" placeholder="Enter your password to confirm" class="w-full rounded-2xl border border-red-500/20 bg-slate-950/40 px-4 py-3 text-white outline-none transition duration-200 focus:border-red-400 focus:ring-4 focus:ring-red-500/10">
                        
                        <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-red-500 to-rose-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-red-500/20 transition duration-200 hover:-translate-y-0.5">
                            Delete Account
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
