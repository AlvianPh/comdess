<?php

// app/Http/Controllers/PendapatanController.php

namespace App\Http\Controllers;

use App\Models\Pendapatan;
use Illuminate\Http\Request;

class PendapatanController extends Controller
{
    public function index()
    {
        $data = Pendapatan::orderBy('tahun', 'desc')->get();
        return view('pendapatan.index', compact('data'));
    }

    public function create()
    {
        return view('pendapatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
            'sumber' => 'required',
            'jumlah' => 'required|numeric',
            'keterangan' => 'nullable'
        ]);

        Pendapatan::create($request->all());
        return redirect()->route('pendapatan.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Pendapatan $pendapatan)
    {
        return view('pendapatan.edit', compact('pendapatan'));
    }

    public function update(Request $request, Pendapatan $pendapatan)
    {
        $request->validate([
            'tahun' => 'required|integer|min:2000|max:2100',
            'sumber' => 'required',
            'jumlah' => 'required|numeric',
            'keterangan' => 'nullable'
        ]);

        $pendapatan->update($request->all());
        return redirect()->route('pendapatan.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Pendapatan $pendapatan)
    {
        $pendapatan->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }
}
