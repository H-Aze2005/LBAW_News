<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Notification - News Hive</title>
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
        }
        .alert-text {
            font-size: 18px;
            font-weight: bold;
            color: #dc2626;
            margin-bottom: 10px;
        }
        .info-box {
            background-color: #f9fafb;
            border-left: 4px solid #dc2626;
            padding: 15px;
            margin: 20px 0;
        }
        .info-label {
            font-weight: bold;
            color: #dc2626;
            margin-bottom: 5px;
        }
        .info-value {
            color: #333;
            word-wrap: break-word;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background-color: #f97316;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 20px;
            font-weight: bold;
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
            <h1>Report Notification</h1>
        </div>
        
        <div class="content">
            @if($targetType === 'article')
                <div class="alert-box">
                    <div class="alert-text">Your article has been reported</div>
                    <p style="margin: 0; color: #666;">
                        One of your articles has been flagged by a community member for review.
                    </p>
                </div>

                <p>Hello {{ $article->author->name ?? 'Author' }},</p>
                
                <p>
                    We wanted to inform you that your article "<strong>{{ $article->title }}</strong>" has been reported by a member of our community.
                </p>

                <div class="info-box">
                    <div class="info-label">Reported Article:</div>
                    <div class="info-value">{{ $article->title }}</div>
                </div>

                <div class="info-box">
                    <div class="info-label">Report Reason:</div>
                    <div class="info-value">{{ $reportSummary }}</div>
                </div>

            @else
                <div class="alert-box">
                    <div class="alert-text">Your profile has been reported</div>
                    <p style="margin: 0; color: #666;">
                        Your user profile has been flagged by a community member for review.
                    </p>
                </div>

                <p>Hello {{ $reportedUser->name ?? 'User' }},</p>
                
                <p>
                    We wanted to inform you that your profile has been reported by a member of our community.
                </p>

                <div class="info-box">
                    <div class="info-label">Report Reason:</div>
                    <div class="info-value">{{ $reportSummary }}</div>
                </div>
            @endif

            <p style="margin-top: 25px;">
                <strong>Important:</strong> This is an automated notification. If you believe this report was made in error or have questions, please contact our support team.
            </p>
        </div>
        
        <div class="footer">
            <p>This is an automated notification from News Hive.</p>
            <p>&copy; {{ date('Y') }} News Hive. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
