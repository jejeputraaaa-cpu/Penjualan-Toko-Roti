<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OnlineOrderAdminController extends Controller
{
    // Menampilkan daftar pesanan online.
    public function index()
    {
        $orders = Sale::with(['saleDetails.product'])
            ->where('jenis_transaksi', 'online')
            ->latest()
            ->get();

        return view('admin.online-orders.index', compact('orders'));
    }

    // Menampilkan bukti transfer pelanggan.
    public function proof($sale)
    {
        $order = Sale::where('jenis_transaksi', 'online')
            ->findOrFail($sale);

        if (!$order->bukti_transfer) {
            abort(404, 'Bukti transfer belum tersedia.');
        }

        $disk = Storage::disk('public');

        if (!$disk->exists($order->bukti_transfer)) {
            abort(404, 'File bukti transfer tidak ditemukan.');
        }

        $path = $disk->path($order->bukti_transfer);

        // Bersihkan output tambahan sebelum mengirim file gambar.
        if (ob_get_level() > 0 && ob_get_length() > 0) {
            ob_clean();
        }

        return response()->file($path, [
            'Content-Type' => $disk->mimeType($order->bukti_transfer),
            'Cache-Control' => 'private, no-store',
        ]);
    }

    // Memverifikasi pembayaran dan mengurangi stok produk.
    public function verify($sale)
    {
        $result = DB::transaction(function () use ($sale) {

            $order = Sale::where('jenis_transaksi', 'online')
                ->lockForUpdate()
                ->findOrFail($sale);

            // Pastikan pesanan belum pernah diproses.
            if ($order->status_pembayaran !== 'Menunggu Verifikasi') {
                return 'sudah_diproses';
            }

            $details = $order->saleDetails()->get();

            if ($details->isEmpty()) {
                return 'detail_kosong';
            }

            $stocks = [];

            // Periksa ketersediaan seluruh stok terlebih dahulu.
            foreach ($details as $detail) {

                $stock = Stock::where('product_id', $detail->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$stock || $stock->jumlah < $detail->jumlah) {
                    return 'stok_tidak_cukup';
                }

                $stocks[] = [
                    'stock' => $stock,
                    'jumlah' => $detail->jumlah,
                ];
            }

            // Kurangi stok setelah semua stok dinyatakan cukup.
            foreach ($stocks as $item) {
                $item['stock']->decrement('jumlah', $item['jumlah']);
            }

            // Perbarui status pembayaran dan pesanan.
            $order->update([
                'status_pembayaran' => 'Terverifikasi',
                'status' => 'Selesai',
            ]);

            return 'berhasil';
        });

        if ($result === 'sudah_diproses') {
            return back()->with(
                'error',
                'Pesanan ini sudah diproses sebelumnya.'
            );
        }

        if ($result === 'detail_kosong') {
            return back()->with(
                'error',
                'Pesanan tidak memiliki detail produk.'
            );
        }

        if ($result === 'stok_tidak_cukup') {
            return back()->with(
                'error',
                'Stok tidak mencukupi. Pembayaran belum dapat diverifikasi.'
            );
        }

        return back()->with(
            'success',
            'Pembayaran berhasil diverifikasi dan stok berhasil diperbarui.'
        );
    }

    // Menolak pesanan tanpa mengubah stok.
    public function reject($sale)
    {
        $result = DB::transaction(function () use ($sale) {

            $order = Sale::where('jenis_transaksi', 'online')
                ->lockForUpdate()
                ->findOrFail($sale);

            // Pastikan pesanan belum pernah diproses.
            if ($order->status_pembayaran !== 'Menunggu Verifikasi') {
                return false;
            }

            // Stok tidak perlu dikembalikan karena belum dikurangi.
            $order->update([
                'status_pembayaran' => 'Ditolak',
                'status' => 'Dibatalkan',
            ]);

            return true;
        });

        if (!$result) {
            return back()->with(
                'error',
                'Pesanan ini sudah diproses sebelumnya.'
            );
        }

        return back()->with(
            'success',
            'Pesanan berhasil ditolak.'
        );
    }
}
