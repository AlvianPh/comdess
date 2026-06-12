@extends('layouts.app')
@section('title', 'Edit Visi Misi')
@section('content')
<form action="{{ route('visi-misi.update', $visi->id) }}" method="POST">
    @csrf @method('PUT')
    <label class="block mb-2">Tipe</label>
    <select name="tipe" class="select select-bordered w-full mb-4">
        <option value="visi" {{ $visi->type == 'visi' ? 'selected' : '' }}>Visi</option>
        <option value="misi" {{ $visi->type == 'misi' ? 'selected' : '' }}>Misi</option>
    </select>

    <label class="block mb-2">Konten Visi & Misi</label>
    <textarea name="konten" class="textarea textarea-bordered w-full" rows="10">{{ $visi->konten }}</textarea>
    <button class="btn btn-success mt-4">Update</button>
</form>

@endsection
