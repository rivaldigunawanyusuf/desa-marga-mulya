@extends('layouts.public')

@section('title', 'BUMDes Cipta Mulya Bersih: Jagung, Gabah & Telur')
@section('meta_description', 'Katalog hasil tani BUMDes Cipta Mulya Bersih, Mauk: jagung pipil, gabah, telur, dan timun suri. Hitung susut kadar air lalu kirim permintaan pembelian.')
@section('og_image', \App\Support\TextHelper::ogImageUrl('products/jagung-pipil-bumdes.jpg') ?: asset('storage/hero/hamparan-sawah-marga-mulya.jpg'))

@push('jsonld')
@php
  $bumdesOrgJson = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $profile->bumdes_name,
    'description' => $profile->bumdes_description,
    'url' => route('bumdes.index'),
    'address' => [
      '@type' => 'PostalAddress',
      'streetAddress' => $profile->address,
      'addressLocality' => $profile->subdistrict_name,
      'addressRegion' => $profile->province_name,
      'postalCode' => $profile->postal_code ?: '15530',
      'addressCountry' => 'ID',
    ],
  ];
  $breadcrumbJson = \App\Support\SeoHelper::breadcrumbSchema([
    ['name' => 'Beranda', 'url' => route('beranda')],
    ['name' => 'BUMDes & Pasar', 'url' => route('bumdes.index')],
  ]);
