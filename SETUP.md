# Setup Guide - Timesheet Management System

## Quick Start

### 1. Environment Configuration

Copy `.env.example` to `.env` (if not exists) and configure:

```bash
cp .env.example .env
php artisan key:generate
```

### 2. Database Configuration

Update your `.env` file with database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=timesheet_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Redis Configuration (Recommended for Performance)

For optimal performance with 100+ concurrent users, configure Redis:

```env
CACHE_STORE=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

**Note:** If Redis is not available, the system will fall back to database cache/queue, but performance will be reduced.

### 4. Run Migrations

```bash
php artisan migrate
```

### 5. Seed Database

This will create test users and sample data:

```bash
php artisan db:seed
```

### 6. Default Login Credentials

After seeding, you can login with:

- **Document Controller**: `dc@example.com` / `password`
- **Logistic Manager**: `lm@example.com` / `password`
- **Manager Checker**: `mc@example.com` / `password`

### 7. Start Development Server

```bash
php artisan serve
```

Visit: http://localhost:8000

## Production Setup

### 1. Environment Variables

Set production environment:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

### 2. Optimize Application

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

### 3. Queue Worker

For background jobs (PDF generation, notifications), run queue worker:

```bash
php artisan queue:work redis --tries=3 --timeout=90
```

Or use a process manager like Supervisor:

```ini
[program:timesheet-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/worker.log
stopwaitsecs=3600
```

### 4. Web Server Configuration

#### Nginx Configuration Example

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/public;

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
}
```

#### Apache Configuration

Ensure `.htaccess` is enabled and mod_rewrite is active.

### 5. File Permissions

```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## Performance Optimization Checklist

- [ ] Redis installed and running
- [ ] Cache driver set to `redis` in `.env`
- [ ] Queue driver set to `redis` in `.env`
- [ ] Database indexes created (migrations handle this)
- [ ] Queue worker running
- [ ] OPcache enabled in PHP
- [ ] Application cache enabled (config:cache, route:cache, view:cache)

## Troubleshooting

### PDF Generation Issues

If PDF generation fails, ensure:
- GD extension is enabled in PHP
- Fonts directory is writable: `storage/fonts/`

### Cache Issues

Clear cache:
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Queue Not Processing

Check queue connection:
```bash
php artisan queue:work --verbose
```

## Security Checklist

- [ ] `APP_DEBUG=false` in production
- [ ] Strong database passwords
- [ ] Redis password set (if exposed)
- [ ] HTTPS enabled
- [ ] CSRF protection enabled (default)
- [ ] Rate limiting configured
- [ ] File permissions set correctly

## Monitoring

Monitor these for 100+ concurrent users:
- Database connection pool
- Redis memory usage
- Queue job processing time
- Application response times
- Server CPU and memory

## Support

For issues, check:
1. Laravel logs: `storage/logs/laravel.log`
2. Queue failed jobs: `php artisan queue:failed`
3. Application cache: `php artisan cache:table`
