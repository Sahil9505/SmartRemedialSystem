<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Uplift</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; margin: 40px auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); border: 1px solid #e2e8f0;">
        <tr>
            <td style="background-color: #030712; padding: 24px; text-align: center;">
                <span style="font-size: 24px; font-weight: 800; color: #ffffff; letter-spacing: 1px;">Uplift</span>
            </td>
        </tr>
        <tr>
            <td style="padding: 40px 32px; background-color: #ffffff;">
                <h1 style="margin: 0 0 16px 0; font-size: 22px; font-weight: 700; color: #0f172a; text-align: center;">You're all set, {{ $user->name }}!</h1>
                <p style="margin: 0 0 32px 0; font-size: 14px; line-height: 1.6; color: #475569; text-align: center;">
                    Your profile setup is complete. Welcome to Uplift — the AI-powered educational hub designed to early-identify learning gaps and support every student.
                </p>

                <h3 style="margin: 0 0 16px 0; font-size: 15px; font-weight: 700; color: #0f172a; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px;">Quick Start Guide</h3>
                
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 32px;">
                    <tr>
                        <td valign="top" style="padding-right: 16px; padding-bottom: 20px; font-size: 24px; line-height: 1;">📊</td>
                        <td valign="top" style="padding-bottom: 20px;">
                            <h4 style="margin: 0 0 4px 0; font-size: 14px; font-weight: 700; color: #1e293b;">1. Explore the Dashboard</h4>
                            <p style="margin: 0; font-size: 13px; line-height: 1.5; color: #64748b;">
                                Access subject summaries, assignments, active remedial plans, and personalized AI learning recommendations tailored to your goals.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td valign="top" style="padding-right: 16px; padding-bottom: 20px; font-size: 24px; line-height: 1;">🔔</td>
                        <td valign="top" style="padding-bottom: 20px;">
                            <h4 style="margin: 0 0 4px 0; font-size: 14px; font-weight: 700; color: #1e293b;">2. Keep Track of Notifications</h4>
                            <p style="margin: 0; font-size: 13px; line-height: 1.5; color: #64748b;">
                                Keep tab of active study tasks, remedial reviews, or warning reports via our instant navigation alert dropdown.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td valign="top" style="padding-right: 16px; font-size: 24px; line-height: 1;">🎓</td>
                        <td valign="top">
                            <h4 style="margin: 0 0 4px 0; font-size: 14px; font-weight: 700; color: #1e293b;">3. Complete Quizzes & Actions</h4>
                            <p style="margin: 0; font-size: 13px; line-height: 1.5; color: #64748b;">
                                Submit assignment responses and view feedback logs. Connect with teachers or students to resolve monitoring tasks early.
                            </p>
                        </td>
                    </tr>
                </table>

                <div style="text-align: center; margin: 32px 0;">
                    <a href="{{ route('dashboard') }}" style="display: inline-block; background-color: #0284c7; color: #ffffff; padding: 14px 28px; border-radius: 12px; font-weight: 600; text-decoration: none; font-size: 14px; box-shadow: 0 4px 6px -1px rgba(2, 132, 199, 0.2);">Go to Your Dashboard</a>
                </div>
            </td>
        </tr>
        <tr>
            <td style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 24px; text-align: center;">
                <p style="margin: 0; font-size: 12px; font-weight: 600; color: #475569;">Uplift Platform</p>
                <p style="margin: 8px 0 0 0; font-size: 11px; line-height: 1.4; color: #94a3b8;">
                    This is a transactional welcome email sent to registered members of Uplift.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