@endphp
<script type="application/ld+json">{!! json_encode($bumdesOrgJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@foreach($bumdesProducts as $item)
  @php
    $prodSchema = [
      '@context' => 'https://schema.org',
      '@type' => 'Product',
      'name' => $item->name,
      'description' => $item->description,
      'url' => route('bumdes.index').'#produk-'.$item->slug,
      'brand' => [
        '@type' => 'Organization',
        'name' => $item->seller_name,
      ],
    ];
    if ($item->imageUrl()) {
      $prodSchema['image'] = \App\Support\TextHelper::ogImageUrl($item->image) ?: $item->imageUrl();
    }
    if ($item->is_current_offer && $item->estimated_price) {
      $prodSchema['offers'] = [
        '@type' => 'Offer',
        'priceCurrency' => 'IDR',
        'price' => (int) $item->estimated_price,
        'priceValidUntil' => now('Asia/Jakarta')->addDays(30)->format('Y-m-d'),
        'availability' => $item->status === 'tersedia' ? 'https://schema.org/InStock' : 'https://schema.org/PreOrder',
        'url' => route('bumdes.index').'#produk-'.$item->slug,
      ];
    }
  @endphp
  <script type="application/ld+json">{!! json_encode($prodSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endforeach
@endpush

@section('content')
  <section class="page-header">
    <div class="container page-header-split">
      <div>
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb">
            <li><a href="{{ route('beranda') }}">Beranda</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">BUMDes &amp; Pasar</li>
          </ol>
        </nav>
        <h1>{{ $profile->bumdes_name }} &amp; Pasar Hasil Tani</h1>
        <p>{{ $profile->bumdes_description }}</p>
      </div>
      <figure class="header-spot-frame" aria-hidden="true">
        <img
          src="{{ \App\Support\TextHelper::variantUrl('illustrations/illus-pasar-bumdes.jpg', '480w') ?: asset('storage/illustrations/illus-pasar-bumdes.jpg') }}"
          alt=""
          width="480"
          height="360"
        >
      </figure>
    </div>
  </section>

  <section class="section-block" aria-labelledby="bumdes-case-heading">
    <div class="container">
      <div class="ledger-band" style="padding: 1.5rem; border-radius: var(--radius-lg); margin-bottom: 2.25rem;">
        <div class="case-photo-banner">
          <img
            src="{{ \App\Support\TextHelper::variantUrl('posts/panen-jagung-bumdes.jpg', '480w') ?: asset('storage/posts/panen-jagung-bumdes.jpg') }}"
            alt="Lahan budidaya jagung BUMDes Cipta Mulya Bersih di Kampung Nagrek"
            width="640"
            height="400"
            loading="lazy"
          >
          <div>
            <p class="chapter-note is-gold" style="margin-bottom: 0.35rem;">Catatan Panen BUMDes &middot; Ketua {{ $profile->bumdes_leader ?: 'Heri Ogong' }}</p>
            <h2 id="bumdes-case-heading" style="margin: 0 0 0.5rem; color: #FFFFFF;">
              1.930 kg Jagung Pipil Terjual ke Bulog Cikande
            </h2>
            <p style="margin: 0 0 1rem; color: #C8DCC9;">{{ $profile->bumdes_case_summary }}</p>
            <div class="ledger-grid" style="grid-template-columns: repeat(2, minmax(0, 1fr)); margin-bottom: 1rem;">
              <div class="ledger-item">
                <strong>1.930 kg</strong>
                <span>Setor Mei 2026</span>
              </div>
              <div class="ledger-item">
                <strong>Rp6.400/kg</strong>
                <span>HPP KA 14% Bulog</span>
              </div>
            </div>
            <div class="portal-actions">
              <a href="#kalkulator-jemur" class="btn btn-accent btn-sm">Coba Kalkulator KA 14%</a>
              <a href="#permintaan-pembelian" class="btn btn-light-ghost btn-sm">Pesan Hasil Tani</a>
            </div>
          </div>
        </div>
      </div>

      <div class="section-head">
        <div>
          <h2>Katalog Hasil Tani &amp; Ternak Desa</h2>
          <p class="section-desc">Pilih hasil panen di bawah ini untuk langsung mengirim permintaan beli ke pengurus BUMDes.</p>
        </div>
      </div>

      @if($bumdesProducts->isEmpty())
        <div class="empty-state">
          <p>Belum ada komoditas BUMDes yang dipublikasikan.</p>
        </div>
      @else
        <div class="cards-grid">
          @foreach($bumdesProducts as $product)
            <article id="produk-{{ $product->slug }}" class="product-card" data-product-card>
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
              @else
                <div class="media-box media-placeholder-card" role="img" aria-label="{{ $product->effectiveImageAlt() }}">
                  @include('public.partials.icon', ['name' => 'egg', 'size' => 42])
                  <span class="placeholder-badge">Foto dokumentasi kandang menyusul</span>
                  <span style="font-size: 0.84rem;">Foto kandang belum tersedia</span>
                </div>
              @endif
              <div class="card-body">
                <div style="display: flex; flex-wrap: wrap; gap: 0.45rem; align-items: center;">
                  <span class="category-tag">{{ $product->categoryLabel() }}</span>
                  <span class="status-badge status-{{ $product->statusTone() }}">{{ $product->statusLabel() }}</span>
                </div>

                <h3>{{ $product->name }}</h3>
                <p class="price-line">{{ $product->price_info }}</p>

                <p style="margin: 0;">{{ $product->description }}</p>
                <p class="meta-line">Pengelola: {{ $product->seller_name }}</p>

                <div class="card-footer-push">
                  <div style="display: flex; flex-direction: column; gap: 0.55rem;">
                    <button
                      type="button"
                      class="btn btn-primary btn-sm"
                      data-select-inquiry-product="{{ $product->id }}"
                      data-select-inquiry-name="{{ $product->name }}"
                      data-select-inquiry-unit="{{ $product->unit }}"
                    >
                      Ajukan Permintaan Pembelian
                    </button>
                    <a
                      href="{{ \App\Support\SeoHelper::whatsappShareUrl('Komoditas ' . $product->name . ' dari ' . $product->seller_name . ' (' . $product->statusLabel() . '). Cek spesifikasi dan ajukan pembelian:', route('bumdes.index').'#produk-'.$product->slug, 'bagikan_komoditas') }}"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="btn btn-outline btn-sm"
                    >
                      Bagikan Komoditas ke WA
                    </a>

                    @if($product->hasVerifiedWhatsapp())
                      <div class="order-row" style="margin-top: 0;">
                        <div class="field qty-field">
                          <label for="qty-{{ $product->id }}">Jumlah ({{ $product->unit }})</label>
                          <input
                            type="number"
                            id="qty-{{ $product->id }}"
                            min="1"
                            placeholder="500"
                            data-qty-input
                          >
                        </div>
                        <a
                          href="{{ $product->whatsappOrderUrl() }}"
                          target="_blank"
                          rel="noopener noreferrer"
                          class="btn btn-outline btn-sm"
                          style="flex: 1 1 auto;"
                          data-wa-order-link
                          data-wa-number="{{ preg_replace('/\D+/', '', $product->whatsapp_number) }}"
                          data-product-name="{{ $product->name }}"
                          data-seller-name="{{ $product->seller_name }}"
                          data-unit="{{ $product->unit }}"
                        >
                          Tanya via WhatsApp
                        </a>
                      </div>
                    @endif
                  </div>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  @php
    $firstCommodity = $calculatorCommodities->first();
    $commodityJsonMap = $calculatorCommodities->mapWithKeys(fn ($c) => [
      $c->slug => [
        'name' => $c->commodity_name,
        'dryPrice' => $c->dry_price_per_kg,
        'wetPrice' => $c->wet_price_per_kg ?? $c->dry_price_per_kg,
        'stdMoisture' => (float) $c->dry_standard_moisture,
        'initMoisture' => (float) $c->default_initial_moisture,
        'source' => $c->source_authority,
        'buyerLabel' => $c->dry_buyer_label,
      ],
    ]);
  @endphp

  <section id="kalkulator-jemur" class="section-block section-soft" aria-labelledby="drying-calc-heading">
    <div class="container">
      <div class="calc-section" style="margin-top: 0; border-radius: var(--radius-lg);">
        <div class="section-head" style="margin-bottom: 1rem;">
          <div>
            <span class="category-tag" style="margin-bottom: 0.4rem;">Alat Hitung Petani</span>
            <h2 id="drying-calc-heading" style="margin: 0;">Kalkulator Jual Basah vs Kering</h2>
            <p class="meta-line" style="margin-top: 0.35rem;">
              Masukkan berat panen Anda untuk membandingkan perkiraan hasil jual basah langsung, jemur pas ke KA 14%, atau jemur terlalu kering ke KA 12%.
            </p>
          </div>
          <div class="portal-actions">
            <button type="button" id="preset-ton-example" class="btn btn-outline btn-sm">Contoh 1.000 kg (KA 20% &rarr; 14%)</button>
            <button type="button" id="preset-bumdes-case" class="btn btn-outline btn-sm">Contoh 1.930 kg BUMDes</button>
          </div>
        </div>

        <div class="calc-grid">
          <form id="drying-calculator-form" data-commodities='@json($commodityJsonMap)' novalidate>
            <div class="field">
              <label for="calc-commodity">Pilih Komoditas</label>
              <select id="calc-commodity">
                @foreach($calculatorCommodities as $commodity)
                  <option value="{{ $commodity->slug }}">{{ $commodity->commodity_name }} ({{ $commodity->source_authority }})</option>
                @endforeach
              </select>
              <span id="calc-commodity-source" class="meta-line">{{ $firstCommodity?->source_authority }}</span>
              <span class="meta-line" style="font-size: 0.8125rem;">
                Untuk gabah (GKP), patokan harga petani memakai batas kadar air 25%, jadi belum masuk hitungan pengeringan 14% di sini.
              </span>
            </div>

            <div class="calc-inputs-two-col">
              <div class="field">
                <label for="calc-initial-weight">Berat Panen Awal (kg)</label>
                <input type="text" inputmode="decimal" id="calc-initial-weight" value="1000" aria-describedby="calc-weight-hint" required>
                <span id="calc-weight-hint" class="meta-line" style="font-size: 0.8rem;">Bisa pakai koma, misal 1000 atau 1000,5 (maks. 1.000.000 kg)</span>
              </div>
              <div class="field">
                <label for="calc-initial-moisture">Kadar Air Awal (%)</label>
                <input type="text" inputmode="decimal" id="calc-initial-moisture" value="{{ $firstCommodity?->default_initial_moisture ?? 20 }}" required>
              </div>
              <div class="field">
                <label for="calc-target-moisture">Target Kadar Air (%)</label>
                <input type="text" inputmode="decimal" id="calc-target-moisture" value="{{ $firstCommodity?->dry_standard_moisture ?? 14 }}" required>
              </div>
              <div class="field">
                <label for="calc-wet-price">Harga Jual Basah Petani (Rp/kg)</label>
                <input type="text" inputmode="numeric" id="calc-wet-price" value="{{ $firstCommodity?->wet_price_per_kg ?? 5500 }}">
              </div>
              <div class="field">
                <label for="calc-dry-price">Harga Kering Standar (Rp/kg)</label>
                <input type="text" inputmode="numeric" id="calc-dry-price" value="{{ $firstCommodity?->dry_price_per_kg ?? 6400 }}">
              </div>
              <div class="field">
                <label for="calc-drying-cost">Ongkos Jemur / Tenaga (Rp)</label>
                <input type="text" inputmode="numeric" id="calc-drying-cost" value="0">
              </div>
            </div>

            <div class="field" style="margin-bottom: 0;">
              <label for="calc-transport-cost">Ongkos Angkut ke Pembeli / Bulog (Rp)</label>
              <input type="text" inputmode="numeric" id="calc-transport-cost" value="0">
            </div>
          </form>

          <div class="calc-result-box" aria-live="polite">
            <div id="calc-warning" class="alert alert-error" hidden></div>
            <div id="calc-overdry-alert" class="alert alert-error" hidden></div>

            <div id="calc-results-body">
              <div class="scenario-grid">
                <article class="scenario-box">
                  <span class="scenario-tag">1. Jual Basah Langsung</span>
                  <strong id="scen-wet-value">Rp5.500.000</strong>
                  <p id="scen-wet-meta" class="meta-line">1.000,0 kg x Rp5.500/kg (tanpa jemur)</p>
                </article>

                <article class="scenario-box is-recommended">
                  <span class="scenario-tag">2. Jemur Pas ke Target KA</span>
                  <strong id="scen-dry-net">Rp5.953.488</strong>
                  <p id="scen-dry-meta" class="meta-line">Berat akhir 930,2 kg (susut 69,8 kg)</p>
                  <p id="scen-diff" class="scenario-diff">+Rp453.488 lebih tinggi dibanding jual basah</p>
                </article>

                <article class="scenario-box is-caution">
                  <span class="scenario-tag">3. Jemur Kebablasan (KA 12%)</span>
                  <strong id="scen-overdry-value">Rp5.818.182</strong>
                  <p id="scen-overdry-meta" class="meta-line">Berat turun ke 909,1 kg pada harga tetap Rp6.400/kg</p>
                  <p id="scen-overdry-loss" class="field-error">Hilang nilai sekitar Rp135.306 dibanding tepat KA 14%</p>
                </article>
              </div>

              <div class="proportion-visual" aria-hidden="true">
                <div class="prop-bar-row">
                  <span>Perbandingan Berat Kering &amp; Air</span>
                  <span id="calc-drymatter-label">Bahan kering 800,0 kg</span>
                </div>
                <div class="prop-track">
                  <div id="prop-dry-fill" class="prop-dry" style="width: 80%;"></div>
                  <div id="prop-water-fill" class="prop-water" style="width: 13%;"></div>
                </div>
              </div>
            </div>

            <details class="source-disclosure" style="margin-top: 0.85rem;">
              <summary>Lihat rumus hitungan berat akhir &amp; biaya</summary>
              <p>Berat Akhir = Berat Awal x (100 - KA Awal) / (100 - Target KA). Ongkos jemur dan ongkos angkut otomatis dikurangi dari hasil Skenario 2 dan Skenario 3. Hasil ini hanya perkiraan awal, bukan pengganti timbangan dan alat ukur resmi di gudang.</p>
            </details>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="permintaan-pembelian" class="section-block" aria-labelledby="inquiry-heading">
    <div class="container">
      <div class="step-flow-grid" aria-label="Cara memesan hasil tani ke BUMDes">
        <div class="step-flow-card">
          <span class="step-flow-icon">@include('public.partials.icon', ['name' => 'document', 'size' => 20])</span>
          <strong>1. Isi Jumlah &amp; Lokasi Kirim</strong>
          <span>Tulis nama produk, berat pesanan (kg/butir), dan nomor WhatsApp aktif Anda.</span>
        </div>
        <div class="step-flow-card">
          <span class="step-flow-icon">@include('public.partials.icon', ['name' => 'check', 'size' => 20])</span>
          <strong>2. Dapat Nomor Tiket Pesanan</strong>
          <span>Setelah dikirim, nomor tiket (#BMD-...) langsung muncul di layar sebagai bukti pengajuan Anda.</span>
        </div>
        <div class="step-flow-card">
          <span class="step-flow-icon">@include('public.partials.icon', ['name' => 'store', 'size' => 20])</span>
          <strong>3. Dihubungi Pengurus BUMDes</strong>
          <span>Pengurus mengecek ketersediaan panen dan menghubungi WA Anda dalam 1 s.d. 2 hari kerja.</span>
        </div>
      </div>

      <div class="contact-grid">
        <div>
          <h2 id="inquiry-heading" style="font-size: clamp(1.45rem, 2.5vw, 2rem); margin: 0 0 0.75rem;">
            Formulir Pesan Hasil Tani BUMDes
          </h2>
          <p class="sotd-intro" style="margin-top: 0;">
            Peternak, penggilingan, atau pedagang dari luar desa cukup mengisi perkiraan jumlah yang dibutuhkan di sini. Tidak ada pembayaran lewat website.
          </p>

          @if($relatedEducation->isNotEmpty())
            <div class="surface-card" style="margin-top: 1.5rem;">
              <h3 style="margin-top: 0; font-size: 1.1rem;">Panduan Pascapanen untuk Petani</h3>
              <ul class="footer-links" style="gap: 0.5rem;">
                @foreach($relatedEducation as $edu)
                  <li><a href="{{ route('kabar.show', $edu->slug) }}" style="color: var(--green-primary); font-weight: 600;">{{ $edu->title }}</a></li>
                @endforeach
              </ul>
            </div>
          @endif
        </div>

        <div class="surface-card">
          <h3 style="margin-top: 0; font-size: 1.3rem;">Ajukan Permintaan Pembelian</h3>

          @if(session('inquiry_success'))
            <div class="alert alert-success" role="status" aria-live="polite">
              @if(session('inquiry_ticket'))
                <p style="margin: 0 0 0.35rem;"><strong>Nomor Tiket Anda: {{ session('inquiry_ticket') }}</strong></p>
              @endif
              <p style="margin: 0;">{{ session('inquiry_success') }}</p>
            </div>
          @endif

          @if($errors->any())
            <div id="inquiry-error-summary" class="alert alert-error" role="alert" tabindex="-1">
              <strong>Periksa isian formulir berikut:</strong>
              <ul>
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('bumdes.inquiry.store') }}" method="POST" id="buyer-inquiry-form" aria-labelledby="inquiry-heading">
            @csrf

            <div class="honeypot-field" aria-hidden="true">
              <label for="inquiry_website_url">Kosongkan kolom ini</label>
              <input type="text" id="inquiry_website_url" name="website_url" tabindex="-1" autocomplete="off">
            </div>

            <div class="field">
              <label for="product_id">Pilih Produk dari Daftar (Opsional)</label>
              <select id="product_id" name="product_id">
                <option value="">Tulis komoditas lain / umum</option>
                @foreach($bumdesProducts as $p)
                  <option value="{{ $p->id }}" @selected(old('product_id', request()->query('komoditas')) == $p->id)>
                    {{ $p->name }} ({{ $p->statusLabel() }})
                  </option>
                @endforeach
              </select>
            </div>

            <div class="field">
              <label for="commodity_name">Nama Hasil Tani yang Dibutuhkan</label>
              <input
                type="text"
                id="commodity_name"
                name="commodity_name"
                value="{{ old('commodity_name', optional($bumdesProducts->firstWhere('id', request()->query('komoditas')))->name ?? 'Jagung Pipil Hibrida BUMDes') }}"
                maxlength="150"
                required
              >
            </div>

            <div class="form-two-col-inline">
              <div class="field">
                <label for="buyer_name">Nama Pembeli / Penanggung Jawab</label>
                <input type="text" id="buyer_name" name="buyer_name" value="{{ old('buyer_name') }}" autocomplete="name" placeholder="Contoh: Hendra Wijaya" maxlength="120" required>
              </div>
              <div class="field">
                <label for="buyer_institution">Nama Usaha / Instansi (Opsional)</label>
                <input type="text" id="buyer_institution" name="buyer_institution" value="{{ old('buyer_institution') }}" autocomplete="organization" placeholder="Contoh: Ternak Maju Tangerang" maxlength="140">
              </div>
            </div>

            <div class="field">
              <label for="buyer_whatsapp">Nomor WhatsApp Aktif (08... atau 628...)</label>
              <input
                type="tel"
                inputmode="tel"
                autocomplete="tel"
                id="buyer_whatsapp"
                name="buyer_whatsapp"
                value="{{ old('buyer_whatsapp') }}"
                pattern="^(\+?62|0)8[1-9][0-9\s\-]{6,13}$"
                placeholder="Contoh: 081234567890"
                data-error="err-buyer-whatsapp"
                @if($errors->has('buyer_whatsapp')) aria-invalid="true" @endif
                required
              >
              <span class="meta-line" style="font-size: 0.8125rem;">Gunakan nomor WhatsApp aktif Indonesia (contoh: 081234567890).</span>
              <p id="err-buyer-whatsapp" class="field-error" @unless($errors->has('buyer_whatsapp')) hidden @endunless>
                {{ $errors->first('buyer_whatsapp') ?: 'Masukkan nomor WhatsApp aktif diawali 08 atau 628 (9 s.d. 14 digit).' }}
              </p>
            </div>

            <div class="form-three-col-inline">
              <div class="field">
                <label for="quantity">Perkiraan Jumlah</label>
                <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 500) }}" min="1" max="1000000" required>
              </div>
              <div class="field">
                <label for="unit">Satuan</label>
                <input type="text" id="unit" name="unit" value="{{ old('unit', 'kg') }}" maxlength="20" required>
              </div>
              <div class="field">
                <label for="target_moisture">Target KA (%)</label>
                <input type="number" id="target_moisture" name="target_moisture" value="{{ old('target_moisture', 14) }}" min="5" max="40" step="0.5">
              </div>
            </div>

            <div class="form-two-col-inline">
              <div class="field">
                <label for="needed_date">Kapan Dibutuhkan</label>
                <input type="text" id="needed_date" name="needed_date" value="{{ old('needed_date') }}" maxlength="100" placeholder="Misal: Minggu ke-2 Desember 2026">
              </div>
              <div class="field">
                <label for="delivery_location">Lokasi Pengambilan / Tujuan</label>
                <input type="text" id="delivery_location" name="delivery_location" value="{{ old('delivery_location') }}" maxlength="200" placeholder="Contoh: Kecamatan Mauk / Cikande" required>
              </div>
            </div>

            <div class="field">
              <label for="notes">Catatan Tambahan (Opsional, maks. 1.000 karakter)</label>
              <textarea id="notes" name="notes" rows="3" maxlength="1000" placeholder="Sebutkan kebutuhan karung, jadwal cek lokasi, atau syarat mutu...">{{ old('notes') }}</textarea>
            </div>

            <p class="meta-line" style="margin-bottom: 0.85rem; font-size: 0.84rem;">
              Nama, nomor WhatsApp, dan pesanan Anda hanya dilihat pengurus BUMDes untuk menghubungi balik dan tidak ditampilkan ke publik.
            </p>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Kirim Permintaan ke BUMDes Cipta Mulya Bersih</button>
          </form>
        </div>
      </div>
    </div>
  </section>
@endsection
