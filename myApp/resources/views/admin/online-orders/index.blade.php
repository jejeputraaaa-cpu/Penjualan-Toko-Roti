<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Online - Modern Bakery</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            background: #f5f2ef;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0;
            color: #713c32;
        }

        .back {
            display: inline-block;
            padding: 11px 18px;
            border-radius: 8px;
            background: #713c32;
            color: white;
            text-decoration: none;
        }

        .notice {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .notice.success {
            background: #e7f6e9;
            color: #276738;
        }

        .notice.error {
            background: #f9e1df;
            color: #a12b24;
        }

        .order-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,.06);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #fff0cc;
            color: #875900;
            font-size: 13px;
            font-weight: bold;
        }

        .details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 18px;
        }

        .section {
            margin-bottom: 15px;
        }

        .section h3 {
            color: #713c32;
            margin-bottom: 10px;
        }

        .section p {
            margin: 7px 0;
            line-height: 1.5;
        }

        .products {
            width: 100%;
            border-collapse: collapse;
        }

        .products th, .products td {
            padding: 9px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        .products th {
            background: #faf5f2;
        }

        .total {
            font-size: 19px;
            font-weight: bold;
            color: #713c32;
            margin-top: 15px;
        }

        .proof {
            display: inline-block;
            margin-top: 8px;
            color: #9a4939;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            color: #777;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .order-card {
                padding: 15px;
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <div>
            <h1>Notifikasi Pesanan Online</h1>
            <p>Daftar pesanan pelanggan Modern Bakery</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="back">
            Kembali ke Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="notice success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="notice error">{{ session('error') }}</div>
    @endif

    @forelse ($orders as $order)
        <div class="order-card">

            <div class="order-header">
                <div>
                    <strong>Pesanan #{{ $order->id }}</strong>
                    <p>
                        {{ $order->tanggal
                            ? $order->tanggal->format('d-m-Y H:i')
                            : '-' }}
                    </p>
                </div>

                <span class="status">
                    {{ $order->status_pembayaran ?? 'Belum ada status' }}
                </span>
            </div>

            <div class="details">

                <div class="section">
                    <h3>Data Pelanggan</h3>

                    <p>
                        <strong>Nama:</strong>
                        {{ $order->nama_pelanggan ?? '-' }}
                    </p>

                    <p>
                        <strong>WhatsApp:</strong>
                        {{ $order->no_telepon ?? '-' }}
                    </p>

                    <p>
                        <strong>Alamat:</strong>
                        {{ $order->alamat ?? '-' }}
                    </p>

                    <p>
                        <strong>Catatan:</strong>
                        {{ $order->catatan ?: '-' }}
                    </p>
                </div>

                <div class="section">
                    <h3>Informasi Pembayaran</h3>

                    <p>
                        <strong>Metode:</strong>
                        {{ $order->metode_bayar }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        {{ $order->status_pembayaran }}
                    </p>

                    @if ($order->bukti_transfer)
                        <a class="proof"
                           href="{{ route('admin.orders.proof', $order->id) }}"
                           target="_blank">
                            Lihat Bukti Transfer
                        </a>
                    @else
                        <p>Bukti transfer belum tersedia.</p>
                    @endif
                </div>

            </div>

            <div class="section">
                <h3>Produk yang Dipesan</h3>

                <table class="products">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($order->saleDetails as $detail)
                            <tr>
                                <td>
                                    {{ $detail->product->nama_produk ?? 'Produk tidak tersedia' }}
                                </td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>
                                    Rp{{ number_format((float) $detail->harga, 0, ',', '.') }}
                                </td>
                                <td>
                                    Rp{{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="total">
                    Total:
                    Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                </div>
            </div>

@if ($order->status_pembayaran === 'Menunggu Verifikasi')
    <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 20px;">

        <form method="POST"
              action="{{ route('admin.orders.verify', $order->id) }}"
              onsubmit="return confirm('Yakin pembayaran pesanan ini sudah diterima?')">
            @csrf
            <button type="submit"
                    style="background: #287a46; color: white; border: none; padding: 11px 18px; border-radius: 6px; cursor: pointer;">
                Verifikasi Pembayaran
            </button>
        </form>

        <form method="POST"
              action="{{ route('admin.orders.reject', $order->id) }}"
              onsubmit="return confirm('Yakin menolak pesanan ini? Stok produk akan dikembalikan.')">
            @csrf
            <button type="submit"
                    style="background: #b83232; color: white; border: none; padding: 11px 18px; border-radius: 6px; cursor: pointer;">
                Tolak Pesanan
            </button>
        </form>

    </div>
@else
    <p style="margin-top: 20px; font-weight: bold;">
        Pesanan sudah diproses: {{ $order->status_pembayaran }}
    </p>
@endif

        </div>
    @empty
        <div class="empty">
            <h3>Belum Ada Pesanan Online</h3>
            <p>Pesanan pelanggan yang masuk akan tampil di halaman ini.</p>
        </div>
    @endforelse

</div>
</body>
</html>
