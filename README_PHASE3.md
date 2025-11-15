# Phase 3 Quick Start Guide
# دليل البدء السريع للمرحلة 3

## Setup Instructions / تعليمات الإعداد

### 1. Database Migration / ترحيل قاعدة البيانات

```bash
php artisan migrate
```

This will create the `user_preferences` table.

### 2. Configure Broadcasting / تكوين البث

**Option A: Using Pusher (Recommended) / استخدام Pusher (موصى به)**

Add to `.env`:
```env
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=mt1
```

**Option B: Using Laravel WebSockets / استخدام Laravel WebSockets**

```bash
composer require beyondcode/laravel-websockets
php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider"
php artisan migrate
```

Then set in `.env`:
```env
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=12345
PUSHER_APP_KEY=local
PUSHER_APP_SECRET=local
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
```

### 3. Frontend Echo Setup / إعداد Echo في الواجهة

Update `resources/js/app.js` or add to `resources/views/layouts/app.blade.php`:

```javascript
// Initialize Echo
if (typeof window.Echo === 'undefined' && typeof Pusher !== 'undefined') {
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: 'your-pusher-key',
        cluster: 'mt1',
        forceTLS: true
    });
}
```

### 4. Run Tests / تشغيل الاختبارات

```bash
php artisan test
```

### 5. Access Features / الوصول للميزات

- **Analytics:** `/dashboard/analytics`
- **Customize Dashboard:** Click "Customize" button on dashboard
- **Export CSV:** Click export buttons on analytics page
- **Real-time Updates:** Automatically enabled when Pusher configured

---

## Features Overview / نظرة عامة على الميزات

### ✅ Analytics Dashboard
- Currency trends chart
- Top stock performers
- Crypto volatility index
- Energy price trends
- CSV export for all sections

### ✅ Dashboard Customization
- Show/hide dashboard sections
- Per-user preferences
- Persistent storage

### ✅ Real-time Updates
- WebSocket broadcasting
- Live price updates
- Visual animations

### ✅ API Rate Limiting
- 60 requests/minute (general)
- 30 requests/minute (heavy endpoints)

### ✅ Advanced Filtering
- Gain/loss filters
- Price range filters
- Persistent filter state

### ✅ Testing & CI/CD
- PHPUnit tests
- GitHub Actions workflow

---

## Troubleshooting / استكشاف الأخطاء

### WebSocket Not Working / WebSocket لا يعمل

1. Check `.env` broadcasting settings
2. Verify Pusher credentials
3. Check browser console for errors
4. Ensure Echo and Pusher scripts are loaded

### Preferences Not Saving / التفضيلات لا تُحفظ

1. Check CSRF token is present
2. Verify user is authenticated
3. Check browser console for errors
4. Ensure database migration ran

### Analytics Charts Not Showing / المخططات لا تظهر

1. Check Chart.js CDN is loaded
2. Verify data is being passed to view
3. Check browser console for JavaScript errors

---

**For detailed documentation, see:** `PHASE3_IMPLEMENTATION.md`

