<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Reset</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            background: #f5f5f5;
            padding: 20px;
        }
        .email-container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }
        .btn {
            display: inline-block;
            padding: 12px 20px;
            background: #4a90e2;
            color: white !important;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 15px;
        }
        .btn:hover {
            background: #357ab8;
        }
        p {
            margin: 10px 0;
            line-height: 1.6;
        }
    </style>
</head>
<body>

<div class="email-container">
    <h2>Password Reset Request</h2>

    <p>You requested to reset your password.</p>

    <p>Click the button below to reset it:</p>

    <a href="{{ $url }}" class="btn">Reset Password</a>

    <p>If the button doesn't work, copy and paste this link into your browser:</p>

    <p>{{ $url }}</p>

    <p>If you did not request a password reset, please ignore this message.</p>
</div>

</body>
</html>