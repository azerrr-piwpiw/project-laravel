@extends('layouts.h_transaksi')

@section('title', 'Transaksi')

@section('content')
<div class="products">
    <div class="row g-3">
        @foreach($barang as $b)
        <div class="col-md-3">
            <div class="product-card">
                {{-- tampilkan gambar barang --}}
                <img src="{{ asset('images/'.$b->gambar) }}" alt="{{ $b->nama_barang }}" class="img-fluid">
                <div class="p-2 text-center">
                    <h6>{{ $b->nama_barang }}</h6>
                    <p class="mb-1">Rp {{ number_format($b->harga_jual,0,',','.') }}</p>
                    <button class="btn btn-success btn-sm add-to-cart" 
                        data-id="{{ $b->id }}" 
                        data-nama="{{ $b->nama_barang }}" 
                        data-harga="{{ $b->harga_jual }}"
                        data-gambar="{{ $b->gambar }}">
                        +
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- FORM untuk simpan transaksi --}}
<form action="{{ route('transaksi.store') }}" method="POST" id="cart-form">
    @csrf
    <div class="cart mt-4">
        <h6>Keranjang</h6>
        <div id="cart-items"></div>
        <hr>
        <div class="d-flex justify-content-between">
            <strong>Total:</strong>
            <span id="cart-total">Rp 0</span>
        </div>
        {{-- input hidden keranjang akan disuntikkan lewat JS --}}
        <div id="cart-hidden-inputs"></div>

        <button type="submit" class="btn btn-warning w-100 mt-2">Pesan Sekarang</button>
        <button type="button" class="btn btn-light w-100 mt-2" onclick="clearCart()">Kosongkan Keranjang</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    let cart = [];

    function renderCart() {
        let cartItems = document.getElementById("cart-items");
        let hiddenInputs = document.getElementById("cart-hidden-inputs");
        let total = 0;
        cartItems.innerHTML = "";
        hiddenInputs.innerHTML = "";

        cart.forEach((item, index) => {
            total += item.harga * item.jumlah;

            // tampilkan item di keranjang
            cartItems.innerHTML += `
                <div class="d-flex align-items-center mb-2">
                    <img src="{{ asset('images') }}/${item.gambar}" width="50" height="50" class="me-2 rounded">
                    <div class="flex-grow-1">
                        <small>${item.nama}</small><br>
                        Rp ${item.harga.toLocaleString()}
                    </div>
                    <button type="button" class="btn-minus btn btn-sm btn-outline-danger" onclick="updateQty(${item.id}, -1)">-</button>
                    <span class="mx-2">${item.jumlah}</span>
                    <button type="button" class="btn-plus btn btn-sm btn-outline-success" onclick="updateQty(${item.id}, 1)">+</button>
                </div>
            `;

            // hidden input agar bisa dikirim ke backend
            hiddenInputs.innerHTML += `
                <input type="hidden" name="barang_id[]" value="${item.id}">
                <input type="hidden" name="jumlah[]" value="${item.jumlah}">
            `;
        });

        document.getElementById("cart-total").innerText = "Rp " + total.toLocaleString();
    }

    function updateQty(id, change) {
        let item = cart.find(i => i.id == id);
        if(item){
            item.jumlah += change;
            if(item.jumlah <= 0) cart = cart.filter(i => i.id != id);
            renderCart();
        }
    }

    function clearCart() {
        cart = [];
        renderCart();
    }

    document.querySelectorAll(".add-to-cart").forEach(btn => {
        btn.addEventListener("click", function(){
            let id = this.dataset.id;
            let nama = this.dataset.nama;
            let harga = parseInt(this.dataset.harga);
            let gambar = this.dataset.gambar;

            let existing = cart.find(i => i.id == id);
            if(existing){
                existing.jumlah++;
            } else {
                cart.push({id:id, nama:nama, harga:harga, jumlah:1, gambar:gambar});
            }
            renderCart();
        });
    });
</script>
@endpush
