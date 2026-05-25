@extends(auth()->user()->isAdmin() ? 'layouts.admin' : (auth()->user()->isTeacher() ? 'layouts.teacher' : 'layouts.student'))

@section('page_title', $pageTitle)

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="space-y-2 mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-500">{{ $roleLabel }}</p>
            <h2 class="text-3xl font-bold tracking-tight text-white">{{ $pageTitle }}</h2>
            <p class="max-w-3xl text-sm text-slate-400">{{ $summaryText }}</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($statCards as $card)
                <section class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                    <p class="text-sm font-medium text-slate-300">{{ $card['label'] }}</p>
                    <div class="mt-3 flex items-end justify-between gap-4">
                        <p class="text-3xl font-semibold text-white">{{ $card['value'] }}</p>
                        <span class="rounded-full bg-sky-400/10 px-3 py-1 text-xs font-semibold text-sky-300">Live</span>
                    </div>
                </section>
            @endforeach
        </div>

        <section class="mt-8 rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-300">Weak areas</p>
                    <h3 class="mt-2 text-xl font-semibold text-white">Students and subjects needing attention</h3>
                </div>
                @if ($isTeacher)
                    <a href="{{ route('remedial-supports.create') }}" class="rounded-full bg-sky-500/10 px-4 py-2 text-sm font-semibold text-sky-300 ring-1 ring-sky-400/20 transition hover:bg-sky-500/20">
                        Assign support task
                    </a>
                @endif
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($weakAreas as $weakArea)
                    @if ($isTeacher)
                        <article class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-semibold text-white">{{ $weakArea['student_name'] }}</p>
                                    <p class="text-sm text-slate-400">{{ count($weakArea['weak_subjects']) }} weak subject(s)</p>
                                </div>
                                <span class="rounded-full bg-rose-400/10 px-3 py-1 text-xs font-semibold text-rose-300">Flagged</span>
                            </div>
                            <div class="mt-4 space-y-3">
                                @foreach ($weakArea['weak_subjects'] as $subject)
                                    <div class="rounded-xl border border-white/10 bg-white/5 p-3 text-sm text-slate-300">
                                        <p class="font-semibold text-white">{{ $subject['subject_name'] }}</p>
                                        <p class="text-slate-400">{{ number_format($subject['average_score'], 1) }}% average</p>
                                        <p class="mt-2 text-xs text-slate-400">{{ $subject['recommendation'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @else
                        <article class="rounded-2xl border border-white/10 bg-slate-900/60 p-4">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="font-semibold text-white">{{ $weakArea['subject_name'] }}</p>
                                    <p class="text-sm text-slate-400">{{ $weakArea['subject_code'] }}</p>
                                </div>
                                <span class="rounded-full bg-rose-400/10 px-3 py-1 text-xs font-semibold text-rose-300">Weak</span>
                            </div>
                            <p class="mt-3 text-sm text-slate-300">Average mark: {{ number_format($weakArea['average_score'], 1) }}%</p>
                            <p class="mt-2 text-xs text-slate-400">{{ $weakArea['recommendation'] }}</p>
                        </article>
                    @endif
                @empty
                    <div class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400 md:col-span-2 xl:col-span-3">
                        No weak subjects detected yet.
                    </div>
                @endforelse
            </div>
        </section>

        <section class="mt-8 rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-rose-300">Support tasks</p>
                    <h3 class="mt-2 text-xl font-semibold text-white">Assigned remedial work</h3>
                </div>
            </div>

            <div class="mt-6 grid gap-4">
                @forelse ($supports as $support)
                    <article class="rounded-2xl border border-white/10 bg-slate-900/60 p-5 shadow-lg shadow-slate-950/20">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="text-lg font-semibold text-white">{{ $support->task_title }}</p>
                                <p class="text-sm text-slate-400">{{ $support->student?->name }} · {{ $support->subject?->name }}</p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $support->status === 'completed' ? 'bg-emerald-400/10 text-emerald-300' : ($support->status === 'in_progress' ? 'bg-amber-400/10 text-amber-300' : 'bg-sky-400/10 text-sky-300') }}">
                                {{ str_replace('_', ' ', $support->status) }}
                            </span>
                        </div>

                        <p class="mt-4 text-sm text-slate-300">{{ $support->task_details }}</p>
                        <p class="mt-3 text-sm text-slate-400">Recommendation: {{ $support->recommendation }}</p>

                        <div class="mt-4 flex flex-wrap items-center gap-3 text-sm text-slate-400">
                            <span>Progress: {{ $support->progress_percent }}%</span>
                            @if ($support->due_date)
                                <span>Due: {{ $support->due_date->format('M d, Y') }}</span>
                            @endif
                            @if ($support->quiz_title)
                                <span>Quiz: {{ $support->quiz_title }}</span>
                            @endif
                        </div>

                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="{{ route('remedial-supports.show', $support) }}" class="rounded-full bg-white/5 px-4 py-2 text-sm font-semibold text-white ring-1 ring-white/10 transition hover:bg-white/10">View</a>
                            @if ($isTeacher)
                                <a href="{{ route('remedial-supports.edit', $support) }}" class="rounded-full bg-sky-500/10 px-4 py-2 text-sm font-semibold text-sky-300 ring-1 ring-sky-400/20 transition hover:bg-sky-500/20">Edit</a>
                                <form method="POST" action="{{ route('remedial-supports.destroy', $support) }}" onsubmit="return confirm('Delete this support task?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full bg-rose-500/10 px-4 py-2 text-sm font-semibold text-rose-300 ring-1 ring-rose-400/20 transition hover:bg-rose-500/20">Delete</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-white/10 p-4 text-sm text-slate-400">
                        No remedial support tasks have been assigned yet.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $supports->links('pagination::simple-tailwind') }}
            </div>
        </section>
    </div>
@endsection
