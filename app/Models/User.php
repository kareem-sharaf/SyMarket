<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Sanctum API tokens trait
    // Uncomment after installing Sanctum: composer require laravel/sanctum
    // use \Laravel\Sanctum\HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the alerts for the user.
     */
    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    /**
     * Get the user preferences
     * الحصول على تفضيلات المستخدم
     */
    public function preferences()
    {
        return $this->hasMany(UserPreference::class);
    }

    /**
     * Get dashboard card visibility preferences
     * الحصول على تفضيلات عرض بطاقات لوحة التحكم
     */
    public function getDashboardCardPreferences(): array
    {
        $defaults = [
            'currencies' => true,
            'stocks' => true,
            'cryptos' => true,
            'news' => true,
        ];

        $prefs = UserPreference::getValue($this->id, 'dashboard_cards', $defaults);
        return array_merge($defaults, $prefs);
    }

    /**
     * Favorite news articles for the user.
     * الأخبار المفضلة للمستخدم.
     */
    public function favoriteNews()
    {
        return $this->belongsToMany(News::class, 'favorite_news')->withTimestamps();
    }

    /**
     * Check if the user has favorited the given news item.
     * التحقق ما إذا كان المستخدم قد أضاف الخبر إلى المفضلة.
     */
    public function hasFavorited(?News $news): bool
    {
        if (!$news) {
            return false;
        }

        return $this->favoriteNews()->where('news_id', $news->id)->exists();
    }

    /**
     * Check if user is admin
     * التحقق من أن المستخدم هو مدير
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is regular user
     * التحقق من أن المستخدم عادي
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }
}
