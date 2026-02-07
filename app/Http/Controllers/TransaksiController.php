<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // 🟢 1. Tampilkan daftar transaksi
    public function index()
    {
        $transaksis = Transaksi::with(['pelanggan', 'kasir', 'detail'])
            ->where('id_kasir', auth()->id())
            ->get();
        return view('transaksi.index', compact('transaksis'));
    }

    // 🟢 2. Form tambah transaksi
    public function create()
    {
        $pelanggan = \App\Models\Pelanggan::all();
        $kasir = \App\Models\Kasir::all();
        $produk = \App\Models\Produk::all();
        return view('transaksi.create', compact('pelanggan', 'kasir', 'produk'));
    }

    // 🟢 3. Simpan data transaksi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggans,id_pelanggan',
            'id_kasir' => 'required|exists:kasirs,id_kasir',
            'total_bayar' => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|string',
            'nomor_meja' => 'nullable|string',
            'details_json' => 'required|json',
            'uang_dibayar' => 'nullable|numeric|min:0',
            'kembalian' => 'nullable|numeric',
            'status_qris' => 'nullable|string',
            'status_transaksi' => 'nullable|string'
        ]);

        // Ensure the kasir is the logged-in user
        if ($validated['id_kasir'] != auth()->id()) {
            return redirect()->route('transaksi.index')->with('error', 'You can only create transactions for yourself.');
        }

        // Calculate kembalian for cash payments
        if ($validated['metode_pembayaran'] === 'Tunai' && isset($validated['uang_dibayar'])) {
            $validated['kembalian'] = $validated['uang_dibayar'] - $validated['total_bayar'];
        }

        // Set tanggal transaksi
        $validated['tgl_transaksi'] = now();

        $transaksi = Transaksi::create($validated);

        // Simpan detail transaksi
        $details = json_decode($request->details_json, true);
        foreach ($details as $detail) {
            \App\Models\DetailPenjualan::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'id_produk' => $detail['id_produk'],
                'qty' => $detail['qty'],
                'harga' => $detail['harga'],
                'subtotal' => $detail['subtotal']
            ]);
        }

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }

    // 🟢 4. Tampilkan detail transaksi
    public function show($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'kasir', 'detail.produk'])->findOrFail($id);

        // Authorization check: A kasir can only view their own transactions unless admin
        if (auth()->user()->role !== 'admin' && $transaksi->id_kasir !== auth()->id()) {
            return redirect()->route('transaksi.index')->with('error', 'You can only view your own transactions.');
        }

        return view('transaksi.show', compact('transaksi'));
    }

    // 🟢 5. Form edit transaksi
    public function edit($id)
    {
        $transaksi = Transaksi::with(['detail.produk'])->findOrFail($id);
        $pelanggan = \App\Models\Pelanggan::all();
        $kasir = \App\Models\Kasir::all();
        $produk = \App\Models\Produk::all();
        return view('transaksi.edit', compact('transaksi', 'pelanggan', 'kasir', 'produk'));
    }

    // 🟢 6. Update data transaksi
    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        // Authorization check: A kasir can only update their own transactions unless admin
        if (auth()->user()->role !== 'admin' && $transaksi->id_kasir !== auth()->id()) {
            return redirect()->route('transaksi.index')->with('error', 'You can only update your own transactions.');
        }

        $validated = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggans,id_pelanggan',
            'id_kasir' => 'required|exists:kasirs,id_kasir',
            'total_bayar' => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|string',
            'nomor_meja' => 'nullable|string',
            'details_json' => 'nullable|json',
            'uang_dibayar' => 'nullable|numeric|min:0',
            'kembalian' => 'nullable|numeric|min:0',
            'status_qris' => 'nullable|string',
            'status_transaksi' => 'nullable|string'
        ]);

        // Ensure the kasir is the logged-in user unless admin
        if (auth()->user()->role !== 'admin' && $validated['id_kasir'] != auth()->id()) {
            return redirect()->route('transaksi.index')->with('error', 'You can only update transactions for yourself.');
        }

        $transaksi->update($validated);

        // Update detail transaksi jika ada
        if ($request->has('details_json') && $request->details_json) {
            // Hapus detail lama
            \App\Models\DetailPenjualan::where('id_transaksi', $id)->delete();

            // Simpan detail baru
            $details = json_decode($request->details_json, true);
            foreach ($details as $detail) {
                \App\Models\DetailPenjualan::create([
                    'id_transaksi' => $id,
                    'id_produk' => $detail['id_produk'],
                    'qty' => $detail['qty'],
                    'harga' => $detail['harga'],
                    'subtotal' => $detail['subtotal']
                ]);
            }
        }

        return redirect()->route('transaksi.index')->with('success', 'Data transaksi berhasil diperbarui!');
    }

    // 🟢 7. Tampilkan struk transaksi
    public function struk($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'kasir', 'detail.produk'])->findOrFail($id);

        // Allow all kasir users to view receipts
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'kasir') {
            abort(403, 'Unauthorized access.');
        }

        return view('transaksi.struk', compact('transaksi'));
    }

    // 🟢 8. Hapus transaksi
    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        // Authorization check: A kasir can only delete their own transactions unless admin
        if (auth()->user()->role !== 'admin' && $transaksi->id_kasir !== auth()->id()) {
            return redirect()->route('transaksi.index')->with('error', 'You can only delete your own transactions.');
        }

        // Hapus detail transaksi terlebih dahulu
        \App\Models\DetailPenjualan::where('id_transaksi', $id)->delete();

        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}
