@extends('layouts.student')

@section('page_title', 'Capacity Building Plan')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-white/10 bg-slate-900/40 p-6 shadow-xl">
        <h2 class="text-2xl font-bold text-white">Capacity Building Plan</h2>
        @if($plan)
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div class="space-y-3">
                    <div class="text-sm text-slate-400">Goal</div>
                    <div class="text-lg font-bold text-white">{{ $plan->goal }}</div>

                    <div class="text-sm text-slate-400 mt-4">Strategy</div>
                    <div class="text-sm text-slate-300">{!! nl2br(e($plan->strategy)) !!}</div>

                    <div class="text-sm text-slate-400 mt-4">Daily Activity</div>
                    <div class="text-sm text-slate-300">{{ $plan->daily_activity }}</div>

                    <div class="text-sm text-slate-400 mt-4">Deadline</div>
                    <div class="text-sm text-slate-300">{{ $plan->deadline?->format('M d, Y') }}</div>
                </div>

                <div class="flex flex-col items-center justify-center">
                    <canvas id="capacityChart" width="200" height="200"></canvas>
                    <div class="mt-3 text-sm text-slate-300">Progress: <strong id="progressLabel">{{ $plan->progress }}%</strong></div>
                    <div class="mt-4 w-full">
                        <label class="text-xs text-slate-400">Update progress</label>
                        <input id="progressRange" type="range" min="0" max="100" value="{{ $plan->progress }}" class="w-full" />
                        <div class="mt-2 text-right"><button id="saveProgress" class="rounded-xl bg-sky-500/10 px-4 py-2 text-sm font-bold text-sky-300 border border-sky-500/20">Save</button></div>
                    </div>
                </div>
            </div>
        @else
            <p class="text-sm text-slate-400 mt-4">No capacity building plan has been assigned yet. Ask your teacher for a plan.</p>
        @endif
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const plan = @json($plan);
    if (!plan) return;

    const ctx = document.getElementById('capacityChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            datasets: [{
                data: [plan.progress, 100 - plan.progress],
                backgroundColor: ['#06b6d4', '#0f172a'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '70%',
            plugins: {legend: {display:false}}
        }
    });

    const range = document.getElementById('progressRange');
    const label = document.getElementById('progressLabel');
    range.addEventListener('input', (e) => {
        const v = parseInt(e.target.value, 10);
        label.textContent = v + '%';
        chart.data.datasets[0].data = [v, 100 - v];
        chart.update();
    });

    document.getElementById('saveProgress').addEventListener('click', async () => {
        const v = parseInt(range.value, 10);
        const url = `/student/capacity-building/${plan.id}/progress`;
        const res = await fetch(url, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content') },
            body: JSON.stringify({ progress: v })
        });
        if (res.ok) {
            alert('Progress updated');
        } else {
            alert('Update failed');
        }
    });
});
</script>
@endpush

@endsection
