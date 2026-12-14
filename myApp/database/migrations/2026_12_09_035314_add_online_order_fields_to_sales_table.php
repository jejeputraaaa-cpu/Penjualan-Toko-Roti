<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Lepaskan foreign key lama terlebih dahulu.
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        // Izinkan transaksi tanpa akun kasir (pesanan pelanggan online).
        Schema::table('sales', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });

        // Tambahkan kembali foreign key agar transaksi tidak terhapus
        // ketika akun pegawai dihapus.
        Schema::table('sales', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->string('jenis_transaksi')->default('offline');
            $table->string('nama_pelanggan')->nullable();
            $table->string('no_telepon')->nullable();
            $table->text('alamat')->nullable();
            $table->text('catatan')->nullable();
            $table->string('bukti_transfer')->nullable();
            $table->string('status_pembayaran')->default('Terverifikasi');
        });
    }

    public function down(): void
    {
        // Hapus kolom khusus pesanan online.
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn([
                'jenis_transaksi',
                'nama_pelanggan',
                'no_telepon',
                'alamat',
                'catatan',
                'bukti_transfer',
                'status_pembayaran',
            ]);
        });

        // Kembalikan user_id menjadi wajib dan relasi lama.
        Schema::table('sales', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }
};
