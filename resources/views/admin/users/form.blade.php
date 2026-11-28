@extends('layouts.admin')

@php $isEdit = $userAccount->exists; @endphp
@section('title', $isEdit ? 'Edit Akun Pengelola' : 'Tambah Akun Pengelola')
@section('page_title', $isEdit ? 'Edit Akun Pengelola' : 'Tambah Akun Pengelola Baru')
@section('page_subtitle', 'Buat akun terpisah sesuai jabatan (Kepala Desa, Sekretaris, Staf Pelayanan, Pengurus BUMDes, atau Ketua Poktan) agar pengelolaan website bisa dilakukan bersama.')

@section('header_actions')
  <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Kembali ke Daftar</a>
@endsection

@section('content')
  <form
    action="{{ $isEdit ? route('admin.users.update', $userAccount) : route('admin.users.store') }}"
    method="POST"
    class="card"
    data-prevent-double-submit
  >
    @csrf
    @if($isEdit)
      @method('PUT')
    @endif

    <div class="form-grid two-col">
      <div class="field">
        <label for="name">Nama Staf / Pengurus</label>
        <input type="text" id="name" name="name" value="{{ old('name', $userAccount->name) }}" autocomplete="name" required>
      </div>

      <div class="field">
        <label for="email">Email Login (Utamakan Email Jabatan / Institusi)</label>
        <input
          type="email"
          id="email"
          name="email"
          value="{{ old('email', $userAccount->email) }}"
          autocomplete="email"
          autocorrect="off"
          autocapitalize="none"
          spellcheck="false"
          required
        >
      </div>

      <div class="field">
        <label for="role">Peran Akses</label>
        <select id="role" name="role" required>
          @foreach($roles as $key => $label)
            <option value="{{ $key }}" @selected(old('role', $userAccount->role) === $key)>{{ $label }}</option>
          @endforeach
        </select>
      </div>

      <div class="field">
        <label for="position_title">Jabatan di Tim Pengelola Desa</label>
        <input type="text" id="position_title" name="position_title" value="{{ old('position_title', $userAccount->position_title) }}" placeholder="Misal: Operator B (Karang Taruna) / Pengurus BUMDes">
      </div>
    </div>

    <div class="form-grid two-col">
      <div class="field">
        <label for="password">{{ $isEdit ? 'Kata Sandi Baru (Kosongkan jika tetap)' : 'Kata Sandi (Minimal 8 karakter)' }}</label>
        <input type="password" id="password" name="password" autocomplete="new-password" {{ $isEdit ? '' : 'required' }}>
      </div>

      <div class="field">
        <label for="password_confirmation">Ulangi Kata Sandi</label>
        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" {{ $isEdit ? '' : 'required' }}>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan Akun' : 'Buat Akun Pengelola' }}</button>
      <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Batal</a>
    </div>
  </form>
@endsection
