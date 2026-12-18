<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Support\IdCipher;
use App\Support\PublicFileStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $type = (string) $request->query('type', 'all');
        $search = trim((string) $request->query('q', ''));

        if (! in_array($type, ['all', 'photo', 'video'], true)) {
            $type = 'all';
        }

        $galleries = Gallery::query()
            ->when($type !== 'all', fn ($query) => $query->where('type', $type))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('title', 'like', '%'.$search.'%')
                        ->orWhere('caption', 'like', '%'.$search.'%');
                });
            })
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('admin.galleries.index', compact('galleries', 'type', 'search'));
    }

    public function create(): View
    {
        return view('admin.galleries.form', ['gallery' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGallery($request);
        $data = $this->prepareGalleryData($request, $validated);

        Gallery::create($data);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function edit(string $token): View
    {
        $gallery = IdCipher::findOrFail(Gallery::class, $token);

        return view('admin.galleries.form', compact('gallery'));
    }

    public function update(Request $request, string $token): RedirectResponse
    {
        $gallery = IdCipher::findOrFail(Gallery::class, $token);
        $validated = $this->validateGallery($request, $gallery);
        $data = $this->prepareGalleryData($request, $validated, $gallery);

        $gallery->update($data);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function destroy(string $token): RedirectResponse
    {
        $gallery = IdCipher::findOrFail(Gallery::class, $token);
        PublicFileStorage::deleteIfManaged($gallery->file_path);
        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Item galeri berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateGallery(Request $request, ?Gallery $existing = null): array
    {
        $type = (string) $request->input('type', 'photo');

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:photo,video'],
            'caption' => ['nullable', 'string', 'max:2000'],
        ];

        if ($type === 'photo') {
            $hasExistingPhoto = $existing && $existing->isPhoto() && PublicFileStorage::isImagePath($existing->file_path);
            $rules['photo_file'] = [
                $hasExistingPhoto ? 'nullable' : 'required',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ];
        } else {
            $rules['video_source'] = ['nullable', 'in:url,file'];
            $rules['video_file'] = ['nullable', 'file', 'mimes:mp4,webm', 'max:20480'];
            $rules['video_thumbnail'] = ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
            $rules['video_url'] = [
                'nullable',
                'url:http,https',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (blank($value)) {
                        return;
                    }

                    $url = (string) $value;
                    $isYouTube = preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})~i', $url) === 1;
                    $isVimeo = preg_match('~vimeo\.com/(?:video/)?\d+~i', $url) === 1;
                    $isDirectVideo = preg_match('~\.(mp4|webm)(\?.*)?$~i', (string) parse_url($url, PHP_URL_PATH)) === 1;

                    if (! $isYouTube && ! $isVimeo && ! $isDirectVideo) {
                        $fail('URL video harus berupa tautan YouTube, Vimeo, atau file video (.mp4 / .webm) yang valid.');
                    }
                },
            ];
        }

        $validated = $request->validate($rules, [
            'title.required' => 'Judul galeri wajib diisi.',
            'type.in' => 'Tipe galeri harus Foto atau Video.',
            'photo_file.required' => 'File foto wajib diunggah untuk galeri bertipe Foto.',
            'photo_file.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo_file.max' => 'Ukuran foto maksimal 2 MB.',
            'video_file.mimes' => 'Format video harus MP4 atau WEBM.',
            'video_file.max' => 'Ukuran video maksimal 20 MB.',
            'video_thumbnail.mimes' => 'Format thumbnail video harus JPG, JPEG, PNG, atau WEBP.',
            'video_thumbnail.max' => 'Ukuran thumbnail video maksimal 2 MB.',
            'video_url.url' => 'Format URL video tidak valid.',
        ]);

        if ($type === 'video') {
            $source = (string) ($validated['video_source'] ?? 'url');
            $hasUploadedVideo = $request->hasFile('video_file');
            $hasVideoUrl = filled($validated['video_url'] ?? null);
            $hasExistingVideoFile = $existing && $existing->isVideo() && PublicFileStorage::isVideoPath($existing->file_path);
            $hasExistingVideoUrl = $existing && $existing->isVideo() && filled($existing->video_url);

            if ($source === 'file' && ! $hasUploadedVideo && ! $hasExistingVideoFile) {
                throw ValidationException::withMessages([
                    'video_file' => 'Silakan unggah file video (MP4 atau WEBM, maksimal 20 MB).',
                ]);
            }

            if ($source === 'url' && ! $hasVideoUrl && ! $hasUploadedVideo) {
                throw ValidationException::withMessages([
                    'video_url' => 'Silakan masukkan URL video (YouTube/Vimeo) atau unggah file video.',
                ]);
            }

            if (! $hasUploadedVideo && ! $hasVideoUrl && ! $hasExistingVideoFile && ! $hasExistingVideoUrl) {
                throw ValidationException::withMessages([
                    'video_url' => 'Item video wajib memiliki URL video atau file video unggahan.',
                ]);
            }
        }

        return $validated;
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function prepareGalleryData(Request $request, array $validated, ?Gallery $existing = null): array
    {
        $type = $validated['type'];
        $filePath = $existing?->file_path;
        $videoUrl = $existing?->video_url;

        if ($type === 'photo') {
            if ($request->hasFile('photo_file')) {
                PublicFileStorage::deleteIfManaged($existing?->file_path);
                $filePath = PublicFileStorage::store($request->file('photo_file'), 'galleries/photos');
            } elseif ($existing && PublicFileStorage::isVideoPath($existing->file_path)) {
                PublicFileStorage::deleteIfManaged($existing->file_path);
                $filePath = null;
            }
            $videoUrl = null;
        } else {
            $source = (string) ($validated['video_source'] ?? ($request->hasFile('video_file') ? 'file' : 'url'));

            if ($source === 'file') {
                if ($request->hasFile('video_file')) {
                    PublicFileStorage::deleteIfManaged($existing?->file_path);
                    $filePath = PublicFileStorage::store($request->file('video_file'), 'galleries/videos');
                }
                $videoUrl = null;
            } else {
                $videoUrl = trim((string) ($validated['video_url'] ?? ''));
                if ($request->hasFile('video_thumbnail')) {
                    PublicFileStorage::deleteIfManaged($existing?->file_path);
                    $filePath = PublicFileStorage::store($request->file('video_thumbnail'), 'galleries/thumbnails');
                } elseif ($existing && PublicFileStorage::isVideoPath($existing->file_path)) {
                    PublicFileStorage::deleteIfManaged($existing->file_path);
                    $filePath = null;
                }
            }
        }

        return [
            'title' => trim($validated['title']),
            'type' => $type,
            'file_path' => $filePath,
            'video_url' => $videoUrl,
            'caption' => $validated['caption'] ?? null,
        ];
    }
}
