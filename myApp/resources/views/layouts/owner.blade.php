<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Owner') - Modern Bakery</title>

    <style>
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

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #FAF7F2;
            color: var(--text);
        }

        .owner-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 255px;
            padding: 27px 17px;
            background: var(--maroon);
            color: white;
            overflow-y: auto;
            z-index: 1000;
        }

        .owner-brand {
            padding: 0 12px 27px;
            border-bottom: 1px solid rgba(255,255,255,.16);
            margin-bottom: 25px;
        }

        .owner-brand h2 {
            margin: 0;
            font-family: Georgia, serif;
            font-size: 23px;
            color: white;
        }

        .owner-brand span {
            display: block;
            margin-top: 7px;
            color: var(--light-gold);
            font-size: 11px;
            letter-spacing: 2px;
        }

        .owner-menu-label {
            padding: 0 12px;
            margin-bottom: 12px;
            color: rgba(255,255,255,.55);
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.4px;
        }

        .owner-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .owner-menu a {
            display: block;
            padding: 13px 14px;
            border-radius: 8px;
            color: rgba(255,255,255,.85);
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .owner-menu a:hover,
        .owner-menu a.active {
            background: rgba(255,255,255,.14);
            color: var(--light-gold);
        }

        .owner-bottom {
            margin-top: 35px;
            padding: 20px 12px 0;
            border-top: 1px solid rgba(255,255,255,.16);
        }

        .owner-user {
            margin-bottom: 15px;
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .owner-user small {
            display: block;
            color: var(--light-gold);
        }

        .owner-logout {
            width: 100%;
            padding: 11px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 7px;
            background: transparent;
            color: white;
            cursor: pointer;
            font-size: 13px;
        }

        .owner-logout:hover {
            background: rgba(255,255,255,.12);
        }

        .owner-main {
            min-height: 100vh;
            margin-left: 255px;
        }

        .owner-topbar {
            min-height: 75px;
            padding: 20px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .owner-topbar-title {
            color: var(--dark);
            font-weight: bold;
            font-size: 16px;
        }

        .owner-topbar-user {
            color: var(--muted);
            font-size: 13px;
        }

        .owner-content {
            padding: 30px;
        }

        @media(max-width: 700px) {
            .owner-sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 18px;
            }

            .owner-brand {
                padding-bottom: 15px;
                margin-bottom: 17px;
            }

            .owner-menu {
                flex-direction: row;
                overflow-x: auto;
            }

            .owner-menu a {
                white-space: nowrap;
            }

            .owner-bottom {
                margin-top: 18px;
            }

            .owner-main {
                margin-left: 0;
            }

            .owner-topbar {
                padding: 17px 20px;
            }

            .owner-content {
                padding: 20px 15px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <aside class="owner-sidebar">
        <div class="owner-brand">
            <h2>Modern Bakery</h2>
            <span>OWNER PANEL</span>
        </div>

        <div class="owner-menu-label">MENU UTAMA</div>

        <nav class="owner-menu">
            <a href="{{ route('owner.dashboard') }}"
               class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('owner.reports') }}"
               class="{{ request()->routeIs('owner.reports') ? 'active' : '' }}">
                Laporan Penjualan
            </a>

            <a href="{{ route('owner.users') }}"
               class="{{ request()->routeIs('owner.users') || request()->routeIs('owner.users.*') ? 'active' : '' }}">
                Kelola Pengguna
            </a>

            <a href="{{ route('owner.profile') }}"
               class="{{ request()->routeIs('owner.profile') ? 'active' : '' }}">
                Profil Toko
            </a>
        </nav>

        <div class="owner-bottom">
            <div class="owner-user">
                {{ auth()->user()->nama }}
                <small>Owner</small>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="owner-logout">
                    Keluar dari Sistem
                </button>
            </form>
        </div>
    </aside>

    <main class="owner-main">
        <header class="owner-topbar">
            <div class="owner-topbar-title">
                @yield('page-heading', 'Owner Dashboard')
            </div>

            <div class="owner-topbar-user">
                {{ auth()->user()->nama }}
            </div>
        </header>

        <div class="owner-content">
            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>
