# 10 — Deployment Checklist

## 10.1 Server Requirements

- PHP 8.3+ (FPM), Nginx, MySQL 8, Redis
- Supervisor (or systemd) to keep queue workers + Horizon + scheduler alive

## 10.2 Nginx

```nginx
server {
    listen 443 ssl http2;
    server_name yourdomain.com;

    root /var/www/academia/public;
    ssl_certificate     /etc/letsencrypt/live/yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/yourdomain.com/privkey.pem;

    location / {
        try_files $uri /index.php?$query_string;
    }
    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    }
}
```

## 10.3 Environment (Production)

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan migrate --force
```

`.env`: `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`,
real SMS/WhatsApp provider keys, `LOG_LEVEL=warning`.

## 10.4 Supervisor Config

```ini
[program:academia-horizon]
command=php /var/www/academia/artisan horizon
autostart=true
autorestart=true
user=www-data
numprocs=1

[program:academia-scheduler]
command=/bin/sh -c "while true; do php /var/www/academia/artisan schedule:run --verbose --no-interaction; sleep 60; done"
autostart=true
autorestart=true
user=www-data
```

## 10.5 Backups

- MySQL: daily `mysqldump` (or managed RDS automated snapshots) + weekly full backup retained 30 days, offsite (S3/R2).
- Uploaded files (videos, documents, avatars): synced to S3/R2, bucket versioning enabled.
- Test restore quarterly — a backup that's never been restored is not a backup.

## 10.6 Monitoring

- Laravel Horizon dashboard for queue health (notifications/default queues).
- Application error tracking (Sentry/Bugsnag or Laravel's built-in logging → alert on `error`/`critical`).
- Uptime monitoring on the main app domain.

## 10.7 Security Checklist

- Force HTTPS (HSTS header).
  - **Done (2026-08-03):** `URL::forceScheme('https')` in
    `AppServiceProvider::boot()` when `APP_ENV=production`. Server-side HSTS +
    port-80→443 redirect still required (nginx).
- CSRF protection on all Inertia POST/PUT/DELETE (Laravel default, already on).
- Rate-limit auth routes and public endpoints (`admission`, `contact`).
  - **Done (2026-08-03):** auth routes `throttle:6,1`; public form POSTs
    (`admission`, `trainer-form`, `bank-information`) `throttle:10,1`.
- File upload validation: strict MIME/type checks, virus scanning if feasible (ClamAV) for teacher/student uploaded documents.
  - **Done (2026-08-03):** public form uploads restricted to
    `mimes:jpg,jpeg,png,webp` + `max:2048` (svg excluded — XSS risk).
    ClamAV scanning not implemented.
- Rotate API keys via a secrets manager, not committed `.env` in repo.

## 10.8 Launch Checklist

- [ ] SMS/WhatsApp sender ID approved by provider
- [ ] Queue workers + Horizon + scheduler running under Supervisor, tested via reboot
- [ ] Backup + restore drill completed

