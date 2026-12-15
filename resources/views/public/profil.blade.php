@extends('layouts.public')

@section('title', 'Profil')

@section('content')
<section class="py-5 mb-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="section-title text-center mb-3">Tentang Astra Beach</h2>
                <p class="text-center text-muted">Pantai eksotis dengan keindahan pesisir yang memukau, pasir putih halus, dan air laut biru jernih yang menyegarkan.</p>
            </div>
        </div>

        <div class="row mb-5">
            <!-- Tentang Kami -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm border border-custom p-4">
                    <h4 class="text-ocean fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Tentang Kami</h4>
                    <p class="text-muted">Astra Beach adalah destinasi wisata pesisir premium yang menawarkan pengalaman berlibur tak terlupakan bagi setiap pengunjung. Dengan pemandangan sunset yang indah, fasilitas terbaik, dan pelayanan prima, kami hadir untuk menghadirkan ketenangan dan kebahagiaan di tepi laut.</p>
                    <hr class="border-custom my-3">
                    <p class="text-muted small"><strong>Lokasi:</strong> Pesisir Pantai Astra, Kabupaten Pesisir</p>
                    <p class="text-muted small"><strong>Status:</strong> Terbuka untuk Publik</p>
                </div>
            </div>

            <!-- Visi & Misi -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm border border-custom p-4">
                    <h4 class="text-sand fw-bold mb-3"><i class="bi bi-bootstrap-reboot me-2"></i>Visi &amp; Misi Pengelolaan</h4>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <h6 class="text-ocean fw-semibold small">Visi</h6>
                            <p class="text-muted small">Menjadi destinasi wisata pesisir terbaik dan terpercaya di Indonesia.</p>
                        </div>
                        <div class="col-6 mb-3">
                            <h6 class="text-ocean fw-semibold small">Misi</h6>
                            <p class="text-muted small">Menyediakan fasilitas nyaman, melestarikan ekosistem pantai, dan memberikan layanan prima kepada pengunjung.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fasilitas Utama -->
        <h3 class="section-title mb-4 text-center">Fasilitas Utama Pantai</h3>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            @php
                $fasilitas = [
                    ['icon' => 'bi bi-p-square', 'title' => 'Area Parkir Luas', 'desc' => 'Tempat parkir luas yang nyaman untuk mobil dan sepeda motor.'],
                    ['icon' => 'bi bi-house-door', 'title' => 'Gazebo &amp; Sunset Deck', 'desc' => 'Area santai dengan gazebo dan deck untuk menikmati sunset indah.'],
                    ['icon' => 'bi bi-cup-hot', 'title' => 'Pusat Kuliner Laut', 'desc' => 'Berbagai pilihan hidangan laut segar di pusat kuliner pantai.'],
                    ['icon' => 'bi bi-shield-check', 'title' => 'Tim Penjaga Pantai', 'desc' => 'Lifeguard profesional yang siap melayani untuk keamanan Anda.'],
                ];
            @endphp
            @foreach($fasilitas as $f)
            <div class="col">
                <div class="card h-100 shadow-sm border border-custom text-center p-4">
                    <div class="bg-surface rounded p-3 mb-3 d-inline-block border border-custom">
                        <i class="{{ $f['icon'] }} text-ocean fs-4"></i>
                    </div>
                    <h5 class="card-title text-ocean fw-bold">{{ $f['title'] }}</h5>
                    <p class="card-text text-muted small">{{ $f['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
