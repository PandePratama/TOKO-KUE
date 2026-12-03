@extends('layouts.main')

@section('title', 'Keranjang Belanja - Sari Inten')

@section('content')
<div class="container py-4 py-md-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="text-brand fw-semibold text-uppercase small" style="letter-spacing: 0.08em;">Belanja</span>
            <h2 class="fw-bold text-cocoa mb-0">Keranjang Belanja</h2>
        </div>
        @if(!$carts->isEmpty())
        <span class="badge rounded-pill px-3 py-2" style="background-color: var(--si-amber-light); color: var(--si-amber-dark);">
            {{ $carts->sum('quantity') }} pcs
        </span>
        @endif
    </div>

    <div class="row g-4">

        <!-- LEFT SIDE - CART ITEMS -->
        <div class="col-lg-8">

            @if ($carts->isEmpty())

            <!-- Empty State -->
            <div class="card border shadow-sm rounded-4 p-4 p-md-5 text-center">
                <i class="bi bi-bag-x fs-1 mb-3 text-muted opacity-50"></i>
                <h5 class="fw-bold text-cocoa">Keranjang Kamu Masih Kosong</h5>
                <p class="text-muted mb-4">
                    Yuk pilih varian Kaliadrem favorit kamu dari Sari Inten.
                </p>
                <div>
                    <a href="{{ route('shop.index') }}" class="btn btn-brand rounded-pill px-4 py-2">
                        <i class="bi bi-shop me-2"></i>Belanja Sekarang
                    </a>
                </div>
            </div>

            @else

            @foreach ($carts as $cart)
            <div class="card border shadow-sm rounded-4 mb-3 cart-card">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex gap-3 align-items-start align-items-sm-center">
                        <!-- Product Image -->
                        <div class="flex-shrink-0">
                            @if($cart->product && $cart->product->primaryImage)
                            <img src="{{ Storage::url($cart->product->primaryImage->image_path) }}"
                                alt="{{ $cart->product->name }}"
                                class="rounded-3 border"
                                style="width:90px;height:90px;object-fit:cover;">
                            @else
                            <div class="rounded-3 border bg-cream-dark d-flex align-items-center justify-content-center"
                                style="width:90px;height:90px;">
                                <i class="bi bi-image text-muted fs-4"></i>
                            </div>
                            @endif
                        </div>

                        <!-- Product Info & Actions -->
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                <div>
                                    <h5 class="fw-bold text-cocoa mb-1 text-truncate">
                                        {{ $cart->product->name }}
                                    </h5>
                                    <div class="text-brand fw-bold">
                                        Rp {{ number_format($cart->product->price, 0, ',', '.') }}
                                        <span class="text-muted fw-normal small">/ pcs</span>
                                    </div>
                                    <div class="text-muted small mt-1">
                                        Subtotal: <strong class="text-cocoa">Rp {{ number_format($cart->product->price * $cart->quantity, 0, ',', '.') }}</strong>
                                    </div>
                                </div>

                                <!-- Quantity Control & Remove -->
                                <div class="d-flex align-items-center gap-2">
                                    <form action="{{ route('cart.update', $cart->id) }}" method="POST" class="d-flex align-items-center">
                                        @csrf
                                        @method('PATCH')
                                        <div class="input-group input-group-sm quantity-group">
                                            <button type="submit" name="action" value="decrease"
                                                class="btn btn-outline-secondary"
                                                {{ $cart->quantity <= 20 ? 'disabled' : '' }} aria-label="Kurangi">
                                                −
                                            </button>
                                            <input type="number" name="quantity" value="{{ $cart->quantity }}"
                                                min="20" class="form-control text-center fw-semibold"
                                                onchange="this.form.submit()">
                                            <button type="submit" name="action" value="increase"
                                                class="btn btn-outline-secondary" aria-label="Tambah">
                                                +
                                            </button>
                                        </div>
                                    </form>

                                    <form action="{{ route('cart.remove', $cart->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-3" title="Hapus item" aria-label="Hapus item">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            @endif

        </div>

        <!-- RIGHT SIDE - SUMMARY -->
        <div class="col-lg-4">
            <div class="card border shadow-sm rounded-4 p-4 sticky-top" style="top: 96px;">
                <h5 class="fw-bold text-cocoa mb-3">Ringkasan Belanja</h5>

                @php
                $subtotal = $carts->sum(fn($cart) => $cart->product->price * $cart->quantity);
                @endphp

                <div class="d-flex justify-content-between mb-2 small text-muted">
                    <span>Subtotal</span>
                    <span class="text-cocoa fw-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                <div class="d-flex justify-content-between mb-3 small text-muted">
                    <span>Total Item</span>
                    <span class="text-cocoa fw-semibold">{{ $carts->sum('quantity') }} pcs</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold text-cocoa">Total</span>
                    <span class="fw-bold text-brand fs-4">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                @if(!$carts->isEmpty())
                <a href="{{ route('checkout.index') }}" class="btn btn-brand w-100 rounded-pill py-2">
                    Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
                </a>
                @else
                <button type="button" class="btn btn-secondary w-100 rounded-pill py-2" disabled>
                    Lanjut ke Checkout
                </button>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection

@push('styles')
<style>
    .cart-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .cart-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--si-shadow-md) !important;
    }

    .quantity-group input {
        max-width: 62px;
    }
</style>
@endpush
