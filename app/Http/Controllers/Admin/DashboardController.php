<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BuyerInquiry;
use App\Models\CitizenQuestion;
use App\Models\CommodityPrice;
use App\Models\FarmerGroup;
use App\Models\Gallery;
use App\Models\Message;
use App\Models\Official;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use App\Models\VillageProfile;
use App\Services\BmkgWeatherService;
use App\Support\TextHelper;
use App\Support\WhatsappSummaryHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(BmkgWeatherService $weatherService): View
    {
        $profile = VillageProfile::firstOrFail();
        $weather = $weatherService->getForecast($profile->adm4_code ?: BmkgWeatherService::DEFAULT_ADM4);
        $latestPost = Post::published()->latest('published_at')->first();
        $lastUpdateDays = $latestPost?->published_at ? (int) $latestPost->published_at->diffInDays(now()) : null;

        return view('admin.dashboard', [
            'profile' => $profile,
            'stats' => [
                'posts_total' => Post::count(),
                'posts_published' => Post::published()->count(),
                'products_total' => Product::count(),
                'products_available' => Product::where('status', 'tersedia')->count(),
                'galleries_total' => Gallery::count(),
                'officials_total' => Official::active()->count(),
                'unread_messages' => Message::unread()->count(),
                'new_inquiries' => BuyerInquiry::new()->count(),
                'unanswered_questions' => CitizenQuestion::unanswered()->count(),
                'farmer_groups_total' => FarmerGroup::active()->count(),
                'commodity_prices_total' => CommodityPrice::count(),
                'admins_total' => User::count(),
            ],
            'unreadMessages' => Message::unread()->latest()->take(5)->get(),
            'newInquiries' => BuyerInquiry::with('product')->whereIn('status', ['baru', 'diproses'])->latest()->take(5)->get(),
            'unansweredQuestions' => CitizenQuestion::unanswered()->latest()->take(5)->get(),
            'productsNeedingAttention' => Product::whereIn('status', ['masa_tanam', 'panen_segera', 'habis'])
                ->latest('updated_at')
                ->take(5)
                ->get(),
            'recentPosts' => Post::with('author')->latest('updated_at')->take(5)->get(),
            'weather' => $weather,
            'weeklyWaSummary' => WhatsappSummaryHelper::buildWeeklyFarmerSummary($profile, $weather),
            'latestPostDate' => $latestPost?->published_at ? TextHelper::formatDate($latestPost->published_at) : 'Belum ada',
            'isContentStale' => $lastUpdateDays === null || $lastUpdateDays > 30,
        ]);
    }

    public function refreshWeather(BmkgWeatherService $weatherService): RedirectResponse
    {
        $profile = VillageProfile::firstOrFail();
        $weather = $weatherService->getForecast($profile->adm4_code ?: BmkgWeatherService::DEFAULT_ADM4, true);

        if (! empty($weather['available'])) {
            return redirect()->route('admin.dashboard')->with('success', 'Prakiraan cuaca BMKG berhasil diperbarui.');
        }

        return redirect()->route('admin.dashboard')->with('success', 'Server BMKG sedang tidak merespons, jadi data cuaca sebelumnya masih dipakai.');
    }
}
