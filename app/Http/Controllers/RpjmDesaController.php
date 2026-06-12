<?php

namespace App\Http\Controllers;

use App\Models\RpjmDesa;
use Illuminate\Http\Request;

class RpjmDesaController extends Controller
{
    public function index()
    {
        $rpjms = RpjmDesa::latest()->get();
        return view('rpjm.index', compact('rpjms'));
    }

    public function create()
    {
        return view('rpjm.create');
    }

public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'tahun_mulai' => 'required|integer|min:2000|max:2100',
        'tahun_selesai' => 'required|integer|min:2000|max:2100',
        'visi' => 'required|string',
        'misi' => 'required|string',
        'file' => 'nullable|mimes:pdf|max:2048',
    ]);

    $data = $request->only(['title', 'tahun_mulai', 'tahun_selesai', 'visi', 'misi']);

    if ($request->hasFile('file')) {
        $data['file'] = $request->file('file')->store('rpjm_files', 'public');
    }

    RpjmDesa::create($data);

    return redirect()->route('rpjm.index')->with('success', 'Data RPJM berhasil disimpan.');
}


    public function show($id)
    {
        $rpjm = RpjmDesa::with('programs')->findOrFail($id);
        return view('rpjm.show', compact('rpjm'));
    }

    public function destroy(RpjmDesa $rpjm)
    {
        if ($rpjm->file && \Storage::disk('public')->exists($rpjm->file)) {
            \Storage::disk('public')->delete($rpjm->file);
        }

        $rpjm->delete();

        return redirect()->route('rpjm.index')->with('success', 'RPJM berhasil dihapus.');
    }
}
