@extends('layouts.admin')

@section('title', 'Tambah Produk')

@push('styles')
<style>
    .product-create {
        max-width: 1050px;
        margin: 0 auto;
    }

    .product-create .page-heading {
        margin-bottom: 24px;
    }

    .product-create h1 {
        font: 30px Georgia, serif;
        color: var(--dark);
        margin: 0 0 8px;
    }

    .product-create .sub {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
        line-height: 1.6;
    }

    .product-create .form-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
    }

    .product-create .card-heading {
        padding: 20px 24px;
        border-bottom: 1px solid var(--border);
    }

    .product-create .card-heading strong {
        display: block;
        margin-bottom: 5px;
        color: var(--dark);
    }

    .product-create .card-heading small {
        color: var(--muted);
    }

    .product-create .form-body {
        padding: 24px;
    }

    .product-create .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .product-create .field {
        min-width: 0;
    }

    .product-create .full,
    .product-create .section-title {
        grid-column: 1 / -1;
    }

    .product-create label {
        display: block;
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 9px;
        color: var(--dark);
    }

    .product-create .required {
        color: #b42318;
    }

    .product-create input,
    .product-create select,
    .product-create textarea {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #e5d9ce;
        border-radius: 8px;
        background: white;
        color: var(--text);
        font: 14px Arial, sans-serif;
        outline: none;
    }

    .product-create input:focus,
    .product-create select:focus,
    .product-create textarea:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 3px #e2ad4220;
    }

    .product-create textarea {
        min-height: 110px;
        resize: vertical;
        line-height: 1.5;
    }

    .product-create .help {
        display: block;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.5;
        margin-top: 7px;
    }

    .product-create .error {
        color: #a12b24;
        font-size: 12px;
        margin-top: 7px;
    }

    .product-create .alert {
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        background: #fbe8e6;
        color: #a12b24;
        font-size: 13px;
    }

    .product-create .photo-preview {
        display: none;
        width: 150px;
        height: 150px;
        object-fit: cover;
        border: 1px solid var(--border);
        border-radius: 10px;
        margin-top: 12px;
    }

    .product-create .section-title {
        padding-bottom: 10px;
        margin-bottom: -2px;
        border-bottom: 1px solid var(--border);
        color: var(--maroon);
        font-weight: bold;
        font-size: 14px;
    }

    .product-create .form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 18px 24px;
        border-top: 1px solid var(--border);
        background: #fcfaf7;
    }

    .product-create .btn {
        display: inline-block;
        border: 0;
        border-radius: 8px;
        padding: 12px 16px;
        font: bold 13px Arial, sans-serif;
        text-decoration: none;
        cursor: pointer;
    }

    .product-create .btn-primary {
        background: var(--maroon);
        color: white;
    }

    .product-create .btn-primary:hover {
        background: var(--red);
    }

    .product-create .btn-secondary {
        background: white;
        color: var(--maroon);
        border: 1px solid var(--border);
    }

    @media (max-width: 600px) {
        .product-create .form-grid {
            grid-template-columns: 1fr;
        }

        .product-create .full,
        .product-create .section-title {
            grid-column: auto;
        }

        .product-create .form-body {
            padding: 18px;
        }

        .product-create .form-footer {
            padding: 16px 18px;
        }

        .product-create h1 {
            font-size: 26px;
        }
    }
</style>
@endpush

