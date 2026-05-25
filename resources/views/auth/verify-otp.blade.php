@extends('layouts.guest')

@section('content')
<div 
    x-data="{ 
        loading: false,
        countdown: 60,
        timer: null
    }"
    x-init="
        timer = setInterval(() => { 
            if (countdown > 0) countdown--; 
            else clearInterval(timer);
        }, 1000)
    "
    class="relative min-h-screen flex items-center justify-center overflow-hidden bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.15),_transparent_45%),linear-gradient(135deg,_#030712_0%,_#0b1329_50%,_#030712_100%)] px-4 py-12 sm:px-6 lg:px-8"
>
    <!-- Background subtle animations & visual elements -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute left-[-10%] top-[-10%] h-[500px] w-[500px] rounded-full bg-sky-500/10 blur-[120px] animate-pulse" style="animation-duration: 10s;"></div>
        <div class="absolute right-[-10%] bottom-[-10%] h-[500px] w-[500px] rounded-full bg-indigo-500/10 blur-[120px] animate-pulse" style="animation-duration: 15s;"></div>
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.015)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.015)_1px,transparent_1px)] bg-[size:48px_48px] opacity-40"></div>
    </div>

    <!-- Center Card Container -->
    <div class="relative w-full max-w-[460px] z-10 transition-all duration-300">
        
        <!-- Branding Logo & Header -->
        <div class="mb-6 text-center">
            <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-tr from-sky-500 to-indigo-600 shadow-lg shadow-sky-500/20 mb-4 ring-1 ring-white/15">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            
            <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Verify Your Account
            </h1>
            <p class="mt-2 text-sm text-slate-400">
                Enter the 6-digit code sent to <span class="font-medium text-sky-400">{{ $email }}</span>
            </p>
        </div>

        <!-- Glassmorphism Card -->
        <div class="overflow-hidden rounded-3xl border border-white/[0.08] bg-slate-950/40 p-8 shadow-[0_32px_64px_-16px_rgba(0,0,0,0.6)] backdrop-blur-xl">
            
            <!-- Session Status/Notification -->
            @if (session('status'))
                <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-3 text-xs text-emerald-400 mb-6">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Verification Form -->
            <form 
                method="POST" 
                action="{{ route('verification.otp.verify') }}" 
                @submit="loading = true"
                class="space-y-6"
            >
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">

                <!-- OTP inputs container -->
                <div 
                    class="flex justify-between items-center gap-2" 
                    x-data="{
                        digits: Array(6).fill(''),
                        handleInput(e, index) {
                            const val = e.target.value;
                            this.digits[index] = val.slice(-1);
                            if (val && index < 5) {
                                this.$refs['input' + (index + 1)].focus();
                            }
                        },
                        handleKeydown(e, index) {
                            if (e.key === 'Backspace' && !this.digits[index] && index > 0) {
                                this.digits[index - 1] = '';
                                this.$refs['input' + (index - 1)].focus();
                            }
                        }
                    }"
                >
                    <template x-for="(digit, index) in 6" :key="index">
                        <input
                            type="text"
                            maxlength="1"
                            pattern="[0-9]"
                            inputmode="numeric"
                            class="w-12 h-12 text-center text-xl font-bold bg-slate-950/80 border border-white/[0.08] text-white rounded-xl focus:border-sky-400/50 focus:ring-4 focus:ring-sky-500/10 outline-none transition duration-150"
                            x-model="digits[index]"
                            :x-ref="'input' + index"
                            @input="handleInput($event, index)"
                            @keydown="handleKeydown($event, index)"
                            required
                        >
                    </template>
                    <!-- hidden input containing the joined OTP -->
                    <input type="hidden" name="otp" :value="digits.join('')">
                </div>

                @error('otp')
                    <p class="text-xs text-rose-400 text-center">{{ $message }}</p>
                @enderror

                <!-- Submit Button -->
                <button 
                    type="submit"
                    :disabled="loading"
                    class="w-full overflow-hidden rounded-xl bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-sky-500/10 transition duration-200 hover:-translate-y-0.5 active:translate-y-0 focus:outline-none focus:ring-2 focus:ring-sky-500/20 disabled:opacity-75 disabled:cursor-not-allowed"
                >
                    <span x-show="loading" class="flex items-center justify-center gap-2" style="display: none;">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Verifying...
                    </span>
                    <span x-show="!loading">
                        Verify Code
                    </span>
                </button>
            </form>

            <!-- Resend Section -->
            <div class="mt-6 text-center border-t border-white/[0.06] pt-4">
                <form method="POST" action="{{ route('verification.otp.resend') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">

                    <div x-show="countdown > 0" class="text-xs text-slate-400">
                        Resend code in <span class="font-semibold text-slate-200" x-text="countdown"></span> seconds
                    </div>

                    <button 
                        type="submit" 
                        x-show="countdown === 0" 
                        class="text-xs font-medium text-sky-400 hover:text-sky-300 transition duration-150"
                        style="display: none;"
                    >
                        Resend Verification Code
                    </button>
                </form>
                @error('resend')
                    <p class="text-xs text-rose-400 mt-2">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <p class="mt-6 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Uplift Learning Inc. All rights reserved.
        </p>
    </div>
</div>
@endsection
