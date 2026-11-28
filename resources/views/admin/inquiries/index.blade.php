@extends('layouts.admin')

@section('title', 'Permintaan Pembelian BUMDes')
@section('page_title', 'Kotak Masuk Permintaan Pembelian BUMDes')
@section('page_subtitle', 'Daftar calon pembeli yang mengirim kebutuhan hasil tani melalui halaman BUMDes. Hubungi langsung lewat tombol Balas via WhatsApp.')

@section('content')
  <div class="filter-bar" style="margin-bottom: 1rem;">
    <a href="{{ route('admin.inquiries.index') }}" class="btn {{ !$activeStatus ? 'btn-primary' : 'btn-outline' }} btn-sm">Semua Status</a>
    @foreach($statuses as $key => $label)
      <a href="{{ route('admin.inquiries.index', ['status' => $key]) }}" class="btn {{ $activeStatus === $key ? 'btn-primary' : 'btn-outline' }} btn-sm">{{ $label }}</a>
    @endforeach
  </div>

  <section class="card">
    @if($inquiries->isEmpty())
      <div class="empty-state">
        <p>Belum ada permintaan pembelian pada kategori status ini.</p>
      </div>
    @else
      <div tabindex="0" role="region" aria-label="Daftar Permintaan Pembelian" class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Pembeli</th>
              <th>Komoditas &amp; Volume</th>
              <th>Tujuan</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($inquiries as $inq)
              <tr>
                <th>
                  {{ $inq->buyer_name }}
                  @if($inq->buyer_institution)
                    <div style="font-size: 0.82rem; color: var(--ink-muted); font-weight: 400;">{{ $inq->buyer_institution }}</div>
                  @endif
                </th>
                <td data-label="Komoditas">
                  {{ $inq->commodity_name }} &middot; <strong>{{ number_format($inq->quantity, 0, ',', '.') }} {{ $inq->unit }}</strong>
                  @if($inq->target_moisture)
                    <div style="font-size: 0.82rem; color: var(--ink-muted);">Target KA {{ $inq->target_moisture }}%</div>
                  @endif
                </td>
                <td data-label="Tujuan">{{ $inq->delivery_location }}</td>
                <td data-label="Status">
                  <span class="status-badge status-{{ $inq->statusTone() }}">{{ $inq->statusLabel() }}</span>
                </td>
                <td data-label="Tanggal">{{ $inq->formattedDate() }}</td>
                <td data-label="Tindakan">
                  <div class="table-actions">
                    <a href="{{ route('admin.inquiries.show', $inq) }}" class="btn btn-primary btn-sm">Detail &amp; Balas</a>
                    <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        data-delete-form
                        data-delete-label="permintaan dari {{ $inq->buyer_name }}"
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

      {{ $inquiries->links('vendor.pagination.desa') }}
    @endif
  </section>
@endsection
