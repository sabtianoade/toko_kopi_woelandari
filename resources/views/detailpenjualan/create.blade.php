@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Tambah Produk ke Transaksi #{{ $transaksi->id_transaksi }}</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach</ul>
        </div>
    @endif

    <form action="{{ route('detailpenjualan.store', $transaksi->id_transaksi) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Produk</label>
            <select name="id_produk" class="form-control" required>
                <option value="">-- Pilih Produk --</option>
                @foreach($produk as $p)
                    <option value="{{ $p->id_produk }}">{{ $p->nama }} (Rp {{ number_format($p->harga,0,',','.') }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Qty</label>
            <input type="number" name="qty" class="form-control" min="1" required>
        </div>

        <!-- Payment Details Section -->
        @if($transaksi->metode_pembayaran == 'Tunai')
        <div class="mb-3">
            <label>Uang Dibayar</label>
            <input type="number" name="uang_dibayar" class="form-control" min="0" placeholder="Masukkan jumlah uang yang dibayar">
        </div>
        @elseif($transaksi->metode_pembayaran == 'QRIS')
        <div class="mb-3">
            <label>Status QRIS</label>
            <select name="status_qris" class="form-control">
                <option value="">-- Pilih Status --</option>
                <option value="done">Done</option>
                <option value="no">No</option>
            </select>
        </div>
        @endif

        <button class="btn btn-success">Tambah</button>
        <a href="{{ route('detailpenjualan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
