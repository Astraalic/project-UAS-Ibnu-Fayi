@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border border-custom">
            <div class="card-header bg-surface border-bottom border-custom">
                <h5 class="mb-0 text-ocean fw-bold"><i class="bi bi-eye"></i> Detail Wisata</h5>
            </div>
            <div class="card-body text-center">
                @php
                    $showImgSrc = null;
                    if ($wisata->gambar && file_exists(public_path($wisata->gambar))) {
                        $showImgSrc = asset($wisata->gambar);
                    } elseif ($wisata->gambar && file_exists(storage_path('app/public/' . $wisata->gambar))) {
                        $showImgSrc = asset('storage/' . $wisata->gambar);
                    }
                @endphp
                @if($showImgSrc)
                    <img src="{{ $showImgSrc }}" alt="{{ $wisata->nama_wisata }}" class="img-fluid rounded mb-4" style="max-height: 400px; object-fit: cover;">
                @else
                    <div class="bg-surface d-flex align-items-center justify-content-center rounded border border-custom mb-4" style="width: 100%; height: 300px;">
                        <span class="text-muted fw-bold">Gambar Tidak Tersedia</span>
                    </div>
                @endif

                <span class="badge badge-ocean mb-3">{{ $wisata->id_wisata }}</span>
                <h3 class="text-ocean fw-bold">{{ $wisata->nama_wisata }}</h3>
                <p class="text-muted mb-4"><i class="bi bi-geo-alt"></i> {{ $wisata->lokasi }}</p>

                <div class="row text-center g-4 mt-4">
                    <div class="col-4">
                        <div class="p-3 bg-surface rounded border border-custom">
                            <h6 class="text-muted mb-1">Harga Tiket</h6>
                            <p class="fw-bold text-sand mb-0">Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-surface rounded border border-custom">
                            <h6 class="text-muted mb-1">Jam Operasional</h6>
                            <p class="fw-bold text-ocean mb-0">{{ $wisata->jam_operasional }}</p>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-surface rounded border border-custom">
                            <h6 class="text-muted mb-1">Dibuat Pada</h6>
                            <p class="fw-bold text-ocean mb-0">{{ $wisata->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <a href="{{ route('admin.wisata.index') }}" class="btn btn-ocean">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection