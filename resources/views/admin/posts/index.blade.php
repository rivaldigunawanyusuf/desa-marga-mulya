@extends('layouts.admin')

@section('title', 'Informasi & Berita Desa')
@section('page_title', 'Kelola Informasi, Pengumuman & Layanan')
@section('page_subtitle', 'Publikasikan berita desa, jadwal bantuan sosial PKH, dan panduan pengurusan surat agar mudah diakses warga.')

@section('header_actions')
  <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">Tulis Informasi Baru</a>
@endsection

@section('content')
  <section class="card">
    <search>
      <form action="{{ route('admin.posts.index') }}" method="GET" class="filter-bar">
        <div class="field">
          <label for="cari">Cari Judul atau Ringkasan</label>
          <input type="search" id="cari" name="cari" value="{{ $search }}" placeholder="Ketik kata kunci...">
        </div>
        <div class="field">
          <label for="kategori">Filter Kategori</label>
          <select id="kategori" name="kategori">
            <option value="">Semua Kategori</option>
            @foreach($categories as $key => $label)
              <option value="{{ $key }}" @selected($activeCategory === $key)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Terapkan Filter</button>
        @if($search !== '' || $activeCategory)
          <a href="{{ route('admin.posts.index') }}" class="btn btn-outline">Reset</a>
        @endif
      </form>
    </search>

    @if($posts->isEmpty())
      <div class="empty-state">
        <p>Tidak ada artikel informasi yang sesuai filter saat ini.</p>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">Tulis Informasi Baru</a>
      </div>
    @else
      <div tabindex="0" role="region" aria-label="Daftar Artikel Informasi Desa" class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Judul</th>
              <th>Kategori</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($posts as $post)
              <tr>
                <th>{{ $post->title }}</th>
                <td data-label="Kategori">{{ $post->categoryLabel() }}</td>
                <td data-label="Tanggal">{{ $post->formattedDate() }}</td>
                <td data-label="Status">
                  <span class="status-badge {{ $post->is_published ? 'status-available' : 'status-pending' }}">
                    {{ $post->is_published ? 'Terbit' : 'Draf' }}
                  </span>
                </td>
                <td data-label="Tindakan">
                  <div class="row-actions">
                    <a href="{{ route('kabar.show', $post->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">Lihat</a>
                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        data-delete-form
                        data-delete-label="{{ $post->title }}"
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

      {{ $posts->links('vendor.pagination.desa') }}
    @endif
  </section>
@endsection
