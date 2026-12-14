<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | Modern Bakery</title>

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --maroon: #65151B;
            --red: #8F2028;
            --gold: #E2AD42;
            --light-gold: #F4D27B;
            --cream: #FFFAF0;
            --dark: #321316;
            --text: #423438;
            --muted: #8A7778;
            --border: #EEE5DC;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        a {
            text-decoration: none;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            flex-shrink: 0;
            min-height: 100vh;
            padding: 25px 16px;
            background: var(--maroon);
            color: white;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .brand {
            padding: 8px 10px 30px;
            color: white;
            font: bold 24px Georgia, serif;
        }

        .brand small {
            display: block;
            margin-top: 8px;
            color: var(--light-gold);
            font: 11px Arial, sans-serif;
            letter-spacing: 2px;
        }

        .menu-label {
            padding: 10px;
            color: var(--light-gold);
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
        }

        .menu-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px 12px;
            border-radius: 9px;
            color: #FFF7EF;
            font-size: 13px;
            transition: .2s;
        }

        .menu:hover {
            background: var(--red);
            color: white;
        }

        .menu.active {
            background: var(--gold);
            color: var(--dark);
            font-weight: bold;
        }

        .menu-text {
            flex: 1;
        }

        .notification-dot {
            width: 9px;
            height: 9px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #FF5B5B;
            box-shadow: 0 0 0 3px rgba(255, 91, 91, .18);
        }

        /* MAIN */
        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 18px 30px;
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .topbar-title {
            font-weight: bold;
            color: var(--dark);
        }

        .topbar small {
            color: var(--muted);
        }

        .user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            display: grid;
            place-items: center;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #F4D27B;
            color: var(--maroon);
            font-weight: bold;
        }

        .logout {
            padding: 9px 13px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: white;
            color: var(--maroon);
            cursor: pointer;
        }

        .logout:hover {
            background: var(--cream);
        }

        .content {
            max-width: 1500px;
            margin: auto;
            padding: 30px;
        }

        @media (max-width: 700px) {
            .layout {
                display: block;
            }

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
            }

            .menu-list {
                flex-direction: row;
                overflow-x: auto;
            }

            .menu {
                flex-shrink: 0;
                white-space: nowrap;
            }

            .topbar {
                padding: 15px;
                flex-wrap: wrap;
            }

            .content {
                padding: 20px 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
@php
    $namaPengguna = auth()->user()->nama
        ?? auth()->user()->username
        ?? 'Admin';

    $rolePengguna = auth()->user()->role ?? 'admin';
@endphp

<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            Modern Bakery
            <small>ADMIN PANEL</small>
        </div>

        <div class="menu-label">MENU ADMIN</div>

        <nav class="menu-list">

            <a class="menu {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <span>▦</span>
                <span class="menu-text">Dashboard</span>
            </a>

            <a class="menu {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
               href="{{ route('admin.products.index') }}">
                <span>🥐</span>
                <span class="menu-text">Data Produk</span>
            </a>

            <a class="menu {{ request()->routeIs('admin.sales.create', 'admin.sales.store') ? 'active' : '' }}"
               href="{{ route('admin.sales.create') }}">
                <span>🛒</span>
                <span class="menu-text">Kasir Offline</span>
            </a>

            <a class="menu {{ request()->routeIs('admin.sales.history', 'admin.sales.show', 'admin.sales.receipt') ? 'active' : '' }}"
               href="{{ route('admin.sales.history') }}">
                <span>🧾</span>
                <span class="menu-text">Riwayat Penjualan</span>
            </a>

            <a class="menu {{ request()->routeIs('admin.orders*') ? 'active' : '' }}"
               href="{{ url('/admin/pesanan-online') }}">
                <span>🔔</span>
                <span class="menu-text">Pesanan Online</span>

                {{-- Indikator notifikasi akan dihubungkan ke database --}}
                @if(isset($pesananBaru) && $pesananBaru)
                    <span class="notification-dot"></span>
                @endif
            </a>

            <a class="menu {{ request()->routeIs('admin.reports') ? 'active' : '' }}"
               href="{{ route('admin.reports') }}">
                <span>📊</span>
                <span class="menu-text">Laporan Penjualan</span>
            </a>

            <a class="menu {{ request()->routeIs('admin.profile') ? 'active' : '' }}"
               href="{{ route('admin.profile') }}">
                <span>👤</span>
                <span class="menu-text">Profil Saya</span>
            </a>

        </nav>
    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <div class="topbar-title">Panel Admin</div>
                <small>Kelola transaksi dan produk toko</small>
            </div>

            <div class="user">
                <div class="avatar">
                    {{ strtoupper(substr($namaPengguna, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ $namaPengguna }}</strong><br>
                    <small>{{ ucfirst(str_replace('_', ' ', $rolePengguna)) }}</small>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="logout" type="submit">Keluar</button>
                </form>
            </div>
        </header>

        <section class="content">
            @yield('content')
        </section>

    </main>
</div>

@stack('scripts')
</body>
</html>
