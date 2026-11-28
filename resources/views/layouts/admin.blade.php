<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'CMS Desa') | {{ $villageProfile->village_name ?? 'Desa Marga Mulya' }}</title>
  <link rel="stylesheet" href="{{ \App\Support\TextHelper::assetVersioned('css/admin.css') }}">
</head>
<body>
  <a href="#konten-admin" class="skip-link">Langsung ke konten CMS</a>

  <div class="admin-shell">
    <aside class="admin-sidebar" aria-label="Menu Pengelola Desa">
      <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
          <span class="brand-mark" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M3 21h18"></path>
              <path d="M5 21V8l7-5 7 5v13"></path>
              <path d="M9 21v-6h6v6"></path>
            </svg>
          </span>
          <span class="brand-text">
            <strong>CMS Desa Marga Mulya</strong>
            <span>Panel Pengelola Website</span>
          </span>
        </a>

        <button
          type="button"
          id="admin-menu-toggle"
          class="sidebar-toggle"
          aria-expanded="false"
          aria-controls="admin-sidebar-nav"
        >
          <span>Menu CMS</span>
        </button>
      </div>

      <div id="admin-sidebar-nav" class="sidebar-nav-wrap">
        <nav aria-label="Navigasi CMS">
          <ul class="sidebar-nav">
            <li>
              <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                <span class="nav-item-label">Ringkasan Dashboard</span>
              </a>
            </li>
            <li>
              <a href="{{ route('admin.inquiries.index') }}" @if(request()->routeIs('admin.inquiries.*')) aria-current="page" @endif>
                <span class="nav-item-label">Permintaan Pembelian</span>
                @if(($newInquiriesCount ?? 0) > 0)
                  <span class="nav-counter" aria-label="{{ $newInquiriesCount }} permintaan baru">{{ $newInquiriesCount }}</span>
                @endif
              </a>
            </li>
            <li>
              <a href="{{ route('admin.messages.index') }}" @if(request()->routeIs('admin.messages.*')) aria-current="page" @endif>
                <span class="nav-item-label">Pesan Warga</span>
                @if(($unreadMessagesCount ?? 0) > 0)
                  <span class="nav-counter" aria-label="{{ $unreadMessagesCount }} pesan belum dibaca">{{ $unreadMessagesCount }}</span>
                @endif
              </a>
            </li>
            <li>
              <a href="{{ route('admin.questions.index') }}" @if(request()->routeIs('admin.questions.*')) aria-current="page" @endif>
                <span class="nav-item-label">Pertanyaan Chatbot</span>
                @if(($unansweredQuestionsCount ?? 0) > 0)
                  <span class="nav-counter" aria-label="{{ $unansweredQuestionsCount }} belum terjawab">{{ $unansweredQuestionsCount }}</span>
                @endif
              </a>
            </li>
            <li>
              <a href="{{ route('admin.posts.index') }}" @if(request()->routeIs('admin.posts.*')) aria-current="page" @endif>
                <span class="nav-item-label">Kabar, Layanan &amp; Edukasi</span>
              </a>
            </li>
            <li>
              <a href="{{ route('admin.products.index') }}" @if(request()->routeIs('admin.products.*')) aria-current="page" @endif>
                <span class="nav-item-label">Katalog BUMDes &amp; UMKM</span>
              </a>
            </li>
            <li>
              <a href="{{ route('admin.farmer-groups.index') }}" @if(request()->routeIs('admin.farmer-groups.*')) aria-current="page" @endif>
                <span class="nav-item-label">Kelompok Tani</span>
              </a>
            </li>
            <li>
              <a href="{{ route('admin.commodity-prices.index') }}" @if(request()->routeIs('admin.commodity-prices.*')) aria-current="page" @endif>
                <span class="nav-item-label">Harga Komoditas &amp; Kalkulator</span>
              </a>
            </li>
            <li>
              <a href="{{ route('admin.galleries.index') }}" @if(request()->routeIs('admin.galleries.*')) aria-current="page" @endif>
                <span class="nav-item-label">Galeri Foto &amp; Video</span>
              </a>
            </li>
            <li>
              <a href="{{ route('admin.officials.index') }}" @if(request()->routeIs('admin.officials.*')) aria-current="page" @endif>
                <span class="nav-item-label">Perangkat &amp; Lembaga</span>
              </a>
            </li>
            <li>
              <a href="{{ route('admin.profile.edit') }}" @if(request()->routeIs('admin.profile.*')) aria-current="page" @endif>
                <span class="nav-item-label">Profil Desa &amp; Pengaturan AI</span>
              </a>
            </li>
            @if(auth()->user()?->isSuperAdmin())
              <li>
                <a href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>
                  <span class="nav-item-label">Akun Pengelola</span>
                </a>
              </li>
            @endif
          </ul>
        </nav>

        <div class="sidebar-footer">
          <div class="admin-user-box">
            <strong>{{ auth()->user()->name }}</strong>
            <span>{{ auth()->user()->roleLabel() }}</span>
          </div>

          <div class="sidebar-actions">
            <a href="{{ route('beranda') }}" class="btn-sidebar-outline" target="_blank" rel="noopener noreferrer">
              Lihat Website
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
              @csrf
              <button type="submit" class="btn-sidebar-danger">Keluar</button>
            </form>
          </div>
        </div>
      </div>
    </aside>

    <main id="konten-admin" class="admin-main" tabindex="-1">
      <header class="admin-header">
        <div>
          <h1>@yield('page_title', 'Dashboard Pengelola Desa')</h1>
          @hasSection('page_subtitle')
            <p>@yield('page_subtitle')</p>
          @endif
        </div>
        @hasSection('header_actions')
          <div>
            @yield('header_actions')
          </div>
        @endif
      </header>

      @if(session('success'))
        <div class="alert alert-success" role="status" aria-live="polite">
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-error" role="alert">
          <div>
            <strong>Terdapat data yang perlu diperbaiki:</strong>
            <ul>
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <dialog id="confirm-delete-dialog" class="confirm-dialog" closedby="any" aria-labelledby="confirm-delete-title">
    <h2 id="confirm-delete-title">Konfirmasi Penghapusan Data</h2>
    <p>Apakah Anda yakin ingin menghapus <strong id="confirm-delete-item">data ini</strong>? Tindakan ini tidak dapat dibatalkan.</p>
    <div class="dialog-actions">
      <form method="dialog">
        <button type="submit" class="btn btn-outline" autofocus>Batal</button>
      </form>
      <button type="button" id="confirm-delete-submit" class="btn btn-danger">Ya, Hapus Data</button>
    </div>
  </dialog>

  <script src="{{ \App\Support\TextHelper::assetVersioned('js/admin.js') }}" defer></script>
</body>
</html>
