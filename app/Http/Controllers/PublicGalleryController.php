<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\VillageProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicGalleryController extends Controller
{
    public function index(Request $request): View
    {
        $profile = VillageProfile::firstOrFail();
        $activeCategory = $request->query('kategori');
        $activeMediaType = $request->query('jenis');

        $galleries = Gallery::query()
            ->when(
                $activeCategory && array_key_exists($activeCategory, Gallery::CATEGORIES),
                fn ($q) => $q->where('category', $activeCategory)
            )
            ->when(
                $activeMediaType && in_array($activeMediaType, ['photo', 'video'], true),
                fn ($q) => $q->where('media_type', $activeMediaType)
            )
            ->orderByDesc('is_featured')
            ->latest('id')
            ->get();

        return view('public.galleries.index', [
            'profile' => $profile,
            'galleries' => $galleries,
            'categories' => Gallery::CATEGORIES,
            'activeCategory' => $activeCategory,
            'activeMediaType' => $activeMediaType,
        ]);
    }
}
