<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Http\Resources\NewsResource;
use App\Models\News;
use App\Services\CmsContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class NewsController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 9), 1), 50);

        $articles = News::query()
            ->with('author')
            ->published()
            ->search($request->string('search'), ['title', 'description', 'content'])
            ->latest('published_at')
            ->paginate($perPage);

        return NewsResource::collection($articles);
    }

    public function adminIndex(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 15), 1), 50);
        $status = $request->string('status')->toString();

        $articles = News::query()
            ->with('author')
            ->when(in_array($status, ['draft', 'published'], true), fn ($q) => $q->where('status', $status))
            ->search($request->string('search'), ['title', 'slug', 'description'])
            ->latest('updated_at')
            ->paginate($perPage);

        return NewsResource::collection($articles);
    }

    public function show(string $slug): NewsResource
    {
        $article = News::query()
            ->with('author')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return new NewsResource($article);
    }

    public function store(NewsRequest $request, CmsContentService $cms): JsonResponse
    {
        $article = $cms->saveNews(null, $request->validated(), $request->file('featured_image'), $request->user());

        return (new NewsResource($article))
            ->response()
            ->setStatusCode(201);
    }

    public function update(NewsRequest $request, int $id, CmsContentService $cms): NewsResource
    {
        $article = News::query()->findOrFail($id);
        $updated = $cms->saveNews($article, $request->validated(), $request->file('featured_image'), $request->user());

        return new NewsResource($updated);
    }

    public function destroy(int $id, CmsContentService $cms): JsonResponse
    {
        $article = News::query()->findOrFail($id);
        $cms->deleteNews($article);

        return response()->json(['message' => 'News article deleted successfully.']);
    }
}
