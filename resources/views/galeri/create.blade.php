@extends('layouts.app')
@section('title', 'Tambah Galeri')
@section('content')
<form action="{{ route('galeri.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label class="block mb-2">Judul Galeri</label>
    <input type="text" name="judul" class="input input-bordered w-full mb-4" required>

    <label class="block mb-2">Upload Gambar</label>
    <input type="file" name="gambar[]" class="file-input file-input-bordered w-full mb-4" multiple required>

    <button class="btn btn-success">Simpan</button>
</form>
@endsection
