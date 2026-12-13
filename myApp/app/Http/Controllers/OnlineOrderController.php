<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Stock;

class OnlineOrderController extends Controller
{
    // Menampilkan katalog produk sekaligus rekap keranjang.
    public function index()
    {
        $cart = session()->get('online_cart', []);

        // Mengambil produk yang masih memiliki stok.
        $products = Product::with('stock')
            ->whereHas('stock', function ($query) {
                $query->where('jumlah', '>', 0);
            })
            ->orderBy('nama_produk')
            ->get();

        // Mengambil produk yang sudah dimasukkan ke keranjang.
        $cartProducts = collect();

        if (!empty($cart)) {
            $cartProducts = Product::with('stock')
                ->whereIn('id', array_keys($cart))
                ->orderBy('nama_produk')
                ->get();
        }

        $total = 0;
        $itemCount = 0;

        foreach ($cartProducts as $product) {
            $jumlah = (int) ($cart[$product->id]['jumlah'] ?? 0);

            $product->jumlah_keranjang = $jumlah;
            $product->subtotal_keranjang = $product->harga * $jumlah;

            $total += $product->subtotal_keranjang;
            $itemCount += $jumlah;
        }

        return view('online.index', compact(
            'products',
            'cart',
            'cartProducts',
            'total',
            'itemCount'
        ));
    }

    // Menambahkan produk ke keranjang.
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $product = Product::with('stock')
            ->findOrFail($request->product_id);

        if (!$product->stock || $request->jumlah > $product->stock->jumlah) {
            return back()->with(
                'error',
                'Jumlah produk melebihi stok tersedia.'
            );
        }

        $cart = session()->get('online_cart', []);

        $currentQty = $cart[$product->id]['jumlah'] ?? 0;
        $newQty = $currentQty + $request->jumlah;

        if ($newQty > $product->stock->jumlah) {
            return back()->with(
                'error',
                'Jumlah di keranjang melebihi stok tersedia.'
            );
        }

        $cart[$product->id] = [
            'jumlah' => $newQty
        ];

        session()->put('online_cart', $cart);

