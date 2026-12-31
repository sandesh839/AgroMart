<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Message Submission</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>You have received a new contact submission inquiry</h2>
    <p><strong>Sender Name:</strong> {{ $mailData['name'] }}</p>
    <p><strong>Sender Email Address:</strong> {{ $mailData['email'] }}</p>
    <p><strong>Subject Title:</strong> {{ $mailData['subject'] }}</p>
    <p><strong>Message Contents:</strong></p>
    <div style="background: #f4f4f4; padding: 15px; border-left: 4px solid #333;">
        {{ $mailData['message'] }}
    </div>
</body>
</html>
