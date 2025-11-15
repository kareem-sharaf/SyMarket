# UniRate API Features - SyMarket Admin Dashboard
# ميزات UniRate API - لوحة تحكم SyMarket

## نظرة عامة / Overview

تم تطبيق جميع ميزات UniRate API في لوحة التحكم الإدارية (Admin Dashboard) لمشروع SyMarket.

All UniRate API features have been implemented in the SyMarket Admin Dashboard.

---

## الميزات المطبقة / Implemented Features

### 1. عرض أسعار العملات الحالية (Current Exchange Rates)
**Route:** `/admin/unirate/rates`

- عرض أسعار جميع العملات المتاحة
- إمكانية اختيار العملة الأساسية (Base Currency)
- إمكانية تصفية حسب عملة محددة (Target Currency)
- تحديث الأسعار في الوقت الفعلي
- عرض في جدول منظم

**Features:**
- Display all available currency rates
- Select base currency (default: USD)
- Filter by specific target currency (optional)
- Real-time rate updates
- Organized table display

---

### 2. تحويل العملات (Currency Converter)
**Route:** `/admin/unirate/converter`

- إدخال المبلغ والعملة الأصلية والهدف
- عرض نتيجة التحويل فوراً
- حفظ جميع عمليات التحويل في قاعدة البيانات
- عرض التحويلات الأخيرة
- واجهة سهلة الاستخدام

**Features:**
- Enter amount, source and target currencies
- Instant conversion result
- Store all conversions in database
- Display recent conversions
- User-friendly interface

---

### 3. عرض جميع العملات المدعومة (Supported Currencies)
**Route:** `/admin/unirate/currencies` (AJAX)

- جلب قائمة كاملة بجميع العملات المدعومة
- استخدامها في القوائم المنسدلة
- تحديث تلقائي للقائمة

**Features:**
- Fetch complete list of supported currencies
- Use in dropdown menus
- Automatic list updates

---

### 4. الأسعار التاريخية (Historical Rates)
**Route:** `/admin/unirate/historical`

- عرض سعر أي عملة في تاريخ معين
- اختيار العملة الأساسية والعملة المستهدفة
- عرض البيانات في جدول منظم

**Features:**
- Display currency rate for a specific date
- Select base and target currencies
- Organized table display

---

### 5. المخطط الزمني (Time Series Chart)
**Route:** `/admin/unirate/timeseries`

- إدخال فترة زمنية (start_date, end_date)
- عرض مخطط زمني لتغير الأسعار (Chart.js)
- عرض البيانات التفصيلية في جدول
- مفيد للتحليلات المالية

**Features:**
- Enter date range (start_date, end_date)
- Display time series chart (Chart.js)
- Detailed data table
- Useful for financial analysis

---

### 6. ضريبة القيمة المضافة (VAT Rates)
**Route:** `/admin/unirate/vat`

- عرض جدول بضريبة القيمة المضافة لكل دولة
- إمكانية البحث حسب رمز الدولة (مثل: DE, FR, SA)
- عرض الحالة (نشط/غير نشط)
- مفيد لإعدادات الضرائب في المتجر الإلكتروني

**Features:**
- Display VAT rates table for all countries
- Search by country code (e.g., DE, FR, SA)
- Display status (active/inactive)
- Useful for e-commerce tax settings

---

## الملفات المُنشأة / Files Created

### Services
- `app/Services/UniRateService.php` - Service للتعامل مع جميع UniRate API endpoints

### Controllers
- `app/Http/Controllers/Admin/UniRateController.php` - Controller للوحة التحكم

### Models
- `app/Models/CurrencyConversion.php` - Model لجدول التحويلات

### Migrations
- `database/migrations/2025_11_05_185806_create_currency_conversions_table.php` - Migration لجدول التحويلات

### Views
- `resources/views/admin/unirate/rates.blade.php` - عرض أسعار العملات
- `resources/views/admin/unirate/converter.blade.php` - محول العملات
- `resources/views/admin/unirate/historical.blade.php` - الأسعار التاريخية
- `resources/views/admin/unirate/timeseries.blade.php` - المخطط الزمني
- `resources/views/admin/unirate/vat.blade.php` - ضريبة القيمة المضافة

---

## Routes / المسارات

جميع المسارات محمية بـ middleware `EnsureUserIsAdmin`:

```php
Route::prefix('admin/unirate')->name('admin.unirate.')->group(function () {
    Route::get('/rates', [UniRateController::class, 'rates']);
    Route::get('/converter', [UniRateController::class, 'converter']);
    Route::post('/convert', [UniRateController::class, 'convert']);
    Route::get('/historical', [UniRateController::class, 'historical']);
    Route::get('/timeseries', [UniRateController::class, 'timeSeries']);
    Route::get('/vat', [UniRateController::class, 'vatRates']);
    Route::get('/currencies', [UniRateController::class, 'getCurrencies']);
});
```

---

## الإعدادات / Configuration

### Environment Variables

تأكد من إضافة API Key في ملف `.env`:

```env
UNIRATE_API_KEY=your_api_key_here
```

### Database Migration

قم بتشغيل migration لإنشاء جدول التحويلات:

```bash
php artisan migrate
```

---

## الميزات التقنية / Technical Features

1. **Caching:** جميع طلبات API يتم تخزينها مؤقتاً لتحسين الأداء
2. **Error Handling:** معالجة شاملة للأخطاء (401, 503, وغيرها)
3. **Notifications:** إشعارات عند حدوث أخطاء في API
4. **Responsive Design:** واجهة متجاوبة تعمل على جميع الأجهزة
5. **Chart.js Integration:** مخططات تفاعلية للبيانات الزمنية
6. **AJAX:** تحويلات فورية بدون إعادة تحميل الصفحة

---

## الاستخدام / Usage

1. **الوصول للوحة التحكم:**
   - تأكد من تسجيل الدخول كمدير (admin)
   - انتقل إلى `/admin`
   - ستجد قسم "ميزات UniRate API" مع 5 بطاقات

2. **استخدام الميزات:**
   - اضغط على أي بطاقة للوصول إلى الميزة المطلوبة
   - استخدم الفلاتر والبحث حسب الحاجة
   - استمتع بالبيانات المحدثة!

---

## ملاحظات / Notes

- جميع الميزات تتطلب API Key صحيح
- البيانات يتم تخزينها مؤقتاً لتحسين الأداء
- التحويلات تُحفظ في قاعدة البيانات تلقائياً
- المخططات تستخدم Chart.js من CDN

---

## الدعم / Support

في حالة وجود أي مشاكل:
1. تحقق من إعدادات API Key
2. تأكد من اتصال الإنترنت
3. راجع ملفات الـ Logs في `storage/logs/laravel.log`

