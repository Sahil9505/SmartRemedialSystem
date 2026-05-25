@extends('layouts.student')

@section('page_title', 'Diagnostic Analysis')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-white/10 bg-slate-900/40 p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white">Diagnostic Analysis</h2>
        <p class="text-sm text-slate-400 mt-2">Identified weak concepts and suggested remedial interventions.</p>

        <div class="mt-6">
            <canvas id="diagnosticChart" height="120"></canvas>
        </div>

        <div class="grid gap-4 mt-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($analyses as $topic => $group)
                @php $entry = $group->first(); @endphp
                <div class="rounded-2xl border border-white/6 bg-slate-950/40 p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-xs text-slate-400 uppercase tracking-wider">{{ $entry->subject }}</div>
                            <h3 class="text-lg font-bold text-white mt-1">{{ $topic }}</h3>
                        </div>
                        <div class="text-sm font-semibold text-white">{{ $entry->score }}%</div>
                    </div>
                    <p class="text-sm text-slate-300 mt-3">{{ $entry->weakness_reason }}</p>
                    <p class="text-xs text-slate-400 mt-2">Intervention: {{ $entry->suggested_intervention }}</p>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-sm text-slate-400">No diagnostic analyses available yet.</div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = @json($labels);
const data = @json($scores);

const ctx = document.getElementById('diagnosticChart');
if (ctx) {
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Topic Score (%)',
                data,
                backgroundColor: data.map(v => v >= 80 ? '#10b981' : (v >= 60 ? '#f59e0b' : '#f97316')),
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true, max: 100 }
            }
        }
    });
}
</script>
@endpush

@endsection
