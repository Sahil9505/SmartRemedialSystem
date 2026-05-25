<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Verify Your Email</title>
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
        }
        .logo {
            font-size: 24px;
            font-weight: 800;
            color: #38bdf8;
            margin-bottom: 24px;
        }
        h1 {
            font-size: 20px;
            color: #ffffff;
            margin-bottom: 12px;
        }
        p {
            font-size: 14px;
            color: #94a3b8;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        .otp-code {
            display: inline-block;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 6px;
            color: #38bdf8;
            background-color: #0b0f19;
            padding: 16px 32px;
            border-radius: 12px;
            border: 1px solid #334155;
            margin-bottom: 30px;
        }
        .footer {
            font-size: 12px;
            color: #64748b;
            border-top: 1px solid #1f2937;
            padding-top: 20px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">Uplift</div>
        <h1>Verify Your Email Address</h1>
        <p>Thank you for registering with Uplift. Please use the following 6-digit verification code to complete your registration. This code is valid for 15 minutes.</p>
        
        <div class="otp-code">{{ $otp }}</div>
        
        <p>If you did not request this code, please ignore this email.</p>
        
        <div class="footer">
            © 2025 Uplift Platform. All rights reserved.
        </div>
    </div>
</body>
</html>
