@extends('layouts.owner')

@section('title', isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page-heading', isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna')

@push('styles')
<style>
    .form-heading {
        margin-bottom: 24px;
    }

    .form-heading .eyebrow {
        color: var(--red);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.3px;
        text-transform: uppercase;
        margin-bottom: 9px;
    }

    .form-heading h2 {
        margin: 0 0 8px;
        color: var(--dark);
        font-size: 24px;
    }

    .form-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
        line-height: 1.6;
    }

    .user-form-card {
        width: 100%;
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
    }

    .user-form-header {
        padding: 22px 26px;
        border-bottom: 1px solid var(--border);
    }

    .user-form-header h3 {
        margin: 0 0 7px;
        color: var(--dark);
        font-size: 17px;
    }

    .user-form-header p {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
    }

    .user-form-body {
        padding: 26px;
    }

    .form-group {
        margin-bottom: 21px;
    }

    .form-group label {
        display: block;
        margin-bottom: 9px;
        color: var(--text);
        font-size: 13px;
        font-weight: 700;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        min-height: 45px;
        padding: 11px 13px;
        border: 1px solid #DED2C5;
        border-radius: 8px;
        background: #FFFEFA;
        color: var(--text);
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: .2s;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(226,173,66,.13);
    }

    .form-hint {
        margin-top: 7px;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .form-errors {
        padding: 14px 17px;
        margin-bottom: 22px;
        border: 1px solid #f1c9c1;
        border-radius: 8px;
        background: #fff0ed;
        color: #9c3325;
        font-size: 13px;
    }

    .form-errors ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .form-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 11px;
        padding-top: 22px;
        margin-top: 8px;
        border-top: 1px solid var(--border);
    }

    .form-btn {
        display: inline-block;
        padding: 12px 19px;
        border: 1px solid var(--maroon);
        border-radius: 8px;
        background: var(--maroon);
        color: white;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .form-btn:hover {
        background: var(--red);
        border-color: var(--red);
    }

    .form-btn.secondary {
        background: white;
        border-color: var(--border);
        color: var(--maroon);
    }

    .form-btn.secondary:hover {
        background: var(--cream);
    }

    @media(max-width: 550px) {
        .user-form-body {
            padding: 19px;
        }

        .user-form-header {
            padding: 19px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .form-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')

<div class="form-heading">
    <div class="eyebrow">Owner · Pengaturan Akses</div>

    <h2>
        {{ isset($user) ? 'Edit Pengguna' : 'Tambah Pengguna' }}
    </h2>

    <p>
        Akun yang dibuat di sini hanya dapat memiliki role Admin atau Kasir.
    </p>
</div>

<section class="user-form-card">

    <div class="user-form-header">
        <h3>Informasi Akun Pengguna</h3>

        <p>
            {{ isset($user)
                ? 'Perbarui informasi akun pengguna.'
                : 'Masukkan informasi untuk membuat akun baru.' }}
        </p>
    </div>

    <form
        class="user-form-body"
        method="POST"
        action="{{ isset($user)
            ? route('owner.users.update', $user)
            : route('owner.users.store') }}"
    >
        @csrf

        @if (isset($user))
            @method('PUT')
        @endif

        @if ($errors->any())
            <div class="form-errors" role="alert">
                <strong>Periksa kembali data yang dimasukkan.</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-group">
            <label for="nama">Nama</label>

            <input
                id="nama"
                name="nama"
                type="text"
                value="{{ old('nama', $user->nama ?? '') }}"
                maxlength="255"
                placeholder="Masukkan nama lengkap"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label for="username">Username</label>

            <input
                id="username"
                name="username"
                type="text"
                value="{{ old('username', $user->username ?? '') }}"
                maxlength="255"
                autocomplete="username"
                placeholder="Masukkan username"
                required
            >
        </div>

        <div class="form-group">
            <label for="role">Role Pengguna</label>

            <select id="role" name="role" required>
                <option
                    value="admin"
                    @selected(old('role', $user->role ?? '') === 'admin')
                >
                    Admin
                </option>

                <option
                    value="kasir"
                    @selected(old('role', $user->role ?? '') === 'kasir')
                >
                    Kasir
                </option>
            </select>

            <div class="form-hint">
                Pilih hak akses yang akan diberikan kepada pengguna.
            </div>
        </div>

        <div class="form-group">
            <label for="password">
                {{ isset($user) ? 'Password Baru' : 'Password' }}
            </label>

            <input
                id="password"
                name="password"
                type="password"
                minlength="8"
                autocomplete="new-password"
                placeholder="{{ isset($user) ? 'Masukkan password baru jika ingin mengganti' : 'Masukkan password' }}"
                {{ isset($user) ? '' : 'required' }}
            >

            @if (isset($user))
                <div class="form-hint">
                    Biarkan kosong jika password tidak ingin diubah.
                </div>
            @endif
        </div>

        <div class="form-group">
            <label for="password_confirmation">
                Konfirmasi Password
            </label>

            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                minlength="8"
                autocomplete="new-password"
                placeholder="Masukkan ulang password"
                {{ isset($user) ? '' : 'required' }}
            >
        </div>

        <div class="form-actions">
            <a
                href="{{ route('owner.users') }}"
                class="form-btn secondary"
            >
                Batal
            </a>

            <button type="submit" class="form-btn">
                {{ isset($user) ? 'Simpan Perubahan' : 'Buat Akun' }}
            </button>
        </div>

    </form>

</section>

@endsection
