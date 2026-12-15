<?php

namespace Database\Seeders;

use App\Models\Wisata;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WisataSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $destinations = [
            [
                'id_wisata' => 'AST-001',
                'nama_wisata' => 'Astra Beach Main Pier & Sunset Deck',
                'lokasi' => 'Pesisir Selatan, Zona Utama Astra Beach',
                'harga_tiket' => 25000,
                'jam_operasional' => '06:00 - 21:00 WIB',
                'gambar' => 'images/wisata/pier-sunset.jpg',
            ],
            [
                'id_wisata' => 'AST-002',
                'nama_wisata' => 'Astra Coral Bay & Snorkeling Point',
                'lokasi' => 'Teluk Timur Astra Beach, Dermaga 2',
                'harga_tiket' => 75000,
                'jam_operasional' => '07:30 - 16:30 WIB',
                'gambar' => 'images/wisata/coral-snorkeling.jpg',
            ],
            [
                'id_wisata' => 'AST-003',
                'nama_wisata' => 'Astra Lagoon & Water Sport Arena',
                'lokasi' => 'Pantai Barat Astra Beach, Area Laguna',
                'harga_tiket' => 50000,
                'jam_operasional' => '08:00 - 17:30 WIB',
                'gambar' => 'images/wisata/lagoon-watersport.jpg',
            ],
            [
                'id_wisata' => 'AST-004',
                'nama_wisata' => 'Astra White Sand Camping Ground',
                'lokasi' => 'Tanjung Utara Astra Beach, Zona Pinus',
                'harga_tiket' => 40000,
                'jam_operasional' => '24 Jam (Check-in 14:00 WIB)',
                'gambar' => 'images/wisata/beach-camping.jpg',
            ],
            [
                'id_wisata' => 'AST-005',
                'nama_wisata' => 'Astra Cliff View & Lighthouse',
                'lokasi' => 'Tebing Karang Selatan, Astra Beach',
                'harga_tiket' => 15000,
                'jam_operasional' => '05:30 - 18:30 WIB',
                'gambar' => 'images/wisata/cliff-lighthouse.jpg',
            ],
        ];

        foreach ($destinations as $dest) {
            Wisata::create([
                'id_wisata' => $dest['id_wisata'],
                'gambar' => $dest['gambar'],
                'nama_wisata' => $dest['nama_wisata'],
                'lokasi' => $dest['lokasi'],
                'harga_tiket' => $dest['harga_tiket'],
                'jam_operasional' => $dest['jam_operasional'],
            ]);
        }
    }
}
