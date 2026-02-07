@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl p-6 text-white">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold mb-2 flex items-center">
                    <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    Daftar Produk
                </h1>
                <p class="text-blue-100">Kelola semua produk dalam inventaris</p>
            </div>
            @if(auth()->user()->role !== 'kasir')
            <a href="{{ route('produk.create') }}" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-8 py-4 rounded-xl font-bold hover:from-green-600 hover:to-green-700 transition-all duration-300 flex items-center shadow-xl transform hover:scale-105 border-2 border-green-400">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span class="text-lg">Tambah Produk</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Search Bar -->
    <div class="card p-6">
        <form method="GET" action="{{ route('produk.index') }}" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" name="search" class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Cari produk..." value="{{ $search ?? '' }}">
                </div>
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Cari
            </button>
        </form>
    </div>

    <!-- Category Tabs -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('produk.index', array_merge(request()->query(), ['kategori' => null])) }}"
               class="px-4 py-2 rounded-lg font-semibold transition-colors {{ !$kategori ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Semua
            </a>
            <a href="{{ route('produk.index', array_merge(request()->query(), ['kategori' => 'Makanan'])) }}"
               class="px-4 py-2 rounded-lg font-semibold transition-colors {{ $kategori == 'Makanan' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Makanan
            </a>
            <a href="{{ route('produk.index', array_merge(request()->query(), ['kategori' => 'Minuman'])) }}"
               class="px-4 py-2 rounded-lg font-semibold transition-colors {{ $kategori == 'Minuman' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Minuman
            </a>
            <a href="{{ route('produk.index', array_merge(request()->query(), ['kategori' => 'Cemilan'])) }}"
               class="px-4 py-2 rounded-lg font-semibold transition-colors {{ $kategori == 'Cemilan' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Cemilan
            </a>

        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($produk as $p)
            <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition duration-300 hover:-translate-y-1 relative h-64 overflow-hidden">
                @if($p->gambar)
                    <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama_produk }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
                <!-- Overlay for product name at top -->
                <div class="absolute top-0 left-0 right-0 bg-black bg-opacity-70 text-white p-2">
                    <h5 class="font-bold text-center" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.8);">{{ $p->nama_produk }}</h5>
                </div>
                <!-- Overlay for details at bottom -->
                <div class="absolute bottom-0 left-0 right-0 text-white p-2">
                    <p class="text-sm mb-1">{{ $p->kategori }}</p>
                    <p class="font-bold text-green-300 mb-1">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                    <p class="text-sm mb-2">Stok: {{ $p->stok }}</p>
                    @if(auth()->user()->role !== 'kasir')
                    <div class="flex justify-between">
                        <a href="{{ route('produk.edit', ['produk' => $p->id_produk]) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-xs flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </a>
                        <button class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs flex items-center" data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $p->id_produk }}">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Hapus
                        </button>
                    </div>

                    <!-- Delete Modal -->
                    <div id="deleteModal{{ $p->id_produk }}" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
                        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                            <div class="mt-3 text-center">
                                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-lg leading-6 font-medium text-gray-900 mt-4">Konfirmasi Hapus</h3>
                                <div class="mt-2 px-7 py-3">
                                    <p class="text-sm text-gray-500">
                                        Apakah Anda yakin ingin menghapus produk "<strong>{{ $p->nama_produk }}</strong>"?
                                    </p>
                                </div>
                                <div class="flex items-center px-4 py-3">
                                    <button id="cancelBtn{{ $p->id_produk }}" class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300 mr-3">
                                        Batal
                                    </button>
                                    <form action="{{ route('produk.destroy', ['produk' => $p->id_produk]) }}" method="POST" class="w-full">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-blue-100 text-blue-800 p-4 rounded text-center">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Tidak ada produk ditemukan.
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($produk->hasPages())
        <div class="mt-6">
            {{ $produk->appends(request()->query())->links() }}
        </div>
    @endif


</div>

<script>
    // Modal functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Handle delete button clicks
        document.querySelectorAll('[data-bs-toggle="modal"]').forEach(button => {
            button.addEventListener('click', function() {
                const target = this.getAttribute('data-bs-target');
                const modal = document.querySelector(target);
                if (modal) {
                    modal.classList.remove('hidden');
                }
            });
        });

        // Handle cancel button clicks
        document.querySelectorAll('[id^="cancelBtn"]').forEach(button => {
            button.addEventListener('click', function() {
                const modalId = this.id.replace('cancelBtn', 'deleteModal');
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.classList.add('hidden');
                }
            });
        });

        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('bg-gray-600')) {
                e.target.classList.add('hidden');
            }
        });
    });
</script>
@endsection
