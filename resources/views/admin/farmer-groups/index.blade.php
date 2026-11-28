@extends('layouts.admin')

@section('title', 'Kelompok Tani & Lembaga Pangan')
@section('page_title', 'Kelompok Tani &amp; Unit Pangan Desa')
@section('page_subtitle', 'Kelola profil Kelompok Tani Melati, Jamblang, Gapoktan, dan Unit Pangan BUMDes beserta izin publikasi kontak pengurus.')

@section('header_actions')
  <a href="{{ route('admin.farmer-groups.create') }}" class="btn btn-primary">Tambah Kelompok Tani</a>
@endsection

@section('content')
  <section class="card">
    @if($groups->isEmpty())
      <div class="empty-state">
        <p>Belum ada kelompok tani yang tercatat.</p>
        <a href="{{ route('admin.farmer-groups.create') }}" class="btn btn-primary">Tambah Data Pertama</a>
      </div>
    @else
      <div tabindex="0" role="region" aria-label="Daftar Kelompok Tani" class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Nama Lembaga / Poktan</th>
              <th>Jenis</th>
              <th>Komoditas</th>
              <th>Luas Tercatat</th>
              <th>Verifikasi &amp; Privasi</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($groups as $group)
              <tr>
                <th>
                  {{ $group->name }}
                  <div style="font-size: 0.84rem; color: var(--ink-muted); font-weight: 400;">{{ $group->kampung_area }}</div>
                </th>
                <td data-label="Jenis">{{ $group->typeLabel() }}</td>
                <td data-label="Komoditas">{{ $group->commodities }}</td>
                <td data-label="Luas">{{ $group->land_area_ha ? number_format($group->land_area_ha, 2, ',', '.') . ' ha' : 'Tidak tercatat' }}</td>
                <td data-label="Status">
                  <span class="status-badge {{ $group->verification_status === 'terverifikasi' ? 'status-available' : 'status-pending' }}">
                    {{ $group->verificationLabel() }}
                  </span>
                  <div style="font-size: 0.8rem; color: var(--ink-muted); margin-top: 0.25rem;">
                    Kontak publik: {{ $group->is_contact_public ? 'Ya (Diizinkan)' : 'Disembunyikan' }}
                  </div>
                </td>
                <td data-label="Tindakan">
                  <div class="table-actions">
                    <a href="{{ route('admin.farmer-groups.edit', $group) }}" class="btn btn-outline btn-sm">Edit</a>
                    <form action="{{ route('admin.farmer-groups.destroy', $group) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        data-delete-form
                        data-delete-label="{{ $group->name }}"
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
