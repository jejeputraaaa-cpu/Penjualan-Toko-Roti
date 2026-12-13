@extends('layouts.admin')

@section('title', 'Detail Produk')

@push('styles')
<style>
    .product-detail {
        max-width: 1100px;
        margin: 0 auto;
    }

    .product-detail .breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
        font-size: 13px;
        color: var(--muted);
    }

    .product-detail .breadcrumb a {
        color: var(--maroon);
        text-decoration: none;
    }

    .product-detail .breadcrumb a:hover {
        text-decoration: underline;
    }

    .product-detail .page-heading {
        margin-bottom: 24px;
    }

    .product-detail .page-heading h1 {
        margin: 0 0 8px;
        font: 30px Georgia, serif;
        color: var(--dark);
    }

    .product-detail .page-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
    }

    .product-detail .detail-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 30px;
    }

    .product-detail .product-top {
        display: flex;
        gap: 30px;
        align-items: flex-start;
        margin-bottom: 30px;
    }

    .product-detail .product-photo {
        flex-shrink: 0;
    }

    .product-detail .product-photo img,
    .product-detail .no-photo {
        width: 220px;
        height: 190px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid var(--border);
        display: block;
    }

    .product-detail .no-photo {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: #fcfaf7;
        border: 2px dashed #c9bdb0;
        color: var(--muted);
        font-size: 13px;
        text-align: center;
        padding: 15px;
    }

    .product-detail .no-photo span {
        font-size: 36px;
    }

    .product-detail .product-info {
        flex: 1;
        min-width: 0;
    }

    .product-detail .product-name {
        font: bold 28px Georgia, serif;
        margin: 0 0 12px;
        color: var(--dark);
    }

    .product-detail .product-category {
        display: inline-block;
        background: #f7eee0;
        color: var(--maroon);
        font-size: 12px;
        font-weight: bold;
        padding: 6px 13px;
        border-radius: 20px;
        margin-bottom: 18px;
    }

    .product-detail .product-price {
        font-size: 28px;
        font-weight: bold;
        color: var(--maroon);
        margin-bottom: 16px;
    }

    .product-detail .product-desc {
        color: var(--text);
        font-size: 14px;
        line-height: 1.7;
        margin: 0;
        white-space: pre-line;
    }

    .product-detail .product-desc.empty {
        color: var(--muted);
        font-style: italic;
    }

    .product-detail .divider {
        border: 0;
        border-top: 1px solid var(--border);
        margin: 0 0 26px;
    }

    .product-detail .section-title {
        font: 23px Georgia, serif;
        margin: 0 0 20px;
        color: var(--dark);
    }

    .product-detail .info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 26px;
    }

    .product-detail .info-box {
        background: #fcfaf7;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 18px;
        min-width: 0;
    }

    .product-detail .info-box-label {
        font-size: 11px;
        font-weight: bold;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: .8px;
        margin-bottom: 9px;
    }

    .product-detail .info-box-value {
        font-size: 22px;
        font-weight: bold;
        color: var(--dark);
        overflow-wrap: anywhere;
    }

    .product-detail .info-box-unit {
        font-size: 12px;
        color: var(--muted);
        margin-top: 4px;
    }

    .product-detail .stock-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .product-detail .stock-ok {
        background: #e3f5e9;
        color: #2e7d32;
    }

    .product-detail .stock-low {
        background: #fff3cd;
        color: #856404;
    }

    .product-detail .stock-empty {
        background: #fbe8e6;
        color: #a12b24;
    }

    .product-detail .keterangan-label {
        margin-bottom: 8px;
        font-size: 12px;
        font-weight: bold;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: .8px;
    }

    .product-detail .keterangan-box {
        background: #fcfaf7;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 16px 18px;
        font-size: 14px;
        color: var(--text);
        line-height: 1.6;
        margin-bottom: 26px;
        white-space: pre-line;
    }

    .product-detail .meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 26px;
    }

    .product-detail .meta-item {
        font-size: 12px;
        color: var(--muted);
    }

    .product-detail .meta-item strong {
        display: block;
        margin-top: 5px;
        font-size: 14px;
        color: var(--dark);
    }

    .product-detail .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 22px;
        border-top: 1px solid var(--border);
    }

    .product-detail .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .product-detail .btn {
        display: inline-block;
        padding: 11px 17px;
        border-radius: 8px;
        font: bold 13px Arial, sans-serif;
        text-decoration: none;
        cursor: pointer;
        border: 0;
    }

    .product-detail .btn-back {
        background: white;
        border: 1px solid var(--border);
        color: var(--text);
    }

    .product-detail .btn-back:hover {
        background: #fcfaf7;
    }

    .product-detail .btn-edit {
        background: #f7eee0;
        color: var(--maroon);
    }

    .product-detail .btn-edit:hover {
        background: #f1e3ca;
    }

    .product-detail .btn-delete {
        background: #fbe8e6;
        color: #a12b24;
    }

    .product-detail .btn-delete:hover {
        background: #f5d0cd;
    }

    .product-detail .alert-success,
    .product-detail .alert-error {
        border-radius: 8px;
        padding: 13px 16px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .product-detail .alert-success {
        background: #e3f5e9;
        color: #2e7d32;
        border: 1px solid #c3e6cb;
    }

    .product-detail .alert-error {
        background: #fbe8e6;
        color: #a12b24;
        border: 1px solid #edc3bf;
    }

    @media (max-width: 700px) {
        .product-detail .detail-card {
            padding: 20px;
        }

        .product-detail .product-top {
            flex-direction: column;
        }

        .product-detail .product-photo img,
        .product-detail .no-photo {
            width: 100%;
            max-width: 300px;
        }

        .product-detail .info-grid {
            grid-template-columns: 1fr;
        }

        .product-detail .action-bar {
            flex-direction: column;
            align-items: stretch;
        }

        .product-detail .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .product-detail .btn-back {
            text-align: center;
        }
    }

    @media (max-width: 420px) {
        .product-detail .meta-grid {
            grid-template-columns: 1fr;
        }

        .product-detail .action-buttons {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="product-detail">

    <div class="breadcrumb">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <span>›</span>
        <a href="{{ route('admin.products.index') }}">Data Produk</a>
        <span>›</span>
        <span>{{ $product->nama_produk }}</span>
    </div>

    <div class="page-heading">
        <h1>Detail Produk</h1>
        <p>Informasi lengkap produk dan stok saat ini.</p>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @php
        $jumlah = (int) ($product->stock?->jumlah ?? 0);
        $satuan = $product->stock?->satuan ?? 'pcs';

        $stockClass = $jumlah === 0
            ? 'stock-empty'
            : ($jumlah <= 5 ? 'stock-low' : 'stock-ok');

        $stockLabel = $jumlah === 0
            ? 'Habis'
            : ($jumlah <= 5 ? 'Stok Menipis' : 'Tersedia');
    @endphp

    <div class="detail-card">

        <div class="product-top">

            <div class="product-photo">
                @if ($product->foto_produk)
                    <img
                        src="{{ asset('storage/' . $product->foto_produk) }}"
                        alt="Foto {{ $product->nama_produk }}"
                    >
                @else
                    <div class="no-photo">
                        <span>🍞</span>
                        Belum ada foto produk
                    </div>
                @endif
            </div>

            <div class="product-info">
                <h2 class="product-name">
                    {{ $product->nama_produk }}
                </h2>

                <span class="product-category">
                    {{ $product->kategori }}
                </span>

                <div class="product-price">
                    Rp{{ number_format($product->harga, 0, ',', '.') }}
                </div>

                @if ($product->deskripsi)
                    <p class="product-desc">{{ $product->deskripsi }}</p>
                @else
                    <p class="product-desc empty">
                        Tidak ada deskripsi produk.
                    </p>
                @endif
            </div>

        </div>

        <hr class="divider">

        <h3 class="section-title">Stok Produk</h3>

        <div class="info-grid">

            <div class="info-box">
                <div class="info-box-label">Jumlah Stok</div>
                <div class="info-box-value">
                    {{ number_format($jumlah, 0, ',', '.') }}
                </div>
                <div class="info-box-unit">{{ $satuan }}</div>
            </div>

            <div class="info-box">
                <div class="info-box-label">Satuan</div>
                <div class="info-box-value" style="font-size: 20px;">
                    {{ $satuan }}
                </div>
            </div>

            <div class="info-box">
                <div class="info-box-label">Status Stok</div>
                <div style="margin-top: 6px;">
                    <span class="stock-badge {{ $stockClass }}">
                        {{ $stockLabel }}
                    </span>
                </div>
            </div>

        </div>

        @if ($product->stock?->keterangan)
            <div class="keterangan-label">Keterangan Stok</div>
            <div class="keterangan-box">
                {{ $product->stock->keterangan }}
            </div>
        @endif

        <hr class="divider">

        <div class="meta-grid">

            <div class="meta-item">
                Harga Satuan
                <strong>
                    Rp{{ number_format($product->harga, 0, ',', '.') }}
                </strong>
            </div>

            <div class="meta-item">
                Kategori
                <strong>{{ $product->kategori }}</strong>
            </div>

            @if ($product->created_at)
                <div class="meta-item">
                    Ditambahkan
                    <strong>
                        {{ $product->created_at->translatedFormat('d F Y') }}
                    </strong>
                </div>
            @endif

            @if ($product->updated_at && $product->updated_at->ne($product->created_at))
                <div class="meta-item">
                    Terakhir Diperbarui
                    <strong>
                        {{ $product->updated_at->translatedFormat('d F Y, H:i') }}
                    </strong>
                </div>
            @endif

        </div>

        <div class="action-bar">

            <a
                href="{{ route('admin.products.index') }}"
                class="btn btn-back"
            >
                ← Kembali ke Daftar Produk
            </a>

            <div class="action-buttons">

                <a
                    href="{{ route('admin.products.edit', $product) }}"
                    class="btn btn-edit"
                >
                    ✏️ Edit Produk
                </a>

                @if (! $product->saleDetails()->exists())
                    <form
                        action="{{ route('admin.products.destroy', $product) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus produk ini? Tindakan tidak dapat dibatalkan.')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-delete">
                            🗑️ Hapus Produk
                        </button>
                    </form>
                @endif

            </div>
        </div>

    </div>
</div>
@endsection
