<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: DejaVu Sans, Arial, sans-serif; background: #0f172a; color: #e2e8f0; }
        .page { padding: 28px; }
        .panel { background: #111827; border: 1px solid rgba(255,255,255,.08); border-radius: 18px; padding: 22px; margin-bottom: 18px; }
        .muted { color: #94a3b8; }
        .title { font-size: 24px; font-weight: 700; margin: 0 0 6px; }
        .subtitle { margin: 0; color: #cbd5e1; }
        .grid { display: grid; gap: 14px; }
        .grid-4 { grid-template-columns: repeat(4, 1fr); }
        .grid-2 { grid-template-columns: repeat(2, 1fr); }
        .card { background: #0b1220; border: 1px solid rgba(255,255,255,.08); border-radius: 14px; padding: 14px; }
        .stat { font-size: 20px; font-weight: 700; margin-top: 6px; color: #fff; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 12px; border-bottom: 1px solid rgba(255,255,255,.08); font-size: 12px; text-align: left; vertical-align: top; }
        th { color: #94a3b8; text-transform: uppercase; letter-spacing: .08em; }
        .badge { display: inline-block; padding: 5px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .good { background: rgba(34,197,94,.15); color: #86efac; }
        .warn { background: rgba(245,158,11,.15); color: #fcd34d; }
        .bad { background: rgba(239,68,68,.15); color: #fca5a5; }
        .footer { margin-top: 18px; font-size: 11px; color: #94a3b8; text-align: right; }
    </style>
</head>
<body>
    <div class="page">
        @yield('content')
    </div>
</body>
</html>
