<?php

namespace App\Http\Controllers;

use App\Models\RpjmProgram;
use Illuminate\Http\Request;

class RpjmProgramController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'rpjm_id' => 'required|exists:rpjm_desas,id',
            'program' => 'required',
               'listbidang' => 'required|in:Bidang pemerintahan desa,Bidang pembinaan kemasyarakatan,Bidang pembangunan desa,Bidang pemberdayaan masyarakat,Bidang penanggulangan bencana, keadaan darurat dan mendesak',
            'periode' => 'required',
            'kegiatan' => 'required',
            'lokasi' => 'nullable',
            'sasaran' => 'nullable',
            'volume' => 'nullable',
            'satuan' => 'nullable',
            'waktu' => 'nullable',
            'pagu' => 'nullable|numeric',
            'sumber_dana' => 'nullable',
            'pelaksana' => 'nullable',
        ]);
$validated['bidang'] = $validated['listbidang'];

        RpjmProgram::create($validated);
        return back()->with('success', 'Program berhasil ditambahkan.');
    }

    public function destroy(RpjmProgram $rpjmProgram)
    {
        $rpjmProgram->delete();
        return back()->with('success', 'Program dihapus.');
    }
}
