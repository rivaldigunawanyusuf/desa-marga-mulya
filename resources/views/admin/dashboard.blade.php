@extends('layouts.admin')

@section('title', 'Dashboard CMS')
@section('page_title', 'Ringkasan Pengelolaan Desa')
@section('page_subtitle', 'Pantau pesanan hasil tani BUMDes, pembaruan kabar terbaru, prakiraan cuaca BMKG, pertanyaan warga di chatbot, dan pesan masuk.')

@section('header_actions')
  <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
    <form action="{{ route('admin.weather.refresh') }}" method="POST">
      @csrf
      <button type="submit" class="btn btn-outline">Perbarui Cuaca BMKG</button>
    </form>
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">Tulis Kabar Baru</a>
  </div>
@endsection

@section('content')
  @if($isContentStale)
    <div class="alert alert-error" role="status">
      <div>
        <strong>Info Perlu Diperbarui:</strong> Kabar terakhir terbit lebih dari 30 hari lalu ({{ $latestPostDate }}). Tulis kabar kegiatan atau info panen baru supaya isi website tetap terbaru untuk warga.
      </div>
    </div>
  @else
    <div class="alert alert-success" role="status">
      <div>
        <strong>Kabar Sudah Terbaru:</strong> Berita terakhir terbit {{ $latestPostDate }}. Chatbot Sahabat Mulya saat ini: <strong>{{ $profile->ai_enabled ? 'Aktif' : 'Dimatikan Sementara' }}</strong>.
      </div>
    </div>
  @endif

  <section aria-label="Ringkasan Data Pengelolaan Desa" class="metric-strip">
    <article class="metric-tile {{ $stats['new_inquiries'] > 0 ? 'is-highlight' : '' }}">
      <span>Permintaan Pembelian Baru</span>
      <strong>{{ $stats['new_inquiries'] }}</strong>
      <small>Dari formulir pesanan BUMDes</small>
    </article>

    <article class="metric-tile {{ $stats['unread_messages'] > 0 ? 'is-highlight' : '' }}">
      <span>Pesan Warga Belum Dibaca</span>
      <strong>{{ $stats['unread_messages'] }}</strong>
      <small>Dari halaman Kontak warga</small>
    </article>

    <article class="metric-tile">
      <span>Kabar &amp; Panduan Terbit</span>
      <strong>{{ $stats['posts_published'] }} / {{ $stats['posts_total'] }}</strong>
      <small>{{ $stats['unanswered_questions'] }} pertanyaan chatbot belum terjawab</small>
    </article>

    <article class="metric-tile">
      <span>Produk &amp; Harga Pangan</span>
      <strong>{{ $stats['products_total'] }} Produk</strong>
      <small>{{ $stats['farmer_groups_total'] }} kelompok tani &middot; {{ $stats['commodity_prices_total'] }} harga acuan</small>
    </article>
  </section>

  <section class="card" aria-labelledby="wa-summary-heading" style="margin-bottom: 1.25rem;">
    <div class="card-header">
      <div>
        <h2 id="wa-summary-heading">Ringkasan Info Tani untuk Grup WA</h2>
        <p style="margin: 0.25rem 0 0; font-size: 0.875rem; color: var(--ink-muted);">
          Disusun otomatis dari data cuaca BMKG ({{ $weather['fetched_label'] ?? 'belum ada' }}), daftar harga acuan, dan 3 kabar terbaru.
        </p>
      </div>
      <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <button type="button" class="btn btn-primary btn-sm" data-copy-target="admin-wa-summary">Salin Teks WA</button>
        <a
          href="https://wa.me/?text={{ rawurlencode($weeklyWaSummary) }}"
          target="_blank"
          rel="noopener noreferrer"
          class="btn btn-outline btn-sm"
        >
          Kirim ke WhatsApp
        </a>
      </div>
    </div>
    <textarea id="admin-wa-summary" rows="7" readonly style="width: 100%; font-family: inherit; padding: 0.75rem;">{{ $weeklyWaSummary }}</textarea>
    <p id="admin-copy-status" style="margin: 0.45rem 0 0; font-size: 0.875rem; color: var(--green-primary);" aria-live="polite"></p>
  </section>

  <div class="dashboard-split">
    <section class="card" aria-labelledby="inquiries-dash-heading">
      <div class="card-header">
        <h2 id="inquiries-dash-heading">Permintaan Pembelian BUMDes</h2>
        <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline btn-sm">Semua Permintaan</a>
      </div>

      @if($newInquiries->isEmpty())
        <div class="empty-state">
          <p>Belum ada permintaan pembelian baru yang menunggu balasan BUMDes.</p>
        </div>
      @else
        <div tabindex="0" role="region" aria-labelledby="inquiries-dash-heading" class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>Pembeli</th>
                <th>Komoditas &amp; Volume</th>
                <th>Status</th>
                <th>Tindakan</th>
              </tr>
            </thead>
            <tbody>
              @foreach($newInquiries as $inq)
                <tr>
                  <th>{{ $inq->buyer_name }}</th>
                  <td data-label="Komoditas">{{ $inq->commodity_name }} ({{ $inq->quantity }} {{ $inq->unit }})</td>
                  <td data-label="Status">
                    <span class="status-badge status-{{ $inq->statusTone() }}">{{ $inq->statusLabel() }}</span>
                  </td>
                  <td data-label="Tindakan">
                    <a href="{{ route('admin.inquiries.show', $inq) }}" class="btn btn-primary btn-sm">Proses</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>

    <section class="card" aria-labelledby="unread-messages-heading">
      <div class="card-header">
        <h2 id="unread-messages-heading">Pesan Warga Belum Dibaca</h2>
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline btn-sm">Buka Kotak Masuk</a>
      </div>

      @if($unreadMessages->isEmpty())
        <div class="empty-state">
          <p>Semua pesan warga sudah dibaca.</p>
        </div>
      @else
        <div tabindex="0" role="region" aria-labelledby="unread-messages-heading" class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>Pengirim</th>
                <th>Topik</th>
                <th>Tanggal</th>
                <th>Tindakan</th>
              </tr>
            </thead>
            <tbody>
              @foreach($unreadMessages as $msg)
                <tr>
                  <th>{{ $msg->sender_name }}</th>
                  <td data-label="Topik">{{ $msg->subject }}</td>
                  <td data-label="Tanggal">{{ $msg->formattedDate() }}</td>
                  <td data-label="Tindakan">
                    <a href="{{ route('admin.messages.show', $msg) }}" class="btn btn-primary btn-sm">Baca Pesan</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>
  </div>

  @if($unansweredQuestions->isNotEmpty())
    <section class="card" aria-labelledby="unanswered-ai-heading" style="margin-top: 1.25rem;">
      <div class="card-header">
        <h2 id="unanswered-ai-heading">Pertanyaan Warga yang Belum Terjawab</h2>
        <a href="{{ route('admin.questions.index') }}" class="btn btn-outline btn-sm">Kelola Pertanyaan</a>
      </div>
      <div tabindex="0" role="region" aria-labelledby="unanswered-ai-heading" class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Pertanyaan Warga</th>
              <th>Catatan</th>
              <th>Buat Artikel</th>
            </tr>
          </thead>
          <tbody>
            @foreach($unansweredQuestions as $q)
              <tr>
                <th>{{ $q->question }}</th>
                <td data-label="Catatan">{{ $q->refusal_reason ?: 'Belum ada infonya di website' }}</td>
                <td data-label="Tindakan">
                  <a href="{{ route('admin.posts.create', ['topik' => \Illuminate\Support\Str::limit($q->question, 80, '')]) }}" class="btn btn-primary btn-sm">Tulis Kabar</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>
  @endif

  <section class="card" aria-labelledby="recent-posts-heading" style="margin-top: 1.25rem;">
    <div class="card-header">
      <h2 id="recent-posts-heading">Kabar &amp; Panduan Terbaru</h2>
      <a href="{{ route('admin.posts.index') }}" class="btn btn-outline btn-sm">Semua Artikel</a>
    </div>

    @if($recentPosts->isEmpty())
      <div class="empty-state">
        <p>Belum ada artikel informasi yang diterbitkan.</p>
      </div>
    @else
      <div tabindex="0" role="region" aria-labelledby="recent-posts-heading" class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Judul</th>
              <th>Kategori</th>
              <th>Status</th>
              <th>Penulis</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody>
            @foreach($recentPosts as $post)
              <tr>
                <th>{{ $post->title }}</th>
                <td data-label="Kategori">{{ $post->categoryLabel() }}</td>
                <td data-label="Status">
                  <span class="status-badge {{ $post->is_published ? 'status-available' : 'status-pending' }}">
                    {{ $post->is_published ? 'Terbit' : 'Draf' }}
                  </span>
                </td>
                <td data-label="Penulis">{{ $post->author?->name ?? 'Pengelola Desa' }}</td>
                <td data-label="Tindakan">
                  <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-outline btn-sm">Edit</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>
@endsection
