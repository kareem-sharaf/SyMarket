<?php

namespace App\Services;

use App\Models\News;
use App\Repositories\Eloquent\NewsRepository;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NewsApiService
{
    public function __construct(
        private readonly NewsRepository $repository,
    ) {}

    /**
     * Fetch latest articles from NewsAPI for configured categories and persist them.
     * جلب أحدث المقالات من NewsAPI للتصنيفات المحددة وحفظها.
     */
    public function syncLatest(): void
    {
        $apiKey = config('news.api_key') ?? config('services.newsapi.key');

        if (empty($apiKey)) {
            Log::warning('NewsAPI key is not configured. Skipping news synchronization.');
            return;
        }

        $categories = config('news.categories', []);
        $language = config('news.language', 'en');
        $country = config('news.country', 'us');
        $pageSize = (int) config('news.page_size', 50);

        $synced = 0;

        foreach ($categories as $category) {
            $articles = $this->fetchTopHeadlines([
                'category' => $category,
                'language' => $language,
                'country' => $country,
                'pageSize' => $pageSize,
            ], $apiKey);

            $synced += $this->storeArticles($articles, $category);
        }

        if ($synced > 0) {
            $this->repository->clearCachedLatest();
        }
    }

    /**
     * Perform request to NewsAPI top-headlines endpoint.
     */
    private function fetchTopHeadlines(array $params, string $apiKey): array
    {
        $endpoint = 'https://newsapi.org/v2/top-headlines';
        $query = array_filter($params, fn ($value) => !is_null($value) && $value !== '');

        try {
            $response = Http::withHeaders([
                'X-Api-Key' => $apiKey,
                'Accept' => 'application/json',
            ])
                ->retry(3, 200)
                ->timeout(10)
                ->get($endpoint, $query);

            if ($response->failed()) {
                Log::error('NewsAPI request failed', [
                    'query' => $query,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return [];
            }

            $payload = $response->json();

            if (!isset($payload['status']) || $payload['status'] !== 'ok') {
                Log::warning('Unexpected NewsAPI payload', [
                    'query' => $query,
                    'payload' => $payload,
                ]);
                return [];
            }

            return $payload['articles'] ?? [];
        } catch (\Throwable $e) {
            Log::error('Unable to reach NewsAPI', [
                'message' => $e->getMessage(),
                'query' => $query,
            ]);
            return [];
        }
    }

    /**
     * Store fetched articles into database.
     */
    private function storeArticles(array $articles, ?string $category = null): int
    {
        $count = 0;

        foreach ($articles as $article) {
            $data = $this->normalizeArticle($article, $category);

            if (!$data) {
                continue;
            }

            $uniqueKeys = $data['url_hash']
                ? ['url_hash' => $data['url_hash']]
                : [
                    'title' => $data['title'],
                    'source' => $data['source'],
                ];

            $existing = News::query()->where($uniqueKeys)->first();

            if ($existing) {
                $existing->fill($data);
                if ($existing->isDirty()) {
                    $existing->save();
                }
            } else {
                News::create($data);
            }

            $count++;
        }

        if ($count > 0) {
            $this->pruneExcessArticles($category);
        }

        return $count;
    }

    /**
     * Normalize API response into database friendly structure.
     */
    private function normalizeArticle(array $article, ?string $category = null): ?array
    {
        $title = trim((string) Arr::get($article, 'title', ''));
        $sourceName = trim((string) Arr::get($article, 'source.name', ''));
        $url = Arr::get($article, 'url');

        if ($title === '' || $sourceName === '') {
            return null;
        }

        $publishedAt = Arr::get($article, 'publishedAt');
        if ($publishedAt) {
            try {
                $published = Carbon::parse($publishedAt);
            } catch (\Throwable $e) {
                $published = now();
            }
        } else {
            $published = now();
        }

        $content = Arr::get($article, 'content');
        $description = Arr::get($article, 'description');

        return [
            'title' => $title,
            'author' => Arr::get($article, 'author'),
            'content' => $content ?: $description,
            'description' => $description,
            'url' => $url,
            'url_hash' => $url ? hash('sha256', $url) : null,
            'source' => $sourceName,
            'source_id' => Arr::get($article, 'source.id'),
            'image' => Arr::get($article, 'urlToImage'),
            'category' => $category,
            'published_at' => $published,
        ];
    }

    /**
     * Keep the number of stored records per category within limits.
     */
    private function pruneExcessArticles(?string $category): void
    {
        $max = (int) config('news.max_records_per_category', 0);

        if ($max <= 0) {
            return;
        }

        $query = News::query()
            ->when($category, fn ($q) => $q->where('category', $category));

        $total = $query->count();

        if ($total <= $max) {
            return;
        }

        $ids = $query
            ->orderByDesc('published_at')
            ->skip($max)
            ->take(PHP_INT_MAX)
            ->pluck('id');

        if ($ids->isNotEmpty()) {
            News::whereIn('id', $ids)->delete();
        }
    }

}


