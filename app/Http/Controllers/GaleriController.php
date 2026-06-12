<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\GaleriFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::with('foto')->get();
        return view('galeri.index', compact('galeri'));
    }

    public function create()
    {
        return view('galeri.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar.*' => 'required|image|max:2048',
        ]);

        $galeri = Galeri::create(['judul' => $request->judul]);

        foreach ($request->file('gambar') as $file) {
            $path = $file->store('galeri', 'public');
            GaleriFoto::create([
                'galeri_id' => $galeri->id,
                'path' => $path,
            ]);
        }

        return redirect()->route('galeri.index')->with('success', 'Galeri berhasil disimpan.');
    }

    public function destroy($id)
    {
        Galeri::findOrFail($id)->delete();
        return redirect()->route('galeri.index')->with('success', 'Galeri dihapus.');
    }
    public function edit($id)
{
    $galeri = Galeri::with('foto')->findOrFail($id);
    return view('galeri.edit', compact('galeri'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'gambar.*' => 'nullable|image|max:2048',
    ]);

    $galeri = Galeri::findOrFail($id);
    $galeri->update(['judul' => $request->judul]);

    // Hapus gambar terpilih
    if ($request->filled('hapus_gambar')) {
        foreach ($request->hapus_gambar as $fotoId) {
            $foto = $galeri->foto()->find($fotoId);
            if ($foto) {
                Storage::disk('public')->delete($foto->path);
                $foto->delete();
            }
        }
    }

    // Upload gambar baru
    if ($request->hasFile('gambar')) {
        foreach ($request->file('gambar') as $file) {
            $path = $file->store('galeri', 'public');
            $galeri->foto()->create(['path' => $path]);
        }
    }

    return redirect()->route('galeri.index')->with('success', 'Galeri berhasil diperbarui.');
}

}
