<!DOCTYPE html>
<html>
<head>
    <title>Password Reset</title>
</head>
<body>
    <h2>Password Reset Request</h2>

    <p>Hello,</p>
    <p>We received a request to reset your password.</p>

    <p>Your 6-digit OTP is:</p>
    <h3 style="color: #2c3e50;">{{ $otp }}</h3>

    <p>This OTP is valid for <strong>5 minutes</strong>.</p>

    <p>Click the link below to verify and reset your password:</p>
    <a href="{{ $resetLink }}" style="display:inline-block;padding:10px 15px;background:#3490dc;color:white;text-decoration:none;border-radius:5px;">
        Reset Password
    </a>

    <p>If you didn’t request this, please ignore this email.</p>
</body>
</html>
