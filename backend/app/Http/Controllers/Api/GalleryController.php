<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\GalleryStoreRequest;
use App\Http\Requests\GalleryUpdateRequest;
use App\Http\Resources\GalleryItemResource;
use App\Models\GalleryItem;
use App\Services\CmsContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GalleryController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 12), 1), 50);
        $category = $request->string('category')->trim()->toString();

        $items = GalleryItem::query()
            ->with('uploader')
            ->published()
            ->when($category !== '' && $category !== 'All', fn ($q) => $q->where('category', $category))
            ->search($request->string('search'), ['title', 'description', 'category'])
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate($perPage);

        $categories = GalleryItem::query()
            ->published()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return GalleryItemResource::collection($items)->additional([
            'categories' => $categories,
        ]);
    }

    public function adminIndex(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 18), 1), 50);
        $category = $request->string('category')->trim()->toString();

        $items = GalleryItem::query()
            ->with('uploader')
            ->when($category !== '' && $category !== 'All', fn ($q) => $q->where('category', $category))
            ->search($request->string('search'), ['title', 'description', 'category'])
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate($perPage);

        return GalleryItemResource::collection($items);
    }

    public function store(GalleryStoreRequest $request, CmsContentService $cms): JsonResponse
    {
        $files = $request->file('images') ?: array_filter([$request->file('image')]);
        $created = $cms->storeGalleryItems($request->validated(), $files, $request->user());

        return GalleryItemResource::collection($created)
            ->response()
            ->setStatusCode(201);
    }

    public function update(GalleryUpdateRequest $request, int $id, CmsContentService $cms): GalleryItemResource
    {
        $item = GalleryItem::query()->findOrFail($id);
        $updated = $cms->updateGalleryItem($item, $request->validated(), $request->file('image'));

        return new GalleryItemResource($updated);
    }

    public function destroy(int $id, CmsContentService $cms): JsonResponse
    {
        $item = GalleryItem::query()->findOrFail($id);
        $cms->deleteGalleryItem($item);

        return response()->json(['message' => 'Gallery image deleted successfully.']);
    }
}
