<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Halaman Beranda
     *
     * @return \Illuminate\View\View
     */
    public function beranda()
    {
        $wisatas = Wisata::latest()->take(3)->get();

        return view('public.beranda', compact('wisatas'));
    }

    /**
     * Halaman Profil
     *
     * @return \Illuminate\View\View
     */
    public function profil()
    {
        return view('public.profil');
    }

    /**
     * Halaman Destinasi Wisata (semua data dengan pencarian)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function destinasi(Request $request)
    {
        $query = Wisata::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_wisata', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $wisatas = $query->latest()->get();
        $search = $request->input('search', '');

        return view('public.destinasi', compact('wisatas', 'search'));
    }

    /**
     * Halaman Galeri Foto
     *
     * @return \Illuminate\View\View
     */
    public function galeri()
    {
        $wisatas = Wisata::whereNotNull('gambar')->latest()->get();

        return view('public.galeri', compact('wisatas'));
    }

    /**
     * Halaman Kontak & proses kirim pesan
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response|\Illuminate\View\View
     */
    public function kontak(Request $request)
    {
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'nama' => 'required|string|max:255',
                'email' => 'required|email',
                'pesan' => 'required|string',
            ]);

            // TODO: Integrasi ke model pesan atau mail jika diperlukan.
            // Saat ini hanya menyimpan notifikasi sukses ke sesi.

            return redirect()->route('public.kontak')
                ->with('success', 'Pesan Anda telah terkirim. Kami akan segera menanggapi.');
        }

        return view('public.kontak');
    }
}
