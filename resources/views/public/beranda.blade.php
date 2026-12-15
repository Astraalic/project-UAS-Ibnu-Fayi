@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="hero-section text-white py-5 mb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-3">Jelajahi Keindahan Pesisir Astra Beach</h1>
                <p class="lead mb-4 text-light">Destinasi wisata pantai terbaik dengan pemandangan laut yang memukau, pasir putih halus, dan air laut biru jernih.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('public.destinasi') }}" class="btn btn-sand btn-lg px-5 py-3 fw-semibold">
                        <i class="bi bi-compass me-2"></i> Jelajahi Destinasi
                    </a>
                    <a href="{{ route('public.profil') }}" class="btn btn-outline-sand btn-lg px-5 py-3 fw-semibold">
                        <i class="bi bi-house-door me-2"></i> Profil Pantai
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistik Singkat -->
<section class="py-3 mb-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-3">
                <div class="p-4 rounded border border-custom shadow-sm">
                    <h3 class="text-ocean fw-bold">{{ $wisatas->count() }}</h3>
                    <p class="text-muted mb-0 small">Spot Pantai Unggulan</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="p-4 rounded border border-custom shadow-sm">
                    <h3 class="text-ocean fw-bold">06:00 - 21:00</h3>
                    <p class="text-muted mb-0 small">Jam Buka Umum</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="p-4 rounded border border-custom shadow-sm">
                    <h3 class="text-ocean fw-bold">Rp 15.000</h3>
                    <p class="text-muted mb-0 small">Tiket Termurah</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Destinasi Unggulan -->
<section class="py-5">
    <div class="container">
        <div class="row mb-4 align-items-center">
            <div class="col-auto me-auto">
                <h2 class="section-title mb-1">Destinasi Unggulan</h2>
                <p class="text-muted small mb-0">Pilihan destinasi pantai terbaik dari Astra Beach.</p>
            </div>
            <div class="col-auto text-end">
                <a href="{{ route('public.destinasi') }}" class="btn btn-sm btn-outline-sand">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse($wisatas as $wisata)
            <div class="col">
                <div class="card h-100 shadow-sm border border-custom">
                    @php
                        $imgSrc = null;
                        if ($wisata->gambar && file_exists(public_path($wisata->gambar))) {
                            $imgSrc = asset($wisata->gambar);
                        } elseif ($wisata->gambar && file_exists(storage_path('app/public/' . $wisata->gambar))) {
                            $imgSrc = asset('storage/' . $wisata->gambar);
                        }
                    @endphp
                    @if($imgSrc)
                        <img src="{{ $imgSrc }}" class="card-img-top" alt="{{ $wisata->nama_wisata }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-surface d-flex align-items-center justify-content-center border border-custom" style="height: 200px;">
                            <span class="text-muted fw-bold small">Gambar Tidak Tersedia</span>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-ocean mb-2">{{ $wisata->id_wisata }}</span>
                        <h5 class="card-title text-ocean fw-bold">{{ $wisata->nama_wisata }}</h5>
                        <p class="card-text text-muted small"><i class="bi bi-geo-alt"></i> {{ $wisata->lokasi }}</p>
                        <p class="card-text fw-bold text-sand mt-2"><i class="bi bi-currency-rupiah"></i> {{ $wisata->harga_tiket }}</p>
                        <p class="card-text text-muted small"><i class="bi bi-clock"></i> {{ $wisata->jam_operasional }}</p>
                        <a href="{{ route('public.destinasi') }}" class="btn btn-sand btn-sm mt-auto">
                            Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <p class="text-muted">Belum ada data destinasi wisata.</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
