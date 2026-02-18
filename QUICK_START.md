# 🚀 QUICK START GUIDE

## System is Ready! ✅

### 🌐 Access Points

**Main Site**: http://localhost:8000
**Admin Panel**: http://localhost:8000/admin/login
**API Docs**: http://localhost:8000/api/documentation (if configured)

---

## 🔐 Default Credentials

### Admin Access
Check `database/seeders/AdminSeeder.php` for admin credentials, or create new admin:
```bash
php artisan tinker
>>> $admin = new App\Models\Admin();
>>> $admin->name = 'Admin';
>>> $admin->email = 'admin@charity.org';
>>> $admin->password = bcrypt('password123');
>>> $admin->save();
```

### Test User
Register at: http://localhost:8000/register

---

## 💳 Test Payment Details

### Stripe Test Cards
```
Success: 4242 4242 4242 4242
Declined: 4000 0000 0000 0002
Requires Auth: 4000 0025 0000 3155

Expiry: Any future date (e.g., 12/25)
CVC: Any 3 digits (e.g., 123)
ZIP: Any 5 digits (e.g., 12345)
```

### PayPal Sandbox
```
Use PayPal's test accounts from:
https://developer.paypal.com/dashboard/
```

---

## 🔥 Quick Commands

### Start Server
```bash
cd /home/labs/Desktop/infinityloop/non_profit_charity_website/charity_project
php artisan serve --host=0.0.0.0 --port=8000
```

### View Routes
```bash
php artisan route:list
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### View Logs
```bash
tail -f storage/logs/laravel.log
```

### Database Operations
```bash
# Fresh migration
php artisan migrate:fresh

# Seed data
php artisan db:seed --class=FundraiserSeeder

# Rollback
php artisan migrate:rollback
```

---

## 📂 Key Files & Locations

### Configuration
- Environment: `.env`
- Database: `database/database.sqlite`
- Routes: `routes/web.php`

### Controllers
- Front: `app/Http/Controllers/Front/FundraiserController.php`
- Admin: `app/Http/Controllers/Admin/AdminFundraiserController.php`
- User: `app/Http/Controllers/User/UserController.php`

### Views
- Public: `resources/views/front/fundraisers/`
- Admin: `resources/views/admin/fundraiser/`
- User: `resources/views/front/user/fundraiser/`

### Models
- Location: `app/Models/`
- Key Models: Fundraiser, FundraiserDonation, Withdrawal, RecurringDonation

### Uploads
- Base: `public/uploads/`
- Fundraisers: `public/uploads/fundraisers/`
- Photos: `public/uploads/fundraiser_photos/`

---

## 🧪 Testing Workflow

### 1. User Creates Fundraiser
```
1. Visit: http://localhost:8000/fundraiser/create
2. Fill form with campaign details
3. Upload photo
4. Submit → Status: PENDING
```

### 2. Admin Approves
```
1. Login: http://localhost:8000/admin/login
2. Go to Fundraisers → Manage
3. Click on pending campaign
4. Click "Approve" → Status: ACTIVE
5. Campaign now public
```

### 3. Public Donation
```
1. Visit: http://localhost:8000/fundraisers
2. Click campaign
3. Click "Donate Now"
4. Enter: $25
5. Use card: 4242 4242 4242 4242
6. Complete payment
7. See success page
```

### 4. User Withdraws Funds
```
1. Login as campaign creator
2. Go to "My Fundraisers"
3. Click "Withdraw Funds"
4. Enter amount and bank details
5. Submit → Status: PENDING
```

### 5. Admin Processes Withdrawal
```
1. Admin panel → Withdrawals
2. Review request
3. Approve → Status: PROCESSING
4. Add transaction ID
5. Complete → Status: COMPLETED
```

---

## 📊 Database Tables

### Core Fundraiser Tables
```
fundraisers                 - Main campaigns
fundraiser_categories       - Categories (Medical, Education, etc.)
fundraiser_donations        - One-time donations
fundraiser_updates          - Campaign updates
fundraiser_photos           - Additional photos
recurring_donations         - Subscription donations
withdrawals                 - Withdrawal requests
impact_statistics          - Live counter stats
trust_badges               - Trust indicators
financial_reports          - Transparency docs
```

---

## 🎨 Features Summary

### User Features
✅ Create & manage fundraisers
✅ Upload photos & documents
✅ Post campaign updates
✅ Withdraw raised funds
✅ Track donations
✅ Share on social media
✅ Dashboard analytics

### Donor Features
✅ Browse campaigns
✅ Search & filter
✅ Donate via Stripe/PayPal
✅ Recurring donations
✅ Anonymous donations
✅ Leave messages
✅ Track contributions

### Admin Features
✅ Approve/reject campaigns
✅ Manage categories
✅ Process withdrawals
✅ View analytics
✅ Feature campaigns
✅ Verify creators
✅ Mark urgent campaigns
✅ Financial reporting

---

## 🚨 Troubleshooting

### Server Won't Start
```bash
# Check if port 8000 is in use
lsof -i :8000

