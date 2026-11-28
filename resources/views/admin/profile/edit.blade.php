@extends('layouts.admin')

@section('title', 'Profil Desa & Pengaturan AI')
@section('page_title', 'Profil Desa, Data Statistik &amp; Pengaturan AI')
@section('page_subtitle', 'Perubahan di halaman ini langsung memperbarui data profil publik, info kontak, dan status aktif chatbot Sahabat Mulya.')

@section('header_actions')
  <a href="{{ route('profil') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline">Lihat Halaman Profil</a>
@endsection

@section('content')
  <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="card" data-prevent-double-submit>
    @csrf
    @method('PUT')

    <h2 class="form-section-title">1. Identitas Desa &amp; Bagian Utama (Hero)</h2>
    <div class="form-grid two-col">
      <div class="field">
        <label for="village_name">Nama Desa</label>
        <input type="text" id="village_name" name="village_name" value="{{ old('village_name', $profile->village_name) }}" required>
      </div>
      <div class="field">
        <label for="subdistrict_name">Kecamatan</label>
        <input type="text" id="subdistrict_name" name="subdistrict_name" value="{{ old('subdistrict_name', $profile->subdistrict_name) }}" required>
      </div>
      <div class="field">
        <label for="regency_name">Kabupaten / Kota</label>
        <input type="text" id="regency_name" name="regency_name" value="{{ old('regency_name', $profile->regency_name) }}" required>
      </div>
      <div class="field">
        <label for="province_name">Provinsi</label>
        <input type="text" id="province_name" name="province_name" value="{{ old('province_name', $profile->province_name) }}" required>
      </div>
      <div class="field">
        <label for="adm4_code">Kode Wilayah Kemendagri / BMKG (ADM4)</label>
        <input type="text" id="adm4_code" name="adm4_code" value="{{ old('adm4_code', $profile->adm4_code) }}">
      </div>
      <div class="field">
        <label for="official_website_url">Alamat Situs Resmi Pemdes</label>
        <input type="url" id="official_website_url" name="official_website_url" value="{{ old('official_website_url', $profile->official_website_url) }}">
      </div>
    </div>

    <div class="field">
      <label for="tagline">Slogan Desa</label>
      <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $profile->tagline) }}" required>
    </div>

    <div class="field">
      <label for="hero_title">Judul Utama Beranda</label>
      <input type="text" id="hero_title" name="hero_title" value="{{ old('hero_title', $profile->hero_title) }}" required>
    </div>

    <div class="field">
      <label for="hero_subtitle">Keterangan Singkat di Beranda</label>
      <textarea id="hero_subtitle" name="hero_subtitle" rows="3" required>{{ old('hero_subtitle', $profile->hero_subtitle) }}</textarea>
    </div>

    <div class="form-grid two-col">
      <div class="field">
        <label for="hero_media_type">Tampilan Utama Beranda</label>
        <select id="hero_media_type" name="hero_media_type" required>
          <option value="photo" @selected(old('hero_media_type', $profile->hero_media_type) === 'photo')>Foto Utama</option>
          <option value="video" @selected(old('hero_media_type', $profile->hero_media_type) === 'video')>Video Utama</option>
        </select>
      </div>
      <div class="field">
        <label for="hero_media">Unggah Media Utama Baru (Opsional)</label>
        <input type="file" id="hero_media" name="hero_media" data-compress-image accept="image/jpeg,image/png,image/webp,video/mp4,video/webm">
        <span class="field-hint">Media aktif saat ini: {{ $profile->hero_media ?: 'Belum ada' }}</span>
      </div>
    </div>

    <div class="field">
      <label for="hero_video">Unggah Video Kunjungan Desa (Opsional)</label>
      <input type="file" id="hero_video" name="hero_video" accept="video/mp4,video/webm">
      <span class="field-hint">Video aktif: {{ $profile->hero_video ?: 'Belum ada' }}. Format MP4/WebM maksimal 15 MB.</span>
    </div>

    <h2 class="form-section-title">2. Sejarah, Visi, Misi &amp; Kondisi Wilayah</h2>
    <div class="field">
      <label for="history">Sejarah Singkat Desa</label>
      <textarea id="history" name="history" rows="5" required>{{ old('history', $profile->history) }}</textarea>
    </div>

    <div class="field">
      <label for="vision">Visi Desa</label>
      <textarea id="vision" name="vision" rows="3" required>{{ old('vision', $profile->vision) }}</textarea>
    </div>

    <div class="field">
      <label for="mission">Misi Desa (Satu poin per baris)</label>
      <textarea id="mission" name="mission" rows="5" required>{{ old('mission', $profile->mission) }}</textarea>
    </div>

    <div class="field">
      <label for="geographic_info">Gambaran Geografis &amp; Wilayah</label>
      <textarea id="geographic_info" name="geographic_info" rows="3" required>{{ old('geographic_info', $profile->geographic_info) }}</textarea>
    </div>

    <div class="form-grid two-col">
      <div class="field">
        <label for="kampung_list">Daftar Kampung / Dusun</label>
        <input type="text" id="kampung_list" name="kampung_list" value="{{ old('kampung_list', $profile->kampung_list) }}" required>
      </div>
      <div class="field">
        <label for="postal_code">Kode Pos Resmi</label>
        <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $profile->postal_code) }}">
      </div>
      <div class="field">
        <label for="latitude">Garis Lintang (Latitude BMKG)</label>
        <input type="number" step="0.0000001" id="latitude" name="latitude" value="{{ old('latitude', $profile->latitude) }}">
      </div>
      <div class="field">
        <label for="longitude">Garis Bujur (Longitude BMKG)</label>
        <input type="number" step="0.0000001" id="longitude" name="longitude" value="{{ old('longitude', $profile->longitude) }}">
      </div>
    </div>

    <h2 class="form-section-title">3. Data Statistik Desa (BPS, Monografi, IDM) &amp; BUMDes</h2>
    <div class="form-grid two-col">
      <div class="field">
        <label for="area_size">Luas Wilayah Utama (BPS Terbit 2025)</label>
        <input type="text" id="area_size" name="area_size" value="{{ old('area_size', $profile->area_size) }}" required>
      </div>
      <div class="field">
        <label for="area_bps_km2">Label Luas BPS</label>
        <input type="text" id="area_bps_km2" name="area_bps_km2" value="{{ old('area_bps_km2', $profile->area_bps_km2) }}">
      </div>
      <div class="field">
        <label for="area_monografi_ha">Label Luas Monografi 2023</label>
        <input type="text" id="area_monografi_ha" name="area_monografi_ha" value="{{ old('area_monografi_ha', $profile->area_monografi_ha) }}">
      </div>
      <div class="field">
        <label for="area_podes_km2">Label Luas Podes 2021</label>
        <input type="text" id="area_podes_km2" name="area_podes_km2" value="{{ old('area_podes_km2', $profile->area_podes_km2) }}">
      </div>
      <div class="field">
        <label for="population_bps">Penduduk BPS (Terbit 2025)</label>
        <input type="number" id="population_bps" name="population_bps" value="{{ old('population_bps', $profile->population_bps) }}" min="0">
      </div>
      <div class="field">
        <label for="population_bps_note">Catatan Sumber BPS</label>
        <input type="text" id="population_bps_note" name="population_bps_note" value="{{ old('population_bps_note', $profile->population_bps_note) }}">
      </div>
      <div class="field">
        <label for="population">Penduduk Monografi 2023</label>
        <input type="number" id="population" name="population" value="{{ old('population', $profile->population) }}" min="0" required>
      </div>
      <div class="field">
        <label for="farmer_count">Jumlah Petani &amp; Buruh Tani</label>
        <input type="number" id="farmer_count" name="farmer_count" value="{{ old('farmer_count', $profile->farmer_count) }}" min="0" required>
      </div>
      <div class="field">
        <label for="male_population">Penduduk Laki-laki</label>
        <input type="number" id="male_population" name="male_population" value="{{ old('male_population', $profile->male_population) }}" min="0">
      </div>
      <div class="field">
        <label for="female_population">Penduduk Perempuan</label>
        <input type="number" id="female_population" name="female_population" value="{{ old('female_population', $profile->female_population) }}" min="0">
      </div>
      <div class="field">
        <label for="rw_count">Jumlah RW</label>
        <input type="number" id="rw_count" name="rw_count" value="{{ old('rw_count', $profile->rw_count) }}" min="0" required>
      </div>
      <div class="field">
        <label for="rt_count">Jumlah RT</label>
        <input type="number" id="rt_count" name="rt_count" value="{{ old('rt_count', $profile->rt_count) }}" min="0" required>
      </div>
      <div class="field">
        <label for="idm_year">Tahun IDM</label>
        <input type="number" id="idm_year" name="idm_year" value="{{ old('idm_year', $profile->idm_year) }}">
      </div>
      <div class="field">
        <label for="idm_status">Status IDM (misal: Maju)</label>
        <input type="text" id="idm_status" name="idm_status" value="{{ old('idm_status', $profile->idm_status) }}">
      </div>
      <div class="field">
        <label for="idm_score">Skor IDM</label>
        <input type="text" id="idm_score" name="idm_score" value="{{ old('idm_score', $profile->idm_score) }}">
      </div>
      <div class="field">
        <label for="stats_source_note">Keterangan Sumber Data Statistik</label>
        <input type="text" id="stats_source_note" name="stats_source_note" value="{{ old('stats_source_note', $profile->stats_source_note) }}" required>
      </div>
    </div>

    <div class="form-grid two-col">
      <div class="field">
        <label for="bumdes_name">Nama BUMDes</label>
        <input type="text" id="bumdes_name" name="bumdes_name" value="{{ old('bumdes_name', $profile->bumdes_name) }}" required>
      </div>
      <div class="field">
        <label for="bumdes_leader">Ketua BUMDes</label>
        <input type="text" id="bumdes_leader" name="bumdes_leader" value="{{ old('bumdes_leader', $profile->bumdes_leader) }}">
      </div>
      <div class="field">
        <label for="bumdes_whatsapp">Nomor WhatsApp BUMDes (628...)</label>
        <input type="text" id="bumdes_whatsapp" name="bumdes_whatsapp" value="{{ old('bumdes_whatsapp', $profile->bumdes_whatsapp) }}">
      </div>
    </div>

    <div class="field">
      <label for="bumdes_description">Deskripsi Peran BUMDes</label>
      <textarea id="bumdes_description" name="bumdes_description" rows="3" required>{{ old('bumdes_description', $profile->bumdes_description) }}</textarea>
    </div>

    <div class="field">
      <label for="bumdes_case_summary">Cerita Penjualan 1.930 kg Jagung ke Bulog</label>
      <textarea id="bumdes_case_summary" name="bumdes_case_summary" rows="3">{{ old('bumdes_case_summary', $profile->bumdes_case_summary) }}</textarea>
    </div>

    <div class="field">
      <label for="poktan_info">Informasi Kelompok Tani &amp; Gapoktan</label>
      <textarea id="poktan_info" name="poktan_info" rows="2" required>{{ old('poktan_info', $profile->poktan_info) }}</textarea>
    </div>

    <div class="field">
      <label for="field_quote">Kutipan Wawancara Lapangan (Beranda)</label>
      <textarea id="field_quote" name="field_quote" rows="2">{{ old('field_quote', $profile->field_quote) }}</textarea>
    </div>

    <div class="field">
      <label for="field_quote_attribution">Sumber &amp; Tanggal Kutipan</label>
      <input type="text" id="field_quote_attribution" name="field_quote_attribution" value="{{ old('field_quote_attribution', $profile->field_quote_attribution) }}">
    </div>

    <h2 class="form-section-title">4. Kontak, Jam Layanan, Peta, SEO &amp; Pengaturan Sahabat Mulya</h2>
    <div class="field">
      <label for="address">Alamat Lengkap Kantor Desa</label>
      <textarea id="address" name="address" rows="2" required>{{ old('address', $profile->address) }}</textarea>
    </div>

    <div class="form-grid two-col">
      <div class="field">
        <label for="operating_hours">Jam Operasional</label>
        <input type="text" id="operating_hours" name="operating_hours" value="{{ old('operating_hours', $profile->operating_hours) }}" required>
      </div>
      <div class="field">
        <label for="weekend_note">Catatan Hari Libur</label>
        <input type="text" id="weekend_note" name="weekend_note" value="{{ old('weekend_note', $profile->weekend_note) }}" required>
      </div>
      <div class="field">
        <label for="phone">Nomor Telepon Kantor (Opsional, tampil bila terverifikasi)</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}" placeholder="Kosongkan bila belum ada nomor resmi">
      </div>
      <div class="field">
        <label for="whatsapp">Nomor WhatsApp Layanan (Format 628..., Opsional)</label>
        <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $profile->whatsapp) }}" placeholder="Kosongkan sampai nomor disetujui pemdes">
      </div>
      <div class="field">
        <label for="email">Email Resmi Desa (Opsional)</label>
        <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}" placeholder="Kosongkan bila email belum aktif">
      </div>
      <div class="field">
        <label for="contact_note">Catatan Kontak Kantor</label>
        <input type="text" id="contact_note" name="contact_note" value="{{ old('contact_note', $profile->contact_note) }}">
      </div>
    </div>

    <div class="field">
      <label for="transport_note">Informasi Akses Transportasi Lokal</label>
      <textarea id="transport_note" name="transport_note" rows="2" required>{{ old('transport_note', $profile->transport_note) }}</textarea>
    </div>

    <div class="field">
      <label for="maps_embed_url">Tautan Peta Google Maps</label>
      <input type="url" id="maps_embed_url" name="maps_embed_url" value="{{ old('maps_embed_url', $profile->maps_embed_url) }}">
    </div>

    <div class="field">
      <label for="footer_about">Teks Singkat di Bagian Bawah Website</label>
      <textarea id="footer_about" name="footer_about" rows="2" required>{{ old('footer_about', $profile->footer_about) }}</textarea>
    </div>

    <div class="form-grid two-col">
      <div class="field">
        <label for="seo_meta_title">Meta Title Beranda (&le; 60 karakter)</label>
        <input type="text" id="seo_meta_title" name="seo_meta_title" maxlength="70" data-char-count="60" value="{{ old('seo_meta_title', $profile->seo_meta_title) }}">
      </div>
      <div class="field">
        <label for="seo_meta_description">Meta Description Beranda (&le; 155 karakter)</label>
        <input type="text" id="seo_meta_description" name="seo_meta_description" maxlength="170" data-char-count="155" value="{{ old('seo_meta_description', $profile->seo_meta_description) }}">
      </div>
    </div>

    <div style="padding: 1rem; border: 1px solid var(--border-subtle); border-radius: var(--radius-md); background: var(--bg-page); margin-bottom: 1rem;">
      <label class="checkbox-row">
        <input type="checkbox" name="ai_enabled" value="1" @checked(old('ai_enabled', $profile->ai_enabled))>
        <span><strong>Aktifkan Chatbot Sahabat Mulya</strong> (Hilangkan centang untuk menonaktifkan sementara widget chat di halaman publik)</span>
      </label>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan Perubahan Profil &amp; Pengaturan</button>
    </div>
  </form>
@endsection
