<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #17a2b8; color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 30px; }
        .notification-box { background: white; border-left: 4px solid #17a2b8; padding: 20px; margin: 20px 0; border-radius: 5px; }
        .amount { font-size: 28px; color: #17a2b8; font-weight: bold; }
        .button { display: inline-block; background: #17a2b8; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background: #333; color: #999; padding: 20px; text-align: center; font-size: 12px; border-radius: 0 0 10px 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💰 New Donation Received!</h1>
        </div>
        <div class="content">
            <p>Dear {{ $campaign_owner }},</p>
            
            <p>Great news! Your campaign just received a new donation.</p>
            
            <div class="notification-box">
                <p><strong>Campaign:</strong> {{ $campaign_title }}</p>
                <p class="amount">${{ number_format($amount, 2) }}</p>
                @if(!$is_anonymous)
                <p><strong>From:</strong> {{ $donor_name }}</p>
                @else
                <p><strong>From:</strong> Anonymous Donor</p>
                @endif
                @if($message)
                <p><strong>Message:</strong></p>
                <p style="font-style: italic; background: #f5f5f5; padding: 10px; border-radius: 3px;">
                    "{{ $message }}"
                </p>
                @endif
            </div>
            
            <p><strong>Campaign Progress:</strong></p>
            <ul>
                <li>Total Raised: <strong>${{ number_format($total_raised, 2) }}</strong></li>
                <li>Goal: ${{ number_format($goal, 2) }}</li>
                <li>Progress: <strong>{{ $progress }}%</strong></li>
                <li>Number of Donors: {{ $donors_count }}</li>
            </ul>
            
            <center>
                <a href="{{ $campaign_url }}" class="button">View Campaign</a>
            </center>
            
            <p><strong>Keep the momentum going:</strong></p>
            <ul>
                <li>Thank your donor personally (if not anonymous)</li>
                <li>Share an update about your progress</li>
                <li>Post on social media to attract more donors</li>
            </ul>
            
            <p>Thank you for using our platform!<br>The Charity Team</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Charity Platform. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
