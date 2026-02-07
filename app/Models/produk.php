<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;



    protected $primaryKey = 'id_produk'; // kalau PK kamu ini

    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'gambar'
    ];
}