# Kill process if needed
kill -9 <PID>

# Restart server
php artisan serve
```

### Database Errors
```bash
# Reset database
rm database/database.sqlite
touch database/database.sqlite
php artisan migrate
php artisan db:seed --class=FundraiserSeeder
```

### Payment Not Working
```bash
# Check .env has keys
grep STRIPE .env
grep PAYPAL .env

# Clear config cache
php artisan config:clear
```

### Views Not Updating
```bash
# Clear view cache
php artisan view:clear

# Hard refresh browser
Ctrl + Shift + R (Windows/Linux)
Cmd + Shift + R (Mac)
```

### Permission Errors
```bash
# Fix storage permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## 📈 Monitoring

### Check System Health
```bash
# View recent logs
tail -n 50 storage/logs/laravel.log

# Check database size
ls -lh database/database.sqlite

# Monitor server output
# Watch terminal where server is running
```

### Performance Tips
- Enable query logging to find slow queries
- Use Laravel Debugbar for development
- Monitor memory usage in admin panel
- Check upload folder sizes regularly

---

## 🔄 Common Operations

### Add New Category
```
Admin Panel → Fundraisers → Categories → Add Category
- Name: "Disaster Relief"
- Slug: "disaster-relief"
- Icon: "fa-home"
- Status: Active
```

### Feature a Campaign
```
Admin Panel → Fundraisers → View Campaign → Toggle Featured
or
Click star icon in fundraiser list
```

### Generate Report
```
Admin Panel → Reports → Financial Reports
- Select date range
- Export as PDF/CSV
```

---

## 📞 Support Resources

### Documentation
- ARCHITECTURE.md - System design
- IMPLEMENTATION_GUIDE.md - Setup guide
- DEPLOYMENT_CHECKLIST.md - Production deploy
- TESTING_GUIDE.md - Full testing instructions

### Laravel Resources
- Docs: https://laravel.com/docs
- API: https://laravel.com/api
- Forums: https://laracasts.com/discuss

### Payment Gateway Docs
- Stripe: https://stripe.com/docs
- PayPal: https://developer.paypal.com/docs

---

## ✅ Pre-Launch Checklist

Before going live:
- [ ] Switch to production database (MySQL/PostgreSQL)
- [ ] Update payment gateway to live mode
- [ ] Configure real SMTP server
- [ ] Setup SSL certificate
- [ ] Enable cron jobs for recurring donations
- [ ] Configure backup strategy
- [ ] Setup monitoring (Sentry, New Relic)
- [ ] Load test with 100+ concurrent users
- [ ] Security audit
- [ ] Legal review (T&C, Privacy Policy)

---

**Status**: ✅ All Systems Operational
**Server**: http://localhost:8000
**Environment**: Development
**Database**: SQLite (local)

🎉 **Happy Testing!**
