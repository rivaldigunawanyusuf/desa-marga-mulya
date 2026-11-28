@extends('layouts.admin')

@section('title', 'Pesan Warga')
@section('page_title', 'Kotak Masuk Pesan Warga')
@section('page_subtitle', 'Pertanyaan dan masukan yang dikirim warga dari halaman Kontak tersimpan di sini agar dapat dibalas oleh staf desa.')

@section('content')
  <section class="card">
    <search>
      <form action="{{ route('admin.messages.index') }}" method="GET" class="filter-bar">
        <div class="field">
          <label for="status">Filter Status Baca</label>
          <select id="status" name="status">
            <option value="">Semua Pesan ({{ $unreadCount }} belum dibaca)</option>
            <option value="belum_dibaca" @selected($activeStatus === 'belum_dibaca')>Belum Dibaca</option>
            <option value="sudah_dibaca" @selected($activeStatus === 'sudah_dibaca')>Sudah Dibaca</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Terapkan Filter</button>
        @if($activeStatus)
          <a href="{{ route('admin.messages.index') }}" class="btn btn-outline">Tampilkan Semua</a>
        @endif
      </form>
    </search>

    @if($messages->isEmpty())
      <div class="empty-state">
        <p>Belum ada pesan warga pada kategori filter ini.</p>
        <a href="{{ route('kontak.index') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline">Buka Halaman Kontak Publik</a>
      </div>
    @else
      <div tabindex="0" role="region" aria-label="Daftar Pesan Warga" class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Pengirim</th>
              <th>Kontak</th>
              <th>Subjek</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($messages as $msg)
              <tr>
                <th>{{ $msg->sender_name }}</th>
                <td data-label="Kontak">{{ $msg->sender_contact }}</td>
                <td data-label="Subjek">{{ $msg->subject }}</td>
                <td data-label="Status">
                  <span class="status-badge {{ $msg->is_read ? 'status-available' : 'status-empty' }}">
                    {{ $msg->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                  </span>
                </td>
                <td data-label="Tanggal">{{ $msg->formattedDate() }}</td>
                <td data-label="Tindakan">
                  <div class="row-actions">
                    <a href="{{ route('admin.messages.show', $msg) }}" class="btn btn-primary btn-sm">Baca</a>
                    <form action="{{ route('admin.messages.toggle-read', $msg) }}" method="POST">
                      @csrf
                      @method('PATCH')
                      <button type="submit" class="btn btn-outline btn-sm">
                        {{ $msg->is_read ? 'Tandai Belum Dibaca' : 'Tandai Dibaca' }}
                      </button>
                    </form>
                    <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        data-delete-form
                        data-delete-label="pesan dari {{ $msg->sender_name }}"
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

      {{ $messages->links('vendor.pagination.desa') }}
    @endif
  </section>
@endsection
