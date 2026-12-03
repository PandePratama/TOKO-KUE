@extends('layouts.main')

@section('title', 'Sari Inten — Jajanan Tradisional Bali Kaliadrem')

@section('content')

{{-- ================= HERO SECTION ================= --}}
<section class="hero-section d-flex align-items-center">
    <div class="overlay"></div>
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-8 text-center text-lg-start">
                <span class="hero-badge mb-3">
                    <i class="bi bi-stars"></i> UMKM Sari Inten • Gianyar & Badung, Bali
                </span>

                <h1 class="display-4 fw-bold mb-3 lh-sm">
                    Kaliadrem Asli Bali,<br>
                    <span style="color: #fbbf24;">Manis Legit & Gurih</span>
                </h1>

                <p class="lead mb-4 opacity-90" style="max-width: 600px;">
                    Kue tradisional khas Bali berbentuk cincin dan segitiga berwarna cokelat keemasan, dibuat dari paduan tepung beras, gula merah, kelapa parut, dan taburan wijen putih yang harum.
                </p>

                {{-- Ingredient Pills --}}
                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-2 mb-4">
                    <span class="hero-ingredient-pill"><i class="bi bi-check2-circle text-warning"></i> Tepung Beras</span>
                    <span class="hero-ingredient-pill"><i class="bi bi-check2-circle text-warning"></i> Gula Merah Bali</span>
                    <span class="hero-ingredient-pill"><i class="bi bi-check2-circle text-warning"></i> Kelapa Parut</span>
                    <span class="hero-ingredient-pill"><i class="bi bi-check2-circle text-warning"></i> Wijen Putih</span>
                </div>

                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
                    <a href="#products" class="btn btn-brand btn-lg rounded-pill px-4 py-2">
                        <i class="bi bi-bag-heart me-2"></i>Pesan Kaliadrem
                    </a>
                    <a href="{{ url('/about') }}" class="btn btn-outline-light btn-lg rounded-pill px-4 py-2">
                        Kenali Sari Inten
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= KEUNGGULAN SARI INTEN ================= --}}
<section class="py-5">
    <div class="container">
        <div class="row g-3 g-md-4 justify-content-center">

            <div class="col-12 col-md-4">
                <div class="shipping-item d-flex d-md-block align-items-center text-start text-md-center gap-3">
                    <div class="shipping-img mx-md-auto mb-md-3 flex-shrink-0">
                        <i class="bi bi-award"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-cocoa">Resep Warisan Autentik</h5>
                        <p class="mb-0 text-muted small">Dibuat dari bahan alami tanpa pengawet, menjaga cita rasa klasik Kaliadrem Bali.</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="shipping-item d-flex d-md-block align-items-center text-start text-md-center gap-3">
                    <div class="shipping-img mx-md-auto mb-md-3 flex-shrink-0">
                        <i class="bi bi-calendar2-check"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-cocoa">Selalu Segar (Pre-Order H-3)</h5>
                        <p class="mb-0 text-muted small">Diproduksi sesuai tanggal pengambilan pilihan Anda agar tetap renyah di luar & lembut di dalam.</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="shipping-item d-flex d-md-block align-items-center text-start text-md-center gap-3">
                    <div class="shipping-img mx-md-auto mb-md-3 flex-shrink-0">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 text-cocoa">Pembayaran Mudah & Aman</h5>
                        <p class="mb-0 text-muted small">Mendukung transfer bank maupun bayar langsung di toko saat pengambilan pesanan.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ================= PRODUCT SECTION ================= --}}
<section id="products" class="py-4 py-md-5">
    <div class="container">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <span class="text-brand fw-semibold text-uppercase small" style="letter-spacing: 0.08em;">Katalog Pilihan</span>
                <h2 class="fw-bold text-cocoa mb-0">Produk Kaliadrem Kami</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="text-brand fw-semibold text-decoration-none">
                Lihat Semua Produk <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3 g-md-4">
            @forelse ($products as $product)
            <div class="col-6 col-md-4 col-lg-3">
                @include('components.product-card', ['product' => $product])
            </div>
            @empty
            <div class="col-12">
                <div class="bg-white rounded-4 p-5 text-center border">
                    <i class="bi bi-basket text-muted fs-1"></i>
                    <p class="text-muted mt-2 mb-0">Belum ada produk yang tersedia saat ini.</p>
                </div>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-4 mt-md-5">
            <a href="{{ route('shop.index') }}" class="btn btn-outline-brand rounded-pill px-4 py-2">
                Jelajahi Semua Varian <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

    </div>
</section>

{{-- ================= CERITA KALIADREM SARI INTEN ================= --}}
<section class="py-5">
    <div class="container">
        <div class="si-story-card">
            <div class="row g-0 align-items-center">
                <div class="col-lg-5">
                    <img src="{{ asset('images/ruko.jpg') }}" alt="Gerai UMKM Sari Inten Bali"
                        class="w-100 h-100 object-fit-cover" style="min-height: 280px; max-height: 420px;">
                </div>
                <div class="col-lg-7 p-4 p-md-5">
                    <span class="badge rounded-pill mb-2 px-3 py-2" style="background-color: var(--si-amber-light); color: var(--si-amber-dark);">
                        Tentang UMKM Sari Inten
                    </span>
                    <h3 class="fw-bold text-cocoa mb-3">Dari Dapur Tradisional Bali untuk Momen Spesial Anda</h3>
                    <p class="text-muted mb-3">
                        Sejak tahun 2015, <strong>Sari Inten</strong> menghadirkan Kaliadrem dengan bentuk khas segitiga maupun bulat berlubang di tengahnya yang berwarna cokelat keemasan hingga cokelat gelap. Cocok untuk sajian keluarga, upacara adat, hingga oleh-oleh khas Bali.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ url('/about') }}" class="btn btn-brand rounded-pill px-4">
                            Baca Kisah Kami
                        </a>
                        <a href="{{ url('/contact') }}" class="btn btn-outline-brand rounded-pill px-4">
                            Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
