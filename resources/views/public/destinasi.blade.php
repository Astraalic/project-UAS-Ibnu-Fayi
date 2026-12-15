@extends('layouts.public')

@section('title', 'Destinasi Wisata')

@section('content')
<section class="py-4 mb-5">
    <div class="container">
        <h2 class="section-title mb-3"><i class="bi bi-geo-alt-fill me-2"></i>Semua Destinasi Wisata</h2>
        <p class="text-muted mb-4">Daftar lengkap destinasi wisata pantai Astra Beach yang dapat Anda kunjungi.</p>

        <!-- Pencarian -->
        <div class="card shadow-sm border border-custom mb-4">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('public.destinasi') }}">
                    <div class="input-group">
                        <span class="input-group-text border-custom"><i class="bi bi-search text-ocean"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari nama atau lokasi destinasi..." value="{{ old('search', $search) }}">
                        <button class="btn btn-sand" type="submit">Cari</button>
                        @if(request()->filled('search'))
                            <a href="{{ route('public.destinasi') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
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
                        <img src="{{ $imgSrc }}" class="card-img-top" alt="{{ $wisata->nama_wisata }}" style="height: 220px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-surface d-flex align-items-center justify-content-center border border-custom" style="height: 220px;">
                            <span class="text-muted fw-bold small">Gambar Tidak Tersedia</span>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-ocean mb-2">{{ $wisata->id_wisata }}</span>
                        <h5 class="card-title text-ocean fw-bold">{{ $wisata->nama_wisata }}</h5>
                        <p class="card-text text-muted small"><i class="bi bi-geo-alt"></i> {{ $wisata->lokasi }}</p>
                        <p class="card-text fw-bold text-sand mt-2"><i class="bi bi-currency-rupiah"></i> {{ $wisata->harga_tiket }}</p>
                        <p class="card-text text-muted small"><i class="bi bi-clock"></i> {{ $wisata->jam_operasional }}</p>
                        <button class="btn btn-sand btn-sm mt-auto w-100" data-bs-toggle="modal" data-bs-target="#wisataModal{{ $wisata->id }}">
                            Lihat Detail
                        </button>
                    </div>

                    <!-- Modal Detail -->
                    <div class="modal fade" id="wisataModal{{ $wisata->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header border-bottom border-custom">
                                    <h5 class="modal-title text-ocean fw-bold">{{ $wisata->nama_wisata }}</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            @php
                                                $modalImgSrc = null;
                                                if ($wisata->gambar && file_exists(public_path($wisata->gambar))) {
                                                    $modalImgSrc = asset($wisata->gambar);
                                                } elseif ($wisata->gambar && file_exists(storage_path('app/public/' . $wisata->gambar))) {
                                                    $modalImgSrc = asset('storage/' . $wisata->gambar);
                                                }
                                            @endphp
                                            @if($modalImgSrc)
                                                <img src="{{ $modalImgSrc }}" class="img-fluid rounded border border-custom" alt="{{ $wisata->nama_wisata }}">
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>ID Wisata:</strong> <span class="badge badge-sand">{{ $wisata->id_wisata }}</span></p>
                                            <p><strong>Lokasi:</strong> {{ $wisata->lokasi }}</p>
                                            <p><strong>Harga Tiket:</strong> <span class="text-sand fw-bold">{{ $wisata->harga_tiket }}</span></p>
                                            <p><strong>Jam Operasional:</strong> {{ $wisata->jam_operasional }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <p class="text-muted">Tidak ada destinasi wisata yang ditemukan.</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
