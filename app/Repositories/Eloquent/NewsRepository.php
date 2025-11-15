<?php

namespace App\Repositories\Eloquent;

use App\Models\News;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NewsRepository extends BaseRepository
{
    public function __construct(News $model)
    {
        parent::__construct($model);
    }

    public function latestCached(int $limit = 20)
    {
        return Cache::remember("news.latest.$limit", 300, fn () => $this->model
            ->newQuery()
            ->latest('published_at')
            ->limit($limit)
            ->get());
    }

    public function clearCachedLatest(?array $limits = null): void
    {
        $limits = $limits ?? config('news.cache_limits', []);

        foreach ($limits as $limit) {
            Cache::forget("news.latest.$limit");
        }
    }

    public function filter(array $filters, int $perPage = 18): LengthAwarePaginator
    {
        $query = $this->model->newQuery()
            ->when($filters['category'] ?? null, fn (Builder $builder, $category) => $builder->where('category', $category))
            ->when($filters['source'] ?? null, fn (Builder $builder, $source) => $builder->where('source', $source))
            ->when($filters['favorites_only'] ?? false, function (Builder $builder) use ($filters) {
                $userId = $filters['user_id'] ?? null;
                if ($userId) {
                    $builder->whereHas('favoritedBy', fn (Builder $relation) => $relation->where('user_id', $userId));
                }
            })
            ->when($filters['search'] ?? null, function (Builder $builder, $term) {
                $builder->where(function (Builder $nested) use ($term) {
                    $like = '%' . $term . '%';
                    $nested->where('title', 'like', $like)
                        ->orWhere('content', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhere('source', 'like', $like);
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('created_at');

        return $query->paginate($perPage)->withQueryString();
    }

    public function distinctCategories(): Collection
    {
        return $this->model->newQuery()
            ->select('category')
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
    }

    public function distinctSources(): Collection
    {
        return $this->model->newQuery()
            ->select('source')
            ->whereNotNull('source')
            ->distinct()
            ->orderBy('source')
            ->pluck('source');
    }
}


