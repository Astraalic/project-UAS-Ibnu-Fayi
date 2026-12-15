@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="text-ocean fw-bold"><i class="bi bi-geo-alt-fill"></i> Kelola Data Wisata</h2>
        <p class="text-muted mb-0">Kelola data destinasi wisata pantai Astra Beach</p>
    </div>
    <div>
        <a href="{{ route('admin.wisata.create') }}" class="btn btn-ocean">
            <i class="bi bi-plus-lg"></i> Tambah Wisata
        </a>
        <a href="{{ route('admin.wisata.export-pdf') }}" class="btn btn-sand ms-2">
            <i class="bi bi-file-pdf"></i> Export PDF
        </a>
    </div>
</div>

<div class="card shadow-sm border border-custom">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-dark mb-0" id="wisataTable">
                <thead class="bg-surface">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>ID Wisata</th>
                        <th>Nama Wisata</th>
                        <th>Lokasi</th>
                        <th>Harga Tiket</th>
                        <th>Jam Operasional</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach($wisatas as $wisata)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>
                            @php
                                $thumbSrc = null;
                                if ($wisata->gambar && file_exists(public_path($wisata->gambar))) {
                                    $thumbSrc = asset($wisata->gambar);
                                } elseif ($wisata->gambar && file_exists(storage_path('app/public/' . $wisata->gambar))) {
                                    $thumbSrc = asset('storage/' . $wisata->gambar);
                                }
                            @endphp
                            @if($thumbSrc)
                                <img src="{{ $thumbSrc }}" alt="thumb" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                                <span class="badge bg-secondary">No Image</span>
                            @endif
                        </td>
                        <td><span class="badge badge-ocean">{{ $wisata->id_wisata }}</span></td>
                        <td>{{ $wisata->nama_wisata }}</td>
                        <td>{{ $wisata->lokasi }}</td>
                        <td class="text-sand fw-bold">Rp {{ number_format($wisata->harga_tiket, 0, ',', '.') }}</td>
                        <td>{{ $wisata->jam_operasional }}</td>
                        <td class="text-center" style="white-space: nowrap;">
                            <a href="{{ route('admin.wisata.show', $wisata->id) }}" class="btn btn-sm btn-ocean text-white">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.wisata.edit', $wisata->id) }}" class="btn btn-sm btn-sand text-white">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.wisata.destroy', $wisata->id) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<link href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css" rel="stylesheet">
<style>
    #wisataTable_wrapper .dataTables_filter input {
        background-color: #0f172a !important;
        border: 1px solid #1e3a5f !important;
        color: #f8fafc !important;
    }
    #wisataTable_wrapper .dataTables_paginate .page-link {
        background-color: #112240 !important;
        color: #f8fafc !important;
        border-color: #1e3a5f !important;
    }
    #wisataTable_wrapper .dataTables_paginate .page-link:hover {
        background-color: #1e293b !important;
        color: #0ea5e9 !important;
    }
    #wisataTable_wrapper .dataTables_info {
        color: #94a3b8 !important;
    }
    #wisataTable_wrapper .dataTables_length select {
        background-color: #0f172a !important;
        border: 1px solid #1e3a5f !important;
        color: #f8fafc !important;
    }
    .dataTables_wrapper {
        color: #f8fafc !important;
    }
</style>
<script src="https://cdn.datatables.net/1.13.8/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    $('#wisataTable').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id-ID.json'
        },
        responsive: true
    });
});
</script>
@endsection