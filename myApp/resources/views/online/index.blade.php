<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Roti - Modern Bakery</title>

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
            flex-wrap: wrap;
            gap: 15px;
        }

        header h1 {
            font-size: 23px;
        }

        header a {
            color: white;
            text-decoration: none;
            background: #a94c3b;
            padding: 11px 17px;
            border-radius: 8px;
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

        .hero {
            padding: 55px 7%;
            background: #f4e3d3;
            text-align: center;
        }

        .hero h2 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #70554a;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 35px 20px;
        }

        .container h2 {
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

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .product {
            background: white;
            border-radius: 13px;
            overflow: hidden;
            box-shadow: 0 3px 13px #00000012;
            border: 1px solid #eee3da;
        }

        .product img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background: #f3e8df;
        }

        .no-image {
            height: 190px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f3e8df;
            font-size: 55px;
        }

        .product-content {
            padding: 18px;
        }

        .product h3 {
            margin-bottom: 8px;
        }

        .category {
            color: #967568;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .price {
            color: #a33e32;
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .stock {
            font-size: 13px;
            color: #53734d;
            margin-bottom: 15px;
        }

        form {
            display: flex;
            gap: 8px;
        }

        input {
            width: 65px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        button {
            flex: 1;
            background: #7c302c;
            color: white;
            border: none;
            border-radius: 7px;
            padding: 10px;
            cursor: pointer;
        }

        button:hover {
            background: #57201e;
        }

        .empty {
            text-align: center;
            padding: 45px;
            background: white;
            border-radius: 12px;
        }

        footer {
            text-align: center;
            padding: 25px;
            background: #3d2522;
            color: white;
            margin-top: 40px;
        }

        @media(max-width: 600px) {
            .hero h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>🥐MODERN BAKERY</h1>

    <nav class="customer-nav">
        <a href="{{ route('home') }}">⌂ Beranda</a>
        <a href="{{ route('online.cart') }}">🛒 Keranjang</a>
    </nav>
</header>


<section class="hero">
    <h2>Roti Favoritmu, Tinggal Pesan!</h2>
    <p>Pilih roti kesukaanmu dan pesan langsung tanpa perlu membuat akun.</p>
</section>

<main class="container">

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

    <h2>Menu Roti Kami</h2>

    @if($products->count() > 0)

        <div class="products">

            @foreach($products as $product)

                <article class="product">

                    @if($product->foto_produk)
                        <img
                            src="{{ asset('storage/' . $product->foto_produk) }}"
                            alt="{{ $product->nama_produk }}"
                        >
                    @else
                        <div class="no-image">🥐</div>
                    @endif

                    <div class="product-content">

                        <h3>{{ $product->nama_produk }}</h3>

                        <p class="category">
                            {{ $product->kategori }}
                        </p>

                        <p class="price">
                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                        </p>

                        <p class="stock">
                            Stok tersedia: {{ $product->stock->jumlah }}
                        </p>

                        <form action="{{ route('online.cart.add') }}" method="POST">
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

                            <button type="submit">Tambah 🛒</button>
                        </form>

                    </div>
                </article>

            @endforeach

        </div>

    @else

        <div class="empty">
            <h3>Belum Ada Produk Tersedia</h3>
            <p>Silakan cek kembali nanti.</p>
        </div>

    @endif

</main>

<footer>
    &copy; {{ date('Y') }} Modern Bakery. Semua Hak Dilindungi.
</footer>

</body>
</html>
