@extends('layouts.public')

@section('title', 'Jadwal Jemur BMKG & Harga Acuan Jagung | Desa Marga Mulya')
@section('meta_description', 'Prakiraan 3 jam BMKG untuk menjemur jagung dan gabah, harga acuan Bapanas dengan tanggal berlaku, dan direktori kelompok tani Desa Marga Mulya.')
@section('og_image', \App\Support\TextHelper::ogImageUrl('posts/hamparan-lahan-tani.jpg') ?: asset('storage/hero/hamparan-sawah-marga-mulya.jpg'))

@push('jsonld')
@php
  $groupItems = [];
  foreach ($farmerGroups->values() as $idx => $grp) {
    $groupItems[] = [
      '@type' => 'ListItem',
      'position' => $idx + 1,
      'item' => [
        '@type' => 'Organization',
        'name' => $grp->name,
        'description' => $grp->commodities . ' (' . $grp->kampung_area . ')',
      ],
    ];
  }
  $itemListJson = [
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Kelompok Tani dan Lembaga Pertanian ' . $profile->village_name,
    'itemListElement' => $groupItems,
  ];
  $breadcrumbJson = \App\Support\SeoHelper::breadcrumbSchema([
    ['name' => 'Beranda', 'url' => route('beranda')],
    ['name' => 'Pertanian', 'url' => route('pertanian.index')],
  ]);
