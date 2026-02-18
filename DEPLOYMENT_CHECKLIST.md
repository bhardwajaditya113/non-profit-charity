# 🚀 Deployment Checklist

## Pre-Deployment

### 1. Environment Setup
- [ ] `.env` file configured for production
- [ ] Database credentials verified
- [ ] Payment gateway keys (production mode)
- [ ] Mail server configured
- [ ] APP_DEBUG set to `false`
- [ ] APP_ENV set to `production`
- [ ] APP_KEY generated (`php artisan key:generate`)

### 2. Database
- [ ] Run migrations: `php artisan migrate --force`
- [ ] Seed initial data: Import `fundraiser_initial_data.sql`
- [ ] Create admin account
- [ ] Test database connection
- [ ] Setup database backups

### 3. File Storage
- [ ] Create upload directories with proper permissions
  ```bash
  mkdir -p public/uploads/{fundraisers,fundraiser_photos,fundraiser_updates,fundraiser_documents,financial_reports,trust_badges,categories}
  chmod -R 775 public/uploads
  chown -R www-data:www-data public/uploads
  ```
- [ ] Upload trust badge images
- [ ] Upload financial report PDFs
- [ ] Setup backup system for uploads

### 4. Dependencies
- [ ] Run `composer install --optimize-autoloader --no-dev`
- [ ] Run `npm install && npm run build`
- [ ] Clear caches: `php artisan optimize:clear`
- [ ] Create optimized cache: `php artisan optimize`

### 5. Security
- [ ] HTTPS enabled with valid SSL certificate
- [ ] File permissions set correctly (755 for directories, 644 for files)
- [ ] `.env` file not accessible publicly
- [ ] Database password strong and unique
- [ ] CSRF protection enabled
- [ ] XSS protection configured
- [ ] SQL injection protection (using Eloquent)
- [ ] Rate limiting configured

### 6. Payment Gateways
- [ ] Stripe: Production keys configured
- [ ] Stripe: Webhook endpoint configured
- [ ] PayPal: Production keys configured
- [ ] PayPal: Return URLs set correctly
- [ ] Razorpay: Production keys (if using)
- [ ] Test all payment flows

### 7. Email Configuration
- [ ] SMTP settings verified
- [ ] Test email sending
- [ ] Email templates reviewed
- [ ] From address/name configured
- [ ] Bounce handling setup (optional)

### 8. Performance Optimization
- [ ] Enable OPcache
- [ ] Configure Redis/Memcached (optional)
- [ ] Setup CDN for static assets (optional)
- [ ] Enable Gzip compression
- [ ] Optimize images
- [ ] Setup cron for scheduled tasks

---

## Deployment Steps

### 1. Server Setup (Ubuntu/Debian)
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP 8.2
sudo apt install php8.2 php8.2-fpm php8.2-mysql php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip php8.2-gd -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install nodejs -y

# Install MySQL
sudo apt install mysql-server -y

# Install Nginx
sudo apt install nginx -y
```

### 2. Clone & Setup Project
```bash
cd /var/www/
git clone [your-repo-url] charity-platform
cd charity-platform/charity_project

# Install dependencies
composer install --optimize-autoloader --no-dev
npm install && npm run build

# Setup environment
cp .env.example .env
nano .env  # Edit with production values
php artisan key:generate

# Setup permissions
sudo chown -R www-data:www-data storage bootstrap/cache public/uploads
sudo chmod -R 775 storage bootstrap/cache public/uploads
```

### 3. Nginx Configuration
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/charity-platform/charity_project/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # SSL Configuration (after obtaining certificate)
    # listen 443 ssl http2;
    # ssl_certificate /path/to/cert.pem;
    # ssl_certificate_key /path/to/key.pem;
}
```

### 4. Database Setup
```bash
# Create database
mysql -u root -p
CREATE DATABASE charity_project CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'charity_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON charity_project.* TO 'charity_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Run migrations
php artisan migrate --force

# Import seed data
mysql -u charity_user -p charity_project < database/seeders/fundraiser_initial_data.sql
```

### 5. SSL Certificate (Let's Encrypt)
```bash
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

### 6. Cron Jobs Setup
```bash
sudo crontab -e

# Add this line:
* * * * * cd /var/www/charity-platform/charity_project && php artisan schedule:run >> /dev/null 2>&1
```

### 7. Queue Worker (Optional)
```bash
# Install supervisor
sudo apt install supervisor -y

