@extends('layouts.public')

@section('title', 'Galeri Foto & Video Lapangan | ' . $profile->village_name)
@section('meta_description', 'Dokumentasi foto dan video kegiatan warga, lahan pertanian, infrastruktur jalan desa, serta usaha lokal di ' . $profile->village_name . '.')
@section('og_image', \App\Support\TextHelper::ogImageUrl('galleries/gapura-selamat-datang-marga-mulya.jpg') ?: asset('storage/hero/hamparan-sawah-marga-mulya.jpg'))

@push('jsonld')
@php
  $mediaObjects = [];
  foreach ($galleries->where('media_type', 'photo')->take(6) as $g) {
    $mediaObjects[] = [
      '@context' => 'https://schema.org',
      '@type' => 'ImageObject',
      'name' => $g->title,
      'caption' => $g->description ?: $g->effectiveAltText(),
      'contentUrl' => \App\Support\TextHelper::variantUrl($g->file_path, '960w') ?: $g->mediaUrl(),
    ];
  }
  $breadcrumbJson = \App\Support\SeoHelper::breadcrumbSchema([
    ['name' => 'Beranda', 'url' => route('beranda')],
    ['name' => 'Galeri', 'url' => route('galeri.index')],
  ]);
@endphp
<script type="application/ld+json">{!! json_encode($breadcrumbJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@foreach($mediaObjects as $imgObj)
  <script type="application/ld+json">{!! json_encode($imgObj, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endforeach
@endpush

@section('content')
  <section class="page-header">
    <div class="container">
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb">
          <li><a href="{{ route('beranda') }}">Beranda</a></li>
          <li aria-hidden="true">/</li>
          <li aria-current="page">Galeri</li>
        </ol>
      </nav>
      <h1>Galeri Foto &amp; Video {{ $profile->village_name }}</h1>
      <p>Foto dan video kantor desa, sawah, jalan kampung, serta kawasan tambak di Kecamatan Mauk (27 November 2026).</p>
    </div>
  </section>

  <section class="section-block" aria-labelledby="galeri-arsip-heading">
    <div class="container">
      <div class="section-head">
        <div>
          <h2 id="galeri-arsip-heading">Foto &amp; Video Lapangan Desa</h2>
          <p class="section-desc">Diambil langsung di Desa Marga Mulya. Video berisi suasana jalan dan lahan tanpa suara narasi.</p>
        </div>
        <div class="portal-actions">
          <a href="{{ route('pertanian.index') }}" class="editorial-link">Lihat Data Pertanian</a>
          <a href="{{ route('potensi.index') }}" class="editorial-link">Lihat Potensi Tambak &amp; UMKM</a>
        </div>
      </div>

      <div class="filter-panel">
        <div class="filter-form" style="justify-content: space-between;">
          <div>
            <p style="margin: 0 0 0.5rem; font-weight: 700;">Kategori Dokumentasi</p>
            <div class="filter-pills" style="margin-top: 0;">
              <button
                type="button"
                class="pill-btn {{ !$activeCategory ? 'is-active' : '' }}"
                data-filter-gallery-cat=""
                aria-pressed="{{ !$activeCategory ? 'true' : 'false' }}"
              >
                Semua Kategori
              </button>
              @foreach($categories as $key => $label)
                <button
                  type="button"
                  class="pill-btn {{ $activeCategory === $key ? 'is-active' : '' }}"
                  data-filter-gallery-cat="{{ $key }}"
                  aria-pressed="{{ $activeCategory === $key ? 'true' : 'false' }}"
                >
                  {{ $label }}
                </button>
              @endforeach
            </div>
          </div>

          <div>
            <p style="margin: 0 0 0.5rem; font-weight: 700;">Jenis Media</p>
            <div class="filter-pills" style="margin-top: 0;">
              <button
                type="button"
                class="pill-btn {{ !$activeMediaType ? 'is-active' : '' }}"
                data-filter-gallery-type=""
                aria-pressed="{{ !$activeMediaType ? 'true' : 'false' }}"
              >
                Semua
              </button>
              <button
                type="button"
                class="pill-btn {{ $activeMediaType === 'photo' ? 'is-active' : '' }}"
                data-filter-gallery-type="photo"
                aria-pressed="{{ $activeMediaType === 'photo' ? 'true' : 'false' }}"
              >
                Foto
              </button>
              <button
                type="button"
                class="pill-btn {{ $activeMediaType === 'video' ? 'is-active' : '' }}"
                data-filter-gallery-type="video"
                aria-pressed="{{ $activeMediaType === 'video' ? 'true' : 'false' }}"
              >
                Video
              </button>
            </div>
          </div>
        </div>
        <p id="galeri-filter-status" class="meta-line" aria-live="polite" style="margin-top: 0.75rem;">
          Menampilkan {{ $galleries->count() }} dokumentasi foto dan video Desa Marga Mulya.
        </p>
      </div>

      @if($galleries->isEmpty())
        <div class="empty-state">
          <p>Belum ada foto atau video dokumentasi yang tersimpan di galeri desa.</p>
          <a href="{{ route('beranda') }}" class="btn btn-primary">Kembali ke Beranda</a>
        </div>
      @else
        @php
          $videoPosterMap = [
            'kegiatan' => \App\Support\TextHelper::variantUrl('galleries/jalan-kampung-dan-pju-desa.jpg', '480w'),
            'pertanian' => \App\Support\TextHelper::variantUrl('galleries/lahan-pertanian-pascapanen.jpg', '480w'),
            'infrastruktur' => \App\Support\TextHelper::variantUrl('galleries/jalan-cor-kawasan-tambak.jpg', '480w'),
            'umkm' => \App\Support\TextHelper::variantUrl('galleries/hamparan-tambak-pesisir-mauk.jpg', '480w'),
          ];
          $fallbackPoster = \App\Support\TextHelper::variantUrl('galleries/gapura-selamat-datang-marga-mulya.jpg', '480w') ?: asset('storage/galleries/gapura-selamat-datang-marga-mulya.jpg');
        @endphp
        <div id="galeri-grid" class="cards-grid">
          @foreach($galleries as $item)
            @php
              $posterUrl = $videoPosterMap[$item->category] ?? $fallbackPoster;
            @endphp
            <figure
              class="gallery-tile"
              data-gallery-card
              data-category="{{ $item->category }}"
              data-type="{{ $item->media_type }}"
            >
              <div class="gallery-media-box">
                <button
                  type="button"
                  class="gallery-trigger {{ str_contains($item->file_path, 'gapura-selamat-datang') ? 'is-portrait-gate' : '' }}"
                  data-gallery-item
                  data-media-type="{{ $item->media_type }}"
                  data-media-src="{{ $item->mediaUrl() }}"
                  data-media-poster="{{ $posterUrl }}"
                  data-media-title="{{ $item->title }}"
                  data-media-desc="{{ $item->description }}"
                  aria-label="Buka {{ $item->media_type === 'video' ? 'video' : 'foto' }} {{ $item->title }}"
                >
                  @if($item->media_type === 'video')
                    <video data-video-src="{{ $item->mediaUrl() }}" poster="{{ $posterUrl }}" muted playsinline preload="none" width="640" height="360"></video>
                  @else
                    <img
                      src="{{ \App\Support\TextHelper::variantUrl($item->file_path, '480w') ?: $item->mediaUrl() }}"
                      @if(\App\Support\TextHelper::srcset($item->file_path))
                        srcset="{{ \App\Support\TextHelper::srcset($item->file_path) }}"
                        sizes="(max-width: 639px) 92vw, (max-width: 1179px) 46vw, 31vw"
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
              <figcaption class="gallery-caption">
                <strong>{{ $item->title }}</strong>
                @if($item->description)
                  <span>{{ $item->description }}</span>
                @endif
                @if($item->category === 'umkm')
                  <a href="{{ route('potensi.index') }}" class="gallery-context-link">Lihat Potensi &amp; UMKM terkait</a>
                @elseif($item->category === 'pertanian')
                  <a href="{{ route('pertanian.index') }}" class="gallery-context-link">Lihat Jadwal Jemur &amp; Lahan Tani</a>
                @endif
              </figcaption>
            </figure>
          @endforeach
        </div>

        <div id="galeri-empty" class="empty-state" hidden style="margin-top: 1.5rem;">
          <p>Tidak ditemukan foto atau video untuk kombinasi filter tersebut.</p>
          <button type="button" id="reset-galeri-filter" class="btn btn-primary">Tampilkan Semua Galeri</button>
        </div>
      @endif
    </div>
  </section>

  @include('public.partials.lightbox-dialog')
@endsection
