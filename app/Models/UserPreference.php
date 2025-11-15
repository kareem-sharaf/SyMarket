<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'key',
        'value',
    ];

    /**
     * Get the user that owns the preference
     * الحصول على المستخدم الذي يملك التفضيل
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get user preference value by key
     * الحصول على قيمة تفضيل المستخدم بالمفتاح
     */
    public static function getValue(int $userId, string $key, $default = null)
    {
        $preference = self::where('user_id', $userId)
            ->where('key', $key)
            ->first();

        return $preference ? json_decode($preference->value, true) : $default;
    }

    /**
     * Set user preference value by key
     * تعيين قيمة تفضيل المستخدم بالمفتاح
     */
    public static function setValue(int $userId, string $key, $value): void
    {
        self::updateOrCreate(
            ['user_id' => $userId, 'key' => $key],
            ['value' => json_encode($value)]
        );
    }
}
