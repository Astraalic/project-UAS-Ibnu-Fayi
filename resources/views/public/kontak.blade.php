@extends('layouts.public')

@section('title', 'Kontak')

@section('content')
<section class="py-5 mb-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="section-title text-center mb-3"><i class="bi bi-telephone-outbound me-2"></i>Hubungi Kami</h2>
                <p class="text-center text-muted">Ada pertanyaan atau ingin mengunjungi Astra Beach? Hubungi kami melalui informasi di bawah ini.</p>
            </div>
        </div>

        <!-- Info Kontak -->
        <div class="row mb-5">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border border-custom h-100 p-4 text-center">
                    <div class="bg-surface rounded-circle p-3 mb-3 d-inline-block border border-custom text-ocean">
                        <i class="bi bi-geo-alt fs-4"></i>
                    </div>
                    <h5 class="text-ocean fw-bold">Alamat Pesisir</h5>
                    <p class="text-muted small">Pantai Astra, Desa Pantai Indah, Kabupaten Pesisir, Provinsi Laut</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border border-custom h-100 p-4 text-center">
                    <div class="bg-surface rounded-circle p-3 mb-3 d-inline-block border border-custom text-ocean">
                        <i class="bi bi-clock fs-4"></i>
                    </div>
                    <h5 class="text-ocean fw-bold">Jam Operasional</h5>
                    <p class="text-muted small">Setiap hari: 06:00 - 21:00 WIB</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border border-custom h-100 p-4 text-center">
                    <div class="bg-surface rounded-circle p-3 mb-3 d-inline-block border border-custom text-ocean">
                        <i class="bi bi-telephone fs-4"></i>
                    </div>
                    <h5 class="text-ocean fw-bold">Telepon / WhatsApp</h5>
                    <p class="text-muted small">0812-3456-7890</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border border-custom h-100 p-4 text-center">
                    <div class="bg-surface rounded-circle p-3 mb-3 d-inline-block border border-custom text-ocean">
                        <i class="bi bi-envelope fs-4"></i>
                    </div>
                    <h5 class="text-ocean fw-bold">Email</h5>
                    <p class="text-muted small">info@astrabeach.id</p>
                </div>
            </div>
        </div>

        <!-- Form Pesan -->
        <div class="row">
            <div class="col-lg-6 mx-auto">
                <div class="card shadow-sm border border-custom p-4">
                    <h4 class="text-ocean fw-bold mb-4"><i class="bi bi-chat-right-text me-2"></i>Kirim Pesan</h4>
                    <form method="POST" action="{{ route('public.kontak.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="Masukkan nama Anda" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="contoh@email.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Pesan / Pertanyaan</label>
                            <textarea name="pesan" class="form-control" rows="4" placeholder="Tulis pesan Anda di sini..." required>{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-sand w-100 py-2 fw-semibold">
                            Kirim Pesan <i class="bi bi-send ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
