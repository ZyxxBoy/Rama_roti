@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container">
    <h2 class="fw-bold mb-4"><i class="fa-solid fa-cart-shopping"></i> Keranjang Belanja</h2>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-borderless align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-4">Produk</th>
                            <th scope="col" class="text-center">Harga</th>
                            <th scope="col" class="text-center">Kuantitas</th>
                            <th scope="col" class="text-center">Subtotal</th>
                            <th scope="col" class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total = 0;
                        @endphp
                        
                        {{-- Asumsi ada variabel $carts yang berisi data dari tabel carts join products --}}
                        @if(isset($carts) && count($carts) > 0)
                            @foreach($carts as $item)
                                @php
                                    $subtotal = $item->product->price * $item->quantity;
                                    $total += $subtotal;
                                @endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $item->product->image ?? 'https://images.unsplash.com/photo-1598373182133-52452f7691ef?q=80&w=100&auto=format&fit=crop' }}" class="rounded me-3" width="60" height="60" style="object-fit: cover;" alt="Product">
                                            <div>
                                                <h6 class="mb-0 fw-bold">{{ $item->product->name }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <form action="/cart/update/{{ $item->id }}" method="POST" class="d-flex justify-content-center align-items-center">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="form-control form-control-sm text-center" style="width: 70px;">
                                            <button type="submit" class="btn btn-sm btn-light ms-1"><i class="fa-solid fa-rotate"></i></button>
                                        </form>
                                    </td>
                                    <td class="text-center fw-bold text-primary">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                    <td class="text-center pe-4">
                                        <form action="/cart/delete/{{ $item->id }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <h5 class="text-muted mb-3"><i class="fa-solid fa-cart-shopping fa-2x mb-3"></i><br>Keranjang Anda masih kosong</h5>
                                    <a href="/katalog" class="btn btn-primary">Mulai Belanja</a>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6 offset-md-6">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 text-muted">Total Pembayaran:</h5>
                        <h3 class="mb-0 fw-bold text-success">Rp {{ number_format($total, 0, ',', '.') }}</h3>
                    </div>
                    <a href="/checkout" class="btn btn-success btn-lg w-100 fw-bold">
                        Lanjut ke Checkout <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
