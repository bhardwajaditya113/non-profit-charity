<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 30px; }
        .subscription-box { background: white; border-left: 4px solid #667eea; padding: 20px; margin: 20px 0; border-radius: 5px; }
        .amount { font-size: 28px; color: #667eea; font-weight: bold; }
        .button { display: inline-block; background: #667eea; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background: #333; color: #999; padding: 20px; text-align: center; font-size: 12px; border-radius: 0 0 10px 10px; }
        .impact-stats { display: flex; justify-content: space-around; margin: 20px 0; }
        .stat { text-align: center; }
        .stat-number { font-size: 32px; color: #667eea; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Welcome to Monthly Giving!</h1>
        </div>
        <div class="content">
            <p>Dear {{ $donor_name }},</p>
            
            <p>Thank you for setting up a recurring donation! Your commitment to sustainable giving will make a lasting impact.</p>
            
            <div class="subscription-box">
                <h3 style="margin-top: 0;">Your Subscription Details</h3>
                <p class="amount">${{ number_format($amount, 2) }} / {{ $interval }}</p>
                
                @if($cause)
                <p><strong>Supporting:</strong> {{ $cause }}</p>
                @else
                <p><strong>Supporting:</strong> General Fund</p>
                @endif
                
                <p><strong>First Payment:</strong> {{ $first_payment_date }}</p>
                <p><strong>Next Billing:</strong> {{ $next_billing_date }}</p>
                <p><strong>Subscription ID:</strong> <code>{{ $subscription_id }}</code></p>
            </div>
            
            <h3>Your Annual Impact</h3>
            <div class="impact-stats">
                <div class="stat">
                    <div class="stat-number">{{ $annual_amount }}</div>
                    <p>Annual Giving</p>
                </div>
                <div class="stat">
                    <div class="stat-number">{{ $lives_impacted }}</div>
                    <p>Lives Impacted</p>
                </div>
                <div class="stat">
                    <div class="stat-number">{{ $meals_provided }}</div>
                    <p>Meals Provided</p>
                </div>
            </div>
            
            <p><strong>What's Included:</strong></p>
            <ul>
                <li>✓ Automatic monthly donations - hassle-free giving</li>
                <li>✓ Detailed impact reports every quarter</li>
                <li>✓ Exclusive updates from programs you support</li>
                <li>✓ Annual tax receipt for all donations</li>
                <li>✓ Cancel or modify anytime - no commitment required</li>
            </ul>
            
            <center>
                <a href="{{ $dashboard_url }}" class="button">Manage Subscription</a>
            </center>
            
            <p style="background: #fff3cd; padding: 15px; border-radius: 5px; border-left: 4px solid #ffc107;">
                <strong>Reminder:</strong> You can pause, resume, or cancel your subscription anytime from your dashboard. 
                Your card will be charged automatically on {{ $next_billing_date }}.
            </p>
            
            <p>Thank you for being a monthly donor!<br>The Charity Team</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Charity Platform. All rights reserved.</p>
            <p><a href="{{ $manage_url }}" style="color: #667eea;">Manage Subscription</a> | 
               <a href="{{ $contact_url }}" style="color: #667eea;">Contact Support</a></p>
        </div>
    </div>
</body>
</html>
