<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@margamulya.desa.id')->first();
        $riska = User::where('email', 'riska@margamulya.desa.id')->first();
        $renita = User::where('email', 'renita@margamulya.desa.id')->first();
        $bumdesUser = User::where('email', 'bumdes@margamulya.desa.id')->first();

        $jagungProduct = Product::where('slug', 'jagung-pipil-hibrida-bumdes')->first();
        $gabahProduct = Product::where('slug', 'gabah-beras-sawah-kelompok-tani')->first();

        $jagungPostImg = AssetSeederHelper::copyFromAssets(
            'lahan-budidaya-jagung-bumdes.jpg',
            'posts/panen-jagung-bumdes.jpg'
        );
        $kantorPostImg = AssetSeederHelper::copyFromAssets(
            'papan-lembaga-kantor-desa.jpg',
            'posts/papan-kantor-desa.jpg'
        );
        $jalanPostImg = AssetSeederHelper::copyFromAssets(
            'jalan-permukiman-dan-umkm-warga.jpg',
            'posts/akses-jalan-warga.jpg'
        );
        $lahanPostImg = AssetSeederHelper::copyFromAssets(
            'jalan-cor-penghubung-tambak.jpg',
            'posts/persiapan-lahan-tani.jpg'
        );
        $saungPostImg = AssetSeederHelper::copyFromAssets(
            'saung-bambu-petani-desa.jpg',
            'posts/saung-petani-desa.jpg'
        );
        $sawahPostImg = AssetSeederHelper::copyFromAssets(
            'hamparan-lahan-tani-terbuka.jpg',
            'posts/hamparan-lahan-tani.jpg'
        );

        $posts = [
            [
                'title' => 'Jadwal dan Persyaratan Penyaluran Bantuan Sosial PKH Triwulanan',
                'slug' => 'jadwal-persyaratan-penyaluran-bantuan-sosial-pkh',
                'category' => 'pengumuman',
                'excerpt' => 'Cara mengecek status penerima PKH, daftar berkas yang harus dibawa, dan kapan warga perlu datang ke Kantor Desa Marga Mulya.',
                'content' => "Penyaluran bantuan Program Keluarga Harapan (PKH) dilakukan setiap tiga bulan sekali bersama dinas sosial dan staf Bidang Pemerintahan desa.\n\nBerdasarkan keterangan staf kantor desa pada 27 November 2026, loket di balai desa dibagi menjadi tiga tugas agar antrean warga lebih cepat:\n1. Bidang Pelayanan mengurus surat pengantar dan surat keterangan warga.\n2. Bidang Pemerintahan mendata usulan bansos warga dan mengecek kelengkapan berkas keluarga.\n3. Operator sistem memasukkan data usulan ke aplikasi pengajuan bantuan resmi.\n\n## Cek Status Penerima Sebelum ke Kantor Desa\nWarga bisa mengecek nama penerima terlebih dahulu lewat HP di situs resmi Kementerian Sosial [cekbansos.kemensos.go.id](https://cekbansos.kemensos.go.id). Jam buka kantor juga bisa dilihat di [halaman Informasi & Layanan](/informasi).\n\n## Berkas yang Perlu Dibawa\n- KTP asli dan 1 lembar fotokopi.\n- Fotokopi Kartu Keluarga (KK) terbaru, plus akta lahir atau surat sekolah anak jika ada anggota keluarga baru.\n- Kartu Keluarga Sejahtera (KKS) atau surat undangan pembagian.\n- Surat pengantar Ketua RT/RW jika pindah alamat atau kartu hilang.\n\n## Kapan Harus Datang ke Balai Desa?\nDatanglah pada hari kerja Senin s.d. Jumat pukul 08.00 s.d. 15.00 WIB bila nama belum masuk daftar penerima, ada salah ketik NIK/KK, atau perlu pengantar baru. Jika berhalangan datang, kirim pertanyaan lebih dulu lewat [formulir Kontak Desa](/kontak).",
                'thumbnail' => $kantorPostImg,
                'image_alt' => 'Papan nama kelembagaan Kantor Desa Marga Mulya Kecamatan Mauk',
                'meta_title' => 'Syarat & Alur Bansos PKH Triwulanan | Desa Marga Mulya',
                'meta_description' => 'Berkas wajib, cara cek status penerima Kemensos, dan alur pendataan bantuan sosial PKH triwulanan di Kantor Desa Marga Mulya, Mauk.',
                'wa_share_text' => 'Info Warga Marga Mulya: Cek syarat & alur pengajuan bantuan sosial PKH triwulanan sebelum ke kantor desa.',
                'source_reference' => 'Wawancara staf Bidang Pemerintahan Desa Marga Mulya (27 November 2026)',
                'is_published' => true,
                'published_at' => '2026-11-28 08:30:00',
                'created_at' => '2026-11-28 08:15:00',
                'updated_at' => '2026-11-28 08:30:00',
                'user_id' => $renita?->id ?? $admin?->id,
            ],
            [
                'title' => 'Panduan Lengkap Syarat Pengurusan Surat Pengantar di Kantor Desa',
                'slug' => 'panduan-syarat-pengurusan-surat-pengantar-kantor-desa',
                'category' => 'layanan',
                'excerpt' => 'Daftar berkas SKU, SKTM, Domisili, dan pengantar KTP atau KK supaya warga cukup datang sekali ke Kantor Desa Marga Mulya.',
                'content' => "Loket pelayanan surat di Kantor Desa Marga Mulya (Jl. Raya Tanjung Kait, Kecamatan Mauk) buka Senin s.d. Jumat pukul 08.00 s.d. 15.00 WIB. Hari Sabtu, Minggu, dan tanggal merah kantor tutup.\n\nKarena ojek online masih jarang masuk ke desa, sebaiknya siapkan semua berkas dari rumah lewat daftar periksa di [halaman Informasi & Layanan](/informasi) supaya tidak bolak-balik.\n\n## Berkas Dasar Semua Jenis Surat\n1. Surat pengantar asli bertanda tangan Ketua RT dan Ketua RW setempat.\n2. KTP asli dan 1 lembar fotokopi.\n3. Fotokopi Kartu Keluarga (KK) terbaru.\n4. Nomor HP atau WhatsApp aktif untuk kabar tindak lanjut.\n\n## Tambahan Khusus per Jenis Surat\n- Untuk Surat Keterangan Usaha (SKU), tuliskan jenis usaha dan alamat kampung lokasi usaha.\n- Untuk Surat Keterangan Tidak Mampu (SKTM), sebutkan tujuan pemakaiannya seperti keringanan biaya sekolah/kuliah atau berobat.\n- Untuk Surat Domisili, warga pendatang harap bawa pengantar pindah sementara atau keterangan pemilik kontrakan.\n- Untuk pengantar KTP/KK baru atau ubah data, bawa KK asli beserta bukti pendukung seperti buku nikah, akta lahir, atau ijazah.\n\n## Waktu Urus & Tanya Sebelum Berangkat\nKalau berkas RT/RW lengkap dan pimpinan desa ada di tempat, surat diproses pada hari kerja yang sama. Konfirmasi pertanyaan khusus bisa dikirim lewat [halaman Kontak Desa](/kontak) atau memeriksa rujukan resmi margamulya-mauk.desa.id melalui [halaman Informasi & Layanan](/informasi).",
                'thumbnail' => $jalanPostImg,
                'image_alt' => 'Suasana akses jalan permukiman dan usaha warga menuju Kantor Desa Marga Mulya',
                'meta_title' => 'Syarat SKU, SKTM & Domisili Kantor Desa',
                'meta_description' => 'Panduan berkas pengantar RT/RW, KTP, KK untuk SKU, SKTM, surat domisili, dan pengantar KTP/KK di Kantor Desa Marga Mulya.',
                'wa_share_text' => 'Info Layanan Desa: Pastikan pengantar RT/RW, KTP, dan KK lengkap sebelum datang ke Kantor Desa Marga Mulya (Senin-Jumat 08.00-15.00 WIB).',
                'source_reference' => 'Wawancara staf Bidang Pelayanan Desa Marga Mulya (27 November 2026)',
                'is_published' => true,
                'published_at' => '2026-11-27 14:20:00',
                'created_at' => '2026-11-27 14:00:00',
                'updated_at' => '2026-11-27 14:20:00',
                'user_id' => $riska?->id ?? $admin?->id,
            ],
            [
                'title' => 'BUMDes Cipta Mulya Bersih Salurkan 1.930 kg Jagung Pipil ke Perum Bulog',
                'slug' => 'bumdes-cipta-mulya-bersih-salurkan-jagung-ke-bulog',
                'category' => 'berita',
                'excerpt' => 'Cerita panen Mei 2026 saat BUMDes Cipta Mulya Bersih menyalurkan 1.930 kg jagung pipil dari Kampung Nagrek ke Gudang Bulog Cikande seharga Rp6.400/kg.',
                'content' => "Pada Mei 2026, BUMDes Cipta Mulya Bersih yang diketuai Heri Ogong menjual 1.930 kg jagung pipil ke Gudang Perum Bulog Cikande seharga Rp6.400/kg dengan nilai kotor sekitar Rp12.352.000 (Tangerang Ekspres, 20 Mei 2026).\n\nJagung itu ditanam di lahan Kampung Nagrek RT 04/RW 04 seluas sekitar 6.000 m² dari total 1,1 hektar lahan desa. Pengiriman sekitar 2 ton hasil panen ke Bulog Cikande ikut dikawal Polsek Mauk dan aparatur desa (Tangerang Ekspres, 12 Mei 2026).\n\n## Pelajaran dari Penjemuran Panen Mei 2026\nSaat diwawancara pada 27 November 2026, staf desa bercerita bahwa lahan bekas panen kini sedang dibersihkan untuk tanam baru. Dari pengiriman Mei 2026, pengurus mencatat satu pelajaran penting: kalau jagung dijemur lewat batas kadar air 14%, berat timbangan menyusut sementara harga beli di gudang tetap Rp6.400/kg.\n\n## Alat Bantu Gratis untuk Petani & Pembeli\nPetani sekarang bisa memakai dua alat bantu di website ini:\n- [Jadwal Jemur BMKG Desa Marga Mulya](/pertanian#jadwal-jemur) untuk melihat jam cerah per 3 jam sebelum menggelar terpal.\n- [Kalkulator Jual Basah vs Kering](/bumdes#kalkulator-jemur) untuk menghitung langsung untung rugi sebelum ongkos jemur dan angkut.\n\nPembeli dari luar desa yang butuh pasokan jagung atau hasil tani lain juga bisa mengisi [Formulir Permintaan Pembelian BUMDes](/bumdes#permintaan-pembelian).",
                'thumbnail' => $jagungPostImg,
                'image_alt' => 'Lahan budidaya jagung hibrida ketahanan pangan di Desa Marga Mulya Kecamatan Mauk',
                'meta_title' => 'Serapan 1.930 kg Jagung BUMDes ke Bulog | Desa Marga Mulya',
                'meta_description' => 'Laporan penyerapan Mei 2026 sebesar 1.930 kg jagung pipil BUMDes Cipta Mulya Bersih ke Bulog Cikande Rp6.400/kg dan evaluasi kadar air.',
                'wa_share_text' => 'Kabar Tani Marga Mulya: Catatan serapan 1.930 kg jagung BUMDes ke Bulog Cikande dan cara mencegah susut bobot saat penjemuran.',
                'related_product_id' => $jagungProduct?->id,
                'source_reference' => 'Tangerang Ekspres (12 & 20 Mei 2026) & Wawancara Staf Desa (27 November 2026)',
                'is_published' => true,
                'published_at' => '2026-11-26 11:10:00',
                'created_at' => '2026-11-26 11:00:00',
                'updated_at' => '2026-11-26 11:10:00',
                'user_id' => $bumdesUser?->id ?? $admin?->id,
            ],
            [
                'title' => 'Cara Jemur Jagung Sampai Kadar Air 14 Persen Tanpa Susut Berlebih',
                'slug' => 'cara-jemur-jagung-sampai-ka-14-persen',
                'category' => 'edukasi',
                'excerpt' => 'Tips mudah mengecek kekeringan jagung di lapangan, membaca jadwal jemur BMKG, dan menjaga kadar air pas 14% supaya berat tidak hilang.',
                'content' => "Harga jual jagung sangat ditentukan oleh kadar airnya. Menurut aturan SE Kepala Bapanas Nomor 457/2026 (10 November 2026), jagung pipil kering kadar air 14% di gudang Bulog dihargai Rp6.400/kg, sedangkan jagung basah kadar air 18 s.d. 20% di tingkat petani dihargai Rp5.500/kg.\n\n## Kenapa Tidak Boleh Jemur Terlalu Kering?\nContoh hitungan untuk 1 ton (1.000 kg) jagung dengan kadar air awal 20%. Jika dijemur pas ke 14%, berat akhirnya menjadi 930,2 kg senilai Rp5.953.488. Tapi jika terlanjur kering ke 12%, beratnya menyusut lagi ke 909,1 kg dengan harga per kilo tetap Rp6.400/kg, sehingga petani rugi sekitar Rp135.306 per ton. Anda bisa mencoba angka panen sendiri di [Kalkulator Jual Basah vs Kering](/bumdes#kalkulator-jemur).\n\n## Cara Mengecek Kekeringan Jagung\n- Jika punya alat ukur kadar air (moisture meter), ambil segenggam biji dari 5 titik terpal yang berbeda lalu aduk rata sebelum diukur.\n- Jika belum ada alat ukur di sawah, cek dengan cara tradisional: biji jagung kadar air sekitar 14% sudah terasa keras saat digigit dan berbunyi nyaring saat diremas di tangan. Tes ini hanya perkiraan dan tetap perlu dicek alat timbang di gudang.\n\n## Langkah Aman di Lantai Jemur\n1. Cek dulu [Jadwal Jemur BMKG Desa Marga Mulya](/pertanian#jadwal-jemur) setiap pagi supaya tidak kehujanan di tengah hari.\n2. Tebar jagung setebal 5 s.d. 7 cm di atas terpal bersih dan balik setiap 2 jam pada jam panas efektif 08.00 s.d. 15.00 WIB.\n3. Segera gulung terpal sebelum jam 15.30 WIB saat udara mulai lembap, lalu cek juga [syarat mutu kirim jagung ke gudang Bulog](/kabar/syarat-jual-jagung-ke-bulog).",
                'thumbnail' => $sawahPostImg,
                'image_alt' => 'Lahan pertanian pascapanen dan area penjemuran hasil tani Desa Marga Mulya',
                'meta_title' => 'Cara Jemur Jagung Tepat Kadar Air 14% | Desa Marga Mulya',
                'meta_description' => 'Cara cek kadar air jagung, jadwal jemur BMKG, dan simulasi susut bobot menuju KA 14% standar Bulog Rp6.400/kg.',
                'wa_share_text' => 'Panduan Tani: Menjemur jagung tepat ke KA 14% menjaga bobot tetap tinggi. Cek jadwal jemur & kalkulator susut di Portal Desa Marga Mulya.',
                'related_product_id' => $jagungProduct?->id,
                'source_reference' => 'SE Kepala Bapanas 457/2026 & Evaluasi Kasus 1.930 kg BUMDes Marga Mulya',
                'is_published' => true,
                'published_at' => '2026-11-25 09:45:00',
                'created_at' => '2026-11-25 09:30:00',
                'updated_at' => '2026-11-25 09:45:00',
                'user_id' => $admin?->id,
            ],
            [
                'title' => 'Syarat Mutu dan Alur Jual Jagung Pipil ke Gudang Perum Bulog',
                'slug' => 'syarat-jual-jagung-ke-bulog',
                'category' => 'edukasi',
                'excerpt' => 'Kenapa jagung bisa ditolak atau dipotong harga di gudang Bulog, daftar harga acuan terbaru, dan hal yang wajib dicek sebelum kirim muatan.',
                'content' => "Gudang Perum Bulog menjadi salah satu tujuan jual utama bagi BUMDes Cipta Mulya Bersih dan petani di Kecamatan Mauk. Supaya muatan tidak ditolak atau dipotong harga saat ditimbang, mutu jagung perlu dijaga sejak panen.\n\n## Penyebab Umum Jagung Ditolak Gudang\n- Kadar air masih tinggi di atas 14%, karena biji mudah berjamur jika disimpan lama di karung.\n- Terkena jamur berbahaya (aflatoksin), biasanya terjadi karena jagung basah terlalu lama menumpuk atau kehujanan saat dijemur.\n- Masih banyak potongan tongkol, kotoran, atau biji busuk di dalam karung (mengacu standar mutu jagung SNI 8926:2020).\n\n## Daftar Harga Acuan Pemerintah Terbaru\nMengacu SE Kepala Bapanas No. 457/2026 tanggal 10 November 2026:\n- Jagung kering KA 14% di gudang Bulog: Rp6.400/kg.\n- Jagung kering KA 15% untuk pakan peternak: Rp5.800/kg.\n- Jagung basah KA 18 s.d. 20% di tingkat petani: Rp5.500/kg.\nDaftar lengkap termasuk harga gabah bisa dicek di [Papan Harga Acuan Komoditas](/pertanian#harga-acuan).\n\n## Yang Perlu Disiapkan Sebelum Mengirim Muatan\n1. Jemur sampai kadar air mendekati 14% mengikuti panduan [cara jemur jagung tanpa susut berlebih](/kabar/cara-jemur-jagung-sampai-ka-14-persen).\n2. Hitung dulu biaya jemur dan sewa angkut ke Gudang Bulog Cikande di [Kalkulator Jual Basah vs Kering](/bumdes#kalkulator-jemur).\n3. Kabari pengurus dan catat jadwal kirim lewat [halaman BUMDes & Pasar](/bumdes).",
                'thumbnail' => $lahanPostImg,
                'image_alt' => 'Jalur akses jalan beton pengangkutan komoditas panen Desa Marga Mulya',
                'meta_title' => 'Syarat Mutu Jual Jagung ke Bulog | Desa Marga Mulya',
                'meta_description' => 'Penyebab jagung ditolak gudang Bulog, batas kadar air 14%, acuan harga Bapanas 457/2026, serta persiapan angkut panen.',
                'wa_share_text' => 'Catat Syarat Bulog: Jagung pipil KA 14% bebas jamur & kotoran acuan Rp6.400/kg. Hitung biaya angkut di Portal Desa Marga Mulya.',
                'related_product_id' => $jagungProduct?->id,
                'source_reference' => 'SE Kepala Bapanas 457/2026 & Rujukan Mutu SNI 8926:2020',
                'is_published' => true,
                'published_at' => '2026-11-24 15:10:00',
                'created_at' => '2026-11-24 15:00:00',
                'updated_at' => '2026-11-24 15:10:00',
                'user_id' => $bumdesUser?->id ?? $admin?->id,
            ],
            [
                'title' => 'Kalender Tanam Padi dan Jagung Marga Mulya Menghadapi Musim Hujan',
                'slug' => 'kalender-tanam-padi-dan-jagung-marga-mulya',
                'category' => 'edukasi',
                'excerpt' => 'Saran pengaturan saluran air dan waktu tanam padi serta jagung menghadapi curah hujan tinggi akhir 2026 sampai awal 2027.',
                'content' => "Menurut prakiraan BMKG Banten, curah hujan mulai meningkat di akhir Desember 2026 dan puncaknya jatuh pada Januari s.d. Maret 2027.\n\nUntuk Kelompok Tani Melati, Kelompok Tani Jamblang, serta kebun BUMDes di Kampung Nagrek RT 04/RW 04 yang selesai dibersihkan, jadwal tanam dan saluran air perlu disiapkan lebih awal agar tanaman tidak terendam.\n\n## Menyiapkan Sawah & Saluran Air\n1. Selesaikan olah tanah dan pemupukan dasar sebelum hujan lebat turun agar pupuk tidak hanyut.\n2. Untuk jagung di lahan darat Kampung Nagrek, buat parit pembuangan air di pinggir bedengan supaya akar tidak tergenang lebih dari sehari.\n3. Sesuaikan jadwal tanam lokal dengan penyuluh tani dan daftar kelompok di [Direktori Kelompok Tani](/pertanian#kelompok-tani).\n\n## Menghadapi Panen di Bulan Hujan\nJika waktu panen jatuh saat sering hujan sore, cek [Jadwal Jemur 3 Jam BMKG](/pertanian#jadwal-jemur) setiap pagi sebelum menjemur. Kalau cuaca tidak memungkinkan, bandingkan dulu hasil jual basah di [Kalkulator Jual Basah vs Kering](/bumdes#kalkulator-jemur).",
                'thumbnail' => $saungPostImg,
                'image_alt' => 'Saung peristirahatan petani di tengah hamparan lahan Desa Marga Mulya',
                'meta_title' => 'Kalender Tanam Padi & Jagung 2026/2027 | Desa Marga Mulya',
                'meta_description' => 'Penyesuaian jadwal tanam padi sawah dan jagung hibrida Desa Marga Mulya menghadapi puncak musim hujan Provinsi Banten.',
                'wa_share_text' => 'Kalender Tani Marga Mulya: Siapkan drainase guludan jagung & cek jadwal jemur BMKG menjelang puncak musim hujan.',
                'related_product_id' => $gabahProduct?->id,
                'source_reference' => 'BMKG (Prakiraan Musim Hujan Banten) & Kelompok Tani Desa',
                'is_published' => true,
                'published_at' => '2026-11-23 13:05:00',
                'created_at' => '2026-11-23 13:00:00',
                'updated_at' => '2026-11-23 13:05:00',
                'user_id' => $riska?->id ?? $admin?->id,
            ],
            [
                'title' => 'Musyawarah Persiapan Musim Tanam & Penyaluran Komoditas BUMDes',
                'slug' => 'musyawarah-persiapan-musim-tanam-bumdes',
                'category' => 'agenda',
                'excerpt' => 'Rencana rapat bersama pengurus BUMDes Cipta Mulya Bersih, Kelompok Tani Melati, Jamblang, dan penyuluh tani untuk musim tanam baru.',
                'content' => "Pengelola desa dan BUMDes Cipta Mulya Bersih menjadwalkan rapat bersama Kelompok Tani Melati, Kelompok Tani Jamblang, serta penyuluh pertanian lapangan (PPL) untuk menyiapkan musim tanam baru.\n\n## Hal yang Akan Dibahas\n1. Menentukan jadwal olah tanah di kebun jagung BUMDes Kampung Nagrek RT 04/RW 04.\n2. Memperbarui catatan luas tanam aktif dan kontak pengurus di [Direktori Kelompok Tani](/pertanian#kelompok-tani).\n3. Menyepakati cara catat kadar air dan tindak lanjut pesanan pembeli yang masuk lewat [halaman BUMDes & Pasar](/bumdes).\n\nHasil keputusan rapat akan ditulis kembali di [Kabar & Agenda Desa](/kabar) setelah pertemuan selesai agar semua warga dan petani bisa membacanya.",
                'thumbnail' => $kantorPostImg,
                'image_alt' => 'Kantor Desa Marga Mulya lokasi musyawarah perencanaan musim tanam dan BUMDes',
                'meta_title' => 'Musyawarah Musim Tanam & BUMDes | Desa Marga Mulya',
                'meta_description' => 'Agenda koordinasi musim tanam bersama BUMDes Cipta Mulya Bersih dan Kelompok Tani Desa Marga Mulya di Balai Desa.',
                'wa_share_text' => 'Agenda Desa: Rencana koordinasi musim tanam & pengelolaan lahan BUMDes Cipta Mulya Bersih di Balai Desa Marga Mulya.',
                'event_date' => '2026-12-08 09:00:00',
                'event_location' => 'Balai Kantor Desa Marga Mulya, Jl. Raya Tanjung Kait',
                'related_product_id' => $jagungProduct?->id,
                'source_reference' => 'Catatan Koordinasi Lapangan Desa Marga Mulya (27 November 2026)',
                'is_published' => true,
                'published_at' => '2026-11-28 16:40:00',
                'created_at' => '2026-11-28 16:30:00',
                'updated_at' => '2026-11-28 16:40:00',
                'user_id' => $admin?->id,
            ],
        ];

        Post::withoutTimestamps(function () use ($posts): void {
            foreach ($posts as $post) {
                Post::updateOrCreate(
                    ['slug' => $post['slug']],
                    $post
                );
            }
        });
    }
}
