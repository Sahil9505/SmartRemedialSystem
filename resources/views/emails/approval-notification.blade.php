<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Application Update</title>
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
                @if ($status === 'approved')
                    <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 16px; margin-bottom: 24px; text-align: center;">
                        <span style="font-size: 14px; font-weight: 700; color: #16a34a;">Account Approved</span>
                    </div>
                    <h1 style="margin: 0 0 16px 0; font-size: 20px; font-weight: 700; color: #0f172a;">Welcome to Uplift! Your account is ready.</h1>
                    <p style="margin: 0 0 24px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                        Hello {{ $user->name }}, we are pleased to inform you that your registration application has been reviewed and approved by the platform administrator.
                    </p>
                    <p style="margin: 0 0 24px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                        To get started, please set up your new account password by clicking the button below. This link will expire in 48 hours.
                    </p>
                    <div style="text-align: center; margin: 32px 0;">
                        <a href="{{ $setupUrl }}" style="display: inline-block; background-color: #16a34a; color: #ffffff; padding: 14px 28px; border-radius: 12px; font-weight: 600; text-decoration: none; font-size: 14px; box-shadow: 0 4px 6px -1px rgba(22, 163, 74, 0.2);">Set Up Your Password</a>
                    </div>
                    <p style="margin: 32px 0 0 0; font-size: 12px; line-height: 1.5; color: #64748b; text-align: center;">
                        Or copy and paste this link in your browser:<br>
                        <a href="{{ $setupUrl }}" style="color: #0284c7; text-decoration: underline;">{{ $setupUrl }}</a>
                    </p>
                @elseif ($status === 'rejected')
                    <div style="background-color: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 24px; text-align: center;">
                        <span style="font-size: 14px; font-weight: 700; color: #475569;">Application Status Update</span>
                    </div>
                    <h1 style="margin: 0 0 16px 0; font-size: 20px; font-weight: 700; color: #0f172a;">Application Status</h1>
                    <p style="margin: 0 0 24px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                        Hello {{ $user->name }}, thank you for your interest in Uplift. After reviewing the details provided, we regret to inform you that your application could not be approved at this time.
                    </p>
                    @if ($reason)
                        <div style="background-color: #fafafa; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; margin-bottom: 24px;">
                            <p style="margin: 0 0 8px 0; font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Reason for Rejection</p>
                            <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #334155; font-style: italic;">{{ $reason }}</p>
                        </div>
                    @endif
                    <p style="margin: 0 0 16px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                        If you believe this was an error, or if you would like to clarify details, please <a href="mailto:support@uplift.edu" style="color: #0284c7; text-decoration: underline;">contact us</a>.
                    </p>
                @elseif ($status === 'info_requested')
                    <div style="background-color: #fffbeb; border: 1px solid #fef3c7; border-radius: 8px; padding: 16px; margin-bottom: 24px; text-align: center;">
                        <span style="font-size: 14px; font-weight: 700; color: #d97706;">Action Required</span>
                    </div>
                    <h1 style="margin: 0 0 16px 0; font-size: 20px; font-weight: 700; color: #0f172a;">Additional Details Needed</h1>
                    <p style="margin: 0 0 24px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                        Hello {{ $user->name }}, the administrator has reviewed your application and requires further verification details before proceeding with your registration.
                    </p>
                    @if ($reason)
                        <div style="background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 12px; padding: 20px; margin-bottom: 24px;">
                            <p style="margin: 0 0 8px 0; font-size: 12px; font-weight: 700; color: #b45309; text-transform: uppercase; letter-spacing: 0.5px;">Administrator Message</p>
                            <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #78350f;">{{ $reason }}</p>
                        </div>
                    @endif
                    <p style="margin: 0 0 16px 0; font-size: 14px; line-height: 1.6; color: #475569;">
                        Please reply directly to this email or send the requested information to support to continue the verification process.
                    </p>
                @endif
            </td>
        </tr>
        <tr>
            <td style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 24px; text-align: center;">
                <p style="margin: 0; font-size: 12px; font-weight: 600; color: #475569;">Uplift Platform</p>
                <p style="margin: 8px 0 0 0; font-size: 11px; line-height: 1.4; color: #94a3b8;">
                    This is a transactional email regarding your Uplift account application status.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
