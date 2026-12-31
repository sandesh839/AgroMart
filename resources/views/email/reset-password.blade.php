<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Link</title>
</head>
<body style="font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f8f9fa; padding: 40px; color: #333; line-height: 1.6;">

    <div style="max-width: 550px; background-color: #ffffff; margin: 0 auto; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">

        <h2 style="color: #222; text-align: center; margin-bottom: 20px; font-weight: 700;">Password Reset Request</h2>

        <p>Hello <strong>{{ $mailData['user']->name }}</strong>,</p>

        <p>We received a request to reset the password for your account. Click the secure button below to choose a new password. This link is only valid for a limited time.</p>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $mailData['resetUrl'] }}"
               style="background-color: #1a1a1a; color: #ffffff; padding: 12px 30px; font-weight: bold; text-decoration: none; border-radius: 5px; display: inline-block; box-shadow: 0 2px 5px rgba(0,0,0,0.15);">
                Reset Password
            </a>
        </div>

        <p style="font-size: 13px; color: #666;">If the button above does not work, copy and paste the following web address into your browser:</p>
        <p style="font-size: 12px; word-break: break-all; color: #0066cc;">{{ $mailData['resetUrl'] }}</p>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">

        <p style="font-size: 12px; color: #999; text-align: center; margin-bottom: 0;">
            If you did not request this modification, you can safely ignore this automated message. Your current password will remain completely secure.
        </p>
    </div>

</body>
</html>
