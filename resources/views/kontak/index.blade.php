@extends('layouts.app')
@section('title', 'Kontak')
@section('content')

<form method="POST" action="{{ route('kontak.update') }}" enctype="multipart/form-data" class="max-w-xl mx-auto">
    @csrf

    <div class="mb-4">
        <label class="label">Nama Kontak</label>
        <input type="text" name="nama" class="input input-bordered w-full" value="{{ $kontak->nama ?? '' }}" required>
    </div>

        <div class="mb-4">
        <label class="label">Logo</label>
        <input type="file" name="logo" class="file-input file-input-bordered w-full" accept="image/*">
        @if ($kontak && $kontak->logo)
            <img src="{{ asset('storage/' . $kontak->logo) }}" alt="Logo" class="mt-2 h-20">
        @endif
    </div>
    <div class="mb-4">
        <label class="label">Email</label>
        <input type="email" name="email" class="input input-bordered w-full" value="{{ $kontak->email ?? '' }}">
    </div>

    <div class="mb-4">
        <label class="label">Telepon</label>
        <input type="text" name="telepon" class="input input-bordered w-full" value="{{ $kontak->telepon ?? '' }}">
    </div>

    <div class="mb-6">
        <label class="label">Alamat</label>
        <textarea name="alamat" class="textarea textarea-bordered w-full">{{ $kontak->alamat ?? '' }}</textarea>
    </div>

    <div class="text-right">
        <button class="btn btn-primary">
            {{ $kontak ? 'Update' : 'Simpan' }}
        </button>
    </div>
</form>

@endsection
