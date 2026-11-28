@extends('layouts.admin')

@php $isEdit = $product->exists; @endphp
@section('title', $isEdit ? 'Edit Produk / Potensi' : 'Tambah Produk / Potensi')
@section('page_title', $isEdit ? 'Edit Komoditas BUMDes atau Potensi' : 'Tambah Komoditas BUMDes atau Potensi')
@section('page_subtitle', 'Tentukan halaman tampil produk (BUMDes di /bumdes atau UMKM & Pesisir di /potensi) serta isi keterangan harga secara jelas.')

@section('header_actions')
  <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Kembali ke Daftar</a>
@endsection

@section('content')
  <form
    action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="card"
    data-prevent-double-submit
  >
    @csrf
    @if($isEdit)
      @method('PUT')
    @endif

    <div class="form-grid two-col">
      <div class="field">
        <label for="name">Nama Produk / Komoditas</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
      </div>

      <div class="field">
        <label for="sector">Sektor Penempatan Halaman Publik</label>
        <select id="sector" name="sector" required>
          @foreach($sectors as $key => $label)
            <option value="{{ $key }}" @selected(old('sector', $product->sector) === $key)>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="field">
        <label for="category">Kategori Usaha</label>
        <select id="category" name="category" required>
          @foreach($categories as $key => $label)
            <option value="{{ $key }}" @selected(old('category', $product->category) === $key)>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="field">
        <label for="status">Status Ketersediaan</label>
        <select id="status" name="status" required>
          @foreach($statuses as $key => $label)
            <option value="{{ $key }}" @selected(old('status', $product->status) === $key)>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="field">
        <label for="unit">Satuan Jual (kg, butir, buah, paket)</label>
        <input type="text" id="unit" name="unit" value="{{ old('unit', $product->unit ?? 'kg') }}" required>
      </div>

      <div class="field">
        <label for="price_info">Teks Keterangan Harga (Jelaskan bila historis/ilustrasi)</label>
        <input type="text" id="price_info" name="price_info" value="{{ old('price_info', $product->price_info) }}" required>
      </div>

      <div class="field">
        <label for="estimated_price">Angka Harga dalam Rupiah (Opsional)</label>
        <input type="number" id="estimated_price" name="estimated_price" value="{{ old('estimated_price', $product->estimated_price) }}" min="0">
      </div>

      <div class="field">
        <label for="verification_label">Label Status Verifikasi</label>
        <input type="text" id="verification_label" name="verification_label" value="{{ old('verification_label', $product->verification_label) }}" placeholder="Misal: Terverifikasi Berita / Perlu Verifikasi Lapangan">
      </div>

      <div class="field">
        <label for="seller_name">Nama Pengelola / Unit Usaha</label>
        <input type="text" id="seller_name" name="seller_name" value="{{ old('seller_name', $product->seller_name) }}" required>
      </div>

      <div class="field">
        <label for="whatsapp_number">Nomor WhatsApp Pengelola (Format 628..., Opsional)</label>
        <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $product->whatsapp_number) }}" placeholder="Kosongkan bila tombol WA belum aktif">
      </div>
    </div>

    <div class="field">
      <label for="harvest_info">Catatan Lahan / Lokasi / Riwayat Panen (Opsional)</label>
      <input type="text" id="harvest_info" name="harvest_info" value="{{ old('harvest_info', $product->harvest_info) }}">
    </div>

    <div class="field">
      <label for="description">Deskripsi Komoditas</label>
      <textarea id="description" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="form-grid two-col">
      <div class="field">
        <label for="image">Foto Produk / Lahan (Otomatis dikompresi)</label>
        <input type="file" id="image" name="image" data-compress-image accept="image/jpeg,image/png,image/webp">
        @if($product->imageUrl())
          <div style="margin-top: 0.5rem; display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->effectiveImageAlt() }}" class="thumb-sm" width="64" height="48">
            <label class="checkbox-row">
              <input type="checkbox" name="remove_image" value="1">
              <span>Hapus foto produk</span>
            </label>
          </div>
        @endif
      </div>

      <div class="field">
        <label for="image_alt">Teks Alternatif Foto (Alt Text)</label>
        <input type="text" id="image_alt" name="image_alt" value="{{ old('image_alt', $product->image_alt) }}" placeholder="Deskripsi gambar untuk aksesibilitas dan SEO">
      </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
      <label class="checkbox-row">
        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))>
        <span>Tampilkan sebagai sorotan utama di Beranda</span>
      </label>

      <label class="checkbox-row">
        <input type="checkbox" name="is_current_offer" value="1" @checked(old('is_current_offer', $product->is_current_offer))>
        <span>Harga jual aktif berlaku saat ini (Centang hanya jika harga di atas benar-benar harga jual berlaku sekarang, bukan perkiraan historis)</span>
      </label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' }}</button>
      <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
@endsection
