<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OnlineOrderAdminController extends Controller
{
    public function index()
    {
        $orders = Sale::with(['saleDetails.product'])
            ->where('jenis_transaksi', 'online')
            ->latest()
            ->get();

        return view('admin.online-orders.index', compact('orders'));
    }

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

    public function verify($sale)
    {
        $result = DB::transaction(function () use ($sale) {
            $order = Sale::where('jenis_transaksi', 'online')
                ->lockForUpdate()
                ->findOrFail($sale);

            if ($order->status_pembayaran !== 'Menunggu Verifikasi') {
                return false;
            }

            $order->update([
                'status_pembayaran' => 'Terverifikasi',
                'status' => 'Selesai',
            ]);

            return true;
        });

        if (!$result) {
            return back()->with('error', 'Pesanan ini sudah diproses sebelumnya.');
        }

        return back()->with('success', 'Pembayaran pesanan berhasil diverifikasi.');
    }

    public function reject($sale)
    {
        $result = DB::transaction(function () use ($sale) {
            $order = Sale::where('jenis_transaksi', 'online')
                ->lockForUpdate()
                ->findOrFail($sale);

            if ($order->status_pembayaran !== 'Menunggu Verifikasi') {
                return false;
            }

            $details = $order->saleDetails;

            foreach ($details as $detail) {
                $stock = Stock::where('product_id', $detail->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$stock) {
                    abort(409, 'Data stok produk tidak ditemukan. Penolakan dibatalkan.');
                }

                // Kembalikan stok pesanan yang ditolak.
                $stock->increment('jumlah', $detail->jumlah);
            }

            $order->update([
                'status_pembayaran' => 'Ditolak',
                'status' => 'Dibatalkan',
            ]);

            return true;
        });

        if (!$result) {
            return back()->with('error', 'Pesanan ini sudah diproses sebelumnya.');
        }

        return back()->with('success', 'Pesanan ditolak dan stok berhasil dikembalikan.');
    }
}
