<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) ($request->query('kategori') ?: $request->query('category', '')));

        $categories = Category::query()
            ->orderBy('name')
            ->get();

        $news = News::published()
            ->with(['category', 'user'])
            ->when($categorySlug !== '', function ($query) use ($categorySlug): void {
                $query->whereHas('category', function ($q) use ($categorySlug): void {
                    $q->where('slug', $categorySlug);
                });
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('title', 'like', '%'.$search.'%')
                        ->orWhere('excerpt', 'like', '%'.$search.'%')
                        ->orWhere('content', 'like', '%'.$search.'%');
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('public.news.index', compact('news', 'categories', 'categorySlug', 'search'));
    }

    public function show(string $slug): View
    {
        $article = News::published()
            ->with(['category', 'user'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedNews = News::published()
            ->with('category')
            ->where('id', '!=', $article->id)
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$article->category_id])
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('public.news.show', compact('article', 'relatedNews'));
    }
}
