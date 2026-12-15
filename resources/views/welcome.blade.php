@extends('layouts.app')

@section('content')
<!-- Hero Banner -->
<section class="hero-section text-white text-center py-5 mb-5 rounded-4 overflow-hidden">
    <div class="container position-relative">
        <h1 class="display-4 fw-bold mb-3">Jelajahi Keindahan Pesisir Astra Beach</h1>
        <p class="lead mb-4">Destinasi wisata pantai terbaik dengan pemandangan laut yang memukau, pasir putih halus, dan air laut biru jernih.</p>
        <a href="/login" class="btn btn-ocean btn-lg px-4">
            <i class="bi bi-person-badge"></i> Login Admin Kelola Data
        </a>
    </div>
</section>

<!-- Statistik -->
<section class="py-4 mb-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <div class="p-3 rounded bg-surface shadow-sm border border-custom">
                    <h3 class="text-ocean fw-bold">{{ $wisatas->count() }}</h3>
                    <p class="text-muted mb-0">Spot Pantai</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="p-3 rounded bg-surface shadow-sm border border-custom">
                    <h3 class="text-ocean fw-bold">06:00 - 21:00</h3>
                    <p class="text-muted mb-0">Jam Buka Umum</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="p-3 rounded bg-surface shadow-sm border border-custom">
                    <h3 class="text-ocean fw-bold">Rp 15.000</h3>
                    <p class="text-muted mb-0">Tiket Termurah</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Daftar Destinasi -->
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="text-ocean fw-bold text-center mb-3">Destinasi Wisata Pantai</h2>
                <p class="text-center text-muted mb-4">Nikmati keindahan pesisir pantai Astra Beach dengan berbagai pilihan destinasi menarik.</p>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($wisatas as $wisata)
            <div class="col">
                <div class="card h-100 shadow-sm border border-custom">
                    @if($wisata->gambar && file_exists(storage_path('app/public/' . $wisata->gambar)))
                        <img src="{{ asset('storage/' . $wisata->gambar) }}" class="card-img-top" alt="{{ $wisata->nama_wisata }}" style="height: 220px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-surface d-flex align-items-center justify-content-center border border-custom" style="height: 220px;">
                            <span class="text-muted fw-bold">Gambar Tidak Tersedia</span>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-ocean mb-2">{{ $wisata->id_wisata }}</span>
                        <h5 class="card-title text-ocean fw-bold">{{ $wisata->nama_wisata }}</h5>
                        <p class="card-text text-muted small"><i class="bi bi-geo-alt"></i> {{ $wisata->lokasi }}</p>
                        <p class="card-text fw-bold text-sand"><i class="bi bi-currency-rupiah"></i> {{ number_format($wisata->harga_tiket, 0, ',', '.') }}</p>
                        <p class="card-text text-muted small"><i class="bi bi-clock"></i> {{ $wisata->jam_operasional }}</p>
                        <button class="btn btn-ocean btn-sm mt-auto" data-bs-toggle="modal" data-bs-target="#wisataModal{{ $wisata->id }}">
                            Lihat Detail
                        </button>
                    </div>
                </div>
            </div>

            <!-- Modal Detail -->
            <div class="modal fade" id="wisataModal{{ $wisata->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header border-bottom border-custom">
                            <h5 class="modal-title text-ocean fw-bold">{{ $wisata->nama_wisata }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            @if($wisata->gambar && file_exists(storage_path('app/public/' . $wisata->gambar)))
                                <img src="{{ asset('storage/' . $wisata->gambar) }}" alt="{{ $wisata->nama_wisata }}" class="img-fluid rounded mb-3" style="max-height: 300px; object-fit: cover;">
                            @endif
                            <span class="badge badge-ocean mb-3">{{ $wisata->id_wisata }}</span>
                            <p><strong>Lokasi:</strong> {{ $wisata->lokasi }}</p>
                            <p><strong>Harga Tiket:</strong> <span class="text-sand">Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}</span></p>
                            <p><strong>Jam Operasional:</strong> {{ $wisata->jam_operasional }}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection