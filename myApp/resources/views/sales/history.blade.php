@extends('layouts.admin')

@section('title', 'Riwayat Penjualan')

@push('styles')
<style>
    .sales-history {
        max-width: 1200px;
        margin: 0 auto;
    }

    .sales-history .page-heading {
        margin-bottom: 24px;
    }

    .sales-history h1 {
        margin: 0 0 8px;
        font: 30px Georgia, serif;
        color: var(--dark);
    }

    .sales-history .subtitle {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
        line-height: 1.6;
    }

    .sales-history .table-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
    }

    .sales-history .card-heading {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
    }

    .sales-history .card-heading strong {
        display: block;
        color: var(--dark);
        margin-bottom: 5px;
    }

    .sales-history .card-heading small {
        color: var(--muted);
    }

    .sales-history .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .sales-history table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .sales-history th,
    .sales-history td {
        padding: 15px 16px;
        border-bottom: 1px solid var(--border);
        text-align: left;
        font-size: 13px;
        white-space: nowrap;
    }

    .sales-history th {
        background: #fcfaf7;
        color: var(--maroon);
        font-weight: bold;
        font-size: 12px;
    }

    .sales-history td {
        color: var(--text);
    }

    .sales-history tbody tr:hover {
        background: #fffdf9;
    }

    .sales-history tbody tr:last-child td {
        border-bottom: none;
    }

    .sales-history .transaction-number {
        font-weight: bold;
        color: var(--maroon);
    }

    .sales-history .total-price {
        font-weight: bold;
        color: var(--dark);
    }

    .sales-history .status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .sales-history .status-success {
        background: #e3f5e9;
        color: #2e7d32;
    }

    .sales-history .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .sales-history .status-failed {
        background: #fbe8e6;
        color: #a12b24;
    }

    .sales-history .action-links {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sales-history .action {
        color: var(--maroon);
        text-decoration: none;
        font-size: 12px;
        font-weight: bold;
    }

    .sales-history .action:hover {
        color: var(--red);
        text-decoration: underline;
    }

    .sales-history .empty {
        text-align: center;
        padding: 45px 20px;
        color: var(--muted);
    }

    @media (max-width: 600px) {
        .sales-history h1 {
            font-size: 26px;
        }

        .sales-history .card-heading {
            padding: 17px;
        }
    }
</style>
@endpush

@section('content')
<div class="sales-history">

    <div class="page-heading">
        <h1>Riwayat Penjualan</h1>
        <p class="subtitle">
            Daftar transaksi yang sudah dilakukan di Modern Bakery.
        </p>
    </div>

    <div class="table-card">

        <div class="card-heading">
            <strong>Daftar Transaksi</strong>
            <small>
                Berikut adalah seluruh transaksi penjualan yang tercatat.
            </small>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Kasir / Pelanggan</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($sales as $sale)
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

                        <tr>
                            <td class="transaction-number">
                                TRX-{{ str_pad($sale->id, 4, '0', STR_PAD_LEFT) }}
                            </td>

                            <td>
                                {{ $sale->tanggal?->format('d-m-Y H:i') ?? '-' }}
                            </td>

                            <td>
                                {{ $sale->user?->nama ?? ($sale->nama_pelanggan ?: 'Pelanggan umum') }}
                            </td>

                            <td class="total-price">
                                Rp {{ number_format($sale->total, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $sale->metode_bayar ?? '-' }}
                            </td>

                            <td>
                                @if ($statusClass)
                                    <span class="status {{ $statusClass }}">
                                        {{ $sale->status }}
                                    </span>
                                @else
                                    {{ $sale->status ?? '-' }}
                                @endif
                            </td>

                            <td>
                                <div class="action-links">
                                    <a
                                        class="action"
                                        href="{{ route('admin.sales.show', $sale) }}"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        class="action"
                                        href="{{ route('admin.sales.receipt', $sale) }}"
                                    >
                                        Struk
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
