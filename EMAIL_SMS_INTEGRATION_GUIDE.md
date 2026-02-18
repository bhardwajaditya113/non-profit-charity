# 📧 Email & SMS Integration Guide

## Quick Start

This guide shows you exactly how to integrate email and SMS notifications into your controllers.

---

## Email Notifications

### 1. Donation Receipt Email

**When:** After successful donation (Stripe or PayPal)

**Location:** `app/Http/Controllers/Front/DonationController.php` (in your donateStripe method)

```php
use App\Mail\DonationReceiptMail;
use Illuminate\Support\Facades\Mail;

// After saving donation to database
$donation = Donation::create([...]);

// Send receipt to donor
Mail::to($request->email)->send(new DonationReceiptMail([
    'donor_name' => $request->name,
    'amount' => $request->amount,
    'transaction_id' => $donation->transaction_id,
    'date' => $donation->created_at->format('M d, Y'),
    'campaign_title' => $fundraiser->title,
    'payment_method' => 'stripe', // or 'paypal'
    'platform_fee' => $donation->amount * 0.029, // 2.9% Stripe fee
    'impact_message' => 'Your donation will help provide meals for 10 children for a month.',
    'message' => $request->message ?? null,
    'campaign_url' => route('fundraiser', $fundraiser->slug),
    'campaign_creator' => $fundraiser->user->name,
]));
```

### 2. Notification to Campaign Owner

**When:** After successful donation

**Location:** Same place as above

```php
use App\Mail\NewDonationNotificationMail;

// Send notification to campaign creator
Mail::to($fundraiser->user->email)->send(new NewDonationNotificationMail([
    'campaign_owner' => $fundraiser->user->name,
    'campaign_title' => $fundraiser->title,
    'amount' => $donation->amount,
    'donor_name' => $request->is_anonymous ? 'Anonymous' : $request->name,
    'is_anonymous' => $request->is_anonymous ?? false,
    'message' => $request->message ?? null,
    'total_raised' => $fundraiser->raised,
    'goal' => $fundraiser->goal,
    'progress' => ($fundraiser->raised / $fundraiser->goal) * 100,
    'donors_count' => $fundraiser->donations()->count(),
    'campaign_url' => route('fundraiser', $fundraiser->slug),
]));
```

### 3. Campaign Approval Email

**When:** Admin approves a fundraiser

**Location:** `app/Http/Controllers/Admin/AdminFundraiserController.php` (in approve method)

```php
use App\Mail\FundraiserApprovedMail;

public function approve(Request $request, $id)
{
    $fundraiser = Fundraiser::findOrFail($id);
    
    $fundraiser->status = 'Active';
    $fundraiser->reviewed_at = now();
    $fundraiser->reviewed_by = Auth::guard('admin')->user()->id;
    $fundraiser->review_notes = $request->notes;
    $fundraiser->save();
    
    // Send approval email
    Mail::to($fundraiser->user->email)->send(new FundraiserApprovedMail([
        'user_name' => $fundraiser->user->name,
        'campaign_title' => $fundraiser->title,
        'goal_amount' => $fundraiser->goal,
        'category' => $fundraiser->category->name,
        'campaign_url' => route('fundraiser', $fundraiser->slug),
        'settings_url' => route('user_settings'),
    ]));
    
    return redirect()->back()->with('success', 'Fundraiser approved successfully');
}
```

### 4. Withdrawal Approval Email

**When:** Admin approves withdrawal request

**Location:** `app/Http/Controllers/Admin/AdminFundraiserController.php` (in approveWithdrawal method)

```php
use App\Mail\WithdrawalApprovedMail;

public function approveWithdrawal(Request $request, $id)
{
    $withdrawal = FundraiserWithdrawal::findOrFail($id);
    
    $withdrawal->status = 'Approved';
    $withdrawal->approved_at = now();
    $withdrawal->approved_by = Auth::guard('admin')->user()->id;
    $withdrawal->admin_notes = $request->notes;
    $withdrawal->save();
    
    $fundraiser = $withdrawal->fundraiser;
    $platformFee = $withdrawal->amount * 0.05; // 5% fee
    $netAmount = $withdrawal->amount - $platformFee;
    
    // Send approval email
    Mail::to($fundraiser->user->email)->send(new WithdrawalApprovedMail([
        'user_name' => $fundraiser->user->name,
        'amount' => $withdrawal->amount,
        'campaign_title' => $fundraiser->title,
        'request_date' => $withdrawal->created_at->format('M d, Y'),
        'gross_amount' => $withdrawal->amount,
        'platform_fee' => $platformFee,
        'fee_percent' => 5,
        'net_amount' => $netAmount,
        'bank_name' => $withdrawal->bank_name,
        'account_number' => $withdrawal->account_number,
        'account_holder' => $withdrawal->account_holder_name,
    ]));
    
    return redirect()->back()->with('success', 'Withdrawal approved successfully');
}
```

### 5. Recurring Subscription Email

**When:** User creates a recurring donation subscription

**Location:** `app/Http/Controllers/Front/RecurringDonationController.php` (in store method)

