<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-950 text-slate-100">
        @php
            $routeName = \Illuminate\Support\Facades\Route::currentRouteName() ?? '';
            $segments = explode('.', $routeName);
            $computedBase = null;
            if (count($segments) >= 2) {
                $computedBase = $segments[0] . '.' . $segments[1];
            } elseif (count($segments) === 1 && $segments[0] !== '') {
                $computedBase = $segments[0];
            } else {
                $computedBase = 'teacher.marks';
            }
            $routeBase = $routeBase ?? $computedBase;
            $slot = $slot ?? null;

            // Generate breadcrumbs dynamically based on route name segments
            $breadcrumbs = $breadcrumbs ?? [];
            if (empty($breadcrumbs)) {
                $breadcrumbs[] = ['label' => 'Home', 'url' => '/'];
                $pathAccum = '';
                foreach ($segments as $segment) {
                    $pathAccum .= '/' . $segment;
                    $breadcrumbs[] = [
                        'label' => ucfirst(str_replace('-', ' ', $segment)),
                        'url' => '#'
                    ];
                }
            }
        @endphp

        <div x-data="{ mobileMenuOpen: false }" class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.16),_transparent_30%),linear-gradient(180deg,_#07111f_0%,_#020617_100%)]">
            @include('layouts.navigation', ['breadcrumbs' => $breadcrumbs])

            <!-- Main Content Area -->
            <main 
                x-data="{ showContent: false }" 
                x-init="setTimeout(() => showContent = true, 50)"
                x-show="showContent"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="min-h-screen lg:ml-[280px] pt-20 transition-[margin] duration-300"
                style="display: none;"
            >
                <!-- Page Heading -->
                @isset($header)
                    <header class="border-b border-white/10 bg-slate-950/70 backdrop-blur-xl">
                        <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <div class="relative mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                    @isset($slot)
                        {{ $slot }}
                    @endisset

                    @hasSection('content')
                        @yield('content')
                    @endif
                </div>
            </main>
        </div>
        @stack('scripts')
    </body>
</html>