@endphp
<script type="application/ld+json">{!! json_encode($itemListJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  <section class="page-header page-header-compact">
    <div class="container page-header-split">
      <div>
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb">
            <li><a href="{{ route('beranda') }}">Beranda</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">Pertanian &amp; Jadwal Jemur</li>
          </ol>
        </nav>
        <h1>Jadwal Jemur, Harga Acuan &amp; Kelompok Tani Marga Mulya</h1>
        <p>Cek jam cerah sebelum menjemur jagung atau gabah, lihat harga patokan pemerintah, dan daftar kelompok tani desa.</p>
      </div>
      <figure class="header-spot-frame" aria-hidden="true">
        <img
          src="{{ \App\Support\TextHelper::variantUrl('illustrations/illus-jemur-panen.jpg', '480w') ?: asset('storage/illustrations/illus-jemur-panen.jpg') }}"
          alt=""
          width="480"
          height="360"
        >
      </figure>
    </div>
  </section>

  <section id="jadwal-jemur" class="section-block" aria-labelledby="jadwal-jemur-heading">
    <div class="container">
      @if($isDataStale)
        <div class="alert alert-error" role="status" aria-live="polite">
          <strong>Peringatan Pembaruan Data:</strong>
          @if($isWeatherStale)
            Prakiraan cuaca BMKG terakhir diperbarui {{ $weather['fetched_label'] ?? 'lebih dari 6 jam lalu' }}, sebaiknya cek juga kondisi langit langsung.
          @endif
          @if($isPriceStale)
            Data harga pangan terakhir dicatat {{ $latestPriceLabel }} (lebih dari 90 hari lalu). Pastikan harga terbaru ke pengurus sebelum menjual.
          @endif
        </div>
      @endif

      @if(!empty($weather['available']) && !empty($weather['today']))
        <div class="drying-verdict-banner" role="region" aria-label="Ringkasan Status Jemur Hari Ini">
          <div style="display: flex; align-items: flex-start; gap: 0.9rem;">
            <span class="weather-visual-badge tone-{{ $weather['today']['overall_tone'] }}">
              @include('public.partials.icon', ['name' => $weather['today']['overall_icon'] ?? 'cloud-sun', 'size' => 28])
            </span>
            <div>
              <p class="chapter-note is-gold" style="margin-bottom: 0.25rem;">Jadwal Jemur Hari Ini &middot; {{ $weather['today']['date_label'] }}</p>
              <div class="verdict-status-row">
                <strong class="verdict-headline">{{ $weather['today']['overall_status'] }}</strong>
                <span class="status-badge status-{{ $weather['today']['overall_tone'] }}">{{ $weather['today']['window_label'] }}</span>
              </div>
              <p class="verdict-sub">{{ $weather['today']['rain_warning'] }}</p>
            </div>
          </div>
          <div class="portal-actions">
            <a
              href="https://wa.me/?text={{ rawurlencode($weather['share_wa_text']) }}"
              target="_blank"
              rel="noopener noreferrer"
              class="btn btn-accent btn-sm"
            >
              Bagikan Jadwal Jemur ke WA
            </a>
            <a href="{{ route('bumdes.index') }}#kalkulator-jemur" class="btn btn-light-ghost btn-sm">
              Hitung di Kalkulator KA 14%
            </a>
          </div>
        </div>
      @endif

      <div class="section-head">
        <div>
          <h2 id="jadwal-jemur-heading">Jadwal Jemur Jagung &amp; Gabah (BMKG per 3 Jam)</h2>
          <p class="section-desc">Prakiraan cuaca pukul 06.00 s.d. 18.00 WIB untuk Desa Marga Mulya (kode {{ $weather['adm4_code'] ?? '36.03.08.2008' }}).</p>
        </div>
        <a href="{{ route('bumdes.index') }}#kalkulator-jemur" class="btn btn-primary">Buka Kalkulator Susut KA 14%</a>
      </div>

      @if(!empty($weather['available']) && !empty($weather['today']))
        <div class="drying-days-grid">
          @foreach(['today', 'tomorrow'] as $dayKey)
            @php $day = $weather[$dayKey] ?? null; @endphp
            @if($day)
              <article class="surface-card">
                <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 0.5rem; align-items: center;">
                  <div style="display: flex; align-items: center; gap: 0.65rem;">
                    <span class="weather-visual-badge tone-{{ $day['overall_tone'] }}" style="width: 44px; height: 44px;">
                      @include('public.partials.icon', ['name' => $day['overall_icon'] ?? 'cloud-sun', 'size' => 22])
                    </span>
                    <div>
                      <p class="meta-line" style="margin: 0; font-weight: 600;">{{ $day['title'] }} &middot; {{ $day['date_label'] }}</p>
                      <h3 style="margin: 0; font-size: 1.2rem;">{{ $day['window_label'] }}</h3>
                    </div>
                  </div>
                  <span class="status-badge status-{{ $day['overall_tone'] }}">{{ $day['overall_status'] }}</span>
                </div>

                <p class="meta-line" style="margin: 0.75rem 0 1rem; padding: 0.65rem 0.85rem; background: var(--bg-paper); border: 1px solid var(--hairline-light); border-radius: var(--radius-sm);">
                  {{ $day['rain_warning'] }}
                </p>

                <div tabindex="0" role="region" aria-label="Prakiraan per 3 jam {{ $day['title'] }}" class="data-table-scroll">
                  <table class="spec-table spec-table-cards spec-table-weather">
                    <thead>
                      <tr>
                        <th>Jam (WIB)</th>
                        <th>Cuaca</th>
                        <th>Suhu</th>
                        <th>Lembap</th>
                        <th>Awan</th>
                        <th>Hujan</th>
                        <th>Status Jemur</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($day['slots'] as $slot)
                        <tr>
                          <th class="num-cell card-row-title">{{ $slot['time_label'] }}</th>
                          <td data-label="Cuaca">
                            <span class="weather-slot-label">
                              @include('public.partials.icon', ['name' => $slot['weather_icon'] ?? 'cloud-sun', 'size' => 18])
                              <span>{{ $slot['weather_desc'] }}</span>
                            </span>
                          </td>
                          <td class="num-cell" data-label="Suhu">{{ $slot['temp_c'] }}&deg;C</td>
                          <td class="num-cell" data-label="Lembap">{{ $slot['humidity_pct'] }}%</td>
                          <td class="num-cell" data-label="Awan">{{ $slot['cloud_pct'] }}%</td>
                          <td class="num-cell" data-label="Hujan">{{ number_format($slot['rain_mm'], 1, ',', '.') }} mm</td>
                          <td class="card-row-status" data-label="Status Jemur">
                            <span class="status-badge status-{{ $slot['tone'] }}">{{ $slot['status_label'] }} ({{ $slot['score'] }})</span>
                          </td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="7">Jam jemur hari ini sudah lewat. Cek prakiraan besok mulai pukul 08.00 WIB.</td>
                        </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </article>
            @endif
          @endforeach
        </div>

        <div class="source-callout" style="border-radius: var(--radius-md);">
          <p>
            <strong>{{ $weather['attribution'] }}</strong>
            Diperbarui: {{ $weather['fetched_label'] }}.
            <a href="{{ $weather['bmkg_portal_url'] }}" target="_blank" rel="noopener noreferrer">Buka situs resmi infoBMKG</a>
          </p>
          <details class="source-disclosure" style="margin-top: 0.6rem;">
            <summary>Bagaimana status jemur ini dihitung?</summary>
            <p>{{ $weather['threshold_note'] }}</p>
          </details>
        </div>
      @else
        <div class="surface-card">
          <p>{{ $weather['message'] ?? 'Data cuaca BMKG sementara tidak tersedia.' }}</p>
          <a href="{{ $weather['bmkg_portal_url'] ?? 'https://www.bmkg.go.id' }}" target="_blank" rel="noopener noreferrer" class="editorial-link">Lihat Langsung di Situs Resmi BMKG</a>
        </div>
      @endif
    </div>
  </section>

  <section id="harga-acuan" class="section-block section-soft" aria-labelledby="harga-acuan-heading">
    <div class="container">
      <div class="section-head">
        <div>
          <h2 id="harga-acuan-heading">Papan Harga Acuan Komoditas Pangan</h2>
          <p class="section-desc">Patokan harga resmi pemerintah (SE Kepala Bapanas dan ketentuan HPP gabah) beserta syarat kadar airnya.</p>
        </div>
        <a href="{{ route('bumdes.index') }}#permintaan-pembelian" class="btn btn-outline btn-sm">Ajukan Pesanan ke BUMDes</a>
      </div>

      <div class="price-visual-list" style="margin-bottom: 1.25rem;">
        <div class="profile-photo-duo" style="margin-bottom: 0;">
          @foreach($prices as $price)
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
                    <span>Basah ({{ $price->wet_moisture_range }})</span>
                    <strong>Rp{{ number_format($price->wet_price_per_kg, 0, ',', '.') }}/kg</strong>
                  </div>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="surface-card">
        <div tabindex="0" role="region" aria-label="Tabel Papan Harga Acuan Komoditas" class="data-table-scroll">
          <table class="spec-table spec-table-cards">
            <thead>
              <tr>
                <th>Komoditas</th>
                <th>HPP / Acuan Kering</th>
                <th>Harga Tingkat Petani (Basah)</th>
                <th>Acuan Tambahan</th>
                <th>Sumber &amp; Tanggal Berlaku</th>
              </tr>
            </thead>
            <tbody>
              @foreach($prices as $price)
                <tr>
                  <th class="card-row-title">{{ $price->commodity_name }}</th>
                  <td class="num-cell" data-label="Acuan Kering">
                    <strong>Rp{{ number_format($price->dry_price_per_kg, 0, ',', '.') }} / {{ $price->unit }}</strong>
                    <div class="meta-line">
                      {{ $price->dry_buyer_label }}
                      @if(! str_contains($price->dry_buyer_label, 'KA'))
                        (KA {{ number_format($price->dry_standard_moisture, 0) }}%)
                      @endif
                    </div>
                  </td>
                  <td class="num-cell" data-label="Tingkat Petani">
                    @if($price->wet_price_per_kg)
                      <strong>Rp{{ number_format($price->wet_price_per_kg, 0, ',', '.') }} / {{ $price->unit }}</strong>
                      <div class="meta-line">{{ $price->wet_moisture_range }}</div>
                    @else
                      Tidak tercatat
                    @endif
                  </td>
                  <td class="num-cell" data-label="Acuan Tambahan">
                    @if($price->secondary_price_per_kg)
                      Rp{{ number_format($price->secondary_price_per_kg, 0, ',', '.') }} / {{ $price->unit }}
                      <div class="meta-line">{{ $price->secondary_label }}</div>
                    @else
                      Mengikuti kadar air panen
                    @endif
                  </td>
                  <td data-label="Sumber &amp; Berlaku">
                    <div>{{ $price->source_authority }}</div>
                    @if($price->formattedEffectiveDate())
                      <div class="meta-line">Efektif {{ $price->formattedEffectiveDate() }}</div>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  <section id="kelompok-tani" class="section-block" aria-labelledby="poktan-heading">
    <div class="container">
      <div class="section-head">
        <div>
          <h2 id="poktan-heading">Daftar Kelompok Tani &amp; Jadwal Tanam</h2>
          <p class="section-desc">Daftar kelompok tani di Desa Marga Mulya beserta perkiraan luas lahannya. Nomor HP pengurus hanya ditampilkan jika sudah diizinkan.</p>
        </div>
        <a href="{{ route('bumdes.index') }}#permintaan-pembelian" class="editorial-link">Kirim Permintaan Kemitraan</a>
      </div>

      <div class="cards-grid">
        @foreach($farmerGroups as $group)
          <article class="surface-card">
            <div style="display: flex; flex-wrap: wrap; gap: 0.45rem; align-items: center; margin-bottom: 0.6rem;">
              <span class="category-tag">{{ $group->typeLabel() }}</span>
              <span class="status-badge {{ $group->verification_status === 'terverifikasi' ? 'status-available' : 'status-pending' }}">
                {{ $group->verificationLabel() }}
              </span>
            </div>
            <h3 style="margin: 0 0 0.4rem; font-size: 1.2rem;">{{ $group->name }}</h3>
            <p class="meta-line">Lokasi: {{ $group->kampung_area }}</p>
            <p class="meta-line">Komoditas: {{ $group->commodities }}</p>
            @if($group->land_area_ha)
              <p class="meta-line">Luas Tercatat: {{ number_format($group->land_area_ha, 2, ',', '.') }} ha</p>
            @endif
            <p class="meta-line" style="margin-top: 0.4rem;">{{ $group->planting_calendar }}</p>
            <p class="meta-line" style="margin-top: 0.45rem; font-size: 0.85rem;"><em>Sumber: {{ $group->area_source_note }}</em></p>

            @if($group->is_contact_public && $group->leader_name)
              <div class="card-footer-push">
                <p class="meta-line" style="margin-bottom: 0.5rem;">Pengurus: {{ $group->leader_name }}</p>
                @if($group->whatsappUrl())
                  <a href="{{ $group->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">Koordinasi via WA</a>
                @endif
              </div>
            @endif
          </article>
        @endforeach
      </div>

      <div class="wa-digest-box surface-card" style="margin-top: 2rem;">
        <div class="card-header">
          <div>
            <h3 style="margin: 0;">Ringkasan Info Tani untuk Grup WA</h3>
          </div>
          <div class="portal-actions">
            <button type="button" class="btn btn-primary btn-sm" data-copy-target="weekly-wa-summary">Salin Teks WA</button>
            <a
              href="https://wa.me/?text={{ rawurlencode($weeklyWaSummary) }}"
              target="_blank"
              rel="noopener noreferrer"
              class="btn btn-outline btn-sm"
            >
              Teruskan ke WhatsApp
            </a>
          </div>
        </div>
        <textarea id="weekly-wa-summary" readonly rows="7" class="wa-digest-textarea" aria-label="Teks Rangkuman Info Tani siap kirim ke WhatsApp">{{ $weeklyWaSummary }}</textarea>
        <p id="copy-wa-status" class="meta-line" aria-live="polite" style="margin-top: 0.45rem;"></p>
      </div>
    </div>
  </section>

  @if($educationPosts->isNotEmpty())
    <section class="section-block section-soft" aria-labelledby="edukasi-tani-heading">
      <div class="container">
        <div class="section-head">
          <div>
            <h2 id="edukasi-tani-heading">Tips Tanam &amp; Jemur Panen</h2>
          </div>
          <a href="{{ route('kabar.index', ['kategori' => 'edukasi']) }}" class="editorial-link">Semua Panduan Tani</a>
        </div>

        <div class="cards-grid">
          @foreach($educationPosts as $edu)
            <article class="post-card">
              @if($edu->thumbnailUrl())
                <div class="media-box">
                  <img
                    src="{{ \App\Support\TextHelper::variantUrl($edu->thumbnail, '480w') ?: $edu->thumbnailUrl() }}"
                    @if(\App\Support\TextHelper::srcset($edu->thumbnail))
                      srcset="{{ \App\Support\TextHelper::srcset($edu->thumbnail) }}"
                      sizes="(max-width: 639px) 92vw, (max-width: 1179px) 46vw, 31vw"
                    @endif
                    alt="{{ $edu->effectiveImageAlt() }}"
                    width="640"
                    height="400"
                    loading="lazy"
                  >
                </div>
              @endif
              <div class="card-body">
                <span class="category-tag">{{ $edu->categoryLabel() }}</span>
                <h3><a href="{{ route('kabar.show', $edu->slug) }}">{{ $edu->title }}</a></h3>
                <p class="meta-line">{{ $edu->excerpt }}</p>
                <div class="card-footer-push">
                  <a href="{{ route('kabar.show', $edu->slug) }}" class="btn btn-outline btn-sm">Baca Panduan</a>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>
  @endif
@endsection