```php
use App\Mail\RecurringSubscriptionCreatedMail;

// After creating Stripe subscription
$subscription = RecurringDonation::create([...]);

// Calculate annual impact
$multiplier = ['monthly' => 12, 'quarterly' => 4, 'yearly' => 1];
$annualAmount = $request->amount * $multiplier[$request->interval];
$livesImpacted = floor($annualAmount / 50);
$mealsProvided = floor($annualAmount / 5);

// Send confirmation email
Mail::to($request->email)->send(new RecurringSubscriptionCreatedMail([
    'donor_name' => $request->name,
    'amount' => $request->amount,
    'interval' => $request->interval,
    'cause' => $request->cause ? Fundraiser::find($request->cause)->title : null,
    'first_payment_date' => now()->format('M d, Y'),
    'next_billing_date' => now()->addMonths(1)->format('M d, Y'),
    'subscription_id' => $subscription->stripe_subscription_id,
    'annual_amount' => '$' . number_format($annualAmount),
    'lives_impacted' => $livesImpacted,
    'meals_provided' => $mealsProvided,
    'dashboard_url' => route('user_recurring_donations'),
    'manage_url' => route('user_recurring_donations'),
    'contact_url' => route('contact'),
]));
```

---

## SMS Notifications

### Setup

1. Install Twilio SDK:
```bash
composer require twilio/sdk
```

2. Add to `.env`:
```env
SMS_ENABLED=true
SMS_PROVIDER=twilio
TWILIO_SID=your_account_sid_here
TWILIO_TOKEN=your_auth_token_here
TWILIO_FROM=+1234567890
```

