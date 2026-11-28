@extends('layouts.admin')

@section('title', 'Pertanyaan Chatbot Warga')
@section('page_title', 'Daftar Pertanyaan Chatbot Sahabat Mulya')
@section('page_subtitle', 'Pertanyaan warga yang belum terjawab di chatbot dapat dijadikan topik artikel baru oleh pengelola desa.')

@section('content')
  <div class="filter-bar" style="margin-bottom: 1rem;">
    <a href="{{ route('admin.questions.index') }}" class="btn {{ !$activeStatus ? 'btn-primary' : 'btn-outline' }} btn-sm">Semua</a>
    @foreach($statuses as $key => $label)
      <a href="{{ route('admin.questions.index', ['status' => $key]) }}" class="btn {{ $activeStatus === $key ? 'btn-primary' : 'btn-outline' }} btn-sm">{{ $label }}</a>
    @endforeach
  </div>

  <section class="card">
    @if($questions->isEmpty())
      <div class="empty-state">
        <p>Belum ada catatan pertanyaan warga dari widget Sahabat Mulya.</p>
      </div>
    @else
      <div tabindex="0" role="region" aria-label="Log Pertanyaan Warga Sahabat Mulya" class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Pertanyaan</th>
              <th>Status &amp; Rujukan</th>
              <th>Tanggal</th>
              <th>Ubah Status / Tindakan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($questions as $q)
              <tr>
                <th>
                  {{ $q->question }}
                  @if($q->refusal_reason)
                    <div style="font-size: 0.82rem; color: var(--status-err-fg); font-weight: 400; margin-top: 0.2rem;">Alasan: {{ $q->refusal_reason }}</div>
                  @endif
                </th>
                <td data-label="Status">
                  <span class="status-badge {{ $q->was_answered ? 'status-available' : ($q->status === 'dijadikan_konten' ? 'status-available' : 'status-pending') }}">
                    {{ $q->statusLabel() }}
                  </span>
                </td>
                <td data-label="Tanggal">{{ $q->formattedDate() }}</td>
                <td data-label="Tindakan">
                  <div class="table-actions">
                    <a href="{{ route('admin.posts.create', ['topik' => \Illuminate\Support\Str::limit($q->question, 80, '')]) }}" class="btn btn-primary btn-sm">Buat Kabar</a>
                    <form action="{{ route('admin.questions.update-status', $q) }}" method="POST">
                      @csrf
                      @method('PATCH')
                      <input type="hidden" name="status" value="dijadikan_konten">
                      <button type="submit" class="btn btn-outline btn-sm">Tandai Selesai</button>
                    </form>
                    <form action="{{ route('admin.questions.destroy', $q) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button type="button" class="btn btn-danger btn-sm" data-delete-form data-delete-label="catatan pertanyaan ini">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      {{ $questions->links('vendor.pagination.desa') }}
    @endif
  </section>
@endsection
