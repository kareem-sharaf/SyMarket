<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\Alert;
use App\Models\News;
use App\Models\User;
use App\Repositories\Eloquent\CurrencyRepository;
use App\Repositories\Eloquent\CryptoRepository;
use App\Repositories\Eloquent\NewsRepository;
use App\Repositories\Eloquent\StockRepository;
use App\Services\CurrencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function __construct(
        private readonly NewsRepository $news,
        private readonly CurrencyRepository $currencies,
        private readonly StockRepository $stocks,
        private readonly CryptoRepository $cryptos,
        private readonly CurrencyService $currencyService,
    ) {}

    /**
     * Advanced Admin Dashboard with statistics and charts
     * لوحة تحكم متقدمة للمدير مع إحصائيات ومخططات
     */
    public function index()
    {
        // Statistics
        // الإحصائيات
        $stats = [
            'users_count' => User::count(),
            'alerts_count' => Alert::count(),
            'news_count' => News::count(),
            'admin_count' => User::where('role', 'admin')->count(),
            'user_count' => User::where('role', 'user')->count(),
        ];

        // Average price changes
        // متوسط تغيرات الأسعار
        $avgStockChange = $this->stocks->allCached()->avg('change_percent') ?? 0;
        $avgCryptoChange = $this->cryptos->allCached()->avg('change_percent') ?? 0;
        $avgCurrencyChange = $this->currencies->allCached()->avg('change_percent') ?? 0;

        // Recent news
        // آخر الأخبار
        $recentNews = News::latest('published_at')->take(10)->get();

        // Chart data
        // بيانات المخططات
        $chartData = [
            'users_by_role' => [
                'admins' => User::where('role', 'admin')->count(),
                'users' => User::where('role', 'user')->count(),
            ],
            'asset_counts' => [
                'currencies' => $this->currencies->allCached()->count(),
                'stocks' => $this->stocks->allCached()->count(),
                'cryptos' => $this->cryptos->allCached()->count(),
            ],
        ];

        return view('admin.index', [
            'stats' => $stats,
            'avgStockChange' => round($avgStockChange, 2),
            'avgCryptoChange' => round($avgCryptoChange, 2),
            'avgCurrencyChange' => round($avgCurrencyChange, 2),
            'recentNews' => $recentNews,
            'chartData' => $chartData,
        ]);
    }

    /**
     * News Management - List all news
     * إدارة الأخبار - عرض جميع الأخبار
     */
    public function news()
    {
        return view('admin.news', [
            'news' => News::latest('published_at')->paginate(20),
        ]);
    }

    /**
     * Store new news article with image upload
     * حفظ مقال إخباري جديد مع رفع صورة
     */
    public function newsStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'source' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048', // 2MB max
            'published_at' => 'nullable|date',
        ]);

        // Handle image upload
        // التعامل مع رفع الصورة
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        News::create($validated);

        return redirect()->route('admin.news')->with('success', __('messages.notifications.news_created'));
    }

    /**
     * Update news article
     * تحديث مقال إخباري
     */
    public function newsUpdate(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'source' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
            'published_at' => 'nullable|date',
        ]);

        // Handle image upload
        // التعامل مع رفع الصورة
        if ($request->hasFile('image')) {
            // Delete old image
            // حذف الصورة القديمة
            if ($news->image && !Str::startsWith($news->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($news->image);
            }
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        $news->update($validated);

        return redirect()->route('admin.news')->with('success', __('messages.notifications.news_updated'));
    }

    /**
     * Delete news article
     * حذف مقال إخباري
     */
    public function newsDestroy(News $news)
    {
        // Delete associated image
        // حذف الصورة المرتبطة
        if ($news->image && !Str::startsWith($news->image, ['http://', 'https://'])) {
            Storage::disk('public')->delete($news->image);
        }

        $news->delete();
        return redirect()->route('admin.news')->with('success', __('messages.notifications.news_deleted'));
    }

    /**
     * Show all alerts
     * عرض جميع التنبيهات
     */
    public function alerts()
    {
        return view('admin.alerts', [
            'alerts' => Alert::with('user')->latest()->paginate(20),
        ]);
    }

    /**
     * List all users
     * عرض جميع المستخدمين
     */
    public function users()
    {
        return view('admin.users.index', [
            'users' => User::withCount('alerts')->latest()->paginate(20),
        ]);
    }

    /**
     * Show create user form
     * عرض نموذج إنشاء مستخدم
     */
    public function createUser()
    {
        return view('admin.users.create');
    }

    /**
     * Store new user
     * حفظ مستخدم جديد
     */
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('admin.users')->with('success', __('messages.notifications.user_created'));
    }

    /**
     * Show edit user form
     * عرض نموذج تعديل مستخدم
     */
    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update user
     * تحديث مستخدم
     */
    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users')->with('success', __('messages.notifications.user_updated'));
    }

    /**
     * Delete user
     * حذف مستخدم
     */
    public function destroyUser(User $user)
    {
        // Prevent deleting yourself
        // منع حذف نفسك
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users')->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', __('messages.notifications.user_deleted'));
    }

    /**
     * List all ads
     * عرض جميع الإعلانات
     */
    public function ads()
    {
        return view('admin.ads.index', [
            'ads' => Ad::latest()->paginate(20),
        ]);
    }

    /**
     * Show create ad form
     * عرض نموذج إنشاء إعلان
     */
    public function createAd()
    {
        return view('admin.ads.create');
    }

    /**
     * Store new ad
     * حفظ إعلان جديد
     */
    public function storeAd(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string',
            'position' => 'required|in:sidebar,header,footer',
            'active' => 'boolean',
            'priority' => 'integer|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
        ]);

        $validated['active'] = $request->has('active');

        Ad::create($validated);

        return redirect()->route('admin.ads')->with('success', __('messages.notifications.ad_created'));
    }

    /**
     * Show edit ad form
     * عرض نموذج تعديل إعلان
     */
    public function editAd(Ad $ad)
    {
        return view('admin.ads.edit', compact('ad'));
    }

    /**
     * Update ad
     * تحديث إعلان
     */
    public function updateAd(Request $request, Ad $ad)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string',
            'position' => 'required|in:sidebar,header,footer',
            'active' => 'boolean',
            'priority' => 'integer|min:0',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
        ]);

        $validated['active'] = $request->has('active');

        $ad->update($validated);

        return redirect()->route('admin.ads')->with('success', __('messages.notifications.ad_updated'));
    }

    /**
     * Delete ad
     * حذف إعلان
     */
    public function destroyAd(Ad $ad)
    {
        $ad->delete();

        return redirect()->route('admin.ads')->with('success', __('messages.notifications.ad_deleted'));
    }

    /**
     * Exchange Rates Management Page
     * صفحة إدارة أسعار الصرف
     */
    public function exchangeRates()
    {
        $apiAvailable = $this->currencyService->isApiAvailable();

        return view('admin.exchange-rates', [
            'apiAvailable' => $apiAvailable,
        ]);
    }
}
