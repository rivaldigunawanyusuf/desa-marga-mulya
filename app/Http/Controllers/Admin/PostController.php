<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Product;
use App\Models\SlugHistory;
use App\Services\SahabatMulyaService;
use App\Support\SlugHelper;
use App\Support\UploadHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('kategori');
        $search = trim((string) $request->query('cari'));

        $posts = Post::with('author')
            ->when($category && array_key_exists($category, Post::CATEGORIES), fn ($q) => $q->where('category', $category))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'categories' => Post::CATEGORIES,
            'activeCategory' => $category,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        $topic = trim((string) $request->query('topik'));

        return view('admin.posts.form', [
            'post' => new Post([
                'title' => $topic !== '' ? $topic : '',
                'category' => 'berita',
                'is_published' => true,
                'published_at' => now(),
            ]),
            'categories' => Post::CATEGORIES,
            'products' => Product::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['slug'] = SlugHelper::unique(Post::class, $validated['title']);
        $validated['user_id'] = $request->user()?->id;

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = UploadHelper::storePublicFile($request->file('thumbnail'), 'posts');
        }

        Post::create($validated);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Kabar atau panduan informasi desa berhasil disimpan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', [
            'post' => $post,
            'categories' => Post::CATEGORIES,
            'products' => Product::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $oldSlug = $post->slug;
        $newSlug = SlugHelper::unique(Post::class, $validated['title'], $post->id);
        $validated['slug'] = $newSlug;

        if ($oldSlug !== $newSlug) {
            SlugHistory::updateOrCreate(
                ['old_slug' => $oldSlug],
                ['post_id' => $post->id]
            );
        }

        if ($request->hasFile('thumbnail')) {
            $oldThumb = $post->thumbnail;
            $validated['thumbnail'] = UploadHelper::storePublicFile($request->file('thumbnail'), 'posts');
            UploadHelper::deleteUploadedFile($oldThumb);
        } elseif ($request->boolean('remove_thumbnail')) {
            UploadHelper::deleteUploadedFile($post->thumbnail);
            $validated['thumbnail'] = null;
        }

        $post->update($validated);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Kabar berhasil diperbarui. Tautan lama tetap bisa dibuka dan otomatis mengarah ke alamat baru.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        UploadHelper::deleteUploadedFile($post->thumbnail);
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Artikel informasi berhasil dihapus.');
    }

    public function assistDraft(Request $request, SahabatMulyaService $sahabatMulya): JsonResponse
    {
        $validated = $request->validate([
            'notes' => ['required', 'string', 'min:8', 'max:2000'],
            'category' => ['nullable', 'in:berita,pengumuman,agenda,layanan,edukasi'],
        ], [
            'notes.required' => 'Tuliskan catatan singkat terlebih dahulu sebelum menyusun draf.',
            'notes.min' => 'Catatan minimal 8 karakter.',
        ]);

        $draft = $sahabatMulya->draftForOperator(
            $validated['notes'],
            $validated['category'] ?? 'berita'
        );

        return response()->json(['draft' => $draft]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        $categoryKeys = implode(',', array_keys(Post::CATEGORIES));

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', "in:{$categoryKeys}"],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_alt' => ['required_with:thumbnail', 'nullable', 'string', 'max:200'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'wa_share_text' => ['nullable', 'string', 'max:280'],
            'event_date' => ['nullable', 'date'],
            'event_location' => ['nullable', 'string', 'max:200'],
            'related_product_id' => ['nullable', 'exists:products,id'],
            'source_reference' => ['nullable', 'string', 'max:255'],
        ], [
            'title.required' => 'Judul informasi wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'excerpt.required' => 'Ringkasan singkat wajib diisi.',
            'content.required' => 'Isi artikel wajib diisi.',
            'image_alt.required_with' => 'Teks alternatif (alt text) wajib diisi saat mengunggah gambar sampul.',
            'thumbnail.image' => 'Gambar sampul harus berupa file gambar.',
            'thumbnail.mimes' => 'Gambar sampul harus berformat JPG, JPEG, PNG, atau WebP.',
            'thumbnail.max' => 'Ukuran gambar sampul maksimal 4 MB.',
        ]);

        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['published_at'] ?? now();

        return $validated;
    }
}
