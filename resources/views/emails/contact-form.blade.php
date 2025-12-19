<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Submission - News Hive</title>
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
        .info-box {
            background-color: #fff7ed;
            border: 2px solid #fed7aa;
            border-radius: 6px;
            padding: 20px;
            margin: 20px 0;
        }
        .row {
            display: flex;
            flex-direction: row;
            margin-bottom: 5px;
            padding-bottom: 5px;
            border-bottom: 1px solid #fed7aa;
        }
        .info-label {
            font-weight: bold;
            color: #ec7d10;
            margin-bottom: 5px;
        }
        .info-value {
            color: #333;
        }
        .message-box {
            background-color: #f9fafb;
            border-left: 4px solid #ec7d10;
            padding: 10px;
            margin: 10px 0;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>New Contact Form Submission</h1>
        </div>
        
        <div class="content">
            <p>You have received a new message from the News Hive contact form:</p>
            
            <div class="row">
                <div class="info-label">From:&nbsp;</div>
                <div class="info-value">{{ $name }}</div>
            </div>
            
            <div class="row">
                <div class="info-label">Email:&nbsp;</div>
                <div class="info-value">{{ $email }}</div>
            </div>
            
            <div class="row">
                <div class="info-label">Subject:&nbsp;</div>
                <div class="info-value">{{ $subject }}</div>
            </div>
            
            <div class="info-label">Message:</div>
            <div class="message-box">{{ $messageContent }}</div>
            
            <p style="margin-top: 25px; color: #666; font-size: 14px;">
                <strong>Note:</strong> You can reply directly to this email to respond to {{ $name }}.
            </p>
        </div>
        
        <div class="footer">
            <p>This message was sent via the News Hive contact form.</p>
            <p>&copy; {{ date('Y') }} News Hive. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
