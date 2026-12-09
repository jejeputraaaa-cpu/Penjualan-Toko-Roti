<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Modern Bakery</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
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
}
.customer-nav {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.customer-nav a {
    display: inline-block;
    color: white;
    text-decoration: none;
    background: #a94c3b;
    padding: 11px 17px;
    border-radius: 8px;
    font-size: 14px;
    transition: 0.2s;
}

.customer-nav a:hover {
    background: #c36a55;
}

              

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            max-width: 950px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h2 {
            margin-bottom: 25px;
        }

        .alert {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .success {
            background: #d8f3dc;
            color: #176b35;
        }

        .error {
            background: #ffe0e0;
            color: #a12626;
        }

        .item {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000010;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .item-info h3 {
            margin-bottom: 8px;
        }

        .item-info p {
            color: #8b5547;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        input {
            width: 75px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        button, .btn {
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }

        .update {
            background: #7c302c;
            color: white;
        }

        .delete {
            background: #f5dddd;
            color: #a12626;
        }

        .summary {
            background: white;
            padding: 25px;
            margin-top: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000010;
        }

        .total {
            font-size: 23px;
            font-weight: bold;
            color: #a33e32;
            margin: 15px 0;
        }

        .checkout {
            display: block;
            text-align: center;
            background: #7c302c;
            color: white;
            padding: 14px;
            border-radius: 8px;
            text-decoration: none;
            margin-top: 15px;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #7c302c;
            text-decoration: none;
        }

        .empty {
            text-align: center;
            background: white;
            padding: 45px 20px;
            border-radius: 12px;
        }

        .empty a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background: #7c302c;
            color: white;
            border-radius: 8px;
            text-decoration: none;
        }

        @media(max-width: 600px) {
            .item {
                align-items: flex-start;
            }

            .actions {
                width: 100%;
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>


<header>
    <h1>🥐MODERN BAKERY</h1>

    <nav class="customer-nav">
        <a href="{{ route('home') }}">⌂ Beranda</a>
        <a href="{{ route('online.index') }}">← Kembali Belanja</a>
    </nav>
</header>


<main class="container">

    <h2>🛒 Keranjang Belanja</h2>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if($products->count() > 0)

        @foreach($products as $product)

            @php
                $jumlah = $cart[$product->id]['jumlah'] ?? 0;
                $subtotal = $product->harga * $jumlah;
            @endphp

            <div class="item">

                <div class="item-info">
                    <h3>{{ $product->nama_produk }}</h3>

                    <p>
                        Rp{{ number_format($product->harga, 0, ',', '.') }}
                        × {{ $jumlah }}
                    </p>

                    <strong>
                        Subtotal:
                        Rp{{ number_format($subtotal, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="actions">

                    <form action="{{ route('online.cart.update', $product->id) }}" method="POST">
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

                        <button type="submit" class="update">
                            Perbarui
                        </button>
                    </form>

                    <form action="{{ route('online.cart.remove', $product->id) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="delete">
                            Hapus
                        </button>
                    </form>

                </div>

            </div>

        @endforeach

        <div class="summary">

            <h3>Total Belanja</h3>

            <p class="total">
                Rp{{ number_format($total, 0, ',', '.') }}
            </p>

            <p>Pastikan jumlah dan produk pesananmu sudah benar.</p>

            <a href="{{ route('online.checkout') }}" class="checkout">
                Lanjut Checkout
            </a>

        </div>

    @else

        <div class="empty">
            <h3>Keranjang Masih Kosong</h3>
            <p>Yuk, pilih roti favoritmu terlebih dahulu.</p>

            <a href="{{ route('online.index') }}">
                Mulai Belanja
            </a>
        </div>

    @endif

    <a href="{{ route('online.index') }}" class="back">
        ← Kembali ke Katalog
    </a>

</main>

</body>
</html>
