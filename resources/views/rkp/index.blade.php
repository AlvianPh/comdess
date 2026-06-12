@extends('layouts.app')
@section('title', 'RKP Desa')
@section('content')

<a href="{{ route('rkp.create') }}" class="btn btn-primary mb-4">Tambah RKP</a>

<table class="table w-full">
    <thead>
        <tr>
            <th>#</th>
            <th>Program</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rkps as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->program }}</td>
            <td class="flex gap-1">
                <a href="{{ route('rkp.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('rkp.destroy', $item->id) }}" onsubmit="return confirm('Yakin?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-error">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
