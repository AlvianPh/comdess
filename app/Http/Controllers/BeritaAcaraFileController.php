<?php

namespace App\Http\Controllers;

use App\Models\BeritaAcaraFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaAcaraFileController extends Controller
{
    public function index()
    {
        $data = BeritaAcaraFile::latest()->get();
        return view('berita-file.index', compact('data'));
    }

    public function create()
    {
        return view('berita-file.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx'
        ]);

        $path = $request->file('file')->store('berita-file', 'public');

        BeritaAcaraFile::create([
            'title' => $request->title,
            'file' => $path
        ]);

        return redirect()->route('berita-file.index')->with('success', 'File berhasil diupload');
    }

    public function destroy(BeritaAcaraFile $berita_file)
    {
        Storage::disk('public')->delete($berita_file->file);
        $berita_file->delete();

        return back()->with('success', 'File berhasil dihapus');
    }
}
