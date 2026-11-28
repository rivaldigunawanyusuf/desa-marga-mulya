@extends('layouts.public')

@section('title', 'Profil Desa Marga Mulya, Mauk: Penduduk, Wilayah & Perangkat')
@section('meta_description', 'Data Desa Marga Mulya, Kec. Mauk: penduduk, luas wilayah, 5 RW/25 RT, status IDM, perangkat desa, lengkap dengan sumber dan periode tiap angka.')
@section('og_image', \App\Support\TextHelper::ogImageUrl('galleries/papan-lembaga-kantor-desa.jpg') ?: asset('storage/hero/hamparan-sawah-marga-mulya.jpg'))

@push('jsonld')
@php
  $placeJson = [
    '@context' => 'https://schema.org',
    '@type' => 'Place',
    'name' => $profile->village_name,
    'description' => $profile->tagline,
    'address' => [
      '@type' => 'PostalAddress',
      'streetAddress' => $profile->address,
      'addressLocality' => $profile->subdistrict_name,
      'addressRegion' => $profile->province_name,
      'postalCode' => $profile->postal_code ?: '15530',
      'addressCountry' => 'ID',
    ],
    'geo' => [
      '@type' => 'GeoCoordinates',
      'latitude' => (float) ($profile->latitude ?: -6.0364338),
      'longitude' => (float) ($profile->longitude ?: 106.5317341),
    ],
  ];
  $breadcrumbJson = \App\Support\SeoHelper::breadcrumbSchema([
    ['name' => 'Beranda', 'url' => route('beranda')],
    ['name' => 'Profil Desa', 'url' => route('profil')],
  ]);
