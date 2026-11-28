@extends('layouts.public')

@section('title', $profile->seo_meta_title ?: 'Desa Marga Mulya Mauk | Portal Layanan, Pertanian & BUMDes')
@section('meta_description', 'Portal warga dan petani Desa Marga Mulya, Mauk, Tangerang: syarat surat, jadwal jemur BMKG, harga acuan jagung, dan pembelian hasil tani BUMDes.')
@if($profile->hero_media)
  @section('og_image', \App\Support\TextHelper::ogImageUrl($profile->hero_media))
@endif

@push('head_links')
  @php
    $heroIllusPath = 'illustrations/illus-panorama-desa.jpg';
    $heroSrcset = \App\Support\TextHelper::srcset($heroIllusPath);
    $heroFallback = \App\Support\TextHelper::variantUrl($heroIllusPath, '960w') ?: asset('storage/' . $heroIllusPath);
  @endphp
  <link
    rel="preload"
    as="image"
    href="{{ $heroFallback }}"
    @if($heroSrcset)
      imagesrcset="{{ $heroSrcset }}"
      imagesizes="(max-width: 1023px) 92vw, 46vw"
    @endif
    fetchpriority="high"
  >
@endpush

@push('jsonld')
@php
  $websiteJson = \App\Support\SeoHelper::homeWebsiteSchema($profile);
