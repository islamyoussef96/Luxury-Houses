<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px solid #1a47c2;
        }
        .header h1 {
            color: #1a47c2;
            margin: 0;
        }
        .content {
            padding: 30px 0;
        }
        .password-box {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            margin: 20px 0;
            border: 2px dashed #1a47c2;
        }
        .password-box .password {
            font-size: 24px;
            font-weight: bold;
            color: #1a47c2;
            letter-spacing: 2px;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #666;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #1a47c2;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .warning {
            background-color: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #ffc107;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Password Reset</h1>
        </div>
        
        <div class="content">
            <p>Hello {{ $user->name ?? 'User' }},</p>
            
            <p>We received a request to reset your password for your Luxury Vacation Homes account.</p>
            
            <p>Your new temporary password is:</p>
            
            <div class="password-box">
                <div class="password">{{ $newPassword }}</div>
            </div>
            
            <div class="warning">
                <strong>⚠️ Important:</strong> Please change this password immediately after logging in for security reasons.
            </div>
            
            <p>If you did not request a password reset, please contact us immediately at info@vakantiehuisfrankrijkzwembad.nl</p>
            
            <p style="text-align: center; color: #e8e8e8; font-weight: bold;">
                <a href="{{ url('/login') }}" class="button">Login to Your Account</a>
            </p>
            
            <p>Best regards,<br>
            <strong>Luxury Vacation Homes Team</strong></p>
        </div>
        
        <div class="footer">
            <p>This is an automated email, please do not reply directly to this message.</p>
            <p>&copy; {{ date('Y') }} Luxury Vacation Homes. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
