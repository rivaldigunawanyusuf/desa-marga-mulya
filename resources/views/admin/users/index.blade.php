@extends('layouts.admin')

@section('title', 'Akun Staf & Admin')
@section('page_title', 'Manajemen Akun Pengelola Desa')
@section('page_subtitle', 'Berikan akses terpisah kepada beberapa staf desa agar pengelolaan website tidak bergantung pada satu orang saja.')

@section('header_actions')
  <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Tambah Akun Staf</a>
@endsection

@section('content')
  <section class="card" aria-labelledby="users-table-heading">
    <div class="card-header">
      <h2 id="users-table-heading">Daftar Pengelola Terdaftar ({{ $users->count() }})</h2>
    </div>

    <div tabindex="0" role="region" aria-labelledby="users-table-heading" class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Nama Lengkap</th>
            <th>Email Login</th>
            <th>Peran</th>
            <th>Tindakan</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $account)
            <tr>
              <th>
                {{ $account->name }}
                @if(auth()->id() === $account->id)
                  <small style="color: var(--green-primary);"> (Anda)</small>
                @endif
              </th>
              <td data-label="Email">{{ $account->email }}</td>
              <td data-label="Peran">
                <span class="status-badge {{ $account->isSuperAdmin() ? 'status-available' : 'status-pending' }}">
                  {{ $account->roleLabel() }}
                </span>
              </td>
              <td data-label="Tindakan">
                <div class="row-actions">
                  <a href="{{ route('admin.users.edit', $account) }}" class="btn btn-outline btn-sm">Edit</a>
                  @if(auth()->id() !== $account->id)
                    <form action="{{ route('admin.users.destroy', $account) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      <button
                        type="button"
                        class="btn btn-danger btn-sm"
                        data-delete-form
                        data-delete-label="akun {{ $account->name }}"
                      >
                        Hapus
                      </button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
@endsection