@section('content')
<div class="product-create">

    <div class="page-heading">
        <h1>Tambah Produk</h1>
        <p class="sub">
            Tambahkan produk baru ke katalog Modern Bakery.
            Foto, harga, dan informasi stok dapat diisi di bawah ini.
        </p>
    </div>

    @if($errors->any())
        <div class="alert">
            <strong>Yuk, periksa kembali isianmu:</strong>
            <ul style="margin-bottom:0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="form-card"
    >
        @csrf

        <div class="card-heading">
            <strong>Informasi Produk</strong>
            <small>Kolom bertanda * wajib diisi.</small>
        </div>

        <div class="form-body">
            <div class="form-grid">

                <div class="field full">
                    <label for="nama_produk">
                        Nama Produk <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="nama_produk"
                        name="nama_produk"
                        value="{{ old('nama_produk') }}"
                        placeholder="Contoh: Roti Cokelat"
                        maxlength="255"
                        required
                    >
                    @error('nama_produk')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="kategori">
                        Kategori <span class="required">*</span>
                    </label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih kategori --</option>
                        @foreach(['Roti', 'Donat', 'Kue', 'Pastry', 'Lainnya'] as $kategori)
                            <option
                                value="{{ $kategori }}"
                                {{ old('kategori') === $kategori ? 'selected' : '' }}
                            >
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="harga">
                        Harga Jual (Rp) <span class="required">*</span>
                    </label>
                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        value="{{ old('harga') }}"
                        min="0"
                        step="1"
                        placeholder="Contoh: 12000"
                        required
                    >
                    <small class="help">
                        Masukkan angka saja, tanpa Rp atau titik.
                    </small>
                    @error('harga')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field full">
                    <label for="deskripsi">Keterangan Produk</label>
                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        placeholder="Contoh: Roti lembut dengan isian cokelat."
                    >{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field full">
                    <label for="foto_produk">Foto Produk</label>
                    <input
                        type="file"
                        id="foto_produk"
                        name="foto_produk"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <small class="help">
                        Pilih foto JPG, JPEG, PNG, atau WEBP.
                        Foto akan digunakan juga di katalog kasir jika halaman kasir mengambil data produk yang sama.
                    </small>

                    <img
                        id="photoPreview"
                        class="photo-preview"
                        alt="Pratinjau foto produk"
                    >

                    @error('foto_produk')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="section-title">Informasi Stok Awal</div>

                <div class="field">
                    <label for="jumlah_stok">Jumlah Stok</label>
                    <input
                        type="number"
                        id="jumlah_stok"
                        name="jumlah_stok"
                        min="0"
                        step="1"
                        value="{{ old('jumlah_stok', 0) }}"
                        placeholder="Contoh: 20"
                    >
                    <small class="help">
                        Isi jumlah stok awal produk. Boleh 0 jika belum ada stok.
                    </small>
                    @error('jumlah_stok')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="satuan">Satuan Stok</label>
                    <select id="satuan" name="satuan">
                        @foreach(['pcs', 'buah', 'pack', 'box', 'lusin', 'kg'] as $satuan)
                            <option
                                value="{{ $satuan }}"
                                {{ old('satuan', 'pcs') === $satuan ? 'selected' : '' }}
                            >
                                {{ ucfirst($satuan) }}
                            </option>
                        @endforeach
                    </select>
                    @error('satuan')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field full">
                    <label for="keterangan_stok">Keterangan Stok</label>
                    <textarea
                        id="keterangan_stok"
                        name="keterangan_stok"
                        placeholder="Contoh: Stok awal produk"
                    >{{ old('keterangan_stok', 'Stok awal produk') }}</textarea>
                    @error('keterangan_stok')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        <div class="form-footer">
            <a
                class="btn btn-secondary"
                href="{{ route('admin.products.index') }}"
            >
                Batal
            </a>

            <button class="btn btn-primary" type="submit">
                Simpan Produk
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const photoInput = document.getElementById('foto_produk');
    const photoPreview = document.getElementById('photoPreview');

    if (photoInput && photoPreview) {
        photoInput.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                photoPreview.removeAttribute('src');
                photoPreview.style.display = 'none';
                return;
            }

            if (!file.type.startsWith('image/')) {
                alert('Pilih file berupa gambar ya.');
                this.value = '';
                photoPreview.style.display = 'none';
                return;
            }

            photoPreview.src = URL.createObjectURL(file);
            photoPreview.style.display = 'block';
        });
    }
</script>
@endpush
