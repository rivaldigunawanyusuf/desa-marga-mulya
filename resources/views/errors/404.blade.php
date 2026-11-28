@extends('layouts.public')

@section('title', 'Halaman Tidak Ditemukan | ' . ($villageProfile->village_name ?? 'Desa Marga Mulya'))
@section('meta_description', 'Tautan yang Anda buka tidak tersedia di Portal Desa Marga Mulya. Cari kabar, panduan surat, jadwal jemur, atau komoditas BUMDes melalui kotak pencarian.')
@section('robots', 'noindex, follow')
@section('suppress_canonical', '1')

@section('content')
  <section class="section-block">
    <div class="container">
      <div class="empty-state" style="max-width: 680px; margin-inline: auto;">
        <h1 style="margin-top: 0;">Halaman Tidak Ditemukan (404)</h1>
        <p>Halaman yang Anda buka tidak ditemukan atau alamatnya sudah berubah. Gunakan kotak pencarian di bawah untuk mencari info desa.</p>

        <search style="margin-bottom: 1.25rem; text-align: left;">
          <form action="{{ route('kabar.index') }}" method="GET" class="filter-form">
            <div class="field">
              <label for="not-found-search">Cari Kabar, Panduan Surat, atau Edukasi Tani</label>
              <input
                type="search"
                id="not-found-search"
                name="cari"
                placeholder="Misal: surat SKU, PKH, jagung, BMKG..."
              >
            </div>
            <button type="submit" class="btn btn-primary">Cari Info</button>
          </form>
        </search>

        <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 0.75rem;">
          <a href="{{ route('beranda') }}" class="btn btn-outline">Kembali ke Beranda</a>
          <a href="{{ route('kabar.index') }}" class="btn btn-outline">Buka Kabar &amp; Agenda Desa</a>
          <a href="{{ route('pertanian.index') }}" class="btn btn-outline">Jadwal Jemur &amp; Pertanian</a>
        </div>
      </div>
    </div>
  </section>
@endsection
