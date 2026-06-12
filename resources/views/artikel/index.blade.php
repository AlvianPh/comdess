@extends('layouts.app')

@section('title', 'Artikel')

@section('content')

<a href="{{ route('artikel.create') }}" class="btn btn-primary mb-4">Tambah Artikel</a>

<table class="table w-full">
    <thead>
        <tr>
            <th>#</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                <a href="{{ route('artikel.show', $item->slug) }}" class="text-blue-500">
                    {{ $item->judul }}
                </a>
            </td>
            <td>
                <span class="badge badge-outline">{{ ucfirst($item->kategori ?? '-') }}</span>
            </td>
            <td>{{ $item->tanggal_formatted }}</td>
            <td class="flex gap-2">
                <a href="{{ route('artikel.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('artikel.destroy', $item->id) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-error" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
