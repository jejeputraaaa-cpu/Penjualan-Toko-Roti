@extends('layouts.admin')

@section('title', 'Edit Produk')

@push('styles')
<style>
    .product-edit {
        max-width: 1050px;
        margin: 0 auto;
    }

    .product-edit .page-heading {
        margin-bottom: 24px;
    }

    .product-edit h1 {
        margin: 0 0 8px;
        font: 30px Georgia, serif;
        color: var(--dark);
    }

    .product-edit .sub {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
        line-height: 1.6;
    }

    .product-edit .form-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
    }

    .product-edit .form-body {
        padding: 24px;
    }

    .product-edit .form-group {
        margin-bottom: 22px;
    }

    .product-edit label {
        display: block;
        margin-bottom: 9px;
        font-size: 13px;
        font-weight: bold;
        color: var(--dark);
    }

    .product-edit .required {
        color: #b42318;
    }

    .product-edit input,
    .product-edit select,
    .product-edit textarea {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #e5d9ce;
        border-radius: 8px;
        background: white;
        color: var(--text);
        font: 14px Arial, sans-serif;
        outline: none;
    }

    .product-edit input:focus,
    .product-edit select:focus,
    .product-edit textarea:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px #e2ad4220;
    }

    .product-edit textarea {
        min-height: 110px;
        resize: vertical;
        line-height: 1.5;
    }

    .product-edit .input-help {
        display: block;
        margin-top: 7px;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .product-edit .error {
        color: #a12b24;
        font-size: 12px;
        margin-top: 7px;
    }

    .product-edit .error-box {
        background: #fbe8e6;
        color: #a12b24;
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 22px;
        font-size: 13px;
    }

    .product-edit .error-box ul {
        margin: 8px 0 0 20px;
        padding: 0;
    }

    .product-edit .photo-preview,
    .product-edit .no-photo {
        width: 180px;
        height: 150px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid var(--border);
        background: #fcfaf7;
        margin-bottom: 12px;
    }

    .product-edit .no-photo {
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        border-style: dashed;
        color: var(--muted);
        font-size: 13px;
        padding: 12px;
    }

    .product-edit .stock-section {
        margin-top: 30px;
        padding-top: 25px;
        border-top: 1px solid var(--border);
    }

    .product-edit .stock-title {
        margin: 0 0 8px;
        font: 24px Georgia, serif;
        color: var(--maroon);
    }

    .product-edit .stock-description {
        margin: 0 0 22px;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .product-edit .form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 18px 24px;
        border-top: 1px solid var(--border);
        background: #fcfaf7;
    }

    .product-edit .btn {
        display: inline-block;
        padding: 12px 16px;
        border-radius: 8px;
        font: bold 13px Arial, sans-serif;
        text-decoration: none;
        cursor: pointer;
        border: 0;
    }

    .product-edit .btn-secondary {
        background: white;
        color: var(--maroon);
        border: 1px solid var(--border);
    }

    .product-edit .btn-primary {
        background: var(--maroon);
        color: white;
    }

    .product-edit .btn-primary:hover {
        background: var(--red);
    }

    @media (max-width: 600px) {
        .product-edit .form-body {
            padding: 18px;
        }

        .product-edit .form-footer {
            padding: 16px 18px;
            flex-direction: column-reverse;
        }

        .product-edit .btn {
            width: 100%;
            text-align: center;
        }

        .product-edit h1 {
            font-size: 26px;
        }
    }
</style>
@endpush

@section('content')
<div class="product-edit">

    <div class="page-heading">
        <h1>Edit Produk</h1>
        <p class="sub">
            Ubah informasi produk, foto, dan stok Modern Bakery.
        </p>
    </div>

    <div class="form-card">

        <div class="form-body">

            @if ($errors->any())
                <div class="error-box">
                    <strong>Ada data yang belum benar:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                action="{{ route('admin.products.update', $product) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_produk">
                        Nama Produk <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="nama_produk"
                        name="nama_produk"
                        value="{{ old('nama_produk', $product->nama_produk) }}"
                        required
                    >
                    @error('nama_produk')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kategori">
                        Kategori <span class="required">*</span>
                    </label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>

                        @foreach(['Roti', 'Donat', 'Kue', 'Pastry', 'Lainnya'] as $kategori)
                            <option
                                value="{{ $kategori }}"
                                {{ old('kategori', $product->kategori) == $kategori ? 'selected' : '' }}
                            >
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="harga">
                        Harga <span class="required">*</span>
                    </label>
                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        value="{{ old('harga', $product->harga) }}"
                        min="0"
                        step="100"
                        required
                    >
                    <small class="input-help">
                        Masukkan harga dalam rupiah.
                    </small>
                    @error('harga')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                    >{{ old('deskripsi', $product->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="foto_produk">Foto Produk</label>

                    @if ($product->foto_produk)
                        <img
                            id="previewFoto"
                            class="photo-preview"
                            src="{{ asset('storage/' . $product->foto_produk) }}"
                            alt="Foto {{ $product->nama_produk }}"
                        >
                    @else
                        <div id="placeholderFoto" class="no-photo">
                            Belum ada foto produk
                        </div>

                        <img
                            id="previewFoto"
                            class="photo-preview"
                            src=""
                            alt="Preview foto produk"
                            style="display: none;"
                        >
                    @endif

                    <input
                        type="file"
                        id="foto_produk"
                        name="foto_produk"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <small class="input-help">
                        Pilih foto baru jika ingin mengganti foto lama.
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti foto.
                    </small>
                    @error('foto_produk')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="stock-section">
                    <h2 class="stock-title">Stok Produk</h2>

                    <p class="stock-description">
                        Stok akan otomatis berkurang ketika produk terjual melalui Kasir.
                        Gunakan bagian ini untuk menyesuaikan stok saat ada stok baru
                        atau koreksi stok.
                    </p>

                    <div class="form-group">
                        <label for="jumlah_stok">
                            Jumlah Stok <span class="required">*</span>
                        </label>
                        <input
                            type="number"
                            id="jumlah_stok"
                            name="jumlah_stok"
                            value="{{ old('jumlah_stok', $product->stock?->jumlah ?? 0) }}"
                            min="0"
                            required
                        >
                        <small class="input-help">
                            Contoh: 20 berarti tersedia 20 pcs.
                        </small>
                        @error('jumlah_stok')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="satuan">
                            Satuan <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="satuan"
                            name="satuan"
                            value="{{ old('satuan', $product->stock?->satuan ?? 'pcs') }}"
                            required
                        >
                        @error('satuan')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="keterangan_stok">Keterangan Stok</label>
                        <textarea
                            id="keterangan_stok"
                            name="keterangan_stok"
                            placeholder="Contoh: Stok ditambah karena produksi baru."
                        >{{ old('keterangan_stok', $product->stock?->keterangan) }}</textarea>
                        @error('keterangan_stok')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-footer">
                    <a
                        href="{{ route('admin.products.index') }}"
                        class="btn btn-secondary"
                    >
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const inputFoto = document.getElementById('foto_produk');
    const previewFoto = document.getElementById('previewFoto');
    const placeholderFoto = document.getElementById('placeholderFoto');

    if (inputFoto && previewFoto) {
        inputFoto.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                return;
            }

            if (!file.type.startsWith('image/')) {
                alert('Pilih file berupa gambar ya.');
                this.value = '';
                return;
            }

            previewFoto.src = URL.createObjectURL(file);
            previewFoto.style.display = 'block';

            if (placeholderFoto) {
                placeholderFoto.style.display = 'none';
            }
        });
    }
</script>
@endpush
