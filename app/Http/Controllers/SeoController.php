<?php

namespace App\Http\Controllers;

use App\Models\CommodityPrice;
use App\Models\FarmerGroup;
use App\Models\Gallery;
use App\Models\Official;
use App\Models\Post;
use App\Models\Product;
use App\Models\VillageProfile;
use App\Support\LetterGuideCatalog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $profile = VillageProfile::first();
        $posts = Post::published()->latest('updated_at')->get();

        $profileUpdated = $profile?->updated_at;
        $officialUpdated = Official::max('updated_at');
        $postUpdated = $posts->max('updated_at');
        $productUpdated = Product::where('sector', 'bumdes')->max('updated_at');
        $potensiUpdated = Product::whereIn('sector', ['umkm', 'pesisir'])->max('updated_at');
        $farmerUpdated = FarmerGroup::max('updated_at');
        $priceUpdated = CommodityPrice::max('updated_at');
        $galleryUpdated = Gallery::max('updated_at');

        $latestIso = static function (array $candidates): ?string {
            $timestamps = [];
            foreach ($candidates as $item) {
                if ($item instanceof \Carbon\CarbonInterface) {
                    $timestamps[] = $item->copy();
                } elseif (is_string($item) && trim($item) !== '') {
                    $timestamps[] = Carbon::parse($item);
                }
            }
            if ($timestamps === []) {
                return null;
            }
            usort($timestamps, fn (Carbon $a, Carbon $b) => $b->getTimestamp() <=> $a->getTimestamp());

            return $timestamps[0]->toAtomString();
        };

        $staticPages = [
            ['loc' => route('beranda'), 'lastmod' => $latestIso([$profileUpdated, $postUpdated, $productUpdated, $priceUpdated]), 'priority' => '1.0'],
            ['loc' => route('profil'), 'lastmod' => $latestIso([$profileUpdated, $officialUpdated]), 'priority' => '0.8'],
            ['loc' => route('informasi.index'), 'lastmod' => $latestIso([$posts->whereIn('category', ['layanan', 'pengumuman'])->max('updated_at'), $profileUpdated]), 'priority' => '0.9'],
            ['loc' => route('pertanian.index'), 'lastmod' => $latestIso([$farmerUpdated, $priceUpdated, $posts->where('category', 'edukasi')->max('updated_at')]), 'priority' => '0.9'],
            ['loc' => route('bumdes.index'), 'lastmod' => $latestIso([$productUpdated, $priceUpdated]), 'priority' => '0.9'],
            ['loc' => route('potensi.index'), 'lastmod' => $latestIso([$potensiUpdated]), 'priority' => '0.8'],
            ['loc' => route('kabar.index'), 'lastmod' => $latestIso([$postUpdated]), 'priority' => '0.8'],
            ['loc' => route('galeri.index'), 'lastmod' => $latestIso([$galleryUpdated]), 'priority' => '0.7'],
            ['loc' => route('kontak.index'), 'lastmod' => $latestIso([$profileUpdated]), 'priority' => '0.7'],
        ];

        $xml = view('seo.sitemap', [
            'staticPages' => $staticPages,
            'posts' => $posts,
        ])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(Request $request): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /sahabat-mulya',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function llms(): Response
    {
        $profile = VillageProfile::first();
        $name = $profile->village_name ?? 'Desa Marga Mulya';

        $content = implode("\n", [
            "# MULYA : Portal Ekonomi Pertanian & Informasi {$name}",
            '',
            "> Melengkapi situs Pemerintah {$name} ({$profile?->official_website_url}) dengan informasi layanan publik, direktori kelompok tani, jadwal penjemuran BMKG, kalkulator kadar air jagung dan gabah, serta kanal permintaan pembelian BUMDes {$profile?->bumdes_name}.",
            '',
            '## Halaman Inti',
            '- [Beranda]('.route('beranda').'): Ringkasan data bersumber, cuaca dan jadwal jemur BMKG, papan harga HPP, komoditas BUMDes, dan kabar terbaru.',
            '- [Profil Desa]('.route('profil').'): Sejarah, kode Kemendagri 36.03.08.2008, koordinat, data BPS/Monografi ganda, grafik pekerjaan, status IDM 2024, dan pengurus desa.',
            '- [Informasi & Layanan Warga]('.route('informasi.index').'): Jam kantor Senin s.d. Jumat, syarat surat pengantar, alur bantuan PKH, dan tautan situs pemdes.',
            '- [Pertanian & Jadwal Jemur]('.route('pertanian.index').'): Direktori kelompok tani, komoditas padi/jagung/timun suri, Jadwal Jemur 3 jam BMKG, papan harga Bapanas.',
            '- [BUMDes & Pasar]('.route('bumdes.index').'): Profil BUMDes Cipta Mulya Bersih, catatan 1.930 kg jagung ke Bulog, kalkulator jual basah vs kering, formulir permintaan pembelian.',
            '- [Potensi & UMKM]('.route('potensi.index').'): Usaha warga, kebun kelapa, jasa lokal, dan potensi pesisir dengan penanda verifikasi.',
            '- [Kabar & Agenda]('.route('kabar.index').'): Berita desa, panduan edukasi pascapanen, pengumuman PKH, dan agenda rapat.',
            '- [Galeri Lapangan]('.route('galeri.index').'): Dokumentasi foto dan video kunjungan langsung di Desa Marga Mulya.',
            '- [Kontak Desa]('.route('kontak.index').'): Alamat Jl. Raya Tanjung Kait 15530, peta lokasi, dan formulir aspirasi warga.',
        ])."\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
