@extends('layouts.main')

@section('title', 'Tentang Kami - Sari Inten')

@section('content')
<!-- HERO SECTION -->
<section class="about-hero text-center text-white d-flex align-items-center justify-content-center">
    <div class="overlay"></div>
    <div class="container position-relative py-5">
        <span class="hero-badge mb-3">
            <i class="bi bi-geo-alt-fill"></i> UMKM Bali • Sejak 2015
        </span>
        <h1 class="display-5 fw-bold mb-3">Tentang UMKM Sari Inten &amp; Kaliadrem</h1>
        <p class="lead mb-0 mx-auto" style="max-width: 640px;">
            Melestarikan cita rasa jajanan tradisional Bali, dari dapur Sari Inten untuk seluruh Nusantara.
        </p>
    </div>
</section>

<!-- ABOUT KALIADREM SECTION -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6">
                <img src="{{ asset('images/jaje.jpg') }}" alt="Jajanan Kaliadrem Sari Inten"
                    class="img-fluid rounded-4 shadow-sm w-100 object-fit-cover" style="max-height: 420px;">
            </div>
            <div class="col-lg-6">
                <span class="text-brand fw-semibold text-uppercase small" style="letter-spacing: 0.08em;">Kuliner Tradisional</span>
                <h2 class="fw-bold text-cocoa mt-1 mb-3">Apa itu Kaliadrem?</h2>
                <p class="text-muted mb-3">
                    <strong>Kaliadrem</strong> adalah kue tradisional khas Bali yang bercita rasa manis legit dan gurih, dibuat dari perpaduan <strong>tepung beras, gula merah, dan kelapa parut</strong>.
                </p>
                <p class="text-muted mb-3">
                    Tampilannya khas berwarna cokelat keemasan hingga cokelat gelap dengan lubang di tengahnya—baik berbentuk segitiga maupun bulat menyerupai donat kecil atau kue cincin. Terkadang diberi taburan <strong>wijen putih</strong> untuk menambah aroma harum yang menggugah selera.
                </p>
                <p class="text-muted mb-0">
                    Bentuknya yang berlubang menyerupai cincin melambangkan keutuhan dan kebersamaan masyarakat Bali dalam setiap upacara adat maupun momen hangat bersama keluarga.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- UMKM SARI INTEN SECTION -->
<section class="py-5 bg-cream-dark border-top border-bottom">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6 order-lg-2">
                <img src="{{ asset('images/ruko.jpg') }}" alt="UMKM Sari Inten"
                    class="img-fluid rounded-4 shadow-sm w-100 object-fit-cover" style="max-height: 420px;">
            </div>
            <div class="col-lg-6 order-lg-1">
                <span class="text-brand fw-semibold text-uppercase small" style="letter-spacing: 0.08em;">Profil Usaha</span>
                <h2 class="fw-bold text-cocoa mt-1 mb-3">Tentang UMKM Sari Inten</h2>
                <p class="text-muted mb-3">
                    <strong>UMKM Sari Inten</strong> adalah pelaku usaha lokal Bali yang berkomitmen menghadirkan Kaliadrem dengan cita rasa autentik, tanpa bahan pengawet, serta diproses secara higienis dengan kemasan modern.
                </p>
                <p class="text-muted mb-4">
                    Dengan semangat <em>“Ngajegang Warisan Leluhur”</em> (menjaga warisan leluhur), Sari Inten terus memperkenalkan kekayaan kuliner Bali kepada generasi muda, masyarakat lokal, maupun wisatawan.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('shop.index') }}" class="btn btn-brand rounded-pill px-4 py-2">
                        <i class="bi bi-basket2 me-2"></i>Belanja Produk Kami
                    </a>
                    <a href="{{ url('/contact') }}" class="btn btn-outline-brand rounded-pill px-4 py-2">
                        Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- VALUE SECTION -->
<section class="py-5 text-center">
    <div class="container">
        <span class="text-brand fw-semibold text-uppercase small" style="letter-spacing: 0.08em;">Komitmen Kami</span>
        <h2 class="fw-bold text-cocoa mt-1 mb-4">Nilai yang Kami Jaga</h2>
        <div class="row justify-content-center g-4">
            <div class="col-md-4">
                <div class="shipping-item h-100">
                    <div class="shipping-img mx-auto mb-3">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <h5 class="fw-bold text-cocoa mb-2">Cinta Budaya Lokal</h5>
                    <p class="text-muted small mb-0">Menjaga keaslian resep dan tradisi jajanan Bali agar tetap lestari di setiap generasi.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="shipping-item h-100">
                    <div class="shipping-img mx-auto mb-3">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                    <h5 class="fw-bold text-cocoa mb-2">Kualitas Terbaik</h5>
                    <p class="text-muted small mb-0">Menggunakan tepung beras, gula merah, dan kelapa parut pilihan tanpa bahan pengawet.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="shipping-item h-100">
                    <div class="shipping-img mx-auto mb-3">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h5 class="fw-bold text-cocoa mb-2">Dari UMKM untuk Negeri</h5>
                    <p class="text-muted small mb-0">Mendukung ekonomi lokal Bali dan memberdayakan perajin kue tradisional sekitar.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    .about-hero {
        position: relative;
        background: url("{{ asset('images/jaje.jpg') }}") center center/cover no-repeat;
        min-height: 46vh;
    }

    .about-hero .overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(38, 20, 10, 0.82), rgba(180, 83, 9, 0.55));
    }
</style>
@endpush
@endsection
