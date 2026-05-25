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
    <div class="relative w-full max-w-[500px] z-10">
        
        <!-- Branding Logo & Header -->
        <div class="mb-6 text-center">
            <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-tr from-sky-500 to-indigo-600 shadow-lg shadow-sky-500/20 mb-4 ring-1 ring-white/15">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h2 class="text-3xl font-extrabold tracking-tight text-white">Change Password</h2>
            <p class="mt-2 text-sm text-slate-400">Welcome, {{ $user->name }}! For your security, please update your temporary password to continue setup.</p>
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

            <form method="POST" action="{{ route('setup.password') }}" class="space-y-5">
                @csrf

                @if($isAdminCreated)
                    <input type="hidden" name="current_password" value="admin-bypass">
                @else
                    <div class="space-y-1.5">
                        <label for="current_password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Current Password</label>
                        <input 
                            id="current_password" 
                            type="password" 
                            name="current_password" 
                            required 
                            class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:ring-0" 
                            placeholder="Enter current password"
                        >
                    </div>
                @endif

                <div 
                    class="space-y-1.5" 
                    x-data="{ 
                        password: '',
                        get strength() {
                            if (!this.password) return 0;
                            let score = 0;
                            if (this.password.length >= 8) score += 25;
                            if (/[A-Z]/.test(this.password)) score += 25;
                            if (/[a-z]/.test(this.password)) score += 25;
                            if (/[0-9]/.test(this.password)) score += 25;
                            return score;
                        },
                        get strengthColor() {
                            let score = this.strength;
                            if (score <= 50) return 'bg-rose-500 shadow-sm shadow-rose-500/30';
                            if (score <= 75) return 'bg-amber-500 shadow-sm shadow-amber-500/30';
                            return 'bg-emerald-500 shadow-sm shadow-emerald-500/30';
                        },
                        get strengthText() {
                            let score = this.strength;
                            if (score === 0) return 'No Password';
                            if (score <= 50) return 'Weak';
                            if (score <= 75) return 'Moderate';
                            return 'Strong & Compliant';
                        }
                    }"
                >
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">New Password</label>
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        x-model="password"
                        required 
                        class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:ring-0" 
                        placeholder="Min 8 chars, 1 uppercase, 1 number"
                    >

                    <!-- Strength Meter -->
                    <div class="mt-2.5 space-y-1.5">
                        <div class="flex items-center justify-between text-[10px] text-slate-500 font-bold uppercase tracking-wider">
                            <span>Password Strength</span>
                            <span :class="strength === 100 ? 'text-emerald-400' : 'text-slate-400'" x-text="strengthText"></span>
                        </div>
                        <div class="h-1.5 w-full bg-slate-950/70 rounded-full overflow-hidden border border-white/5">
                            <div class="h-full rounded-full transition-all duration-300" :class="strengthColor" :style="{ width: strength + '%' }"></div>
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">Confirm New Password</label>
                    <input 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        required 
                        class="w-full rounded-2xl border border-white/10 bg-slate-950/60 px-4 py-3 text-sm text-white placeholder-slate-500 focus:border-sky-400 focus:ring-0" 
                        placeholder="Confirm new password"
                    >
                </div>

                <button 
                    type="submit" 
                    class="w-full rounded-2xl bg-gradient-to-r from-sky-500 to-indigo-600 py-3 text-sm font-bold text-white transition hover:opacity-90 shadow-lg shadow-sky-500/15"
                >
                    Update Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
