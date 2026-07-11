@extends('reports.pdf.layout')

@section('content')
<div class="panel">
    <p class="muted">Slow Learner Report</p>
    <h1 class="title">{{ $subtitle }}</h1>
    <p class="subtitle">Average score: {{ number_format($averageScore, 1) }}% · {{ $totalStudents }} students tracked</p>
</div>

@if (! empty($rows))
    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Marks</th>
                    <th>Attendance</th>
                    <th>Assignments</th>
                    <th>Score</th>
                    <th>Status</th>
                    <th>Weak subjects</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $student)
                    <tr>
                        <td>{{ $student['student_name'] }}</td>
                        <td>{{ number_format($student['marks'], 1) }}%</td>
                        <td>{{ number_format($student['attendance'], 1) }}%</td>
                        <td>{{ number_format($student['assignments'], 1) }}%</td>
                        <td>{{ number_format($student['score'], 1) }}%</td>
                        <td>{{ $student['status'] }}</td>
                        <td>{{ $student['weak_subject_text'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="panel">
        <p class="subtitle">No slow learner records are available for this report.</p>
    </div>
@endif
@endsection
