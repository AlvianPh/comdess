<?php

namespace App\Http\Controllers;

use App\Models\Sambutan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SambutanController extends Controller
{
    public function index()
    {
        $sambutan = Sambutan::first();
        return view('sambutan.index', compact('sambutan'));
    }

    public function create()
    {
        return view('sambutan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string',
            'jabatan' => 'required|string',
            'periode' => 'required|string',
            'gambar' => 'nullable|image',
            'isi' => 'required|string',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('sambutan', 'public');
        }

        Sambutan::create($data);
        return redirect()->route('sambutan.index')->with('success', 'Data sambutan berhasil disimpan.');
    }

    public function edit(Sambutan $sambutan)
    {
        return view('sambutan.edit', compact('sambutan'));
    }

    public function update(Request $request, Sambutan $sambutan)
    {
        $data = $request->validate([
            'nama' => 'required|string',
            'jabatan' => 'required|string',
            'periode' => 'required|string',
            'gambar' => 'nullable|image',
            'isi' => 'required|string',
        ]);

        if ($request->hasFile('gambar')) {
            if ($sambutan->gambar) {
                Storage::disk('public')->delete($sambutan->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('sambutan', 'public');
        }

        $sambutan->update($data);
        return redirect()->route('sambutan.index')->with('success', 'Data sambutan berhasil diperbarui.');
    }

    public function destroy(Sambutan $sambutan)
    {
        if ($sambutan->gambar) {
            Storage::disk('public')->delete($sambutan->gambar);
        }
        $sambutan->delete();
        return redirect()->back()->with('success', 'Data sambutan berhasil dihapus.');
    }
}
