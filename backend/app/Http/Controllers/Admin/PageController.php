<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageRequest;
use App\Models\Page;
use App\Services\CmsContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = $request->string('search')->toString();

        $pages = Page::query()
            ->with('author')
            ->when(in_array($status, ['draft', 'published'], true), fn ($q) => $q->where('status', $status))
            ->search($search, ['title', 'slug', 'description'])
            ->orderBy('sort_order')
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pages.index', compact('pages', 'status', 'search'));
    }

    public function create(): View
    {
        return view('admin.pages.form', ['page' => new Page(['status' => 'draft', 'sort_order' => 0])]);
    }

    public function store(PageRequest $request, CmsContentService $cms): RedirectResponse
    {
        $cms->savePage(null, $request->validated(), $request->file('featured_image'), $request->user());

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(PageRequest $request, Page $page, CmsContentService $cms): RedirectResponse
    {
        $cms->savePage($page, $request->validated(), $request->file('featured_image'), $request->user());

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page, CmsContentService $cms): RedirectResponse
    {
        $cms->deletePage($page);

        return redirect()->route('admin.pages.index')->with('success', 'Page deleted.');
    }
}
