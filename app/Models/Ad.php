<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Ad Model
 * Model for managing advertisements
 * نموذج لإدارة الإعلانات
 */
class Ad extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'code',
        'position',
        'active',
        'priority',
        'views',
        'clicks',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    /**
     * Get active ads by position
     * الحصول على الإعلانات النشطة حسب الموضع
     */
    public static function getActiveByPosition(string $position): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('position', $position)
            ->where('active', true)
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Increment views
     * زيادة المشاهدات
     */
    public function incrementViews(): void
    {
        $this->increment('views');
    }

    /**
     * Increment clicks
     * زيادة النقرات
     */
    public function incrementClicks(): void
    {
        $this->increment('clicks');
    }
}
