@extends('layouts.admin')

@section('title', 'Detail Penjualan')

@push('styles')
<style>
    .sales-detail {
        max-width: 1050px;
        margin: 0 auto;
    }

    .sales-detail .page-heading {
        margin-bottom: 24px;
    }

    .sales-detail h1 {
        margin: 0 0 8px;
        font: 30px Georgia, serif;
        color: var(--dark);
    }

    .sales-detail .subtitle {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
    }

    .sales-detail .detail-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 20px;
    }

    .sales-detail .section-title {
        font: 22px Georgia, serif;
        color: var(--dark);
        margin: 0 0 20px;
    }

    .sales-detail .transaction-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .sales-detail .info-item {
        font-size: 12px;
        color: var(--muted);
    }

    .sales-detail .info-item strong {
        display: block;
        margin-top: 6px;
        font-size: 14px;
        color: var(--dark);
    }

    .sales-detail .transaction-number {
        color: var(--maroon) !important;
    }

    .sales-detail .status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .sales-detail .status-success {
        background: #e3f5e9;
        color: #2e7d32;
    }

    .sales-detail .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .sales-detail .status-failed {
        background: #fbe8e6;
        color: #a12b24;
    }

    .sales-detail .table-wrapper {
        overflow-x: auto;
    }

    .sales-detail table {
        width: 100%;
        border-collapse: collapse;
        min-width: 550px;
    }

    .sales-detail th,
    .sales-detail td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid var(--border);
        font-size: 13px;
    }

    .sales-detail th {
        background: #fcfaf7;
        color: var(--maroon);
        font-size: 12px;
    }

    .sales-detail td {
        color: var(--text);
    }

    .sales-detail tbody tr:last-child td {
        border-bottom: none;
    }

    .sales-detail .number {
        text-align: right;
        white-space: nowrap;
    }

    .sales-detail .total-area {
        display: flex;
        justify-content: flex-end;
        padding-top: 20px;
        border-top: 1px solid var(--border);
        margin-top: 10px;
    }

    .sales-detail .total-box {
        min-width: 250px;
        text-align: right;
    }

    .sales-detail .total-label {
        color: var(--muted);
        font-size: 13px;
        margin-bottom: 6px;
    }

    .sales-detail .total-value {
        font-size: 25px;
        font-weight: bold;
        color: var(--maroon);
    }

    .sales-detail .action-bar {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 22px;
    }

    .sales-detail .action-group {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .sales-detail .btn {
        display: inline-block;
        padding: 12px 17px;
        border-radius: 8px;
        font: bold 13px Arial, sans-serif;
        text-decoration: none;
        border: 0;
        cursor: pointer;
    }

    .sales-detail .btn-back {
        background: white;
        color: var(--maroon);
        border: 1px solid var(--border);
    }

    .sales-detail .btn-primary {
        background: var(--maroon);
        color: white;
    }

    .sales-detail .btn-primary:hover {
        background: var(--red);
    }

    @media(max-width: 600px) {
        .sales-detail .detail-card {
            padding: 18px;
        }

        .sales-detail .transaction-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .sales-detail .action-bar {
            flex-direction: column;
        }

        .sales-detail .action-group,
        .sales-detail .btn {
            width: 100%;
            text-align: center;
        }

        .sales-detail h1 {
            font-size: 26px;
        }
    }
</style>
@endpush

@section('content')
<div class="sales-detail">

    <div class="page-heading">
        <h1>Detail Penjualan</h1>
        <p class="subtitle">
            Informasi lengkap transaksi penjualan Modern Bakery.
        </p>
    </div>

    @php
        $status = strtolower($sale->status ?? '');

        $statusClass = in_array($status, ['selesai', 'success', 'berhasil'])
            ? 'status-success'
            : (in_array($status, ['menunggu', 'pending', 'diproses'])
                ? 'status-pending'
                : (in_array($status, ['gagal', 'ditolak', 'dibatalkan', 'failed'])
                    ? 'status-failed'
                    : ''));
    @endphp

    <div class="detail-card">

        <h2 class="section-title">Informasi Transaksi</h2>

        <div class="transaction-grid">

            <div class="info-item">
                No. Transaksi
                <strong class="transaction-number">
                    TRX-{{ str_pad($sale->id, 4, '0', STR_PAD_LEFT) }}
                </strong>
            </div>

            <div class="info-item">
                Tanggal Transaksi
                <strong>
                    {{ $sale->tanggal?->format('d-m-Y H:i') ?? '-' }}
                </strong>
            </div>

            <div class="info-item">
                Kasir / Pelanggan
                <strong>
                    {{ $sale->user?->nama ?? ($sale->nama_pelanggan ?: 'Pelanggan umum') }}
                </strong>
            </div>

            <div class="info-item">
                Metode Pembayaran
                <strong>{{ $sale->metode_bayar ?? '-' }}</strong>
            </div>

            <div class="info-item">
                Status Transaksi
                <strong>
                    @if ($statusClass)
                        <span class="status {{ $statusClass }}">
                            {{ $sale->status }}
                        </span>
                    @else
                        {{ $sale->status ?? '-' }}
                    @endif
                </strong>
            </div>

        </div>
    </div>

    <div class="detail-card">

        <h2 class="section-title">Produk yang Dibeli</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="number">Harga</th>
                        <th class="number">Jumlah</th>
                        <th class="number">Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($sale->saleDetails as $detail)
                        <tr>
                            <td>
                                {{ $detail->product?->nama_produk ?? 'Produk tidak tersedia' }}
                            </td>

                            <td class="number">
                                Rp {{ number_format($detail->harga, 0, ',', '.') }}
                            </td>

                            <td class="number">
                                {{ $detail->jumlah }}
                            </td>

                            <td class="number">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; color:var(--muted);">
                                Tidak ada detail produk pada transaksi ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="total-area">
            <div class="total-box">
                <div class="total-label">Total Pembayaran</div>
                <div class="total-value">
                    Rp {{ number_format($sale->total, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="action-bar">

            <a
                href="{{ route('admin.sales.history') }}"
                class="btn btn-back"
            >
                ← Kembali ke Riwayat
            </a>

            <div class="action-group">
                <a
                    href="{{ route('admin.sales.receipt', $sale) }}"
                    class="btn btn-primary"
                >
                    🧾 Lihat / Cetak Struk
                </a>
            </div>

        </div>
    </div>

</div>
@endsection
