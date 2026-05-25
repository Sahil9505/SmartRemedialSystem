@extends('layouts.teacher')

@section('page_title', 'Interventions')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-white/10 bg-slate-900/40 p-6 shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-white">Intervention Tracker</h2>
                <p class="text-sm text-slate-400 mt-1">Record and monitor remedial interventions for students.</p>
            </div>
        </div>

        <form action="{{ route('teacher.interventions.store') }}" method="POST" class="mt-6 grid gap-3 sm:grid-cols-3">
            @csrf
            <div>
                <label class="text-xs text-slate-400">Student</label>
                <select name="student_id" required class="w-full mt-1 rounded-md bg-slate-800 border border-white/10 px-3 py-2 text-sm text-white">
                    <option value="">Select student</option>
                    @foreach($students as $s)
                        <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->class_name }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-xs text-slate-400">Strategy</label>
                <select name="strategy" required class="w-full mt-1 rounded-md bg-slate-800 border border-white/10 px-3 py-2 text-sm text-white">
                    <option value="Remedial class">Remedial class</option>
                    <option value="Extra practice">Extra practice</option>
                    <option value="Peer learning">Peer learning</option>
                    <option value="Video learning">Video learning</option>
                </select>
            </div>

            <div>
                <label class="text-xs text-slate-400">Date</label>
                <input type="date" name="date" class="w-full mt-1 rounded-md bg-slate-800 border border-white/10 px-3 py-2 text-sm text-white" />
            </div>

            <div class="sm:col-span-3">
                <label class="text-xs text-slate-400">Notes</label>
                <textarea name="notes" rows="3" class="w-full mt-1 rounded-md bg-slate-800 border border-white/10 px-3 py-2 text-sm text-white"></textarea>
            </div>

            <div class="sm:col-span-3 text-right">
                <button class="rounded-full bg-sky-500 px-5 py-2 text-white font-bold">Record Intervention</button>
            </div>
        </form>

        <div class="mt-6">
            <h3 class="text-lg font-bold text-white mb-3">Recent Interventions</h3>
            <div class="space-y-3">
                @foreach($interventions as $i)
                    <div class="rounded-2xl border border-white/5 bg-slate-950/40 p-4 flex items-start justify-between">
                        <div>
                            <div class="text-sm font-bold text-white">{{ $i->student->name }} — {{ $i->strategy }}</div>
                            <div class="text-xs text-slate-400">By {{ $i->teacher->name }} on {{ $i->date->format('M d, Y') }}</div>
                            <p class="text-sm text-slate-300 mt-2">{{ $i->notes }}</p>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-bold text-white">{{ $i->status }}</div>
                            <div class="text-xs text-slate-400">Improvement: {{ $i->improvement_score ?? '--' }}</div>
                        </div>
                    </div>
                @endforeach

                <div class="mt-4">{{ $interventions->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
