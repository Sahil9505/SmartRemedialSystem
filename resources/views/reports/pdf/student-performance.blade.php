<html>
<body>
    <h1>Student Performance Report</h1>
    <p>This is a generated PDF placeholder. Replace with formatted report when needed.</p>
</body>
</html>
@extends('reports.pdf.layout')

@section('content')
<div class="panel">
    <p class="muted">Student Performance Report</p>
    <h1 class="title">{{ $subtitle }}</h1>
    <p class="subtitle">Generated on {{ now()->format('M d, Y H:i') }}</p>
</div>

<div class="grid grid-2">
    @foreach ($rows as $student)
        <div class="card">
            <h2 style="margin:0 0 6px; color:#fff;">{{ $student['student_name'] }}</h2>
            <p class="muted" style="margin:0 0 12px;">Class: {{ $student['class_name'] }}</p>
            <div class="grid grid-2">
                <div><span class="muted">Marks</span><div class="stat">{{ number_format($student['marks'], 1) }}%</div></div>
                <div><span class="muted">Attendance</span><div class="stat">{{ number_format($student['attendance'], 1) }}%</div></div>
                <div><span class="muted">Assignments</span><div class="stat">{{ number_format($student['assignments'], 1) }}%</div></div>
                <div><span class="muted">Quizzes</span><div class="stat">{{ number_format($student['quizzes'], 1) }}%</div></div>
            </div>
            <div style="margin-top:12px;">
                <span class="badge {{ $student['status'] === 'Good' ? 'good' : ($student['status'] === 'Average' ? 'warn' : 'bad') }}">{{ $student['status'] }}</span>
                <span class="badge {{ $student['score'] < 50 ? 'bad' : ($student['score'] <= 70 ? 'warn' : 'good') }}" style="margin-left:6px;">Overall {{ number_format($student['score'], 1) }}%</span>
            </div>
            <p class="muted" style="margin:12px 0 0;">Weak subjects: {{ $student['weak_subject_text'] }}</p>
        </div>
    @endforeach
</div>
@endsection
