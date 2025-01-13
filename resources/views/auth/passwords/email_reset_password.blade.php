<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f7;
            color: #51545e;
            margin: 0;
            padding: 0;
            width: 100%;
        }

        .email-wrapper {
            width: 100%;
            padding: 20px;
            background-color: #f4f4f7;
        }

        .email-content {
            width: 100%;
            max-width: 600px;
            background-color: #ffffff;
            margin: 0 auto;
            border-radius: 8px;
            padding: 20px;
        }

        .email-header {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid #eaeaec;
        }

        .email-header h1 {
            margin: 0;
            font-size: 24px;
            color: #333333;
        }

        .email-body {
            padding: 20px;
        }

        .email-body p {
            font-size: 16px;
            line-height: 1.5;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 20px 0;
            font-size: 16px;
            color: #ffffff;
            background-color: #3869d4;
            border-radius: 5px;
            text-decoration: none;
            text-align: center;
        }

        .email-footer {
            text-align: center;
            padding: 20px;
            font-size: 14px;
            color: #a8aaaf;
        }

        .email-footer p {
            margin: 0;
        }
    </style>
</head>

<body>
    <div class="email-wrapper">
        <div class="email-content">
            <div class="email-header">
                <h1>Password Reset Request</h1>
            </div>
            <div class="email-body">
                <p>Hello,</p>
                <p>You are receiving this email because we received a password reset request for your account.</p>
                @if (session('resent'))
                <p class="alert alert-success" role="alert">
                    {{ __('A fresh verification link has been sent to your email address.') }}
                </p>
                @endif
                <p>
                    <a href="{{ url('resetpassword')}}/{{$token }}" class="btn" style="color: #fff !important;">Reset Password</a>
                </p>
                <p>If you did not request a password reset, no further action is required.</p>
            </div>
            <div class="email-footer">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>

</html>
