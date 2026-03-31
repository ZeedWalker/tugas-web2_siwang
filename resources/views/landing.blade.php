@extends('layouts.main')

@section('title', 'Beranda')

@section('content')
<!-- Bonus: Fitur Carousel/Banner (Bootstrap) -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    @foreach($banners as $index => $banner)
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}" aria-current="{{ $index == 0 ? 'true' : 'false' }}" aria-label="Slide {{ $index + 1 }}"></button>
    @endforeach
  </div>
  
  <div class="carousel-inner">
    @foreach($banners as $index => $banner)
    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
      <!-- Gambar Banner -->
      <img src="{{ $banner['image'] }}" class="d-block w-100 object-fit-cover" alt="{{ $banner['title'] }}" style="height: 500px; filter: brightness(0.6);">
      
      <!-- Caption / Data Dinamis di Carousel -->
      <div class="carousel-caption d-none d-md-block">
        <h1 class="display-4 fw-bold text-white">{{ $banner['title'] }}</h1>
        <p class="lead">{{ $banner['description'] }}</p>
        <a href="#pesan" class="btn btn-warning btn-lg mt-3 fw-bold">Beli Sekarang</a>
      </div>
    </div>
    @endforeach
  </div>
  
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Sebelumnya</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Selanjutnya</span>
  </button>
</div>

<!-- Section Tentang Produk (Menampilkan Data Dinamis Variabel) -->
<section id="tentang" class="py-5 bg-light">
    <div class="container text-center mt-4">
        <h2 class="mb-4 fw-bold">Mengenal {{ $productName }}</h2>
        <p class="lead text-secondary mx-auto" style="max-width: 800px;">
            {{ $description }}
        </p>
        <div class="mt-4 p-3 bg-white shadow-sm d-inline-block rounded-3">
            <h4 class="text-success fw-bold m-0"><i class="bi bi-tag-fill me-2"></i>Harga Spesial: {{ $price }} / Pcs</h4>
        </div>
    </div>
</section>

<!-- Section Keunggulan (Looping Data Array) -->
<section id="keunggulan" class="py-5">
    <div class="container my-4">
        <h2 class="text-center mb-5 fw-bold">Kenapa Memilih {{ $productName }}?</h2>
        <div class="row g-4 justify-content-center">
            @foreach($features as $feature)
            <div class="col-md-4 text-center">
                <div class="card h-100 shadow-sm border-0 pt-4 hover-shadow transition">
                    <div class="card-body">
                        <!-- Icon Bootstrap dari Data Dinamis -->
                        <div class="display-4 text-warning mb-3">
                            <i class="{{ $feature['icon'] }}"></i>
                        </div>
                        <h5 class="card-title fw-bold">{{ $feature['title'] }}</h5>
                        <p class="card-text text-secondary mt-3">{{ $feature['detail'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Call to Action -->
<section id="pesan" class="py-5 bg-warning text-dark">
    <div class="container text-center">
        <h3 class="fw-bold mb-3">Siap Merasakan Nikmatnya {{ $productName }}?</h3>
        <p class="mb-4 lead">Pesan sekarang dan nikmati sensasi lauk praktis nan lezat sebagai pendamping nasi hangat!</p>
        <a href="#" class="btn btn-dark btn-lg px-5 fw-bold rounded-pill"><i class="bi bi-cart-check-fill me-2"></i>Pesan Sekarang</a>
    </div>
</section>

<style>
  .hover-shadow { transition: transform 0.3s ease, box-shadow 0.3s ease; }
  .hover-shadow:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
</style>
@endsection
