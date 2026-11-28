<?php

namespace App\Http\Controllers;

use App\Models\CommodityPrice;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Product;
use App\Models\VillageProfile;
use App\Services\BmkgWeatherService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(BmkgWeatherService $weatherService): View
    {
        $profile = VillageProfile::firstOrFail();

        $featuredProducts = Product::query()
            ->where('sector', 'bumdes')
            ->orderByDesc('is_featured')
            ->orderByRaw("CASE WHEN status = 'tersedia' THEN 0 WHEN status = 'panen_segera' THEN 1 WHEN status = 'masa_tanam' THEN 2 ELSE 3 END")
            ->take(3)
            ->get();

        $priorityNotices = Post::published()
            ->whereIn('category', ['pengumuman', 'layanan'])
            ->latest('published_at')
            ->take(2)
            ->get();

        $latestNews = Post::published()
            ->when($priorityNotices->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $priorityNotices->pluck('id')))
            ->latest('published_at')
            ->take(5)
            ->get();

        $featuredGalleries = Gallery::query()
            ->orderByDesc('is_featured')
            ->latest('id')
            ->take(4)
            ->get();

        $weather = $weatherService->getForecast($profile->adm4_code ?: BmkgWeatherService::DEFAULT_ADM4);
        $referencePrices = CommodityPrice::orderBy('sort_order')->get();

        return view('public.home', [
            'profile' => $profile,
            'featuredProducts' => $featuredProducts,
            'priorityNotices' => $priorityNotices,
            'latestNews' => $latestNews,
            'featuredGalleries' => $featuredGalleries,
            'weather' => $weather,
            'referencePrices' => $referencePrices,
        ]);
    }
}
