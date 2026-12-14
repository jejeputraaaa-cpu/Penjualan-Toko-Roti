@extends('layouts.owner')

@section('title', 'Dashboard Owner')
@section('page-heading', 'Dashboard Owner')

@push('styles')
<style>
    .welcome-card {
        padding: 30px;
        margin-bottom: 25px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 13px;
    }

    .welcome-label {
        margin-bottom: 13px;
        color: var(--red);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
    }

    .welcome-card h1 {
        margin: 0;
        color: var(--dark);
        font-family: Georgia, serif;
        font-size: 32px;
    }

    .welcome-card p {
        max-width: 700px;
        margin: 13px 0 0;
        color: var(--muted);
        line-height: 1.7;
        font-size: 14px;
    }

    .owner-menu-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .owner-menu-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 255px;
        padding: 24px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    .owner-menu-icon {
        margin-bottom: 16px;
        font-size: 30px;
    }

    .owner-menu-card h2 {
        margin: 0 0 12px;
        color: var(--dark);
        font-family: Georgia, serif;
        font-size: 22px;
    }

    .owner-menu-card p {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .owner-menu-button {
        display: inline-block;
        width: fit-content;
        margin-top: 22px;
        padding: 11px 16px;
        border-radius: 7px;
        background: var(--maroon);
        color: white;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .owner-menu-button:hover { background: var(--red); }

    .owner-info {
        margin-top: 22px;
        padding: 23px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    .owner-info h3 {
        margin: 0 0 10px;
        color: var(--dark);
        font-family: Georgia, serif;
    }

    .owner-info p {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.7;
    }

    @media(max-width: 950px) {
        .owner-menu-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media(max-width: 600px) {
        .owner-menu-grid { grid-template-columns: 1fr; }
        .welcome-card h1 { font-size: 26px; }
    }
</style>
@endpush

@section('content')
<div class="welcome-card">
    <div class="welcome-label">RUANG KERJA · OWNER</div>

    <h1>Selamat datang, {{ auth()->user()->nama }}</h1>

    <p>
        Selamat datang di Sistem Informasi Kasir Modern Bakery.
        Silakan pilih menu yang ingin digunakan untuk mengelola
        dan memantau kegiatan toko.
    </p>
</div>

<div class="owner-menu-grid">

    <div class="owner-menu-card">
        <div>
            <div class="owner-menu-icon">📊</div>
            <h2>Laporan Penjualan</h2>
            <p>
                Melihat informasi penjualan toko, jumlah transaksi,
                total penjualan, produk terjual, dan hasil penjualan
                berdasarkan periode.
            </p>
        </div>

        <a href="{{ route('owner.reports') }}" class="owner-menu-button">
            Lihat Laporan →
        </a>
    </div>

    <div class="owner-menu-card">
        <div>
            <div class="owner-menu-icon">👥</div>
            <h2>Kelola Pengguna</h2>
            <p>
                Mengelola pengguna dan akun yang dapat menggunakan
                sistem, seperti Admin/Kasir.
            </p>
        </div>

        <a href="{{ route('owner.users') }}" class="owner-menu-button">
            Kelola Pengguna →
        </a>
    </div>

    <div class="owner-menu-card">
        <div>
            <div class="owner-menu-icon">🏪</div>
            <h2>Profil Toko</h2>
            <p>
                Mengelola informasi Modern Bakery seperti nama toko,
                alamat, dan nomor telepon.
            </p>
        </div>

        <a href="{{ route('owner.profile') }}" class="owner-menu-button">
            Profil Toko →
        </a>
    </div>

</div>

<div class="owner-info">
    <h3>Informasi</h3>
    <p>
        Sebagai Owner, Anda dapat memantau kegiatan penjualan,
        mengelola pengguna, dan memperbarui informasi toko.
        Fitur transaksi kasir dan pengelolaan produk digunakan
        oleh Admin/Kasir.
    </p>
</div>
@endsection
