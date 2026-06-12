@extends('layouts.app')
@section('title', 'Edit Pendapatan')
@section('content')

<form method="POST" action="{{ route('pendapatan.update', $pendapatan->id) }}">
    @csrf @method('PUT')

    <input type="number" name="tahun" value="{{ $pendapatan->tahun }}" class="input input-bordered w-full mb-4" required>
    <input type="text" name="sumber" value="{{ $pendapatan->sumber }}" class="input input-bordered w-full mb-4" required>
    <input type="number" name="jumlah" value="{{ $pendapatan->jumlah }}" class="input input-bordered w-full mb-4" required>
    <textarea name="keterangan" class="textarea textarea-bordered w-full mb-4">{{ $pendapatan->keterangan }}</textarea>

    <button class="btn btn-primary">Update</button>
</form>

@endsection
