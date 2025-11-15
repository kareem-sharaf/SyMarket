# كيفية تمييز المدير (Admin) من المستخدم العادي
# How to Distinguish Admin from Regular User

---

## 📋 آلية العمل / How It Works

### 1. عند التسجيل العادي / Regular Registration

**المسار:** `AuthController::register()`

عندما يسجل مستخدم جديد عبر صفحة التسجيل (`/register`):

```php
$user = User::create([
    'name' => $validated['name'],
    'email' => $validated['email'],
    'password' => Hash::make($validated['password']),
    'role' => 'user', // يتم تعيينه تلقائياً كـ 'user'
]);
```

✅ **يتم تعيين `role` تلقائياً كـ `'user'`**

✅ **لا يمكن لأي مستخدم أن يسجل نفسه كمدير** لأسباب أمنية

---

### 2. إنشاء مدير من لوحة التحكم / Creating Admin from Admin Panel

**المسار:** `AdminController::storeUser()`

فقط المديرون الحاليون يمكنهم إنشاء مستخدمين مديرين من لوحة التحكم:

```
GET  /admin/users/create  → نموذج إنشاء مستخدم
POST /admin/users         → حفظ المستخدم
```

في نموذج الإنشاء، يمكن للمدير اختيار الدور:
- ✅ `admin` - مدير
- ✅ `user` - مستخدم عادي

```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|string|email|max:255|unique:users',
    'password' => 'required|string|min:8|confirmed',
    'role' => 'required|in:admin,user', // المدير يحدد الدور
]);

User::create($validated);
```

---

### 3. القيمة الافتراضية في قاعدة البيانات / Default Value in Database

في Migration:

```php
Schema::table('users', function (Blueprint $table) {
    $table->string('role')->default('user')->after('email');
});
```

✅ **القيمة الافتراضية: `'user'`**

حتى لو لم يتم تحديد `role` صراحة في الكود، قاعدة البيانات ستضع `'user'` تلقائياً.

---

## 🔒 الحماية / Security

### Middleware للحماية

**ملف:** `app/Http/Middleware/EnsureUserIsAdmin.php`

```php
public function handle(Request $request, Closure $next): Response
{
    /** @var User|null $user */
    $user = Auth::user();

    if (!$user || $user->role !== 'admin') {
        abort(403, 'Unauthorized access. Admin privileges required.');
    }

    return $next($request);
}
```

✅ **جميع مسارات `/admin/*` محمية بهذا Middleware**

---

### طرق التحقق / Check Methods

في `User` Model:

```php
public function isAdmin(): bool
{
    return $this->role === 'admin';
}

public function isUser(): bool
{
    return $this->role === 'user';
}
```

**الاستخدام في Blade:**
```blade
@if(auth()->user()->isAdmin())
    <a href="{{ route('admin.index') }}">Admin</a>
@endif
```

---

## 📝 ملخص / Summary

### كيفية تمييز المدير:

1. ✅ **عند التسجيل:** جميع المستخدمين الجدد يحصلون على `role = 'user'` تلقائياً
2. ✅ **إنشاء مدير:** فقط المديرون الحاليون يمكنهم إنشاء مستخدمين مديرين من `/admin/users/create`
3. ✅ **القيمة الافتراضية:** قاعدة البيانات تضمن أن أي مستخدم بدون `role` محدد سيكون `'user'`
4. ✅ **الحماية:** Middleware يمنع المستخدمين العاديين من الوصول لمسارات Admin

### للتحقق في الكود:

```php
// في Controller أو Blade
if (auth()->user()->isAdmin()) {
    // كود المدير
}

// أو مباشرة
if (auth()->user()->role === 'admin') {
    // كود المدير
}
```

---

## 🚀 إنشاء أول مدير / Creating First Admin

إذا لم يكن لديك مدير، يمكن إنشاءه مباشرة من قاعدة البيانات أو من tinker:

### الطريقة 1: Laravel Tinker

```bash
php artisan tinker
```

```php
User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password123'),
    'role' => 'admin',
]);
```

### الطريقة 2: SQL مباشر

```sql
UPDATE users 
SET role = 'admin' 
WHERE email = 'admin@example.com';
```

### الطريقة 3: Seeder (للتطوير)

إنشاء Seeder لإضافة مدير افتراضي:

```bash
php artisan make:seeder AdminSeeder
```

---

## ✅ الخلاصة / Conclusion

- ✅ **المستخدمون المسجلون عادياً:** يحصلون تلقائياً على `role = 'user'`
- ✅ **المديرون:** يتم إنشاؤهم فقط من قبل مديرين موجودين من لوحة التحكم
- ✅ **الأمان:** من المستحيل لأي مستخدم أن يسجل نفسه كمدير
- ✅ **الحماية:** Middleware يضمن حماية مسارات Admin

**هذا النظام يضمن أمان المنصة ويحمي من الوصول غير المصرح به.**

---

**آخر تحديث:** نوفمبر 2025

