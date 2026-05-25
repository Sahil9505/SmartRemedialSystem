@extends('layouts.admin')

@section('page_title', 'Manage Teachers')

@section('content')
    <div class="mx-auto max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between mb-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Admin panel</p>
                <h2 class="mt-2 text-3xl font-bold tracking-tight text-white">Manage Teachers</h2>
                <p class="mt-2 max-w-3xl text-sm text-slate-400">Create, update, and remove teacher accounts for the analytics workspace.</p>
            </div>
            <a href="{{ route('admin.teachers.create') }}" class="inline-flex items-center justify-center rounded-full bg-sky-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-400">Add Teacher</a>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Total teachers</p>
                <p class="mt-3 text-3xl font-bold text-white">{{ $teachers->total() }}</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Search filter</p>
                <p class="mt-3 text-lg font-semibold text-white">{{ $search ?: 'All teachers' }}</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Security</p>
                <p class="mt-3 text-lg font-semibold text-emerald-300">Role restricted</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/20 backdrop-blur">
                <p class="text-sm text-slate-400">Status</p>
                <p class="mt-3 text-lg font-semibold text-sky-300">Live data</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mt-6 rounded-3xl border border-emerald-400/20 bg-emerald-400/10 px-5 py-4 text-emerald-200">{{ session('success') }}</div>
        @endif

        <div class="mt-6 uplift-filter-bar">
            <form method="GET" action="{{ route('admin.teachers.index') }}" class="flex flex-col gap-3 md:flex-row">
                <div class="uplift-search-wrap flex-1">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="search" name="search" value="{{ $search }}" placeholder="Search by name or email…" class="uplift-search" />
                </div>
                <button class="rounded-xl bg-indigo-500/15 border border-indigo-500/25 px-5 py-2 text-xs font-bold text-indigo-300 hover:bg-indigo-500/25 transition" type="submit">Search</button>
                <a href="{{ route('admin.teachers.index') }}" class="rounded-xl bg-white/5 border border-white/10 px-5 py-2 text-xs font-bold text-slate-300 hover:bg-white/10 transition text-center">Reset</a>
            </form>
        </div>

        <div class="mt-6 uplift-table-wrap">
            <div class="uplift-table-scroll" style="max-height:72vh;">
                <table class="uplift-table min-w-full">
                    <thead>
                        <tr>
                            <th class="text-left">Teacher</th>
                            <th class="text-left">Email</th>
                            <th class="text-left">Employee Code</th>
                            <th class="text-left">Joined</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($teachers as $teacher)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-teal-500 to-indigo-600 flex items-center justify-center shrink-0 text-white font-bold text-sm">
                                            {{ substr($teacher->name, 0, 1) }}
                                        </div>
                                        <span class="font-semibold text-white text-sm">{{ $teacher->name }}</span>
                                    </div>
                                </td>
                                <td class="text-slate-400">{{ $teacher->email }}</td>
                                <td>
                                    <span class="badge badge-info font-mono">{{ $teacher->teacherProfile?->employee_code ?? '—' }}</span>
                                </td>
                                <td class="text-slate-500 text-xs">{{ $teacher->created_at?->format('M d, Y') }}</td>
                                <td>
                                    <div class="flex justify-end items-center gap-1.5">
                                        @if(is_null($teacher->last_login_at))
                                            <form method="POST" action="{{ route('admin.teachers.resend-setup-link', $teacher) }}" class="inline">
                                                @csrf
                                                <button class="rounded-lg border border-amber-500/20 bg-amber-500/8 hover:bg-amber-500/15 px-3 py-1.5 text-[11px] font-semibold text-amber-300 transition" type="submit">Resend Link</button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.teachers.edit', $teacher) }}" class="rounded-lg border border-indigo-500/20 bg-indigo-500/8 hover:bg-indigo-500/15 px-3 py-1.5 text-[11px] font-semibold text-indigo-300 transition">Edit</a>
                                        <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('Delete this teacher account?');" class="inline">
                                            @csrf @method('DELETE')
                                            <button class="rounded-lg border border-rose-500/20 bg-rose-500/8 hover:bg-rose-500/15 px-3 py-1.5 text-[11px] font-semibold text-rose-300 transition" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12">
                                    <x-empty-state
                                        color="indigo"
                                        title="No teachers found"
                                        message="Add teacher accounts to allow staff to record marks, attendance, and interventions."
                                        icon='<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>'
                                        href="{{ route('admin.teachers.create') }}"
                                        cta="Add Teacher"
                                    />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-white/6 px-5 py-3">
                {{ $teachers->links() }}
            </div>
        </div>
    </div>
@endsection
