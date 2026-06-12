@extends('layouts.app')
@section('title', 'Tambah Visi Misi')
@section('content')
<form action="{{ route('visi-misi.store') }}" method="POST">
    @csrf
    <label class="block mb-2">Tipe</label>
    <select name="tipe" class="select select-bordered w-full mb-4">
        <option value="visi">Visi</option>
        <option value="misi">Misi</option>
    </select>

    <label class="block mb-2">Konten Visi & Misi</label>
    <textarea name="konten" class="textarea textarea-bordered w-full" rows="10"></textarea>
    <button class="btn btn-success mt-4">Simpan</button>
</form>

@endsection
