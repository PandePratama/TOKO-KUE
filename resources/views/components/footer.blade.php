<footer class="si-footer">
    <div class="container">
        <div class="row g-4 text-center text-md-start">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold mb-0 text-white">UMKM Sari Inten</h5>
                        <small style="color: #fbbf24;">Kaliadrem Khas Bali</small>
                    </div>
                </div>
                <p class="small mb-0" style="color: #e6d5c3;">
                    Menghadirkan jajanan tradisional Bali <strong>Kaliadrem</strong> dengan cita rasa manis legit dan gurih dari tepung beras, gula merah, kelapa parut, dan taburan wijen putih pilihan.
                </p>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold text-white text-uppercase mb-3" style="letter-spacing: 0.05em;">Navigasi</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ route('shop.index') }}">Belanja Kaliadrem</a></li>
                    <li><a href="{{ url('/about') }}">Tentang Sari Inten</a></li>
                    <li><a href="{{ url('/contact') }}">Hubungi Kami</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold text-white text-uppercase mb-3" style="letter-spacing: 0.05em;">Kontak & Lokasi</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0" style="color: #e6d5c3;">
                    <li>
                        <i class="bi bi-geo-alt-fill me-2 text-warning"></i>
                        Jl. Raya Negara No. 11, Sading, Badung, Bali 80351
                    </li>
                    <li>
                        <i class="bi bi-whatsapp me-2 text-warning"></i>
                        <a href="https://wa.me/6285100245865" target="_blank" rel="noopener">0851-0024-5865</a>
                    </li>
                    <li>
                        <i class="bi bi-envelope-fill me-2 text-warning"></i>
                        <a href="https://mail.google.com/mail/?view=cm&fs=1&to=sariinten011@gmail.com" target="_blank" rel="noopener">sariinten011@gmail.com</a>
                    </li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="fw-bold text-white text-uppercase mb-3" style="letter-spacing: 0.05em;">Ikuti Kami</h6>
                <div class="d-flex justify-content-center justify-content-md-start gap-2">
                    <a href="https://www.instagram.com/_sariinten?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="
                        target="_blank" rel="noopener"
                        class="btn btn-outline-light btn-sm rounded-pill px-3">
                        <i class="bi bi-instagram me-1"></i> @_sariinten
                    </a>
                </div>
            </div>
        </div>

        <hr class="my-4" style="border-color: rgba(255,255,255,0.15);">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small gap-2" style="color: #d6c3b1;">
            <span>&copy; {{ now()->year }} UMKM Sari Inten. Seluruh hak cipta dilindungi.</span>
            <span>Dibuat dengan cita rasa autentik Bali</span>
        </div>
    </div>
</footer>
