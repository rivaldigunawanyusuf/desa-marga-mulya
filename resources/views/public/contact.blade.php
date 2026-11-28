@extends('layouts.public')

@section('title', 'Alamat & Kontak Kantor Desa Marga Mulya, Mauk')
@section('meta_description', 'Kantor Desa Marga Mulya, Jl. Raya Tanjung Kait, Mauk, Tangerang 15530. Buka Senin s.d. Jumat 08.00 s.d. 15.00 WIB. Peta lokasi dan formulir aspirasi warga.')
@section('og_image', \App\Support\TextHelper::ogImageUrl('galleries/papan-lembaga-kantor-desa.jpg') ?: asset('storage/hero/hamparan-sawah-marga-mulya.jpg'))

@push('jsonld')
@php
  $officeJson = \App\Support\SeoHelper::governmentOfficeSchema($profile);
  $breadcrumbJson = \App\Support\SeoHelper::breadcrumbSchema([
    ['name' => 'Beranda', 'url' => route('beranda')],
    ['name' => 'Kontak', 'url' => route('kontak.index')],
  ]);
@endphp
<script type="application/ld+json">{!! json_encode($officeJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
  <section class="page-header">
    <div class="container">
      <nav aria-label="Breadcrumb">
        <ol class="breadcrumb">
          <li><a href="{{ route('beranda') }}">Beranda</a></li>
          <li aria-hidden="true">/</li>
          <li aria-current="page">Kontak</li>
        </ol>
      </nav>
      <h1>Kontak Kantor Desa Marga Mulya &amp; Formulir Pertanyaan</h1>
      <p>Sampaikan pertanyaan seputar syarat surat, jadwal PKH, atau pesanan hasil tani BUMDes lewat formulir ini sebelum datang ke balai desa.</p>
    </div>
  </section>

  <section class="section-block">
    <div class="container contact-grid">
      <div>
        <div class="surface-card">
          <h2 style="margin-top: 0;">Alamat &amp; Jam Buka Kantor {{ $profile->village_name }}</h2>
          <p><strong>Alamat Kantor:</strong><br>{{ $profile->address }}</p>
          <p><strong>Jam Layanan:</strong><br>{{ $profile->operating_hours }}</p>
          <p class="status-badge status-pending" style="margin-bottom: 1rem;">{{ $profile->weekend_note }}</p>
          <p><strong>Transportasi ke Kantor Desa:</strong><br>{{ $profile->transport_note }}</p>

          @if($profile->hasVerifiedPhone())
            <p><strong>Telepon Kantor:</strong> {{ $profile->phone }}</p>
          @endif

          @if($profile->hasVerifiedEmail())
            <p><strong>Email:</strong> <a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a></p>
          @endif

          @if(!empty($profile->official_website_url))
            <p>
              <strong>Situs Pemerintah Desa:</strong>
              <button
                type="button"
                class="btn-link-inline"
                style="color: var(--green-primary); font-weight: 700;"
                data-open-pemdes-dialog
                aria-haspopup="dialog"
                aria-controls="pemdes-bridge-dialog"
              >
                margamulya-mauk.desa.id (Lihat Layanan Terhubung)
              </button>
            </p>
          @endif

          @if($profile->contact_note)
            <p class="meta-line" style="padding: 0.75rem; background: var(--bg-paper); border: 1px solid var(--hairline-light);">
              {{ $profile->contact_note }}
            </p>
          @endif

          <div style="margin-top: 1rem; display: flex; flex-wrap: wrap; gap: 0.75rem;">
            <a href="{{ route('informasi.index') }}" class="btn btn-outline">
              Cek Syarat Surat &amp; Jadwal PKH Terlebih Dahulu
            </a>
            @if($profile->hasVerifiedWhatsapp())
              <a
                href="{{ $profile->whatsappUrl('Halo staf Desa Marga Mulya, saya ingin menanyakan informasi layanan warga.') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-primary"
              >
                Chat WhatsApp Kantor Desa
              </a>
            @endif
            @if($profile->hasVerifiedBumdesWhatsapp())
              <a
                href="{{ $profile->bumdesWhatsappUrl('Halo pengurus BUMDes Cipta Mulya Bersih, saya ingin berkoordinasi mengenai hasil tani desa.') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-outline"
              >
                WhatsApp BUMDes Cipta Mulya Bersih
              </a>
            @endif
          </div>
        </div>

        @if($profile->maps_embed_url)
          <div class="map-frame">
            <iframe
              src="{{ $profile->maps_embed_url }}"
              title="Peta Lokasi Kantor {{ $profile->village_name }}"
              width="800"
              height="300"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
          </div>
        @endif
      </div>

      <div class="surface-card">
        <h2 id="form-aspirasi-heading" style="margin-top: 0;">Kirim Pesan atau Pertanyaan</h2>
        <p class="meta-line" style="margin-bottom: 1.25rem;">Pesan Anda diteruskan ke staf Kantor Desa Marga Mulya dan dibalas pada jam kerja (sekitar 1 s.d. 2 hari kerja).</p>

        @if(session('success'))
          <div class="alert alert-success" role="status" aria-live="polite">
            @if(session('contact_ticket'))
              <p style="margin: 0 0 0.35rem;"><strong>Nomor Tiket Anda: {{ session('contact_ticket') }}</strong></p>
            @endif
            <p style="margin: 0;">{{ session('success') }}</p>
          </div>
        @endif

        @if($errors->any())
          <div id="contact-error-summary" class="alert alert-error" role="alert" tabindex="-1">
            <strong>Mohon lengkapi isian formulir berikut:</strong>
            <ul>
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form id="contact-aspirasi-form" action="{{ route('kontak.store') }}" method="POST" aria-labelledby="form-aspirasi-heading">
          @csrf

          <div class="honeypot-field" aria-hidden="true">
            <label for="website_url">Kosongkan kolom ini</label>
            <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
          </div>

          <div class="field">
            <label for="sender_name">Nama Lengkap &amp; Kampung / RT-RW</label>
            <input
              type="text"
              id="sender_name"
              name="sender_name"
              value="{{ old('sender_name') }}"
              autocomplete="name"
              maxlength="120"
              placeholder="Contoh: Budi Santoso (Kp. Nagrek RT 02/04)"
              data-error="err-sender-name"
              @if($errors->has('sender_name')) aria-invalid="true" @endif
              required
            >
            <p id="err-sender-name" class="field-error" @unless($errors->has('sender_name')) hidden @endunless>
              {{ $errors->first('sender_name') ?: 'Nama lengkap wajib diisi.' }}
            </p>
          </div>

          <div class="field">
            <label for="sender_contact">Nomor WhatsApp (08... / 628...) atau Email Aktif</label>
            <input
              type="text"
              inputmode="text"
              autocomplete="tel"
              id="sender_contact"
              name="sender_contact"
              value="{{ old('sender_contact') }}"
              maxlength="120"
              placeholder="Contoh: 081234567890 atau nama@email.com"
              data-error="err-sender-contact"
              @if($errors->has('sender_contact')) aria-invalid="true" @endif
              required
            >
            <span class="meta-line" style="font-size: 0.8125rem;">Pastikan nomor WA Indonesia diawali 08/628 (9 s.d. 14 digit) atau alamat email valid.</span>
            <p id="err-sender-contact" class="field-error" @unless($errors->has('sender_contact')) hidden @endunless>
              {{ $errors->first('sender_contact') ?: 'Nomor WhatsApp aktif atau alamat email wajib diisi dengan format benar.' }}
            </p>
          </div>

          <div class="field">
            <label for="subject">Perihal / Keperluan</label>
            <input
              type="text"
              id="subject"
              name="subject"
              value="{{ old('subject') }}"
              maxlength="180"
              placeholder="Contoh: Pertanyaan syarat SKU / Jadwal PKH / Pembelian Jagung"
              data-error="err-subject"
              @if($errors->has('subject')) aria-invalid="true" @endif
              required
            >
            <p id="err-subject" class="field-error" @unless($errors->has('subject')) hidden @endunless>
              {{ $errors->first('subject') ?: 'Perihal pesan wajib diisi.' }}
            </p>
          </div>

          <div class="field">
            <label for="body">Isi Pesan atau Aspirasi (10 s.d. 3.000 karakter)</label>
            <textarea
              id="body"
              name="body"
              rows="5"
              minlength="10"
              maxlength="3000"
              placeholder="Tuliskan pertanyaan atau masukan Anda secara jelas (minimal 10 karakter)..."
              data-error="err-body"
              @if($errors->has('body')) aria-invalid="true" @endif
              required
            >{{ old('body') }}</textarea>
            <p id="err-body" class="field-error" @unless($errors->has('body')) hidden @endunless>
              {{ $errors->first('body') ?: 'Isi pesan minimal 10 karakter agar staf memahami pertanyaan Anda.' }}
            </p>
          </div>

          <p class="meta-line" style="margin-bottom: 0.85rem; font-size: 0.84rem;">
            <strong>Catatan Privasi:</strong> Pesan dan kontak Anda hanya dibaca oleh staf Kantor Desa Marga Mulya untuk membalas pertanyaan dan tidak ditampilkan ke publik.
          </p>

          <button type="submit" class="btn btn-primary" style="width: 100%;">Kirim Pesan ke Kantor Desa</button>
        </form>
      </div>
    </div>
  </section>
@endsection
