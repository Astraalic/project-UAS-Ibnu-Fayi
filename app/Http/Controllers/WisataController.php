<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WisataController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $wisatas = Wisata::latest()->get();

        return view('admin.wisata.index', compact('wisatas'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.wisata.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_wisata' => [
                'required',
                'string',
                'max:255',
                Rule::unique('wisatas', 'id_wisata'),
            ],
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'nama_wisata' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'harga_tiket' => 'required|numeric|min:0',
            'jam_operasional' => 'required|string|max:255',
        ]);

        $imagePath = $request->file('gambar')->store('public/wisata');

        Wisata::create([
            'id_wisata' => $validated['id_wisata'],
            'gambar' => $imagePath,
            'nama_wisata' => $validated['nama_wisata'],
            'lokasi' => $validated['lokasi'],
            'harga_tiket' => (int) $validated['harga_tiket'],
            'jam_operasional' => $validated['jam_operasional'],
        ]);

        return redirect()->route('admin.wisata.index')
            ->with('success', 'Data wisata berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Wisata  $wisata
     * @return \Illuminate\View\View
     */
    public function show(Wisata $wisata)
    {
        return view('admin.wisata.show', compact('wisata'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Wisata  $wisata
     * @return \Illuminate\View\View
     */
    public function edit(Wisata $wisata)
    {
        return view('admin.wisata.edit', compact('wisata'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Wisata  $wisata
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Wisata $wisata)
    {
        $validated = $request->validate([
            'id_wisata' => [
                'required',
                'string',
                'max:255',
                Rule::unique('wisatas', 'id_wisata')->ignore($wisata->id),
            ],
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama_wisata' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'harga_tiket' => 'required|numeric|min:0',
            'jam_operasional' => 'required|string|max:255',
        ]);

        $imagePath = $wisata->gambar;

        if ($request->hasFile('gambar')) {
            // Delete old image
            if ($wisata->gambar && Storage::exists($wisata->gambar)) {
                Storage::delete($wisata->gambar);
            }
            $imagePath = $request->file('gambar')->store('public/wisata');
        }

        $wisata->update([
            'id_wisata' => $validated['id_wisata'],
            'gambar' => $imagePath,
            'nama_wisata' => $validated['nama_wisata'],
            'lokasi' => $validated['lokasi'],
            'harga_tiket' => (int) $validated['harga_tiket'],
            'jam_operasional' => $validated['jam_operasional'],
        ]);

        return redirect()->route('admin.wisata.index')
            ->with('success', 'Data wisata berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Wisata  $wisata
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Wisata $wisata)
    {
        // Delete image file from storage
        if ($wisata->gambar && Storage::exists($wisata->gambar)) {
            Storage::delete($wisata->gambar);
        }

        $wisata->delete();

        return redirect()->route('admin.wisata.index')
            ->with('success', 'Data wisata berhasil dihapus.');
    }

    /**
     * Export data wisata to PDF.
     *
     * @return \Illuminate\Http\Response
     */
    public function exportPdf()
    {
        $wisatas = Wisata::orderBy('id_wisata')->get();
        $tanggalCetak = now()->format('d F Y H:i:s');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.wisata.pdf', compact('wisatas', 'tanggalCetak'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Laporan-Data-Wisata-Astra-Beach.pdf');
    }
}