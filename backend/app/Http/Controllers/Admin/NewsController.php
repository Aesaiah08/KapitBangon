<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\News;
use App\Services\CmsContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = $request->string('search')->toString();

        $articles = News::query()
            ->with('author')
            ->when(in_array($status, ['draft', 'published'], true), fn ($q) => $q->where('status', $status))
            ->search($search, ['title', 'slug', 'description'])
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', compact('articles', 'status', 'search'));
    }

    public function create(): View
    {
        return view('admin.news.form', ['article' => new News(['status' => 'draft', 'published_at' => now()])]);
    }

    public function store(NewsRequest $request, CmsContentService $cms): RedirectResponse
    {
        $cms->saveNews(null, $request->validated(), $request->file('featured_image'), $request->user());

        return redirect()->route('admin.news.index')->with('success', 'News article created successfully.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.form', ['article' => $news]);
    }

    public function update(NewsRequest $request, News $news, CmsContentService $cms): RedirectResponse
    {
        $cms->saveNews($news, $request->validated(), $request->file('featured_image'), $request->user());

        return redirect()->route('admin.news.index')->with('success', 'News article updated successfully.');
    }

    public function destroy(News $news, CmsContentService $cms): RedirectResponse
    {
        $cms->deleteNews($news);

        return redirect()->route('admin.news.index')->with('success', 'News article deleted.');
    }
}
