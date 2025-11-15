<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Repositories\Eloquent\NewsRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function __construct(
        private readonly NewsRepository $repository,
    ) {}

    /**
     * Display the news dashboard with filtering and search.
     * عرض لوحة الأخبار مع مرشحات البحث.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'category' => $request->query('category'),
            'source' => $request->query('source'),
            'favorites_only' => $request->boolean('favorites'),
            'user_id' => $user?->id,
        ];

        $perPageOptions = [12, 18, 24, 36];
        $perPage = (int) $request->integer('per_page', 18);
        if (!in_array($perPage, $perPageOptions, true)) {
            $perPage = 18;
        }
        $news = $this->repository->filter($filters, $perPage);

        $categories = collect(config('news.categories', []))
            ->merge($this->repository->distinctCategories())
            ->unique()
            ->values();

        $sources = $this->repository->distinctSources();

        $favoriteIds = $user
            ? $user->favoriteNews()->pluck('news.id')->all()
            : [];

        return view('dashboard.news', [
            'news' => $news,
            'categories' => $categories,
            'sources' => $sources,
            'search' => $filters['search'],
            'activeCategory' => $filters['category'],
            'selectedSource' => $filters['source'],
            'favoritesOnly' => $filters['favorites_only'],
            'favoriteIds' => $favoriteIds,
            'perPageOptions' => $perPageOptions,
            'currentPerPage' => $perPage,
        ]);
    }

    /**
     * Show detailed view for a single news article.
     * عرض التفاصيل الخاصة بمقال واحد.
     */
    public function show(Request $request, News $news): View
    {
        $related = News::query()
            ->where('id', '!=', $news->id)
            ->where(function ($query) use ($news) {
                $query->where('category', $news->category)
                    ->orWhere('source', $news->source);
            })
            ->latest('published_at')
            ->limit(6)
            ->get();

        return view('news.detail', [
            'news' => $news,
            'relatedNews' => $related,
            'isFavorite' => $request->user()?->hasFavorited($news) ?? false,
        ]);
    }

    /**
     * Toggle favorite status for the authenticated user.
     * تبديل حالة المفضلة للمستخدم المسجل الدخول.
     */
    public function toggleFavorite(Request $request, News $news): JsonResponse|RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => __('You must be logged in to manage favorites.'),
            ], 401);
        }

        if ($user->hasFavorited($news)) {
            $user->favoriteNews()->detach($news->id);
            $favorited = false;
        } else {
            $user->favoriteNews()->attach($news->id);
            $favorited = true;
        }

        return response()->json([
            'success' => true,
            'favorited' => $favorited,
            'favorites_count' => $user->favoriteNews()->count(),
        ]);
    }
}


