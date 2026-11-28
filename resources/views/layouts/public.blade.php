@php
  $canonical = \App\Support\SeoHelper::canonicalUrl(request());
  $isPreview = \App\Support\SeoHelper::isPreviewHost(request());
  $defaultTitle = $villageProfile?->seo_meta_title ?: (($villageProfile->village_name ?? 'Desa Marga Mulya') . ' | Layanan Warga & Pertanian');
  $defaultDescription = $villageProfile?->seo_meta_description ?: ($villageProfile->tagline ?? 'Informasi layanan surat, jadwal jemur petani, dan hasil tani BUMDes Desa Marga Mulya, Kecamatan Mauk.');
  $defaultOgImage = \App\Support\TextHelper::ogImageUrl($villageProfile?->hero_media) ?: asset('storage/hero/hamparan-sawah-marga-mulya.jpg');
  $defaultRobots = $isPreview ? 'noindex, nofollow' : 'index, follow';
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', $defaultTitle)</title>
  <meta name="description" content="@yield('meta_description', $defaultDescription)">
  <meta name="robots" content="@yield('robots', $defaultRobots)">
  @unless(View::hasSection('suppress_canonical'))
    <link rel="canonical" href="{{ $canonical }}">
  @endunless

  <meta property="og:locale" content="id_ID">
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:site_name" content="{{ $villageProfile->village_name ?? 'Desa Marga Mulya' }}">
  <meta property="og:title" content="@yield('title', $defaultTitle)">
  <meta property="og:description" content="@yield('meta_description', $defaultDescription)">
  @unless(View::hasSection('suppress_canonical'))
    <meta property="og:url" content="{{ $canonical }}">
  @endunless
  <meta property="og:image" content="@yield('og_image', $defaultOgImage)">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('title', $defaultTitle)">
  <meta name="twitter:description" content="@yield('meta_description', $defaultDescription)">
  <meta name="twitter:image" content="@yield('og_image', $defaultOgImage)">

  @stack('head_links')
  <link rel="preload" href="{{ asset('fonts/fredoka-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="{{ \App\Support\TextHelper::assetVersioned('css/app.css') }}">
  @stack('jsonld')
