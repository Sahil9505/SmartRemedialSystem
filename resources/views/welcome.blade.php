<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Uplift - AI-powered educational platform designed to identify learning gaps and support slow learners early.">
    <title>Uplift - Identify Gaps, Support Students</title>

    <!-- Google Fonts: Poppins for modern typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 font-sans selection:bg-sky-500 selection:text-white antialiased overflow-x-hidden" x-data="{ showRegisterModal: false, modalRole: 'student', mobileMenuOpen: false }">

    <!-- Sticky Glass Navbar -->
    <nav class="sticky top-0 z-50 w-full border-b border-slate-900 bg-slate-950/75 backdrop-blur-md transition-all duration-300">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center gap-2">
                    <svg class="h-8 w-8 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                        <path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"></path>
                    </svg>
                    <span class="text-xl font-bold tracking-tight bg-gradient-to-r from-sky-400 via-indigo-400 to-indigo-500 bg-clip-text text-transparent">Uplift</span>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="#features" class="text-sm font-medium text-slate-400 hover:text-white transition duration-200">Features</a>
                    <a href="#how-it-works" class="text-sm font-medium text-slate-400 hover:text-white transition duration-200">How It Works</a>
                    <a href="#ai-learning" class="text-sm font-medium text-slate-400 hover:text-white transition duration-200">AI Learning</a>
                    <a href="#contact" class="text-sm font-medium text-slate-400 hover:text-white transition duration-200">Contact</a>
                </div>

                <!-- Action Buttons (Desktop) -->
                <div class="hidden md:flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="rounded-lg border border-slate-800 bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:border-slate-700 hover:bg-slate-800/80 transition duration-200">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg border border-slate-800 px-4 py-2 text-sm font-medium text-slate-300 hover:border-slate-700 hover:text-white transition duration-200">
                            Log in
                        </a>
                        <button @click="showRegisterModal = true; modalRole = 'student'" class="rounded-lg bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-lg hover:from-sky-400 hover:to-indigo-500 transition duration-200 transform hover:scale-105 active:scale-95">
                            Register
                        </button>
                    @endauth
                </div>

                <!-- Hamburger Button (Mobile) -->
                <div class="flex md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="inline-flex items-center justify-center rounded-lg p-2 text-slate-400 hover:bg-slate-900 hover:text-white focus:outline-none" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <!-- Icon when menu is closed -->
                        <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <!-- Icon when menu is open -->
                        <svg x-show="mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4" class="md:hidden border-b border-slate-900 bg-slate-950 px-4 py-3" style="display: none;">
            <div class="space-y-1 pb-3 pt-2">
                <a href="#features" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-400 hover:bg-slate-900 hover:text-white transition duration-200">Features</a>
                <a href="#how-it-works" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-400 hover:bg-slate-900 hover:text-white transition duration-200">How It Works</a>
                <a href="#ai-learning" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-400 hover:bg-slate-900 hover:text-white transition duration-200">AI Learning</a>
                <a href="#contact" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-400 hover:bg-slate-900 hover:text-white transition duration-200">Contact</a>
            </div>
            <div class="border-t border-slate-900 pb-3 pt-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="block w-full text-center rounded-lg bg-slate-900 px-4 py-2.5 text-base font-semibold text-white hover:bg-slate-800 transition duration-200">
                        Go to Dashboard
                    </a>
                @else
                    <div class="flex flex-col gap-2 px-2">
                        <a href="{{ route('login') }}" class="block w-full text-center rounded-lg border border-slate-800 px-4 py-2 text-base font-medium text-slate-300 hover:border-slate-700 hover:text-white transition duration-200">
                            Log in
                        </a>
                        <button @click="showRegisterModal = true; modalRole = 'student'; mobileMenuOpen = false" class="block w-full text-center rounded-lg bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-2 text-base font-medium text-white shadow-lg hover:from-sky-400 hover:to-indigo-500 transition duration-200">
                            Register
                        </button>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative overflow-hidden pt-20 pb-24 md:pt-32 md:pb-40">
        <!-- Subtle Grid Pattern Background -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#0f172a_1px,transparent_1px),linear-gradient(to_bottom,#0f172a_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)]"></div>

        <!-- Ambient Color Radial Glowing Orbs -->
        <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] rounded-full bg-indigo-900/20 blur-[120px] pointer-events-none"></div>
        <div class="absolute top-[20%] right-[-10%] w-[50%] h-[50%] rounded-full bg-sky-900/15 blur-[120px] pointer-events-none"></div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <!-- Badge -->
            <div class="inline-flex items-center gap-1.5 rounded-full border border-sky-500/30 bg-sky-950/40 px-3 py-1.5 text-xs sm:text-sm text-sky-400 backdrop-blur-sm mb-8 animate-pulse">
                <span class="flex h-2 w-2 rounded-full bg-sky-500"></span>
                Re-defining Educational Equity with AI
            </div>

            <!-- Headline -->
            <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl md:text-6xl max-w-4xl mx-auto leading-tight">
                Identify Every Slow Learner.<br>
                <span class="bg-gradient-to-r from-sky-400 via-indigo-400 to-indigo-500 bg-clip-text text-transparent">Support Every Student.</span>
            </h1>

            <!-- Subheading -->
            <p class="mx-auto mt-6 max-w-2xl text-lg sm:text-xl text-slate-400 leading-relaxed">
                An AI-powered platform that detects learning gaps early and delivers automated, highly personalized remedial support to ensure no student falls behind.
            </p>

            <!-- CTAs -->
            <div class="mt-10 flex flex-col sm:flex-row justify-center items-center gap-4">
                <button @click="showRegisterModal = true; modalRole = 'student'" class="w-full sm:w-auto inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-sky-500 to-indigo-600 px-8 py-4 text-base font-semibold text-white shadow-xl hover:from-sky-400 hover:to-indigo-500 focus:outline-none transition duration-350 transform hover:-translate-y-0.5">
                    Register as Student
                </button>
                <button @click="showRegisterModal = true; modalRole = 'teacher'" class="w-full sm:w-auto inline-flex items-center justify-center rounded-xl border border-slate-800 bg-slate-900/80 px-8 py-4 text-base font-semibold text-slate-200 shadow-sm backdrop-blur hover:border-slate-700 hover:bg-slate-800 hover:text-white transition duration-350 transform hover:-translate-y-0.5">
                    Register as Teacher
                </button>
            </div>

            <!-- Subtle Link -->
            <div class="mt-6">
                <a href="#contact" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-sky-400 transition duration-200 group">
                    Administrators contact us
                    <svg class="ml-1 h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <!-- Stats Bar -->
    <section class="bg-slate-950/80 border-y border-slate-900 py-12 backdrop-blur-sm">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-3 text-center">
                <div class="p-6">
                    <p class="text-4xl font-extrabold text-sky-400 md:text-5xl">500+</p>
                    <p class="mt-2 text-sm font-semibold uppercase tracking-wider text-slate-400">Students Supported</p>
                </div>
                <div class="p-6 border-y sm:border-y-0 sm:border-x border-slate-900">
                    <p class="text-4xl font-extrabold text-indigo-400 md:text-5xl">94%</p>
                    <p class="mt-2 text-sm font-semibold uppercase tracking-wider text-slate-400">Improvement Rate</p>
                </div>
                <div class="p-6">
                    <p class="text-4xl font-extrabold text-purple-400 md:text-5xl">3x</p>
                    <p class="mt-2 text-sm font-semibold uppercase tracking-wider text-slate-400">Faster Detection</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Feature Cards Section -->
    <section id="features" class="py-24 md:py-32 relative">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 md:mb-24">
                <h2 class="text-base font-semibold uppercase tracking-wider text-sky-400">Features</h2>
                <p class="mt-2 text-3xl font-bold tracking-tight text-white sm:text-4xl">Designed for Pedagogical Excellence</p>
                <p class="mt-4 text-lg text-slate-400">A unified environment giving educators and students the specialized instruments to analyze learning styles and close performance gaps.</p>
            </div>

            <!-- Grid (2 rows of 3 on desktop) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1: AI Detection -->
                <div class="group relative rounded-2xl border border-slate-900 bg-slate-900/40 p-8 hover:border-slate-800 hover:bg-slate-900/60 transition duration-300">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-sky-500/10 text-sky-400 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">AI Detection</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Early detection of learning gaps using predictive machine learning algorithms and school records.
                    </p>
                </div>

                <!-- Card 2: Adaptive Quiz Engine -->
                <div class="group relative rounded-2xl border border-slate-900 bg-slate-900/40 p-8 hover:border-slate-800 hover:bg-slate-900/60 transition duration-300">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-500/10 text-indigo-400 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Adaptive Quiz Engine</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Tailored quizzes that adjust question difficulty dynamically to pinpoint specific conceptual hurdles.
                    </p>
                </div>

                <!-- Card 3: Remedial Study Plans -->
                <div class="group relative rounded-2xl border border-slate-900 bg-slate-900/40 p-8 hover:border-slate-800 hover:bg-slate-900/60 transition duration-300">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-500/10 text-purple-400 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Remedial Study Plans</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Automated, personalized study itineraries and targeted resources compiled specifically for student growth.
                    </p>
                </div>

                <!-- Card 4: Performance Analytics -->
                <div class="group relative rounded-2xl border border-slate-900 bg-slate-900/40 p-8 hover:border-slate-800 hover:bg-slate-900/60 transition duration-300">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-400 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Performance Analytics</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Deep visual insights into student performance metrics, class distributions, and test analytics.
                    </p>
                </div>

                <!-- Card 5: Guardian Alerts -->
                <div class="group relative rounded-2xl border border-slate-900 bg-slate-900/40 p-8 hover:border-slate-800 hover:bg-slate-900/60 transition duration-300">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-500/10 text-rose-400 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Guardian Alerts</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Instant notification systems that share student progress reports and learning support steps with parents.
                    </p>
                </div>

                <!-- Card 6: Teacher Dashboard -->
                <div class="group relative rounded-2xl border border-slate-900 bg-slate-900/40 p-8 hover:border-slate-800 hover:bg-slate-900/60 transition duration-300">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-500/10 text-amber-400 mb-6 group-hover:scale-110 transition-transform">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-white mb-2">Teacher Dashboard</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        A consolidated administrative center for tracking student submissions, attendance, and assigning tasks.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-24 md:py-32 bg-slate-950 border-t border-slate-900 relative">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <h2 class="text-base font-semibold uppercase tracking-wider text-indigo-400">Workflow</h2>
                <p class="mt-2 text-3xl font-bold tracking-tight text-white sm:text-4xl">Systematic Academic Support</p>
                <p class="mt-4 text-lg text-slate-400">See how easily Uplift interfaces with classroom processes to analyze scores and deploy custom help paths.</p>
            </div>

            <!-- Steps Container -->
            <div class="relative">
                <!-- Connecting Line (Desktop Only) -->
                <div class="hidden lg:block absolute top-1/2 left-16 right-16 h-0.5 bg-gradient-to-r from-sky-500/80 via-indigo-500/80 to-purple-500/80 -translate-y-12 -z-10"></div>

                <div class="grid grid-cols-1 gap-12 lg:grid-cols-4 lg:gap-8 text-center">
                    <!-- Step 1 -->
                    <div class="flex flex-col items-center group">
                        <div class="relative flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-900 border border-slate-800 text-sky-400 font-bold text-xl shadow-lg group-hover:border-sky-500/50 transition duration-300">
                            1
                            <div class="absolute -inset-1 rounded-2xl bg-sky-500/10 blur opacity-0 group-hover:opacity-100 transition duration-300"></div>
                        </div>
                        <h3 class="mt-6 text-lg font-bold text-white">Register</h3>
                        <p class="mt-2 text-sm text-slate-400 px-4 leading-relaxed">
                            Students and teachers are onboarded through security-controlled institutional channels.
                        </p>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex flex-col items-center group">
                        <div class="relative flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-900 border border-slate-800 text-indigo-400 font-bold text-xl shadow-lg group-hover:border-indigo-500/50 transition duration-300">
                            2
                            <div class="absolute -inset-1 rounded-2xl bg-indigo-500/10 blur opacity-0 group-hover:opacity-100 transition duration-300"></div>
                        </div>
                        <h3 class="mt-6 text-lg font-bold text-white">Admin Approves</h3>
                        <p class="mt-2 text-sm text-slate-400 px-4 leading-relaxed">
                            School administrators verify credentials, assign class subjects, and configure parameters.
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex flex-col items-center group">
                        <div class="relative flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-900 border border-slate-800 text-purple-400 font-bold text-xl shadow-lg group-hover:border-purple-500/50 transition duration-300">
                            3
                            <div class="absolute -inset-1 rounded-2xl bg-purple-500/10 blur opacity-0 group-hover:opacity-100 transition duration-300"></div>
                        </div>
                        <h3 class="mt-6 text-lg font-bold text-white">AI Analyses</h3>
                        <p class="mt-2 text-sm text-slate-400 px-4 leading-relaxed">
                            Uplift analyzes grade trends and student submissions, mapping precise concept deficiencies.
                        </p>
                    </div>

                    <!-- Step 4 -->
                    <div class="flex flex-col items-center group">
                        <div class="relative flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-900 border border-slate-800 text-pink-400 font-bold text-xl shadow-lg group-hover:border-pink-500/50 transition duration-300">
                            4
                            <div class="absolute -inset-1 rounded-2xl bg-pink-500/10 blur opacity-0 group-hover:opacity-100 transition duration-300"></div>
                        </div>
                        <h3 class="mt-6 text-lg font-bold text-white">Personalised Support</h3>
                        <p class="mt-2 text-sm text-slate-400 px-4 leading-relaxed">
                            Adaptive quiz recommendations and focused remedial study materials are custom-served.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- AI Learning Section -->
    <section id="ai-learning" class="py-24 md:py-32 relative overflow-hidden bg-slate-950 border-t border-slate-900">
        <!-- Radial Glow -->
        <div class="absolute top-[40%] left-[80%] w-[40%] h-[40%] rounded-full bg-indigo-900/10 blur-[100px] pointer-events-none"></div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
                <!-- Text Area (5 columns) -->
                <div class="lg:col-span-5">
                    <h2 class="text-base font-semibold uppercase tracking-wider text-sky-400">AI Learning Engine</h2>
                    <h3 class="mt-2 text-3xl font-bold tracking-tight text-white sm:text-4xl">Adaptive Student Profiling</h3>
                    <p class="mt-6 text-base text-slate-400 leading-relaxed">
                        Uplift doesn't just display grades—it interprets the micro-patterns behind student performance. By breaking down subjects into foundational concepts (such as algebraic formulas or reading comprehension subskills), our AI isolates exactly where a student's confusion originates.
                    </p>
                    <p class="mt-4 text-base text-slate-400 leading-relaxed">
                        Once identified, the system acts as a persistent personal tutor, serving custom learning cards, generating diagnostic adaptive quizzes, and tracking improvement rates.
                    </p>
                    <div class="mt-8 flex gap-4">
                        <div class="flex items-center gap-2 text-sm text-slate-300">
                            <svg class="h-5 w-5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            Dynamic Question Paths
                        </div>
                        <div class="flex items-center gap-2 text-sm text-slate-300">
                            <svg class="h-5 w-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                            Progress Validation
                        </div>
                    </div>
                </div>

                <!-- Visual Interface Showcase (7 columns) -->
                <div class="lg:col-span-7">
                    <div class="relative rounded-2xl border border-slate-800 bg-slate-900/30 p-6 md:p-8 backdrop-blur shadow-2xl">
                        <!-- Window Chrome controls -->
                        <div class="flex items-center gap-1.5 border-b border-slate-800/80 pb-4 mb-6">
                            <span class="h-3 w-3 rounded-full bg-rose-500/70"></span>
                            <span class="h-3 w-3 rounded-full bg-amber-500/70"></span>
                            <span class="h-3 w-3 rounded-full bg-emerald-500/70"></span>
                            <span class="ml-4 text-xs font-mono text-slate-500">uplift-ai-core.sh</span>
                        </div>

                        <!-- Mock Student Panel -->
                        <div class="space-y-6">
                            <!-- Student Profile Card -->
                            <div class="flex items-center justify-between rounded-xl bg-slate-900/80 border border-slate-800/60 p-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-full bg-gradient-to-tr from-sky-400 to-indigo-500 flex items-center justify-center font-bold text-white text-sm">
                                        SJ
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-semibold text-white">Sarah Jenkins</h4>
                                        <p class="text-xs text-slate-400">Class 10-A • Mathematics</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center rounded-full bg-indigo-950 px-2.5 py-0.5 text-xs font-medium text-indigo-300">
                                        Overall: 72%
                                    </span>
                                </div>
                            </div>

                            <!-- Identified Learning Gaps -->
                            <div>
                                <h5 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Isolated Learning Gaps</h5>
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between rounded-lg bg-slate-950 p-3 border border-slate-900">
                                        <span class="text-xs font-medium text-slate-300">Quadratic Factoring</span>
                                        <span class="inline-flex items-center rounded-full bg-rose-950 px-2 py-0.5 text-[10px] font-medium text-rose-400 border border-rose-900/50">
                                            High Priority
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-lg bg-slate-950 p-3 border border-slate-900">
                                        <span class="text-xs font-medium text-slate-300">Polynomial Long Division</span>
                                        <span class="inline-flex items-center rounded-full bg-amber-950 px-2 py-0.5 text-[10px] font-medium text-amber-400 border border-amber-900/50">
                                            Moderate Priority
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- AI Remedial Recommendation Card -->
                            <div class="rounded-xl border border-sky-500/20 bg-sky-950/20 p-5 relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-24 h-24 bg-sky-500/5 rounded-full blur-xl"></div>
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-sky-400">AI Suggested Plan</span>
                                        <h5 class="text-sm font-semibold text-white mt-0.5">Remedial Action: Factoring Patterns</h5>
                                    </div>
                                    <span class="text-xs text-sky-300 bg-sky-950/80 px-2 py-1 rounded border border-sky-500/20 font-medium">
                                        Vetted Resources
                                    </span>
                                </div>
                                <p class="text-xs text-slate-300 mb-4 leading-relaxed">
                                    Focus on splitting the middle term. Adaptive Quiz 3 is ready with step-by-step visual breakdowns for mistakes.
                                </p>
                                <div class="flex items-center justify-between gap-4 pt-2 border-t border-slate-800/40">
                                    <div class="w-full bg-slate-800 h-2 rounded-full overflow-hidden">
                                        <div class="bg-gradient-to-r from-sky-400 to-indigo-500 h-full rounded-full" style="width: 60%"></div>
                                    </div>
                                    <button class="shrink-0 rounded-lg bg-sky-500 px-3.5 py-1.5 text-xs font-semibold text-slate-950 hover:bg-sky-400 transition">
                                        Solve Quiz
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact / Institution Setup Section -->
    <section id="contact" class="py-24 md:py-32 relative bg-slate-950 border-t border-slate-900">
        <!-- Background radial grid details -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_500px_at_50%_400px,#0d1527,transparent)]"></div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="mx-auto max-w-3xl text-center mb-16">
                <h2 class="text-base font-semibold uppercase tracking-wider text-sky-400">Get Uplift</h2>
                <p class="mt-2 text-3xl font-bold tracking-tight text-white sm:text-4xl">Bring Uplift to Your Institution</p>
                <p class="mt-4 text-lg text-slate-400">Request a live demonstration, speak with our educational team, or get credentials provisioned for your school.</p>
            </div>

            <!-- Contact Form -->
            <div class="mx-auto max-w-xl rounded-2xl border border-slate-800 bg-slate-900/20 p-8 md:p-10 backdrop-blur-sm">
                <form action="#" method="POST" class="space-y-6" @submit.prevent="alert('Inquiry sent successfully! Our administrative team will reach out within 24 hours.')">
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-300">Full Name</label>
                        <input type="text" id="name" name="name" required class="mt-2 block w-full rounded-lg border border-slate-800 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500 text-sm">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-300">Work Email Address</label>
                        <input type="email" id="email" name="email" required class="mt-2 block w-full rounded-lg border border-slate-800 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500 text-sm">
                    </div>

                    <div>
                        <label for="institution" class="block text-sm font-medium text-slate-300">School or Institution Name</label>
                        <input type="text" id="institution" name="institution" required class="mt-2 block w-full rounded-lg border border-slate-800 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500 text-sm">
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-medium text-slate-300">Message / Request Details</label>
                        <textarea id="message" name="message" rows="4" required class="mt-2 block w-full rounded-lg border border-slate-800 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 focus:border-sky-500 focus:outline-none focus:ring-1 focus:ring-sky-500 text-sm" placeholder="Tell us about your student population and specific goals..."></textarea>
                    </div>

                    <div>
                        <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-sky-500 to-indigo-600 px-5 py-4 text-center text-sm font-semibold text-white shadow-lg hover:from-sky-400 hover:to-indigo-500 focus:outline-none transition duration-200">
                            Submit Institutional Inquiry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 border-t border-slate-900 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-8 border-b border-slate-900 pb-12 mb-12">
                <div class="flex items-center gap-2">
                    <svg class="h-8 w-8 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M22 10v6M2 10l10-5 10 5-10 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5" />
                    </svg>
                    <span class="text-xl font-bold tracking-tight text-white">Uplift</span>
                </div>
                <p class="text-sm text-slate-500 text-center md:text-right">
                    Empowering every learner through precision diagnostic profiling.
                </p>
            </div>
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 text-sm text-slate-500">
                <p>&copy; 2025 Uplift Platform. All rights reserved.</p>
                <div class="flex gap-8">
                    <a href="#" class="hover:text-slate-300 transition duration-150">Privacy Policy</a>
                    <a href="#" class="hover:text-slate-300 transition duration-150">Terms of Service</a>
                    <a href="#contact" class="hover:text-slate-300 transition duration-150">Contact Us</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Alpine.js Guided Institutional Registration Modal -->
    <div x-show="showRegisterModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" x-transition:enter="transition ease-out duration-350" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" aria-modal="true" role="dialog">
        <!-- Backdrop blur -->
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" @click="showRegisterModal = false"></div>

        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="showRegisterModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative transform overflow-hidden rounded-2xl border border-slate-800 bg-slate-900 p-6 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-8" @click.away="showRegisterModal = false">
                <!-- Close button -->
                <button @click="showRegisterModal = false" class="absolute top-4 right-4 rounded-lg p-1 text-slate-400 hover:bg-slate-800 hover:text-white transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Modal Heading -->
                <div class="mb-6">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-sky-500/10 text-sky-400 mb-4">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Institutional Access Only</h3>
                    <p class="mt-2 text-sm text-slate-400">
                        To maintain academic integrity and support secure student-teacher portals, Uplift operates via administrative provisioning.
                    </p>
                </div>

                <!-- Dynamic Role Guide -->
                <div class="space-y-4 rounded-xl bg-slate-950 p-4 border border-slate-800">
                    <div class="flex gap-4 border-b border-slate-800 pb-3">
                        <button @click="modalRole = 'student'" :class="modalRole === 'student' ? 'text-sky-400 font-semibold border-b-2 border-sky-400 pb-2' : 'text-slate-500 hover:text-slate-300 pb-2'" class="text-sm transition">Student Registration</button>
                        <button @click="modalRole = 'teacher'" :class="modalRole === 'teacher' ? 'text-sky-400 font-semibold border-b-2 border-sky-400 pb-2' : 'text-slate-500 hover:text-slate-300 pb-2'" class="text-sm transition">Teacher Registration</button>
                    </div>

                    <!-- Student Message -->
                    <div x-show="modalRole === 'student'" class="space-y-3">
                        <h4 class="text-sm font-semibold text-white">How to register as a Student:</h4>
                        <ol class="list-decimal list-inside text-xs text-slate-400 space-y-2">
                            <li>Ask your teacher or school administrator for your unique enrollment code.</li>
                            <li>Once provisioned, you will receive an invitation email containing your official login credentials.</li>
                            <li>Enter these credentials on the <a href="{{ route('login') }}" class="text-sky-400 hover:underline">login page</a> to start your learning path.</li>
                        </ol>
                    </div>

                    <!-- Teacher Message -->
                    <div x-show="modalRole === 'teacher'" class="space-y-3" style="display: none;">
                        <h4 class="text-sm font-semibold text-white">How to register as a Teacher:</h4>
                        <ol class="list-decimal list-inside text-xs text-slate-400 space-y-2">
                            <li>Submit your credentials to your institution's main administrative hub.</li>
                            <li>The IT administrator will create your educator profile and link you to your courses.</li>
                            <li>Check your school inbox for your temporary activation password, then proceed to log in.</li>
                        </ol>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="mt-6 flex flex-col sm:flex-row gap-3">
                    <a href="#contact" @click="showRegisterModal = false" class="w-full sm:flex-1 text-center rounded-xl bg-gradient-to-r from-sky-500 to-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:from-sky-400 hover:to-indigo-500 transition duration-200">
                        Contact Support / Request Set Up
                    </a>
                    <a href="{{ route('login') }}" class="w-full sm:w-auto text-center rounded-xl border border-slate-800 bg-slate-900 px-4 py-3 text-sm font-semibold text-slate-300 hover:border-slate-700 hover:text-white transition duration-200">
                        Go to Log In
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
