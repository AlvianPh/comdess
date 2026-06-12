<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SejarahDesa;

class SejarahDesaController extends Controller
{
    public function index()
    {
        $sejarah = SejarahDesa::all();
        return view('sejarah_desa.index', compact('sejarah'));
    }

    public function create()
    {
        return view('sejarah_desa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'konten' => 'required|string',
        ]);

        SejarahDesa::create([
            'konten' => $request->konten,
        ]);

        return redirect()->route('sejarah-desa.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show($id)
    {
        return redirect()->route('sejarah-desa.index');
    }

    public function edit($id)
    {
        $sejarah = SejarahDesa::findOrFail($id);
        return view('sejarah_desa.edit', compact('sejarah'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'konten' => 'required|string',
        ]);

        $sejarah = SejarahDesa::findOrFail($id);
        $sejarah->update([
            'konten' => $request->konten,
        ]);

        return redirect()->route('sejarah-desa.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $sejarah = SejarahDesa::findOrFail($id);
        $sejarah->delete();

        return redirect()->route('sejarah-desa.index')->with('success', 'Data berhasil dihapus.');
    }
}
