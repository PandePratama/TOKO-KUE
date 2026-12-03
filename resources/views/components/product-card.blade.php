<div class="product-card">
    {{-- Product Image --}}
    <div class="product-img">
        @if($product->stock_quantity === 0)
        <span class="badge bg-danger product-badge-stock">Habis</span>
        @elseif($product->stock_quantity <= 20)
        <span class="badge bg-warning text-dark product-badge-stock">Terbatas</span>
        @endif

        {{-- Wishlist Button --}}
        <form action="{{ route('wishlist.add', $product->id) }}" method="POST" class="position-relative" style="z-index: 6;">
            @csrf
            <button type="submit" class="product-wishlist-btn" title="Simpan ke Wishlist" aria-label="Simpan ke Wishlist">
                <i class="bi bi-heart"></i>
            </button>
        </form>

        @if ($product->primaryImage)
        <img src="{{ Storage::url($product->primaryImage->image_path) }}"
            alt="{{ $product->name }}" loading="lazy">
        @else
        <div class="d-flex flex-column align-items-center justify-content-center text-muted">
            <i class="bi bi-image fs-1 opacity-50"></i>
            <small class="mt-1">Belum ada foto</small>
        </div>
        @endif
    </div>

    {{-- Product Info --}}
    <div class="product-info">
        <div>
            <h5 class="product-name">
                <a href="{{ route('product.detail', $product->id) }}" class="text-decoration-none text-reset stretched-link">
                    {{ $product->name }}
                </a>
            </h5>
            <div class="product-price">
                Rp {{ number_format($product->price, 0, ',', '.') }}
            </div>
            <div class="product-min-order">
                <i class="bi bi-box-seam me-1"></i>Min. pesan 20 pcs
            </div>
        </div>

        <div class="product-card-footer">
            @if($product->stock_quantity > 0)
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="20">
                <button type="submit" class="btn btn-brand btn-sm w-100 rounded-pill py-2">
                    <i class="bi bi-cart-plus me-1"></i> + Keranjang
                </button>
            </form>
            @else
            <button type="button" class="btn btn-secondary btn-sm w-100 rounded-pill py-2" disabled>
                Stok Habis
            </button>
            @endif
        </div>
    </div>
</div>
