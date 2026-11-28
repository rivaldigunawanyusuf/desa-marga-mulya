<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BuyerInquiryController as AdminBuyerInquiryController;
use App\Http\Controllers\Admin\CitizenQuestionController as AdminCitizenQuestionController;
use App\Http\Controllers\Admin\CommodityPriceController as AdminCommodityPriceController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FarmerGroupController as AdminFarmerGroupController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\OfficialController as AdminOfficialController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VillageProfileController;
use App\Http\Controllers\AgricultureController;
use App\Http\Controllers\BumdesController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicGalleryController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\PublicPostController;
use App\Http\Controllers\PublicProductController;
use App\Http\Controllers\SahabatMulyaController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

// 10 Halaman Publik Maksimal (9 Halaman Utama + 1 Template Detail Kabar = 10)
// /bumdes/{slug}, /informasi/surat/{slug}, dan /informasi/{slug} hanya pengalihan 301 agar tidak menambah halaman publik.
Route::get('/', [HomeController::class, 'index'])->name('beranda');
Route::get('/profil', [PublicPageController::class, 'profil'])->name('profil');
Route::get('/informasi', [PublicPageController::class, 'informasi'])->name('informasi.index');
Route::get('/pertanian', [AgricultureController::class, 'index'])->name('pertanian.index');
Route::get('/bumdes', [BumdesController::class, 'index'])->name('bumdes.index');
Route::get('/bumdes/{slug}', [BumdesController::class, 'show'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('bumdes.show');
Route::get('/potensi', [PublicProductController::class, 'index'])->name('potensi.index');
Route::get('/kabar', [PublicPostController::class, 'index'])->name('kabar.index');
Route::get('/kabar/{slug}', [PublicPostController::class, 'show'])->name('kabar.show');
Route::get('/galeri', [PublicGalleryController::class, 'index'])->name('galeri.index');
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak.index');

// Pengalihan 301 tautan artikel versi v1 ke /kabar/{slug} (letakkan setelah rute surat agar tidak bertabrakan)
Route::get('/informasi/surat/{slug}', [PublicPageController::class, 'suratShow'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('informasi.surat.show');
Route::get('/informasi/{slug}', [PublicPostController::class, 'redirectLegacySlug'])->name('informasi.show');

// Aksi Formulir Publik & Widget Sahabat Mulya
Route::post('/bumdes/permintaan', [BumdesController::class, 'storeInquiry'])
    ->middleware('throttle:10,1')
    ->name('bumdes.inquiry.store');
Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('kontak.store');
Route::post('/sahabat-mulya/tanya', [SahabatMulyaController::class, 'ask'])
    ->middleware('throttle:20,1')
    ->name('sahabat-mulya.ask');

// Teknis SEO & Penemuan Mesin Pencari
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('llms');

// Autentikasi & CMS Admin
Route::prefix('admin')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
        Route::post('/login/demo', [AuthController::class, 'demoLogin'])
            ->middleware('throttle:15,1')
            ->name('login.demo');
    });

    Route::middleware('auth')->name('admin.')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/cuaca/segarkan', [DashboardController::class, 'refreshWeather'])->name('weather.refresh');

        Route::get('/profil-desa', [VillageProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil-desa', [VillageProfileController::class, 'update'])->name('profile.update');

        Route::resource('perangkat', AdminOfficialController::class)
            ->parameters(['perangkat' => 'official'])
            ->names('officials')
            ->except(['show']);

        Route::post('/informasi/bantu-tulis', [AdminPostController::class, 'assistDraft'])->name('posts.assist');
        Route::resource('informasi', AdminPostController::class)
            ->parameters(['informasi' => 'post'])
            ->names('posts')
            ->except(['show']);

        Route::resource('kelompok-tani', AdminFarmerGroupController::class)
            ->parameters(['kelompok-tani' => 'farmer_group'])
            ->names('farmer-groups')
            ->except(['show']);

        Route::resource('harga-komoditas', AdminCommodityPriceController::class)
            ->parameters(['harga-komoditas' => 'commodity_price'])
            ->names('commodity-prices')
            ->except(['show']);

        Route::resource('produk', AdminProductController::class)
            ->parameters(['produk' => 'product'])
            ->names('products')
            ->except(['show']);

        Route::resource('galeri', AdminGalleryController::class)
            ->parameters(['galeri' => 'gallery'])
            ->names('galleries')
            ->except(['show']);

        Route::get('/permintaan', [AdminBuyerInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/permintaan/{inquiry}', [AdminBuyerInquiryController::class, 'show'])->name('inquiries.show');
        Route::patch('/permintaan/{inquiry}/status', [AdminBuyerInquiryController::class, 'updateStatus'])->name('inquiries.update-status');
        Route::delete('/permintaan/{inquiry}', [AdminBuyerInquiryController::class, 'destroy'])->name('inquiries.destroy');

        Route::get('/pertanyaan-warga', [AdminCitizenQuestionController::class, 'index'])->name('questions.index');
        Route::patch('/pertanyaan-warga/{question}/status', [AdminCitizenQuestionController::class, 'updateStatus'])->name('questions.update-status');
        Route::delete('/pertanyaan-warga/{question}', [AdminCitizenQuestionController::class, 'destroy'])->name('questions.destroy');

        Route::get('/pesan', [AdminMessageController::class, 'index'])->name('messages.index');
        Route::get('/pesan/{message}', [AdminMessageController::class, 'show'])->name('messages.show');
        Route::patch('/pesan/{message}/baca', [AdminMessageController::class, 'toggleRead'])->name('messages.toggle-read');
        Route::delete('/pesan/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');

        Route::middleware('super_admin')->group(function (): void {
            Route::resource('pengguna', AdminUserController::class)
                ->parameters(['pengguna' => 'user'])
                ->names('users')
                ->except(['show']);
        });
    });
});
