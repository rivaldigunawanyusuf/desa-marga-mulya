@extends('layouts.admin')

@section('title', 'Perangkat & Lembaga Desa')
@section('page_title', 'Perangkat & Lembaga Desa')
@section('page_subtitle', 'Kelola daftar kepala desa, staf pelayanan, pengurus BUMDes, kelompok tani, dan lembaga desa yang tampil di halaman Profil.')

@section('header_actions')
  <a href="{{ route('admin.officials.create') }}" class="btn btn-primary">Tambah Perangkat / Pengurus</a>
@endsection

@section('content')
  <section class="card" aria-labelledby="officials-list-heading">
    <div class="card-header">
      <h2 id="officials-list-heading">Daftar Perangkat &amp; Pengurus ({{ $officials->count() }})</h2>
    </div>

    @if($officials->isEmpty())
      <div class="empty-state">
        <p>Belum ada data perangkat atau pengurus desa yang tersimpan.</p>
        <a href="{{ route('admin.officials.create') }}" class="btn btn-primary">Tambah Perangkat Pertama</a>
      </div>
    @else
      <div tabindex="0" role="region" aria-labelledby="officials-list-heading" class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Jabatan</th>
              <th>Bidang</th>
              <th>Urutan</th>
              <th>Status</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($officials as $official)
              <tr>
                <th>{{ $official->name }}</th>
                <td data-label="Jabatan">{{ $official->position }}</td>
                <td data-label="Bidang">{{ $official->department }}</td>
                <td data-label="Urutan">{{ $official->sort_order }}</td>
                <td data-label="Status">
                  <span class="status-badge {{ $official->is_active ? 'status-available' : 'status-pending' }}">
                    {{ $official->is_active ? 'Aktif' : 'Nonaktif' }}
                  </span>
                </td>
                <td data-label="Tindakan">
                  <div class="row-actions">
                    <a href="{{ route('admin.officials.edit', $official) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form action="{{ route('admin.officials.destroy', $official) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        data-delete-form
                        data-delete-label="{{ $official->name }}"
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
