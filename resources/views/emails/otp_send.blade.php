<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Reset OTP</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f8; margin: 0; padding: 0;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <tr>
            <td style="padding: 20px; text-align: center; background: #2c3e50; border-radius: 10px 10px 0 0;">
                <h1 style="color: #ffffff; margin: 0;">CycleHevan</h1>
            </td>
        </tr>
        <tr>
            <td style="padding: 30px;">
                <h2 style="color: #2c3e50; margin-top: 0;">Password Reset Request</h2>
                <p style="color: #555; font-size: 15px; line-height: 1.6;">
                    Hello, <br><br>
                    We received a request to reset your password. Please use the OTP below to proceed with resetting your account.
                </p>

                <div style="margin: 30px 0; text-align: center;">
                    <span style="display: inline-block; font-size: 28px; font-weight: bold; color: #e74c3c; letter-spacing: 4px; padding: 15px 30px; background: #fceaea; border-radius: 8px;">
                        {{ $otp }}
                    </span>
                </div>

                <p style="color: #555; font-size: 15px; line-height: 1.6;">
                    If you did not request this, you can safely ignore this email.
                </p>

                <p style="margin-top: 30px; color: #777; font-size: 12px; text-align: center;">
                    © {{ date('Y') }} CycleHevan. All rights reserved.<br>
                    Made with ❤️ for bike lovers 🚴
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
