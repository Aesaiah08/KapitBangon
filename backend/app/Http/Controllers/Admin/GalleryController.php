<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GalleryStoreRequest;
use App\Http\Requests\GalleryUpdateRequest;
use App\Models\GalleryItem;
use App\Services\CmsContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('category')->trim()->toString();
        $search = $request->string('search')->toString();

        $items = GalleryItem::query()
            ->with('uploader')
            ->when($category !== '' && $category !== 'All', fn ($q) => $q->where('category', $category))
            ->search($search, ['title', 'description', 'category'])
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $categories = GalleryItem::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('admin.gallery.index', compact('items', 'categories', 'category', 'search'));
    }

    public function create(): View
    {
        return view('admin.gallery.create');
    }

    public function store(GalleryStoreRequest $request, CmsContentService $cms): RedirectResponse
    {
        $files = $request->file('images') ?: array_filter([$request->file('image')]);
        $created = $cms->storeGalleryItems($request->validated(), $files, $request->user());

        return redirect()->route('admin.gallery.index')
            ->with('success', count($created).' photo(s) uploaded to the gallery.');
    }

    public function edit(GalleryItem $gallery): View
    {
        return view('admin.gallery.edit', ['item' => $gallery]);
    }

    public function update(GalleryUpdateRequest $request, GalleryItem $gallery, CmsContentService $cms): RedirectResponse
    {
        $cms->updateGalleryItem($gallery, $request->validated(), $request->file('image'));

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image updated.');
    }

    public function destroy(GalleryItem $gallery, CmsContentService $cms): RedirectResponse
    {
        $cms->deleteGalleryItem($gallery);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image deleted.');
    }
}
