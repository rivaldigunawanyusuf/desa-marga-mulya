@extends('layouts.admin')

@php $isEdit = $post->exists; @endphp
@section('title', $isEdit ? 'Edit Kabar / Panduan' : 'Tulis Kabar / Panduan Baru')
@section('page_title', $isEdit ? 'Edit Kabar atau Panduan Desa' : 'Tulis Kabar atau Panduan Baru')
@section('page_subtitle', 'Tambahkan foto sampul, ringkasan singkat, dan pastikan isi artikel tidak memuat NIK atau data pribadi warga.')

@section('header_actions')
  <a href="{{ route('admin.posts.index') }}" class="btn btn-outline">Kembali ke Daftar</a>
@endsection

@section('content')
  <div class="card" style="margin-bottom: 1.25rem; border-top: 3px solid var(--gold-harvest);">
    <div class="card-header">
      <div>
        <h2 style="margin: 0; font-size: 1.15rem;">Asisten Penulis Sahabat Mulya (Untuk Operator)</h2>
        <p style="margin: 0.25rem 0 0; font-size: 0.875rem; color: var(--ink-muted);">
          Ketik poin singkat atau gunakan dikte suara dari HP. Draf judul, ringkasan, isi, meta SEO, dan pesan WA akan diisikan otomatis untuk Anda periksa sebelum diterbitkan.
        </p>
      </div>
      <button type="button" id="voice-dictate-btn" class="btn btn-outline btn-sm">Dikte Suara (ID)</button>
    </div>
    <div class="field">
      <label for="ai-raw-notes">Catatan Singkat Operator / Hasil Rapat</label>
      <textarea id="ai-raw-notes" rows="3" placeholder="Misal: Hari ini Kelompok Tani Melati panen padi di lahan blok wetan, diharapkan memantau jadwal jemur BMKG supaya hasil gabah tidak rusak kehujanan..."></textarea>
    </div>
    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
      <button type="button" id="ai-generate-draft-btn" class="btn btn-primary btn-sm" data-endpoint="{{ route('admin.posts.assist') }}">
        Buatkan Draf Berita
      </button>
      <span id="ai-draft-status" style="font-size: 0.875rem; color: var(--ink-muted);" aria-live="polite"></span>
    </div>
  </div>

  <form
    action="{{ $isEdit ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="card"
    data-prevent-double-submit
  >
    @csrf
    @if($isEdit)
      @method('PUT')
    @endif

    <div class="field">
      <label for="title">Judul Informasi (&le; 70 karakter disarankan)</label>
      <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" data-char-count="70" required>
    </div>

    <div class="form-grid two-col">
      <div class="field">
        <label for="category">Kategori</label>
        <select id="category" name="category" required>
          @foreach($categories as $key => $label)
            <option value="{{ $key }}" @selected(old('category', $post->category) === $key)>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="field">
        <label for="published_at">Tanggal Publikasi</label>
        <input
          type="datetime-local"
          id="published_at"
          name="published_at"
          value="{{ old('published_at', optional($post->published_at ?? now())->format('Y-m-d\TH:i')) }}"
        >
      </div>

      <div class="field">
        <label for="related_product_id">Tautan ke Komoditas BUMDes Terkait (Opsional)</label>
        <select id="related_product_id" name="related_product_id">
          <option value="">Tidak ditautkan ke komoditas</option>
          @foreach($products as $prod)
            <option value="{{ $prod->id }}" @selected(old('related_product_id', $post->related_product_id) == $prod->id)>{{ $prod->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="field">
        <label for="source_reference">Sumber Rujukan Fakta / Berita (Opsional)</label>
        <input type="text" id="source_reference" name="source_reference" value="{{ old('source_reference', $post->source_reference) }}" placeholder="Misal: Tangerang Ekspres 20 Mei 2026 / Staf Pelayanan">
      </div>
    </div>

    <div class="form-grid two-col">
      <div class="field">
        <label for="event_date">Tanggal Agenda Kegiatan (Khusus Kategori Agenda)</label>
        <input
          type="datetime-local"
          id="event_date"
          name="event_date"
          value="{{ old('event_date', optional($post->event_date)->format('Y-m-d\TH:i')) }}"
        >
      </div>

      <div class="field">
        <label for="event_location">Lokasi Kegiatan (Khusus Kategori Agenda)</label>
        <input type="text" id="event_location" name="event_location" value="{{ old('event_location', $post->event_location) }}" placeholder="Misal: Balai Kantor Desa Marga Mulya">
      </div>
    </div>

    <div class="field">
      <label for="excerpt">Ringkasan Singkat (&le; 160 karakter)</label>
      <textarea id="excerpt" name="excerpt" rows="2" data-char-count="160" required>{{ old('excerpt', $post->excerpt) }}</textarea>
    </div>

    <div class="field">
      <label for="content">Isi Lengkap</label>
      <textarea id="content" name="content" rows="9" required>{{ old('content', $post->content) }}</textarea>
    </div>

    <h2 class="form-section-title">Gambar Sampul, Teks Alternatif &amp; SEO</h2>
    <div class="form-grid two-col">
      <div class="field">
        <label for="thumbnail">Foto Utama (Opsional, JPG/PNG/WebP, ukuran diperkecil otomatis)</label>
        <input type="file" id="thumbnail" name="thumbnail" data-compress-image accept="image/jpeg,image/png,image/webp">
        @if($post->thumbnailUrl())
          <div style="margin-top: 0.5rem; display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
            <img src="{{ $post->thumbnailUrl() }}" alt="{{ $post->effectiveImageAlt() }}" class="thumb-sm" width="64" height="48">
            <label class="checkbox-row">
              <input type="checkbox" name="remove_thumbnail" value="1">
              <span>Hapus gambar sampul</span>
            </label>
          </div>
        @endif
      </div>

      <div class="field">
        <label for="image_alt">Keterangan Foto (Wajib diisi bila unggah foto)</label>
        <input type="text" id="image_alt" name="image_alt" value="{{ old('image_alt', $post->image_alt) }}" placeholder="Jelaskan apa yang terlihat pada foto...">
      </div>

      <div class="field">
        <label for="meta_title">Meta Title SEO (&le; 60 karakter)</label>
        <input type="text" id="meta_title" name="meta_title" maxlength="70" data-char-count="60" value="{{ old('meta_title', $post->meta_title) }}">
      </div>

      <div class="field">
        <label for="meta_description">Meta Description SEO (&le; 155 karakter)</label>
        <input type="text" id="meta_description" name="meta_description" maxlength="170" data-char-count="155" value="{{ old('meta_description', $post->meta_description) }}">
      </div>
    </div>

    <div class="field">
      <label for="wa_share_text">Teks Pengantar saat Dibagikan ke WhatsApp</label>
      <input type="text" id="wa_share_text" name="wa_share_text" maxlength="280" value="{{ old('wa_share_text', $post->wa_share_text) }}" placeholder="Teks singkat untuk pengantar tautan saat dibagikan ke grup WA RT/Poktan">
    </div>

    <div style="padding: 0.85rem 1rem; background: var(--bg-page); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); margin-bottom: 1rem; font-size: 0.875rem;">
      <strong>Catatan Pengisian:</strong> Pastikan tulisan tidak mengandung SARA, tidak mencantumkan NIK atau nomor KK warga, dan menyertakan sumber bila mengutip data statistik.
    </div>

    <label class="checkbox-row">
      <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published ?? true))>
      <span>Terbitkan langsung di halaman publik Kabar Desa</span>
    </label>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Terbitkan Informasi' }}</button>
      <a href="{{ route('admin.posts.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
@endsection
