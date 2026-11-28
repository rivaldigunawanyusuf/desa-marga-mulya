<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk Pengelola CMS | {{ $villageProfile->village_name ?? 'Desa Marga Mulya' }}</title>
  <link rel="stylesheet" href="{{ \App\Support\TextHelper::assetVersioned('css/admin.css') }}">
</head>
<body>
  <main class="auth-page">
    <section class="auth-card" aria-labelledby="login-heading">
      <h1 id="login-heading">Masuk Panel Pengelola Desa</h1>
      <p class="subtitle">
        {{ $villageProfile->village_name ?? 'Desa Marga Mulya' }}, {{ $villageProfile->subdistrict_name ?? 'Kecamatan Mauk' }}.
        Gunakan akun Super Admin atau Staf Desa untuk memperbarui informasi layanan, BUMDes, dan galeri.
      </p>

      @if(session('success'))
        <div class="alert alert-success" role="status" aria-live="polite">
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-error" role="alert">
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      @if(config('app.demo_login_enabled', true))
        <div class="demo-access-box" lang="en" aria-labelledby="demo-access-heading">
          <div class="demo-access-header">
            <h2 id="demo-access-heading">Competition Evaluation Access</h2>
            <span class="demo-access-badge">IIT Challenge 2026</span>
          </div>
          <p class="demo-access-copy">
            For EcoQuest jury review: sign in with one click using the simulated Super Admin demo account to inspect dynamic village data, BUMDes inquiries, farmer groups, and AI assistant logs.
          </p>
          <form action="{{ route('login.demo') }}" method="POST" data-prevent-double-submit>
            @csrf
            <button type="submit" id="demo-superadmin-btn" class="btn btn-accent demo-login-btn" data-loading-text="Signing in...">
              Login as Demo User (Super Admin)
            </button>
          </form>
        </div>

        <div class="auth-divider" role="separator" aria-label="Atau masuk manual dengan akun pengelola">
          <span>Atau masuk manual pengelola desa</span>
        </div>
      @endif

      <form action="{{ route('login.submit') }}" method="POST" data-prevent-double-submit>
        @csrf

        <div class="field">
          <label for="email">Alamat Email Pengelola</label>
          <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            autocomplete="username"
            autocorrect="off"
            autocapitalize="none"
            spellcheck="false"
            placeholder="nama@margamulya.desa.id"
            required
          >
        </div>

        <div class="field">
          <label for="password">Kata Sandi</label>
          <div class="password-wrap">
            <input
              type="password"
              id="password"
              name="password"
              autocomplete="current-password"
              required
            >
            <button
              type="button"
              class="btn btn-outline"
              data-toggle-password="password"
              aria-pressed="false"
              aria-label="Tampilkan atau sembunyikan kata sandi"
            >
              Tampilkan
            </button>
          </div>
        </div>

        <label class="checkbox-row">
          <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
          <span>Ingat sesi masuk di perangkat ini</span>
        </label>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary" style="flex: 1 1 auto;">Masuk ke CMS Desa</button>
          <a href="{{ route('beranda') }}" class="btn btn-outline">Kembali ke Beranda</a>
        </div>
      </form>
    </section>
  </main>

  <script src="{{ \App\Support\TextHelper::assetVersioned('js/admin.js') }}" defer></script>
</body>
</html>
