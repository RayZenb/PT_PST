<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\News;
use App\Support\IdCipher;
use App\Support\PublicFileStorage;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categoryId = (string) $request->query('category_id', '');
        $status = (string) $request->query('status', '');

        $categories = Category::query()->orderBy('name')->get();

        $news = News::query()
            ->with(['category', 'user'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('title', 'like', '%'.$search.'%')
                        ->orWhere('excerpt', 'like', '%'.$search.'%');
                });
            })
            ->when($categoryId !== '' && ctype_digit($categoryId), function ($query) use ($categoryId): void {
                $query->where('category_id', (int) $categoryId);
            })
            ->when(in_array($status, ['draft', 'published'], true), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', compact('news', 'categories', 'search', 'categoryId', 'status'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.news.form', [
            'news' => null,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateNews($request);

        $slugSource = filled($validated['slug'] ?? null) ? $validated['slug'] : $validated['title'];
        $slug = SlugGenerator::unique(News::class, $slugSource, fallback: 'berita');

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = PublicFileStorage::store($request->file('thumbnail'), 'news');
        }

        $publishedAt = $validated['published_at'] ?? null;
        if ($validated['status'] === 'published' && blank($publishedAt)) {
            $publishedAt = now();
        }

        News::create([
            'title' => trim($validated['title']),
            'slug' => $slug,
            'category_id' => $validated['category_id'],
            'user_id' => $request->user()->id,
            'thumbnail' => $thumbnailPath,
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'status' => $validated['status'],
            'published_at' => $publishedAt,
        ]);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(string $token): View
    {
        $news = IdCipher::findOrFail(News::class, $token);
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.news.form', compact('news', 'categories'));
    }

    public function update(Request $request, string $token): RedirectResponse
    {
        $news = IdCipher::findOrFail(News::class, $token);
        $validated = $this->validateNews($request);

        $slugSource = filled($validated['slug'] ?? null) ? $validated['slug'] : $validated['title'];
        $slug = SlugGenerator::unique(News::class, $slugSource, $news->id, 'berita');

        $thumbnailPath = $news->thumbnail;
        if ($request->boolean('remove_thumbnail')) {
            PublicFileStorage::deleteIfManaged($news->thumbnail);
            $thumbnailPath = null;
        }
        if ($request->hasFile('thumbnail')) {
            PublicFileStorage::deleteIfManaged($news->thumbnail);
            $thumbnailPath = PublicFileStorage::store($request->file('thumbnail'), 'news');
        }

        $publishedAt = $validated['published_at'] ?? $news->published_at;
        if ($validated['status'] === 'published' && blank($publishedAt)) {
            $publishedAt = now();
        }

        $news->update([
            'title' => trim($validated['title']),
            'slug' => $slug,
            'category_id' => $validated['category_id'],
            'thumbnail' => $thumbnailPath,
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'status' => $validated['status'],
            'published_at' => $publishedAt,
        ]);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(string $token): RedirectResponse
    {
        $news = IdCipher::findOrFail(News::class, $token);
        PublicFileStorage::deleteIfManaged($news->thumbnail);
        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateNews(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_thumbnail' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul berita wajib diisi.',
            'category_id.required' => 'Kategori berita wajib dipilih.',
            'category_id.exists' => 'Kategori berita tidak valid.',
            'content.required' => 'Konten berita wajib diisi.',
            'status.in' => 'Status harus berupa Draft atau Published.',
            'thumbnail.mimes' => 'Thumbnail harus berformat JPG, JPEG, PNG, atau WEBP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
        ]);
    }
}
