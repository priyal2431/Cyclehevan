<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reply from {{ config('app.name') }}</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        h2 {
            color: #4e54c8;
            margin-bottom: 20px;
        }
        p {
            font-size: 16px;
            line-height: 1.5;
            color: #333333;
        }
        .footer {
            margin-top: 30px;
            font-size: 13px;
            color: #777777;
            text-align: center;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            background-color: #4e54c8;
            color: #fff !important;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reply from {{ config('app.name') }}</h2>
        <p>{{ $bodyMessage }}</p>
        <p>If you have further questions, feel free to reply to this email.</p>
        <a href="mailto:{{ $email ?? '' }}" class="btn">Reply</a>
        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </div>
</body>
</html>
