@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 style="color: #1e40af;">Detail Penjualan</h2>
    <a href="{{ route('detailpenjualan.create') }}" class="btn mb-3" style="background-color: #1e40af; color: white;">Tambah Detail</a>

    @if(session('success'))
        <div class="alert" style="background-color: #e0f2fe; color: #1e40af; border-color: #1e40af;">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead style="background-color: #1e40af; color: white;">
            <tr>
                <th>ID</th>
                <th>Transaksi</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detail as $d)
            <tr>
                <td>{{ $d->id_detail }}</td>
                <td>{{ $d->transaksi->id_transaksi }}</td>
                <td>{{ $d->produk->nama_produk }}</td>
                <td>{{ $d->jumlah }}</td>
                <td>{{ $d->subtotal }}</td>
                <td>
                    <a href="{{ route('detail_penjualan.edit', $d->id_detail) }}" class="btn btn-sm" style="background-color: #3b82f6; color: white;">Edit</a>

                    <form action="{{ route('detail_penjualan.destroy', $d->id_detail) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin?')" class="btn btn-sm" style="background-color: #dc2626; color: white;">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
