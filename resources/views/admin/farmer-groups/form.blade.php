@extends('layouts.admin')

@php $isEdit = $group->exists; @endphp
@section('title', $isEdit ? 'Edit Kelompok Tani' : 'Tambah Kelompok Tani')
@section('page_title', $isEdit ? 'Edit Data Kelompok Tani' : 'Tambah Data Kelompok Tani Baru')
@section('page_subtitle', 'Nama ketua dan nomor WhatsApp tidak akan ditampilkan ke publik sebelum kotak izin publikasi dicentang.')

@section('header_actions')
  <a href="{{ route('admin.farmer-groups.index') }}" class="btn btn-outline">Kembali ke Daftar</a>
@endsection

@section('content')
  <form
    action="{{ $isEdit ? route('admin.farmer-groups.update', $group) : route('admin.farmer-groups.store') }}"
    method="POST"
    class="card"
    data-prevent-double-submit
  >
    @csrf
    @if($isEdit)
      @method('PUT')
    @endif

    <div class="form-grid two-col">
      <div class="field">
        <label for="name">Nama Kelompok Tani / Lembaga</label>
        <input type="text" id="name" name="name" value="{{ old('name', $group->name) }}" required>
      </div>

      <div class="field">
        <label for="institution_type">Jenis Kelembagaan</label>
        <select id="institution_type" name="institution_type" required>
          @foreach($types as $key => $label)
            <option value="{{ $key }}" @selected(old('institution_type', $group->institution_type) === $key)>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="field">
        <label for="kampung_area">Lokasi / Wilayah Garapan</label>
        <input type="text" id="kampung_area" name="kampung_area" value="{{ old('kampung_area', $group->kampung_area) }}" required>
      </div>

      <div class="field">
        <label for="commodities">Komoditas Utama</label>
        <input type="text" id="commodities" name="commodities" value="{{ old('commodities', $group->commodities) }}" required>
      </div>

      <div class="field">
        <label for="land_area_ha">Luas Lahan Tercatat (ha, Opsional)</label>
        <input type="number" step="0.01" id="land_area_ha" name="land_area_ha" value="{{ old('land_area_ha', $group->land_area_ha) }}">
      </div>

      <div class="field">
        <label for="verification_status">Status Verifikasi Data</label>
        <select id="verification_status" name="verification_status" required>
          @foreach($verifications as $key => $label)
            <option value="{{ $key }}" @selected(old('verification_status', $group->verification_status) === $key)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="field">
      <label for="area_source_note">Keterangan Sumber Data Luasan</label>
      <input type="text" id="area_source_note" name="area_source_note" value="{{ old('area_source_note', $group->area_source_note) }}" required>
    </div>

    <div class="field">
      <label for="planting_calendar">Kalender Tanam &amp; Catatan Musim</label>
      <textarea id="planting_calendar" name="planting_calendar" rows="3">{{ old('planting_calendar', $group->planting_calendar) }}</textarea>
    </div>

    <div class="form-grid two-col">
      <div class="field">
        <label for="leader_name">Nama Ketua / Narahubung (Opsional)</label>
        <input type="text" id="leader_name" name="leader_name" value="{{ old('leader_name', $group->leader_name) }}">
      </div>

      <div class="field">
        <label for="whatsapp_number">Nomor WhatsApp Ketua (Opsional, 628...)</label>
        <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $group->whatsapp_number) }}">
      </div>

      <div class="field">
        <label for="estimated_harvest_tons">Perkiraan Panen (Ton, Opsional)</label>
        <input type="number" step="0.01" id="estimated_harvest_tons" name="estimated_harvest_tons" value="{{ old('estimated_harvest_tons', $group->estimated_harvest_tons) }}">
      </div>

      <div class="field">
        <label for="current_stock_tons">Stok Tersedia Saat Ini (Ton, Opsional)</label>
        <input type="number" step="0.01" id="current_stock_tons" name="current_stock_tons" value="{{ old('current_stock_tons', $group->current_stock_tons) }}">
      </div>

      <div class="field">
        <label for="sort_order">Urutan Tampil</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $group->sort_order ?? 0) }}" min="0">
      </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
      <label class="checkbox-row">
        <input type="checkbox" name="is_contact_public" value="1" @checked(old('is_contact_public', $group->is_contact_public))>
        <span>Pengurus menyetujui nama ketua &amp; nomor WhatsApp ditampilkan di halaman Pertanian (UU PDP)</span>
      </label>

      <label class="checkbox-row">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $group->is_active ?? true))>
        <span>Aktifkan pada direktori publik Pertanian Desa</span>
      </label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kelompok Tani' }}</button>
      <a href="{{ route('admin.farmer-groups.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
@endsection
