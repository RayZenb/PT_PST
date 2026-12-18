<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\IdCipher;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $categories = Category::query()
            ->withCount('news')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        $slugSource = filled($validated['slug'] ?? null) ? $validated['slug'] : $validated['name'];
        $slug = SlugGenerator::unique(Category::class, $slugSource, fallback: 'kategori');

        Category::create([
            'name' => trim($validated['name']),
            'slug' => $slug,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berita berhasil ditambahkan.');
    }

    public function edit(string $token): View
    {
        $category = IdCipher::findOrFail(Category::class, $token);

        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, string $token): RedirectResponse
    {
        $category = IdCipher::findOrFail(Category::class, $token);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        $slugSource = filled($validated['slug'] ?? null) ? $validated['slug'] : $validated['name'];
        $slug = SlugGenerator::unique(Category::class, $slugSource, $category->id, 'kategori');

        $category->update([
            'name' => trim($validated['name']),
            'slug' => $slug,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berita berhasil diperbarui.');
    }

    public function destroy(string $token): RedirectResponse
    {
        $category = IdCipher::findOrFail(Category::class, $token);
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berita berhasil dihapus.');
    }
}
