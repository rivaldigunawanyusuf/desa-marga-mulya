<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Support\UploadHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('kategori');
        $mediaType = $request->query('jenis');

        $galleries = Gallery::query()
            ->when($category && array_key_exists($category, Gallery::CATEGORIES), fn ($q) => $q->where('category', $category))
            ->when($mediaType && in_array($mediaType, ['photo', 'video'], true), fn ($q) => $q->where('media_type', $mediaType))
            ->latest('is_featured')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.galleries.index', [
            'galleries' => $galleries,
            'categories' => Gallery::CATEGORIES,
            'activeCategory' => $category,
            'activeMediaType' => $mediaType,
        ]);
    }

    public function create(): View
    {
        return view('admin.galleries.form', [
            'gallery' => new Gallery(['media_type' => 'photo', 'category' => 'kegiatan']),
            'categories' => Gallery::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request, true);
        $validated['file_path'] = UploadHelper::storePublicFile($request->file('media_file'), 'galleries');
        if (empty($validated['alt_text'])) {
            $validated['alt_text'] = $validated['title'];
        }

        Gallery::create($validated);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Dokumentasi baru berhasil ditambahkan ke galeri desa.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.form', [
            'gallery' => $gallery,
            'categories' => Gallery::CATEGORIES,
        ]);
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $this->validatePayload($request, false);
        if (empty($validated['alt_text'])) {
            $validated['alt_text'] = $validated['title'];
        }

        if ($request->hasFile('media_file')) {
            $oldPath = $gallery->file_path;
            $validated['file_path'] = UploadHelper::storePublicFile($request->file('media_file'), 'galleries');
            UploadHelper::deleteUploadedFile($oldPath);
        }

        $gallery->update($validated);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Item galeri desa berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        UploadHelper::deleteUploadedFile($gallery->file_path);
        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Item galeri desa berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, bool $fileRequired): array
    {
        $mediaType = $request->input('media_type', 'photo');
        $fileRules = $fileRequired ? ['required', 'file'] : ['nullable', 'file'];

        if ($mediaType === 'video') {
            $fileRules[] = 'mimes:mp4,webm';
            $fileRules[] = 'max:15360';
        } else {
            $fileRules[] = 'mimes:jpg,jpeg,png,webp';
            $fileRules[] = 'max:4096';
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'alt_text' => ['nullable', 'string', 'max:220'],
            'media_type' => ['required', 'in:photo,video'],
            'category' => ['required', 'in:kegiatan,pertanian,infrastruktur,umkm'],
            'description' => ['nullable', 'string', 'max:600'],
            'media_file' => $fileRules,
        ], [
            'title.required' => 'Judul dokumentasi wajib diisi.',
            'media_type.required' => 'Jenis media wajib dipilih.',
            'category.required' => 'Kategori galeri wajib dipilih.',
            'media_file.required' => 'File foto atau video wajib diunggah.',
            'media_file.mimes' => $mediaType === 'video'
                ? 'Video harus berformat MP4 atau WebM.'
                : 'Foto harus berformat JPG, JPEG, PNG, atau WebP.',
            'media_file.max' => $mediaType === 'video'
                ? 'Ukuran file video maksimal 15 MB.'
                : 'Ukuran file foto maksimal 4 MB.',
        ]);

        unset($validated['media_file']);
        $validated['is_featured'] = $request->boolean('is_featured');

        return $validated;
    }
}
