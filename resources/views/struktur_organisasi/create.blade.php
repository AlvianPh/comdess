@extends('layouts.app')
@section('title', 'Tambah Struktur Organisasi')
@section('content')
<form action="{{ route('struktur-organisasi.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label class="block mb-2">Nama</label>
    <input type="text" name="nama" class="input input-bordered w-full mb-4" placeholder="Nama" required>

    <label class="block mb-2">Jabatan</label>
    <input type="text" name="jabatan" class="input input-bordered w-full mb-4" placeholder="Jabatan" required>

    <label class="block mb-2">Upload Gambar</label>
    <input type="file" name="gambar" class="file-input file-input-bordered w-full mb-4" />

    <label class="block mb-2">Keterangan</label>
    <textarea name="keterangan" class="textarea textarea-bordered w-full" rows="5"></textarea>

    <button class="btn btn-success mt-4">Simpan</button>
</form>
@endsection
