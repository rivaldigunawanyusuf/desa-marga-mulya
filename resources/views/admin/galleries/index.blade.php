@extends('layouts.admin')

@section('title', 'Galeri Foto & Video')
@section('page_title', 'Kelola Galeri Dokumentasi Desa')
@section('page_subtitle', 'Unggah dokumentasi foto dan video kegiatan desa, pertanian, infrastruktur, serta usaha warga.')

@section('header_actions')
  <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">Unggah Media Baru</a>
@endsection

@section('content')
  <section class="card">
    <search>
      <form action="{{ route('admin.galleries.index') }}" method="GET" class="filter-bar">
        <div class="field">
          <label for="kategori">Kategori Dokumentasi</label>
          <select id="kategori" name="kategori">
            <option value="">Semua Kategori</option>
            @foreach($categories as $key => $label)
              <option value="{{ $key }}" @selected($activeCategory === $key)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="jenis">Jenis Media</label>
          <select id="jenis" name="jenis">
            <option value="">Foto &amp; Video</option>
            <option value="photo" @selected($activeMediaType === 'photo')>Foto</option>
            <option value="video" @selected($activeMediaType === 'video')>Video</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter Galeri</button>
        @if($activeCategory || $activeMediaType)
          <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline">Reset</a>
        @endif
      </form>
    </search>

    @if($galleries->isEmpty())
      <div class="empty-state">
        <p>Belum ada foto atau video yang sesuai dengan filter galeri.</p>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">Unggah Foto atau Video</a>
      </div>
    @else
      <div tabindex="0" role="region" aria-label="Daftar Galeri Desa" class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Pratinjau</th>
              <th>Judul Dokumentasi</th>
              <th>Jenis</th>
              <th>Kategori</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($galleries as $item)
              <tr>
                <td data-label="Pratinjau">
                  @if($item->media_type === 'video')
                    <span class="status-badge status-pending">Video MP4</span>
                  @else
                    <img src="{{ $item->mediaUrl() }}" alt="{{ $item->title }}" class="thumb-sm" width="64" height="48">
                  @endif
                </td>
                <th>
                  {{ $item->title }}
                  @if($item->is_featured)
                    <br><small style="color: var(--green-primary);">Tampil di Beranda</small>
                  @endif
                </th>
                <td data-label="Jenis">{{ $item->media_type === 'video' ? 'Video' : 'Foto' }}</td>
                <td data-label="Kategori">{{ $item->categoryLabel() }}</td>
                <td data-label="Tindakan">
                  <div class="row-actions">
                    <a href="{{ route('admin.galleries.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form action="{{ route('admin.galleries.destroy', $item) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        data-delete-form
                        data-delete-label="{{ $item->title }}"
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

      {{ $galleries->links('vendor.pagination.desa') }}
    @endif
  </section>
@endsection
