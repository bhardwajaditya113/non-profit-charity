<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 30px; }
        .button { display: inline-block; background: #667eea; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background: #333; color: #999; padding: 20px; text-align: center; font-size: 12px; border-radius: 0 0 10px 10px; }
        .campaign-box { background: white; border-left: 4px solid #667eea; padding: 15px; margin: 20px 0; border-radius: 5px; }
        .success { color: #28a745; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Campaign Approved!</h1>
        </div>
        <div class="content">
            <p>Dear {{ $user_name }},</p>
            
            <p class="success">Congratulations! Your fundraising campaign has been approved and is now live.</p>
            
            <div class="campaign-box">
                <h3>{{ $campaign_title }}</h3>
                <p><strong>Goal:</strong> ${{ number_format($goal_amount) }}</p>
                <p><strong>Category:</strong> {{ $category }}</p>
            </div>
            
            <p><strong>What's Next?</strong></p>
            <ul>
                <li>Share your campaign on social media</li>
                <li>Send personal messages to friends and family</li>
                <li>Post regular updates to keep donors engaged</li>
                <li>Thank your supporters personally</li>
            </ul>
            
            <center>
                <a href="{{ $campaign_url }}" class="button">View Your Campaign</a>
            </center>
            
            <p>Start sharing your campaign link:<br>
            <code style="background: #eee; padding: 5px 10px; border-radius: 3px;">{{ $campaign_url }}</code></p>
            
            <p>Best wishes,<br>The Charity Team</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Charity Platform. All rights reserved.</p>
            <p><a href="{{ $settings_url }}" style="color: #667eea;">Email Preferences</a></p>
        </div>
    </div>
</body>
</html>
