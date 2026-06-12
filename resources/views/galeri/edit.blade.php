@extends('layouts.app')
@section('title', 'Edit Galeri')
@section('content')

<form action="{{ route('galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    <label class="block mb-2">Judul Galeri</label>
    <input type="text" name="judul" class="input input-bordered w-full mb-4" value="{{ $galeri->judul }}" required>

    <label class="block mb-2">Upload Gambar Baru</label>
    <input type="file" name="gambar[]" class="file-input file-input-bordered w-full mb-4" multiple>

    <h2 class="font-bold mt-6 mb-2">Gambar Saat Ini</h2>
    <p class="text-sm text-red-500 mb-2">Centang gambar yang ingin dihapus</p>
    <div class="flex flex-wrap gap-4">
        @foreach ($galeri->foto as $foto)
            <div class="relative">
                <img src="{{ asset('storage/' . $foto->path) }}" class="w-24 h-24 object-cover rounded" />
                <label class="absolute top-0 left-0">
                    <input type="checkbox" name="hapus_gambar[]" value="{{ $foto->id }}" class="checkbox checkbox-error" />
                </label>
            </div>
        @endforeach
    </div>

    <button class="btn btn-primary mt-6">Update</button>
</form>

@endsection
