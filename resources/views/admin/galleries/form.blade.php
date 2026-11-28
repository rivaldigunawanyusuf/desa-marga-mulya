@extends('layouts.admin')

@php $isEdit = $gallery->exists; @endphp
@section('title', $isEdit ? 'Edit Item Galeri' : 'Unggah Media Galeri')
@section('page_title', $isEdit ? 'Edit Item Galeri' : 'Unggah Foto atau Video Baru')
@section('page_subtitle', 'Teks alternatif wajib diisi untuk aksesibilitas dan indeks gambar Google.')

@section('header_actions')
  <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline">Kembali ke Galeri</a>
@endsection

@section('content')
  <form
    action="{{ $isEdit ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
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
      <label for="title">Judul Dokumentasi</label>
      <input type="text" id="title" name="title" value="{{ old('title', $gallery->title) }}" required>
    </div>

    <div class="field">
      <label for="alt_text">Teks Alternatif / Alt Text (Wajib untuk aksesibilitas)</label>
      <input type="text" id="alt_text" name="alt_text" value="{{ old('alt_text', $gallery->alt_text) }}" placeholder="Contoh: Gapura masuk Desa Marga Mulya di Kecamatan Mauk" required>
    </div>

    <div class="form-grid two-col">
      <div class="field">
        <label for="media_type">Jenis Media</label>
        <select id="media_type" name="media_type" required>
          <option value="photo" @selected(old('media_type', $gallery->media_type) === 'photo')>Foto</option>
          <option value="video" @selected(old('media_type', $gallery->media_type) === 'video')>Video</option>
        </select>
      </div>

      <div class="field">
        <label for="category">Kategori</label>
        <select id="category" name="category" required>
          @foreach($categories as $key => $label)
            <option value="{{ $key }}" @selected(old('category', $gallery->category) === $key)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="field">
      <label for="media_file">{{ $isEdit ? 'Ganti File Media (Opsional)' : 'Pilih File Foto atau Video' }}</label>
      <input type="file" id="media_file" name="media_file" data-compress-image accept="image/jpeg,image/png,image/webp" {{ $isEdit ? '' : 'required' }}>
      <span id="media-file-hint" class="field-hint">Foto otomatis dikompresi ringan sebelum unggah agar cepat di sinyal HP desa.</span>

      @if($isEdit && $gallery->file_path)
        <div style="margin-top: 0.75rem;">
          @if($gallery->media_type === 'video')
            <video src="{{ $gallery->mediaUrl() }}" controls width="320" height="180" style="max-width: 100%; border-radius: 8px;"></video>
          @else
            <img src="{{ $gallery->mediaUrl() }}" alt="{{ $gallery->effectiveAltText() }}" width="240" height="160" style="object-fit: cover; border-radius: 8px;">
          @endif
        </div>
      @endif
    </div>

    <div class="field">
      <label for="description">Keterangan Singkat (Opsional)</label>
      <textarea id="description" name="description" rows="3">{{ old('description', $gallery->description) }}</textarea>
    </div>

    <label class="checkbox-row">
      <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $gallery->is_featured))>
      <span>Tampilkan pada cuplikan galeri di Beranda</span>
    </label>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan ke Galeri' }}</button>
      <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
@endsection
