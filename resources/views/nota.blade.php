@extends('layouts.app')

@section('title', 'Nota Pesanan')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white text-center py-4">
                    <h4 class="mb-0 fw-bold"><i class="fa-solid fa-circle-check"></i> Pesanan Berhasil!</h4>
                    <p class="mb-0 mt-2">Terima kasih telah berbelanja di Rotiku</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <h6 class="text-muted mb-1">Order ID:</h6>
                            <h5 class="fw-bold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h5>
                        </div>
                        <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                            <h6 class="text-muted mb-1">Tanggal Pesanan:</h6>
                            <h5 class="fw-bold">{{ $order->created_at->format('d M Y, H:i') }}</h5>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-borderless border-bottom">
                            <thead class="text-muted border-bottom">
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                    <i class="fa-solid fa-bread-slice text-muted"></i>
                                                </div>
                                            @endif
                                            <span class="fw-medium">{{ $item->product ? $item->product->name : 'Produk Dihapus' }}</span>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">{{ $item->quantity }}</td>
                                    <td class="text-end align-middle">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="text-end align-middle">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-4">
                        <div class="col-sm-8 text-end">
                            <h5 class="text-muted mb-0">Total Pembayaran:</h5>
                        </div>
                        <div class="col-sm-4 text-end">
                            <h4 class="fw-bold text-success mb-0">Rp {{ number_format($order->total_price, 0, ',', '.') }}</h4>
                        </div>
                    </div>

                    <hr class="my-5">

                    <div class="text-center">
                        <p class="text-muted mb-4">Langkah selanjutnya: Silakan klik tombol di bawah ini untuk mengirimkan detail pesanan Anda ke WhatsApp Admin kami dan melanjutkan proses pembayaran.</p>
                        
                        @php
                            $adminWa = "6281234567890"; // Ganti dengan nomor WA admin
                            $text = "Halo Admin Rotiku,%0A%0ASaya ingin mengonfirmasi pesanan saya:%0A";
                            $text .= "*Order ID:* #" . str_pad($order->id, 5, '0', STR_PAD_LEFT) . "%0A";
                            $text .= "*Total Pembayaran:* Rp " . number_format($order->total_price, 0, ',', '.') . "%0A%0A";
                            $text .= "Mohon info pembayaran selanjutnya. Terima kasih!";
                        @endphp
                        
                        <a href="https://wa.me/{{ $adminWa }}?text={{ $text }}" target="_blank" class="btn btn-success btn-lg px-5 fw-bold rounded-pill">
                            <i class="fa-brands fa-whatsapp fa-lg me-2"></i> Konfirmasi via WhatsApp
                        </a>
                        
                        <div class="mt-4">
                            <a href="/" class="text-decoration-none text-muted"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
