@extends('layouts.app')

@section('content')
    <h2>Dashboard</h2>

    <div style="display:flex; gap:20px; flex-wrap:wrap;">
        <div class="card" style="flex:1;">
            <h4>Pelanggan</h4>
            <h2>{{ \App\Models\Pelanggan::count() }}</h2>
        </div>
        <div class="card" style="flex:1;">
            <h4>Produk</h4>
            <h2>{{ \App\Models\Produk::count() }}</h2>
        </div>
        <div class="card" style="flex:1;">
            <h4>Transaksi</h4>
            <h2>{{ \App\Models\Transaksi::count() }}</h2>
        </div>
        <div class="card" style="flex:1;">
            <h4>Detail Transaksi</h4>
            <h2>{{ \App\Models\detailpenjualan::count() }}</h2>
        </div>
    </div>
@endsection
