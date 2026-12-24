<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\CacheHelper;
use App\Helpers\StorageHelper;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        return view('admin.news.index', [
            'articles' => News::orderByDesc('published_at')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.news.form', ['article' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->handleImage($request, $this->validated($request));
        $data['slug']         = News::generateSlug($data['title']);
        $data['published_at'] = $data['published_at'] ?? now();
        News::create($data);
        CacheHelper::clearContent();
        return redirect()->route('admin.news.index')->with('success', 'Article published successfully!');
    }

    public function edit(News $news)
    {
        return view('admin.news.form', ['article' => $news]);
    }

    public function update(Request $request, News $news)
    {
        $data = $this->handleImage($request, $this->validated($request), $news->image);
        $data['published_at'] = $data['published_at'] ?? $news->published_at ?? now();
        $news->update($data);
        CacheHelper::clearContent();
        return redirect()->route('admin.news.index')->with('success', 'Article updated successfully!');
    }

    public function destroy(News $news)
    {
        $news->delete();
        CacheHelper::clearContent();
        return back()->with('success', 'Article deleted!');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'          => 'required|string|max:255',
            'title_am'       => 'nullable|string|max:255',
            'title_ti'       => 'nullable|string|max:255',
            'category'       => 'required|in:news,event,announcement,health-tip,press',
            'excerpt'        => 'nullable|string',
            'excerpt_am'     => 'nullable|string',
            'excerpt_ti'     => 'nullable|string',
            'body'           => 'nullable|string',
            'body_am'        => 'nullable|string',
            'body_ti'        => 'nullable|string',
            'image'          => 'nullable|max:500',
            'author'         => 'nullable|string|max:255',
            'event_date'     => 'nullable|date',
            'event_location' => 'nullable|string|max:255',
            'status'         => 'required|in:published,draft',
            'published_at'   => 'nullable|date',
            'sort_order'     => 'integer',
        ]);
    }

    private function handleImage(Request $request, array $data, ?string $existing = null): array
    {
        if ($request->hasFile('image_file')) {
            $data['image'] = StorageHelper::storePublic($request->file('image_file'), 'news');
        } elseif (!empty($data['image'])) {
            // keep URL as-is
        } else {
            $data['image'] = $existing;
        }
        return $data;
    }
}
