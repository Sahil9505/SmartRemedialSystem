<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Password - Uplift</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-[#0b0f19] font-sans antialiased text-slate-200 flex min-h-screen items-center justify-center p-4">
    <div class="max-w-md w-full rounded-3xl border border-white/10 bg-white/5 p-8 shadow-2xl backdrop-blur-md">
        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <span class="font-outfit text-2xl font-extrabold tracking-tight text-white flex items-center gap-2">
                <svg class="h-8 w-8 text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                    <path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"/>
                </svg>
                Uplift
            </span>
        </div>

        <h1 class="text-2xl font-bold tracking-tight text-white text-center font-outfit">Welcome to Uplift!</h1>
        <p class="mt-2 text-slate-400 text-sm text-center">
            Hi, <span class="text-sky-300 font-semibold">{{ $user->name }}</span>. Please set a secure password for your account to get started.
        </p>

        @if ($errors->any())
            <div class="mt-6 rounded-2xl border border-rose-500/20 bg-rose-500/10 p-4 text-sm text-rose-300">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.setup.store') }}" class="mt-6 space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">New Password</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    required 
                    class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white placeholder:text-slate-600 focus:border-sky-400 focus:ring-0 transition"
                    placeholder="••••••••"
                />
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Confirm Password</label>
                <input 
                    type="password" 
                    name="password_confirmation" 
                    id="password_confirmation" 
                    required 
                    class="w-full rounded-2xl border border-white/10 bg-slate-900/70 px-4 py-3 text-white placeholder:text-slate-600 focus:border-sky-400 focus:ring-0 transition"
                    placeholder="••••••••"
                />
            </div>

            <!-- Password Requirements & Strength Indicator -->
            <div class="space-y-3">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-400">Strength:</span>
                    <span id="strength-label" class="font-semibold text-slate-500">Very Weak</span>
                </div>
                <div class="h-2 w-full bg-white/5 rounded-full overflow-hidden">
                    <div id="strength-bar" class="h-full w-0 bg-slate-500 transition-all duration-300"></div>
                </div>
                <ul class="text-xs space-y-1 text-slate-400">
                    <li id="req-length" class="flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-500"></span> Minimum 8 characters
                    </li>
                    <li id="req-uppercase" class="flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-500"></span> Contains an uppercase letter
                    </li>
                    <li id="req-number" class="flex items-center gap-2">
                        <span class="h-1.5 w-1.5 rounded-full bg-slate-500"></span> Contains a number
                    </li>
                </ul>
            </div>

            <button 
                type="submit" 
                class="w-full rounded-full bg-sky-500 py-3 text-sm font-semibold text-white transition hover:bg-sky-400 active:scale-[0.98] shadow-lg shadow-sky-500/20"
            >
                Set Password & Log In
            </button>
        </form>
    </div>

    <!-- Password Strength Logic -->
    <script>
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('strength-bar');
        const strengthLabel = document.getElementById('strength-label');
        
        const reqLength = document.getElementById('req-length');
        const reqUppercase = document.getElementById('req-uppercase');
        const reqNumber = document.getElementById('req-number');

        passwordInput.addEventListener('input', () => {
            const val = passwordInput.value;
            let score = 0;

            // Check min length
            if (val.length >= 8) {
                score++;
                markRequirement(reqLength, true);
            } else {
                markRequirement(reqLength, false);
            }

            // Check uppercase
            if (/[A-Z]/.test(val)) {
                score++;
                markRequirement(reqUppercase, true);
            } else {
                markRequirement(reqUppercase, false);
            }

            // Check number
            if (/[0-9]/.test(val)) {
                score++;
                markRequirement(reqNumber, true);
            } else {
                markRequirement(reqNumber, false);
            }

            // Update strength visualization
            if (val.length === 0) {
                strengthBar.style.width = '0%';
                strengthBar.className = 'h-full bg-slate-500 transition-all duration-300';
                strengthLabel.innerText = 'Very Weak';
                strengthLabel.className = 'font-semibold text-slate-500';
            } else if (score === 1) {
                strengthBar.style.width = '33%';
                strengthBar.className = 'h-full bg-rose-500 transition-all duration-300';
                strengthLabel.innerText = 'Weak';
                strengthLabel.className = 'font-semibold text-rose-500';
            } else if (score === 2) {
                strengthBar.style.width = '66%';
                strengthBar.className = 'h-full bg-amber-500 transition-all duration-300';
                strengthLabel.innerText = 'Medium';
                strengthLabel.className = 'font-semibold text-amber-500';
            } else if (score === 3) {
                strengthBar.style.width = '100%';
                strengthBar.className = 'h-full bg-emerald-500 transition-all duration-300';
                strengthLabel.innerText = 'Strong';
                strengthLabel.className = 'font-semibold text-emerald-500';
            }
        });

        function markRequirement(element, checked) {
            const bullet = element.querySelector('span');
            if (checked) {
                element.className = 'flex items-center gap-2 text-emerald-400';
                bullet.className = 'h-1.5 w-1.5 rounded-full bg-emerald-400';
            } else {
                element.className = 'flex items-center gap-2 text-slate-400';
                bullet.className = 'h-1.5 w-1.5 rounded-full bg-slate-500';
            }
        }
    </script>
</body>
</html>
