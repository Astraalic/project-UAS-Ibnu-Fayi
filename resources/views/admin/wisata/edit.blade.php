@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border border-custom">
            <div class="card-header bg-surface border-bottom border-custom">
                <h5 class="mb-0 text-ocean fw-bold"><i class="bi bi-pencil"></i> Edit Data Wisata</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.wisata.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.wisata.update', $wisata->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">ID Wisata <span class="text-danger">*</span></label>
                            <input type="text" name="id_wisata" class="form-control @error('id_wisata') is-invalid @enderror" value="{{ old('id_wisata', $wisata->id_wisata) }}" placeholder="Contoh: AST-001" required>
                            @error('id_wisata')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Wisata <span class="text-danger">*</span></label>
                            <input type="text" name="nama_wisata" class="form-control @error('nama_wisata') is-invalid @enderror" value="{{ old('nama_wisata', $wisata->nama_wisata) }}" placeholder="Masukkan nama wisata" required>
                            @error('nama_wisata')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $wisata->lokasi) }}" placeholder="Masukkan lokasi" required>
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Harga Tiket <span class="text-danger">*</span></label>
                            <input type="number" name="harga_tiket" class="form-control @error('harga_tiket') is-invalid @enderror" value="{{ old('harga_tiket', $wisata->harga_tiket) }}" placeholder="0" min="0" required>
                            @error('harga_tiket')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jam Operasional <span class="text-danger">*</span></label>
                            <input type="text" name="jam_operasional" class="form-control @error('jam_operasional') is-invalid @enderror" value="{{ old('jam_operasional', $wisata->jam_operasional) }}" placeholder="Contoh: 06:00 - 21:00 WIB" required>
                            @error('jam_operasional')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gambar <span class="@error('gambar') text-danger @enderror">@if($wisata->gambar) Opsional @else Wajib @endif</span></label>
                        <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/jpg,image/jpeg,image/png">
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($wisata->gambar)
                            @php
                                $currentImgSrc = null;
                                if ($wisata->gambar && file_exists(public_path($wisata->gambar))) {
                                    $currentImgSrc = asset($wisata->gambar);
                                } elseif ($wisata->gambar && file_exists(storage_path('app/public/' . $wisata->gambar))) {
                                    $currentImgSrc = asset('storage/' . $wisata->gambar);
                                }
                            @endphp
                            @if($currentImgSrc)
                                <div class="mt-2">
                                    <img src="{{ $currentImgSrc }}" alt="current" class="img-thumbnail" style="max-width: 200px;">
                                    <p class="text-muted small mt-1">Gambar saat ini</p>
                                </div>
                            @endif
                        @endif
                        <small class="text-muted">Format: jpg, jpeg, png. Maksimal 2MB. Kosongkan jika tidak ingin mengubah gambar.</small>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-ocean py-2 fw-semibold">
                            <i class="bi bi-save"></i> Perbarui Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection