@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="container">
    <div class="row align-items-center mb-5">
        <div class="col-md-6 text-center text-md-start">
            <h1 class="display-4 fw-bold">Selamat Datang di Rotiku</h1>
            <p class="lead text-muted">Toko roti terenak, terlembut, dan selalu segar setiap hari. Temukan berbagai macam pilihan roti kesukaanmu di sini!</p>
            <a href="/katalog" class="btn btn-primary btn-lg mt-3"><i class="fa-solid fa-bread-slice"></i> Lihat Katalog Kami</a>
        </div>
        <div class="col-md-6 mt-4 mt-md-0">
            <!-- Hero Image Placeholder -->
            <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=1000&auto=format&fit=crop" class="img-fluid rounded shadow" alt="Roti Segar">
        </div>
    </div>

    <div class="row text-center mt-5">
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <i class="fa-solid fa-leaf fa-3x text-success mb-3"></i>
                    <h5 class="card-title fw-bold">Bahan Segar</h5>
                    <p class="card-text">Kami selalu menggunakan bahan baku kualitas terbaik dan tanpa pengawet.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <i class="fa-solid fa-fire-burner fa-3x text-warning mb-3"></i>
                    <h5 class="card-title fw-bold">Baru Dipanggang</h5>
                    <p class="card-text">Roti kami dipanggang setiap pagi untuk menjamin tekstur dan rasa terbaik.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <i class="fa-solid fa-truck-fast fa-3x text-info mb-3"></i>
                    <h5 class="card-title fw-bold">Pengiriman Cepat</h5>
                    <p class="card-text">Pesan sekarang dan nikmati roti hangat langsung di depan pintumu.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
