<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Blocked - News Hive</title>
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
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            background-color: #dc2626;
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px 20px;
        }
        .content p {
            margin: 0 0 15px;
        }
        .alert-box {
            background-color: #fef2f2;
            border: 2px solid #fca5a5;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .alert-text {
            font-size: 18px;
            font-weight: bold;
            color: #dc2626;
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }
        .info-box {
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 15px;
            margin: 20px 0;
            color: #1e40af;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Account Status Update</h1>
        </div>
        
        <div class="content">
            <p>Hello {{ $user->name }},</p>
            
            <div class="alert-box">
                <div class="alert-text">Your account has been blocked</div>
            </div>
            
            <p>Your News Hive account has been temporarily blocked due to violations of our community guidelines.</p>
            
            @if(isset($reason) && $reason)
            <div class="info-box">
                <strong>Reason:</strong> {{ $reason }}
            </div>
            @endif
            
            <p>During this period, you will not be able to:</p>
            <ul>
                <li>Log in to your account</li>
                <li>Post or edit articles</li>
                <li>Comment on articles</li>
                <li>Interact with other users</li>
            </ul>
            
            <p>If you believe this action was taken in error or would like to appeal this decision, please contact our support team.</p>
            
            <p>Best regards,<br>The News Hive Team</p>
        </div>
        
        <div class="footer">
            <p>This is an automated message, please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} News Hive. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
