<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $kategori = $request->kategori;

        $produkQuery = Produk::when($search, function ($query, $search) {
            return $query->where('nama_produk', 'like', "%" . $search . "%");
        })->when($kategori, function ($query, $kategori) {
            return $query->where('kategori', $kategori);
        });

        $produk = $produkQuery->paginate(12);

        // Get products grouped by category for the lists
        $produkByKategori = Produk::when($search, function ($query, $search) {
            return $query->where('nama_produk', 'like', "%" . $search . "%");
        })->get()->groupBy('kategori');

        return view('produk.index', compact('produk', 'search', 'kategori', 'produkByKategori'));
    }


    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama_produk' => 'required',
        'harga' => 'required|numeric',
        'stok' => 'required|numeric',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $data = $request->all();

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('produk', 'public');
    }

    Produk::create($data);

    return redirect()->route('produk.index')->with('success', 'Produk ditambahkan');
}


    public function edit($id)
    {
        if (auth()->user()->role === 'kasir') {
            return redirect()->route('produk.index')->with('error', 'Anda tidak memiliki izin untuk mengedit produk.');
        }
        $produk = Produk::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role === 'kasir') {
            return redirect()->route('produk.index')->with('error', 'Anda tidak memiliki izin untuk mengedit produk.');
        }
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $produk = Produk::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($produk->gambar && file_exists(storage_path('app/public/' . $produk->gambar))) {
                unlink(storage_path('app/public/' . $produk->gambar));
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy($id)
    {
        if (auth()->user()->role === 'kasir') {
            return redirect()->route('produk.index')->with('error', 'Anda tidak memiliki izin untuk menghapus produk.');
        }
        $produk = Produk::findOrFail($id);

        // Delete associated image file if exists
        if ($produk->gambar && file_exists(storage_path('app/public/' . $produk->gambar))) {
            unlink(storage_path('app/public/' . $produk->gambar));
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
    }

    
}
