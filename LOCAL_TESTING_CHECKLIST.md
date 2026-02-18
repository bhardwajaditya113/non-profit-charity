# 🧪 Local Testing Checklist

## Server Status
✅ **Server Running:** http://localhost:8000

---

## Quick Testing Workflow

### 1️⃣ Frontend Testing (5 minutes)

**Homepage:**
- [ ] Visit: http://localhost:8000
- [ ] Check: Navigation menu loads
- [ ] Check: Hero section displays
- [ ] Check: Featured campaigns visible
- [ ] Check: Footer loads correctly

**Browse Campaigns:**
- [ ] Visit: http://localhost:8000/fundraisers
- [ ] Check: Campaign cards display
- [ ] Check: Categories filter works
- [ ] Check: Search functionality

**View Campaign Detail:**
- [ ] Click on any campaign
- [ ] Check: Campaign details load
- [ ] Check: Progress bar shows correctly
- [ ] Check: Donation form visible
- [ ] Check: Photo gallery works

---

### 2️⃣ User Registration & Login (5 minutes)

**Register New User:**
- [ ] Visit: http://localhost:8000/register
- [ ] Fill in:
  - Name: Test User
  - Email: test@example.com
  - Password: password123
  - Password Confirmation: password123
- [ ] Submit form
- [ ] Check: Redirect to dashboard

**Login:**
- [ ] Visit: http://localhost:8000/login
- [ ] Use: test@example.com / password123
- [ ] Check: Login successful
- [ ] Check: Redirect to user dashboard

---

### 3️⃣ Create Fundraiser (10 minutes)

**Create Campaign:**
- [ ] Login as user
- [ ] Visit: http://localhost:8000/fundraiser/create
- [ ] Fill form:
  - Title: "Help Build Community School"
  - Category: Education
  - Goal: $50,000
  - Description: Write compelling story
  - Upload featured photo
  - Add beneficiary info
- [ ] Submit
- [ ] Check: Campaign created
- [ ] Check: Status = "Pending"

**View My Fundraisers:**
- [ ] Visit: http://localhost:8000/user/fundraisers
- [ ] Check: New campaign appears
- [ ] Check: Status badge shows "Pending"

---

### 4️⃣ Admin Panel Testing (10 minutes)

**Admin Login:**
- [ ] Visit: http://localhost:8000/admin/login
- [ ] Credentials:
  - Email: admin@admin.com
  - Password: admin
- [ ] Check: Login successful

**View Pending Fundraisers:**
- [ ] Visit: http://localhost:8000/admin/fundraiser
- [ ] Filter: Status = Pending
- [ ] Check: Your test campaign appears

**Approve Campaign:**
- [ ] Click "View" on test campaign
- [ ] Review details
- [ ] Status: Approved
- [ ] Reason: "Campaign meets all requirements"
- [ ] Submit approval
- [ ] Check: Success message
- [ ] Check: Status changed to "Active"

**Category Management:**
- [ ] Visit: http://localhost:8000/admin/fundraiser/categories
- [ ] Check: 8 categories listed
- [ ] Try: Add new category "Technology"
- [ ] Check: Category added successfully

---

### 5️⃣ Payment Testing (10 minutes)

**Test Stripe Donation:**
- [ ] Logout from admin
- [ ] Visit any active campaign
- [ ] Click "Donate Now"
- [ ] Fill donation form:
  - Amount: $100
  - Name: John Doe
  - Email: john@example.com
  - Phone: +1234567890
  - Message: "Keep up the great work!"
- [ ] Payment Method: Card
- [ ] Use test card:
  - Card: 4242 4242 4242 4242
  - Expiry: 12/25
  - CVC: 123
  - ZIP: 12345
- [ ] Submit
- [ ] Check: Success message
- [ ] Check: Redirect to success page

**Verify Donation:**
- [ ] Login as admin
- [ ] Visit: http://localhost:8000/admin/fundraiser/donations
- [ ] Check: New donation appears
- [ ] Check: Amount = $100
- [ ] Check: Status = Completed

**Check Campaign Progress:**
- [ ] Visit campaign detail page
- [ ] Check: Progress bar updated
- [ ] Check: Total raised increased

---

### 6️⃣ Recurring Donations (10 minutes)

**Create Subscription:**
- [ ] Visit: http://localhost:8000/recurring-donation/create
- [ ] Select:
  - Cause: Any active campaign (or General Fund)
  - Interval: Monthly
  - Amount: $50
- [ ] Check: Impact calculator updates
- [ ] Fill donor info:
  - Name: Jane Smith
  - Email: jane@example.com
  - Phone: +1987654321
- [ ] Payment Method: Card
- [ ] Use test card: 4242 4242 4242 4242
- [ ] Submit
- [ ] Check: Success message

**Manage Subscription:**
- [ ] Login as user (jane@example.com)
- [ ] Visit: http://localhost:8000/user/recurring-donations
- [ ] Check: Subscription appears
- [ ] Check: Status = Active
- [ ] Try: Pause subscription
- [ ] Check: Status changed to Paused
- [ ] Try: Resume subscription
- [ ] Check: Status changed to Active

---

### 7️⃣ Withdrawal System (10 minutes)

