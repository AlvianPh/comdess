<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DemografiPenduduk;

class DemografiPendudukController extends Controller
{
    public function index()
    {
        $data = DemografiPenduduk::orderBy('id', 'desc')->get();
        return view('demografi.index', compact('data'));
    }

    public function create()
    {
        return view('demografi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'total_penduduk' => 'required|integer',
            'jumlah_laki_laki' => 'required|integer',
            'jumlah_perempuan' => 'required|integer',
            'jumlah_kk' => 'required|integer'
        ]);

        DemografiPenduduk::create($request->all());

        return redirect()->route('demografi.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $item = DemografiPenduduk::findOrFail($id);
        return view('demografi.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'total_penduduk' => 'required|integer',
            'jumlah_laki_laki' => 'required|integer',
            'jumlah_perempuan' => 'required|integer',
            'jumlah_kk' => 'required|integer'
        ]);

        $item = DemografiPenduduk::findOrFail($id);
        $item->update($request->all());

        return redirect()->route('demografi.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        DemografiPenduduk::findOrFail($id)->delete();
        return redirect()->route('demografi.index')->with('success', 'Data berhasil dihapus');
    }
}