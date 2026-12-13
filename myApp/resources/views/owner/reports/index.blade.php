@extends(auth()->user()->role === 'owner' ? 'layouts.owner' : 'layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page-heading', 'Laporan Penjualan')

@push('styles')
<style>
    .report-heading { margin-bottom: 24px; }
    .report-heading h2 {
        margin: 0 0 7px;
        color: var(--dark);
        font-size: 24px;
    }
    .report-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
    }

    .filter-box, .report-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .filter-form {
        display: flex;
        flex-wrap: wrap;
        align-items: end;
        gap: 13px;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .filter-group label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
    }

    .filter-group input {
        padding: 11px;
        border: 1px solid var(--border);
        border-radius: 7px;
        font-family: inherit;
    }

    .report-btn {
        display: inline-block;
        padding: 11px 16px;
        border: none;
        border-radius: 7px;
        background: var(--maroon);
        color: white;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .report-btn:hover { background: var(--red); }

    .report-btn.reset {
        background: #eee8e1;
        color: var(--text);
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 22px;
    }

    .summary-card {
        padding: 22px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    .summary-label {
        color: var(--muted);
        font-size: 13px;
        margin-bottom: 12px;
    }

    .summary-value {
        color: var(--maroon);
        font-size: 23px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .report-card h3 {
        margin: 0 0 18px;
        color: var(--dark);
        font-size: 18px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .report-table th,
    .report-table td {
        padding: 13px 12px;
        border-bottom: 1px solid var(--border);
        text-align: left;
        vertical-align: top;
        font-size: 13px;
    }

    .report-table th {
        background: var(--cream);
        color: var(--maroon);
    }

    .report-table td { color: var(--text); }

    .product-line { margin-bottom: 5px; }

    .empty-row {
        padding: 25px !important;
        text-align: center !important;
        color: var(--muted) !important;
    }

    .pagination { margin-top: 20px; }

    .pagination nav > div:first-child { margin-bottom: 10px; }

    @media(max-width: 750px) {
        .summary-grid { grid-template-columns: 1fr; }
        .filter-form { align-items: stretch; }
        .filter-group { width: 100%; }
        .filter-group input { width: 100%; }
    }
</style>
@endpush

@section('content')
<div class="report-heading">
    <h2>Laporan Penjualan</h2>
    <p>Ringkasan dan riwayat transaksi Modern Bakery.</p>
</div>

@php
    $reportRoute = auth()->user()->role === 'owner'
        ? route('owner.reports')
        : route('admin.reports');
@endphp

<div class="filter-box">
    <form action="{{ $reportRoute }}" method="GET" class="filter-form">
        <div class="filter-group">
            <label for="tanggal_mulai">Dari tanggal</label>
            <input
                type="date"
                id="tanggal_mulai"
                name="tanggal_mulai"
                value="{{ $filters['tanggal_mulai'] ?? '' }}"
            >
        </div>

        <div class="filter-group">
            <label for="tanggal_akhir">Sampai tanggal</label>
            <input
                type="date"
                id="tanggal_akhir"
                name="tanggal_akhir"
                value="{{ $filters['tanggal_akhir'] ?? '' }}"
            >
        </div>

        <button type="submit" class="report-btn">Terapkan Filter</button>

        <a href="{{ $reportRoute }}" class="report-btn reset">Reset</a>
    </form>
</div>

<div class="summary-grid">
    <div class="summary-card">
        <div class="summary-label">Total Omzet</div>
        <div class="summary-value">
            Rp {{ number_format((float) $totalOmzet, 0, ',', '.') }}
        </div>
    </div>

    <div class="summary-card">
        <div class="summary-label">Jumlah Transaksi</div>
        <div class="summary-value">
            {{ number_format($jumlahTransaksi, 0, ',', '.') }}
        </div>
    </div>

    <div class="summary-card">
        <div class="summary-label">Jumlah Produk Terjual</div>
        <div class="summary-value">
            {{ number_format($jumlahProdukTerjual, 0, ',', '.') }}
        </div>
    </div>
</div>

<div class="report-card">
    <h3>Riwayat Transaksi</h3>

    <div class="table-wrapper">
        <table class="report-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Detail Produk</th>
                    <th>Metode Bayar</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($penjualan as $sale)
                    <tr>
                        <td>{{ $penjualan->firstItem() + $loop->index }}</td>

                        <td>
                            {{ $sale->tanggal
                                ? $sale->tanggal->format('d-m-Y H:i')
                                : '-' }}
                        </td>

                        <td>
                            {{ $sale->user->nama
                                ?? $sale->user->name
                                ?? '-' }}
                        </td>

                        <td>
                            @forelse ($sale->saleDetails as $detail)
                                <div class="product-line">
                                    {{ $detail->product->nama_produk ?? 'Produk dihapus' }}
                                    × {{ $detail->jumlah }}
                                </div>
                            @empty
                                -
                            @endforelse
                        </td>

                        <td>{{ $sale->metode_bayar ?? '-' }}</td>

                        <td>
                            Rp {{ number_format((float) $sale->total, 0, ',', '.') }}
                        </td>

                        <td>{{ $sale->status ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-row">
                            Belum ada transaksi pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $penjualan->links() }}
    </div>
</div>
@endsection
