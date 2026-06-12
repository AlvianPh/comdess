@extends('layouts.app')
@section('title', 'Edit Sejarah')
@section('content')
<form action="{{ route('sejarah-desa.update', $sejarah->id) }}" method="POST">
    @csrf @method('PUT')
    <label class="block mb-2">Konten Sejarah</label>
    <textarea name="konten" class="textarea textarea-bordered w-full" rows="10">{{ $sejarah->konten }}</textarea>
    <button class="btn btn-primary mt-4">Update</button>
</form>
@endsection