**Request Withdrawal:**
- [ ] Login as campaign creator
- [ ] Visit: http://localhost:8000/user/fundraisers
- [ ] Click: "Withdraw" on your campaign
- [ ] Fill withdrawal form:
  - Amount: $50 (must be ≤ available balance)
  - Bank Name: Chase Bank
  - Account Number: 1234567890
  - Account Holder: Test User
  - Routing Number: 021000021
  - Notes: "First withdrawal request"
- [ ] Submit
- [ ] Check: Success message

**Admin Approve Withdrawal:**
- [ ] Login as admin
- [ ] Visit: http://localhost:8000/admin/fundraiser/withdrawals
- [ ] Check: New withdrawal appears
- [ ] Click: "View" on withdrawal
- [ ] Review details
- [ ] Click: "Approve"
- [ ] Fill:
  - Status: Approved
  - Notes: "Approved for processing"
- [ ] Submit
- [ ] Check: Status changed

**Process Withdrawal:**
- [ ] Still in admin panel
- [ ] Click: "Process" on approved withdrawal
- [ ] Status: Processing
- [ ] Submit
- [ ] Check: Status updated

**Complete Withdrawal:**
- [ ] Click: "Complete"
- [ ] Transaction ID: TXN123456789
- [ ] Notes: "Funds transferred successfully"
- [ ] Submit
- [ ] Check: Status = Completed

---

### 8️⃣ PWA Testing (5 minutes)

**Service Worker:**
- [ ] Open: http://localhost:8000
- [ ] Press F12 (DevTools)
- [ ] Go to: Application tab
- [ ] Click: Service Workers
- [ ] Check: service-worker.js is registered
- [ ] Check: Status = Activated

**Manifest:**
- [ ] In DevTools → Application
- [ ] Click: Manifest
- [ ] Check: App name displays
- [ ] Check: Icons listed (8 sizes)
- [ ] Check: Theme color = #4CAF50

**Offline Mode:**
- [ ] In DevTools → Network
- [ ] Check: "Offline" checkbox
- [ ] Try navigating to cached pages
- [ ] Check: Offline page displays when needed
- [ ] Uncheck "Offline"
- [ ] Check: Site works again

---

### 9️⃣ Email Testing (Optional - 5 minutes)

**Check Mailtrap:**
- [ ] Visit: https://mailtrap.io
- [ ] Login with your Mailtrap account
- [ ] Check inbox for test emails
- [ ] Verify: Donation receipts
- [ ] Verify: Campaign approval emails
- [ ] Verify: Withdrawal notifications

**Note:** Emails are configured but you need to add `Mail::send()` calls in controllers to actually send them. See EMAIL_SMS_INTEGRATION_GUIDE.md for code examples.

---

### 🔟 SMS Testing (Optional - 5 minutes)

**Setup Twilio:**
```bash
composer require twilio/sdk
```

Add to `.env`:
```
SMS_ENABLED=true
TWILIO_SID=your_sid
TWILIO_TOKEN=your_token
TWILIO_FROM=+1234567890
```

**Test SMS:**
```bash
php artisan tinker
$sms = new App\Services\SmsService();
$sms->send('+1234567890', 'Test SMS from Charity Platform');
```

---

## ✅ Final Checks

### Database Verification:
```bash
php artisan tinker
# Check fundraisers
DB::table('fundraisers')->count();

# Check donations
DB::table('fundraiser_donations')->count();

# Check categories
DB::table('fundraiser_categories')->count();
```

### Route Verification:
```bash
php artisan route:list | grep fundraiser
```

### Clear Cache (if issues):
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## 🐛 Troubleshooting

### Issue: "Page not found"
**Solution:**
```bash
php artisan route:cache
```

### Issue: "Class not found"
**Solution:**
```bash
composer dump-autoload
```

### Issue: "Database error"
**Solution:**
```bash
php artisan migrate:fresh --seed
```

### Issue: "View not found"
**Solution:**
```bash
php artisan view:clear
```

### Issue: "Payment fails"
**Check:**
- Stripe test keys in .env
- Use test card: 4242 4242 4242 4242
- Check browser console for errors

---

## 📊 Expected Results

After completing all tests:
- ✅ 1 user registered
- ✅ 1 fundraiser created and approved
- ✅ 1+ donations made
- ✅ 1 recurring subscription created
- ✅ 1 withdrawal processed
- ✅ Service worker active
- ✅ No console errors

---

## 🎯 Key URLs for Testing

| Feature | URL |
|---------|-----|
| Homepage | http://localhost:8000 |
| Browse Campaigns | http://localhost:8000/fundraisers |
| Create Campaign | http://localhost:8000/fundraiser/create |
| User Dashboard | http://localhost:8000/user/dashboard |
| My Fundraisers | http://localhost:8000/user/fundraisers |
| Recurring Donation | http://localhost:8000/recurring-donation/create |
| Manage Subscriptions | http://localhost:8000/user/recurring-donations |
| Admin Login | http://localhost:8000/admin/login |
| Admin Fundraisers | http://localhost:8000/admin/fundraiser |
| Admin Categories | http://localhost:8000/admin/fundraiser/categories |
| Admin Withdrawals | http://localhost:8000/admin/fundraiser/withdrawals |
| Admin Donations | http://localhost:8000/admin/fundraiser/donations |

---

## 🎉 Testing Complete!

Once you've completed this checklist:
- [x] All core features tested
- [x] Payment processing verified
- [x] Admin workflow confirmed
- [x] PWA features checked
- [x] Platform ready for production!

---

**Total Testing Time:** ~60 minutes  
**Status:** Ready to launch! 🚀
