<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Promotion - News Hive</title>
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
            background-color: #ec7d10;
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
        .success-box {
            background-color: #f0fdf4;
            border: 2px solid #86efac;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .success-text {
            font-size: 20px;
            font-weight: bold;
            color: #16a34a;
        }
        .button {
            display: inline-block;
            background-color: #ec7d10;
            color: #ffffff;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: bold;
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Congratulations!</h1>
        </div>
        
        <div class="content">
            <p>Hello {{ $user->name }},</p>
            
            <div class="success-box">
                <div class="success-text">You've been promoted to Administrator!</div>
            </div>
            
            <p>We're excited to inform you that you have been granted administrator privileges on News Hive.</p>
            
            <p>As an administrator, you now have access to enhanced features and responsibilities:</p>
            
            <strong>Your new privileges include:</strong>
            <ul>
                <li>Manage user accounts and permissions</li>
                <li>Review and handle user reports</li>
                <li>Moderate content across the platform</li>
                <li>Access administrative dashboard</li>
                <li>Manage tags and topics</li>
                <li>View platform analytics and statistics</li>
            </ul>
            
            <p>With these privileges comes the responsibility to maintain a safe, fair, and engaging community for all News Hive users.</p>
            
            <p style="text-align: center;">
                <a href="{{ url('/admin/users') }}" class="button" style="color: #ffffff !important; text-decoration: none;">Access Admin Dashboard</a>
            </p>
            
            <p>Best regards,<br>The News Hive Team</p>
        </div>
        
        <div class="footer">
            <p>This is an automated message, please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} News Hive. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
