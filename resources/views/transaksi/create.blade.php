@extends('layouts.app')

@section('title', 'Buat Transaksi Baru')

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
                    Buat Transaksi Baru
                </h1>
                <p class="text-blue-100">Pilih produk dan buat transaksi penjualan</p>
            </div>
            <a href="{{ route('transaksi.index') }}" class="bg-white/20 text-white px-6 py-3 rounded-xl font-semibold hover:bg-white/30 transition-all duration-300 flex items-center backdrop-blur-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- ===================== PRODUCT SELECTION ===================== --}}
        <div class="xl:col-span-2 space-y-6">
            <!-- Customer & Cashier Selection -->
            <div class="card p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Informasi Transaksi
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pelanggan</label>
                        <select id="selPelanggan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($pelanggan as $p)
                                <option value="{{ $p->id_pelanggan }}">{{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kasir</label>
                        <select id="selKasir" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- Pilih Kasir --</option>
                            @foreach($kasir as $k)
                                <option value="{{ $k->id_kasir }}">{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                        <select id="selMetode" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- Pilih Metode --</option>
                            <option value="Tunai">Tunai</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Kartu Kredit">Kartu Kredit</option>
                            <option value="Transfer">Transfer</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Meja</label>
                        <input type="text" id="inpMeja" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan nomor meja">
                    </div>
                </div>

                <!-- Payment Details Section -->
                <div id="paymentDetails" class="mt-4 p-4 bg-gray-50 rounded-lg" style="display: none;">
                    <h4 class="text-lg font-semibold text-gray-800 mb-3">Detail Pembayaran</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Cash Payment Fields -->
                        <div id="cashFields" style="display: none;">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Uang Dibayar</label>
                                <input type="number" id="inpUangDibayar" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="0" min="0">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kembalian</label>
                                <input type="number" id="inpKembalian" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 bg-gray-100" placeholder="0" readonly>
                            </div>
                        </div>
                        <!-- QRIS Payment Fields -->
                        <div id="qrisFields" style="display: none;">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status QRIS</label>
                                <select id="selStatusQris" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">-- Pilih Status --</option>
                                    <option value="pending">Pending</option>
                                    <option value="done">Done</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        Pilih Produk
                    </h3>
                    <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full">{{ $produk->count() }} produk tersedia</span>
                </div>

                <!-- Search Bar -->
                <div class="mb-4">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="text" id="productSearch" class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Cari produk...">
                    </div>
                </div>

                <p class="text-gray-600 mb-4">Klik produk untuk menambah ke keranjang. Sesuaikan jumlah sebelum menambah.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" id="productGrid">
                    @foreach($produk as $pr)
                        <div class="product-card bg-white border border-gray-200 rounded-xl p-4 hover:shadow-lg hover:border-blue-300 transition-all duration-300 cursor-pointer group"
                             data-id="{{ $pr->id_produk }}"
                             data-nama="{{ $pr->nama_produk }}"
                             data-harga="{{ $pr->harga }}"
                             data-stok="{{ $pr->stok }}">

                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">{{ $pr->nama_produk }}</h4>
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">{{ $pr->kategori }}</span>
                            </div>

                            <p class="text-green-600 font-bold text-lg mb-2">Rp {{ number_format($pr->harga, 0, ',', '.') }}</p>
                            <p class="text-sm text-gray-500 mb-3">Stok: <span class="font-medium">{{ $pr->stok }}</span></p>

                            <div class="flex items-center space-x-2">
                                <input class="qty-input w-16 px-2 py-1 border border-gray-300 rounded-lg text-center focus:ring-blue-500 focus:border-blue-500"
                                       type="number" min="1" max="{{ $pr->stok }}" value="1" data-for="{{ $pr->id_produk }}">
                                <button class="btn-add flex-1 bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg font-medium transition-colors flex items-center justify-center"
                                        data-id="{{ $pr->id_produk }}">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Tambah
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ===================== CART SECTION ===================== --}}
        <div class="space-y-6">
            <div class="card p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.1 5H19M7 13l-1.1 5M7 13l-1.1-5m2.2 5H6.7m2.6 0h2.6m-2.6 0l1.1-5m2.6 5l1.1-5m-2.6 0H9.9"></path>
                    </svg>
                    Keranjang Belanja
                </h3>

                <div class="space-y-3 mb-4" id="cartItems">
                    <div class="empty-cart text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.1 5H19M7 13l-1.1 5M7 13l-1.1-5m2.2 5H6.7m2.6 0h2.6m-2.6 0l1.1-5m2.6 5l1.1-5m-2.6 0H9.9"></path>
                        </svg>
                        <p>Keranjang kosong</p>
                        <p class="text-sm">Pilih produk untuk memulai</p>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <div class="flex justify-between items-center text-lg font-bold">
                        <span class="text-gray-900">Total:</span>
                        <span class="text-green-600" id="grandTotal">Rp 0</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card p-6">
                <form id="transaksiForm" action="{{ route('transaksi.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_pelanggan" id="hid_pelanggan">
                    <input type="hidden" name="id_kasir" id="hid_kasir">
                    <input type="hidden" name="metode_pembayaran" id="hid_metode">
                    <input type="hidden" name="nomor_meja" id="hid_meja">
                    <input type="hidden" name="total_bayar" id="hid_total" value="0">
                    <input type="hidden" name="details_json" id="hid_details" value="[]">
                    <input type="hidden" name="uang_dibayar" id="hid_uang_dibayar" value="0">
                    <input type="hidden" name="kembalian" id="hid_kembalian" value="0">
                    <input type="hidden" name="status_qris" id="hid_status_qris" value="">
                    <input type="hidden" name="status_transaksi" id="hid_status_transaksi" value="pending">

                    <div class="space-y-3">
                        <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-6 py-3 rounded-xl font-bold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Simpan Transaksi
                        </button>
                        <a href="{{ route('transaksi.index') }}" class="w-full bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-semibold transition-colors flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
  // Helper Format Rupiah
  function formatRupiah(n){ return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."); }

  const cart = [];

  function recalc(){
    const cartContainer = document.getElementById('cartItems');
    const emptyCart = cartContainer.querySelector('.empty-cart');
    let total = 0;

    // Clear existing items except empty cart message
    const existingItems = cartContainer.querySelectorAll('.cart-item');
    existingItems.forEach(item => item.remove());

    if(cart.length === 0){
      emptyCart.style.display = 'block';
    }else{
      emptyCart.style.display = 'none';

      cart.forEach((it, idx) => {
        const itemDiv = document.createElement('div');
        itemDiv.className = 'cart-item bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow';
        itemDiv.innerHTML = `
          <div class="flex justify-between items-start mb-3">
            <div class="flex-1">
              <h4 class="font-semibold text-gray-900 text-sm">${it.nama}</h4>
              <p class="text-xs text-gray-500">${formatRupiah(it.harga)} × ${it.qty}</p>
            </div>
            <button type="button" class="btn-remove text-red-500 hover:text-red-700 p-1 rounded transition-colors" data-idx="${idx}" title="Hapus">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
            </button>
          </div>
          <div class="flex justify-between items-center">
            <span class="text-sm text-gray-600">Qty: ${it.qty}</span>
            <span class="font-bold text-green-600">${formatRupiah(it.subtotal)}</span>
          </div>
        `;
        cartContainer.appendChild(itemDiv);
        total += it.subtotal;
      });
    }

    document.getElementById('grandTotal').innerText = formatRupiah(total);
    document.getElementById('hid_total').value = total;
    document.getElementById('hid_details').value = JSON.stringify(cart);
  }

  // Tambahkan Produk ke Keranjang
  document.addEventListener('DOMContentLoaded', function(){
    console.log('DOM loaded, attaching event listeners...');
    const buttons = document.querySelectorAll('.btn-add');
    console.log('Found', buttons.length, 'add buttons');

    buttons.forEach(btn=>{
      btn.addEventListener('click', function(){
        console.log('Button clicked, data-id:', this.dataset.id);
        const pid = this.dataset.id;
        const card = document.querySelector('.product-card[data-id="'+pid+'"]');
        console.log('Found card:', card);

        if(!card) {
          console.error('Product card not found for id:', pid);
          alert('Error: Product card not found!');
          return;
        }

        const nama = card.dataset.nama;
        const harga = parseInt(card.dataset.harga);
        const stok = parseInt(card.dataset.stok);
        const qtyInput = card.querySelector('.qty-input');
        let qty = parseInt(qtyInput.value) || 1;

        console.log('Product data:', {nama, harga, stok, qty});

        if(qty < 1) qty = 1;
        if(qty > stok){
          alert('Jumlah melebihi stok yang tersedia!');
          return;
        }

        const exists = cart.find(i=>i.id_produk == pid);
        if(exists){
          if(exists.qty + qty > stok){
            alert('Jumlah total melebihi stok yang tersedia!');
            return;
          }
          exists.qty += qty;
          exists.subtotal = exists.qty * exists.harga;
        }else{
          cart.push({ id_produk: pid, nama: nama, harga: harga, qty: qty, subtotal: harga*qty });
        }

        console.log('Cart after adding:', cart);

        // Show success feedback
        this.innerHTML = '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Ditambah!';
        this.classList.add('bg-green-500', 'hover:bg-green-600');
        setTimeout(() => {
          this.innerHTML = '<svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>Tambah';
          this.classList.remove('bg-green-500', 'hover:bg-green-600');
        }, 1000);

        recalc();
      });
    });

    // Hapus Item Keranjang
    document.getElementById('cartItems').addEventListener('click', function(e){
      if(e.target.closest('.btn-remove')){
        const idx = parseInt(e.target.closest('.btn-remove').dataset.idx);
        cart.splice(idx,1);
        recalc();
      }
    });

    // Validasi & Sync Data Sebelum Submit
    document.getElementById('transaksiForm').addEventListener('submit', function(e){
      const selP = document.getElementById('selPelanggan').value;
      const selK = document.getElementById('selKasir').value;
      const selM = document.getElementById('selMetode').value;
      const inpMeja = document.getElementById('inpMeja').value.trim();
      const loggedInUserName = '{{ Auth::user()->nama }}';

      if(!selP){
        e.preventDefault();
        alert('Silakan pilih pelanggan terlebih dahulu!');
        return false;
      }
      if(!selM){
        e.preventDefault();
        alert('Silakan pilih metode pembayaran!');
        return false;
      }
      if(!inpMeja){
        e.preventDefault();
        alert('Silakan masukkan nomor meja!');
        return false;
      }
      if(cart.length === 0){
        e.preventDefault();
        alert('Silakan tambahkan minimal 1 produk ke keranjang!');
        return false;
      }

      // Check if selected kasir name matches logged-in user name
      const selectedKasirOption = document.getElementById('selKasir').options[document.getElementById('selKasir').selectedIndex];
      const selectedKasirName = selectedKasirOption ? selectedKasirOption.text : '';
      if(selectedKasirName !== loggedInUserName){
        e.preventDefault();
        alert('Tidak bisa membuat transaksi');
        return false;
      }

      document.getElementById('hid_pelanggan').value = selP;
      document.getElementById('hid_kasir').value = selK;
      document.getElementById('hid_metode').value = selM;
      document.getElementById('hid_meja').value = inpMeja;

      // Set payment details based on method
      if(selM === 'Tunai'){
        const uangDibayar = parseFloat(document.getElementById('inpUangDibayar').value) || 0;
        const kembalian = parseFloat(document.getElementById('inpKembalian').value) || 0;
        document.getElementById('hid_uang_dibayar').value = uangDibayar;
        document.getElementById('hid_kembalian').value = kembalian;
        document.getElementById('hid_status_qris').value = '';
        document.getElementById('hid_status_transaksi').value = uangDibayar >= parseFloat(document.getElementById('hid_total').value) ? 'done' : 'pending';
      }else if(selM === 'QRIS'){
        const statusQris = document.getElementById('selStatusQris').value;
        document.getElementById('hid_uang_dibayar').value = 0;
        document.getElementById('hid_kembalian').value = 0;
        document.getElementById('hid_status_qris').value = statusQris;
        document.getElementById('hid_status_transaksi').value = statusQris === 'done' ? 'done' : 'pending';
      }else{
        document.getElementById('hid_uang_dibayar').value = 0;
        document.getElementById('hid_kembalian').value = 0;
        document.getElementById('hid_status_qris').value = '';
        document.getElementById('hid_status_transaksi').value = 'done';
      }
    });

    // Product Search Functionality
    const searchInput = document.getElementById('productSearch');
    searchInput.addEventListener('input', function() {
      const query = this.value.toLowerCase();
      const cards = document.querySelectorAll('.product-card');
      let visibleCount = 0;

      cards.forEach(card => {
        const nama = card.dataset.nama.toLowerCase();
        if (nama.includes(query)) {
          card.style.display = '';
          visibleCount++;
        } else {
          card.style.display = 'none';
        }
      });

      // Update the count
      const countSpan = document.querySelector('.text-sm.text-gray-500.bg-gray-100');
      if (countSpan) {
        countSpan.textContent = visibleCount + ' produk tersedia';
      }
    });

    // Payment Method Change Handler
    document.getElementById('selMetode').addEventListener('change', function(){
      const metode = this.value;
      const paymentDetails = document.getElementById('paymentDetails');
      const cashFields = document.getElementById('cashFields');
      const qrisFields = document.getElementById('qrisFields');

      if(metode === 'Tunai'){
        paymentDetails.style.display = 'block';
        cashFields.style.display = 'block';
        qrisFields.style.display = 'none';
        document.getElementById('hid_status_transaksi').value = 'pending';
      }else if(metode === 'QRIS'){
        paymentDetails.style.display = 'block';
        cashFields.style.display = 'none';
        qrisFields.style.display = 'block';
        document.getElementById('hid_status_transaksi').value = 'pending';
      }else{
        paymentDetails.style.display = 'none';
        cashFields.style.display = 'none';
        qrisFields.style.display = 'none';
        document.getElementById('hid_status_transaksi').value = 'done';
      }
    });

    // Cash Amount Change Handler
    document.getElementById('inpUangDibayar').addEventListener('input', function(){
      const uangDibayar = parseFloat(this.value) || 0;
      const total = parseFloat(document.getElementById('hid_total').value) || 0;
      const kembalian = uangDibayar - total;
      document.getElementById('inpKembalian').value = kembalian >= 0 ? kembalian : 0;
      document.getElementById('hid_kembalian').value = kembalian >= 0 ? kembalian : 0;
    });

    // Initialize cart display
    recalc();
  });
</script>
@endpush
