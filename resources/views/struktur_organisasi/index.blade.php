@extends('layouts.app')
@section('title', 'Struktur Organisasi')
@section('content')
<a href="{{ route('struktur-organisasi.create') }}" class="btn btn-primary mb-4">Tambah Struktur</a>

@if (session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

<table class="table w-full">
    <thead><tr><th>No</th><th>Gambar</th><th>Keterangan</th><th>Aksi</th></tr></thead>
    <tbody>
        @foreach($struktur as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td><img src="{{ asset('public/storage/' . $item->gambar) }}" class="w-32" /></td>
            <td>{{ $item->keterangan }}</td>
            <td>
                <a href="{{ route('struktur-organisasi.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('struktur-organisasi.destroy', $item->id) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-error">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
