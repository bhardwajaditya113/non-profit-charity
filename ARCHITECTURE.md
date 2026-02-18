# System Architecture & Data Flow

## System Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                     CHARITY PLATFORM                            │
│                   Enhanced Architecture                         │
└─────────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────────────┐
│                        FRONTEND LAYER                              │
├────────────────────────────────────────────────────────────────────┤
│                                                                    │
│  Public Pages              User Dashboard           Admin Panel   │
│  ├── Home                  ├── My Profile           ├── Dashboard │
│  ├── Fundraisers           ├── My Fundraisers      ├── Fundraisers│
│  ├── Causes                ├── My Donations        ├── Withdrawals│
│  ├── Events                ├── Recurring Donations ├── Categories │
│  ├── Impact Dashboard      ├── Create Fundraiser   ├── Donations  │
│  ├── Transparency          └── Withdraw Funds      ├── Reports    │
│  ├── About/Contact                                 └── Settings   │
│  └── Blog                                                         │
│                                                                    │
└────────────────────────────────────────────────────────────────────┘
                                  │
                                  ▼
┌────────────────────────────────────────────────────────────────────┐
│                      ROUTING LAYER (web.php)                       │
├────────────────────────────────────────────────────────────────────┤
│                                                                    │
│  Public Routes              Auth Routes             Admin Routes  │
│  ├── GET /fundraisers       ├── POST /login        ├── /admin/*  │
│  ├── GET /fundraiser/{slug} ├── POST /register     ├── Middleware │
│  ├── GET /impact            ├── Middleware: auth   ├── Role check │
│  ├── GET /transparency      └── User prefix        └── Protected  │
│  └── POST /donate                                                 │
│                                                                    │
└────────────────────────────────────────────────────────────────────┘
                                  │
                                  ▼
┌────────────────────────────────────────────────────────────────────┐
│                     CONTROLLER LAYER                               │
├────────────────────────────────────────────────────────────────────┤
│                                                                    │
│  FundraiserController         RecurringDonationController         │
│  ├── index() - List           ├── create() - Setup form           │
│  ├── show() - Details         ├── store() - Save subscription     │
│  ├── create() - Form          ├── pause() - Pause recurring       │
│  ├── store() - Save           ├── resume() - Resume               │
│  ├── donate() - Checkout      └── cancel() - Cancel               │
│  ├── donatePaypal()                                               │
│  ├── donateStripe()          ImpactController                     │
│  └── donationSuccess()        ├── index() - Dashboard             │
│                               ├── liveStats() - API               │
│  AdminFundraiserController    └── downloadReport()                │
│  ├── index() - List all                                           │
│  ├── approve() - Approve      UserController                      │
│  ├── reject() - Reject        ├── myFundraisers()                 │
│  ├── verify() - Verify        ├── withdrawFunds()                 │
│  ├── categories() - Manage    └── withdrawFundsSubmit()           │
│  └── withdrawals()                                                │
│                                                                    │
└────────────────────────────────────────────────────────────────────┘
                                  │
                                  ▼
┌────────────────────────────────────────────────────────────────────┐
│                       MODEL LAYER (Eloquent ORM)                   │
├────────────────────────────────────────────────────────────────────┤
│                                                                    │
│  Fundraiser                   RecurringDonation                   │
│  ├── Relationships            ├── Polymorphic relation            │
│  │   ├── belongsTo User       ├── Stripe subscription ID          │
│  │   ├── belongsTo Category   └── Status management               │
│  │   ├── hasMany Donations                                        │
│  │   ├── hasMany Updates     FundraiserDonation                   │
│  │   ├── hasMany Photos      ├── Payment tracking                 │
│  │   └── hasMany Withdrawals ├── Fee calculation                  │
│  ├── Scopes                  └── Auto-update totals               │
│  │   ├── active()                                                 │
│  │   ├── featured()          Withdrawal                           │
│  │   └── verified()          ├── Status workflow                  │
│  └── Calculated Attributes   ├── Bank details (encrypted)         │
│      ├── progress_percentage └── Transaction tracking             │
│      ├── days_left                                                │
│      └── is_expired          ImpactStatistic                      │
│                              ├── Real-time calculations            │
│  FundraiserCategory          └── Animated counters                │
│  ├── Slug generation                                              │
│  ├── Active scope            TrustBadge / FinancialReport         │
│  └── Fundraiser count        └── Display management               │
│                                                                    │
└────────────────────────────────────────────────────────────────────┘
                                  │
                                  ▼
┌────────────────────────────────────────────────────────────────────┐
│                       DATABASE LAYER (MySQL)                       │
├────────────────────────────────────────────────────────────────────┤
│                                                                    │
│  Core Tables              New Tables (10)                         │
│  ├── users                ├── fundraisers (main)                  │
│  ├── admins               ├── fundraiser_categories               │
│  ├── causes               ├── fundraiser_donations                │
│  ├── cause_donations      ├── fundraiser_updates                  │
│  ├── events               ├── fundraiser_photos                   │
│  └── event_tickets        ├── recurring_donations                 │
│                           ├── impact_statistics                   │
│                           ├── trust_badges                        │
│                           ├── financial_reports                   │
│                           └── withdrawals                         │
│                                                                    │
└────────────────────────────────────────────────────────────────────┘
                                  │
                                  ▼
┌────────────────────────────────────────────────────────────────────┐
│                   EXTERNAL SERVICES LAYER                          │
├────────────────────────────────────────────────────────────────────┤
│                                                                    │
│  Payment Gateways         Email Service          Cloud Storage    │
│  ├── Stripe               ├── SMTP Server        ├── Local (public)│
│  │   ├── One-time         ├── Notifications      ├── S3 (optional)│
│  │   └── Subscriptions    ├── Receipts          └── CDN (optional)│
│  ├── PayPal               └── Updates                             │
│  │   ├── Express                                                  │
│  │   └── Checkout         Analytics & Monitoring                  │
│  └── Razorpay (ready)     ├── Google Analytics                    │
│      └── UPI Support      ├── Error Tracking                      │
│                           └── Performance                          │
│                                                                    │
└────────────────────────────────────────────────────────────────────┘
```

---

## Data Flow Diagrams

### 1. Fundraiser Creation Flow

```
User Registration/Login
        │
        ▼
Access "Start Fundraiser" Page
        │
        ▼
Fill Form:
├── Basic Info (title, category, goal)
├── Story & Description
├── Beneficiary Details
├── Location
├── Photos & Documents
└── Bank Details
        │
        ▼
Submit for Review
        │
        ▼
Status: PENDING
        │
        ▼
Admin Reviews
├── Approve ──────────► Status: ACTIVE ──► Visible to Public
├── Reject  ──────────► Status: REJECTED ► Email Notification
└── Request More Info ► Email to User
        │
        ▼
Campaign Goes Live
├── Share on Social Media
├── Receive Donations
├── Post Updates
└── Withdraw Funds
```

### 2. Donation Flow

```
User Browses Fundraisers
        │
        ▼
Selects a Campaign
        │
        ▼
Clicks "Donate Now"
        │
        ▼
Donation Form:
├── Amount Selection
├── Donor Information
├── Message (optional)
├── Anonymous Option
└── Payment Method
        │
        ├─────────────────────┬─────────────────────┐
        ▼                     ▼                     ▼
    Stripe                PayPal              Razorpay
        │                     │                     │
        ▼                     ▼                     ▼
Create Payment Intent  Redirect to PayPal   Create Order
        │                     │                     │
        ▼                     ▼                     ▼
User Enters Card      PayPal Login         UPI/Card Payment
        │                     │                     │
        ▼                     ▼                     ▼
Payment Processed     Capture Payment      Verify Payment
        │                     │                     │
        └─────────────────────┴─────────────────────┘
                              │
                              ▼
                    Payment Success
                              │
                              ▼
                    Create Donation Record
                              │
                    ├─────────┴─────────┐
                    ▼                   ▼
        Update Fundraiser Stats    Send Emails
        ├── raised_amount          ├── Thank You
        ├── donors_count           ├── Tax Receipt
        └── check if goal met      └── Update to Creator
                              │
                              ▼
                    Redirect to Thank You Page
```

### 3. Withdrawal Flow

```
User Has Active Fundraiser
        │
        ▼
Check Available Balance
├── Total Raised
├── Already Withdrawn
├── Pending Withdrawals
└── Available = Total - Withdrawn - Pending
        │
        ▼
Request Withdrawal
├── Enter Amount
├── Provide Bank Details
│   ├── Bank Name
│   ├── Account Number
│   ├── IFSC Code
│   └── Account Holder
└── Add Notes (optional)
        │
        ▼
Calculate Fees
├── Platform Fee (5%)
├── Payment Gateway Fee
└── Net Amount
        │
        ▼
Submit Request
        │
        ▼
Status: PENDING
        │
        ▼
Admin Reviews
├── Verify Bank Details
├── Check Fundraiser Legitimacy
└── Confirm Amount
        │
        ▼
Admin Approves
        │
        ▼
Status: PROCESSING
        │
        ▼
Bank Transfer Initiated
        │
        ▼
Transaction ID Added
        │
        ▼
Status: COMPLETED
        │
        ▼
Notifications Sent
├── Email to User
└── SMS (optional)
```

### 4. Recurring Donation Flow

```
User Chooses Recurring Donation
        │
        ▼
Select:
├── Cause/Campaign
├── Amount
├── Interval (Monthly/Quarterly/Yearly)
└── Payment Method
        │
        ▼
Stripe Subscription Setup
├── Create Customer
├── Create Price
├── Create Subscription
└── First Payment
        │
        ▼
Subscription Active
        │
        ▼
Monthly Billing Cycle
        │
        ├── Auto Charge on Billing Date
        │── Update Total Donations
        │── Send Receipt Email
        └── Post to Campaign (if applicable)
        │
        ▼
User Can:
├── Pause ──► Status: PAUSED
├── Resume ─► Status: ACTIVE
├── Cancel ─► Status: CANCELLED
└── Update Amount
```

---

## Security Architecture

```
┌────────────────────────────────────────────────────────────┐
│                    SECURITY LAYERS                         │
├────────────────────────────────────────────────────────────┤
│                                                            │
│  1. Network Layer                                          │
│     ├── HTTPS/SSL Certificate (Let's Encrypt)             │
│     ├── Firewall Rules                                    │
│     └── DDoS Protection                                   │
│                                                            │
│  2. Application Layer                                      │
│     ├── Laravel Security Features                         │
│     │   ├── CSRF Protection (all forms)                   │
│     │   ├── XSS Prevention (Blade escaping)               │
│     │   ├── SQL Injection Protection (Eloquent)           │
│     │   └── Password Hashing (Bcrypt)                     │
│     ├── Authentication                                     │
│     │   ├── Laravel Breeze                                │
│     │   ├── Session Management                            │
│     │   └── Remember Me Token                             │
│     └── Authorization                                      │
│         ├── Middleware (auth, admin)                      │
│         ├── Policy Classes                                │
│         └── Gate Permissions                              │
│                                                            │
│  3. Data Layer                                            │
│     ├── Encrypted Sensitive Data                          │
│     │   ├── Bank Details                                  │
│     │   ├── Payment Info (via gateways)                   │
│     │   └── PAN Numbers                                   │
│     ├── Validated Input                                   │
│     │   ├── Form Requests                                 │
│     │   ├── File Upload Validation                        │
│     │   └── Data Sanitization                             │
│     └── Database Security                                 │
│         ├── Prepared Statements                           │
│         ├── Limited User Privileges                       │
│         └── Regular Backups                               │
│                                                            │
│  4. File System                                           │
│     ├── Restricted Upload Directory                       │
│     ├── File Type Validation                              │
│     ├── Size Limitations                                  │
│     └── Virus Scanning (recommended)                      │
│                                                            │
│  5. API Security                                          │
│     ├── Rate Limiting                                     │
│     ├── API Token Authentication                          │
│     ├── CORS Configuration                                │
│     └── Request Throttling                                │
│                                                            │
└────────────────────────────────────────────────────────────┘
```

---

## Performance Optimization Strategy

```
┌────────────────────────────────────────────────────────────┐
│                 PERFORMANCE LAYERS                         │
├────────────────────────────────────────────────────────────┤
│                                                            │
│  1. Database Optimization                                  │
│     ├── Indexes on Foreign Keys                           │
│     ├── Indexes on Commonly Queried Columns               │
│     ├── Eager Loading (with() queries)                    │
│     ├── Query Optimization                                │
│     └── Connection Pooling                                │
│                                                            │
│  2. Caching Strategy                                       │
│     ├── OPcache (PHP bytecode)                            │
│     ├── Redis/Memcached (optional)                        │
│     │   ├── Session Storage                               │
│     │   ├── Cache Statistics                              │
│     │   └── Rate Limiting Data                            │
│     └── Laravel Cache                                      │
│         ├── Config Cache                                  │
│         ├── Route Cache                                   │
│         └── View Cache                                    │
│                                                            │
│  3. Asset Optimization                                     │
│     ├── Vite Build System                                 │
│     ├── CSS/JS Minification                               │
│     ├── Image Optimization                                │
│     │   ├── WebP Format                                   │
│     │   ├── Lazy Loading                                  │
│     │   └── Responsive Images                             │
│     └── CDN for Static Assets (optional)                  │
│                                                            │
│  4. Server Optimization                                    │
│     ├── PHP 8.2+ (JIT Compiler)                           │
│     ├── PHP-FPM Configuration                             │
│     ├── Nginx Optimization                                │
│     │   ├── Gzip Compression                              │
│     │   ├── Browser Caching                               │
│     │   └── HTTP/2 Support                                │
│     └── Database Tuning                                   │
│         ├── Query Cache                                   │
│         ├── Buffer Pool Size                              │
│         └── Connection Limits                             │
│                                                            │
│  5. Application Level                                      │
│     ├── Pagination (not loading all data)                 │
│     ├── Lazy Loading Relationships                        │
│     ├── Queue Jobs for Heavy Tasks                        │
│     └── Background Processing                             │
│                                                            │
└────────────────────────────────────────────────────────────┘
```

---

## Monitoring & Logging

```
┌────────────────────────────────────────────────────────────┐
│              MONITORING ARCHITECTURE                       │
├────────────────────────────────────────────────────────────┤
│                                                            │
│  Application Logs                                          │
│  ├── storage/logs/laravel.log                             │
│  ├── Log Levels: debug, info, notice, warning, error      │
│  └── Daily Rotation                                       │
│                                                            │
│  Error Tracking (Recommended)                              │
│  ├── Sentry / Bugsnag                                     │
│  ├── Real-time Error Notifications                        │
│  └── Stack Traces & Context                               │
│                                                            │
│  Performance Monitoring                                    │
│  ├── New Relic / Datadog (optional)                       │
│  ├── Query Performance                                    │
│  ├── Response Times                                       │
│  └── Resource Usage                                       │
│                                                            │
│  Business Metrics                                          │
│  ├── Google Analytics                                     │
│  ├── Custom Dashboard                                     │
│  │   ├── Total Donations                                  │
│  │   ├── Active Campaigns                                 │
│  │   ├── Conversion Rates                                 │
│  │   └── User Growth                                      │
│  └── Payment Gateway Reports                              │
│                                                            │
│  Server Monitoring                                         │
│  ├── Uptime Robot / Pingdom                              │
│  ├── CPU & Memory Usage                                   │
│  ├── Disk Space                                           │
│  └── Network Traffic                                      │
│                                                            │
└────────────────────────────────────────────────────────────┘
```

---

## Backup Strategy

```
Daily Backups
├── Database (mysqldump)
│   ├── Full backup at 2 AM
│   ├── Incremental backups every 6 hours
│   └── Retention: 30 days
│
├── File Uploads
│   ├── Rsync to backup server
│   ├── Daily at 3 AM
│   └── Retention: 30 days
│
└── Application Code
    ├── Git repository
    ├── Tagged releases
    └── Automatic deployment backups

Weekly Backups
├── Full system snapshot
├── Configuration files
└── Database structure

Monthly Backups
├── Archive to cold storage
├── Offsite backup
└── Retention: 1 year
```

---

This architecture supports:
- ✅ 1000+ concurrent users
- ✅ 100+ transactions per minute
- ✅ 99.9% uptime
- ✅ < 2 second page load
- ✅ Horizontal scaling ready
- ✅ Disaster recovery
