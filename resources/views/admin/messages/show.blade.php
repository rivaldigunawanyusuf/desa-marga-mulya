@extends('layouts.admin')

@section('title', 'Detail Pesan Warga')
@section('page_title', 'Detail Pesan & Aspirasi Warga')
@section('page_subtitle', 'Pesan otomatis ditandai sudah dibaca setelah dibuka oleh pengelola.')

@section('header_actions')
  <a href="{{ route('admin.messages.index') }}" class="btn btn-outline">Kembali ke Kotak Masuk</a>
@endsection

@section('content')
  <article class="card">
    <div class="card-header">
      <div>
        <h2>{{ $message->subject }}</h2>
        <p class="field-hint" style="margin: 0.25rem 0 0;">
          Dari <strong>{{ $message->sender_name }}</strong> ({{ $message->sender_contact }}) pada {{ $message->formattedDate() }}
        </p>
      </div>
      <span class="status-badge {{ $message->is_read ? 'status-available' : 'status-empty' }}">
        {{ $message->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
      </span>
    </div>

    <div style="padding: 1rem; border-radius: 8px; background: var(--bg-page); border: 1px solid var(--border-subtle); white-space: pre-line;">{{ $message->body }}</div>

    <div class="form-actions">
      @if(preg_match('/^\+?\d[\d\s\-]{7,}$/', $message->sender_contact))
        <a
          href="{{ \App\Support\TextHelper::whatsappUrl($message->sender_contact, 'Halo '.$message->sender_name.', menanggapi pesan Anda mengenai '.$message->subject.' di Portal Desa Marga Mulya:') }}"
          target="_blank"
          rel="noopener noreferrer"
          class="btn btn-primary"
        >
          Balas via WhatsApp
        </a>
      @elseif(filter_var($message->sender_contact, FILTER_VALIDATE_EMAIL))
        <a href="mailto:{{ $message->sender_contact }}?subject={{ rawurlencode('Balasan: '.$message->subject) }}" class="btn btn-primary">
          Balas via Email
        </a>
      @endif

      <form action="{{ route('admin.messages.toggle-read', $message) }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-outline">
          {{ $message->is_read ? 'Tandai Belum Dibaca' : 'Tandai Sudah Dibaca' }}
        </button>
      </form>

      <form action="{{ route('admin.messages.destroy', $message) }}" method="POST">
        @csrf
        @method('DELETE')
        <button
          type="button"
          class="btn btn-danger"
          data-delete-form
          data-delete-label="pesan dari {{ $message->sender_name }}"
        >
          Hapus Pesan
        </button>
      </form>
    </div>
  </article>
@endsection
