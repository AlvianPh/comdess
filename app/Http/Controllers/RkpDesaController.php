<?php

namespace App\Http\Controllers;

use App\Models\RkpDesa;
use Illuminate\Http\Request;

class RkpDesaController extends Controller
{
    public function index()
    {
        $rkps = RkpDesa::latest()->get();
        return view('rkp.index', compact('rkps'));
    }

    public function create()
    {
        return view('rkp.create');
    }

  public function store(Request $request)
{
    $request->validate([
        'tahun' => 'nullable|integer|min:2000|max:2100',
        'bidang' => 'nullable',
        'program' => 'required',
        'listbidang' => 'required|in:Bidang pemerintahan desa,Bidang pembinaan kemasyarakatan,Bidang pembangunan desa,Bidang pemberdayaan masyarakat,Bidang penanggulangan bencana, keadaan darurat dan mendesak',
        'kegiatan' => 'nullable',
        'file' => 'nullable|mimes:pdf|max:20480'
    ]);

    $data = $request->all();

    if ($request->hasFile('file')) {
        $data['file'] = $request->file('file')->store('rkp', 'public');
    }

    RkpDesa::create($data);
    return redirect()->route('rkp.index')->with('success', 'Berhasil menambahkan data');
}

    public function edit(RkpDesa $rkp)
    {
        return view('rkp.edit', compact('rkp'));
    }

   public function update(Request $request, RkpDesa $rkp)
{
    $request->validate([
        'tahun' => 'nullable|integer|min:2000|max:2100',
        'bidang' => 'nullable',
        'listbidang' => 'required|in:Bidang pemerintahan desa,Bidang pembinaan kemasyarakatan,Bidang pembangunan desa,Bidang pemberdayaan masyarakat,Bidang penanggulangan bencana, keadaan darurat dan mendesak',
        'program' => 'required',
        'kegiatan' => 'nullable',
        'file' => 'nullable|mimes:pdf|max:20480'
    ]);

    $data = $request->all();

    if ($request->hasFile('file')) {
        if ($rkp->file && \Storage::disk('public')->exists($rkp->file)) {
            \Storage::disk('public')->delete($rkp->file);
        }
        $data['file'] = $request->file('file')->store('rkp', 'public');
    }

    $rkp->update($data);
    return redirect()->route('rkp.index')->with('success', 'Berhasil memperbarui data');
}

public function download($id)
{
    $rkp = RkpDesa::findOrFail($id);

    if (!$rkp->file || !\Storage::disk('public')->exists($rkp->file)) {
        abort(404, 'File tidak ditemukan');
    }

    $rkp->increment('unduh');

    return response()->download(storage_path("app/public/{$rkp->file}"));
}

    public function destroy(RkpDesa $rkp)
    {
        $rkp->delete();
        return back()->with('success', 'Berhasil menghapus data');
    }
}
