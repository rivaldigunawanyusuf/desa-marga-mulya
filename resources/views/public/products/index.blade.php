@extends('layouts.public')

@section('title', 'Potensi Lokal, UMKM & Pesisir | ' . $profile->village_name)
@section('meta_description', 'Direktori awal UMKM warga, kebun kelapa, dan kawasan tambak pesisir Desa Marga Mulya, Mauk. Data sedang diverifikasi bersama pelaku usaha.')
@section('og_image', \App\Support\TextHelper::ogImageUrl('products/pesisir-tambak-mauk.jpg') ?: asset('storage/hero/hamparan-sawah-marga-mulya.jpg'))

@push('jsonld')
@php
  $localBusinesses = [];
  foreach ($products as $prod) {
    $isPending = str_contains(strtolower((string) $prod->verification_label), 'perlu');
    $isArea = $prod->sector === 'pesisir';
    if (! $isPending && ! $isArea && $prod->hasVerifiedWhatsapp()) {
      $localBusinesses[] = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => $prod->name,
        'description' => $prod->description,
        'url' => route('potensi.index') . '#produk-' . $prod->slug,
        'address' => [
          '@type' => 'PostalAddress',
          'streetAddress' => $prod->harvest_info ?: $profile->address,
          'addressLocality' => $profile->subdistrict_name,
          'addressRegion' => $profile->province_name,
          'addressCountry' => 'ID',
        ],
      ];
    }
  }
  $breadcrumbJson = \App\Support\SeoHelper::breadcrumbSchema([
    ['name' => 'Beranda', 'url' => route('beranda')],
    ['name' => 'Potensi & UMKM', 'url' => route('potensi.index')],
  ]);
