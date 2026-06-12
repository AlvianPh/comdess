@extends('layouts.app')
@section('title', 'Galeri')
@section('content')

<a href="{{ route('galeri.create') }}" class="btn btn-primary mb-4">Tambah Galeri</a>

@if (session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

<table class="table w-full">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <!-- <th>Jumlah Gambar</th> -->
            <th>Preview</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($galeri as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->judul }}</td>
            <!-- <td>{{ $item->foto->count() }}</td> -->
            <td class="flex gap-2">
                @foreach ($item->foto->take(3) as $foto)
                    <img src="{{ asset('storage/' . $foto->path) }}" class="w-16 h-16 object-cover rounded" />
                @endforeach
            </td>
            <td class="space-x-1">
                <a href="{{ route('galeri.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('galeri.destroy', $item->id) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-error">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
