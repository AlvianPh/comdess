@extends('layouts.app')
@section('title', 'Pendapatan Desa')
@section('content')

<a href="{{ route('pendapatan.create') }}" class="btn btn-primary mb-4">Tambah Pendapatan</a>

<table class="table w-full">
    <thead>
        <tr><th>#</th><th>Tahun</th><th>Sumber</th><th>Jumlah</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($data as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->tahun }}</td>
            <td>{{ $item->sumber }}</td>
            <td>Rp{{ number_format($item->jumlah, 0, ',', '.') }}</td>
            <td class="flex gap-2">
                <a href="{{ route('pendapatan.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form method="POST" action="{{ route('pendapatan.destroy', $item->id) }}" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-error btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
