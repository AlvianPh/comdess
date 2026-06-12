@extends('layouts.app')

@section('title', 'Berita Acara Files')

@section('content')
<a href="{{ route('berita-file.create') }}" class="btn btn-primary mb-4">Upload File</a>

<table class="table w-full">
    <thead>
        <tr>
            <th>#</th>
            <th>Judul</th>
            <th>File</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $file)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $file->title }}</td>
            <td><a href="{{ asset('storage/' . $file->file) }}" target="_blank" class="text-blue-600 underline">Lihat File</a></td>
            <td>
                <form method="POST" action="{{ route('berita-file.destroy', $file->id) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-error" onclick="return confirm('Hapus file ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
