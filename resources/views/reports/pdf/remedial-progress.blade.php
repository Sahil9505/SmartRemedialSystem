@extends('reports.pdf.layout')

@section('content')
<div class="panel">
    <p class="muted">Remedial Progress Report</p>
    <h1 class="title">{{ $subtitle }}</h1>
    <p class="subtitle">Total support tasks: {{ count($rows) }}</p>
</div>

@if (! empty($rows))
    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Task</th>
                    <th>Status</th>
                    <th>Progress</th>
                    <th>Due</th>
                    <th>Completed</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $support)
                    <tr>
                        <td>{{ $support['student_name'] }}</td>
                        <td>{{ $support['subject_name'] }}</td>
                        <td>{{ $support['task_title'] }}</td>
                        <td>{{ str_replace('_', ' ', $support['status']) }}</td>
                        <td>{{ $support['progress_percent'] }}%</td>
                        <td>{{ $support['due_date'] }}</td>
                        <td>{{ $support['completed_at'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="panel">
        <p class="subtitle">No remedial progress records are available for this report.</p>
    </div>
@endif
@endsection
