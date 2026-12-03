@php
    $wishlistCount = Auth::check() ? \App\Models\Wishlist::where('user_id', Auth::id())->count() : 0;
    $cartCount = Auth::check() ? \App\Models\Cart::where('user_id', Auth::id())->sum('quantity') : 0;
@endphp

<nav class="navbar navbar-expand-lg si-navbar sticky-top py-2 py-lg-3">
    <div class="container d-flex align-items-center justify-content-between gap-2">

        {{-- LOGO & BRAND --}}
        <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none me-0 me-lg-3" href="{{ url('/') }}">
            <div class="lh-1">
                <span class="fw-bold fs-5 d-block" style="color: var(--si-cocoa);">Sari Inten</span>
                <span class="si-brand-sub d-none d-sm-block">Kaliadrem Khas Bali</span>
            </div>
        </a>

        {{-- DESKTOP NAVIGATION LINKS --}}
        <ul class="navbar-nav d-none d-lg-flex flex-row align-items-center gap-1 me-auto">
            <li class="nav-item">
                <a class="nav-link si-nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
            </li>
            <li class="nav-item">
                <a class="nav-link si-nav-link {{ request()->routeIs('shop.*') || request()->is('products*') ? 'active' : '' }}" href="{{ route('shop.index') }}">Belanja</a>
            </li>
            <li class="nav-item">
                <a class="nav-link si-nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">Tentang Kami</a>
            </li>
            <li class="nav-item">
                <a class="nav-link si-nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Kontak</a>
            </li>
        </ul>

        {{-- SEARCH BAR (Desktop) --}}
        <form class="d-none d-lg-flex align-items-center si-search-form me-2" style="width: 260px;"
            action="{{ route('shop.index') }}" method="GET">
            <input type="text" name="q" class="form-control border-0 bg-transparent p-0"
                placeholder="Cari kaliadrem..." value="{{ request('q') }}" aria-label="Cari produk">
            <button class="btn btn-link text-muted p-0 ms-2" type="submit" aria-label="Cari">
                <i class="bi bi-search"></i>
            </button>
        </form>

        {{-- RIGHT SECTION (Desktop) --}}
        <ul class="navbar-nav align-items-center d-none d-lg-flex flex-row gap-2">

            {{-- Wishlist --}}
            <li class="nav-item">
                <a class="si-icon-btn position-relative" href="{{ route('wishlist.index') }}" title="Wishlist">
                    <i class="bi bi-heart"></i>
                    @if($wishlistCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                        {{ $wishlistCount }}
                    </span>
                    @endif
                </a>
            </li>

            {{-- Cart --}}
            <li class="nav-item">
                <a class="si-icon-btn position-relative" href="{{ route('cart.index') }}" title="Keranjang">
                    <i class="bi bi-bag"></i>
                    @if($cartCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                        {{ $cartCount }}
                    </span>
                    @endif
                </a>
            </li>

            {{-- User --}}
            @if(Auth::check())
            <li class="nav-item dropdown ms-1">
                <a class="btn btn-outline-brand rounded-pill px-3 py-1 dropdown-toggle d-flex align-items-center gap-1"
                    href="#" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle"></i>
                    <span class="text-truncate" style="max-width: 110px;">{{ Auth::user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 mt-2" aria-labelledby="userDropdown">
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person me-2 text-brand"></i>Profil Saya
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('profile.orders') }}">
                            <i class="bi bi-receipt me-2 text-brand"></i>Pesanan Saya
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">@csrf
                            <button type="submit" class="dropdown-item py-2 text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
            @else
            <li class="nav-item ms-1">
                <a class="btn btn-outline-brand rounded-pill px-3 py-1" href="{{ route('login') }}">Masuk</a>
            </li>
            <li class="nav-item">
                <a class="btn btn-brand rounded-pill px-3 py-1" href="{{ route('register') }}">Daftar</a>
            </li>
            @endif
        </ul>

        {{-- MOBILE ACTION ICONS --}}
        <div class="d-flex align-items-center gap-2 d-lg-none">
            {{-- Mobile Search Toggle --}}
            <button class="si-icon-btn" type="button" data-bs-toggle="collapse" data-bs-target="#mobileSearch"
                aria-expanded="false" aria-controls="mobileSearch" aria-label="Buka pencarian">
                <i class="bi bi-search"></i>
            </button>

            {{-- Cart --}}
            <a href="{{ route('cart.index') }}" class="si-icon-btn position-relative" aria-label="Keranjang">
                <i class="bi bi-bag"></i>
                @if($cartCount > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                    {{ $cartCount }}
                </span>
                @endif
            </a>

            {{-- Hamburger Menu --}}
            <button class="si-icon-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                aria-label="Buka menu">
                <i class="bi bi-list fs-5"></i>
            </button>
        </div>
    </div>

    {{-- COLLAPSIBLE MOBILE SEARCH BAR --}}
    <div class="collapse w-100 d-lg-none" id="mobileSearch">
        <div class="container pt-2 pb-1">
            <form class="d-flex align-items-center si-search-form" action="{{ route('shop.index') }}" method="GET">
                <input type="text" name="q" class="form-control border-0 bg-transparent"
                    placeholder="Cari kaliadrem wijen, original..." value="{{ request('q') }}">
                <button class="btn btn-link text-brand p-1" type="submit" aria-label="Cari">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </div>
</nav>

{{-- OFFCANVAS MENU (Mobile Navigation) --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
    <div class="offcanvas-header border-bottom" style="background-color: var(--si-cream);">
        <div class="d-flex align-items-center gap-2" id="offcanvasNavbarLabel">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Sari Inten" style="height: 32px;">
            <div>
                <span class="fw-bold d-block lh-1" style="color: var(--si-cocoa);">Sari Inten</span>
                <small class="text-brand fw-semibold" style="font-size: 0.7rem;">Kaliadrem Khas Bali</small>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <div>
            <ul class="navbar-nav gap-1">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link si-nav-link px-3 {{ request()->is('/') ? 'active' : '' }}">
                        <i class="bi bi-house-door me-2"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('shop.index') }}" class="nav-link si-nav-link px-3 {{ request()->routeIs('shop.*') ? 'active' : '' }}">
                        <i class="bi bi-shop me-2"></i>Belanja Kaliadrem
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/about') }}" class="nav-link si-nav-link px-3 {{ request()->is('about') ? 'active' : '' }}">
                        <i class="bi bi-info-circle me-2"></i>Tentang Kami
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/contact') }}" class="nav-link si-nav-link px-3 {{ request()->is('contact') ? 'active' : '' }}">
                        <i class="bi bi-chat-dots me-2"></i>Kontak
                    </a>
                </li>
            </ul>

            <hr class="my-3">

            <ul class="navbar-nav gap-1">
                <li class="nav-item">
                    <a href="{{ route('wishlist.index') }}" class="nav-link si-nav-link px-3 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-heart me-2"></i>Wishlist</span>
                        @if($wishlistCount > 0)
                        <span class="badge rounded-pill bg-danger">{{ $wishlistCount }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('cart.index') }}" class="nav-link si-nav-link px-3 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-bag me-2"></i>Keranjang</span>
                        @if($cartCount > 0)
                        <span class="badge rounded-pill bg-danger">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>
            </ul>
        </div>

        {{-- Auth Section --}}
        <div class="pt-3 border-top">
            @guest
            <div class="d-grid gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-brand rounded-pill">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-brand rounded-pill">Daftar Akun</a>
            </div>
            @else
            <div class="d-grid gap-2">
                <div class="px-2 pb-1 text-muted small">
                    Masuk sebagai <strong class="text-cocoa">{{ Auth::user()->name }}</strong>
                </div>
                <a href="{{ route('profile.edit') }}" class="btn btn-outline-brand rounded-pill">
                    <i class="bi bi-person me-1"></i> Profil Saya
                </a>
                <a href="{{ route('profile.orders') }}" class="btn btn-outline-secondary rounded-pill">
                    <i class="bi bi-receipt me-1"></i> Pesanan Saya
                </a>
                <form action="{{ route('logout') }}" method="POST">@csrf
                    <button class="btn btn-danger w-100 rounded-pill">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
            @endguest
        </div>
    </div>
</div>

{{-- STICKY MOBILE BOTTOM NAVIGATION BAR --}}
<div class="si-mobile-bottom-nav d-lg-none">
    <div class="d-flex justify-content-around align-items-center">
        <a href="{{ url('/') }}" class="nav-item-link {{ request()->is('/') ? 'active' : '' }}">
            <i class="bi {{ request()->is('/') ? 'bi-house-door-fill' : 'bi-house-door' }}"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('shop.index') }}" class="nav-item-link {{ request()->routeIs('shop.*') ? 'active' : '' }}">
            <i class="bi {{ request()->routeIs('shop.*') ? 'bi-grid-fill' : 'bi-grid' }}"></i>
            <span>Belanja</span>
        </a>
        <a href="{{ route('cart.index') }}" class="nav-item-link {{ request()->routeIs('cart.*') ? 'active' : '' }}">
            <i class="bi {{ request()->routeIs('cart.*') ? 'bi-bag-fill' : 'bi-bag' }}"></i>
            <span>Keranjang</span>
            @if($cartCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                style="font-size: 0.6rem; margin-left: -10px; margin-top: 4px;">
                {{ $cartCount }}
            </span>
            @endif
        </a>
        <a href="{{ route('wishlist.index') }}" class="nav-item-link {{ request()->routeIs('wishlist.*') ? 'active' : '' }}">
            <i class="bi {{ request()->routeIs('wishlist.*') ? 'bi-heart-fill' : 'bi-heart' }}"></i>
            <span>Wishlist</span>
        </a>
        <a href="{{ Auth::check() ? route('profile.edit') : route('login') }}"
            class="nav-item-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi {{ Auth::check() ? 'bi-person-fill' : 'bi-person' }}"></i>
            <span>{{ Auth::check() ? 'Profil' : 'Masuk' }}</span>
        </a>
    </div>
</div>
