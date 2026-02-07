<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    // tampilkan daftar kasir
    public function index()
    {
        $kasirs = Kasir::all();
        return view('kasir.index', compact('kasirs'));
    }

    // form tambah kasir
    public function create()
    {
        return view('kasir.create');
    }

    // simpan kasir baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'password' => 'required|string|min:6',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        Kasir::create($validated);

        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil ditambahkan');
    }

    // form edit kasir
    public function edit($id)
    {
        $kasir = Kasir::findOrFail($id);
        return view('kasir.edit', compact('kasir'));
    }

    // update kasir
    public function update(Request $request, $id)
    {
        $kasir = Kasir::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'password' => 'nullable|string|min:6',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $kasir->update($validated);

        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil diupdate');
    }

    // hapus kasir
    public function destroy($id)
    {
        $kasir = Kasir::findOrFail($id);
        $kasir->delete();

        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil dihapus');
    }
}
