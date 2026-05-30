@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container">
    <h2 class="fw-bold mb-4"><i class="fa-solid fa-clipboard-check"></i> Checkout</h2>

    <div class="row">
        <div class="col-md-7 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold py-3">
                    Informasi Pengiriman
                </div>
                <div class="card-body">
                    <form action="/order" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor Telepon / WhatsApp</label>
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="Contoh: 08123456789" required>
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" id="address" name="address" rows="3" placeholder="Masukkan alamat pengiriman dengan detail" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Metode Pembayaran</label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="" selected disabled>Pilih metode pembayaran</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="cod">Cash on Delivery (COD)</option>
                                <option value="ewallet">E-Wallet (OVO/Dana/GoPay)</option>
                            </select>
                        </div>
                        
                        {{-- Button submit diletakkan di bagian summary agar mudah diakses, atau bisa disini --}}
                        <button type="submit" class="btn btn-primary w-100 d-md-none mt-4">Buat Pesanan</button>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm border-0 sticky-top" style="top: 100px;">
                <div class="card-header bg-white fw-bold py-3">
                    Ringkasan Pesanan
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush mb-3">
                        @php
                            $total = 0;
                        @endphp
                        
                        {{-- Data asumsikan dari variabel $carts --}}
                        @if(isset($carts) && count($carts) > 0)
                            @foreach($carts as $item)
                                @php
                                    $subtotal = $item->product->price * $item->quantity;
                                    $total += $subtotal;
                                @endphp
                                <li class="list-group-item d-flex justify-content-between lh-sm px-0">
                                    <div>
                                        <h6 class="my-0">{{ $item->product->name }}</h6>
                                        <small class="text-muted">{{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}</small>
                                    </div>
                                    <span class="text-muted">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </li>
                            @endforeach
                        @else
                            {{-- Dummy data --}}
                            <li class="list-group-item d-flex justify-content-between lh-sm px-0">
                                <div>
                                    <h6 class="my-0">Roti Spesial 1</h6>
                                    <small class="text-muted">2 x Rp 15.000</small>
                                </div>
                                <span class="text-muted">Rp 30.000</span>
                            </li>
                            @php $total = 30000; @endphp
                        @endif
                        
                        <li class="list-group-item d-flex justify-content-between px-0 bg-light mt-2 p-2 rounded">
                            <span class="fw-bold">Total (IDR)</span>
                            <strong class="text-success fs-5">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                        </li>
                    </ul>

                    <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm d-none d-md-block">
                        <i class="fa-solid fa-check-circle"></i> Buat Pesanan
                    </button>
                    </form> {{-- Close form from the left column --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
