<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Academic Alert — {{ $studentName }}</title>
<style>
  body { margin: 0; padding: 0; background: #f4f4f5; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; color: #18181b; }
  .wrapper { max-width: 600px; margin: 32px auto; background: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #e4e4e7; }
  .header { background: #1e3a5f; padding: 28px 32px; }
  .header h1 { margin: 0; color: #ffffff; font-size: 20px; font-weight: 600; }
  .header p { margin: 6px 0 0; color: #93c5fd; font-size: 13px; }
  .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
  .badge-critical { background: #fee2e2; color: #991b1b; }
  .badge-watchlist { background: #fef9c3; color: #854d0e; }
  .badge-stable { background: #dcfce7; color: #166534; }
  .body { padding: 28px 32px; }
  .body p { font-size: 15px; line-height: 1.7; margin: 0 0 16px; color: #3f3f46; }
  .score-row { display: flex; gap: 12px; margin: 20px 0; }
  .score-box { flex: 1; background: #f4f4f5; border-radius: 8px; padding: 14px 16px; text-align: center; }
  .score-box .num { font-size: 26px; font-weight: 700; color: #1e3a5f; }
  .score-box .lbl { font-size: 12px; color: #71717a; margin-top: 2px; }
  .section-title { font-size: 13px; font-weight: 600; color: #71717a; text-transform: uppercase; letter-spacing: 0.05em; margin: 24px 0 10px; }
  table { width: 100%; border-collapse: collapse; font-size: 14px; }
  th { text-align: left; padding: 8px 12px; background: #f4f4f5; color: #71717a; font-weight: 600; font-size: 12px; }
  td { padding: 10px 12px; border-bottom: 1px solid #f4f4f5; }
  tr:last-child td { border-bottom: none; }
  .task-box { background: #eff6ff; border-left: 4px solid #3b82f6; border-radius: 4px; padding: 14px 16px; margin: 16px 0; font-size: 14px; }
  .task-box strong { display: block; margin-bottom: 6px; color: #1e40af; }
  .cta { display: block; text-align: center; margin: 24px 0; }
  .cta a { background: #1e3a5f; color: #ffffff; text-decoration: none; padding: 12px 28px; border-radius: 6px; font-size: 14px; font-weight: 600; }
  .footer { background: #f4f4f5; padding: 20px 32px; font-size: 12px; color: #71717a; line-height: 1.6; border-top: 1px solid #e4e4e7; }
</style>
</head>
<body>
<div class="wrapper">

  {{-- Header --}}
  <div class="header">
    <h1>{{ $schoolName }}</h1>
    <p>Academic alert for {{ $studentName }}</p>
  </div>

  <div class="body">

    {{-- Greeting --}}
    <p>Dear {{ $guardianName }},</p>

    @if ($alertType === 'slow_learner')
      <p>
        We are writing to inform you that <strong>{{ $studentName }}</strong> has been
        identified as needing additional academic support based on their recent performance data.
        Early intervention is highly effective — please review the details below and speak
        with your child's teacher.
      </p>
    @elseif ($alertType === 'remedial_task')
      <p>
        A remedial support task has been assigned to <strong>{{ $studentName }}</strong>
        by their teacher. Please encourage your child to complete it on time and reach out
        to the school if they need help.
      </p>
    @endif

    {{-- Risk badge --}}
    <p>
      Current risk level:
      <span class="badge badge-{{ strtolower($riskLevel) }}">{{ $riskLevel }}</span>
    </p>

    {{-- Score summary --}}
    <div class="score-row">
      <div class="score-box">
        <div class="num">{{ number_format($overallScore, 1) }}%</div>
        <div class="lbl">Overall score</div>
      </div>
      @if (count($weakSubjects) > 0)
        <div class="score-box">
          <div class="num">{{ count($weakSubjects) }}</div>
          <div class="lbl">Weak subject{{ count($weakSubjects) === 1 ? '' : 's' }}</div>
        </div>
      @endif
    </div>

    {{-- Weak subjects table --}}
    @if (count($weakSubjects) > 0)
      <div class="section-title">Subjects needing attention</div>
      <table>
        <thead>
          <tr>
            <th>Subject</th>
            <th>Average score</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($weakSubjects as $ws)
            <tr>
              <td>{{ $ws['subject'] }}</td>
              <td>{{ number_format($ws['average'], 1) }}%</td>
              <td>{{ $ws['average'] < 50 ? '⚠ Needs support' : 'Below average' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif

    {{-- Remedial task details --}}
    @if ($alertType === 'remedial_task' && $taskTitle)
      <div class="section-title">Assigned task</div>
      <div class="task-box">
        <strong>{{ $taskTitle }}</strong>
        @if ($taskDetails)
          {{ $taskDetails }}
        @endif
        @if ($dueDate)
          <p style="margin: 8px 0 0; font-size: 13px; color: #1e40af;">Due: {{ $dueDate }}</p>
        @endif
      </div>
    @endif

    {{-- What to do --}}
    <div class="section-title">Recommended next steps</div>
    <p style="margin-bottom: 8px;">Please take these steps to support {{ $studentName }}:</p>
    <ul style="margin: 0; padding-left: 20px; font-size: 15px; color: #3f3f46; line-height: 2;">
      <li>Talk to {{ $studentName }} about their study routine and any challenges they face.</li>
      <li>Ensure they are attending all classes and completing assignments on time.</li>
      <li>Contact the school to schedule a meeting with the class teacher.</li>
      @if ($alertType === 'remedial_task')
        <li>Help them complete the assigned remedial task before the due date.</li>
      @endif
    </ul>

    <div class="cta">
      <a href="{{ url('/') }}">Log in to the student portal</a>
    </div>

  </div>

  <div class="footer">
    This message was sent by <strong>{{ $schoolName }}</strong> because {{ $studentName }}'s
    academic data triggered an automatic alert. If you have questions, please contact the school
    directly. Do not reply to this email.
  </div>

</div>
</body>
</html>
