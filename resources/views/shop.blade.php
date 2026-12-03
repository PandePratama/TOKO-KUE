@extends('layouts.main')

@section('title', 'Belanja Kaliadrem - Sari Inten')

@section('content')
{{-- Page Header --}}
<section class="bg-cream-dark border-bottom py-4 py-md-5">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-md-7">
                <span class="text-brand fw-semibold text-uppercase small" style="letter-spacing: 0.08em;">UMKM Sari Inten</span>
                <h1 class="fw-bold text-cocoa mb-1">Katalog Kaliadrem Bali</h1>
                <p class="text-muted mb-0">
                    Pilih varian Kaliadrem favorit Anda — manis legit gula merah, gurih kelapa parut, dan aroma wijen putih.
                </p>
            </div>
            <div class="col-md-5">
                <form action="{{ route('shop.index') }}" method="GET" class="si-search-form d-flex align-items-center bg-white">
                    <input type="text" name="q" class="form-control border-0 bg-transparent"
                        placeholder="Cari varian kaliadrem..." value="{{ request('q') }}">
                    @if(request('q'))
                    <a href="{{ route('shop.index') }}" class="btn btn-link text-muted p-1" title="Reset pencarian">
                        <i class="bi bi-x-lg"></i>
                    </a>
                    @endif
                    <button type="submit" class="btn btn-brand rounded-pill px-3 py-1 ms-1">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<section id="products" class="py-4 py-md-5">
    <div class="container">

        @if(request('q'))
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4 p-3 bg-white rounded-4 border">
            <p class="mb-0">
                Hasil pencarian untuk: <strong>"{{ request('q') }}"</strong>
                <span class="text-muted">({{ $products->total() }} produk ditemukan)</span>
            </p>
            <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                Tampilkan Semua
            </a>
        </div>
        @endif

        <div class="row g-3 g-md-4">
            @forelse ($products as $product)
            <div class="col-6 col-md-4 col-lg-3">
                @include('components.product-card', ['product' => $product])
            </div>
            @empty
            <div class="col-12">
                <div class="bg-white rounded-4 border p-5 text-center">
                    <i class="bi bi-search text-muted" style="font-size: 3rem; opacity: .4;"></i>
                    <h5 class="fw-bold mt-3 text-cocoa">Produk tidak ditemukan</h5>
                    <p class="text-muted mb-4">Coba gunakan kata kunci lain atau lihat semua varian Kaliadrem kami.</p>
                    <a href="{{ route('shop.index') }}" class="btn btn-brand rounded-pill px-4">
                        Lihat Semua Produk
                    </a>
                </div>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
        @endif

    </div>
</section>
@endsection
