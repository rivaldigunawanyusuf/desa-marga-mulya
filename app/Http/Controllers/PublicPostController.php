<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\SlugHistory;
use App\Models\VillageProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPostController extends Controller
{
    public function index(Request $request): View
    {
        $profile = VillageProfile::firstOrFail();
        $activeCategory = trim((string) $request->query('kategori', ''));
        $search = trim((string) $request->query('cari', ''));

        if ($activeCategory !== '' && ! array_key_exists($activeCategory, Post::CATEGORIES)) {
            abort(404);
        }

        $validCategory = $activeCategory !== '' ? $activeCategory : null;

        $posts = Post::published()
            ->with('author')
            ->when(
                $validCategory,
                fn ($q) => $q->where('category', $validCategory)
            )
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        $categoryLabel = $validCategory ? Post::CATEGORIES[$validCategory] : null;
        $isSearch = $search !== '' || $request->has('cari');

        if ($isSearch && $search !== '') {
            $pageTitle = 'Hasil Pencarian "'.$search.'" | '.$profile->village_name;
            $pageHeading = 'Hasil Pencarian Kabar: "'.$search.'"';
            $pageDescription = 'Hasil pencarian kabar, agenda, panduan surat, dan edukasi pascapanen di '.$profile->village_name.'.';
        } elseif ($categoryLabel) {
            $pageTitle = $categoryLabel.' | '.$profile->village_name;
            $pageHeading = 'Arsip '.$categoryLabel.' '.$profile->village_name;
            $pageDescription = 'Kumpulan artikel kategori '.$categoryLabel.' mengenai layanan, pertanian, dan kegiatan warga di '.$profile->village_name.', Mauk.';
        } else {
            $pageTitle = 'Kabar Desa Marga Mulya: Berita, Agenda & Panduan Tani';
            $pageHeading = 'Kabar Desa, Agenda & Edukasi Pascapanen';
            $pageDescription = 'Berita, pengumuman bantuan PKH, panduan surat kantor desa, agenda musyawarah, dan edukasi pascapanen dari '.$profile->village_name.', Kecamatan Mauk.';
        }

        return view('public.posts.index', [
            'profile' => $profile,
            'posts' => $posts,
            'categories' => Post::CATEGORIES,
            'activeCategory' => $validCategory,
            'categoryLabel' => $categoryLabel,
            'search' => $search,
            'isSearch' => $isSearch,
            'pageTitle' => $pageTitle,
            'pageHeading' => $pageHeading,
            'pageDescription' => $pageDescription,
        ]);
    }

    public function show(string $slug): View|RedirectResponse
    {
        $profile = VillageProfile::firstOrFail();

        $post = Post::published()
            ->with(['author', 'relatedProduct'])
            ->where('slug', $slug)
            ->first();

        if (! $post) {
            $history = SlugHistory::where('old_slug', $slug)->first();
            if ($history && $history->post && $history->post->is_published) {
                return redirect()->route('kabar.show', $history->post->slug, 301);
            }
            abort(404);
        }

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$post->category])
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.posts.show', [
            'profile' => $profile,
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function redirectLegacySlug(string $slug): RedirectResponse
    {
        return redirect()->route('kabar.show', $slug, 301);
    }
}
