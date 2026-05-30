@extends('layouts.app')

@section('title', 'Katalog Roti')

@section('content')
<div class="container">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Katalog Roti</h2>
        <p class="text-muted">Pilih roti favoritmu dan tambahkan ke keranjang.</p>
    </div>

    <div class="row">
        {{-- Kita asumsikan ada variabel $products dari controller --}}
        {{-- Jika kosong, kita tampilkan contoh statis dulu menggunakan mock if --}}
        @if(isset($products) && count($products) > 0)
            @foreach($products as $product)
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm">
                    {{-- Placeholder image --}}
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1598373182133-52452f7691ef?q=80&w=500&auto=format&fit=crop' }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($product->description, 80) }}</p>
                        <h6 class="text-primary fw-bold mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h6>
                        
                        <div class="mt-auto">
                            <form action="/cart/add" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="btn btn-outline-primary w-100">
                                    <i class="fa-solid fa-cart-plus"></i> Tambah ke Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12 text-center py-5">
                <div class="bg-white p-5 rounded shadow-sm border-0">
                    <i class="fa-solid fa-bread-slice fa-4x text-muted mb-4"></i>
                    <h3 class="fw-bold text-dark">Belum Ada Produk</h3>
                    <p class="text-muted mb-0">Maaf, saat ini belum ada produk roti yang tersedia di katalog kami. Silakan kembali lagi nanti!</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
