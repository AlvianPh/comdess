<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StrukturOrganisasi;

class StrukturOrganisasiController extends Controller
{
    public function index()
    {
        $struktur = StrukturOrganisasi::all();
        return view('struktur_organisasi.index', compact('struktur'));
    }

    public function create()
    {
        return view('struktur_organisasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'gambar' => 'required|image|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $path = $request->file('gambar')->store('struktur', 'public');

        StrukturOrganisasi::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'gambar' => $path,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('struktur-organisasi.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $struktur = StrukturOrganisasi::findOrFail($id);
        return view('struktur_organisasi.edit', compact('struktur'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'gambar' => 'nullable|image|max:2048',
            'keterangan' => 'nullable|string',
        ]);

        $struktur = StrukturOrganisasi::findOrFail($id);

        $data = [
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'keterangan' => $request->keterangan,
        ];

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('struktur', 'public');
        }

        $struktur->update($data);

        return redirect()->route('struktur-organisasi.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        StrukturOrganisasi::findOrFail($id)->delete();
        return redirect()->route('struktur-organisasi.index')->with('success', 'Data berhasil dihapus.');
    }
}
