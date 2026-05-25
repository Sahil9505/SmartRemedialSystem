@extends('layouts.student')

@section('page_title', 'Study Resources')

@section('content')
<div class="space-y-6 pb-8">
        <section class="rounded-3xl border border-sky-500/20 bg-slate-900/50 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Recommended For You</p>
                    <h2 class="mt-2 text-2xl font-semibold text-white">Personalized resources matched to your learning style</h2>
                    <p class="mt-2 max-w-3xl text-sm text-slate-400">These recommendations are generated from your current learning profile and weak subject signals so you can focus on the right format first.</p>
                </div>
                <a href="{{ route('student.recommendations') }}" class="inline-flex rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold text-slate-200 transition hover:border-sky-400/50 hover:bg-sky-400/10">View all recommendations</a>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($resourceRecommendations ?? [] as $resource)
                    <article class="rounded-3xl border border-white/10 bg-slate-950/40 p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs uppercase tracking-[0.3em] text-slate-500">{{ $resource['subject'] }}</p>
                                <h3 class="mt-2 text-lg font-semibold text-white">{{ $resource['resource_name'] }}</h3>
                            </div>
                            <span class="rounded-full bg-sky-400/10 px-3 py-1 text-xs font-semibold text-sky-300">{{ $resource['resource_type'] }}</span>
                        </div>

                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-slate-500">Difficulty</p>
                                <p class="mt-2 text-sm font-semibold text-white">{{ $resource['difficulty'] }}</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-slate-500">Learning style</p>
                                <p class="mt-2 text-sm font-semibold text-white">{{ $resource['learning_style'] }}</p>
                            </div>
                        </div>

                        <div class="mt-4 rounded-2xl border border-sky-400/15 bg-sky-400/5 p-4 text-sm text-sky-100">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-sky-300">Why this is recommended</p>
                            <p class="mt-2">{{ $resource['reason'] }}</p>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-white/10 bg-white/5 p-10 text-center text-slate-400 md:col-span-2 xl:col-span-3">Personalized resources will appear once your learning profile and subject performance are available.</div>
                @endforelse
            </div>
        </section>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($resourcePacks ?? [] as $pack)
                <article class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">{{ $pack['subject_code'] }}</p>
                            <h3 class="mt-2 text-xl font-semibold text-white">{{ $pack['subject_name'] }}</h3>
                            <p class="mt-2 text-sm text-slate-400">Weak subject average: {{ number_format($pack['average'], 1) }}%</p>
                        </div>
                        <span class="rounded-full bg-rose-400/10 px-3 py-1 text-xs font-semibold text-rose-300">Needs support</span>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-3">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-slate-500">Daily goal</p>
                            <p class="mt-2 text-sm text-slate-200">{{ $pack['daily_goal'] ?? 'Practice consistently.' }}</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-3">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-slate-500">Technique</p>
                            <p class="mt-2 text-sm text-slate-200">{{ $pack['revision_technique'] ?? 'Use recall-based revision.' }}</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-3">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-slate-500">Recovery</p>
                            <p class="mt-2 text-sm text-slate-200">{{ $pack['recovery_estimate'] ?? '1-2 weeks' }}</p>
                        </div>
                    </div>

                    @if (! empty($pack['why_weak']))
                        <details class="mt-5 rounded-2xl border border-white/10 bg-slate-950/40 p-4">
                            <summary class="cursor-pointer list-none text-sm font-semibold text-sky-300">Why this subject needs support</summary>
                            <ul class="mt-3 space-y-1.5 text-sm text-slate-300">
                                @foreach ($pack['why_weak'] as $reason)
                                    <li>• {{ $reason }}</li>
                                @endforeach
                            </ul>
                        </details>
                    @endif

                    <div class="mt-5 space-y-3">
                        @foreach ($pack['resources'] as $resource)
                            <div class="rounded-2xl border border-white/10 bg-slate-950/50 p-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full bg-sky-400/10 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.3em] text-sky-300">{{ $resource['badge'] ?? 'Link' }}</span>
                                    <p class="font-semibold text-white">{{ $resource['title'] }}</p>
                                </div>
                                <p class="mt-2 text-xs uppercase tracking-[0.2em] text-slate-500">{{ $resource['type'] }}</p>
                                @if (! empty($resource['description']))
                                    <p class="mt-2 text-sm text-slate-400">{{ $resource['description'] }}</p>
                                @endif
                                <a href="{{ $resource['url'] }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex rounded-full bg-sky-500/10 px-4 py-2 text-sm font-semibold text-sky-300 transition hover:bg-sky-500/20">Open resource</a>
                            </div>
                        @endforeach
                    </div>
                </article>
            @empty
                <div class="rounded-3xl border border-dashed border-white/10 bg-white/5 p-10 text-center text-slate-400 md:col-span-2 xl:col-span-3">Resources will appear once weak subjects are detected.</div>
            @endforelse
        </div>
    </div>
@endsection