</head>
<body class="{{ request()->routeIs('beranda') ? 'is-home' : 'is-subpage' }} paper-grain">
  <a href="#konten-utama" class="skip-link">Langsung ke konten utama</a>

  <header class="site-header">
    <div class="masthead-inner">
      <a href="{{ route('beranda') }}" class="masthead-wordmark">
        <span class="wordmark-badge" aria-hidden="true">@include('public.partials.icon', ['name' => 'wheat', 'size' => 20])</span>
        <strong>{{ $villageProfile->village_name ?? 'Desa Marga Mulya' }}</strong>
        <span class="wordmark-slash" aria-hidden="true">/</span>
        <em>{{ $villageProfile->subdistrict_name ?? 'Kecamatan Mauk' }}</em>
      </a>

      <nav class="site-nav" aria-label="Navigasi Utama">
        <div id="public-nav-panel" class="nav-panel">
          <div class="nav-curtain-head">
            <span class="nav-curtain-title">{{ $villageProfile->village_name ?? 'Desa Marga Mulya' }}</span>
            <button type="button" id="public-menu-close" class="nav-curtain-close">Tutup</button>
          </div>

          <ul id="public-nav-list" class="nav-list">
            <li><a href="{{ route('beranda') }}" @if(request()->routeIs('beranda')) aria-current="page" @endif><span class="nav-label">Beranda</span></a></li>
            <li><a href="{{ route('profil') }}" @if(request()->routeIs('profil')) aria-current="page" @endif><span class="nav-label">Profil</span></a></li>
            <li><a href="{{ route('informasi.index') }}" @if(request()->routeIs('informasi.*')) aria-current="page" @endif><span class="nav-label">Layanan</span></a></li>
            <li><a href="{{ route('pertanian.index') }}" @if(request()->routeIs('pertanian.*')) aria-current="page" @endif><span class="nav-label">Pertanian</span></a></li>
            <li><a href="{{ route('bumdes.index') }}" @if(request()->routeIs('bumdes.*')) aria-current="page" @endif><span class="nav-label">BUMDes</span></a></li>
            <li><a href="{{ route('potensi.index') }}" @if(request()->routeIs('potensi.*')) aria-current="page" @endif><span class="nav-label">Potensi</span></a></li>
            <li><a href="{{ route('kabar.index') }}" @if(request()->routeIs('kabar.*')) aria-current="page" @endif><span class="nav-label">Kabar</span></a></li>
            <li><a href="{{ route('galeri.index') }}" @if(request()->routeIs('galeri.*')) aria-current="page" @endif><span class="nav-label">Galeri</span></a></li>
            <li><a href="{{ route('kontak.index') }}" @if(request()->routeIs('kontak.*')) aria-current="page" @endif><span class="nav-label">Kontak</span></a></li>
          </ul>

          <div class="nav-drawer-meta">
            <span>Jam Kantor: {{ $villageProfile->operating_hours ?? 'Senin s.d. Jumat, 08.00 s.d. 15.00 WIB' }}</span>
            @if(!empty($villageProfile->official_website_url))
              <button type="button" class="drawer-link-btn" data-open-pemdes-dialog aria-haspopup="dialog" aria-controls="pemdes-bridge-dialog">
                Situs Pemerintah Desa (margamulya-mauk.desa.id)
              </button>
            @endif
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}">
              {{ auth()->check() ? 'Buka Panel Pengelola' : 'Masuk Pengelola (Demo Juri)' }}
            </a>
          </div>
        </div>

        <div class="nav-header-actions">
          <a
            href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
            id="navbar-login-btn"
            class="nav-login-btn"
          >
            {{ auth()->check() ? 'Admin' : 'Login' }}
          </a>
          <button
            type="button"
            id="public-menu-toggle"
            class="menu-toggle"
            aria-expanded="false"
            aria-controls="public-nav-panel"
          >
            <span>Menu</span>
          </button>
        </div>
      </nav>
    </div>
  </header>

  <main id="konten-utama" tabindex="-1">
    @yield('content')
  </main>

  @include('public.partials.horizon-divider', ['variant' => 'paper-to-canopy'])

  <footer class="site-footer">
    <div class="container">
      @if(request()->routeIs('beranda'))
        <div class="footer-portal-split">
          <div class="portal-col">
            <h2>Butuh Urus Surat atau Cek PKH?</h2>
            <p>Cek dulu berkas yang harus dibawa agar tidak bolak-balik ke balai desa. Kantor buka {{ $villageProfile->operating_hours ?? 'Senin s.d. Jumat, 08.00 s.d. 15.00 WIB' }}.</p>
            <div class="portal-actions">
              <a href="{{ route('informasi.index') }}" class="btn btn-light-ghost">Lihat Syarat Surat</a>
              <a href="{{ route('kontak.index') }}" class="editorial-link is-light">Tanya Staf Lewat Formulir</a>
            </div>
          </div>
          <div class="portal-col portal-col-right">
            <h2>Mau Beli Hasil Tani atau Cek Cuaca Jemur?</h2>
            <p>Kirim permintaan pembelian hasil panen ke {{ $villageProfile->bumdes_name ?? 'BUMDes Cipta Mulya Bersih' }} atau cek jam cerah harian dari BMKG.</p>
            <div class="portal-actions">
              <a href="{{ route('bumdes.index') }}#permintaan-pembelian" class="btn btn-accent">Pesan Hasil Tani</a>
              <a href="{{ route('pertanian.index') }}#jadwal-jemur" class="btn btn-light-ghost">Cek Jadwal Jemur</a>
            </div>
          </div>
        </div>
      @endif

      <h2 class="sr-only">Informasi Website, Menu Halaman, dan Alamat Balai Desa</h2>

      <div class="footer-grid">
        <div>
          <h3>Tentang Website Ini</h3>
          <p>{{ $villageProfile->footer_about ?? '' }}</p>
          <p>Jam Kantor: {{ $villageProfile->operating_hours ?? '' }} ({{ $villageProfile->weekend_note ?? '' }}).</p>
          @if(!empty($villageProfile->official_website_url))
            <p>
              Situs Resmi Pemerintah Desa:
              <button type="button" class="footer-wa-link btn-link-inline" data-open-pemdes-dialog aria-haspopup="dialog" aria-controls="pemdes-bridge-dialog">
                margamulya-mauk.desa.id
              </button>
            </p>
          @endif
        </div>

        <div>
          <h3>Halaman Utama</h3>
          <ul class="footer-links footer-links-2col">
            <li><a href="{{ route('beranda') }}">Beranda</a></li>
            <li><a href="{{ route('profil') }}">Profil Desa</a></li>
            <li><a href="{{ route('informasi.index') }}">Syarat Surat &amp; PKH</a></li>
            <li><a href="{{ route('pertanian.index') }}">Jadwal Jemur &amp; Tani</a></li>
            <li><a href="{{ route('bumdes.index') }}">BUMDes &amp; Kalkulator</a></li>
            <li><a href="{{ route('potensi.index') }}">UMKM &amp; Pesisir</a></li>
            <li><a href="{{ route('kabar.index') }}">Kabar &amp; Agenda</a></li>
            <li><a href="{{ route('galeri.index') }}">Galeri Foto &amp; Video</a></li>
            <li><a href="{{ route('kontak.index') }}">Kontak &amp; Peta Kantor</a></li>
          </ul>
        </div>

        <div>
          <h3>Balai Kantor Desa</h3>
          <p>{{ $villageProfile->address ?? '' }}</p>
          <p>Kode Wilayah: {{ $villageProfile->adm4_code ?? '36.03.08.2008' }} &middot; Pos {{ $villageProfile->postal_code ?? '15530' }}</p>
          @if($villageProfile?->hasVerifiedPhone())
            <p>Telepon: {{ $villageProfile->phone }}</p>
          @endif
          @if($villageProfile?->hasVerifiedEmail())
            <p>Email: <a href="mailto:{{ $villageProfile->email }}" class="footer-wa-link">{{ $villageProfile->email }}</a></p>
          @endif
          @if($villageProfile?->hasVerifiedWhatsapp())
            <p>
              <a
                href="{{ $villageProfile->whatsappUrl('Halo staf Desa Marga Mulya, saya ingin bertanya soal layanan warga.') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="footer-wa-link"
              >
                Hubungi WhatsApp Kantor Desa
              </a>
            </p>
          @else
            <p>
              Untuk bertanya ke staf kantor desa, gunakan
              <a href="{{ route('kontak.index') }}" class="footer-wa-link">Formulir Kontak Warga</a>.
            </p>
          @endif
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; {{ date('Y') }} {{ $villageProfile->village_name ?? 'Desa Marga Mulya' }}, {{ $villageProfile->fullAdministrativeArea() }}.</span>
        <div class="footer-meta-links">
          <a href="{{ route('sitemap') }}" class="footer-cms-link">Peta Situs</a>
          <span aria-hidden="true">&middot;</span>
          <a href="{{ route('login') }}" class="footer-cms-link">Masuk Pengelola</a>
        </div>
      </div>
    </div>
  </footer>

  @if($villageProfile?->ai_enabled)
    <button
      type="button"
      id="sahabat-mulya-fab"
      class="ai-widget-fab"
      aria-haspopup="dialog"
      aria-controls="sahabat-mulya-dialog"
      aria-label="Tanya Sahabat Mulya"
    >
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
      </svg>
      <span class="fab-label">Tanya Sahabat Mulya</span>
    </button>

    <dialog id="sahabat-mulya-dialog" class="ai-dialog" closedby="any" aria-labelledby="sahabat-mulya-title">
      <div class="dialog-head">
        <div>
          <p id="sahabat-mulya-title" class="dialog-title">Tanya Sahabat Mulya</p>
          <p class="ai-dialog-sub">Tanya soal syarat surat, jam buka kantor desa, jadwal jemur panen, atau hasil tani BUMDes.</p>
        </div>
        <form method="dialog">
          <button type="submit" class="btn btn-outline btn-sm">Tutup</button>
        </form>
      </div>

      <div class="ai-dialog-body">
        <div class="ai-quick-prompts" aria-label="Contoh pertanyaan cepat">
          <button type="button" class="ai-chip" data-ai-prompt="Kapan jam kantor desa dan syarat mengurus surat SKU?">Syarat surat &amp; jam kantor</button>
          <button type="button" class="ai-chip" data-ai-prompt="Bagaimana jadwal jemur jagung hari ini menurut BMKG?">Jadwal jemur hari ini</button>
          <button type="button" class="ai-chip" data-ai-prompt="Berapa harga acuan jagung pipil kering dan jagung tingkat petani?">Harga jagung saat ini</button>
          <button type="button" class="ai-chip" data-ai-prompt="Siapa ketua BUMDes dan bagaimana riwayat penjualan jagung ke Bulog?">Profil BUMDes &amp; Bulog</button>
        </div>

        <div id="sahabat-mulya-output" class="ai-output" aria-live="polite">
          <p class="meta-line">Pilih salah satu pertanyaan di atas atau ketik pertanyaan Anda seputar desa.</p>
        </div>

        <form id="sahabat-mulya-form" class="ai-form" data-endpoint="{{ route('sahabat-mulya.ask') }}">
          <div class="field" style="margin-bottom: 0; flex: 1 1 auto;">
            <label for="sahabat-mulya-input" class="sr-only">Pertanyaan Anda</label>
            <input
              type="text"
              id="sahabat-mulya-input"
              name="question"
              placeholder="Contoh: Apa berkas bikin surat SKU?"
              maxlength="350"
              required
            >
          </div>
          <button type="submit" id="sahabat-mulya-submit" class="btn btn-primary">Kirim</button>
        </form>
        <p class="ai-guard-note">
          Jangan ketik NIK atau data pribadi di sini. Untuk urusan khusus, kirim lewat <a href="{{ route('kontak.index') }}">halaman Kontak</a>.
        </p>
      </div>
    </dialog>
  @endif

  @if(!empty($villageProfile?->official_website_url))
    <dialog id="pemdes-bridge-dialog" class="ai-dialog" closedby="any" aria-labelledby="pemdes-bridge-title">
      <div class="dialog-head">
        <div>
          <p id="pemdes-bridge-title" class="dialog-title">Situs Pemerintah Desa (margamulya-mauk.desa.id)</p>
          <p class="ai-dialog-sub">Akses cepat layanan Desa Marga Mulya, Kecamatan Mauk (Kode Kemendagri {{ $villageProfile->adm4_code ?? '36.03.08.2008' }}).</p>
        </div>
        <form method="dialog">
          <button type="submit" class="btn btn-outline btn-sm">Tutup</button>
        </form>
      </div>

      <div class="ai-dialog-body">
        <div class="pemdes-status-banner" role="note">
          <strong>Pemberitahuan Akses Domain Eksternal</strong>
          <p>
            Situs <code>margamulya-mauk.desa.id</code> kadang tidak bisa dibuka dari jaringan luar (error 403). Sambil menunggu aksesnya pulih, warga bisa langsung membuka panduan berkas surat, profil perangkat, tanya lewat chatbot desa, atau kirim pesan ke staf di bawah ini.
          </p>
        </div>

        <div class="pemdes-bridge-grid">
          <div class="pemdes-bridge-card">
            <div>
              <h3>Daftar Berkas Surat &amp; PKH</h3>
              <p>Cek kelengkapan berkas SKU, SKTM, Domisili, dan Pengantar KTP atau KK dari rumah sebelum ke loket.</p>
            </div>
            <a href="{{ route('informasi.index') }}#surat-surat-keterangan-usaha-sku" class="btn btn-primary btn-sm" data-pemdes-close-link>Buka Daftar Berkas</a>
          </div>

          <div class="pemdes-bridge-card">
            @if($villageProfile?->ai_enabled)
              <div>
                <h3>Tanya Chatbot Desa</h3>
                <p>Tanyakan jam buka kantor desa, syarat surat, jadwal jemur BMKG, atau info BUMDes lewat asisten chat warga.</p>
              </div>
              <button
                type="button"
                id="pemdes-launch-ai"
                class="btn btn-accent btn-sm"
                data-pemdes-ask="Kapan jam buka kantor desa dan apa saja syarat mengurus surat pengantar di Balai Desa Marga Mulya?"
              >
                Tanya Chatbot Desa
              </button>
            @else
              <div>
                <h3>Jadwal Jemur Panen BMKG</h3>
                <p>Pantau prakiraan cuaca 3 jam BMKG khusus Desa Marga Mulya dan harga acuan Bapanas.</p>
              </div>
              <a href="{{ route('pertanian.index') }}#jadwal-jemur" class="btn btn-accent btn-sm" data-pemdes-close-link>Cek Jadwal Jemur BMKG</a>
            @endif
          </div>

          <div class="pemdes-bridge-card">
            <div>
              <h3>Profil &amp; Perangkat Desa</h3>
              <p>Lihat data resmi BPS dan Monografi, daftar kampung wilayah, serta susunan perangkat desa.</p>
            </div>
            <a href="{{ route('profil') }}#perangkat-desa" class="btn btn-outline btn-sm" data-pemdes-close-link>Lihat Profil &amp; Perangkat</a>
          </div>

          <div class="pemdes-bridge-card">
            <div>
              <h3>Formulir Kontak Balai Desa</h3>
              <p>Kirim pertanyaan atau pesan resmi langsung ke staf kantor desa ({{ $villageProfile->operating_hours ?? 'Senin s.d. Jumat, 08.00 s.d. 15.00 WIB' }}).</p>
            </div>
            <a href="{{ route('kontak.index') }}" class="btn btn-outline btn-sm" data-pemdes-close-link>Hubungi Staf Desa</a>
          </div>
        </div>

        <p class="ai-guard-note">
          Alamat kantor desa: {{ $villageProfile->address ?? 'Jl. Raya Tanjung Kait, Kecamatan Mauk 15530' }}. Kalau tetap ingin mencoba membuka situs aslinya, klik <a href="{{ $villageProfile->official_website_url }}" target="_blank" rel="noopener noreferrer">margamulya-mauk.desa.id</a>.
        </p>
      </div>
    </dialog>
  @endif

  <script src="{{ \App\Support\TextHelper::assetVersioned('js/app.js') }}" defer></script>
</body>
</html>
