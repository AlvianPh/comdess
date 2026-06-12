@extends('layouts.app')
@section('title', 'Tambah Pendapatan')
@section('content')

<form method="POST" action="{{ route('pendapatan.store') }}">
    @csrf

    <input type="number" name="tahun" class="input input-bordered w-full mb-4" placeholder="Tahun" required>
    <input type="text" name="sumber" class="input input-bordered w-full mb-4" placeholder="Sumber Pendapatan" required>
    <input type="number" name="jumlah" class="input input-bordered w-full mb-4" placeholder="Jumlah (Rp)" required>
    <textarea name="keterangan" class="textarea textarea-bordered w-full mb-4" placeholder="Keterangan (opsional)"></textarea>

    <button class="btn btn-primary">Simpan</button>
</form>

@endsection
