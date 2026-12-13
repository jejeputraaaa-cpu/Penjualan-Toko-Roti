@extends('layouts.admin')

@section('title', 'Struk Penjualan')

@push('styles')
<style>
    .receipt-page {
        max-width: 850px;
        margin: 0 auto;
    }

    .receipt-page .page-heading {
        margin-bottom: 22px;
    }

    .receipt-page .page-heading h1 {
        margin: 0 0 8px;
        font: 30px Georgia, serif;
        color: var(--dark);
    }

    .receipt-page .page-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
    }

    .receipt-page .receipt {
        width: 100%;
        max-width: 380px;
        margin: 0 auto;
        padding: 25px;
        background: white;
        color: #222;
        border: 1px solid var(--border);
        box-shadow: 0 3px 15px rgba(0,0,0,.05);
        font-family: Arial, sans-serif;
    }

    .receipt-page .center {
        text-align: center;
    }

    .receipt-page .center h2 {
        font-family: Georgia, serif;
        color: var(--maroon);
        margin: 0 0 5px;
        font-size: 23px;
    }

    .receipt-page .center p {
        margin: 5px 0;
        font-size: 13px;
    }

    .receipt-page .receipt hr {
        border: none;
        border-top: 1px dashed #999;
        margin: 17px 0;
    }

    .receipt-page .receipt-info {
        font-size: 12px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .receipt-page .receipt table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .receipt-page .receipt td {
        padding: 5px 0;
        vertical-align: top;
    }

    .receipt-page .right {
        text-align: right;
        white-space: nowrap;
    }

    .receipt-page .total {
        font-size: 15px;
        font-weight: bold;
    }

    .receipt-page .thank-you {
        font-size: 13px;
        line-height: 1.6;
    }

    .receipt-page .receipt-actions {
        max-width: 380px;
        margin: 20px auto;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .receipt-page .btn {
        display: block;
        width: 100%;
        padding: 13px;
        border: 0;
        border-radius: 8px;
        font-weight: bold;
        font-size: 13px;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
    }

    .receipt-page .btn-primary {
        background: var(--maroon);
        color: white;
    }

    .receipt-page .btn-primary:hover {
        background: var(--red);
    }

    .receipt-page .btn-secondary {
        background: white;
        color: var(--maroon);
        border: 1px solid var(--border);
    }

    @media print {
        @page {
            size: 80mm auto;
            margin: 4mm;
        }

        html,
        body {
            background: white !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        body * {
            visibility: hidden !important;
        }

        .receipt-page,
        .receipt-page .receipt,
        .receipt-page .receipt * {
            visibility: visible !important;
        }

        .sidebar,
        .topbar,
        .receipt-page .page-heading,
        .receipt-page .receipt-actions {
            display: none !important;
        }

        .layout,
        .main,
        .content,
        .receipt-page {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            min-height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
        }

        .receipt-page .receipt {
            position: absolute;
            top: 0;
            left: 0;
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            box-shadow: none !important;
        }
    }

    @media (max-width: 500px) {
        .receipt-page .receipt {
            padding: 18px;
        }

        .receipt-page .page-heading h1 {
            font-size: 26px;
        }
    }
</style>
@endpush

@section('content')
<div class="receipt-page">

    <div class="page-heading">
        <h1>Struk Penjualan</h1>
        <p>Pratinjau struk transaksi Modern Bakery.</p>
    </div>

    <div class="receipt">

        <div class="center">
            <h2>MODERN BAKERY</h2>
            <p>Struk Pembelian</p>
        </div>

        <hr>

        <div class="receipt-info">
            <strong>No. Transaksi:</strong>
            TRX-{{ str_pad($sale->id, 4, '0', STR_PAD_LEFT) }}

            <br>

            <strong>Tanggal:</strong>
            {{ $sale->tanggal?->format('d-m-Y H:i') ?? '-' }}

            <br>

            <strong>Kasir:</strong>
            {{ $sale->user?->nama ?? ($sale->nama_pelanggan ?: 'Pelanggan umum') }}
        </div>

        <hr>

        <table>
            @foreach ($sale->saleDetails as $detail)
                <tr>
                    <td colspan="2">
                        <strong>
                            {{ $detail->product?->nama_produk ?? 'Produk tidak tersedia' }}
                        </strong>
                    </td>
                </tr>

                <tr>
                    <td>
                        {{ $detail->jumlah }}
                        x
                        Rp{{ number_format($detail->harga, 0, ',', '.') }}
                    </td>

                    <td class="right">
                        Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </table>

        <hr>

        <table>
            <tr>
                <td>Total</td>
                <td class="right total">
                    Rp{{ number_format($sale->total, 0, ',', '.') }}
                </td>
            </tr>

            <tr>
                <td>Metode Bayar</td>
                <td class="right">
                    {{ $sale->metode_bayar ?? '-' }}
                </td>
            </tr>

            @if (session('jumlah_bayar') !== null)
                <tr>
                    <td>Bayar</td>
                    <td class="right">
                        Rp{{ number_format(session('jumlah_bayar'), 0, ',', '.') }}
                    </td>
                </tr>

                <tr>
                    <td>Kembalian</td>
                    <td class="right">
                        Rp{{ number_format(session('kembalian'), 0, ',', '.') }}
                    </td>
                </tr>
            @endif
        </table>

        <hr>

        <div class="center thank-you">
            <p>Terima kasih sudah berbelanja ❤️</p>
            <small>Modern Bakery</small>
        </div>

    </div>

    <div class="receipt-actions">

        <button
            type="button"
            class="btn btn-primary"
            onclick="window.print()"
        >
            🖨️ Cetak Struk
        </button>

        <a
            href="{{ route('admin.sales.create') }}"
            class="btn btn-secondary"
        >
            ← Kembali ke Kasir
        </a>

    </div>

</div>
@endsection
