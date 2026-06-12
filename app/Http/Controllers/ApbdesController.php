<?php

namespace App\Http\Controllers;

use App\Models\Apbdes;
use Illuminate\Http\Request;

class ApbdesController extends Controller
{
    public function index()
    {
        $data = Apbdes::all();
        return view('apbdes.index', compact('data'));
    }

    public function create()
    {
        return view('apbdes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
            'jenis' => 'required|in:Pendapatan,Belanja,Pembiayaan',
            'listbidang' => 'required|in:Bidang pemerintahan desa,Bidang pembinaan kemasyarakatan,Bidang pembangunan desa,Bidang pemberdayaan masyarakat,Bidang penanggulangan bencana, keadaan darurat dan mendesak',
            'uraian' => 'required',
            'subbidang' => 'required',
              'kegiatan' => 'required',
            'anggaran' => 'required|numeric',
            'realisasi' => 'nullable|numeric',
            'kode' => 'nullable',
            'sumber_dana' => 'nullable'
        ]);

        Apbdes::create($request->all());
        return redirect()->route('apbdes.index')->with('success', 'Data berhasil ditambahkan');
    }

public function edit(Apbdes $apbdes)
{
    return view('apbdes.edit', compact('apbdes'));
}

    public function update(Request $request, Apbdes $apbdes)
    {
        $request->validate([
             'tahun' => 'required|integer|min:2000|max:2100',
            'jenis' => 'required|in:Pendapatan,Belanja,Pembiayaan',
            'listbidang' => 'required|in:Bidang pemerintahan desa,Bidang pembinaan kemasyarakatan,Bidang pembangunan desa,Bidang pemberdayaan masyarakat,Bidang penanggulangan bencana, keadaan darurat dan mendesak',
            'uraian' => 'required',
            'subbidang' => 'required',
              'kegiatan' => 'required',
            'anggaran' => 'required|numeric',
            'realisasi' => 'nullable|numeric',
            'kode' => 'nullable',
            'sumber_dana' => 'nullable'
        ]);

        $apbdes->update($request->all());
        return redirect()->route('apbdes.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Apbdes $apbdes)
    {
        $apbdes->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }
}
