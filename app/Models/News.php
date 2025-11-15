<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'content',
        'description',
        'url',
        'url_hash',
        'source',
        'source_id',
        'image',
        'category',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Users who marked this news item as favorite.
     * المستخدمون الذين قاموا بحفظ هذا الخبر كمفضل.
     */
    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorite_news')->withTimestamps();
    }

    /**
     * Determine if the given user has favorited the news.
     * التحقق ما إذا كان المستخدم قد أضاف الخبر إلى المفضلة.
     */
    public function isFavoritedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $this->favoritedBy()->where('user_id', $user->id)->exists();
    }
}
