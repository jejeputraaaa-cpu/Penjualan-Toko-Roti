<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Modern Bakery</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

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
            --border: #eadfce;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        header {
            background: var(--red-dark);
            color: var(--white);
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border-bottom: 3px solid var(--gold);
        }

        header h1 {
            margin: 0;
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            letter-spacing: 0.5px;
        }

        nav {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
        }

        nav a {
            color: var(--white);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }

        nav a:hover {
            color: var(--gold-light);
        }

        .container {
            max-width: 850px;
            margin: 40px auto 60px;
            padding: 0 18px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading .eyebrow {
            color: var(--red);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .page-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: var(--red-dark);
            margin: 0 0 8px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            color: var(--red);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .back:hover {
            color: var(--red-dark);
        }

        .card {
            background: var(--white);
            padding: 27px;
            margin-bottom: 20px;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(46, 33, 28, 0.045);
        }

        .card h2 {
            margin: 0 0 22px;
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: var(--red-dark);
        }

        label {
            display: block;
            margin: 17px 0 8px;
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
        }

        input[type="text"],
        input[type="tel"],
        input[type="file"],
        textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fffdf9;
            color: var(--text);
            font: inherit;
            font-size: 14px;
            transition: border 0.2s, box-shadow 0.2s;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(226, 173, 66, 0.14);
        }

        textarea {
            min-height: 95px;
            resize: vertical;
        }

        .rekening {
            background: var(--cream-dark);
            padding: 20px;
            border-left: 4px solid var(--gold);
            border-radius: 9px;
            line-height: 1.9;
            font-size: 14px;
        }

        .rekening strong {
            color: var(--red-dark);
        }

        .total-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 9px 0;
            font-size: 14px;
        }

        .total-line p {
            margin: 0;
        }

        .total-line p:last-child {
            font-weight: 600;
            white-space: nowrap;
        }

        .total-separator {
            border: 0;
            border-top: 1px solid var(--border);
            margin: 15px 0;
        }

        .total-label {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 8px;
        }

        .total {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 700;
            color: var(--red);
            margin: 0;
        }

        .alert {
            background: #fff0ee;
            color: #a12626;
            padding: 14px 18px;
            border: 1px solid #f1c9c5;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert p {
            margin: 5px 0;
        }

        .payment-intro {
            color: var(--muted);
            font-size: 14px;
            margin: -10px 0 20px;
            line-height: 1.6;
        }

        .payment-option {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 17px;
            margin: 12px 0;
            border: 1px solid var(--border);
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        .payment-option:has(input:checked) {
            border: 2px solid var(--red);
            background: var(--cream);
            padding: 16px;
        }

        .payment-option input {
            width: 17px;
            height: 17px;
            margin-top: 3px;
            accent-color: var(--red);
            flex-shrink: 0;
        }

        .payment-option label {
            margin: 0;
            cursor: pointer;
            flex: 1;
        }

        .payment-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--red-dark);
        }

        .payment-description {
            color: var(--muted);
            font-size: 13px;
            font-weight: 400;
            margin-top: 5px;
            line-height: 1.5;
        }

        .payment-detail {
            display: none;
            margin: 15px 0 20px;
        }

        .payment-detail.active {
            display: block;
        }

        .qris-placeholder {
            border: 2px dashed #d8c49e;
            border-radius: 11px;
            padding: 28px 20px;
            text-align: center;
            background: var(--cream);
        }

        .qris-placeholder .qr-icon {
            font-size: 55px;
            color: var(--red);
            margin-bottom: 10px;
        }

        .qris-placeholder p {
            margin: 7px 0;
            font-size: 14px;
        }

        .qris-placeholder small {
            color: var(--muted);
            line-height: 1.5;
        }

        .upload-info {
            display: block;
            margin-top: 9px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
        }

        .submit-button {
            width: 100%;
            border: 0;
            background: var(--red);
            color: var(--white);
            padding: 16px;
            border-radius: 9px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 25px;
            transition: background 0.2s, transform 0.2s;
        }

        .submit-button:hover {
            background: var(--red-dark);
            transform: translateY(-1px);
        }

        footer {
            background: #321316;
            color: #f7efdf;
            text-align: center;
            padding: 24px 18px;
            font-size: 13px;
        }

        footer p {
            margin: 5px 0;
            color: #d8c9b9;
        }

        @media (max-width: 600px) {
            header {
                padding: 18px 5%;
            }

            header h1 {
                font-size: 20px;
            }

            nav {
                gap: 15px;
            }

            nav a {
                font-size: 13px;
            }

            .container {
                margin-top: 25px;
            }

            .page-heading h2 {
                font-size: 27px;
            }

            .card {
                padding: 19px;
            }

            .card h2 {
                font-size: 20px;
            }

            .total {
                font-size: 25px;
            }

            .total-line {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>🥐 MODERN BAKERY</h1>

    <nav>
        <a href="{{ route('home') }}">⌂ Beranda</a>
        <a href="{{ route('online.index') }}">← Katalog Produk</a>
    </nav>
</header>

<main class="container">

    <a href="{{ route('online.cart') }}" class="back">
        ← Kembali ke keranjang
    </a>

    <div class="page-heading">
        <div class="eyebrow">Modern Bakery</div>
        <h2>Selesaikan Pesananmu</h2>
        <p>Lengkapi data pelanggan dan pilih metode pembayaran.</p>
    </div>

    @if($errors->any())
        <div class="alert">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form
        action="{{ route('online.checkout.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <!-- DATA PELANGGAN -->
        <div class="card">
            <h2>Data Pelanggan</h2>

            <label>Nama lengkap</label>
            <input
                type="text"
                name="nama_pelanggan"
                value="{{ old('nama_pelanggan') }}"
                required
                maxlength="255"
            >

            <label>Nomor WhatsApp</label>
            <input
                type="tel"
                name="no_telepon"
                value="{{ old('no_telepon') }}"
                required
                maxlength="20"
            >

            <label>Alamat lengkap pengiriman</label>
            <textarea name="alamat" required>{{ old('alamat') }}</textarea>

            <label>Catatan pesanan (opsional)</label>
            <textarea name="catatan">{{ old('catatan') }}</textarea>
        </div>

        <!-- RINGKASAN PESANAN -->
        <div class="card">
            <h2>Ringkasan Pesanan</h2>

            @foreach($products as $product)
                <div class="total-line">
                    <p>
                        {{ $product->nama_produk }}
                        × {{ $cart[$product->id]['jumlah'] }}
                    </p>

                    <p>
                        Rp{{ number_format(
                            $product->harga * $cart[$product->id]['jumlah'],
                            0, ',', '.'
                        ) }}
                    </p>
                </div>
            @endforeach

            <hr class="total-separator">

            <p class="total-label">Total pembayaran</p>

            <p class="total">
                Rp{{ number_format($total, 0, ',', '.') }}
            </p>
        </div>

        <!-- METODE PEMBAYARAN -->
        <div class="card">
            <h2>Metode Pembayaran</h2>

            <p class="payment-intro">
                Silakan pilih metode pembayaran yang ingin digunakan.
            </p>

            <div class="payment-option">
                <input
                    type="radio"
                    id="qris"
                    name="metode_bayar"
                    value="QRIS"
                    {{ old('metode_bayar') == 'QRIS' ? 'checked' : '' }}
                    required
                >

                <label for="qris">
                    <div class="payment-title">QRIS Toko</div>
                    <div class="payment-description">
                        Pembayaran melalui scan QRIS Modern Bakery.
                    </div>
                </label>
            </div>

            <div id="qris-detail" class="payment-detail">
                <div class="qris-placeholder">
                    <div class="qr-icon">▦</div>
                    <p><strong>QRIS Modern Bakery</strong></p>
                    <p>Gambar QRIS toko akan ditampilkan di sini.</p>
                    <small>
                        Silakan scan QRIS setelah gambar resmi toko tersedia.
                    </small>
                </div>
            </div>

            <div class="payment-option">
                <input
                    type="radio"
                    id="transfer"
                    name="metode_bayar"
                    value="Transfer"
                    {{ old('metode_bayar', 'Transfer') == 'Transfer' ? 'checked' : '' }}
                    required
                >

                <label for="transfer">
                    <div class="payment-title">Transfer Bank</div>
                    <div class="payment-description">
                        Transfer langsung ke rekening bank Modern Bakery.
                    </div>
                </label>
            </div>

            <div id="transfer-detail" class="payment-detail">
                <div class="rekening">
                    Bank: <strong>SeaBank</strong><br>
                    Atas nama: <strong>Tsamaniyah Asfa Tazkiyah</strong><br>
                    Nomor rekening: <strong>901194291965</strong>
                </div>
            </div>

            <!-- BUKTI PEMBAYARAN -->
            <label>Upload bukti pembayaran</label>

            <input
                type="file"
                name="bukti_transfer"
                accept=".jpg,.jpeg,.png,.webp"
                required
            >

            <small class="upload-info">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                Pastikan bukti pembayaran terlihat jelas.
            </small>

            <button type="submit" class="submit-button">
                Kirim Pesanan dan Bukti Pembayaran
            </button>
        </div>

    </form>

</main>

<footer>
    <strong>MODERN BAKERY</strong>
    <p>Freshly Baked, Made with Love.</p>
    <p>© {{ date('Y') }} Modern Bakery. All Rights Reserved.</p>
</footer>

<script>
    const paymentRadios = document.querySelectorAll(
        'input[name="metode_bayar"]'
    );

    const qrisDetail = document.getElementById('qris-detail');
    const transferDetail = document.getElementById('transfer-detail');

    function updatePaymentDetail() {
        const selected = document.querySelector(
            'input[name="metode_bayar"]:checked'
        );

        qrisDetail.classList.remove('active');
        transferDetail.classList.remove('active');

        if (!selected) return;

        if (selected.value === 'QRIS') {
            qrisDetail.classList.add('active');
        } else if (selected.value === 'Transfer') {
            transferDetail.classList.add('active');
        }
    }

    paymentRadios.forEach(radio => {
        radio.addEventListener('change', updatePaymentDetail);
    });

    updatePaymentDetail();
</script>

</body>
</html>
