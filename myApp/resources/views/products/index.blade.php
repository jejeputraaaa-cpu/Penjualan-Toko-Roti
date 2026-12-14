@extends('layouts.admin')

@section('title', 'Data Produk')

@push('styles')
<style>
    .heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .heading h1 {
        font-family: Georgia, serif;
        font-size: 30px;
        color: var(--dark);
        margin: 0 0 8px;
    }

    .sub {
        color: var(--muted);
        margin: 0;
        font-size: 14px;
    }

    .btn {
        display: inline-block;
        border: 0;
        border-radius: 8px;
        padding: 12px 16px;
        text-decoration: none;
        cursor: pointer;
        font-weight: bold;
        font-size: 13px;
        font-family: Arial, sans-serif;
    }

    .btn-primary {
        background: var(--maroon);
        color: white;
    }

    .btn-primary:hover {
        background: var(--red);
    }

    .btn-detail {
        background: #e8ecf4;
        color: #2d4373;
    }

    .btn-detail:hover {
        background: #d7e0f0;
    }

    .btn-edit {
        background: #F4E5D7;
        color: var(--maroon);
    }

    .btn-delete {
        background: #fbe8e6;
        color: #a12b24;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .stat, .table-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 13px;
    }

    .stat {
        padding: 20px;
    }

    .stat-label {
        color: var(--muted);
        font-size: 13px;
    }

    .stat-number {
        font-size: 27px;
        font-weight: bold;
        margin-top: 12px;
        color: var(--maroon);
    }

    .stat-note {
        color: var(--muted);
        font-size: 12px;
        margin-top: 6px;
    }

    .notice {
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .success {
        background: #e7f6e9;
        color: #276738;
    }

    .error {
        background: #f9e1df;
        color: #a12b24;
    }

    .table-card {
        overflow: hidden;
    }

    .table-heading {
        padding: 20px;
        border-bottom: 1px solid var(--border);
    }

    .table-heading strong {
        display: block;
        margin-bottom: 5px;
    }

    .table-heading small {
        color: var(--muted);
    }

    .table-scroll {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 760px;
    }

    th {
        text-align: left;
        background: #FFF5E8;
        color: var(--maroon);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .6px;
    }

    th, td {
        padding: 15px 18px;
        border-bottom: 1px solid var(--border);
    }

    td {
        font-size: 13px;
    }

    tbody tr:hover {
        background: #FFFAF0;
    }

    tbody tr:last-child td {
        border-bottom: 0;
    }

    .product-cell {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 200px;
    }

    .product-image {
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        border-radius: 9px;
        object-fit: cover;
        background: #f2e9df;
    }

    .no-image {
        display: grid;
        place-items: center;
        color: #9b7863;
        font-size: 10px;
        text-align: center;
    }

    .product-name {
        font-weight: bold;
        margin-bottom: 5px;
    }

    .product-desc {
        color: var(--muted);
        font-size: 11px;
    }

    .category {
        display: inline-block;
        background: #F8E9E7;
        color: var(--maroon);
        border-radius: 20px;
        padding: 6px 9px;
    }

    .price {
        font-weight: bold;
        color: var(--maroon);
        white-space: nowrap;
    }

    .stock-badge {
        display: inline-block;
        border-radius: 20px;
        padding: 6px 9px;
        background: #e7f5e9;
        color: #276738;
        white-space: nowrap;
    }

    .stock-low {
        background: #fff0d9;
        color: #925b0a;
    }

    .stock-empty {
        background: #fbe8e6;
        color: #a12b24;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .actions .btn {
        padding: 8px 10px;
    }

    .actions form {
        margin: 0;
    }

    .empty {
        padding: 55px 20px;
        text-align: center;
        color: var(--muted);
    }

    @media (max-width: 900px) {
        .stats {
            gap: 10px;
        }
    }

    @media (max-width: 650px) {
        .heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .stats {
            grid-template-columns: 1fr;
        }

        .heading h1 {
            font-size: 26px;
        }
    }
</style>
@endpush

@section('content')

    <div class="heading">
        <div>
            <h1>Data Produk</h1>
            <p class="sub">
                Kelola produk, foto, harga, kategori, dan stok bakery.
            </p>
        </div>

        <a class="btn btn-primary" href="{{ route('admin.products.create') }}">
            + Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="notice success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="notice error">
            {{ session('error') }}
        </div>
    @endif

    <div class="stats">

        <div class="stat">
            <div class="stat-label">Total Jenis Produk</div>
            <div class="stat-number">{{ $products->count() }}</div>
            <div class="stat-note">Produk yang terdaftar</div>
        </div>

        <div class="stat">
            <div class="stat-label">Stok Tersedia</div>
            <div class="stat-number">
                {{ $products->sum(fn ($p) => (int) ($p->stock?->jumlah ?? 0)) }}
            </div>
            <div class="stat-note">
                Total unit menurut satuan masing-masing
            </div>
        </div>

        <div class="stat">
            <div class="stat-label">Stok Habis</div>
            <div class="stat-number">
                {{ $products->filter(fn ($p) => (int) ($p->stock?->jumlah ?? 0) === 0)->count() }}
            </div>
            <div class="stat-note">
                Produk yang perlu diisi ulang
            </div>
        </div>

    </div>

    <div class="table-card">

        <div class="table-heading">
            <strong>Daftar Produk Bakery</strong>
            <small>
                Foto, harga jual, kategori, dan ketersediaan stok.
            </small>
        </div>

        <div class="table-scroll">

            @if($products->isNotEmpty())

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($products as $product)

                            @php
                                $jumlah = (int) ($product->stock?->jumlah ?? 0);
                                $satuan = $product->stock?->satuan ?? 'pcs';
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <div class="product-cell">

                                        @if($product->foto_produk)

                                            <img
                                                class="product-image"
                                                src="{{ asset('storage/' . $product->foto_produk) }}"
                                                alt="{{ $product->nama_produk }}"
                                            >

                                        @else

                                            <div class="product-image no-image">
                                                Belum ada foto
                                            </div>

                                        @endif

                                        <div>
                                            <div class="product-name">
                                                {{ $product->nama_produk }}
                                            </div>

                                            <div class="product-desc">
                                                {{ \Illuminate\Support\Str::limit($product->deskripsi ?? 'Tanpa deskripsi', 45) }}
                                            </div>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="category">
                                        {{ $product->kategori }}
                                    </span>
                                </td>

                                <td class="price">
                                    Rp{{ number_format($product->harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="stock-badge {{ $jumlah === 0 ? 'stock-empty' : ($jumlah <= 5 ? 'stock-low' : '') }}">
                                        {{ $jumlah }} {{ $satuan }}
                                    </span>
                                </td>

                                <td>
                                    <div class="actions">

                                        <a
                                            class="btn btn-detail"
                                            href="{{ route('admin.products.show', $product) }}"
                                        >
                                            Detail
                                        </a>

                                        <a
                                            class="btn btn-edit"
                                            href="{{ route('admin.products.edit', $product) }}"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.products.destroy', $product) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-delete" type="submit">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>

            @else

                <div class="empty">
                    <h3>Belum ada produk 🍞</h3>
                    <p>Tambahkan produk pertama Modern Bakery.</p>

                    <a
                        class="btn btn-primary"
                        href="{{ route('admin.products.create') }}"
                    >
                        + Tambah Produk
                    </a>
                </div>

            @endif

        </div>
    </div>

@endsection
