@extends('layouts.app')
@section('title', 'Visi & Misi')
@section('content')
    <a href="{{ route('visi-misi.create') }}" class="btn btn-primary mb-4">Tambah Visi Misi</a>
    <table class="table w-full">
        <thead>
            <tr>
                <th>No</th>
                <th>Konten</th>
                <th>Tipe</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($visi as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{!! Str::limit(strip_tags($item->konten), 100) !!}</td>
                    <td>{{ ucfirst($item->tipe) }}</td>

                    <td>
                        <a href="{{ route('visi-misi.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('visi-misi.destroy', $item->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-error">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
