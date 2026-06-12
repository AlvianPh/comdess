@extends('layouts.app')
@section('title', 'Edit Struktur Organisasi')
@section('content')
<form action="{{ route('struktur-organisasi.update', $struktur->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label class="block mb-2">Nama</label>
    <input type="text" name="nama" class="input input-bordered w-full mb-4" value="{{ $struktur->nama }}" required>

    <label class="block mb-2">Jabatan</label>
    <input type="text" name="jabatan" class="input input-bordered w-full mb-4" value="{{ $struktur->jabatan ?? '' }}" required>

    <p class="mb-2">Gambar Saat Ini:</p>
    <img src="{{ asset('storage/' . $struktur->gambar) }}" class="w-32 mb-4" />

    <label class="block mb-2">Ganti Gambar (jika perlu)</label>
    <input type="file" name="gambar" class="file-input file-input-bordered w-full mb-4" />

    <label class="block mb-2">Keterangan</label>
    <textarea name="keterangan" class="textarea textarea-bordered w-full" rows="5">{{ $struktur->keterangan }}</textarea>

    <button class="btn btn-primary mt-4">Update</button>
</form>
@endsection
