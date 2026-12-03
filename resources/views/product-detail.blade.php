@extends('layouts.main')

@section('title', $product->name . ' - Sari Inten')

@push('meta')
<meta name="description" content="{{ Str::limit($product->description, 155) }}">
@endpush

@section('content')
<div class="container py-4 py-md-5">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none text-muted">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop.index') }}" class="text-decoration-none text-muted">Belanja</a></li>
            <li class="breadcrumb-item active text-brand fw-semibold" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="bg-white rounded-4 border p-3 p-md-4 p-lg-5 shadow-sm">
        <div class="row g-4 g-lg-5 align-items-start">

            {{-- Gambar Produk --}}
            <div class="col-md-6">
                <div class="bg-cream-dark d-flex align-items-center justify-content-center rounded-4 overflow-hidden border"
                    style="aspect-ratio: 1 / 1; max-height: 460px; width: 100%;">
                    @if($product->primaryImage)
                    <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                        alt="{{ $product->name }}"
                        class="w-100 h-100 object-fit-cover">
                    @else
                    <span class="text-muted text-center p-4">
                        <i class="bi bi-image" style="font-size:4rem;"></i>
                        <span class="d-block mt-2 small">Foto belum tersedia</span>
                    </span>
                    @endif
                </div>
            </div>

            {{-- Detail Produk --}}
            <div class="col-md-6">
                <span class="badge rounded-pill mb-2 px-3 py-2" style="background-color: var(--si-amber-light); color: var(--si-amber-dark);">
                    Kaliadrem Khas Bali • Sari Inten
                </span>

                <h1 class="fw-bold fs-2 text-cocoa mb-2">{{ $product->name }}</h1>

                {{-- Harga --}}
                <div class="mb-3">
                    <span class="fs-3 fw-bold text-brand">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                    <span class="text-muted small">/ pcs</span>
                </div>

                {{-- Stok & Info Pre-order --}}
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @if($product->stock_quantity > 0)
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                        <i class="bi bi-check-circle me-1"></i>Stok tersedia ({{ $product->stock_quantity }})
                    </span>
                    @else
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2">
                        <i class="bi bi-x-circle me-1"></i>Stok Habis
                    </span>
                    @endif
                    <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                        <i class="bi bi-box-seam me-1 text-brand"></i>Min. order 20 pcs
                    </span>
                    <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                        <i class="bi bi-calendar-event me-1 text-brand"></i>Pre-order min. H-3
                    </span>
                </div>

                {{-- Deskripsi --}}
                <p class="text-muted mb-4">
                    {{ $product->description ?: 'Kaliadrem tradisional khas Bali buatan UMKM Sari Inten, bercita rasa manis legit dan gurih dari tepung beras, gula merah, dan kelapa parut.' }}
                </p>

                @if($product->stock_quantity > 0)
                {{-- Form Tambah ke Keranjang --}}
                <form action="{{ route('cart.store') }}" method="POST" class="mb-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <label class="form-label small fw-semibold text-cocoa">Jumlah Pesanan (Min. 20 pcs)</label>
                    <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-3">
                        <div class="input-group" style="max-width: 170px;">
                            <button type="button" class="btn btn-outline-secondary py-2" id="decrease" aria-label="Kurangi jumlah">−</button>
                            <input type="number" name="quantity" value="20" min="20" step="1"
                                class="form-control text-center fw-bold py-2" required>
                            <button type="button" class="btn btn-outline-secondary py-2" id="increase" aria-label="Tambah jumlah">+</button>
                        </div>

                        <button type="submit" class="btn btn-brand rounded-pill px-4 py-2 flex-grow-1">
                            <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                        </button>
                    </div>
                </form>
                @else
                <div class="alert alert-warning rounded-4 mb-3">
                    <i class="bi bi-exclamation-triangle me-2"></i>Produk ini sedang kehabisan stok.
                </div>
                @endif

                {{-- Wishlist --}}
                <form action="{{ route('wishlist.add', $product->id) }}" method="POST" class="d-grid d-sm-inline-block">
                    @csrf
                    <button type="submit" class="btn btn-outline-brand rounded-pill px-4 py-2">
                        <i class="bi bi-heart me-1"></i> Simpan ke Wishlist
                    </button>
                </form>

                {{-- Highlight Bahan --}}
                <div class="mt-4 p-3 rounded-4 bg-cream border">
                    <h6 class="fw-bold text-cocoa mb-2 small text-uppercase" style="letter-spacing: 0.05em;">Keunggulan Produk</h6>
                    <ul class="list-unstyled small text-muted mb-0 d-flex flex-column gap-1">
                        <li><i class="bi bi-check2 text-success me-2"></i>Bahan alami: tepung beras, gula merah, kelapa parut &amp; wijen putih</li>
                        <li><i class="bi bi-check2 text-success me-2"></i>Tanpa bahan pengawet &amp; dibuat segar sesuai pesanan</li>
                        <li><i class="bi bi-check2 text-success me-2"></i>Cocok untuk upacara adat, suguhan tamu, dan oleh-oleh Bali</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Produk Terkait ===== --}}
    @if($related->isNotEmpty())
    <div class="mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-cocoa mb-0">Varian Kaliadrem Lainnya</h3>
            <a href="{{ route('shop.index') }}" class="text-brand fw-semibold text-decoration-none small">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-3 g-md-4">
            @foreach($related as $r)
            <div class="col-6 col-md-3">
                @include('components.product-card', ['product' => $r])
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const decrease = document.getElementById("decrease");
        const increase = document.getElementById("increase");
        const qtyInput = document.querySelector("input[name='quantity']");
        if (!qtyInput) return;
        const MIN_QTY = 20;

        qtyInput.addEventListener("change", function() {
            if (parseInt(this.value) < MIN_QTY || isNaN(parseInt(this.value))) {
                this.value = MIN_QTY;
            }
        });

        decrease.addEventListener("click", function() {
            let value = parseInt(qtyInput.value) || MIN_QTY;
            if (value > MIN_QTY) qtyInput.value = value - 1;
        });

        increase.addEventListener("click", function() {
            let value = parseInt(qtyInput.value) || MIN_QTY;
            qtyInput.value = value + 1;
        });
    });
</script>
@endpush
@endsection
