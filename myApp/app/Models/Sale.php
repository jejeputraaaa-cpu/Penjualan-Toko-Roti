<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tanggal',
        'total',
        'metode_bayar',
        'status',
        'jenis_transaksi',
        'nama_pelanggan',
        'no_telepon',
        'alamat',
        'catatan',
        'bukti_transfer',
        'status_pembayaran',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }
}
