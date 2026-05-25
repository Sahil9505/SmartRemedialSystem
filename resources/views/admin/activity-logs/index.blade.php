@extends('layouts.admin')

@section('page_title', 'Activity Logs')

@section('content')
    <div class="mx-auto max-w-[1500px] px-4 py-6 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-sky-300">Admin monitoring</p>
            <h2 class="mt-2 text-3xl font-bold tracking-tight text-white">Activity Logs</h2>
            <p class="mt-2 max-w-3xl text-sm text-slate-400">Trace CRUD, grading, report downloads, and workflow changes across the platform.</p>
        </div>

        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="mb-6 flex flex-col gap-3 rounded-2xl border border-white/10 bg-white/5 p-4 md:flex-row">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search action or actor" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-2 text-sm text-white" />
            <button class="rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white">Search</button>
        </form>

        <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/5">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-white/10">
                    <thead class="bg-slate-900/60">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs uppercase tracking-[0.3em] text-slate-400">When</th>
                            <th class="px-5 py-3 text-left text-xs uppercase tracking-[0.3em] text-slate-400">Actor</th>
                            <th class="px-5 py-3 text-left text-xs uppercase tracking-[0.3em] text-slate-400">Action</th>
                            <th class="px-5 py-3 text-left text-xs uppercase tracking-[0.3em] text-slate-400">Target</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @forelse ($logs as $log)
                            <tr>
                                <td class="px-5 py-3 text-sm text-slate-300">{{ $log->created_at?->format('M d, Y H:i') }}</td>
                                <td class="px-5 py-3 text-sm text-slate-200">{{ $log->actor?->name ?? 'System' }}</td>
                                <td class="px-5 py-3 text-sm text-sky-300">{{ $log->action }}</td>
                                <td class="px-5 py-3 text-sm text-slate-400">{{ class_basename($log->target_type ?? 'n/a') }} #{{ $log->target_id ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-sm text-slate-400">No activity logs yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-white/10 px-5 py-3">{{ $logs->links() }}</div>
        </div>
    </div>
@endsection
