<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Modern Bakery</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fffaf5;
            color: #3b2924;
        }
        header {
            background: #6b2929;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        .container {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 18px;
        }
        .card {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 12px #00000010;
        }
        h2 { margin-top: 0; }
        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font: inherit;
        }
        textarea { min-height: 90px; resize: vertical; }
        .rekening {
            background: #fff2e7;
            padding: 18px;
            border-radius: 9px;
            line-height: 1.8;
        }
        .rekening strong { color: #8c3029; }
        .total {
            font-size: 24px;
            font-weight: bold;
            color: #a33e32;
        }
        .alert {
            background: #ffe4e4;
            color: #a12626;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }
        button {
            width: 100%;
            border: 0;
            background: #7c302c;
            color: white;
            padding: 15px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
        }
        button:hover { background: #57201e; }
        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #7c302c;
            text-decoration: none;
        }
        small { color: #765f55; }
    </style>
</head>
<body>


<header>
    <h1>🥐MODERN BAKERY</h1>

    <nav class="customer-nav">
        <a href="{{ route('home') }}">⌂ Beranda</a>
        <a href="{{ route('online.cart') }}">← Kembali ke Keranjang</a>
    </nav>
</header>


<main class="container">

    <a href="{{ route('online.cart') }}" class="back">
        ← Kembali ke keranjang
    </a>

    @if($errors->any())
        <div class="alert">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('online.checkout') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card">
            <h2>Data Pelanggan</h2>

            <label>Nama lengkap</label>
            <input type="text" name="nama_pelanggan"
                value="{{ old('nama_pelanggan') }}" required maxlength="255">

            <label>Nomor WhatsApp</label>
            <input type="tel" name="no_telepon"
                value="{{ old('no_telepon') }}" required maxlength="20">

            <label>Alamat lengkap pengiriman</label>
            <textarea name="alamat" required>{{ old('alamat') }}</textarea>

            <label>Catatan pesanan (opsional)</label>
            <textarea name="catatan">{{ old('catatan') }}</textarea>
        </div>

        <div class="card">
            <h2>Ringkasan Pesanan</h2>

            @foreach($products as $product)
                <p>
                    {{ $product->nama_produk }}
                    × {{ $cart[$product->id]['jumlah'] }}
                </p>
            @endforeach

            <hr>

            <p>Total pembayaran</p>
            <p class="total">
                Rp{{ number_format($total, 0, ',', '.') }}
            </p>
        </div>

        <div class="card">
            <h2>Pembayaran Transfer Manual</h2>

            <div class="rekening">
                Bank: <strong>SeaBank</strong><br>
                Atas nama: <strong>Tsamaniyah Asfa Tazkiyah</strong><br>
                Nomor rekening: <strong>901194291965</strong>
            </div>

            <label>Upload bukti transfer</label>
            <input type="file" name="bukti_transfer"
                accept=".jpg,.jpeg,.png,.webp" required>

            <small>
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                Pastikan bukti transfer terlihat jelas.
            </small>

            <button type="submit">
                Kirim Pesanan dan Bukti Transfer
            </button>
        </div>

    </form>
</main>

</body>
</html>
