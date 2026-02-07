<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis';
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'id_pelanggan',
        'id_kasir',
        'tgl_transaksi',
        'total_bayar',
        'metode_pembayaran',
        'nomor_meja',
        'uang_dibayar',
        'kembalian',
        'status_qris',
        'status_transaksi',
    ];

    public $timestamps = false;

    // RELASI
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function kasir()
    {
        return $this->belongsTo(Kasir::class, 'id_kasir', 'id_kasir');
    }

    public function detail()
    {
        return $this->hasMany(DetailPenjualan::class, 'id_transaksi', 'id_transaksi');
    }
}
