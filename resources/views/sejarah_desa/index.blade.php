@extends('layouts.app')
@section('title', 'Sejarah Desa')
@section('content')
<a href="{{ route('sejarah-desa.create') }}" class="btn btn-primary mb-4">Tambah Sejarah</a>
<table class="table w-full">
    <thead><tr><th>No</th><th>Konten</th><th>Aksi</th></tr></thead>
    <tbody>
        @foreach($sejarah as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{!! Str::limit(strip_tags($item->konten), 100) !!}</td>
            <td>
                <a href="{{ route('sejarah-desa.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('sejarah-desa.destroy', $item->id) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-error">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
