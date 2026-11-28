@extends('layouts.public')

@section('title', 'Syarat Surat & Jadwal PKH | Kantor Desa Marga Mulya')
@section('meta_description', 'Berkas untuk surat pengantar, SKU, SKTM, dan domisili, jam layanan Senin s.d. Jumat 08.00 s.d. 15.00 WIB, serta alur PKH di Kantor Desa Marga Mulya.')
@section('og_image', \App\Support\TextHelper::ogImageUrl('galleries/papan-lembaga-kantor-desa.jpg') ?: asset('storage/hero/hamparan-sawah-marga-mulya.jpg'))

@push('jsonld')
@php
  $serviceJson = [
    '@context' => 'https://schema.org',
    '@type' => 'GovernmentService',
    'name' => 'Panduan Layanan Surat & Informasi PKH ' . $profile->village_name,
    'serviceType' => 'Surat Pengantar, SKU, SKTM, Domisili, dan Pendataan PKH',
    'provider' => [
      '@type' => 'GovernmentOrganization',
      'name' => 'Pemerintah ' . $profile->village_name,
      'url' => route('informasi.index'),
    ],
    'areaServed' => $profile->fullAdministrativeArea(),
    'hoursAvailable' => $profile->operating_hours,
  ];
  $breadcrumbJson = \App\Support\SeoHelper::breadcrumbSchema([
    ['name' => 'Beranda', 'url' => route('beranda')],
    ['name' => 'Informasi Desa', 'url' => route('informasi.index')],
  ]);
