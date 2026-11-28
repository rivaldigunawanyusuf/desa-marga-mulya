<?php

namespace App\Http\Controllers;

use App\Models\Official;
use App\Models\Post;
use App\Models\VillageProfile;
use App\Support\LetterGuideCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function profil(): View
    {
        $profile = VillageProfile::firstOrFail();
        $officialGroups = Official::active()
            ->ordered()
            ->get()
            ->groupBy('department');

        return view('public.profile', [
            'profile' => $profile,
            'officialGroups' => $officialGroups,
        ]);
    }

    public function informasi(): View
    {
        $profile = VillageProfile::firstOrFail();

        $serviceGuides = Post::published()
            ->where('category', 'layanan')
            ->latest('published_at')
            ->get();

        $assistanceNotices = Post::published()
            ->where('category', 'pengumuman')
            ->latest('published_at')
            ->get();

        $faqs = [
            [
                'question' => 'Apakah jam operasional Kantor Desa Marga Mulya buka pada hari Sabtu dan Minggu?',
                'answer' => $profile->operating_hours.'. '.$profile->weekend_note.'. Warga dapat memeriksa daftar berkas dan jadwal bantuan di halaman ini terlebih dahulu agar tidak datang saat kantor tutup.',
            ],
            [
                'question' => 'Bagaimana pembagian bidang layanan surat dan bantuan sosial di kantor desa?',
                'answer' => 'Di Kantor Desa Marga Mulya, Bidang Pelayanan menangani surat pengantar dan surat keterangan warga, Bidang Pemerintahan memproses berkas bantuan sosial (seperti PKH triwulanan), dan Operator Sistem membantu penginputan data ke aplikasi resmi bantuan.',
            ],
            [
                'question' => 'Apa perbedaan website ini dengan situs resmi Pemerintah Desa margamulya-mauk.desa.id?',
                'answer' => 'Website ini melengkapi situs resmi pemerintah desa dengan info pertanian, jadwal jemur BMKG, kalkulator susut jagung, serta formulir pesan hasil tani BUMDes. Layanan administrasi resmi dari situs desa tetap dirujuk lewat satu menu yang terhubung.',
            ],
        ];

        return view('public.information', [
            'profile' => $profile,
            'serviceGuides' => $serviceGuides,
            'assistanceNotices' => $assistanceNotices,
            'letterGuides' => LetterGuideCatalog::all(),
            'faqs' => $faqs,
        ]);
    }

    public function suratShow(string $slug): RedirectResponse
    {
        $guide = LetterGuideCatalog::find($slug);
        abort_if(! $guide, 404);

        return redirect(route('informasi.index').'#surat-'.$slug, 301);
    }
}
