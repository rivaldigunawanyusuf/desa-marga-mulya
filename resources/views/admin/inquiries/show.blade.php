@extends('layouts.admin')

@section('title', 'Detail Permintaan Pembelian')
@section('page_title', 'Tindak Lanjut Permintaan Pembelian')
@section('page_subtitle', 'Hubungi calon pembeli via WhatsApp lalu perbarui status dan catatan internal BUMDes.')

@section('header_actions')
  <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline">Kembali ke Daftar</a>
@endsection

@section('content')
  <div class="dashboard-split">
    <section class="card">
      <div class="card-header">
        <h2 style="margin: 0;">Rincian Permintaan Pembeli</h2>
        <span class="status-badge status-{{ $inquiry->statusTone() }}">{{ $inquiry->statusLabel() }}</span>
      </div>

      <dl style="display: grid; grid-template-columns: 160px 1fr; gap: 0.65rem 1rem; margin: 0;">
        <dt style="font-weight: 700;">Komoditas</dt>
        <dd style="margin: 0;">{{ $inquiry->commodity_name }}</dd>

        <dt style="font-weight: 700;">Jumlah Kebutuhan</dt>
        <dd style="margin: 0;">{{ number_format($inquiry->quantity, 0, ',', '.') }} {{ $inquiry->unit }}</dd>

        <dt style="font-weight: 700;">Target Kadar Air</dt>
        <dd style="margin: 0;">{{ $inquiry->target_moisture ? $inquiry->target_moisture . '%' : 'Tidak disyaratkan' }}</dd>

        <dt style="font-weight: 700;">Waktu Dibutuhkan</dt>
        <dd style="margin: 0;">{{ $inquiry->needed_date ?: 'Fleksibel' }}</dd>

        <dt style="font-weight: 700;">Lokasi Pengiriman</dt>
        <dd style="margin: 0;">{{ $inquiry->delivery_location }}</dd>

        <dt style="font-weight: 700;">Nama Pembeli</dt>
        <dd style="margin: 0;">{{ $inquiry->buyer_name }} {{ $inquiry->buyer_institution ? '(' . $inquiry->buyer_institution . ')' : '' }}</dd>

        <dt style="font-weight: 700;">WhatsApp Pembeli</dt>
        <dd style="margin: 0;">{{ $inquiry->buyer_whatsapp }}</dd>

        <dt style="font-weight: 700;">Catatan Pembeli</dt>
        <dd style="margin: 0; white-space: pre-line;">{{ $inquiry->notes ?: '-' }}</dd>
      </dl>

      <div style="margin-top: 1.5rem; display: flex; flex-wrap: wrap; gap: 0.75rem;">
        <a
          href="{{ $inquiry->replyWhatsappUrl() }}"
          target="_blank"
          rel="noopener noreferrer"
          class="btn btn-primary"
        >
          Balas via WhatsApp Pembeli
        </a>
      </div>
    </section>

    <section class="card">
      <h2 style="margin-top: 0;">Perbarui Status Penanganan BUMDes</h2>
      <form action="{{ route('admin.inquiries.update-status', $inquiry) }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="field">
          <label for="status">Status Permintaan</label>
          <select id="status" name="status" required>
            @foreach($statuses as $key => $label)
              <option value="{{ $key }}" @selected(old('status', $inquiry->status) === $key)>{{ $label }}</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="admin_notes">Catatan Pengurus BUMDes (Khusus Pengelola)</label>
          <textarea id="admin_notes" name="admin_notes" rows="4" placeholder="Catat hasil konfirmasi stok, harga kesepakatan, atau tanggal kirim...">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Status Tindak Lanjut</button>
      </form>
    </section>
  </div>
@endsection
