<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f7; margin: 0; padding: 0; }
        .wrapper { max-width: 560px; margin: 40px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #6366f1 0%, #818cf8 100%); padding: 36px 40px; text-align: center; }
        .header h1 { color: #ffffff; margin: 0; font-size: 22px; font-weight: 700; }
        .header p { color: rgba(255,255,255,0.85); margin: 6px 0 0; font-size: 14px; }
        .body { padding: 36px 40px; }
        .body p { color: #374151; font-size: 15px; line-height: 1.7; margin: 0 0 16px; }
        .btn-wrap { text-align: center; margin: 28px 0; }
        .btn { display: inline-block; background: #6366f1; color: #ffffff !important; text-decoration: none; padding: 14px 36px; border-radius: 8px; font-size: 15px; font-weight: 600; letter-spacing: 0.3px; }
        .note { background: #f9fafb; border-left: 4px solid #6366f1; border-radius: 4px; padding: 12px 16px; font-size: 13px; color: #6b7280; margin-top: 20px; }
        .footer { text-align: center; padding: 20px 40px; font-size: 12px; color: #9ca3af; border-top: 1px solid #f3f4f6; }
        .url-fallback { word-break: break-all; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h1>🔐 Password Reset Request</h1>
            <p>Digital Coupon Organizer</p>
        </div>
        <div class="body">
            <p>Hi <strong>{{ $user->name }}</strong>,</p>
            <p>We received a request to reset the password for your account. Click the button below to set a new password:</p>

            <div class="btn-wrap">
                <a href="{{ $resetUrl }}" class="btn">Reset My Password</a>
            </div>

            <div class="note">
                <strong>⏱ This link expires in 60 minutes.</strong><br>
                If you did not request a password reset, you can safely ignore this email — your password will not change.
            </div>

            <p style="margin-top:20px;font-size:13px;color:#6b7280;">
                If the button above doesn't work, copy and paste this URL into your browser:
            </p>
            <p class="url-fallback">{{ $resetUrl }}</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Digital Coupon Organizer. All rights reserved.
        </div>
    </div>
</body>
</html>
