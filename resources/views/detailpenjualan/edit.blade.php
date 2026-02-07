@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Detail Transaksi #{{ $transaksi->id_transaksi }}</h3>

    <form action="{{ route('detailpenjualan.update', $detail->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Produk</label>
            <input type="text" class="form-control" value="{{ $detail->produk->nama }}" readonly>
        </div>

        <div class="mb-3">
            <label>Qty</label>
            <input type="number" name="qty" class="form-control" min="1" value="{{ $detail->qty }}" required>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('detailpenjualan.index', $transaksi->id_transaksi) }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
