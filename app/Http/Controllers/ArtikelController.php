<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Kontak;
use Illuminate\Support\Str;
class ArtikelController extends Controller
{
    public function index()
    {
        $data = Artikel::orderBy('tanggal', 'desc')->get();
        return view('artikel.index', compact('data'));
    }

    public function create()
    {
        return view('artikel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'kategori' => 'required|string|max:50',
            'gambar' => 'nullable|image',
            'tanggal' => 'nullable|date',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        Artikel::create($data);
        return redirect()->route('artikel.index')->with('success', 'Berhasil menambah artikel');
    }

    public function edit(Artikel $artikel)
    {
        return view('artikel.edit', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required',
            'kategori' => 'required|string|max:50',
            'gambar' => 'nullable|image',
            'tanggal' => 'nullable|date',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar) {
                Storage::disk('public')->delete($artikel->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        $artikel->update($data);
        return redirect()->route('artikel.index')->with('success', 'Berhasil mengupdate');
    }

    public function destroy(Artikel $artikel)
    {
        if ($artikel->gambar) {
            Storage::disk('public')->delete($artikel->gambar);
        }
        $artikel->delete();
        return back()->with('success', 'Berhasil menghapus');
    }

public function show($slug)
{
    $artikel = Artikel::where('slug', $slug)->firstOrFail();
    $artikelTerkait = Artikel::where('kategori', $artikel->kategori)
        ->where('id', '!=', $artikel->id)
        ->latest()->take(3)->get();

    $kontak = Kontak::first(); // ambil data kontak pertama

    return view('pages.artikel-detail', compact('artikel', 'artikelTerkait', 'kontak'));
}

}
