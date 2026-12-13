@extends('layouts.owner')

@section('title', 'Profil Toko')
@section('page-heading', 'Profil Toko')

@push('styles')
<style>
    .profile-heading {
        margin-bottom: 23px;
    }

    .profile-heading h2 {
        margin: 0 0 8px;
        color: var(--dark);
        font-size: 24px;
    }

    .profile-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
        line-height: 1.6;
    }

    .profile-card {
        width: 100%;
        background: white;
        border: 1px solid var(--border);
        border-radius: 13px;
        overflow: hidden;
    }

    .profile-card-header {
        padding: 22px 27px;
        border-bottom: 1px solid var(--border);
    }

    .profile-card-header h3 {
        margin: 0 0 7px;
        color: var(--dark);
        font-size: 17px;
    }

    .profile-card-header p {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
    }

    .profile-form {
        padding: 27px;
    }

    .form-group {
        margin-bottom: 23px;
    }

    .form-group label {
        display: block;
        margin-bottom: 9px;
        color: var(--text);
        font-size: 13px;
        font-weight: 700;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 13px 15px;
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
    .form-group textarea:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(226,173,66,.13);
    }

    .form-group textarea {
        min-height: 130px;
        resize: vertical;
    }

    .hint {
        margin-top: 7px;
        color: var(--muted);
        font-size: 12px;
    }

    .alert {
        width: 100%;
        padding: 14px 16px;
        margin-bottom: 18px;
        border-radius: 8px;
        font-size: 13px;
    }

    .alert-success {
        background: #edf7ed;
        color: #286338;
        border: 1px solid #cce7d0;
    }

    .alert-error {
        background: #fff0ed;
        color: #9c3325;
        border: 1px solid #f1c9c1;
    }

    .alert-error ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding-top: 22px;
        border-top: 1px solid var(--border);
    }

    .profile-btn {
        display: inline-block;
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .profile-btn-secondary {
        background: #F2ECE5;
        color: var(--text);
    }

    .profile-btn-secondary:hover {
        background: #E8DED3;
    }

    .profile-btn-primary {
        background: var(--maroon);
        color: white;
    }

    .profile-btn-primary:hover {
        background: var(--red);
    }

    @media(max-width: 550px) {
        .profile-form {
            padding: 18px;
        }

        .profile-card-header {
            padding: 19px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .profile-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')

<div class="profile-heading">
    <h2>Profil Toko</h2>

    <p>
        Kelola informasi identitas toko Modern Bakery.
        Perubahan yang disimpan akan digunakan sebagai data profil toko.
    </p>
</div>

@if (session('success'))
    <div class="alert alert-success">
        ✓ {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error">
        <strong>Data belum bisa disimpan.</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section class="profile-card">

    <div class="profile-card-header">
        <h3>Informasi Toko</h3>
        <p>Isi informasi toko dengan data yang benar.</p>
    </div>

    <form
        action="{{ route('owner.profile.update') }}"
        method="POST"
        class="profile-form"
    >
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama_toko">Nama Toko</label>

            <input
                type="text"
                id="nama_toko"
                name="nama_toko"
                value="{{ old('nama_toko', $profile?->nama_toko ?? 'Modern Bakery') }}"
                placeholder="Contoh: Modern Bakery"
                maxlength="255"
                required
            >
        </div>

        <div class="form-group">
            <label for="alamat">Alamat Toko</label>

            <textarea
                id="alamat"
                name="alamat"
                placeholder="Masukkan alamat lengkap toko"
                required
            >{{ old('alamat', $profile?->alamat ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label for="no_telepon">Nomor Telepon</label>

            <input
                type="tel"
                id="no_telepon"
                name="no_telepon"
                value="{{ old('no_telepon', $profile?->no_telepon ?? '') }}"
                placeholder="Contoh: 081234567890"
                maxlength="255"
                required
            >

            <div class="hint">
                Masukkan nomor telepon yang bisa dihubungi.
            </div>
        </div>

        <div class="form-actions">
            <a
                href="{{ route('owner.dashboard') }}"
                class="profile-btn profile-btn-secondary"
            >
                Batal
            </a>

            <button
                type="submit"
                class="profile-btn profile-btn-primary"
            >
                Simpan Perubahan
            </button>
        </div>

    </form>

</section>

@endsection
