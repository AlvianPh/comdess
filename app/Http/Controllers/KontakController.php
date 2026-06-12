<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontak;

class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::first(); // hanya satu record
        return view('kontak.index', compact('kontak'));
    }

    public function create()
    {
        return view('kontak.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'nullable|email',
            'telepon' => 'nullable',
            'alamat' => 'nullable',
        ]);

        Kontak::create($request->all());

        return redirect()->route('kontak.index')->with('success', 'Kontak berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kontak = Kontak::findOrFail($id);
        return view('kontak.edit', compact('kontak'));
    }

public function update(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'email' => 'nullable|email',
        'telepon' => 'nullable|string|max:20',
        'alamat' => 'nullable|string',
        'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $kontak = Kontak::first() ?? new Kontak();
    $kontak->fill($request->except('logo'));

    if ($request->hasFile('logo')) {
        $path = $request->file('logo')->store('logo', 'public');
        $kontak->logo = $path;
    }

    $kontak->save();

    return back()->with('success', 'Kontak berhasil diperbarui.');
}

    public function destroy($id)
    {
        $kontak = Kontak::findOrFail($id);
        $kontak->delete();

        return redirect()->route('kontak.index')->with('success', 'Kontak berhasil dihapus.');
    }
}
