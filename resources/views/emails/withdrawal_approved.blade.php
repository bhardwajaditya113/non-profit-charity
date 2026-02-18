<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #28a745; color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9f9f9; padding: 30px; }
        .status-box { background: white; border: 2px solid #28a745; padding: 20px; margin: 20px 0; border-radius: 8px; }
        .amount { font-size: 32px; color: #28a745; font-weight: bold; }
        .footer { background: #333; color: #999; padding: 20px; text-align: center; font-size: 12px; border-radius: 0 0 10px 10px; }
        .timeline { margin: 20px 0; }
        .timeline-item { padding: 10px 0; border-left: 3px solid #28a745; padding-left: 20px; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ Withdrawal Approved!</h1>
        </div>
        <div class="content">
            <p>Dear {{ $user_name }},</p>
            
            <p>Your withdrawal request has been approved and is being processed.</p>
            
            <div class="status-box">
                <h3 style="margin-top: 0;">Withdrawal Details</h3>
                <p class="amount">${{ number_format($amount, 2) }}</p>
                
                <p><strong>Campaign:</strong> {{ $campaign_title }}</p>
                <p><strong>Request Date:</strong> {{ $request_date }}</p>
                <p><strong>Status:</strong> <span style="color: #28a745;">Approved & Processing</span></p>
                
                <div style="background: #f5f5f5; padding: 15px; border-radius: 5px; margin-top: 15px;">
                    <p style="margin: 5px 0;"><strong>Gross Amount:</strong> ${{ number_format($gross_amount, 2) }}</p>
                    <p style="margin: 5px 0;"><strong>Platform Fee ({{ $fee_percent }}%):</strong> -${{ number_format($platform_fee, 2) }}</p>
                    <p style="margin: 5px 0;"><strong>Net Amount:</strong> <strong style="color: #28a745;">${{ number_format($net_amount, 2) }}</strong></p>
                </div>
                
                <p style="margin-top: 15px;"><strong>Bank Details:</strong></p>
                <p style="font-size: 14px; color: #666;">
                    {{ $bank_name }}<br>
                    Account: ****{{ substr($account_number, -4) }}<br>
                    Name: {{ $account_holder }}
                </p>
            </div>
            
            <div class="timeline">
                <h4>What happens next?</h4>
                <div class="timeline-item">
                    <strong>Step 1:</strong> Request Approved ✓
                </div>
                <div class="timeline-item">
                    <strong>Step 2:</strong> Processing Transfer (1-2 business days)
                </div>
                <div class="timeline-item">
                    <strong>Step 3:</strong> Funds in Your Account (3-5 business days)
                </div>
            </div>
            
            <p><strong>Important:</strong></p>
            <ul>
                <li>Funds typically arrive within 3-5 business days</li>
                <li>You'll receive a confirmation email with transaction ID once completed</li>
                <li>Check your bank statement for the deposit</li>
                <li>Contact us if funds don't arrive within 7 business days</li>
            </ul>
            
            <p>Thank you for using our platform to make a difference!</p>
            
            <p>Best regards,<br>The Charity Team</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Charity Platform. All rights reserved.</p>
            <p>Questions? Contact us at finance@charity.org</p>
        </div>
    </div>
</body>
</html>
