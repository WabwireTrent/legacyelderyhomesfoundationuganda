# Deployment Checklist — Legacy Elderly Homes Foundation Uganda

This document provides a step-by-step guide for deploying the Legacy Elderly Homes Foundation website to a production server.

---

## Prerequisites

### Server Requirements

| Requirement | Minimum Version | Recommended |
|------------|----------------|-------------|
| PHP | 8.3 | 8.4 |
| MySQL | 8.0 | 8.0+ |
| Composer | 2.0 | 2.8+ |
| Node.js | 18 | 22 |
| NPM | 9 | 10+ |
| Web Server | Nginx or Apache | Nginx |
| SSL Certificate | Required (Let's Encrypt) | — |

### Required PHP Extensions

- ctype
- curl
- dom
- fileinfo
- filter
- hash
- mbstring
- openssl
- pcre
- pdo
- pdo_mysql
- session
- tokenizer
- xml

### Required System Tools

- Git
- Unzip
- Supervisor (for queue worker)
- Cron (for scheduled tasks)

---

## Step 1: Upload Project

### Option A: Git Clone (Recommended)

```bash
cd /var/www
git clone <your-repo-url> legacy-elderly-homes
cd legacy-elderly-homes
```

### Option B: Upload Archive

Upload the project archive via SCP/SFTP and extract:

```bash
cd /var/www
tar -xzf legacy-elderly-homes.tar.gz
cd legacy-elderly-homes
```

---

## Step 2: Backend Setup

```bash
cd backend
```

### 2.1 Create Environment File

```bash
cp .env.example .env
```

### 2.2 Configure Environment Variables

Edit `.env` with your production values:

```bash
nano .env
```

**Required changes:**

```ini
# Generate a new APP_KEY (run after saving)
APP_ENV=production
APP_DEBUG=false
APP_URL=https://lecayelderyhomesfoundationuganda.org

# Database — set your MySQL credentials
DB_HOST=localhost
DB_DATABASE=legacy_elderly_homes
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# Session — secure for production
SESSION_DOMAIN=lecayelderyhomesfoundationuganda.org
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true

# Mail — configure SMTP
MAIL_MAILER=smtp
MAIL_HOST=smtp.yourprovider.com
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=info@lecayelderyhomesfoundationuganda.org

# Payment gateways — add your production keys
FLUTTERWAVE_PUBLIC_KEY=your_key
FLUTTERWAVE_SECRET_KEY=your_key
FLUTTERWAVE_WEBHOOK_SECRET_HASH=your_hash
FLUTTERWAVE_REDIRECT_URL=https://lecayelderyhomesfoundationuganda.org/donate/complete

# Sanctum — allow your frontend domain
SANCTUM_STATEFUL_DOMAINS=lecayelderyhomesfoundationuganda.org,www.lecayelderyhomesfoundationuganda.org
```

### 2.3 Generate APP_KEY

```bash
php artisan key:generate
```

### 2.4 Install Dependencies

```bash
composer install --no-dev --optimize-autoloader
```

### 2.5 Create Database

```bash
mysql -u root -p -e "CREATE DATABASE legacy_elderly_homes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 2.6 Run Migrations

```bash
php artisan migrate --force
```

### 2.7 Seed Production Data

```bash
php artisan db:seed --force
```

This seeds:
- Roles and permissions (super_admin, admin, content_manager, etc.)
- Default admin user (admin@legacyelderlyhomes.org / ChangeMe!2026)
- Site settings (organization info, social links, SEO defaults)
- Categories, menus, and core pages

**IMPORTANT:** Change the admin password immediately after first login.

### 2.8 Create Storage Link

```bash
php artisan storage:link
```

### 2.9 Cache Configuration

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### 2.10 Set Directory Permissions

```bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

---

## Step 3: Frontend Setup

```bash
cd ../frontend
```

### 3.1 Create Environment File

```bash
cp .env.example .env.local
```

### 3.2 Configure Environment Variables

Edit `.env.local`:

```bash
nano .env.local
```

```ini
NEXT_PUBLIC_API_URL=https://lecayelderyhomesfoundationuganda.org/api/v1
NEXT_PUBLIC_SITE_URL=https://lecayelderyhomesfoundationuganda.org
```

### 3.3 Install Dependencies

```bash
npm install
```

### 3.4 Build for Production

```bash
npm run build
```

### 3.5 Start Production Server

```bash
npm run start
```

Or use PM2 for process management:

```bash
npm install -g pm2
pm2 start npm --name "legacy-frontend" -- run start
pm2 save
pm2 startup
```

---

## Step 4: Web Server Configuration

### Option A: Nginx (Recommended)

Create `/etc/nginx/sites-available/legacy-elderly-homes`:

```nginx
server {
    listen 80;
    server_name lecayelderyhomesfoundationuganda.org www.lecayelderyhomesfoundationuganda.org;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name lecayelderyhomesfoundationuganda.org www.lecayelderyhomesfoundationuganda.org;

    root /var/www/legacy-elderly-homes/frontend/public;

    ssl_certificate /etc/letsencrypt/live/lecayelderyhomesfoundationuganda.org/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/lecayelderyhomesfoundationuganda.org/privkey.pem;

    # Frontend (Next.js)
    location / {
        proxy_pass http://127.0.0.1:3000;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection 'upgrade';
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_cache_bypass $http_upgrade;
    }

    # Backend API
    location /api {
        alias /var/www/legacy-elderly-homes/backend/public;
        try_files $uri $uri/ /index.php?$query_string;

        location ~ \.php$ {
            fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
            fastcgi_param SCRIPT_FILENAME $request_filename;
            include fastcgi_params;
        }
    }

    # Laravel backend (for non-API routes)
    location ~ ^/(index|favicon\.ico)\\.php(/|$) {
        root /var/www/legacy-elderly-homes/backend/public;
        try_files $uri $uri/ /index.php?$query_string;

        location ~ \.php$ {
            fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
            fastcgi_param SCRIPT_FILENAME $request_filename;
            include fastcgi_params;
        }
    }

    # Block access to sensitive files
    location ~ /\. {
        deny all;
    }

    location ~ \.env {
        deny all;
    }

    # Static assets caching
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 30d;
        add_header Cache-Control "public, immutable";
    }
}
```

Enable the site:

```bash
ln -s /etc/nginx/sites-available/legacy-elderly-homes /etc/nginx/sites-enabled/
nginx -t
systemctl reload nginx
```

### Option B: Apache

Ensure `mod_rewrite` is enabled and create an `.htaccess` in the backend/public directory (already exists).

---

## Step 5: SSL Certificate

```bash
apt install certbot python3-certbot-nginx
certbot --nginx -d lecayelderyhomesfoundationuganda.org -d www.lecayelderyhomesfoundationuganda.org
```

Auto-renewal is configured by default.

---

## Step 6: Queue Worker

The application uses database queues for notifications (contact messages, volunteer applications, donation receipts).

```bash
php artisan queue:work --sleep=3 --tries=3 --max-time=3600
```

Set up with Supervisor:

```bash
cat > /etc/supervisor/conf.d/legacy-worker.conf << 'EOF'
[program:legacy-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/legacy-elderly-homes/backend/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/legacy-elderly-homes/backend/storage/logs/worker.log
stopwaitsecs=3600
EOF

supervisorctl reread
supervisorctl update
supervisorctl start "legacy-worker:*"
```

---

## Step 7: Scheduled Tasks

```bash
crontab -e
```

Add:

```
* * * * * cd /var/www/legacy-elderly-homes/backend && php artisan schedule:run >> /dev/null 2>&1
```

---

## Step 8: Domain Configuration

1. Point your domain DNS to the server IP:
   - A record: `lecayelderyhomesfoundationuganda.org` → `YOUR_SERVER_IP`
   - A record: `www.lecayelderyhomesfoundationuganda.org` → `YOUR_SERVER_IP`

2. Wait for DNS propagation (may take up to 48 hours).

3. Verify SSL is working: `https://lecayelderyhomesfoundationuganda.org`

---

## Step 9: Post-Deployment Security

### 9.1 Change Default Admin Password

```bash
php artisan tinker
```

```php
$user = App\Models\User::where('email', 'admin@legacyelderlyhomes.org')->first();
$user->password = Hash::make('YourNewSecurePassword');
$user->save();
exit;
```

### 9.2 Verify .env is Protected

```bash
# Test that .env is not accessible via web
curl -I https://lecayelderyhomesfoundationuganda.org/.env
# Should return 403 Forbidden or 404 Not Found
```

### 9.3 Verify Debug Mode is Off

```bash
php artisan tinker
```

```php
config('app.debug'); // Should return false
exit;
```

---

## Step 10: Testing

After deployment, verify:

- [ ] Homepage loads: `https://lecayelderyhomesfoundationuganda.org`
- [ ] About page loads
- [ ] Programs page loads with data
- [ ] Services page loads
- [ ] Contact page loads with form
- [ ] Donate page loads with payment form
- [ ] Newsletter subscribe works
- [ ] Volunteer application works
- [ ] Login works (admin panel)
- [ ] Admin dashboard loads
- [ ] Admin can manage programs, services, news, events
- [ ] File uploads work (images, media)
- [ ] Mobile responsive design works
- [ ] HTTPS works (no mixed content warnings)
- [ ] 404 page shows for invalid URLs
- [ ] API health check works: `/api/up`
- [ ] Sitemap loads: `/sitemap.xml`
- [ ] Robots.txt loads: `/robots.txt`

---

## Step 11: Backup Strategy

### Database Backup

```bash
mysqldump -u root -p legacy_elderly_homes > backup_$(date +%Y%m%d).sql
```

### Automated Backup (Daily Cron)

```bash
0 2 * * * mysqldump -u root -p'password' legacy_elderly_homes | gzip > /backups/db_$(date +\%Y\%m\%d).sql.gz
```

### File Backup

```bash
tar -czf /backups/files_$(date +%Y%m%d).tar.gz /var/www/legacy-elderly-homes/backend/storage/app
```

---

## Troubleshooting

### Common Issues

**500 Internal Server Error:**
- Check `backend/storage/logs/laravel.log`
- Verify `APP_KEY` is set
- Verify database credentials are correct
- Verify `php artisan config:cache` was run

**Route not found (404):**
- Verify `php artisan route:cache` completed successfully
- Check Nginx/Apache configuration points to correct root

**CSS/JS not loading:**
- Run `npm run build` in frontend directory
- Check that `_next/static` files are served correctly

**Queue jobs not processing:**
- Check Supervisor status: `supervisorctl status`
- Check queue worker logs: `tail -f backend/storage/logs/worker.log`
- Restart workers: `supervisorctl restart "legacy-worker:*"`

**Database connection refused:**
- Verify MySQL is running: `systemctl status mysql`
- Verify credentials in `.env`
- Verify `DB_HOST` is correct (usually `127.0.0.1` or `localhost`)

**Session/cookie issues:**
- Verify `SESSION_DOMAIN` matches your domain
- Verify `SESSION_SECURE_COOKIE=true`
- Clear browser cookies and try again

---

## Useful Artisan Commands

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize:clear

# Rebuild caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Database
php artisan migrate --force
php artisan db:seed --force
php artisan migrate:status

# Storage
php artisan storage:link

# Permissions
php artisan app:sync-permissions

# Logs
php artisan pail
tail -f storage/logs/laravel.log

# Queue
php artisan queue:work --stop-when-empty
php artisan queue:restart
```

---

## Environment Variables Reference

| Variable | Description | Example |
|----------|-------------|---------|
| APP_NAME | Application name | "Legacy Elderly Homes Foundation Uganda Limited" |
| APP_ENV | Environment | production |
| APP_KEY | Encryption key (auto-generated) | base64:... |
| APP_DEBUG | Show errors | false |
| APP_URL | Production URL | https://lecayelderyhomesfoundationuganda.org |
| DB_HOST | Database host | 127.0.0.1 |
| DB_PORT | Database port | 3306 |
| DB_DATABASE | Database name | legacy_elderly_homes |
| DB_USERNAME | Database user | your_user |
| DB_PASSWORD | Database password | your_password |
| MAIL_MAILER | Mail transport | smtp |
| MAIL_HOST | SMTP host | smtp.yourprovider.com |
| MAIL_PORT | SMTP port | 587 |
| MAIL_USERNAME | SMTP username | your_email |
| MAIL_PASSWORD | SMTP password | your_password |
| MAIL_ENCRYPTION | TLS/SSL | tls |
| MAIL_FROM_ADDRESS | Sender email | info@lecayelderyhomesfoundationuganda.org |
| FLUTTERWAVE_PUBLIC_KEY | Flutterwave public key | pk_... |
| FLUTTERWAVE_SECRET_KEY | Flutterwave secret key | sk_... |
| FLUTTERWAVE_WEBHOOK_SECRET_HASH | Webhook hash | your_hash |
| FLUTTERWAVE_REDIRECT_URL | Payment redirect | https://lecayelderyhomesfoundationuganda.org/donate/complete |
| SANCTUM_STATEFUL_DOMAINS | SPA domains | lecayelderyhomesfoundationuganda.org |
| NEXT_PUBLIC_API_URL | Frontend → API URL | https://lecayelderyhomesfoundationuganda.org/api/v1 |
| NEXT_PUBLIC_SITE_URL | Frontend site URL | https://lecayelderyhomesfoundationuganda.org |
