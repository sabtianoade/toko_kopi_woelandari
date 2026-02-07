<nav class="bg-white border-b border-gray-300">
    <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">

        <!-- KIRI -->
        <div class="flex items-center gap-6">
            <a href="{{ route('dashboard') }}" class="font-bold text-lg">
                Kasir App
            </a>

            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('pelanggans.index') }}">Pelanggan</a>
            <a href="{{ route('produk.index') }}">Produk</a>
            <a href="{{ route('kasir.index') }}">Kasir</a>
            <a href="{{ route('transaksi.index') }}">Transaksi</a>
            <a href="{{ route('detailpenjualan.index') }}">Detail Transaksi</a>
        </div>

        <!-- KANAN -->
        <div class="flex items-center gap-4">
            <span>{{ Auth::user()->name }}</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="bg-red-500 text-white px-3 py-1 rounded">
                    Logout
                </button>
            </form>
        </div>

    </div>
</nav>
