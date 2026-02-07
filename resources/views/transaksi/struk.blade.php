@extends('layouts.app')

@section('title', 'Struk Pembelian - Transaksi #' . $transaksi->id_transaksi)

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl p-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold mb-2 flex items-center">
                    <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Struk Pembelian
                </h1>
                <p class="text-blue-100">Transaksi #{{ $transaksi->id_transaksi }}</p>
            </div>
            <button onclick="window.print()" class="bg-white text-blue-600 px-6 py-3 rounded-xl font-bold hover:bg-blue-50 transition-all duration-300 flex items-center shadow-lg hover:shadow-xl transform hover:scale-105 print:hidden">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Cetak Struk
            </button>
        </div>
    </div>

    <!-- Receipt Content -->
    <div class="max-w-2xl mx-auto">
        <div class="card p-8 bg-white shadow-2xl border-2 border-gray-100">
            <!-- Store Header -->
            <div class="text-center mb-8 pb-6 border-b-2 border-dashed border-gray-300">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Toko Kopi Woelandari</h2>
                <p class="text-gray-600">Jl. Panglima Sudirman VII</p>
                <p class="text-gray-600">Telp: 089677718775</p>
            </div>

            <!-- Transaction Info -->
            <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                <div>
                    <p class="text-gray-600">No. Transaksi:</p>
                    <p class="font-semibold text-gray-900">#{{ $transaksi->id_transaksi }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Tanggal:</p>
                    <p class="font-semibold text-gray-900">{{ \Carbon\Carbon::parse($transaksi->tgl_transaksi)->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Pelanggan:</p>
                    <p class="font-semibold text-gray-900">{{ $transaksi->pelanggan ? $transaksi->pelanggan->nama : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Kasir:</p>
                    <p class="font-semibold text-gray-900">{{ $transaksi->kasir ? $transaksi->kasir->nama : 'N/A' }}</p>
                </div>
                @if($transaksi->nomor_meja)
                <div>
                    <p class="text-gray-600">Nomor Meja:</p>
                    <p class="font-semibold text-gray-900">{{ $transaksi->nomor_meja }}</p>
                </div>
                @endif
                <div>
                    <p class="text-gray-600">Metode Pembayaran:</p>
                    <p class="font-semibold text-gray-900">{{ $transaksi->metode_pembayaran }}</p>
                </div>
            </div>

            <!-- Items Table -->
            <div class="mb-6">
                <div class="border-t border-b border-gray-300 py-2 mb-4">
                    <div class="grid grid-cols-12 gap-2 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <div class="col-span-5">Produk</div>
                        <div class="col-span-2 text-center">Qty</div>
                        <div class="col-span-3 text-right">Harga</div>
                        <div class="col-span-2 text-right">Subtotal</div>
                    </div>
                </div>

                <div class="space-y-2">
                    @foreach($transaksi->detail as $index => $item)
                        <div class="grid grid-cols-12 gap-2 text-sm py-2 px-2 rounded-lg bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-200 shadow-sm hover:shadow-md transition-all duration-200 {{ $index === 0 ? 'ring-2 ring-blue-400 ring-opacity-50' : '' }}">
                            @if($index === 0)
                                <div class="col-span-12 mb-1">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gradient-to-r from-yellow-400 to-orange-500 text-white shadow-sm">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                                        </svg>
                                        TOP 1 ITEM
                                    </span>
                                </div>
                            @endif
                            <div class="col-span-5 font-semibold text-gray-800 flex items-center">
                                <span class="w-2 h-2 bg-blue-500 rounded-full mr-2 {{ $index > 0 ? 'opacity-50' : '' }}"></span>
                                {{ $item->produk->nama_produk ?? 'Produk tidak ditemukan' }}
                            </div>
                            <div class="col-span-2 text-center font-medium text-blue-600 bg-blue-100 rounded px-1 py-0.5">{{ $item->qty ?? $item->jumlah_produk }}</div>
                            <div class="col-span-3 text-right font-medium text-green-600">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                            <div class="col-span-2 text-right font-bold text-purple-600 bg-purple-100 rounded px-2 py-0.5">Rp {{ number_format($item->subtotal ?? $item->total_sub, 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Total Section -->
            <div class="border-t-2 border-dashed border-gray-400 pt-4">
                <div class="flex justify-between items-center text-lg font-bold text-gray-900">
                    <span>TOTAL:</span>
                    <span class="text-2xl text-green-600">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                </div>
                @if($transaksi->uang_dibayar && $transaksi->kembalian)
                <div class="flex justify-between items-center text-sm text-gray-600 mt-2">
                    <span>Uang Dibayar:</span>
                    <span>Rp {{ number_format($transaksi->uang_dibayar, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center text-sm text-gray-600">
                    <span>Kembalian:</span>
                    <span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
                </div>
                @endif
            </div>

            <!-- Footer -->
            <div class="text-center mt-8 pt-6 border-t border-dashed border-gray-300">
                <p class="text-gray-600 text-sm mb-2">Terima Kasih Atas Kunjungan Anda</p>
                <p class="text-gray-500 text-xs">Selamat menikmati seduhan kami.</p>
                <p class="text-gray-500 text-xs">Password WiFi: belokkirilangsungngopi</p>
                <p class="text-gray-500 text-xs mt-4">Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>

        <!-- Action Buttons (Hidden on Print) -->
        <div class="flex justify-center space-x-4 mt-6 print:hidden">
            <a href="{{ route('transaksi.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>
            <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Cetak Struk
            </button>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .card, .card * {
        visibility: visible;
    }
    .card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        max-width: none;
        box-shadow: none;
        border: none;
    }
    .print\\:hidden {
        display: none !important;
    }
}
</style>
@endsection
