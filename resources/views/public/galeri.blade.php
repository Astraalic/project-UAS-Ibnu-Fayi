@extends('layouts.public')

@section('title', 'Galeri')

@section('content')
<section class="py-5 mb-5">
    <div class="container">
        <h2 class="section-title mb-4 text-center"><i class="bi bi-camera-fill me-2"></i>Galeri Foto Pesisir</h2>
        <p class="text-center text-muted mb-5">Koleksi momen indah dari pantai Astra Beach yang dapat Anda nikmati.</p>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
            @forelse($wisatas as $wisata)
            <div class="col">
                <div class="card shadow-sm border border-custom overflow-hidden h-100" data-bs-toggle="modal" data-bs-target="#galleryModal{{ $wisata->id }}">
                    @php
                        $imgSrc = null;
                        if ($wisata->gambar && file_exists(public_path($wisata->gambar))) {
                            $imgSrc = asset($wisata->gambar);
                        } elseif ($wisata->gambar && file_exists(storage_path('app/public/' . $wisata->gambar))) {
                            $imgSrc = asset('storage/' . $wisata->gambar);
                        }
                    @endphp
                    @if($imgSrc)
                        <img src="{{ $imgSrc }}" class="gallery-img card-img-top" alt="{{ $wisata->nama_wisata }}">
                    @else
                        <div class="gallery-img bg-surface d-flex align-items-center justify-content-center border-0" style="height: 220px;">
                            <span class="text-muted fw-bold small">Tidak Ada Gambar</span>
                        </div>
                    @endif
                    <div class="card-body bg-surface p-2">
                        <h6 class="card-title text-ocean fw-bold mb-0 small">{{ $wisata->nama_wisata }}</h6>
                        <p class="text-muted small mb-0">{{ $wisata->lokasi }}</p>
                    </div>
                </div>

                <!-- Modal Perbesar Gambar -->
                <div class="modal fade" id="galleryModal{{ $wisata->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0">
                            <div class="modal-body p-0 text-center">
                                @php
                                    $galleryImgSrc = null;
                                    if ($wisata->gambar && file_exists(public_path($wisata->gambar))) {
                                        $galleryImgSrc = asset($wisata->gambar);
                                    } elseif ($wisata->gambar && file_exists(storage_path('app/public/' . $wisata->gambar))) {
                                        $galleryImgSrc = asset('storage/' . $wisata->gambar);
                                    }
                                @endphp
                                @if($galleryImgSrc)
                                    <img src="{{ $galleryImgSrc }}" class="img-fluid rounded-3" alt="{{ $wisata->nama_wisata }}" style="max-height: 70vh; object-fit: contain;">
                                @endif
                                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-footer border-0">
                                <h6 class="text-ocean fw-bold mb-0">{{ $wisata->nama_wisata }}</h6>
                                <p class="text-muted small mb-3">{{ $wisata->lokasi }}</p>
                                <button type="button" class="btn btn-sand" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <p class="text-muted">Belum ada foto galeri yang tersedia.</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
