@extends('layouts.app')
@section('title', 'Tambah Banner')
@section('content')

<form action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label class="block mb-2">Judul Banner</label>
    <input type="text" name="title" class="input input-bordered w-full mb-4" required>

    <label class="block mb-2">Upload Gambar</label>
    <input type="file" name="image" class="file-input file-input-bordered w-full mb-4" required>

    <button class="btn btn-success">Simpan</button>
</form>

@endsection
