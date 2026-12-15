<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    use HasFactory;

    #[Fillable([
        'id_wisata',
        'gambar',
        'nama_wisata',
        'lokasi',
        'harga_tiket',
        'jam_operasional',
    ])]
    protected $fillable = [
        'id_wisata',
        'gambar',
        'nama_wisata',
        'lokasi',
        'harga_tiket',
        'jam_operasional',
    ];

    protected $casts = [
        'harga_tiket' => 'integer',
    ];

    public function getHargaFormattedAttribute()
    {
        return 'Rp ' . number_format($this->harga_tiket, 0, ',', '.');
    }
}