        return redirect()->route('online.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Menampilkan halaman keranjang lama.
    // Method ini dipertahankan agar route lama tetap berfungsi.
    public function cart()
    {
        $cart = session()->get('online_cart', []);

        $products = Product::with('stock')
            ->whereIn('id', array_keys($cart))
            ->get();

        $total = 0;

        foreach ($products as $product) {
            $jumlah = $cart[$product->id]['jumlah'] ?? 0;
            $total += $product->harga * $jumlah;
        }

        return view('online.cart', compact(
            'products',
            'cart',
            'total'
        ));
    }

    // Mengubah jumlah produk di keranjang.
    public function updateCart(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $product = Product::with('stock')->findOrFail($id);

        if (!$product->stock || $request->jumlah > $product->stock->jumlah) {
            return back()->with(
                'error',
                'Jumlah melebihi stok tersedia.'
            );
        }

        $cart = session()->get('online_cart', []);

        if (!isset($cart[$id])) {
            return back()->with(
                'error',
                'Produk tidak ditemukan di keranjang.'
            );
        }

        $cart[$id]['jumlah'] = (int) $request->jumlah;

        session()->put('online_cart', $cart);

        return redirect()->route('online.index')
            ->with('success', 'Keranjang berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang.
    public function removeFromCart($id)
    {
        $cart = session()->get('online_cart', []);

        unset($cart[$id]);

        session()->put('online_cart', $cart);

        return redirect()->route('online.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    // Menampilkan halaman checkout.
    public function checkout()
    {
        $cart = session()->get('online_cart', []);

        if (empty($cart)) {
            return redirect()->route('online.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $products = Product::whereIn('id', array_keys($cart))->get();

        if ($products->count() !== count($cart)) {
            return redirect()->route('online.index')
                ->with(
                    'error',
                    'Ada produk yang sudah tidak tersedia. Periksa keranjang.'
                );
        }

        $total = 0;

        foreach ($products as $product) {
            $total += $product->harga * $cart[$product->id]['jumlah'];
        }

        return view('online.checkout', compact(
            'products',
            'cart',
            'total'
        ));
    }

    // Menyimpan pesanan dan bukti pembayaran.
    public function storeOrder(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
            'catatan' => 'nullable|string',
            'metode_bayar' => 'required|in:QRIS,Transfer',
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $cart = session()->get('online_cart', []);

        if (empty($cart)) {
            return redirect()->route('online.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $buktiPath = null;

        try {
            // Menyimpan bukti pembayaran.
            $buktiPath = $request->file('bukti_transfer')
                ->store('bukti-transfer', 'public');

            $result = DB::transaction(function () use (
                $request,
                $cart,
                $buktiPath
            ) {
                $total = 0;
                $items = [];

                foreach ($cart as $productId => $item) {
                    $product = Product::find($productId);

                    if (!$product) {
                        throw ValidationException::withMessages([
                            'keranjang' => 'Ada produk yang sudah tidak tersedia.',
                        ]);
                    }

                    $stock = Stock::where('product_id', $productId)
                        ->lockForUpdate()
                        ->first();

                    $jumlah = (int) $item['jumlah'];

                    if (!$stock || $jumlah < 1 || $jumlah > $stock->jumlah) {
                        throw ValidationException::withMessages([
                            'keranjang' => 'Stok ' . $product->nama_produk .
                                ' tidak mencukupi.',
                        ]);
                    }

                    $subtotal = $product->harga * $jumlah;
                    $total += $subtotal;

                    $items[] = [
                        'product' => $product,
                        'jumlah' => $jumlah,
                        'subtotal' => $subtotal,
                    ];
                }

                // Menyimpan transaksi utama.
                $sale = Sale::create([
                    'user_id' => null,
                    'tanggal' => now(),
                    'total' => $total,
                    'metode_bayar' => $request->metode_bayar,
                    'status' => 'Menunggu',
                    'jenis_transaksi' => 'online',
                    'nama_pelanggan' => $request->nama_pelanggan,
                    'no_telepon' => $request->no_telepon,
                    'alamat' => $request->alamat,
                    'catatan' => $request->catatan,
                    'bukti_transfer' => $buktiPath,
                    'status_pembayaran' => 'Menunggu Verifikasi',
                ]);

                // Menyimpan detail pesanan.
                foreach ($items as $item) {
                    SaleDetail::create([
                        'sale_id' => $sale->id,
                        'product_id' => $item['product']->id,
                        'jumlah' => $item['jumlah'],
                        'harga' => $item['product']->harga,
                        'subtotal' => $item['subtotal'],
                    ]);

                    // Stok tidak dikurangi saat checkout.
                    // Stok dikurangi setelah pembayaran diverifikasi
                    // oleh Admin/Kasir.
                }

                return [
                    'sale' => $sale,
                    'items' => $items,
                ];
            });

            $sale = $result['sale'];
            $items = $result['items'];

            // Membuat rincian produk untuk pesan WhatsApp.
            $detailPesanan = '';

            foreach ($items as $item) {
                $detailPesanan .=
                    '- ' . $item['product']->nama_produk .
                    ' x ' . $item['jumlah'] .
                    ' = Rp' . number_format(
                        $item['subtotal'],
                        0,
                        ',',
                        '.'
                    ) . "\n";
            }

            // Membuat pesan konfirmasi WhatsApp.
            $pesan = "Assalamu'alaikum, Modern Bakery.\n\n";
            $pesan .= "Saya ingin mengonfirmasi pesanan online saya.\n\n";
            $pesan .= "Nomor Pesanan: #" . $sale->id . "\n";
            $pesan .= "Nama: " . $sale->nama_pelanggan . "\n\n";
            $pesan .= "Detail Pesanan:\n";
            $pesan .= $detailPesanan . "\n";
            $pesan .= "Total Pembayaran: Rp" .
                number_format($sale->total, 0, ',', '.') . "\n";
            $pesan .= "Metode Pembayaran: " .
                $sale->metode_bayar . "\n";
            $pesan .= "Status: Menunggu Verifikasi\n\n";
            $pesan .= "Bukti pembayaran sudah saya unggah melalui website.\n\n";
            $pesan .= "Mohon konfirmasi pesanan saya. Terima kasih.";

            // Membuat link WhatsApp dengan pesan otomatis.
            $nomorWhatsAppToko = '6282126531440';

            $waLink = 'https://wa.me/' . $nomorWhatsAppToko .
                '?text=' . urlencode($pesan);

            // Mengosongkan keranjang setelah pesanan berhasil dibuat.
            session()->forget('online_cart');

            return redirect()->route('online.index')
                ->with(
                    'success',
                    'Pesanan berhasil dikirim! Silakan konfirmasi pesanan melalui WhatsApp.'
                )
                ->with('wa_link', $waLink);

        } catch (\Throwable $e) {
            // Menghapus file bukti jika transaksi gagal.
            if ($buktiPath) {
                Storage::disk('public')->delete($buktiPath);
            }

            throw $e;
        }
    }
}
