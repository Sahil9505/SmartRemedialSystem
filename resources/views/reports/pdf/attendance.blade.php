@extends('reports.pdf.layout')

@section('content')
<div class="panel">
    <p class="muted">Attendance Report</p>
    <h1 class="title">{{ $title ?? 'Attendance Report' }}</h1>
    <p class="subtitle">{{ $subtitle ?? 'Attendance percentages and monitoring summary' }}</p>
    <p class="subtitle">Overall attendance: {{ number_format($overallAttendance ?? 0, 1) }}%</p>
</div>

@if (! empty($rows))
    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Attendance</th>
                    <th>Status</th>
                    <th>Weak Subjects</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $student)
                    <tr>
                        <td>{{ $student['student_name'] }}</td>
                        <td>{{ $student['class_name'] }}</td>
                        <td>{{ number_format($student['attendance'], 1) }}%</td>
                        <td>{{ $student['status'] }}</td>
                        <td>{{ $student['weak_subjects_text'] ?? 'No weak subjects detected' }}</td>
                    </tr>
                    @foreach (($student['subjects'] ?? []) as $subject)
                        <tr>
                            <td style="padding-left:22px;">{{ $student['student_name'] }}</td>
                            <td>{{ $subject['subject_name'] }}</td>
                            <td>{{ $subject['classes_attended'] }}/{{ $subject['total_classes'] }} ({{ number_format($subject['attendance_percentage'], 1) }}%)</td>
                            <td>{{ $subject['risk_label'] }}</td>
                            <td>Subject-wise attendance</td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="panel">
        <p class="subtitle">No attendance rows available.</p>
    </div>
@endif
@endsection
