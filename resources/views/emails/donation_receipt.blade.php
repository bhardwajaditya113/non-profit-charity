<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #28a745; color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 30px; }
        .receipt-box { background: white; border: 2px solid #28a745; padding: 20px; margin: 20px 0; border-radius: 8px; }
        .amount { font-size: 36px; color: #28a745; font-weight: bold; text-align: center; margin: 20px 0; }
        .details { background: #f5f5f5; padding: 15px; border-radius: 5px; margin: 15px 0; }
        .button { display: inline-block; background: #28a745; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { background: #333; color: #999; padding: 20px; text-align: center; font-size: 12px; border-radius: 0 0 10px 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>❤️ Thank You for Your Donation!</h1>
        </div>
        <div class="content">
            <p>Dear {{ $donor_name }},</p>
            
            <p>Your generous donation has been received. Thank you for making a difference!</p>
            
            <div class="receipt-box">
                <h3 style="margin-top: 0;">Donation Receipt</h3>
                <div class="amount">${{ number_format($amount, 2) }}</div>
                
                <div class="details">
                    <p><strong>Transaction ID:</strong> {{ $transaction_id }}</p>
                    <p><strong>Date:</strong> {{ $date }}</p>
                    <p><strong>Campaign:</strong> {{ $campaign_title }}</p>
                    <p><strong>Payment Method:</strong> {{ ucfirst($payment_method) }}</p>
                    @if($platform_fee > 0)
                    <p><strong>Platform Fee:</strong> ${{ number_format($platform_fee, 2) }}</p>
                    @endif
                </div>
                
                <p style="font-size: 12px; color: #666; margin-top: 15px;">
                    This email serves as your donation receipt for tax purposes. 
                    Please keep it for your records. Tax ID: XX-XXXXXXX
                </p>
            </div>
            
            <p><strong>Your Impact:</strong></p>
            <p>{{ $impact_message ?? 'Your donation will help make a real difference in the lives of those we serve.' }}</p>
            
            @if($message)
            <p><strong>Your Message:</strong></p>
            <p style="font-style: italic; background: #f5f5f5; padding: 15px; border-left: 3px solid #28a745;">
                "{{ $message }}"
            </p>
            @endif
            
            <center>
                <a href="{{ $campaign_url }}" class="button">View Campaign Progress</a>
            </center>
            
            <p>With gratitude,<br>{{ $campaign_creator }} & The Charity Team</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Charity Platform. All rights reserved.</p>
            <p>Questions? Contact us at support@charity.org</p>
        </div>
    </div>
</body>
</html>
