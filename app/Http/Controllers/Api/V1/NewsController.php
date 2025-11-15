<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Repositories\Eloquent\NewsRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function __construct(
        private readonly NewsRepository $repository
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = (int) min($request->integer('per_page', 20), 50);

        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'category' => $request->query('category'),
            'source' => $request->query('source'),
        ];

        $news = $this->repository->filter($filters, $perPage);

        $items = $news->map(function ($item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'author' => $item->author,
                'description' => $item->description,
                'content' => $item->content,
                'source' => $item->source,
                'source_id' => $item->source_id,
                'category' => $item->category,
                'image' => $item->image,
                'url' => $item->url,
                'published_at' => $item->published_at?->toISOString(),
                'created_at' => $item->created_at?->toISOString(),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $items,
            'meta' => [
                'current_page' => $news->currentPage(),
                'per_page' => $news->perPage(),
                'total' => $news->total(),
                'last_page' => $news->lastPage(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $news = $this->repository->find($id);

        if (!$news) {
            return response()->json([
                'success' => false,
                'message' => 'News article not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $news->id,
                'title' => $news->title,
                'author' => $news->author,
                'description' => $news->description,
                'content' => $news->content,
                'source' => $news->source,
                'source_id' => $news->source_id,
                'category' => $news->category,
                'image' => $news->image,
                'url' => $news->url,
                'published_at' => $news->published_at?->toISOString(),
                'created_at' => $news->created_at?->toISOString(),
            ],
        ]);
    }
}

