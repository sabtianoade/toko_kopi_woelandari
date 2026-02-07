<?php 

use App\Http\Controllers\{
    PelangganController,
    KasirController,
    ProdukController,
    TransaksiController,
    DetailTransaksiController
};

Route::apiResource('pelanggans', PelangganController::class);
Route::apiResource('kasirs', KasirController::class);
Route::apiResource('produks', ProdukController::class);
Route::apiResource('transaksis', TransaksiController::class);
Route::apiResource('detail-transaksis', DetailTransaksiController::class);
