@extends('layouts.student')

@section('page_title', 'Recommended Teaching Methods')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-white/10 bg-slate-900/40 p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white">Recommended Teaching Methods</h2>
        <p class="text-sm text-slate-400 mt-2">Personalized recommendations based on your weak subjects and learning profile.</p>

        <div class="grid gap-4 mt-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($recommendations as $rec)
                <div class="rounded-2xl border border-white/6 bg-slate-950/40 p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs text-slate-400 uppercase tracking-wider">{{ $rec->subject }}</div>
                            <h3 class="text-lg font-bold text-white mt-1">{{ $rec->method }}</h3>
                        </div>
                        <div class="text-sm font-semibold text-white">{{ $rec->confidence_score }}%</div>
                    </div>
                    <p class="text-sm text-slate-300 mt-3">{{ $rec->resource }}</p>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-sm text-slate-400">No recommendations yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
