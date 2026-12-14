<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Produk | Modern Bakery</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --red-dark: #65151b;
            --red: #8f2028;
            --red-light: #b9383e;
            --gold: #e2ad42;
            --gold-light: #f4d27b;
            --cream: #fffaf0;
            --cream-dark: #f7efdf;
            --text: #2e211c;
            --muted: #75665e;
            --white: #ffffff;
            --shadow: 0 12px 35px rgba(72, 25, 18, .09);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* NAVBAR */

        header {
            background: rgba(255, 250, 240, .96);
            border-bottom: 1px solid rgba(143, 32, 40, .10);
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(12px);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--red);
            color: var(--gold-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 800;
            color: var(--red-dark);
        }

        .logo-text span {
            color: var(--gold);
        }

        nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        nav a {
            color: #594b44;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        nav a:hover {
            color: var(--red);
        }

        .nav-order {
            background: var(--red);
            color: white !important;
            padding: 10px 17px;
            border-radius: 9px;
        }

        .nav-order:hover {
            background: var(--red-dark);
        }

        /* HERO */

        .hero {
            background: linear-gradient(120deg, var(--red-dark), var(--red));
            color: white;
            padding: 48px 5%;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(244, 210, 123, .3);
            border-radius: 50%;
            top: -130px;
            right: 8%;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border: 1px solid rgba(244, 210, 123, .2);
            border-radius: 50%;
            bottom: -120px;
            left: 10%;
        }

        .hero-content {
            max-width: 1400px;
            margin: auto;
            position: relative;
            z-index: 1;
        }

        .hero-label {
            color: var(--gold-light);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4vw, 46px);
            margin-bottom: 10px;
        }

        .hero p {
            color: rgba(255,255,255,.8);
            font-size: 14px;
        }

        /* MAIN LAYOUT */

        .container {
            width: 90%;
            max-width: 1400px;
            margin: 38px auto;
            display: grid;
            grid-template-columns: minmax(0, 3fr) minmax(280px, 1fr);
            gap: 28px;
            align-items: start;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            color: var(--red-dark);
            font-size: 27px;
            margin-bottom: 20px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        /* PRODUCT CARD */

        .product-card {
            background: white;
            border: 1px solid #eee2d4;
            border-radius: 17px;
            overflow: hidden;
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow);
            border-color: #e7c875;
        }

        .product-image {
            width: 100%;
            height: 180px;
            background: linear-gradient(145deg, #fff0c9, #f8d996);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            color: var(--red);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .no-image {
            font-size: 55px;
        }

        .product-info {
            padding: 16px;
        }

        .product-info h3 {
            font-family: 'Playfair Display', serif;
            color: var(--red-dark);
            font-size: 18px;
            margin-bottom: 7px;
        }

        .price {
            color: var(--red);
            font-weight: 800;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .stock {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 14px;
        }

        .add-form {
            display: flex;
            gap: 8px;
        }

        .add-form input {
            width: 65px;
            padding: 9px;
            border: 1px solid #e5d8ca;
            border-radius: 8px;
            font-family: inherit;
            background: #fffdf9;
        }

        button {
            cursor: pointer;
            border: none;
            border-radius: 8px;
            font-family: inherit;
            font-weight: 700;
            transition: .3s;
        }

        .btn-add {
            flex: 1;
            background: var(--red);
            color: white;
            padding: 10px;
            font-size: 12px;
        }

        .btn-add:hover,
        .btn-checkout:hover {
            background: var(--red-dark);
        }

        /* CART SUMMARY */

        .cart-summary {
            background: white;
            border: 1px solid #eee2d4;
            border-radius: 17px;
            padding: 22px;
            box-shadow: var(--shadow);
            position: sticky;
            top: 100px;
        }

        .cart-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee2d4;
        }

        .cart-icon {
            width: 40px;
            height: 40px;
            background: #fff1cc;
            color: var(--red);
            border-radius: 11px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 18px;
        }

        .cart-heading h2 {
            font-family: 'Playfair Display', serif;
            color: var(--red-dark);
            font-size: 19px;
        }

        .cart-item {
            padding: 14px 0;
            border-bottom: 1px solid #f0e8df;
        }

        .cart-item-name {
            font-weight: 700;
            font-size: 14px;
            color: var(--text);
            margin-bottom: 5px;
        }

        .cart-item-price {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 10px;
        }

        .cart-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .update-form {
            display: flex;
            gap: 5px;
        }

        .update-form input {
            width: 55px;
            padding: 7px;
            border: 1px solid #e5d8ca;
            border-radius: 6px;
            font-family: inherit;
        }

        .btn-update {
            background: #fff1cc;
            color: var(--red-dark);
            padding: 7px 10px;
            font-size: 11px;
        }

        .btn-update:hover {
            background: var(--gold-light);
        }

        .btn-delete {
            background: #fce8e8;
            color: #a12626;
            padding: 7px 10px;
            font-size: 11px;
        }

        .btn-delete:hover {
            background: #f7d3d3;
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e5d8ca;
            font-weight: 700;
        }

        .cart-total strong {
            color: var(--red);
            font-size: 16px;
        }

        .item-count {
            font-size: 12px;
            color: var(--muted);
            margin-top: 9px;
        }

        .btn-checkout {
            display: block;
            width: 100%;
            background: var(--red);
            color: white;
            text-align: center;
            padding: 13px;
            margin-top: 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .empty-cart {
            text-align: center;
            color: var(--muted);
            font-size: 13px;
            padding: 28px 5px;
        }

        .empty-cart-icon {
            font-size: 40px;
            margin-bottom: 10px;
            color: var(--gold);
        }

        /* ALERT */

        .alert {
            width: 90%;
            max-width: 1400px;
            margin: 20px auto 0;
            padding: 13px 17px;
            border-radius: 9px;
            font-size: 13px;
        }

        .alert-success {
            background: #e7f6ec;
            color: #236b3b;
            border: 1px solid #c8e9d2;
        }

        .alert-error {
            background: #fdeaea;
            color: #a12626;
            border: 1px solid #f3cccc;
        }

        /* KONFIRMASI WHATSAPP */

        .order-success {
            width: 90%;
            max-width: 1400px;
            margin: 20px auto 0;
            padding: 22px;
            background: #e7f6ec;
            border: 1px solid #c8e9d2;
            border-radius: 13px;
        }

        .order-success h3 {
            color: #236b3b;
            font-size: 17px;
            margin-bottom: 7px;
        }

        .order-success p {
            color: #376b49;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .btn-whatsapp {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            background: #25D366;
            color: white;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-whatsapp:hover {
            background: #1da851;
            transform: translateY(-2px);
        }

        .whatsapp-note {
            display: block;
            margin-top: 10px;
            font-size: 11px;
            color: #477653;
        }

        /* FOOTER */

        footer {
            background: #321316;
            color: white;
            text-align: center;
            padding: 25px 15px;
            margin-top: 55px;
            font-size: 12px;
        }

        footer span {
            color: var(--gold-light);
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .container {
                grid-template-columns: 1fr;
            }

            .cart-summary {
                position: static;
            }
        }

        @media (max-width: 600px) {
            header {
                padding: 13px 5%;
            }

            .logo-text {
                font-size: 16px;
            }

            .logo-icon {
                width: 36px;
                height: 36px;
            }

            nav {
                gap: 12px;
            }

            nav a {
                font-size: 11px;
            }

            .nav-order {
                padding: 8px 10px;
            }

            .hero {
                padding: 38px 5%;
            }

            .hero h1 {
                font-size: 30px;
            }

            .container {
                margin: 25px auto;
                gap: 22px;
            }

            .section-title {
                font-size: 23px;
            }

            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .product-image {
                height: 130px;
            }

            .product-info {
                padding: 11px;
            }

            .product-info h3 {
                font-size: 15px;
            }

            .price {
                font-size: 14px;
            }

            .add-form {
                flex-wrap: wrap;
            }

            .add-form input {
                width: 55px;
            }

            .btn-add {
                font-size: 11px;
            }

            .cart-summary {
                padding: 17px;
            }

            .btn-whatsapp {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<header>
    <a href="{{ route('home') }}" class="logo">
        <div class="logo-icon">🥐</div>
        <div class="logo-text">
            MODERN <span>BAKERY</span>
        </div>
    </a>

    <nav>
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('online.index') }}" class="nav-order">
            Pesan Produk
        </a>
    </nav>
</header>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-label">FRESH EVERY DAY</div>
        <h1>Freshly Baked for You.</h1>
        <p>
            Nikmati berbagai pilihan roti dan kue favorit
            dengan cita rasa terbaik dari Modern Bakery.
        </p>
    </div>
</section>

<!-- NOTIFIKASI PESANAN BERHASIL -->
@if(session('success'))
    <div class="order-success">
        <h3>✓ Pesanan Berhasil Dikirim!</h3>

        <p>{{ session('success') }}</p>

        @if(session('wa_link'))
            <a
                href="{{ session('wa_link') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="btn-whatsapp"
            >
                <span>☏</span>
                Konfirmasi Pesanan via WhatsApp
            </a>

            <small class="whatsapp-note">
                Klik tombol untuk membuka WhatsApp, lalu tekan Kirim
                untuk mengirim konfirmasi kepada toko.
            </small>
        @endif
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<main class="container">

    <!-- KATALOG PRODUK -->
    <section>
        <h2 class="section-title">Pilihan Produk Kami</h2>

        <div class="product-grid">

            @forelse($products as $product)
                <div class="product-card">

                    <div class="product-image">
                        @if($product->foto_produk)
                            <img
                                src="{{ asset('storage/' . $product->foto_produk) }}"
                                alt="{{ $product->nama_produk }}"
                            >
                        @else
                            <span class="no-image">🥐</span>
                        @endif
                    </div>

                    <div class="product-info">
                        <h3>{{ $product->nama_produk }}</h3>

                        <p class="price">
                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                        </p>

                        <p class="stock">
                            Stok tersedia: {{ $product->stock->jumlah }}
                        </p>

                        <form
                            action="{{ route('online.cart.add') }}"
                            method="POST"
                            class="add-form"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="product_id"
                                value="{{ $product->id }}"
                            >

                            <input
                                type="number"
                                name="jumlah"
                                value="1"
                                min="1"
                                max="{{ $product->stock->jumlah }}"
                                required
                            >

                            <button type="submit" class="btn-add">
                                + Keranjang
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <p>Belum ada produk yang tersedia.</p>
            @endforelse

        </div>
    </section>

    <!-- RINGKASAN KERANJANG -->
    <aside class="cart-summary">

        <div class="cart-heading">
            <div class="cart-icon">🛒</div>
            <h2>Keranjang Saya</h2>
        </div>

        @if($cartProducts->isNotEmpty())

            @foreach($cartProducts as $product)
                @php
                    $jumlah = $cart[$product->id]['jumlah'] ?? 0;
                    $subtotal = $product->harga * $jumlah;
                @endphp

                <div class="cart-item">

                    <p class="cart-item-name">
                        {{ $product->nama_produk }}
                    </p>

                    <p class="cart-item-price">
                        Rp{{ number_format($product->harga, 0, ',', '.') }}
                        × {{ $jumlah }}
                        = Rp{{ number_format($subtotal, 0, ',', '.') }}
                    </p>

                    <div class="cart-actions">

                        <form
                            action="{{ route('online.cart.update', $product->id) }}"
                            method="POST"
                            class="update-form"
                        >
                            @csrf
                            @method('PUT')

                            <input
                                type="number"
                                name="jumlah"
                                value="{{ $jumlah }}"
                                min="1"
                                max="{{ $product->stock->jumlah ?? 0 }}"
                                required
                            >

                            <button type="submit" class="btn-update">
                                Ubah
                            </button>
                        </form>

                        <form
                            action="{{ route('online.cart.remove', $product->id) }}"
                            method="POST"
                            onsubmit="return confirm('Hapus produk ini dari keranjang?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete">
                                Hapus
                            </button>
                        </form>

                    </div>

                </div>
            @endforeach

            <div class="cart-total">
                <span>Total Belanja</span>
                <strong>
                    Rp{{ number_format($total, 0, ',', '.') }}
                </strong>
            </div>

            <p class="item-count">
                {{ $itemCount }} produk dalam keranjang
            </p>

            <a href="{{ route('online.checkout') }}" class="btn-checkout">
                Lanjut Checkout →
            </a>

        @else

            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <p>Keranjang masih kosong.</p>
                <p>Silakan pilih produk terlebih dahulu.</p>
            </div>

        @endif

    </aside>

</main>

<!-- FOOTER -->
<footer>
    © {{ date('Y') }} <span>MODERN BAKERY</span>. All Rights Reserved.
</footer>

</body>
</html>
