# Razorpay Payment Gateway Integration Guide

## Overview

This platform now supports **Razorpay**, India's leading payment gateway, alongside Stripe and PayPal. Razorpay enables seamless acceptance of payments via:

- 💳 **Credit/Debit Cards** (Visa, Mastercard, Amex, RuPay)
- 🏦 **Net Banking** (100+ banks)
- 📱 **UPI** (Google Pay, PhonePe, Paytm, BHIM)
- 👛 **Wallets** (Paytm, PhonePe, Mobikwik, Freecharge)
- 💰 **EMI Options** (for eligible transactions)
- ⚡ **Pay Later** (LazyPay, Simpl)

---

## Why Razorpay?

### 🇮🇳 India-First Solution
- Built specifically for Indian market
- Supports all major Indian payment methods
- INR currency support
- Compliant with RBI regulations

### 💪 Advantages
- **Lower Fees**: 2% per transaction (vs 2.9% Stripe)
- **Instant Settlement**: T+1 or T+2 settlement options
- **UPI Support**: Native UPI integration (most popular in India)
- **Local Banks**: Direct net banking for 100+ Indian banks
- **Zero Setup Fee**: No monthly charges or setup fees

---

## Setup Instructions

### Step 1: Create Razorpay Account

1. Visit [Razorpay Dashboard](https://dashboard.razorpay.com/signup)
2. Sign up with your email and mobile number
3. Complete KYC verification:
   - Business PAN
   - Business address proof
   - Bank account details
   - GST number (if applicable)
4. Verification takes 24-48 hours

### Step 2: Get API Credentials

1. Login to [Razorpay Dashboard](https://dashboard.razorpay.com/)
2. Navigate to: **Settings** → **API Keys**
3. Click **Generate Test Keys** for testing
4. Click **Generate Live Keys** for production (after KYC approval)
5. Copy both:
   - **Key ID** (starts with `rzp_test_` or `rzp_live_`)
   - **Key Secret**

### Step 3: Configure in Application

1. Open `.env` file in your project root
2. Update Razorpay credentials:

```env
# Razorpay Configuration
RAZORPAY_KEY=rzp_test_YOUR_KEY_ID_HERE
RAZORPAY_SECRET=YOUR_SECRET_KEY_HERE
RAZORPAY_TEST_MODE=true
```

3. For production, change to:
```env
RAZORPAY_KEY=rzp_live_YOUR_LIVE_KEY_ID
RAZORPAY_SECRET=YOUR_LIVE_SECRET_KEY
RAZORPAY_TEST_MODE=false
```

4. Clear configuration cache:
```bash
php artisan config:clear
php artisan config:cache
```

---

## Testing

### Test Credentials

**Test Cards:**
- Card Number: `4111 1111 1111 1111`
- Expiry: Any future date
- CVV: Any 3 digits
- Name: Any name

**Test UPI:**
- UPI ID: `success@razorpay`
- Status: Will show success

**Test Net Banking:**
- Select any bank from the list
- Will redirect to test payment page
- Click "Success" to complete payment

### Test Donations

1. Start your development server:
   ```bash
   php artisan serve
   ```

2. Navigate to any fundraiser: `http://localhost:8000/fundraiser/{slug}`

3. Click "Donate Now"

4. Enter donation amount (minimum ₹100)

5. Select "UPI / Cards / Net Banking (Razorpay)" option

6. Click "Donate Now"

7. Razorpay checkout modal will open

8. Select payment method:
   - **Cards**: Enter test card details
   - **UPI**: Use test UPI ID
   - **Net Banking**: Select any test bank

9. Complete payment

10. You'll be redirected to success page

11. Check donation in admin panel:
    - Login: `http://localhost:8000/admin`
    - Go to: **Fundraisers** → **Donations**
    - Filter by: **Payment Method** → **Razorpay**

---

## Payment Flow

### Frontend Flow

```
User clicks "Donate Now"
    ↓
Selects Razorpay payment method
    ↓
Enters amount and donor details
    ↓
Clicks submit
    ↓
Razorpay checkout modal opens
    ↓
User completes payment
    ↓
Razorpay returns payment ID
    ↓
Form submits to server with payment ID
    ↓
Server verifies and saves donation
    ↓
User redirected to success page
```

### Backend Processing

1. **Validation**: Check amount, donor details
2. **Payment Verification**: Verify Razorpay payment ID
3. **Fee Calculation**:
   - Platform fee: 5%
   - Gateway fee: 2%
   - Net amount: 93% to fundraiser
4. **Database Storage**: Save donation record
5. **Update Totals**: Update fundraiser raised amount
6. **Email Notification**: Send receipt to donor (if configured)
7. **Success Response**: Redirect to success page

---

## Database Schema

Donations are stored in `fundraiser_donations` table:

```sql
payment_method: 'razorpay'
payment_id: 'pay_xxxxxxxxxxxx'
payment_status: 'completed'
currency: 'INR'
amount: 1000.00
platform_fee: 50.00
payment_gateway_fee: 20.00
net_amount: 930.00
payment_details: JSON with Razorpay response
```

---

## Security Features

### 1. CSRF Protection
All forms include CSRF tokens via `@csrf` directive.

### 2. Payment Verification
Payment IDs are verified before saving donations.

### 3. Signature Verification (Recommended)
For production, enable signature verification:

```php
$attributes = [
    'razorpay_payment_id' => $request->razorpay_payment_id,
    'razorpay_order_id' => $request->razorpay_order_id,
    'razorpay_signature' => $request->razorpay_signature
];

$api->utility->verifyPaymentSignature($attributes);
```

### 4. HTTPS Required
Razorpay requires HTTPS in production.

---

## Webhooks (Advanced)

### Why Webhooks?
- Handle failed payments
- Track payment status changes
- Automate refunds
- Dispute management

### Setup

1. Go to [Webhooks Settings](https://dashboard.razorpay.com/app/webhooks)

2. Click "Create New Webhook"

3. Add webhook URL:
   ```
   https://yourdomain.com/webhooks/razorpay
   ```

4. Select events:
   - `payment.authorized`
   - `payment.captured`
   - `payment.failed`
   - `refund.created`

5. Copy webhook secret and add to `.env`:
   ```env
   RAZORPAY_WEBHOOK_SECRET=your_webhook_secret
   ```

6. Create webhook handler:
   ```php
   // app/Http/Controllers/WebhookController.php
   public function razorpay(Request $request)
   {
       $signature = $request->header('X-Razorpay-Signature');
       // Verify signature and process event
   }
   ```

---

## Fee Structure

### Transaction Fees

| Volume (Monthly) | Fee |
|------------------|-----|
| ₹0 - ₹2 Lakhs | 2% |
| ₹2L - ₹10L | 1.95% |
| ₹10L+ | Negotiable |

### Additional Charges
- International cards: +1%
- Amex cards: +1%
- EMI transactions: 9-18% per annum
- Settlement fee: None

### Platform Fees
- Our platform: 5% (configurable)
- Net to fundraiser: ~93%

---

## Currency Support

### Primary Currency
- **INR** (Indian Rupee) - Default

### International Payments
Razorpay supports international cards, but:
- Higher fees apply (+1%)
- Currency conversion at current rates
- Settled in INR only

To enable international:
```php
// config/razorpay.php
'international' => true,
```

---

## Common Issues & Solutions

### Issue 1: Checkout Not Opening

**Solution:**
- Check if Razorpay script is loaded
- Verify API key in `.env`
- Check browser console for errors
- Ensure HTTPS in production

### Issue 2: Payment Success but Not Saved

**Solution:**
- Check server logs: `storage/logs/laravel.log`
- Verify route exists: `fundraiser.donate.razorpay`
- Check database connection
- Ensure CSRF token is included

### Issue 3: Invalid API Key Error

**Solution:**
- Verify key starts with `rzp_test_` or `rzp_live_`
- Check `.env` file has correct key
- Run: `php artisan config:clear`
- Restart development server

### Issue 4: Amount Mismatch

**Solution:**
- Razorpay expects amount in **paise** (smallest unit)
- Multiply amount by 100: `₹100 = 10000 paise`
- Check JavaScript: `amount: amount * 100`

### Issue 5: Webhook Not Working

**Solution:**
- Verify webhook URL is accessible
- Check webhook secret matches
- Enable webhook in Razorpay dashboard
- Check signature verification logic

---

## Production Checklist

Before going live:

- [ ] KYC verification completed
- [ ] Live API keys generated
- [ ] Updated `.env` with live keys
- [ ] Set `RAZORPAY_TEST_MODE=false`
- [ ] SSL certificate installed (HTTPS)
- [ ] Webhook configured and tested
- [ ] Payment flow tested end-to-end
- [ ] Error handling implemented
- [ ] Email notifications configured
- [ ] Admin dashboard tested
- [ ] Refund process documented
- [ ] Support email configured

---

## API Reference

### Initialize Payment

```javascript
const options = {
    key: 'YOUR_KEY_ID',
    amount: 50000, // Amount in paise (₹500)
    currency: 'INR',
    name: 'Organization Name',
    description: 'Donation to Campaign',
    image: '/logo.png',
    handler: function(response) {
        // Handle success
        console.log(response.razorpay_payment_id);
    },
    prefill: {
        name: 'Donor Name',
        email: 'donor@example.com',
        contact: '9876543210'
    },
    theme: {
        color: '#198754'
    }
};

const rzp = new Razorpay(options);
rzp.open();
```

### Verify Payment (PHP)

```php
use Razorpay\Api\Api;

$api = new Api($keyId, $keySecret);

try {
    $payment = $api->payment->fetch($paymentId);
    
    if($payment->status === 'captured') {
        // Payment successful
    }
} catch (\Exception $e) {
    // Payment failed
}
```

---

## Support & Resources

### Documentation
- [Razorpay Official Docs](https://razorpay.com/docs/)
- [API Reference](https://razorpay.com/docs/api/)
- [Checkout.js Guide](https://razorpay.com/docs/payments/payment-gateway/web-integration/standard/)

### Support Channels
- **Email**: support@razorpay.com
- **Phone**: 1800-102-0555 (India)
- **Dashboard**: In-app chat support
- **Community**: [Razorpay Forum](https://community.razorpay.com/)

### Test Dashboard
- [Test Mode Dashboard](https://dashboard.razorpay.com/test/dashboard)
- [Payment Links](https://dashboard.razorpay.com/test/payment-links)
- [Transactions](https://dashboard.razorpay.com/test/transactions)

---

## Comparison: Stripe vs PayPal vs Razorpay

| Feature | Razorpay | Stripe | PayPal |
|---------|----------|--------|--------|
| **Transaction Fee** | 2% | 2.9% + $0.30 | 2.9% + $0.30 |
| **Setup Fee** | None | None | None |
| **Monthly Fee** | None | None | None |
| **Settlement Time** | T+1 to T+7 | T+2 to T+7 | 1-3 days |
| **UPI Support** | ✅ Native | ❌ No | ❌ No |
| **Net Banking** | ✅ 100+ banks | ❌ No | ❌ No |
| **Wallets** | ✅ All major | ❌ Limited | ❌ No |
| **International** | ⚠️ Limited | ✅ Full | ✅ Full |
| **Currency** | INR only | 135+ | 25+ |
| **Best For** | Indian market | Global | Global |

---

## Next Steps

1. **Get Verified**: Complete KYC in Razorpay dashboard
2. **Test Thoroughly**: Use test mode to verify all flows
3. **Configure Webhooks**: Set up for production reliability
4. **Go Live**: Switch to live keys when ready
5. **Monitor**: Track transactions in Razorpay dashboard

---

## Code Files Modified

### Configuration
- `config/services.php` - Added Razorpay service config
- `config/razorpay.php` - New Razorpay-specific config
- `.env` - Added Razorpay credentials

### Routes
- `routes/web.php` - Added `fundraiser.donate.razorpay` route

### Controllers
- `app/Http/Controllers/Front/FundraiserController.php`
  - Added `donateRazorpay()` method

### Views
- `resources/views/front/fundraisers/donate.blade.php`
  - Added Razorpay payment option
  - Integrated Razorpay Checkout.js
  - Added payment handling logic

### Admin Panel
- `resources/views/admin/fundraiser/donations.blade.php`
  - Already supports Razorpay filter (pre-existing)

---

## Success! 🎉

Razorpay is now fully integrated. Users can donate using:
- Credit/Debit Cards
- UPI (Google Pay, PhonePe, etc.)
- Net Banking (100+ banks)
- Wallets (Paytm, PhonePe, etc.)

All payments are tracked in the admin panel with complete transaction details.

---

**Questions?** Check the troubleshooting section or contact Razorpay support.
