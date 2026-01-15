<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Best Jewellers - OTP Verification</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 30px;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            max-height: 60px;
        }

        .otp-box {
            font-size: 24px;
            font-weight: bold;
            background: #fff3cd;
            border: 1px dashed #ffc107;
            color: #856404;
            padding: 15px;
            text-align: center;
            border-radius: 8px;
            margin: 20px 0;
        }

        .footer {
            font-size: 13px;
            color: #888;
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>

<body>

    <div class="email-container">
        <!-- Logo -->
        {{-- <div class="logo">
            <img src="http://127.0.0.1:8000/admin/assets/img/kaiadmin/jww.jpg" alt="Best Jewellers Logo">
        </div> --}}

        <!-- Message -->
        <h4 class="text-center text-primary">OTP Verification</h4>
        <p>Dear Customer,</p>
        <p>To proceed with your password reset request, please use the following OTP:</p>

        <!-- OTP Code -->
        <div class="otp-box">
            {{ $otp }}
        </div>

        <p>This OTP is valid for <strong>5 minutes</strong>. Please do not share it with anyone.</p>

        <p>If you did not request this, please ignore this email.</p>

        <!-- Footer -->
        <div class="footer">
            &copy; {{ date('Y') }} Best Jewellers. All rights reserved.
        </div>
    </div>

</body>

</html>
