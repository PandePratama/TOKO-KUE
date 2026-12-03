@extends('layouts.main')

@section('title', 'Hubungi Kami - Sari Inten')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-brand fw-semibold text-uppercase small" style="letter-spacing: 0.08em;">Layanan Pelanggan</span>
            <h1 class="fw-bold text-cocoa mt-1">Hubungi UMKM Sari Inten</h1>
            <p class="text-muted mx-auto mb-0" style="max-width: 560px;">
                Kami dengan senang hati melayani pertanyaan seputar pemesanan Kaliadrem, acara adat, maupun kerja sama.
            </p>
        </div>

        <div class="row g-4">
            {{-- Informasi Kontak --}}
            <div class="col-lg-5">
                <div class="p-4 bg-white border shadow-sm rounded-4 h-100">
                    <h4 class="fw-bold text-cocoa mb-3">Informasi Kontak</h4>
                    <ul class="list-unstyled fs-6 d-flex flex-column gap-3 mb-4">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-geo-alt-fill text-brand mt-1"></i>
                            <div>
                                <strong class="d-block text-cocoa">Alamat</strong>
                                <span class="text-muted small">Jl. Raya Negara No. 11, Sading, Badung, Bali 80351</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-whatsapp text-brand mt-1"></i>
                            <div>
                                <strong class="d-block text-cocoa">WhatsApp</strong>
                                <a href="https://wa.me/6285100245865" target="_blank" rel="noopener" class="text-decoration-none text-muted small">
                                    0851-0024-5865
                                </a>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-envelope-fill text-brand mt-1"></i>
                            <div>
                                <strong class="d-block text-cocoa">Email</strong>
                                <a href="mailto:sariinten011@gmail.com" class="text-decoration-none text-muted small">
                                    sariinten011@gmail.com
                                </a>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-clock-fill text-brand mt-1"></i>
                            <div>
                                <strong class="d-block text-cocoa">Jam Operasional</strong>
                                <span class="text-muted small">Senin – Sabtu, 08.00 – 18.00 WITA</span>
                            </div>
                        </li>
                    </ul>

                    <div class="mb-4">
                        <h6 class="fw-bold text-cocoa mb-2">Ikuti Kami</h6>
                        <div class="d-flex gap-2">
                            <a href="https://www.instagram.com/_sariinten/" target="_blank" rel="noopener" class="si-icon-btn" title="Instagram">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="https://wa.me/6285100245865" target="_blank" rel="noopener" class="si-icon-btn" title="WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>

                    <div class="rounded-4 overflow-hidden border">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3944.8976672899644!2d115.1949698741548!3d-8.605823106406755!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd23ed155021bcb%3A0xdb46604dbe4d02f4!2sJl.%20Raya%20Negara%20No.11%2C%20Sading%2C%20Kec.%20Mengwi%2C%20Kabupaten%20Badung%2C%20Bali%2080115!5e0!3m2!1sid!2sid!4v1762148506699!5m2!1sid!2sid"
                            width="100%" height="220" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>

            {{-- Form Kirim Pesan --}}
            <div class="col-lg-7">
                <div class="p-4 p-md-5 bg-white border shadow-sm rounded-4 h-100">
                    <h4 class="fw-bold text-cocoa mb-4">Kirim Pesan</h4>

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold small text-cocoa">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                    class="form-control rounded-3 @error('name') is-invalid @enderror"
                                    placeholder="Nama Anda" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-sm-6">
                                <label class="form-label fw-semibold small text-cocoa">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    class="form-control rounded-3 @error('email') is-invalid @enderror"
                                    placeholder="email@contoh.com" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold small text-cocoa">Subjek <span class="text-danger">*</span></label>
                                <input type="text" name="subject" value="{{ old('subject') }}"
                                    class="form-control rounded-3 @error('subject') is-invalid @enderror"
                                    placeholder="Topik pertanyaan Anda" required>
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold small text-cocoa">Pesan <span class="text-danger">*</span></label>
                                <textarea name="message" rows="6"
                                    class="form-control rounded-3 @error('message') is-invalid @enderror"
                                    placeholder="Tulis pesan Anda di sini..." required>{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-brand rounded-pill px-5 py-2 w-100 w-sm-auto">
                                    <i class="bi bi-send me-2"></i>Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