@endphp
<script type="application/ld+json">{!! json_encode($serviceJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  <section class="page-header">
    <div class="container page-header-split">
      <div>
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb">
            <li><a href="{{ route('beranda') }}">Beranda</a></li>
            <li aria-hidden="true">/</li>
            <li aria-current="page">Layanan Warga</li>
          </ol>
        </nav>
        <h1>Layanan Surat, Jam Kantor &amp; Info PKH</h1>
        <p>Cek dulu berkas yang perlu dibawa dan jam buka kantor desa agar urusan selesai dalam satu kali datang.</p>
      </div>
      <figure class="header-spot-frame" aria-hidden="true">
        <img
          src="{{ \App\Support\TextHelper::variantUrl('illustrations/illus-loket-surat.jpg', '480w') ?: asset('storage/illustrations/illus-loket-surat.jpg') }}"
          alt=""
          width="480"
          height="360"
        >
      </figure>
    </div>
  </section>

  <section class="section-block" aria-labelledby="service-hours-heading">
    <div class="container">
      <div class="ledger-band" style="padding: 1.5rem; border-radius: var(--radius-lg); margin-bottom: 2rem;">
        <div class="case-photo-banner">
          <img
            src="{{ \App\Support\TextHelper::variantUrl('galleries/papan-lembaga-kantor-desa.jpg', '480w') ?: asset('storage/galleries/papan-lembaga-kantor-desa.jpg') }}"
            alt="Kantor Desa Marga Mulya di Jl. Raya Tanjung Kait Kecamatan Mauk"
            width="640"
            height="400"
            loading="lazy"
          >
          <div>
            <p class="chapter-note is-gold" style="margin-bottom: 0.3rem;">Jam Buka Loket Desa</p>
            <h2 id="service-hours-heading" style="margin: 0 0 0.45rem; color: #FFFFFF;">{{ $profile->operating_hours }}</h2>
            <p style="margin: 0 0 0.45rem; color: #C8DCC9;">{{ $profile->weekend_note }}. Lokasi: {{ $profile->address }}.</p>
            <p style="margin: 0 0 1rem; color: #F3F1EA;">{{ $profile->transport_note }}</p>
            <div class="portal-actions">
              <a href="{{ route('kontak.index') }}" class="btn btn-accent btn-sm">Tanya Staf Lewat Formulir</a>
              @if(!empty($profile->official_website_url))
                <button
                  type="button"
                  id="informasi-pemdes-btn"
                  class="btn btn-light-ghost btn-sm"
                  data-open-pemdes-dialog
                  aria-haspopup="dialog"
                  aria-controls="pemdes-bridge-dialog"
                >
                  Buka Situs Pemdes (margamulya-mauk.desa.id)
                </button>
              @endif
            </div>
          </div>
        </div>
      </div>

      <div class="step-flow-grid" aria-label="Langkah singkat mengurus surat di kantor desa">
        <div class="step-flow-card">
          <span class="step-flow-icon">@include('public.partials.icon', ['name' => 'document', 'size' => 20])</span>
          <strong>1. Minta Pengantar RT/RW</strong>
          <span>Ambil pengantar bertanda tangan Ketua RT dan RW serta siapkan fotokopi KTP dan KK.</span>
        </div>
        <div class="step-flow-card">
          <span class="step-flow-icon">@include('public.partials.icon', ['name' => 'clock', 'size' => 20])</span>
          <strong>2. Datang di Hari Kerja</strong>
          <span>Bawa berkas ke loket Bidang Pelayanan Kantor Desa pada Senin s.d. Jumat jam 08.00 s.d. 15.00 WIB.</span>
        </div>
        <div class="step-flow-card">
          <span class="step-flow-icon">@include('public.partials.icon', ['name' => 'check', 'size' => 20])</span>
          <strong>3. Verifikasi &amp; Ambil Surat</strong>
          <span>Kalau berkas lengkap dan kepala desa atau sekretaris ada di kantor, surat biasanya selesai hari itu juga.</span>
        </div>
      </div>

      <div class="section-head">
        <div>
          <h2>Daftar Berkas per Jenis Surat</h2>
          <p class="section-desc">Buka jenis surat yang Anda butuhkan, centang berkas yang sudah siap, atau kirim daftarnya ke WhatsApp.</p>
        </div>
        <a href="{{ route('kabar.index', ['kategori' => 'layanan']) }}" class="editorial-link">Semua Panduan Layanan</a>
      </div>

      <div class="faq-accordion" style="margin-bottom: 2.25rem;">
        @foreach($letterGuides as $lg)
          <details class="faq-item" id="surat-{{ $lg['slug'] }}" @if($loop->first) open @endif>
            <summary>{{ $lg['code'] }}: {{ $lg['title'] }} ({{ count($lg['requirements']) }} berkas)</summary>
            <div style="margin-top: 0.75rem;">
              <p class="meta-line" style="margin-bottom: 0.85rem;">{{ $lg['summary'] }}</p>

              <fieldset class="letter-checklist-box" data-letter-checklist>
                <legend class="sr-only">Checklist kelengkapan berkas {{ $lg['title'] }}</legend>
                @foreach($lg['requirements'] as $idx => $req)
                  <label class="checklist-row" for="req-{{ $lg['slug'] }}-{{ $idx }}">
                    <input type="checkbox" id="req-{{ $lg['slug'] }}-{{ $idx }}" data-letter-check>
                    <span>{{ $req }}</span>
                  </label>
                @endforeach
              </fieldset>

              <p class="meta-line" data-letter-status aria-live="polite" style="margin: 0.65rem 0 1rem; font-weight: 700;">
                0 dari {{ count($lg['requirements']) }} berkas sudah diceklis.
              </p>

              <div class="profile-data-grid" style="margin-bottom: 1rem;">
                <div style="padding: 0.85rem; border: 1px solid var(--hairline-light); border-radius: var(--radius-md); background: var(--bg-paper);">
                  <h3 style="margin-top: 0; font-size: 0.98rem;">Estimasi Waktu Proses</h3>
                  <p class="meta-line" style="margin: 0;">{{ $lg['processing_time'] }}</p>
                </div>
                <div style="padding: 0.85rem; border: 1px solid var(--hairline-light); border-radius: var(--radius-md); background: var(--bg-paper);">
                  <h3 style="margin-top: 0; font-size: 0.98rem;">Ketentuan Biaya</h3>
                  <p class="meta-line" style="margin: 0;">{{ $lg['fee_note'] }}</p>
                </div>
              </div>

              <div style="display: flex; gap: 0.65rem; flex-wrap: wrap; align-items: center;">
                <a
                  href="{{ \App\Support\SeoHelper::whatsappShareUrl($lg['wa_text'], route('informasi.index').'#surat-'.$lg['slug'], 'bagikan_syarat_surat') }}"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="btn btn-primary btn-sm"
                >
                  Bagikan Daftar Berkas ke WA
                </a>
                <a href="{{ route('kontak.index') }}" class="btn btn-outline btn-sm">
                  Tanya Staf Sebelum Datang
                </a>
              </div>
            </div>
          </details>
        @endforeach
      </div>

      @if($serviceGuides->isNotEmpty())
        <div class="cards-grid" style="margin-bottom: 2.75rem;">
          @foreach($serviceGuides as $guide)
            <article class="post-card">
              @if($guide->thumbnailUrl())
                <div class="media-box">
                  <img
                    src="{{ \App\Support\TextHelper::variantUrl($guide->thumbnail, '480w') ?: $guide->thumbnailUrl() }}"
                    @if(\App\Support\TextHelper::srcset($guide->thumbnail))
                      srcset="{{ \App\Support\TextHelper::srcset($guide->thumbnail) }}"
                      sizes="(max-width: 639px) 92vw, (max-width: 1179px) 46vw, 31vw"
                    @endif
                    alt="{{ $guide->effectiveImageAlt() }}"
                    width="640"
                    height="400"
                    loading="lazy"
                  >
                </div>
              @endif
              <div class="card-body">
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
                  <span class="category-tag">{{ $guide->categoryLabel() }}</span>
                  <span class="meta-line">Diperbarui {{ $guide->formattedUpdatedDate() }}</span>
                </div>
                <h3><a href="{{ route('kabar.show', $guide->slug) }}">{{ $guide->title }}</a></h3>
                <p class="meta-line">{{ $guide->excerpt }}</p>
                <div class="card-footer-push" style="display: flex; gap: 0.65rem; flex-wrap: wrap;">
                  <a href="{{ route('kabar.show', $guide->slug) }}" class="btn btn-outline btn-sm">Baca Panduan Lengkap</a>
                  <a href="{{ $guide->whatsappShareUrl(route('kabar.show', $guide->slug)) }}" target="_blank" rel="noopener noreferrer" class="editorial-sublink">Bagikan WA</a>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif

      <div class="section-head">
        <div>
          <h2>Info Bantuan Sosial (PKH)</h2>
          <p class="section-desc">Cara mengecek nama penerima PKH dan berkas yang perlu dibawa ke kantor desa.</p>
        </div>
      </div>

      <div class="cards-grid">
        @forelse($assistanceNotices as $notice)
          <article class="post-card">
            @if($notice->thumbnailUrl())
              <div class="media-box">
                <img
                  src="{{ \App\Support\TextHelper::variantUrl($notice->thumbnail, '480w') ?: $notice->thumbnailUrl() }}"
                  @if(\App\Support\TextHelper::srcset($notice->thumbnail))
                    srcset="{{ \App\Support\TextHelper::srcset($notice->thumbnail) }}"
                    sizes="(max-width: 639px) 92vw, (max-width: 1179px) 46vw, 31vw"
                  @endif
                  alt="{{ $notice->effectiveImageAlt() }}"
                  width="640"
                  height="400"
                  loading="lazy"
                >
              </div>
            @endif
            <div class="card-body">
              <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;">
                <span class="category-tag">{{ $notice->categoryLabel() }}</span>
                <span class="meta-line">{{ $notice->formattedDate() }}</span>
              </div>
              <h3><a href="{{ route('kabar.show', $notice->slug) }}">{{ $notice->title }}</a></h3>
              <p class="meta-line">{{ $notice->excerpt }}</p>
              <div class="card-footer-push">
                <a href="{{ route('kabar.show', $notice->slug) }}" class="btn btn-primary btn-sm">Lihat Berkas PKH</a>
              </div>
            </div>
          </article>
        @empty
          <div class="empty-state">
            <p>Belum ada pengumuman bantuan sosial yang aktif.</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <section class="section-block section-soft" aria-labelledby="faq-layanan-heading">
    <div class="container">
      <div class="section-head">
        <div>
          <h2 id="faq-layanan-heading">Pertanyaan yang Sering Ditanyakan Warga</h2>
        </div>
      </div>

      <div class="faq-accordion">
        @foreach($faqs as $faq)
          <details class="faq-item" @if($loop->first) open @endif>
            <summary>{{ $faq['question'] }}</summary>
            <p>{{ $faq['answer'] }}</p>
          </details>
        @endforeach
      </div>
    </div>
  </section>
@endsection