# Create supervisor config
sudo nano /etc/supervisor/conf.d/charity-worker.conf
```

Add:
```ini
[program:charity-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/charity-platform/charity_project/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/charity-platform/charity_project/storage/logs/worker.log
```

Restart supervisor:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start charity-worker:*
```

---

## Post-Deployment

### 1. Testing
- [ ] Homepage loads correctly
- [ ] Navigation works
- [ ] User registration/login
- [ ] Browse fundraisers
- [ ] View fundraiser details
- [ ] Create fundraiser (user)
- [ ] Donate via Stripe
- [ ] Donate via PayPal
- [ ] Admin login
- [ ] Approve fundraiser
- [ ] Process withdrawal
- [ ] View impact page
- [ ] Download financial reports
- [ ] All email notifications sending
- [ ] Mobile responsiveness

### 2. Monitoring Setup
- [ ] Setup error monitoring (Sentry/Bugsnag)
- [ ] Setup uptime monitoring
- [ ] Setup performance monitoring
- [ ] Configure log rotation
- [ ] Setup automated backups
- [ ] Configure alerts

### 3. Documentation
- [ ] Update README with production URLs
- [ ] Document API endpoints (if any)
- [ ] Create user guide
- [ ] Create admin guide
- [ ] Document payment gateway webhooks

### 4. SEO & Analytics
- [ ] Google Analytics installed
- [ ] Facebook Pixel (optional)
- [ ] Meta tags configured
- [ ] Sitemap generated
- [ ] Robots.txt configured
- [ ] Schema.org markup added
- [ ] Open Graph tags
- [ ] Twitter Cards

### 5. Legal & Compliance
- [ ] Terms & Conditions updated
- [ ] Privacy Policy updated
- [ ] Cookie policy (if needed)
- [ ] GDPR compliance (if applicable)
- [ ] Payment gateway compliance
- [ ] Tax compliance verified

---

## Maintenance Tasks

### Daily
- [ ] Check error logs
- [ ] Monitor server resources
- [ ] Check payment transactions

### Weekly
- [ ] Review new fundraisers
- [ ] Process withdrawal requests
- [ ] Check email deliverability
- [ ] Review user feedback

### Monthly
- [ ] Database backup verification
- [ ] Security updates
- [ ] Performance review
- [ ] Analytics review
- [ ] Update financial reports

### Quarterly
- [ ] Full security audit
- [ ] Dependency updates
- [ ] Database optimization
- [ ] User satisfaction survey

---

## Rollback Plan

In case of critical issues:

```bash
# 1. Revert to previous version
git log --oneline  # Find previous commit
git reset --hard [commit-hash]

# 2. Restore database backup
mysql -u charity_user -p charity_project < backup_YYYY-MM-DD.sql

# 3. Clear all caches
php artisan optimize:clear

# 4. Restart services
sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
```

---

## Emergency Contacts

- **System Admin:** [Name] - [Email] - [Phone]
- **Database Admin:** [Name] - [Email] - [Phone]
- **Developer:** [Name] - [Email] - [Phone]
- **Hosting Provider:** [Support URL/Phone]
- **Payment Gateway Support:** Stripe/PayPal support

---

## Useful Commands

```bash
# Clear all caches
php artisan optimize:clear

# Optimize for production
php artisan optimize

# View logs
tail -f storage/logs/laravel.log

# Check queue status
php artisan queue:work --once

# Restart queue workers
sudo supervisorctl restart charity-worker:*

# Database backup
mysqldump -u charity_user -p charity_project > backup_$(date +%Y%m%d).sql

# Check disk space
df -h

# Check memory usage
free -m

# Check PHP processes
ps aux | grep php

# Test email
php artisan tinker
Mail::raw('Test email', function($msg) { $msg->to('test@example.com')->subject('Test'); });
```

---

## Performance Benchmarks

Target metrics:
- Page load time: < 2 seconds
- Server response time: < 500ms
- Database query time: < 100ms
- Image load time: < 1 second
- Mobile PageSpeed score: > 80
- Desktop PageSpeed score: > 90

---

## Success Criteria

Deployment is successful when:
- [ ] All pages load without errors
- [ ] All payment gateways working
- [ ] Email notifications sending
- [ ] Admin panel functional
- [ ] User registration working
- [ ] Fundraiser creation working
- [ ] Donations processing successfully
- [ ] Withdrawals can be processed
- [ ] Mobile site working perfectly
- [ ] SSL certificate active
- [ ] Backups running automatically
- [ ] Monitoring alerts configured

---

**Deployment Date:** _________________
**Deployed By:** _________________
**Verified By:** _________________
**Go-Live Date:** _________________