@endphp
<script type="application/ld+json">{!! json_encode($breadcrumbJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@foreach($localBusinesses as $lb)
  <script type="application/ld+json">{!! json_encode($lb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endforeach
@endpush

@section('content')
  <section class="page-header">
    <div class="container">
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb">
          <li><a href="{{ route('beranda') }}">Beranda</a></li>
          <li aria-hidden="true">/</li>
          <li aria-current="page">Potensi &amp; UMKM</li>
        </ol>
      </nav>
      <h1>Potensi Lokal, UMKM Warga &amp; Kawasan Pesisir</h1>
      <p>Daftar usaha warga, kebun kelapa, dan kawasan tambak di Desa Marga Mulya. Untuk usaha yang masih dalam pendataan, silakan konfirmasi dulu lewat kantor desa.</p>
    </div>
  </section>

  <section class="section-block" aria-labelledby="potensi-list-heading">
    <div class="container">
      <div class="section-head">
        <div>
          <h2 id="potensi-list-heading">Usaha Warga &amp; Potensi Tambak Pesisir</h2>
          <p class="section-desc">Kebun kelapa, usaha jasa warga, dan area tambak air payau yang sedang didata bersama pemiliknya.</p>
        </div>
        <a href="{{ route('bumdes.index') }}" class="btn btn-outline btn-sm">Lihat Hasil Tani BUMDes</a>
      </div>

      <div class="filter-panel">
        <div class="filter-form" style="justify-content: space-between; align-items: flex-end;">
          <div>
            <p style="margin: 0 0 0.5rem; font-weight: 700;">Pilih Jenis Usaha</p>
            <div class="filter-pills" style="margin-top: 0;">
              <button
                type="button"
                class="pill-btn {{ !$activeSector ? 'is-active' : '' }}"
                data-filter-product-cat=""
                aria-pressed="{{ !$activeSector ? 'true' : 'false' }}"
              >
                Semua Sektor
              </button>
              @foreach($sectors as $key => $label)
                <button
                  type="button"
                  class="pill-btn {{ $activeSector === $key ? 'is-active' : '' }}"
                  data-filter-product-cat="{{ $key }}"
                  aria-pressed="{{ $activeSector === $key ? 'true' : 'false' }}"
                >
                  {{ $label }}
                </button>
              @endforeach
            </div>
          </div>

          <div class="field" style="min-width: 220px; margin-bottom: 0;">
            <label for="filter-product-status">Status Ketersediaan</label>
            <select id="filter-product-status">
              <option value="">Semua Status</option>
              @foreach($statuses as $key => $label)
                <option value="{{ $key }}" @selected($activeStatus === $key)>{{ $label }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <p id="potensi-filter-status" class="meta-line" aria-live="polite" style="margin-top: 0.75rem;">
          Menampilkan {{ $products->count() }} potensi UMKM dan wilayah pesisir. Untuk hasil tani BUMDes, buka <a href="{{ route('bumdes.index') }}">halaman BUMDes &amp; Pasar</a>.
        </p>
      </div>

      @if($products->isEmpty())
        <div class="empty-state">
          <p>Belum ada data UMKM atau potensi pesisir yang dipublikasikan.</p>
          <a href="{{ route('bumdes.index') }}" class="btn btn-primary">Lihat Katalog BUMDes</a>
        </div>
      @else
        <div id="potensi-grid" class="cards-grid">
          @foreach($products as $product)
            <article
              id="produk-{{ $product->slug }}"
              class="product-card"
              data-product-card
              data-category="{{ $product->sector }}"
              data-status="{{ $product->status }}"
            >
              @if($product->imageUrl())
                <div class="media-box">
                  <img
                    src="{{ \App\Support\TextHelper::variantUrl($product->image, '480w') ?: $product->imageUrl() }}"
                    @if(\App\Support\TextHelper::srcset($product->image))
                      srcset="{{ \App\Support\TextHelper::srcset($product->image) }}"
                      sizes="(max-width: 639px) 92vw, (max-width: 1179px) 46vw, 31vw"
                    @endif
                    alt="{{ $product->effectiveImageAlt() }}"
                    width="640"
                    height="400"
                    loading="lazy"
                  >
                </div>
              @endif
              <div class="card-body">
                <div style="display: flex; flex-wrap: wrap; gap: 0.45rem; align-items: center;">
                  <span class="category-tag">{{ $product->sectorLabel() }}</span>
                  <span class="status-badge {{ str_contains(strtolower((string) $product->verification_label), 'perlu') ? 'status-pending' : 'status-available' }}">
                    {{ $product->verification_label ?: $product->statusLabel() }}
                  </span>
                </div>

                <h3>{{ $product->name }}</h3>
                <p class="price-line">{{ $product->price_info }}</p>

                @if($product->harvest_info)
                  <p class="meta-line"><strong>Lokasi:</strong> {{ $product->harvest_info }}</p>
                @endif

                <p style="margin: 0;">{{ $product->description }}</p>
                <p class="meta-line"><strong>Koordinator:</strong> {{ $product->seller_name }}</p>

                <div class="card-footer-push">
                  @if($product->hasVerifiedWhatsapp())
                    <div class="order-row">
                      <div class="field qty-field">
                        <label for="qty-{{ $product->id }}">Jumlah ({{ $product->unit }})</label>
                        <input
                          type="number"
                          id="qty-{{ $product->id }}"
                          min="1"
                          placeholder="Misal: 20"
                          data-qty-input
                        >
                      </div>
                      <a
                        href="{{ $product->whatsappOrderUrl() }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-primary"
                        style="flex: 1 1 auto;"
                        data-wa-order-link
                        data-wa-number="{{ preg_replace('/\D+/', '', $product->whatsapp_number) }}"
                        data-product-name="{{ $product->name }}"
                        data-seller-name="{{ $product->seller_name }}"
                        data-unit="{{ $product->unit }}"
                      >
                        Hubungi via WhatsApp
                      </a>
                    </div>
                  @else
                    <a href="{{ route('kontak.index') }}" class="btn btn-outline btn-sm" style="width: 100%;">
                      Tanya Info via Kontak Desa
                    </a>
                  @endif
                </div>
              </div>
            </article>
          @endforeach
        </div>

        <div id="potensi-empty" class="empty-state" hidden style="margin-top: 1.5rem;">
          <p>Tidak ada potensi yang cocok dengan filter tersebut.</p>
          <button type="button" id="reset-potensi-filter" class="btn btn-primary">Tampilkan Semua Potensi</button>
        </div>
      @endif
    </div>
  </section>
@endsection