3. Get test credentials from [Twilio Console](https://www.twilio.com/console)

### 1. Donation SMS Notification

**When:** After successful donation

**Location:** `app/Http/Controllers/Front/DonationController.php`

```php
use App\Services\SmsService;

// After saving donation
$smsService = new SmsService();

// Notify campaign owner (if they have phone number)
if ($fundraiser->user->phone && $smsService->isEnabled()) {
    $smsService->sendDonationNotification(
        $fundraiser->user->phone,
        $fundraiser->title,
        $donation->amount
    );
}
```

### 2. Campaign Approval SMS

**When:** Admin approves fundraiser

**Location:** `app/Http/Controllers/Admin/AdminFundraiserController.php`

```php
use App\Services\SmsService;

// After approving fundraiser
$smsService = new SmsService();

if ($fundraiser->user->phone && $smsService->isEnabled()) {
    $smsService->sendCampaignApprovalNotification(
        $fundraiser->user->phone,
        $fundraiser->title
    );
}
```

### 3. Withdrawal Approval SMS

**When:** Admin approves withdrawal

**Location:** `app/Http/Controllers/Admin/AdminFundraiserController.php`

```php
use App\Services\SmsService;

// After approving withdrawal
$smsService = new SmsService();

if ($fundraiser->user->phone && $smsService->isEnabled()) {
    $smsService->sendWithdrawalApprovalNotification(
        $fundraiser->user->phone,
        $withdrawal->amount,
        $fundraiser->title
    );
}
```

### 4. Phone Verification SMS

**When:** User verifies phone number

**Location:** `app/Http/Controllers/Auth/RegisterController.php` or verification controller

```php
use App\Services\SmsService;

$smsService = new SmsService();
$code = rand(100000, 999999); // 6-digit code

// Store code in session or database
session(['verification_code' => $code, 'phone' => $request->phone]);

// Send SMS
if ($smsService->isEnabled()) {
    $smsService->sendVerificationCode($request->phone, $code);
}
```

### 5. Recurring Donation Reminder

**When:** 3 days before next billing (cron job)

**Location:** Create scheduled task in `app/Console/Kernel.php`

```php
protected function schedule(Schedule $schedule)
{
    // Run daily at 9 AM
    $schedule->call(function () {
        $upcomingSubscriptions = RecurringDonation::where('status', 'active')
            ->whereDate('next_billing_date', now()->addDays(3)->toDateString())
            ->get();
        
        $smsService = new SmsService();
        
        foreach ($upcomingSubscriptions as $subscription) {
            if ($subscription->user->phone && $smsService->isEnabled()) {
                $smsService->sendRecurringDonationReminder(
                    $subscription->user->phone,
                    $subscription->amount,
                    $subscription->next_billing_date->format('M d, Y')
                );
            }
        }
    })->daily()->at('09:00');
}
```

---

## Complete Integration Example

Here's a complete example showing email + SMS in one controller method:

```php
<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Fundraiser;
use App\Mail\DonationReceiptMail;
use App\Mail\NewDonationNotificationMail;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Stripe\Stripe;
use Stripe\Charge;

class DonationController extends Controller
{
    public function donateStripe(Request $request)
    {
        $request->validate([
            'fundraiser_id' => 'required|exists:fundraisers,id',
            'amount' => 'required|numeric|min:5',
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'message' => 'nullable|string|max:500',
            'is_anonymous' => 'nullable|boolean',
            'stripeToken' => 'required',
        ]);
        
        $fundraiser = Fundraiser::findOrFail($request->fundraiser_id);
        
        // Process Stripe payment
        Stripe::setApiKey(config('stripe.secret'));
        
        try {
            $charge = Charge::create([
                'amount' => $request->amount * 100, // Convert to cents
                'currency' => 'usd',
                'description' => 'Donation to: ' . $fundraiser->title,
                'source' => $request->stripeToken,
            ]);
            
            // Save donation
            $donation = Donation::create([
                'fundraiser_id' => $fundraiser->id,
                'user_id' => auth()->id(),
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'amount' => $request->amount,
                'transaction_id' => $charge->id,
                'payment_method' => 'stripe',
                'payment_status' => 'completed',
                'message' => $request->message,
                'is_anonymous' => $request->is_anonymous ?? false,
                'donor_ip' => $request->ip(),
            ]);
            
            // Update fundraiser raised amount
            $fundraiser->increment('raised', $request->amount);
            
            // Send email receipt to donor
            Mail::to($request->email)->send(new DonationReceiptMail([
                'donor_name' => $request->name,
                'amount' => $request->amount,
                'transaction_id' => $donation->transaction_id,
                'date' => $donation->created_at->format('M d, Y'),
                'campaign_title' => $fundraiser->title,
                'payment_method' => 'stripe',
                'platform_fee' => $request->amount * 0.029,
                'campaign_url' => route('fundraiser', $fundraiser->slug),
                'campaign_creator' => $fundraiser->user->name,
                'message' => $request->message,
            ]));
            
            // Send notification to campaign owner
            Mail::to($fundraiser->user->email)->send(new NewDonationNotificationMail([
                'campaign_owner' => $fundraiser->user->name,
                'campaign_title' => $fundraiser->title,
                'amount' => $donation->amount,
                'donor_name' => $request->is_anonymous ? 'Anonymous' : $request->name,
                'is_anonymous' => $request->is_anonymous ?? false,
                'message' => $request->message,
                'total_raised' => $fundraiser->raised,
                'goal' => $fundraiser->goal,
                'progress' => round(($fundraiser->raised / $fundraiser->goal) * 100),
                'donors_count' => $fundraiser->donations()->count(),
                'campaign_url' => route('fundraiser', $fundraiser->slug),
            ]));
            
            // Send SMS notification to campaign owner
            $smsService = new SmsService();
            if ($fundraiser->user->phone && $smsService->isEnabled()) {
                $smsService->sendDonationNotification(
                    $fundraiser->user->phone,
                    $fundraiser->title,
                    $donation->amount
                );
            }
            
            return redirect()->route('donation.success', $donation->id)
                ->with('success', 'Thank you for your donation!');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Payment failed: ' . $e->getMessage());
        }
    }
}
```

---

## Testing

### Email Testing (Mailtrap)

1. Already configured in `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

2. Check emails at [mailtrap.io](https://mailtrap.io)

3. Test command:
```bash
php artisan tinker
Mail::raw('Test email', function($msg) {
    $msg->to('test@example.com')->subject('Test');
});
```

### SMS Testing (Twilio)

1. Get test credentials from Twilio Console

2. Use Twilio test numbers:
   - From: Use your Twilio number
   - To: Use verified phone numbers in test mode

3. Test command:
```bash
php artisan tinker
$sms = new App\Services\SmsService();
$sms->send('+1234567890', 'Test SMS from charity platform');
```

---

## Error Handling

### Email Errors

```php
try {
    Mail::to($email)->send(new DonationReceiptMail($data));
} catch (\Exception $e) {
    \Log::error('Email failed: ' . $e->getMessage());
    // Don't fail the transaction, just log the error
}
```

### SMS Errors

```php
$smsService = new SmsService();
if ($smsService->isEnabled()) {
    try {
        $smsService->sendDonationNotification($phone, $title, $amount);
    } catch (\Exception $e) {
        \Log::error('SMS failed: ' . $e->getMessage());
        // Continue without SMS
    }
}
```

---

## Production Checklist

### Email
- [ ] Update `.env` with production SMTP settings (SendGrid, Mailgun, SES)
- [ ] Set `MAIL_FROM_ADDRESS` to your domain email
- [ ] Test all 5 email templates
- [ ] Configure SPF and DKIM records
- [ ] Monitor email delivery rates

### SMS
- [ ] Upgrade Twilio account from trial
- [ ] Purchase phone number
- [ ] Enable SMS for your region
- [ ] Set `SMS_ENABLED=true` in production
- [ ] Test SMS delivery
- [ ] Monitor SMS costs

### PWA
- [ ] Generate app icons (all 8 sizes)
- [ ] Test install prompt on mobile
- [ ] Test offline functionality
- [ ] Test push notifications (requires HTTPS)
- [ ] Register for Web Push certificates

---

## Support

If you need help:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Check Twilio logs in Twilio Console
3. Check Mailtrap inbox for email delivery
4. Use `php artisan queue:work` for queued emails

---

**Ready to integrate!** 🚀 Follow the examples above to add email and SMS notifications throughout your application.
