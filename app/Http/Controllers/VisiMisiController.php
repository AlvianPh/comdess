<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VisiMisi;

class VisiMisiController extends Controller
{
    public function index()
    {
        $visi = VisiMisi::all();
        return view('visi_misi.index', compact('visi'));
    }

    public function create()
    {
        return view('visi_misi.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'konten' => 'required|string',
        'tipe' => 'required|in:visi,misi',
    ]);

    VisiMisi::create($request->only('konten', 'tipe'));

    return redirect()->route('visi-misi.index')->with('success', 'Data berhasil ditambahkan');
}
    public function edit($id)
    {
        $visi = VisiMisi::findOrFail($id);
        return view('visi_misi.edit', compact('visi'));
    }

  public function update(Request $request, $id)
{
    $request->validate([
        'konten' => 'required|string',
        'tipe' => 'required|in:visi,misi',
    ]);

    $visi = VisiMisi::findOrFail($id);
    $visi->update($request->only('konten', 'tipe'));

    return redirect()->route('visi-misi.index')->with('success', 'Data berhasil diperbarui');
}

    public function destroy($id)
    {
        $visi = VisiMisi::findOrFail($id);
        $visi->delete();

        return redirect()->route('visi-misi.index')->with('success', 'Data berhasil dihapus');
    }

    public function show($id)
    {
        return redirect()->route('visi-misi.index');
    }
}
