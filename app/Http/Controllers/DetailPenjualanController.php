<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DetailPenjualanController extends Controller
{
    // Tampilkan semua detail transaksi
    public function index()
    {
        $details = DetailPenjualan::with('produk', 'transaksi.pelanggan', 'transaksi.kasir')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('detailpenjualan.index', compact('details'));
    }

    // Form tambah detail
    public function create($id_transaksi)
    {
        $transaksi = Transaksi::findOrFail($id_transaksi);
        $produk = Produk::all();

        return view('detailpenjualan.create', compact('transaksi', 'produk'));
    }

    // Simpan detail
    // Simpan detail
public function store(Request $request, $id_transaksi)
{
    $request->validate([
        'id_produk' => 'required|exists:produk,id_produk',
        'qty' => 'required|numeric|min:1',
        'uang_dibayar' => 'nullable|numeric|min:0',
        'status_qris' => 'nullable|string|in:done,no',
    ]);

    $produk = Produk::findOrFail($request->id_produk);

    DetailPenjualan::create([
        'id_transaksi' => $id_transaksi,
        'id_produk' => $produk->id_produk,
        'jumlah_produk' => $request->qty,
        'harga' => $produk->harga,
        'total_sub' => $produk->harga * $request->qty,
    ]);

    // Update transaksi with payment details if provided
    $transaksi = Transaksi::findOrFail($id_transaksi);
    if ($request->has('uang_dibayar') && $request->uang_dibayar) {
        $transaksi->update([
            'uang_dibayar' => $request->uang_dibayar,
            'kembalian' => $request->uang_dibayar - $transaksi->total_bayar,
            'status_transaksi' => $request->uang_dibayar >= $transaksi->total_bayar ? 'done' : 'pending',
        ]);
    } elseif ($request->has('status_qris') && $request->status_qris) {
        $transaksi->update([
            'status_qris' => $request->status_qris,
            'status_transaksi' => $request->status_qris === 'done' ? 'done' : 'pending',
        ]);
    }

    return redirect()->route('detailpenjualan.index', $id_transaksi)
        ->with('success', 'Produk berhasil ditambahkan ke transaksi');
}

    // Tampilkan detail spesifik
    public function show($id)
    {
        $detail = DetailPenjualan::with('produk', 'transaksi.pelanggan', 'transaksi.kasir')->findOrFail($id);
        return view('detailpenjualan.show', compact('detail'));
    }

    // Form edit detail
    public function edit($id)
    {
        $detail = DetailPenjualan::with('produk', 'transaksi')->findOrFail($id);
        $produk = Produk::all();
        return view('detailpenjualan.edit', compact('detail', 'produk'));
    }

    // Update detail
    public function update(Request $request, $id)
    {
        $detail = DetailPenjualan::findOrFail($id);

        $request->validate([
            'qty' => 'required|numeric|min:1',
        ]);

        $detail->update([
            'jumlah_produk' => $request->qty,                     // 🔥 perbaikan
            'total_sub' => $detail->produk->harga * $request->qty // 🔥 perbaikan
        ]);

        return redirect()->route('detailpenjualan.index')
            ->with('success', 'Detail transaksi berhasil diperbarui');
    }

    // Hapus detail
    public function destroy($id)
    {
        $detail = DetailPenjualan::findOrFail($id);
        $detail->delete();

        return redirect()->route('detailpenjualan.index')
            ->with('success', 'Detail transaksi berhasil dihapus');
    }
}
