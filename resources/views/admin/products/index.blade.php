@extends('layouts.admin')

@section('title', 'Potensi & Produk BUMDes')
@section('page_title', 'Etalase Potensi & Produk BUMDes')
@section('page_subtitle', 'Kelola hasil pertanian, peternakan telur, serta produk UMKM warga beserta status panen dan kontak WhatsApp pengelola.')

@section('header_actions')
  <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Tambah Produk Baru</a>
@endsection

@section('content')
  <section class="card">
    <search>
      <form action="{{ route('admin.products.index') }}" method="GET" class="filter-bar">
        <div class="field">
          <label for="kategori">Kategori Usaha</label>
          <select id="kategori" name="kategori">
            <option value="">Semua Kategori</option>
            @foreach($categories as $key => $label)
              <option value="{{ $key }}" @selected($activeCategory === $key)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="status">Status Ketersediaan</label>
          <select id="status" name="status">
            <option value="">Semua Status</option>
            @foreach($statuses as $key => $label)
              <option value="{{ $key }}" @selected($activeStatus === $key)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter Produk</button>
        @if($activeCategory || $activeStatus)
          <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Reset</a>
        @endif
      </form>
    </search>

    @if($products->isEmpty())
      <div class="empty-state">
        <p>Belum ada data produk atau komoditas yang cocok dengan filter ini.</p>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Tambah Produk BUMDes</a>
      </div>
    @else
      <div tabindex="0" role="region" aria-label="Daftar Komoditas BUMDes" class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Komoditas / Produk</th>
              <th>Kategori</th>
              <th>Informasi Harga</th>
              <th>Status</th>
              <th>Pengelola</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($products as $product)
              <tr>
                <th>
                  {{ $product->name }}
                  @if($product->is_featured)
                    <br><small style="color: var(--green-primary);">Unggulan Beranda</small>
                  @endif
                </th>
                <td data-label="Kategori">{{ $product->categoryLabel() }}</td>
                <td data-label="Harga">{{ $product->price_info }}</td>
                <td data-label="Status">
                  <span class="status-badge status-{{ $product->statusTone() }}">{{ $product->statusLabel() }}</span>
                </td>
                <td data-label="Pengelola">{{ $product->seller_name }}</td>
                <td data-label="Tindakan">
                  <div class="row-actions">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        data-delete-form
                        data-delete-label="{{ $product->name }}"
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

      {{ $products->links('vendor.pagination.desa') }}
    @endif
  </section>
@endsection
