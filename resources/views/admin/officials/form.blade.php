@extends('layouts.admin')

@php $isEdit = $official->exists; @endphp
@section('title', $isEdit ? 'Edit Perangkat Desa' : 'Tambah Perangkat Desa')
@section('page_title', $isEdit ? 'Edit Perangkat atau Pengurus' : 'Tambah Perangkat atau Pengurus')
@section('page_subtitle', 'Lengkapi nama, jabatan, bidang kerja, dan urutan tampilan di halaman Profil Desa.')

@section('header_actions')
  <a href="{{ route('admin.officials.index') }}" class="btn btn-outline">Kembali ke Daftar</a>
@endsection

@section('content')
  <form
    action="{{ $isEdit ? route('admin.officials.update', $official) : route('admin.officials.store') }}"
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
        <label for="name">Nama Lengkap / Nama Kelompok</label>
        <input type="text" id="name" name="name" value="{{ old('name', $official->name) }}" required>
      </div>

      <div class="field">
        <label for="position">Jabatan atau Peran</label>
        <input type="text" id="position" name="position" value="{{ old('position', $official->position) }}" required>
      </div>

      <div class="field">
        <label for="department">Bidang / Kelembagaan</label>
        <select id="department" name="department" required>
          @foreach($departments as $dept)
            <option value="{{ $dept }}" @selected(old('department', $official->department) === $dept)>{{ $dept }}</option>
          @endforeach
        </select>
      </div>

      <div class="field">
        <label for="sort_order">Urutan Tampil</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $official->sort_order ?? 1) }}" min="0" required>
      </div>
    </div>

    <div class="field">
      <label for="photo">Foto Resmi (Opsional, JPG/PNG/WebP maks. 4 MB)</label>
      <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
      @if($official->photoUrl())
        <div style="margin-top: 0.5rem; display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
          <img src="{{ $official->photoUrl() }}" alt="Foto {{ $official->name }}" class="thumb-sm" width="64" height="48">
          <label class="checkbox-row">
            <input type="checkbox" name="remove_photo" value="1">
            <span>Hapus foto dan gunakan lencana inisial</span>
          </label>
        </div>
      @endif
    </div>

    <label class="checkbox-row">
      <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $official->is_active ?? true))>
      <span>Tampilkan di halaman publik Profil Desa</span>
    </label>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data Perangkat' }}</button>
      <a href="{{ route('admin.officials.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
@endsection
