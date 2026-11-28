# MULYA: Portal Layanan Warga, Ekonomi Pertanian & CMS Desa Marga Mulya

MULYA adalah aplikasi web dan Content Management System (CMS) untuk Desa Marga Mulya, Kecamatan Mauk, Kabupaten Tangerang, Provinsi Banten (kode wilayah Kemendagri `36.03.08.2008`). Proyek ini dikembangkan untuk kompetisi EcoQuest AI Web Application pada IIT Challenge 2026 dan dapat diakses publik di [desa-marga-mulya.vestorion.com](https://desa-marga-mulya.vestorion.com).

Platform ini mendampingi situs resmi pemerintah desa (`margamulya-mauk.desa.id`) dengan tiga fungsi utama: panduan berkas layanan administrasi dan bantuan sosial bagi warga, jadwal penjemuran panen berbasis prakiraan cuaca BMKG serta kalkulator pascapanen 14% bagi petani, dan etalase komoditas serta tiket permintaan pembelian `#BMD` bagi BUMDes Cipta Mulya Bersih. Seluruh modul dilengkapi asisten percakapan AI Sahabat Mulya yang merujuk langsung pada data resmi desa di dalam CMS.

## Quick evaluation guide for IIT Challenge 2026 judges

1. Open [https://desa-marga-mulya.vestorion.com](https://desa-marga-mulya.vestorion.com) on desktop or mobile.
2. Click the gold **Login** button in the top navigation bar (also available in the mobile navigation drawer and footer) to open `/admin/login`.
3. Under **Competition Evaluation Access**, click **Login as Demo User (Super Admin)** to sign in immediately without manually typing credentials.
4. Inspect `/admin` across dynamic modules: village profile and statistics, village officials, published articles with AI writing assistance, farmer groups, commodity reference prices, BUMDes products, `#BMD` purchase inquiries, gallery media, citizen contact messages, Sahabat Mulya AI logs, and role-based user accounts.
5. On the public portal, test the 3-hour BMKG harvest drying schedule on `/pertanian`, the three-scenario moisture calculator and `#BMD` inquiry form on `/bumdes`, the interactive document checklist and Pemdes service bridge modal on `/informasi`, and the floating **Tanya Sahabat Mulya** chat widget across every public page.
6. After competition evaluation, one-click demo access can be disabled cleanly by setting `DEMO_LOGIN_ENABLED=false` in `.env`.

## Spesifikasi teknis dan arsitektur

Aplikasi dibangun di atas PHP `8.3+`, Laravel `13.17` (`laravel/framework`), dan basis data MySQL tanpa dependensi framework CSS maupun JavaScript eksternal. Antarmuka publik disusun dengan HTML5 semantik, gaya lokal di [public/css/app.css](public/css/app.css), skrip interaktif di [public/js/app.js](public/js/app.js), serta font lokal berlisensi OFL (`Fredoka` dan `Nunito`). Panel pengelola CMS memakai [public/css/admin.css](public/css/admin.css) dan [public/js/admin.js](public/js/admin.js).

Seluruh aset foto dan ilustrasi diproses ke format WebP responsif (`480w`, `640w`, `960w`, `1600w`) dan turunan Open Graph JPEG (`1200x630`) menggunakan ekstensi PHP GD, dilengkapi URL aset dengan parameter versi otomatis berbasis `filemtime`. Middleware [NormalizePublicRequests.php](app/Http/Middleware/NormalizePublicRequests.php) menangani normalisasi trailing slash dengan status `301`, memblokir akses langsung ke skrip `.php`, serta menerapkan header keamanan HTTP (`Content-Security-Policy`, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, dan `Permissions-Policy`).

## Fitur utama dan modul fungsional

### Layanan administrasi warga dan jembatan layanan pemdes

Halaman `/informasi` memuat jam operasional loket Balai Desa (Senin sampai Jumat, `08.00` hingga `15.00 WIB`), akordeon daftar berkas surat yang dapat dicentang warga secara interaktif (`SKU`, `SKTM`, `Surat Keterangan Domisili`, `Pengantar KTP & KK`), panduan pencairan bantuan sosial PKH triwulanan, serta tombol salin dan kirim daftar syarat ke WhatsApp. Saat situs resmi pemerintah desa mengalami kendala akses eksternal, pengunjung dapat membuka dialog **Jembatan Layanan Pemdes** (`#pemdes-bridge-dialog`) yang menghubungkan daftar berkas surat, chatbot warga, direktori perangkat desa, dan formulir kontak resmi dalam satu antarmuka.

### Jadwal jemur panen berbasis API BMKG 3 jam

Layanan [BmkgWeatherService.php](app/Services/BmkgWeatherService.php) mengambil prakiraan cuaca terbuka BMKG untuk kode wilayah `36.03.08.2008` (`Desa Marga Mulya, Kecamatan Mauk`) dan menyimpannya ke tabel `weather_caches` dengan masa berlaku cache `3` jam. Setiap slot prakiraan antara pukul `06.00` hingga `18.00 WIB` dinilai menggunakan curah hujan (`tp`), deskripsi cuaca, kelembapan relatif (`hu`), tutupan awan (`tcc`), dan kecepatan angin (`ws`) ke dalam status *Optimal Jemur*, *Cukup Layak*, *Waspada Lembap*, *Embun Pagi (Tunggu 08.00)*, *Tutup Terpal / Hujan*, atau *Angkat & Simpan*. Petani dan penyuluh dapat menyalin ringkasan jadwal jemur harian serta papan harga Bapanas langsung ke WhatsApp. Apabila API eksternal melambat atau terputus, portal tetap menampilkan data cache terakhir lengkap dengan penanda usia pembaruan (`is_stale`).

### Kalkulator jual basah vs kering 3 skenario (target kadar air 14%)

Layanan [DryingCalculatorService.php](app/Services/DryingCalculatorService.php) menghitung susut bobot berbasis keseimbangan bahan kering (*dry matter mass balance*) sesuai standar gudang Perum Bulog:

$$\text{Berat Akhir} = \text{Berat Awal} \times \frac{100 - \text{KA Awal}}{100 - \text{KA Target}}$$

Kalkulator membandingkan tiga skenario secara langsung di `/bumdes`: menjual hasil panen dalam kondisi basah (`KA 18 s.d. 20%`), menjemur tepat hingga kadar air standar `14%`, serta simulasi pengeringan berlebih hingga `12%` lengkap dengan perhitungan ongkos jemur dan angkut. Pendekatan ini memvisualisasikan potensi rugi susut bobot apabila gabah atau jagung dijemur terlalu kering, merujuk pada kasus serapan `1.930 kg` jagung pipil BUMDes Cipta Mulya Bersih ke Gudang Bulog Cikande pada Mei 2026.

### Etalase BUMDes, tiket permintaan #BMD, dan potensi warga

Pembeli luar desa dapat mengajukan permintaan pembelian komoditas BUMDes melalui formulir pada `/bumdes` (`POST /bumdes/permintaan`). Pengajuan yang lolos validasi nomor WhatsApp Indonesia dan proteksi *honeypot* mencetak kode pelacakan berformat `#BMD-YYYYMM-XXXX` yang tersimpan di tabel `buyer_inquiries` untuk ditindaklanjuti pengurus. Halaman `/potensi` menampilkan katalog usaha warga, produk kelapa, jasa lokal, dan potensi pesisir beserta filter sektor, kategori, serta lencana status verifikasi.

### Asisten AI Sahabat Mulya dan perlindungan penyalahgunaan

Widget percakapan **Tanya Sahabat Mulya** tersedia di seluruh halaman publik (`POST /sahabat-mulya/tanya`), berdampingan dengan alat bantu penulisan draf artikel untuk operator CMS (`POST /admin/informasi/bantu-tulis`). Layanan [SahabatMulyaService.php](app/Services/SahabatMulyaService.php) menggunakan model Llama melalui Meta AI OpenAI-compatible endpoint (`META_API_KEY`) dengan fallback otomatis ke pencarian terstruktur berbasis basis data CMS apabila API tidak tersedia atau dibatasi kuota.

Perlindungan privasi dan keamanan percakapan berjalan berlapis:

| Lapisan | Mekanisme di dalam kode | Tujuan |
| --- | --- | --- |
| Normalisasi & retrieval lokal | Penyeragaman bahasa sehari-hari warga, ekspansi sinonim istilah desa, serta indeksasi profil, surat, jadwal BMKG, produk, poktan, kabar, dan galeri | Menjawab sapaan, pertanyaan kapabilitas (*"bisa apa aja kamu?"*), maupun tanya jawab desa secara natural dan akurat |
| Penghematan token API | Jawaban instan berbasis fakta CMS untuk sapaan/pertanyaan umum dan cache respons `6` jam per kueri | Menjaga pemakaian token Meta API tetap hemat untuk pertanyaan berulang |
| Isolasi konteks & UU PDP | Pembungkusan input dalam tag XML `<pertanyaan_pengunjung>` dengan instruksi fakta ketat `<data_resmi_desa>` | Mencegah keluarnya data pribadi seperti NIK atau nomor KK serta membatasi model pada topik Desa Marga Mulya |
| Pelindung injeksi & spam `1x24` jam | Sanitasi karakter tersembunyi, deteksi pola prompt injection/XSS/SQLi, deteksi pesan acak/beruntun, dan penangguhan otomatis berbasis klien (`suspended`) selama `24` jam | Menghentikan penyalahgunaan AI di luar konteks maupun upaya menguras kuota tanpa memblokir akses selamanya; pulih otomatis setelah 24 jam |

## Arsitektur 10 halaman publik dan rute teknis

Antarmuka publik dibatasi menjadi `10` halaman (`9` halaman utama dan `1` template detail artikel dinamis) agar navigasi warga tetap ringkas di perangkat seluler:

| No | Jalur URL | Nama rute | Controller | Fungsi utama |
| --- | --- | --- | --- | --- |
| 1 | `/` | `beranda` | `HomeController@index` | Ringkasan data desa ber-atribusi, toggle ilustrasi 2.5D dan foto lapangan, pratinjau cuaca BMKG, komoditas BUMDes, dan kabar terbaru |
| 2 | `/profil` | `profil` | `PublicPageController@profil` | Sejarah, visi misi, peta geografis, perbandingan data ganda BPS dan Monografi Desa, statistik mata pencaharian, status IDM, dan perangkat desa |
| 3 | `/informasi` | `informasi.index` | `PublicPageController@informasi` | Jam loket balai desa, checklist berkas surat interaktif, panduan bansos PKH, dialog jembatan Pemdes, dan FAQ warga |
| 4 | `/pertanian` | `pertanian.index` | `AgricultureController@index` | Prakiraan jadwal jemur per 3 jam BMKG, papan harga pangan Bapanas dan HPP Bulog, direktori kelompok tani, serta pembuat rangkuman WhatsApp |
| 5 | `/bumdes` | `bumdes.index` | `BumdesController@index` | Profil BUMDes Cipta Mulya Bersih, studi kasus serapan `1.930 kg`, katalog produk, kalkulator kadar air `14%`, dan formulir tiket `#BMD` |
| 6 | `/potensi` | `potensi.index` | `PublicProductController@index` | Direktori produk kebun kelapa, UMKM, jasa warga, dan potensi pesisir dengan filter kategori dan status ketersediaan |
| 7 | `/kabar` | `kabar.index` | `PublicPostController@index` | Indeks artikel desa, pengumuman PKH, agenda, dan edukasi pascapanen dengan filter kategori serta pencarian (`noindex` pada hasil cari) |
| 8 | `/kabar/{slug}` | `kabar.show` | `PublicPostController@show` | Template detail artikel CMS dengan pembacaan slug lama (`slug_histories`) dan pengalihan `301` |
| 9 | `/galeri` | `galeri.index` | `PublicGalleryController@index` | Dokumentasi foto dan video lapangan dengan filter kategori media serta dialog lightbox |
| 10 | `/kontak` | `kontak.index` | `ContactController@index` | Alamat Balai Desa di Jl. Raya Tanjung Kait 15530, peta lokasi, informasi kontak terverifikasi, dan formulir pesan warga |

Rute lama seperti `/bumdes/{slug}`, `/informasi/surat/{slug}`, dan `/informasi/{slug}` dialihkan dengan status HTTP `301` menuju bagian halaman terkait atau `/kabar/{slug}`. Endpoint teknis `/sitemap.xml`, `/robots.txt`, dan `/llms.txt` dikelola oleh [SeoController.php](app/Http/Controllers/SeoController.php), dilengkapi metadata Open Graph, Twitter Card, Canonical URL, dan skema JSON-LD dari [SeoHelper.php](app/Support/SeoHelper.php).

## Manajemen konten (CMS) dan hak akses berbasis peran

Panel pengelola berada pada awalan `/admin` dengan autentikasi sesi terenkripsi (`auth`) dan kontrol peran di dalam [User.php](app/Models/User.php) serta middleware [EnsureSuperAdmin.php](app/Http/Middleware/EnsureSuperAdmin.php):

| Peran (`role`) | Label di CMS | Cakupan pengelolaan |
| --- | --- | --- |
| `super_admin` | Super Admin (Kades / Sekdes) | Akses penuh seluruh modul konten, profil desa, data pengajuan/pesan, log AI, serta manajemen akun pengguna (`/admin/pengguna`) |
| `staff` | Operator Perangkat Desa | Mengelola artikel layanan/pengumuman, profil desa, perangkat desa, galeri, pesan warga, dan pertanyaan AI |
| `bumdes` | Pengurus BUMDes | Mengelola produk BUMDes/UMKM, harga acuan komoditas, serta tindak lanjut tiket permintaan pembelian `#BMD` |
| `kontributor` | Kontributor Kelompok / Lembaga | Mengelola data kelompok tani serta draf kabar kegiatan kelompok/lembaga desa |

Akun pengelola awal untuk pengembangan lokal disiapkan oleh [UserSeeder.php](database/seeders/UserSeeder.php). Saat menjalankan instansiasi publik atau uji coba lokal, ubah kredensial bawaan dan sesuaikan nilai `DEMO_LOGIN_ENABLED` pada `.env`.

## Skema basis data utama

Migrasi pada `database/migrations/` membangun 13 tabel domain inti di luar tabel bawaan Laravel (`cache`, `jobs`, `sessions`):

| Tabel | Peran data |
| --- | --- |
| `village_profiles` | Identitas desa, data statistik ganda BPS & Monografi, IDM, visi misi, informasi kontak terverifikasi, toggle AI, dan metadata SEO beranda |
| `officials` | Daftar perangkat desa, pengurus BUMDes, serta lembaga kemasyarakatan beserta urutan tampilan |
| `posts` | Artikel kabar, pengumuman bansos PKH, agenda, dan edukasi pascapanen dengan status tayang serta relasi penulis dan produk |
| `slug_histories` | Riwayat perubahan slug artikel untuk menjaga pengalihan `301` agar tautan lama tetap valid |
| `farmer_groups` | Direktori unit tani BUMDes dan kelompok tani beserta luas lahan, komoditas, kalender tanam, dan catatan verifikasi |
| `commodity_prices` | Referensi harga pangan Bapanas dan HPP Bulog, kadar air standar (`14%`), sumber kebijakan, serta pengaktifan kalkulator |
| `products` | Katalog komoditas BUMDes dan produk UMKM warga lengkap dengan sektor, kategori, status stok, dan foto |
| `buyer_inquiries` | Tiket permintaan pembelian `#BMD-YYYYMM-XXXX` dari pembeli luar desa beserta status tindak lanjut BUMDes |
| `galleries` | Dokumentasi foto dan video lapangan beserta teks alternatif aksesibilitas (`alt_text`) dan penanda unggulan |
| `messages` | Pesan dan aspirasi warga dari formulir `/kontak` lengkap dengan penanda status dibaca |
| `citizen_questions` | Log pertanyaan pengunjung yang masuk ke asisten Sahabat Mulya, status terjawab, serta rujukan halaman sumber |
| `weather_caches` | Penyimpanan respons JSON prakiraan cuaca BMKG per kode wilayah `adm4` dan waktu kedaluwarsa cache |
| `users` | Akun pengelola CMS dengan peran berbasis RBAC (`super_admin`, `staff`, `bumdes`, `kontributor`) |

## Struktur direktori proyek

```text
.
├── app
│   ├── Console/Commands        # Perintah artisan media:optimize-assets untuk WebP & OG
│   ├── Http
│   │   ├── Controllers
│   │   │   ├── Admin           # 11 controller modul CMS & autentikasi /admin
│   │   │   └── ...             # Controller 10 halaman publik, AI chatbot, & SEO
│   │   └── Middleware          # EnsureSuperAdmin & NormalizePublicRequests
│   ├── Models                  # 12 model Eloquent domain desa + User
│   ├── Providers               # View composer layout publik dan error 404
│   ├── Services                # BmkgWeatherService, DryingCalculatorService, SahabatMulyaService
│   └── Support                 # ImageVariantService, LetterGuideCatalog, SeoHelper, TextHelper, UploadHelper
├── assets                      # Foto lapangan, video desa, ilustrasi 2.5D, dan turunan WebP
├── bootstrap                   # Inisialisasi Laravel, trustProxies, dan middleware global
├── config                      # Konfigurasi aplikasi, database, layanan AI, dan sesi
├── database
│   ├── migrations              # Skema tabel domain desa dan penyesuaian kontak opsional
│   └── seeders                 # Data awal terverifikasi Desa Marga Mulya & media publik
├── public
│   ├── css                     # app.css (antarmuka publik) & admin.css (panel CMS)
│   ├── fonts                   # Font lokal Fredoka, Nunito, dan berkas lisensi OFL
│   └── js                      # app.js (widget AI, kalkulator, lightbox, dialog) & admin.js
├── resources/views             # Blade layout, partial komponen, 10 view publik, & modul admin
├── routes                      # Definisi seluruh rute publik, API internal widget, SEO, dan CMS
└── tests/Feature               # PublicPagesTest dan AdminCmsTest
```

## Sumber data dan atribusi

Seluruh data statistik dan acuan kebijakan yang ditampilkan pada aplikasi mencantumkan sumber terverifikasi:

1. **BPS Kabupaten Tangerang** (*Kecamatan Mauk dalam Angka*, terbit 2025): proyeksi penduduk `8.449 jiwa` (pertengahan 2024) dan luas wilayah `6,14 km2`, serta data **BPS Podes 2021** (`5,84 km2`).
2. **Monografi Desa Marga Mulya** (November 2023): jumlah penduduk `7.856 jiwa` (`3.854` laki-laki dan `4.002` perempuan), `5 RW` / `25 RT`, luas `700,1 ha`, rincian mata pencaharian (`1.180` petani dan buruh tani), serta kajian sejarah nama Marga Mulya.
3. **Indeks Desa Membangun (IDM) Kemendesa PDTT** (2024): status **Maju** dengan skor `0,7473`.
4. **API Terbuka Prakiraan Cuaca Publik BMKG**: data prakiraan 3-jam per kode wilayah `adm4=36.03.08.2008`.
5. **Badan Pangan Nasional (Bapanas) & Perum Bulog**: acuan harga pipilan kering kadar air `14%`, gabah kering panen (GKP), dan dokumentasi serapan panen jagung BUMDes Cipta Mulya Bersih.
6. **Tipografi lokal (SIL Open Font License)**: font `Fredoka` dan `Nunito` disimpan langsung di `public/fonts/`.

## Instalasi lokal, konfigurasi lingkungan, dan pengujian otomatis

### Prasyarat lingkungan

Lingkungan lokal membutuhkan PHP `8.3+` (dengan ekstensi `pdo_mysql` atau `pdo_sqlite`, `mbstring`, `openssl`, dan `gd` beserta dukungan WebP), Composer `2.x`, serta MySQL `8.0+` atau MariaDB `10.6+` (pengujian otomatis PHPUnit memakai SQLite *in-memory* sesuai [phpunit.xml](phpunit.xml)).

### Langkah pemasangan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
php artisan serve --port=8000
```

Buka `http://localhost:8000` di peramban untuk mengakses beranda publik atau `http://localhost:8000/admin/login` untuk panel CMS. Apabila Anda menambahkan foto baru di folder `assets/`, jalankan perintah berikut untuk menghasilkan turunan WebP responsif dan gambar Open Graph:

```bash
php artisan media:optimize-assets
```

### Variabel lingkungan penting

Salin dan sesuaikan variabel berikut pada berkas `.env` lokal Anda tanpa pernah mengunggah nilai kredensial asli ke repositori Git:

| Variabel | Contoh nilai | Keterangan |
| --- | --- | --- |
| `APP_URL` | `http://localhost:8000` | URL dasar aplikasi untuk penulisan Canonical URL, Open Graph, dan `sitemap.xml` |
| `DB_CONNECTION` | `mysql` | Penggerak basis data utama (`mysql` atau `sqlite`) |
| `META_API_KEY` | (isi kunci pribadi) | Kunci API Meta Llama untuk Sahabat Mulya dan asisten penulisan artikel CMS |
| `META_AI_BASE_URL` | `https://api.llama.com/compat/v1` | Titik akhir OpenAI-compatible API Meta |
| `META_AI_MODEL` | `Llama-4-Maverick-17B-128E-Instruct-FP8` | Identitas model bahasa yang digunakan |
| `GEMINI_API_KEY` | (opsional) | Kunci cadangan opsional apabila beralih ke penyedia Gemini |
| `DEMO_LOGIN_ENABLED` | `true` | Mengaktifkan tombol masuk satu klik di `/admin/login` untuk penjurian atau demo lokal |

### Pengujian otomatis

Suite pengujian otomatis mencakup `PublicPagesTest` (verifikasi 10 rute publik, pengalihan `301`, kalkulator kadar air `14%`, formulir permintaan `#BMD`, pengamanan prompt injection dan penangguhan sementara `1x24` jam pada chatbot, serta endpoint SEO) dan `AdminCmsTest` (autentikasi, pembatasan peran RBAC, pengelolaan konten CMS, dan demo login):

```bash
php artisan test
```
