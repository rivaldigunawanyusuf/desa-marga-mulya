@extends('layouts.admin')

@section('title', 'Harga Acuan HPP & Kalkulator')
@section('page_title', 'Papan Harga Acuan HPP &amp; Komoditas Kalkulator')
@section('page_subtitle', 'Harga di tabel ini langsung mengisi Papan Harga Acuan (/pertanian) dan pilihan komoditas di Kalkulator BUMDes (/bumdes).')

@section('header_actions')
  <a href="{{ route('admin.commodity-prices.create') }}" class="btn btn-primary">Tambah Komoditas Acuan</a>
@endsection

@section('content')
  <section class="card">
    @if($prices->isEmpty())
      <div class="empty-state">
        <p>Belum ada data harga acuan komoditas.</p>
      </div>
    @else
      <div tabindex="0" role="region" aria-label="Daftar Harga Acuan Komoditas" class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Komoditas</th>
              <th>HPP Kering Standar</th>
              <th>Harga Tingkat Petani</th>
              <th>Sumber Kebijakan</th>
              <th>Kalkulator</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($prices as $price)
              <tr>
                <th>{{ $price->commodity_name }}</th>
                <td data-label="Kering">
                  Rp{{ number_format($price->dry_price_per_kg, 0, ',', '.') }} / {{ $price->unit }}
                  <div style="font-size: 0.82rem; color: var(--ink-muted);">KA {{ $price->dry_standard_moisture }}%</div>
                </td>
                <td data-label="Basah">
                  {{ $price->wet_price_per_kg ? 'Rp' . number_format($price->wet_price_per_kg, 0, ',', '.') . ' / ' . $price->unit : '-' }}
                </td>
                <td data-label="Sumber">{{ $price->source_authority }}</td>
                <td data-label="Kalkulator">
                  <span class="status-badge {{ $price->is_calculator_enabled ? 'status-available' : 'status-pending' }}">
                    {{ $price->is_calculator_enabled ? 'Aktif' : 'Nonaktif' }}
                  </span>
                </td>
                <td data-label="Tindakan">
                  <div class="table-actions">
                    <a href="{{ route('admin.commodity-prices.edit', $price) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form action="{{ route('admin.commodity-prices.destroy', $price) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        data-delete-form
                        data-delete-label="{{ $price->commodity_name }}"
                      >
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>
@endsection
