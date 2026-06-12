@extends('layouts.app')
@section('title', 'Tambah Sejarah')
@section('content')
<form action="{{ route('sejarah-desa.store') }}" method="POST">
    @csrf
    <label class="block mb-2">Konten Sejarah</label>
    <textarea name="konten" class="textarea textarea-bordered w-full" rows="10"></textarea>
    <button class="btn btn-success mt-4">Simpan</button>
</form>
@endsection
