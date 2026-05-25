@extends('layouts.guest')

@section('content')
<div 
    class="relative min-h-screen flex items-center justify-center overflow-hidden bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.15),_transparent_45%),linear-gradient(135deg,_#030712_0%,_#0b1329_50%,_#030712_100%)] px-4 py-12 sm:px-6 lg:px-8"
>
    <!-- Background subtle animations & visual elements -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute left-[-10%] top-[-10%] h-[500px] w-[500px] rounded-full bg-sky-500/10 blur-[120px] animate-pulse" style="animation-duration: 10s;"></div>
        <div class="absolute right-[-10%] bottom-[-10%] h-[500px] w-[500px] rounded-full bg-indigo-500/10 blur-[120px] animate-pulse" style="animation-duration: 15s;"></div>
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.015)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.015)_1px,transparent_1px)] bg-[size:48px_48px] opacity-40"></div>
    </div>

    <!-- Center Card Container -->
    <div class="relative w-full max-w-[500px] z-10 transition-all duration-300">
        
        <!-- Branding Logo & Header -->
        <div class="mb-6 text-center">
            <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-tr from-sky-500 to-indigo-600 shadow-lg shadow-sky-500/20 mb-4 ring-1 ring-white/15">
                <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            
            <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                Application Submitted
            </h1>
            <p class="mt-2 text-sm text-slate-400">
                Thank you for completing the registration process.
            </p>
        </div>

        <!-- Glassmorphism Card -->
        <div class="overflow-hidden rounded-3xl border border-white/[0.08] bg-slate-950/40 p-8 shadow-[0_32px_64px_-16px_rgba(0,0,0,0.6)] backdrop-blur-xl text-center space-y-6">
            
            <div class="flex justify-center">
                <div class="animate-bounce inline-flex h-14 w-14 items-center justify-center rounded-full bg-sky-500/10 text-sky-400 border border-sky-500/20">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>

            <div class="space-y-2">
                <h2 class="text-lg font-semibold text-white">Your application is under review</h2>
                <p class="text-sm text-slate-400 leading-relaxed">
                    An administrator is currently reviewing your registration details. You will receive a confirmation email once your account has been approved and activated.
                </p>
            </div>

            <!-- Institution & Support Meta Info -->
            <div class="rounded-2xl border border-white/[0.06] bg-slate-950/60 p-5 text-left space-y-3">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    Institutional Contact Info
                </div>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center gap-2.5 text-slate-300">
                        <svg class="h-4.5 w-4.5 text-sky-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span class="font-medium">Uplift Partner School Administration</span>
                    </div>
                    <div class="flex items-center gap-2.5 text-slate-300">
                        <svg class="h-4.5 w-4.5 text-sky-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <a href="mailto:support@upliftedu.org" class="hover:text-sky-400 transition">support@upliftedu.org</a>
                    </div>
                    <div class="flex items-center gap-2.5 text-slate-300">
                        <svg class="h-4.5 w-4.5 text-sky-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>+1 (800) 555-0199</span>
                    </div>
                </div>
            </div>

            <!-- Home Redirect CTA -->
            <div>
                <a 
                    href="/" 
                    class="inline-flex w-full items-center justify-center rounded-xl bg-white/[0.08] hover:bg-white/[0.12] border border-white/[0.08] px-4 py-3 text-sm font-semibold text-white transition duration-200"
                >
                    Return to Portal Home
                </a>
            </div>

        </div>

        <p class="mt-6 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Uplift Learning Inc. All rights reserved.
        </p>
    </div>
</div>
@endsection
