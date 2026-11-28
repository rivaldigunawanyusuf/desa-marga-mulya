<?php

namespace App\Http\Controllers;

use App\Models\CommodityPrice;
use App\Models\FarmerGroup;
use App\Models\Post;
use App\Models\VillageProfile;
use App\Services\BmkgWeatherService;
use App\Support\TextHelper;
use App\Support\WhatsappSummaryHelper;
use Carbon\Carbon;
use Illuminate\View\View;

class AgricultureController extends Controller
{
    public function index(BmkgWeatherService $weatherService): View
    {
        $profile = VillageProfile::firstOrFail();
        $farmerGroups = FarmerGroup::active()->get();
        $prices = CommodityPrice::orderBy('sort_order')->get();
        $weather = $weatherService->getForecast($profile->adm4_code ?: BmkgWeatherService::DEFAULT_ADM4);
        $educationPosts = Post::published()
            ->where('category', 'edukasi')
            ->latest('published_at')
            ->take(3)
            ->get();
        $weeklyWaSummary = WhatsappSummaryHelper::buildWeeklyFarmerSummary($profile, $weather);

        $latestPriceDate = $prices->pluck('effective_date')->filter()->max();
        $isPriceStale = $latestPriceDate
            ? Carbon::parse($latestPriceDate)->lt(now()->subDays(90))
            : false;

        $isWeatherStale = ! empty($weather['is_stale']);
        $isDataStale = $isWeatherStale || $isPriceStale;

        $latestPriceLabel = $latestPriceDate ? TextHelper::formatDate(Carbon::parse($latestPriceDate)) : 'Belum tercatat';

        return view('public.agriculture', [
            'profile' => $profile,
            'farmerGroups' => $farmerGroups,
            'prices' => $prices,
            'weather' => $weather,
            'educationPosts' => $educationPosts,
            'weeklyWaSummary' => $weeklyWaSummary,
            'isDataStale' => $isDataStale,
            'isWeatherStale' => $isWeatherStale,
            'isPriceStale' => $isPriceStale,
            'latestPriceLabel' => $latestPriceLabel,
        ]);
    }
}
