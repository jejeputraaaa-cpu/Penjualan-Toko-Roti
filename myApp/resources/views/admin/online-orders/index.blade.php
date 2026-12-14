@extends('layouts.admin')

@section('title', 'Pesanan Online')

@push('styles')
<style>
    .orders-page {
        width: 100%;
    }

    .page-heading {
        margin-bottom: 25px;
    }

    .page-heading h2 {
        color: var(--dark);
        font-size: 24px;
        margin: 0 0 7px;
    }

    .page-heading p {
        color: var(--muted);
        font-size: 14px;
        margin: 0;
    }

    .order-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 13px;
        padding: 24px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(50, 19, 22, .04);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 15px;
        padding-bottom: 17px;
        margin-bottom: 20px;
        border-bottom: 1px solid var(--border);
    }

    .order-number {
        color: var(--dark);
        font-size: 17px;
        font-weight: 700;
    }

    .order-date {
        color: var(--muted);
        font-size: 13px;
        margin-top: 6px;
    }

    .status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        background: #fff3d6;
        color: #875900;
        font-size: 12px;
        font-weight: 700;
    }

    .status-success {
        background: #e5f5e9;
        color: #287a46;
    }

    .status-rejected {
        background: #fde8e8;
        color: #b83232;
    }

    .details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
        margin-bottom: 22px;
    }

    .section {
        min-width: 0;
        margin-bottom: 20px;
    }

    .section h3 {
        color: var(--maroon);
        font-size: 15px;
        margin: 0 0 13px;
    }

    .section p {
        color: var(--text);
        font-size: 13px;
        line-height: 1.7;
        margin: 7px 0;
        overflow-wrap: anywhere;
    }

    .section p strong {
        color: var(--dark);
    }

    .proof {
        display: inline-block;
        margin-top: 9px;
        color: var(--red);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .proof:hover {
        text-decoration: underline;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid var(--border);
        border-radius: 9px;
    }

    .products {
        width: 100%;
        min-width: 550px;
        border-collapse: collapse;
    }

    .products th,
    .products td {
        padding: 12px 14px;
        border-bottom: 1px solid var(--border);
        text-align: left;
        font-size: 13px;
    }

    .products th {
        background: var(--cream);
        color: var(--maroon);
        font-weight: 700;
    }

    .products td {
        color: var(--text);
    }

    .products tr:last-child td {
        border-bottom: none;
    }

    .total {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        align-items: center;
        margin-top: 18px;
        color: var(--dark);
        font-size: 17px;
        font-weight: 700;
    }

    .total-value {
        color: var(--maroon);
    }

    .order-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 18px;
        margin-top: 20px;
        border-top: 1px solid var(--border);
    }

    .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 11px 17px;
        border: none;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: .2s;
    }

    .btn-verify {
        background: #287a46;
        color: #fff;
    }

    .btn-verify:hover {
        background: #20643a;
    }

    .btn-reject {
        background: #b83232;
        color: #fff;
    }

    .btn-reject:hover {
        background: #982727;
    }

    .processed {
        margin-top: 20px;
        padding: 13px 16px;
        background: var(--cream);
        border-radius: 8px;
        color: var(--maroon);
        font-size: 13px;
        font-weight: 600;
    }

    .empty {
        background: #fff;
        padding: 55px 20px;
        border: 1px solid var(--border);
        border-radius: 13px;
        text-align: center;
    }

    .empty h3 {
        color: var(--dark);
        margin: 0 0 10px;
    }

    .empty p {
        color: var(--muted);
        font-size: 14px;
        margin: 0;
    }

    @media (max-width: 700px) {
        .details {
            grid-template-columns: 1fr;
            gap: 5px;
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
            padding: 17px;
        }

        .total {
            flex-wrap: wrap;
            font-size: 15px;
        }
    }
</style>
@endpush

@section('content')
<div class="orders-page">

    <div class="page-heading">
        <h2>Notifikasi Pesanan Online</h2>
        <p>Daftar pesanan pelanggan Modern Bakery.</p>
    </div>

    @if (session('success'))
        <div class="notice success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="notice error">{{ session('error') }}</div>
    @endif

    @forelse ($orders as $order)

        <div class="order-card">

            {{-- Header Pesanan --}}
            <div class="order-header">
                <div>
                    <div class="order-number">
                        Pesanan #{{ $order->id }}
                    </div>

                    <div class="order-date">
                        {{ $order->tanggal
                            ? $order->tanggal->format('d-m-Y H:i')
                            : '-' }}
                    </div>
                </div>

                @php
                    $status = $order->status_pembayaran ?? 'Belum ada status';

                    $statusClass = match ($status) {
                        'Lunas', 'Terverifikasi', 'Selesai' => 'status-success',
                        'Ditolak' => 'status-rejected',
                        default => '',
                    };
                @endphp

                <span class="status {{ $statusClass }}">
                    {{ $status }}
                </span>
            </div>

            {{-- Informasi Pelanggan dan Pembayaran --}}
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
                        {{ $order->metode_bayar ?? '-' }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        {{ $order->status_pembayaran ?? '-' }}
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

            {{-- Daftar Produk --}}
            <div class="section">
                <h3>Produk yang Dipesan</h3>

                <div class="table-wrapper">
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
                </div>

                <div class="total">
                    <span>Total Pesanan:</span>
                    <span class="total-value">
                        Rp{{ number_format((float) $order->total, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            @if ($order->status_pembayaran === 'Menunggu Verifikasi')

                <div class="order-actions">

                    <form method="POST"
                          action="{{ route('admin.orders.verify', $order->id) }}"
                          onsubmit="return confirm('Yakin pembayaran pesanan ini sudah diterima?')">
                        @csrf

                        <button type="submit" class="btn btn-verify">
                            Verifikasi Pembayaran
                        </button>
                    </form>

                    <form method="POST"
                          action="{{ route('admin.orders.reject', $order->id) }}"
                          onsubmit="return confirm('Yakin menolak pesanan ini? Stok produk akan dikembalikan.')">
                        @csrf

                        <button type="submit" class="btn btn-reject">
                            Tolak Pesanan
                        </button>
                    </form>

                </div>

            @else

                <div class="processed">
                    Pesanan sudah diproses:
                    {{ $order->status_pembayaran }}
                </div>

            @endif

        </div>

    @empty

        <div class="empty">
            <h3>Belum Ada Pesanan Online</h3>
            <p>Pesanan pelanggan yang masuk akan tampil di halaman ini.</p>
        </div>

    @endforelse

</div>
@endsection
