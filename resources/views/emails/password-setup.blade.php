<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Set Your Password - Uplift</title>
    <style>
        body {
            font-family: 'Poppins', Helvetica, Arial, sans-serif;
            background-color: #0b0f19;
            color: #f1f5f9;
            margin: 0;
            padding: 40px 20px;
            text-align: center;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #111827;
            border: 1px solid #1f2937;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
            text-align: left;
        }
        .logo {
            font-size: 24px;
            font-weight: 800;
            color: #38bdf8;
            margin-bottom: 24px;
            text-align: center;
        }
        h1 {
            font-size: 20px;
            color: #ffffff;
            margin-bottom: 16px;
            text-align: center;
        }
        p {
            font-size: 14px;
            color: #94a3b8;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .btn {
            display: block;
            text-align: center;
            background-color: #0284c7;
            color: #ffffff !important;
            padding: 14px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin: 30px auto;
            max-width: 200px;
        }
        .btn:hover {
            background-color: #0369a1;
        }
        .footer {
            font-size: 12px;
            color: #64748b;
            border-top: 1px solid #1f2937;
            padding-top: 20px;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">Uplift</div>
        <h1>Welcome to Uplift, {{ $name }}!</h1>
        <p>An administrator has provisioned an account for you on the Uplift educational workspace. To secure your account and set up your login credentials, please click the link below to set your password. This secure setup invitation will expire in 48 hours.</p>
        
        <a href="{{ $setupUrl }}" class="btn">Set Your Password</a>

        <p style="font-size: 12px; text-align: center; color: #64748b;">
            Or copy and paste this link in your browser:<br>
            <a href="{{ $setupUrl }}" style="color: #38bdf8;">{{ $setupUrl }}</a>
        </p>

        <div class="footer">
            © {{ date('Y') }} Uplift Platform. All rights reserved.
        </div>
    </div>
</body>
</html>