@endphp
<script type="application/ld+json">{!! json_encode($placeJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  <section class="page-header">
    <div class="container">
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb">
          <li><a href="{{ route('beranda') }}">Beranda</a></li>
          <li aria-hidden="true">/</li>
          <li aria-current="page">Profil Desa</li>
        </ol>
      </nav>
      <h1>Profil {{ $profile->village_name }}</h1>
      <p>{{ $profile->fullAdministrativeArea() }}. Sejarah singkat, daftar kampung, data penduduk, mata pencaharian warga, dan perangkat Desa Marga Mulya.</p>
    </div>
  </section>

  <section class="section-block" aria-labelledby="sejarah-heading">
    <div class="container">
      <div class="photo-mosaic-3" aria-label="Potret Lapangan Desa Marga Mulya">
        <figure>
          <div class="media-thumb-wrap">
            <img
              src="{{ \App\Support\TextHelper::variantUrl('galleries/gapura-selamat-datang-marga-mulya.jpg', '480w') ?: asset('storage/galleries/gapura-selamat-datang-marga-mulya.jpg') }}"
              @if(\App\Support\TextHelper::srcset('galleries/gapura-selamat-datang-marga-mulya.jpg'))
                srcset="{{ \App\Support\TextHelper::srcset('galleries/gapura-selamat-datang-marga-mulya.jpg') }}"
                sizes="(max-width: 767px) 92vw, 31vw"
              @endif
              alt="Gapura pintu masuk Desa Marga Mulya di Kecamatan Mauk"
              width="640"
              height="400"
              loading="lazy"
            >
          </div>
          <figcaption>Gerbang masuk utama Desa Marga Mulya, Kecamatan Mauk</figcaption>
        </figure>
        <figure>
          <div class="media-thumb-wrap">
            <img
              src="{{ \App\Support\TextHelper::variantUrl('galleries/papan-lembaga-kantor-desa.jpg', '480w') ?: asset('storage/galleries/papan-lembaga-kantor-desa.jpg') }}"
              @if(\App\Support\TextHelper::srcset('galleries/papan-lembaga-kantor-desa.jpg'))
                srcset="{{ \App\Support\TextHelper::srcset('galleries/papan-lembaga-kantor-desa.jpg') }}"
                sizes="(max-width: 767px) 92vw, 31vw"
              @endif
              alt="Papan kelembagaan resmi di halaman Kantor Desa Marga Mulya"
              width="640"
              height="400"
              loading="lazy"
            >
          </div>
          <figcaption>Papan lembaga BPD, LPM, BUMDes, PKK &amp; Gapoktan di kantor desa</figcaption>
        </figure>
        <figure>
          <div class="media-thumb-wrap">
            <img
              src="{{ \App\Support\TextHelper::variantUrl('galleries/hamparan-sawah-persiapan-tanam.jpg', '480w') ?: asset('storage/galleries/hamparan-sawah-persiapan-tanam.jpg') }}"
              @if(\App\Support\TextHelper::srcset('galleries/hamparan-sawah-persiapan-tanam.jpg'))
                srcset="{{ \App\Support\TextHelper::srcset('galleries/hamparan-sawah-persiapan-tanam.jpg') }}"
                sizes="(max-width: 767px) 92vw, 31vw"
              @endif
              alt="Hamparan persawahan pertanian milik warga Desa Marga Mulya"
              width="640"
              height="400"
              loading="lazy"
            >
          </div>
          <figcaption>Hamparan sawah pertanian warga menjelang musim tanam</figcaption>
        </figure>
      </div>

      <div class="profile-split">
        <div class="surface-card">
          <h2 id="sejarah-heading" style="margin-top: 0;">Gambaran Umum &amp; Wilayah Kampung</h2>
          <div style="white-space: pre-line;">{{ $profile->history }}</div>

          <h3 style="margin: 1.4rem 0 0.45rem; color: var(--green-primary);">Kondisi Wilayah &amp; Daftar Kampung</h3>
          <p style="margin-top: 0;">{{ $profile->geographic_info }}</p>
          <div class="village-tags-row" aria-label="Kampung di Desa Marga Mulya">
            @foreach(array_filter(array_map('trim', explode(',', (string) $profile->kampung_list))) as $kampung)
              <span class="village-tag">
                @include('public.partials.icon', ['name' => 'map-pin', 'size' => 14])
                <span>{{ $kampung }}</span>
              </span>
            @endforeach
          </div>

          @if(!empty($profile->official_website_url))
            <div style="margin-top: 1.25rem; padding-top: 1rem; border-top: 1px solid var(--hairline-light);">
              <p class="meta-line" style="margin-bottom: 0.45rem;">
                Website ini dibuat untuk melengkapi situs utama Pemerintah Desa Marga Mulya:
              </p>
              <button
                type="button"
                class="editorial-link btn-link-inline"
                data-open-pemdes-dialog
                aria-haspopup="dialog"
                aria-controls="pemdes-bridge-dialog"
              >
                Buka Situs Pemerintah Desa (margamulya-mauk.desa.id)
              </button>
            </div>
          @endif
        </div>

        <div style="display: flex; flex-direction: column; gap: 1.25rem;">
          <article class="surface-card" style="border-top: 3px solid var(--green-primary);">
            <h2 style="margin-top: 0; font-size: 1.25rem;">Visi Desa</h2>
            <p style="margin-bottom: 0;">{{ $profile->vision }}</p>
          </article>

          <article class="surface-card" style="border-top: 3px solid var(--gold-harvest);">
            <h2 style="margin-top: 0; font-size: 1.25rem;">Misi Pembangunan</h2>
            <ol class="mission-list">
              @foreach($profile->missionItems() as $misi)
                <li>{{ $misi }}</li>
              @endforeach
            </ol>
          </article>
        </div>
      </div>
    </div>
  </section>

  <section class="section-block section-soft" aria-labelledby="angka-heading">
    <div class="container">
      <div class="section-head">
        <div>
          <h2 id="angka-heading">Marga Mulya dalam Angka</h2>
          <p class="section-desc">Angka penduduk, luas wilayah, dan pekerjaan warga di bawah ini diambil langsung dari BPS dan Monografi Desa.</p>
        </div>
      </div>

      <div class="profile-data-grid">
        <div class="surface-card">
          <div tabindex="0" role="region" aria-label="Tabel Data Statistik Desa Marga Mulya" class="data-table-scroll">
            <table class="spec-table spec-table-cards">
              <thead>
                <tr>
                  <th>Indikator</th>
                  <th>Angka Tercatat</th>
                  <th>Sumber &amp; Tahun</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th class="card-row-title">Kode Wilayah Kemendagri</th>
                  <td class="num-cell" data-label="Angka Tercatat">{{ $profile->adm4_code ?: '36.03.08.2008' }}</td>
                  <td data-label="Sumber &amp; Tahun">BPS &amp; BMKG</td>
                </tr>
                <tr>
                  <th class="card-row-title">Koordinat Desa</th>
                  <td class="num-cell" data-label="Angka Tercatat">{{ number_format((float) ($profile->latitude ?: -6.0364), 4, '.', '') }}, {{ number_format((float) ($profile->longitude ?: 106.5317), 4, '.', '') }}</td>
                  <td data-label="Sumber &amp; Tahun">API Terbuka BMKG</td>
                </tr>
                <tr>
                  <th class="card-row-title">Luas Wilayah (BPS 2025)</th>
                  <td class="num-cell" data-label="Angka Tercatat">{{ $profile->area_bps_km2 ?: $profile->area_size }}</td>
                  <td data-label="Sumber &amp; Tahun">BPS Kab. Tangerang (2025)</td>
                </tr>
                <tr>
                  <th class="card-row-title">Luas Wilayah (Monografi)</th>
                  <td class="num-cell" data-label="Angka Tercatat">{{ $profile->area_monografi_ha ?: '700,1 ha' }}</td>
                  <td data-label="Sumber &amp; Tahun">Monografi Desa (2023)</td>
                </tr>
                <tr>
                  <th class="card-row-title">Luas Wilayah (Podes 2021)</th>
                  <td class="num-cell" data-label="Angka Tercatat">{{ $profile->area_podes_km2 ?: '5,84 km²' }}</td>
                  <td data-label="Sumber &amp; Tahun">BPS Podes (2021)</td>
                </tr>
                <tr>
                  <th class="card-row-title">Jumlah Penduduk (BPS)</th>
                  <td class="num-cell" data-label="Angka Tercatat">{{ number_format($profile->population_bps ?: 8449, 0, ',', '.') }} jiwa</td>
                  <td data-label="Sumber &amp; Tahun">{{ $profile->population_bps_note ?: 'BPS Kab. Tangerang (2025)' }}</td>
                </tr>
                <tr>
                  <th class="card-row-title">Jumlah Penduduk (Monografi)</th>
                  <td class="num-cell" data-label="Angka Tercatat">{{ number_format($profile->population, 0, ',', '.') }} jiwa ({{ number_format((int) $profile->male_population, 0, ',', '.') }} L / {{ number_format((int) $profile->female_population, 0, ',', '.') }} P)</td>
                  <td data-label="Sumber &amp; Tahun">Monografi Desa (Nov 2023)</td>
                </tr>
                <tr>
                  <th class="card-row-title">Wilayah RT &amp; RW</th>
                  <td class="num-cell" data-label="Angka Tercatat">{{ $profile->rw_count }} RW / {{ $profile->rt_count }} RT</td>
                  <td data-label="Sumber &amp; Tahun">Monografi Desa 2023</td>
                </tr>
                <tr>
                  <th class="card-row-title">Status IDM {{ $profile->idm_year ?: 2024 }}</th>
                  <td class="num-cell" data-label="Angka Tercatat">{{ $profile->idm_status ?: 'Maju' }} (Skor {{ $profile->idm_score ?: '0,7473' }})</td>
                  <td data-label="Sumber &amp; Tahun">Situs Pemerintah Desa</td>
                </tr>
              </tbody>
            </table>
          </div>
          <details class="source-disclosure">
            <summary>Kenapa ada lebih dari satu angka luas dan penduduk?</summary>
            <p>{{ $profile->stats_source_note }} Setiap angka ditampilkan sesuai tahun rilis dan sumber resminya tanpa dicampur.</p>
          </details>
        </div>

        <div class="surface-card" aria-labelledby="livelihood-chart-heading">
          <h3 id="livelihood-chart-heading" style="margin-top: 0; font-size: 1.25rem;">
            Pekerjaan Utama Warga (Monografi 2023)
          </h3>
          <p class="meta-line" style="margin-bottom: 1.25rem;">
            Dari 4.066 catatan pekerjaan, gabungan petani (280) dan buruh tani (900) berjumlah {{ number_format($profile->farmer_count, 0, ',', '.') }} orang.
          </p>

          @php
            $rows = $profile->livelihoodRows();
            $maxCount = max(array_map(fn ($r) => (int) ($r['count'] ?? 0), $rows) ?: [1200]);
          @endphp

          <div class="bar-chart-list">
            @foreach($rows as $row)
              @php
                $count = (int) ($row['count'] ?? 0);
                $pct = $maxCount > 0 ? round(($count / $maxCount) * 100, 1) : 0;
              @endphp
              <div class="bar-row">
                <div class="bar-row-head">
                  <strong>{{ $row['label'] }}</strong>
                  <span class="num-cell">{{ number_format($count, 0, ',', '.') }}</span>
                </div>
                <div class="bar-track" aria-hidden="true">
                  <div class="bar-fill" style="width: {{ $pct }}%;"></div>
                </div>
                @if(!empty($row['note']))
                  <p class="bar-note">{{ $row['note'] }}</p>
                @endif
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="perangkat-desa" class="section-block" aria-labelledby="perangkat-heading">
    <div class="container">
      <div class="section-head">
        <div>
          <h2 id="perangkat-heading">Perangkat &amp; Pengurus {{ $profile->village_name }}</h2>
          <p class="section-desc">Susunan perangkat desa, pengurus BUMDes, dan kelompok tani sesuai papan lembaga di kantor desa.</p>
        </div>
        <div class="portal-actions">
          <a href="{{ route('pertanian.index') }}#kelompok-tani" class="btn btn-outline btn-sm">Lihat Kelompok Tani</a>
          <a href="{{ route('bumdes.index') }}" class="btn btn-primary btn-sm">Lihat BUMDes</a>
        </div>
      </div>

      @if($officialGroups->isEmpty())
        <div class="empty-state">
          <p>Data perangkat desa sedang dilengkapi.</p>
        </div>
      @else
        @foreach($officialGroups as $department => $members)
          <div class="officials-dept">
            <h3>{{ $department }}</h3>
            <div class="officials-grid">
              @foreach($members as $official)
                <article class="official-card">
                  <div class="official-avatar" aria-hidden="true">
                    @if($official->photoUrl())
                      <img src="{{ $official->photoUrl() }}" alt="" width="56" height="56" loading="lazy">
                    @else
                      <span>{{ $official->initials() }}</span>
                    @endif
                  </div>
                  <div>
                    <h4>{{ $official->name }}</h4>
                    <p>{{ $official->position }}</p>
                  </div>
                </article>
              @endforeach
            </div>
          </div>
        @endforeach
      @endif
    </div>
  </section>
@endsection
