@extends('layouts.admin')

@php $isEdit = $price->exists; @endphp
@section('title', $isEdit ? 'Edit Harga Komoditas' : 'Tambah Harga Komoditas')
@section('page_title', $isEdit ? 'Edit Acuan Harga &amp; Kadar Air' : 'Tambah Komoditas ke Papan Harga &amp; Kalkulator')
@section('page_subtitle', 'Tambahkan komoditas beserta standar kadar air serta dasar aturan (Bapanas/Inpres) agar otomatis muncul di Papan Harga dan Kalkulator BUMDes.')

@section('header_actions')
  <a href="{{ route('admin.commodity-prices.index') }}" class="btn btn-outline">Kembali ke Daftar</a>
@endsection

@section('content')
  <form
    action="{{ $isEdit ? route('admin.commodity-prices.update', $price) : route('admin.commodity-prices.store') }}"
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
        <label for="commodity_name">Nama Komoditas</label>
        <input type="text" id="commodity_name" name="commodity_name" value="{{ old('commodity_name', $price->commodity_name) }}" required>
      </div>

      <div class="field">
        <label for="unit">Satuan (kg)</label>
        <input type="text" id="unit" name="unit" value="{{ old('unit', $price->unit ?? 'kg') }}" required>
      </div>

      <div class="field">
        <label for="dry_price_per_kg">HPP / Harga Kering Standar (Rp/kg)</label>
        <input type="number" id="dry_price_per_kg" name="dry_price_per_kg" value="{{ old('dry_price_per_kg', $price->dry_price_per_kg) }}" min="0" required>
      </div>

      <div class="field">
        <label for="dry_standard_moisture">Standar Kadar Air Kering (%)</label>
        <input type="number" step="0.5" id="dry_standard_moisture" name="dry_standard_moisture" value="{{ old('dry_standard_moisture', $price->dry_standard_moisture ?? 14.0) }}" required>
      </div>

      <div class="field">
        <label for="dry_buyer_label">Keterangan Pembeli Standar Kering</label>
        <input type="text" id="dry_buyer_label" name="dry_buyer_label" value="{{ old('dry_buyer_label', $price->dry_buyer_label) }}" placeholder="Misal: Gudang Perum Bulog (KA 14%)" required>
      </div>

      <div class="field">
        <label for="default_initial_moisture">Kadar Air Awal Bawaan di Kalkulator (%)</label>
        <input type="number" step="0.5" id="default_initial_moisture" name="default_initial_moisture" value="{{ old('default_initial_moisture', $price->default_initial_moisture ?? 20.0) }}" required>
      </div>

      <div class="field">
        <label for="wet_price_per_kg">Harga Basah Tingkat Petani (Rp/kg, Opsional)</label>
        <input type="number" id="wet_price_per_kg" name="wet_price_per_kg" value="{{ old('wet_price_per_kg', $price->wet_price_per_kg) }}" min="0">
      </div>

      <div class="field">
        <label for="wet_moisture_range">Rentang KA Basah (Opsional)</label>
        <input type="text" id="wet_moisture_range" name="wet_moisture_range" value="{{ old('wet_moisture_range', $price->wet_moisture_range) }}" placeholder="Misal: KA 18 s.d. 20% tingkat petani">
      </div>

      <div class="field">
        <label for="secondary_price_per_kg">Harga Acuan Pembanding / Peternak (Rp/kg, Opsional)</label>
        <input type="number" id="secondary_price_per_kg" name="secondary_price_per_kg" value="{{ old('secondary_price_per_kg', $price->secondary_price_per_kg) }}" min="0">
      </div>

      <div class="field">
        <label for="secondary_label">Label Acuan Pembanding (Opsional)</label>
        <input type="text" id="secondary_label" name="secondary_label" value="{{ old('secondary_label', $price->secondary_label) }}" placeholder="Misal: Acuan peternak (KA 15%)">
      </div>

      <div class="field">
        <label for="source_authority">Sumber Kebijakan / Regulasi</label>
        <input type="text" id="source_authority" name="source_authority" value="{{ old('source_authority', $price->source_authority) }}" placeholder="Misal: SE Kepala Bapanas No. 457/2026" required>
      </div>

      <div class="field">
        <label for="effective_date">Tanggal Berlaku (Opsional)</label>
        <input type="date" id="effective_date" name="effective_date" value="{{ old('effective_date', optional($price->effective_date)->format('Y-m-d')) }}">
      </div>

      <div class="field">
        <label for="sort_order">Urutan Tampil</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $price->sort_order ?? 0) }}" min="0">
      </div>
    </div>

    <label class="checkbox-row">
      <input type="checkbox" name="is_calculator_enabled" value="1" @checked(old('is_calculator_enabled', $price->is_calculator_enabled ?? true))>
      <span>Sertakan dalam pilihan komoditas Kalkulator Jual Basah vs Kering (/bumdes)</span>
    </label>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan Harga' : 'Tambah Komoditas Acuan' }}</button>
      <a href="{{ route('admin.commodity-prices.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
@endsection
