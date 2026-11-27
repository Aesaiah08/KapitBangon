<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageRequest;
use App\Http\Resources\PageResource;
use App\Models\Page;
use App\Services\CmsContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PageController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 10), 1), 50);

        $pages = Page::query()
            ->with('author')
            ->published()
            ->search($request->string('search'), ['title', 'description', 'content'])
            ->orderBy('sort_order')
            ->latest('published_at')
            ->paginate($perPage);

        return PageResource::collection($pages);
    }

    public function adminIndex(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 15), 1), 50);
        $status = $request->string('status')->toString();

        $pages = Page::query()
            ->with('author')
            ->when(in_array($status, ['draft', 'published'], true), fn ($q) => $q->where('status', $status))
            ->search($request->string('search'), ['title', 'slug', 'description'])
            ->orderBy('sort_order')
            ->latest('updated_at')
            ->paginate($perPage);

        return PageResource::collection($pages);
    }

    public function show(string $slug): PageResource
    {
        $page = Page::query()
            ->with('author')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return new PageResource($page);
    }

    public function store(PageRequest $request, CmsContentService $cms): JsonResponse
    {
        $page = $cms->savePage(null, $request->validated(), $request->file('featured_image'), $request->user());

        return (new PageResource($page))
            ->response()
            ->setStatusCode(201);
    }

    public function update(PageRequest $request, int $id, CmsContentService $cms): PageResource
    {
        $page = Page::query()->findOrFail($id);
        $updated = $cms->savePage($page, $request->validated(), $request->file('featured_image'), $request->user());

        return new PageResource($updated);
    }

    public function destroy(int $id, CmsContentService $cms): JsonResponse
    {
        $page = Page::query()->findOrFail($id);
        $cms->deletePage($page);

        return response()->json(['message' => 'Page deleted successfully.']);
    }
}
