# SyMarket Deployment Guide
# دليل نشر SyMarket

**Version:** 7.0  
**Last Updated:** November 2025

---

## Prerequisites / المتطلبات الأساسية

- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL >= 8.0
- Redis (recommended)
- Web server (Apache/Nginx)

---

## Deployment Steps / خطوات النشر

### 1. Server Setup / إعداد الخادم

#### Clone Repository
```bash
git clone <repository-url>
cd SyMarketApp
```

#### Install Dependencies
```bash
composer install --optimize-autoloader --no-dev
npm ci
npm run build
```

#### Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 2. Database Setup / إعداد قاعدة البيانات

```bash
php artisan migrate --seed
php artisan storage:link
```

### 3. Cache & Queue Configuration / تكوين التخزين المؤقت وقائمة الانتظار

**Redis Setup:**
```env
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

**Start Queue Worker:**
```bash
php artisan queue:work --daemon
```

### 4. Scheduled Jobs / الوظائف المجدولة

Add to crontab:
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

### 5. Broadcasting Setup / إعداد البث

**For Pusher:**
```env
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=mt1
```

### 6. Permissions / الصلاحيات

```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## Platform-Specific Guides / أدلة خاصة بمنصة

### Render / Railway

1. Set environment variables
2. Build command: `composer install && npm ci && npm run build`
3. Start command: `php artisan serve`
4. Run migrations in console

### Traditional VPS

Follow standard Laravel deployment guide with:
- Nginx/Apache configuration
- PHP-FPM
- Supervisor for queues
- Systemd for scheduler

---

## Post-Deployment / بعد النشر

1. Verify all routes work
2. Test notifications
3. Check caching
4. Monitor logs
5. Set up backups

---

**For detailed instructions, see:** `PHASE5_7_IMPLEMENTATION.md`