@endphp
<script type="application/ld+json">{!! json_encode($websiteJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  <section class="visual-hero" aria-labelledby="hero-heading">
    <div class="container visual-hero-grid">
      <div class="visual-hero-copy">
        <p class="hero-location-pill">
          @include('public.partials.icon', ['name' => 'map-pin', 'size' => 16])
          <span>{{ $profile->subdistrict_name }}, {{ $profile->regency_name }}</span>
        </p>

        <h1 id="hero-heading" class="sotd-display">{{ $profile->hero_title }}</h1>

        <p class="sotd-lead">{{ $profile->hero_subtitle }}</p>

        <div class="hero-hours-strip">
          @include('public.partials.icon', ['name' => 'clock', 'size' => 18])
          <span><strong>Jam Kantor:</strong> {{ $profile->operating_hours }} ({{ $profile->weekend_note }})</span>
        </div>

        <div class="sotd-hero-actions">
          <a href="{{ route('informasi.index') }}" class="btn btn-primary">Urus Surat &amp; Info PKH</a>
          <a href="{{ route('bumdes.index') }}#permintaan-pembelian" class="btn btn-accent">Pesan Hasil Tani BUMDes</a>
        </div>
      </div>

      <figure class="hero-photo-card">
        @php
          $heroIllusRel = 'illustrations/illus-panorama-desa.jpg';
          $heroIllusSrc = \App\Support\TextHelper::variantUrl($heroIllusRel, '960w') ?: asset('storage/' . $heroIllusRel);
          $heroIllusSrcset = \App\Support\TextHelper::srcset($heroIllusRel) ?: '';
          $heroPhotoSrc = ($profile->heroMediaUrl() && $profile->hero_media_type === 'photo')
            ? (\App\Support\TextHelper::variantUrl($profile->hero_media, '960w') ?: $profile->heroMediaUrl())
            : $heroIllusSrc;
          $heroPhotoSrcset = ($profile->heroMediaUrl() && $profile->hero_media_type === 'photo')
            ? (\App\Support\TextHelper::srcset($profile->hero_media) ?: '')
            : '';
          $illusAlt = 'Ilustrasi suasana ' . $profile->village_name . ' di pesisir Mauk: sawah hijau, kebun jagung, tambak, dan balai desa';
          $photoAlt = 'Hamparan sawah dan lahan pertanian warga di ' . $profile->village_name . ', Kecamatan Mauk';
        @endphp
        <div class="hero-photo-frame hero-aperture">
          <img
            id="hero-visual-img"
            src="{{ $heroIllusSrc }}"
            @if($heroIllusSrcset)
              srcset="{{ $heroIllusSrcset }}"
              sizes="(max-width: 1023px) 92vw, 46vw"
            @endif
            data-illus-src="{{ $heroIllusSrc }}"
            data-illus-srcset="{{ $heroIllusSrcset }}"
            data-illus-alt="{{ $illusAlt }}"
            data-illus-caption="Ilustrasi suasana {{ $profile->village_name }}"
            data-photo-src="{{ $heroPhotoSrc }}"
            data-photo-srcset="{{ $heroPhotoSrcset }}"
            data-photo-alt="{{ $photoAlt }}"
            data-photo-caption="Foto sawah asli {{ $profile->village_name }} (Nov 2026)"
            alt="{{ $illusAlt }}"
            width="1600"
            height="900"
            fetchpriority="high"
          >
          @if($profile->heroVideoUrl())
            <video
              id="hero-ambient-video"
              data-video-src="{{ $profile->heroVideoUrl() }}"
              poster="{{ $heroIllusSrc }}"
              muted
              loop
              playsinline
              preload="none"
              width="1024"
              height="576"
              aria-label="Cuplikan video suasana {{ $profile->village_name }}"
            ></video>
          @endif
        </div>

        <figcaption class="hero-photo-caption">
          <span id="hero-caption-text">Ilustrasi suasana {{ $profile->village_name }}</span>
          <div class="aperture-controls">
            @if($profile->heroMediaUrl() && $profile->hero_media_type === 'photo')
              <button type="button" id="hero-view-toggle" class="btn btn-outline btn-sm" aria-pressed="false">Lihat Foto Sawah Asli</button>
            @endif
            @if($profile->heroVideoUrl())
              <button type="button" id="open-hero-video" class="btn btn-outline btn-sm">Putar Video Desa</button>
              <button type="button" id="hero-ambient-toggle" class="btn btn-outline btn-sm">Putar Video Singkat</button>
            @endif
          </div>
        </figcaption>
      </figure>
    </div>
  </section>

  @if($profile->heroVideoUrl())
    <dialog id="hero-video-dialog" class="media-dialog" closedby="any" aria-labelledby="hero-video-title">
      <div class="dialog-head">
        <p id="hero-video-title" class="dialog-title">Video Suasana {{ $profile->village_name }}</p>
        <form method="dialog">
          <button type="submit" class="btn btn-outline btn-sm">Tutup</button>
        </form>
      </div>
      <div class="dialog-stage">
        <video
          id="hero-video-player"
          data-video-src="{{ $profile->heroVideoUrl() }}"
          poster="{{ \App\Support\TextHelper::variantUrl($profile->hero_media, '960w') ?: $profile->heroMediaUrl() }}"
          controls
          playsinline
          preload="none"
          width="1024"
          height="576"
        ></video>
      </div>
      <div class="dialog-foot">
        <p>Rekaman suasana jalan kampung dan aktivitas warga {{ $profile->village_name }}, {{ $profile->subdistrict_name }} (tanpa suara narasi).</p>
      </div>
    </dialog>
  @endif

  <section class="quick-action-section" aria-labelledby="quick-action-heading">
    <div class="container">
      <div class="section-head" style="margin-bottom: 1.25rem;">
        <div>
          <h2 id="quick-action-heading">Mau Cari Apa Hari Ini?</h2>
          <p class="section-desc">Pilih layanan yang Anda butuhkan agar urusan lebih cepat selesai.</p>
        </div>
      </div>

      <div class="quick-action-grid">
        <a href="{{ route('informasi.index') }}" class="quick-card quick-tone-forest">
          <div class="quick-card-head">
            <span class="quick-card-icon">@include('public.partials.icon', ['name' => 'document', 'size' => 24])</span>
            <span class="quick-card-spot" aria-hidden="true">
              <img src="{{ \App\Support\TextHelper::variantUrl('illustrations/illus-loket-surat.jpg', '480w') ?: asset('storage/illustrations/illus-loket-surat.jpg') }}" alt="" width="160" height="120" loading="lazy">
            </span>
          </div>
          <strong>Syarat Surat &amp; PKH</strong>
          <span>Cek daftar berkas SKU, SKTM, Domisili, KTP/KK sebelum ke kantor desa.</span>
        </a>

        <a href="{{ route('pertanian.index') }}#jadwal-jemur" class="quick-card quick-tone-cyan">
          <div class="quick-card-head">
            <span class="quick-card-icon">@include('public.partials.icon', ['name' => 'sun', 'size' => 24])</span>
            <span class="quick-card-spot" aria-hidden="true">
              <img src="{{ \App\Support\TextHelper::variantUrl('illustrations/illus-jemur-panen.jpg', '480w') ?: asset('storage/illustrations/illus-jemur-panen.jpg') }}" alt="" width="160" height="120" loading="lazy">
            </span>
          </div>
          <strong>Jadwal Jemur Panen</strong>
          <span>Lihat jam panas cerah dan peringatan hujan dari BMKG setiap 3 jam.</span>
        </a>

        <a href="{{ route('bumdes.index') }}#kalkulator-jemur" class="quick-card quick-tone-gold">
          <div class="quick-card-head">
            <span class="quick-card-icon">@include('public.partials.icon', ['name' => 'calculator', 'size' => 24])</span>
            <span class="quick-card-spot" aria-hidden="true">
              <img src="{{ \App\Support\TextHelper::variantUrl('illustrations/illus-panorama-desa.jpg', '480w') ?: asset('storage/illustrations/illus-panorama-desa.jpg') }}" alt="" width="160" height="100" loading="lazy">
            </span>
          </div>
          <strong>Hitung Hasil Jemur</strong>
          <span>Bandingkan langsung untung jual basah atau jemur kering sampai KA 14%.</span>
        </a>

        <a href="{{ route('bumdes.index') }}#permintaan-pembelian" class="quick-card quick-tone-peach">
          <div class="quick-card-head">
            <span class="quick-card-icon">@include('public.partials.icon', ['name' => 'store', 'size' => 24])</span>
            <span class="quick-card-spot" aria-hidden="true">
              <img src="{{ \App\Support\TextHelper::variantUrl('illustrations/illus-pasar-bumdes.jpg', '480w') ?: asset('storage/illustrations/illus-pasar-bumdes.jpg') }}" alt="" width="160" height="120" loading="lazy">
            </span>
          </div>
          <strong>Beli Hasil Tani</strong>
          <span>Kirim permintaan pesan jagung, gabah, atau telur ke {{ $profile->bumdes_name }}.</span>
        </a>
      </div>
    </div>
  </section>

  @include('public.partials.horizon-divider', ['variant' => 'cream-to-sand'])

  <section class="home-pulse-band" aria-labelledby="home-pulse-heading">
    <div class="container">
      <div class="pulse-grid">
        <article class="pulse-panel pulse-weather" aria-labelledby="home-pulse-heading">
          <div class="pulse-head">
            <span class="category-tag">Cuaca Jemur BMKG</span>
            <a href="{{ route('pertanian.index') }}#jadwal-jemur" class="editorial-link">Lihat Tabel per 3 Jam</a>
          </div>

          <div class="weather-hero-row">
            @php
              $todayTone = $weather['today']['overall_tone'] ?? 'pending';
              $todayIcon = $weather['today']['overall_icon'] ?? 'cloud-sun';
            @endphp
            <span class="weather-visual-badge tone-{{ $todayTone }}">
              @include('public.partials.icon', ['name' => $todayIcon, 'size' => 28])
            </span>
            <div>
              <h2 id="home-pulse-heading" class="pulse-title" style="margin-bottom: 0.15rem;">
                @if(!empty($weather['available']) && !empty($weather['today']))
                  {{ $weather['today']['overall_status'] }}
                @else
                  Prakiraan Cuaca Desa Marga Mulya
                @endif
              </h2>
              <p class="meta-line" style="margin: 0;">Desa Marga Mulya, Kecamatan Mauk</p>
            </div>
          </div>

          @if(!empty($weather['available']) && !empty($weather['today']))
            @php
              $today = $weather['today'];
              $current = $weather['current'];
            @endphp
            <div class="pulse-weather-stats">
              <div>
                <span>Jam Baik untuk Jemur ({{ $today['date_label'] }})</span>
                <strong>{{ $today['window_label'] }}</strong>
              </div>
              @if($current)
                <div>
                  <span>Cuaca Sekarang ({{ $current['time_label'] }})</span>
                  <strong>{{ $current['weather_desc'] }}, {{ $current['temp_c'] }}&deg;C &middot; Lembap {{ $current['humidity_pct'] }}%</strong>
                </div>
              @endif
            </div>
            <p class="pulse-alert">{{ $today['rain_warning'] }}</p>
            <p class="pulse-source">
              {{ $weather['attribution'] }} Diperbarui {{ $weather['fetched_label'] }}.
              <a href="{{ $weather['bmkg_portal_url'] }}" target="_blank" rel="noopener noreferrer">Sumber infoBMKG</a>
            </p>
          @else
            <p>{{ $weather['message'] ?? 'Data cuaca sedang diambil dari BMKG.' }}</p>
            <a href="{{ $weather['bmkg_portal_url'] ?? 'https://www.bmkg.go.id' }}" target="_blank" rel="noopener noreferrer" class="editorial-link">Cek Situs Resmi BMKG</a>
          @endif
        </article>

        <aside class="pulse-panel pulse-prices" aria-label="Harga Acuan Hasil Tani">
          <div class="pulse-head">
            <span class="category-tag">Harga Patokan Pemerintah</span>
            <a href="{{ route('bumdes.index') }}#kalkulator-jemur" class="editorial-link">Buka Kalkulator KA 14%</a>
          </div>

          <div class="price-visual-list">
            @foreach($referencePrices as $price)
              <div class="price-visual-card">
                <div class="price-visual-head">
                  <strong>{{ $price->commodity_name }}</strong>
                  <span class="meta-line">{{ $price->source_authority }}</span>
                </div>
                <div class="price-pill-pair">
                  <div class="price-pill is-dry">
                    <span>{{ $price->dry_buyer_label }}</span>
                    <strong>Rp{{ number_format($price->dry_price_per_kg, 0, ',', '.') }}/kg</strong>
                  </div>
                  @if($price->wet_price_per_kg && $price->wet_price_per_kg !== $price->dry_price_per_kg)
                    <div class="price-pill is-wet">
                      <span>Harga petani basah ({{ $price->wet_moisture_range }})</span>
                      <strong>Rp{{ number_format($price->wet_price_per_kg, 0, ',', '.') }}/kg</strong>
                    </div>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        </aside>
      </div>
    </div>
  </section>

  @include('public.partials.horizon-divider', ['variant' => 'sand-to-cream'])

  <section class="section-block" aria-labelledby="bumdes-spotlight-heading">
    <div class="container">
      <div class="section-head">
        <div>
          <h2 id="bumdes-spotlight-heading">Hasil Tani &amp; Produk {{ $profile->bumdes_name }}</h2>
          <p class="section-desc">Pilih hasil tani di bawah untuk melihat harga acuan atau langsung kirim permintaan pembelian ke pengurus BUMDes.</p>
        </div>
        <a href="{{ route('bumdes.index') }}" class="btn btn-outline btn-sm">Lihat Semua &amp; Kalkulator</a>
      </div>

      @if($featuredProducts->isEmpty())
        <div class="empty-state">
          <p>Belum ada produk BUMDes yang dipublikasikan.</p>
          <a href="{{ route('kontak.index') }}" class="btn btn-outline">Hubungi Kantor Desa</a>
        </div>
      @else
        <div class="cards-grid">
          @foreach($featuredProducts as $item)
            <article class="product-card reveal-up">
              @if($item->imageUrl())
                <div class="media-box">
                  <img
                    src="{{ \App\Support\TextHelper::variantUrl($item->image, '480w') ?: $item->imageUrl() }}"
                    @if(\App\Support\TextHelper::srcset($item->image))
                      srcset="{{ \App\Support\TextHelper::srcset($item->image) }}"
                      sizes="(max-width: 639px) 92vw, (max-width: 1179px) 46vw, 31vw"
                    @endif
                    alt="{{ $item->effectiveImageAlt() }}"
                    width="640"
                    height="400"
                    loading="lazy"
                  >
                </div>
              @else
                <div class="media-box media-placeholder-card" role="img" aria-label="{{ $item->effectiveImageAlt() }}">
                  @include('public.partials.icon', ['name' => 'egg', 'size' => 42])
                  <span class="placeholder-badge">Foto dokumentasi kandang menyusul</span>
                  <span style="font-size: 0.84rem;">Foto kandang belum tersedia</span>
                </div>
              @endif

              <div class="card-body">
                <div style="display: flex; flex-wrap: wrap; gap: 0.45rem; align-items: center;">
                  <span class="category-tag">{{ $item->categoryLabel() }}</span>
                  <span class="status-badge status-{{ $item->statusTone() }}">{{ $item->statusLabel() }}</span>
                </div>

                <h3>
                  <a href="{{ route('bumdes.index') }}#produk-{{ $item->slug }}">{{ $item->name }}</a>
                </h3>

                <p class="price-line">{{ $item->price_info }}</p>
                <p class="meta-line">{{ $item->description }}</p>

                <div class="card-footer-push" style="display: flex; flex-wrap: wrap; gap: 0.55rem; align-items: center;">
                  <a href="{{ route('bumdes.index', ['komoditas' => $item->id]) }}#permintaan-pembelian" class="btn btn-primary btn-sm">
                    Ajukan Permintaan Pembelian
                  </a>
                  <a href="{{ route('bumdes.index') }}#produk-{{ $item->slug }}" class="btn btn-outline btn-sm">
                    Lihat di Halaman BUMDes
                  </a>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  <section class="section-block section-soft" aria-labelledby="ringkasan-angka-heading">
    <div class="container">
      <div class="section-head">
        <div>
          <h2 id="ringkasan-angka-heading">Desa Marga Mulya dalam Angka</h2>
          <p class="section-desc">Ringkasan jumlah penduduk, petani, hasil penjualan panen BUMDes, dan status desa.</p>
        </div>
        <a href="{{ route('profil') }}" class="editorial-link">Lihat Profil &amp; Pengurus Lengkap</a>
      </div>

      <dl class="monograph-matrix">
        <div class="matrix-cell reveal-up">
          <dt>
            <span class="matrix-num" aria-hidden="true">@include('public.partials.icon', ['name' => 'users', 'size' => 18])</span>
            Penduduk (BPS 2025)
          </dt>
          <dd>
            <span class="matrix-val">{{ number_format($profile->population_bps ?: $profile->population, 0, ',', '.') }}</span>
            <span class="matrix-sub">Monografi 2023 mencatat {{ number_format($profile->population, 0, ',', '.') }} jiwa</span>
          </dd>
        </div>

        <div class="matrix-cell reveal-up">
          <dt>
            <span class="matrix-num" aria-hidden="true">@include('public.partials.icon', ['name' => 'wheat', 'size' => 18])</span>
            Petani &amp; Buruh Tani
          </dt>
          <dd>
            <span class="matrix-val">{{ number_format($profile->farmer_count, 0, ',', '.') }}</span>
            <span class="matrix-sub">280 petani &amp; 900 buruh tani (Monografi 2023)</span>
          </dd>
        </div>

        <div class="matrix-cell reveal-up">
          <dt>
            <span class="matrix-num" aria-hidden="true">@include('public.partials.icon', ['name' => 'store', 'size' => 18])</span>
            Jagung ke Bulog (Mei 2026)
          </dt>
          <dd>
            <span class="matrix-val">1.930 kg</span>
            <span class="matrix-sub">Terjual Rp6.400/kg oleh BUMDes ke Bulog Cikande</span>
          </dd>
        </div>

        <div class="matrix-cell reveal-up">
          <dt>
            <span class="matrix-num" aria-hidden="true">@include('public.partials.icon', ['name' => 'shield', 'size' => 18])</span>
            Status Desa {{ $profile->idm_year ?: 2024 }} ({{ $profile->idm_status ?: 'Maju' }})
          </dt>
          <dd>
            <span class="matrix-val">{{ $profile->idm_score ?: '0,7473' }}</span>
            <span class="matrix-sub">{{ $profile->rw_count }} RW / {{ $profile->rt_count }} RT &middot; Luas {{ $profile->area_size }}</span>
          </dd>
        </div>
      </dl>

      <details class="source-disclosure">
        <summary>Lihat rincian catatan sumber data BPS &amp; Monografi</summary>
        <p>{{ $profile->stats_source_note }}</p>
      </details>
    </div>
  </section>

  @php
    $homePosts = collect($priorityNotices)->concat($latestNews)->unique('id')->take(6);
  @endphp

  <section class="section-block home-kabar-band" aria-labelledby="home-kabar-heading">
    <div class="container">
      <div class="section-head">
        <div>
          <h2 id="home-kabar-heading">Kabar, Panduan Surat &amp; Tips Tani Terbaru</h2>
          <p class="section-desc">Info terbaru soal syarat PKH, urus surat di kantor desa, dan tips menjemur hasil panen.</p>
        </div>
        <a href="{{ route('kabar.index') }}" class="btn btn-outline btn-sm">Semua Kabar &amp; Agenda</a>
      </div>

      @if($homePosts->isEmpty())
        <div class="empty-state">
          <p>Belum ada kabar kegiatan desa yang diterbitkan.</p>
        </div>
      @else
        <div class="cards-grid">
          @foreach($homePosts as $post)
            <article class="post-card reveal-up">
              @if($post->thumbnailUrl())
                <div class="media-box">
                  <img
                    src="{{ \App\Support\TextHelper::variantUrl($post->thumbnail, '480w') ?: $post->thumbnailUrl() }}"
                    @if(\App\Support\TextHelper::srcset($post->thumbnail))
                      srcset="{{ \App\Support\TextHelper::srcset($post->thumbnail) }}"
                      sizes="(max-width: 639px) 92vw, (max-width: 1179px) 46vw, 31vw"
                    @endif
                    alt="{{ $post->effectiveImageAlt() }}"
                    width="640"
                    height="400"
                    loading="lazy"
                  >
                </div>
              @endif
              <div class="card-body">
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
                  <span class="category-tag">{{ $post->categoryLabel() }}</span>
                  <span class="meta-line">{{ $post->formattedDate() }}</span>
                </div>
                <h3>
                  <a href="{{ route('kabar.show', $post->slug) }}">{{ $post->title }}</a>
                </h3>
                <p class="meta-line">{{ \Illuminate\Support\Str::limit($post->excerpt, 115) }}</p>
                <div class="card-footer-push">
                  <a href="{{ route('kabar.show', $post->slug) }}" class="editorial-link">Baca Panduan</a>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  <section class="section-block" aria-labelledby="gallery-strip-heading">
    <div class="container">
      <div class="section-head">
        <div>
          <h2 id="gallery-strip-heading">Foto &amp; Video Suasana Desa</h2>
          <p class="section-desc">Potret langsung kantor desa, sawah warga, jalan kampung, dan kebun di Marga Mulya (November 2026).</p>
        </div>
        <a href="{{ route('galeri.index') }}" class="btn btn-outline btn-sm">Lihat Semua Foto &amp; Video</a>
      </div>

      @if($featuredGalleries->isEmpty())
        <div class="empty-state">
          <p>Foto dan video desa sedang disiapkan.</p>
        </div>
      @else
        @php
          $videoPosterUrl = \App\Support\TextHelper::variantUrl('galleries/jalan-kampung-dan-pju-desa.jpg', '480w')
            ?: asset('storage/galleries/gapura-selamat-datang-marga-mulya.jpg');
        @endphp
        <div class="home-gallery-grid">
          @foreach($featuredGalleries as $item)
            <figure class="profile-photo-item reveal-up" data-gallery-card>
              <div class="gallery-media-box">
                <button
                  type="button"
                  class="gallery-trigger {{ str_contains($item->file_path, 'gapura-selamat-datang') ? 'is-portrait-gate' : '' }}"
                  data-gallery-item
                  data-media-type="{{ $item->media_type }}"
                  data-media-src="{{ $item->mediaUrl() }}"
                  data-media-poster="{{ $videoPosterUrl }}"
                  data-media-title="{{ $item->title }}"
                  data-media-desc="{{ $item->description }}"
                  aria-label="Perbesar {{ $item->title }}"
                >
                  @if($item->media_type === 'video')
                    <video data-video-src="{{ $item->mediaUrl() }}" poster="{{ $videoPosterUrl }}" muted playsinline preload="none" width="640" height="360"></video>
                  @else
                    <img
                      src="{{ \App\Support\TextHelper::variantUrl($item->file_path, '480w') ?: $item->mediaUrl() }}"
                      @if(\App\Support\TextHelper::srcset($item->file_path))
                        srcset="{{ \App\Support\TextHelper::srcset($item->file_path) }}"
                        sizes="(max-width: 639px) 92vw, (max-width: 1023px) 46vw, 23vw"
                      @endif
                      alt="{{ $item->effectiveAltText() }}"
                      width="640"
                      height="480"
                      loading="lazy"
                    >
                  @endif
                </button>
                <span class="media-kind-label" aria-hidden="true">
                  {{ $item->media_type === 'video' ? 'Putar Video' : $item->categoryLabel() }}
                </span>
              </div>
              <figcaption>
                <strong>{{ $item->title }}</strong>
              </figcaption>
            </figure>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  @include('public.partials.lightbox-dialog')
@endsection
