@extends('layouts.app')
@section('title', 'Demografi Penduduk')
@section('content')

<a href="{{ route('demografi.create') }}" class="btn btn-primary mb-4">Tambah Demografi</a>

<table class="table w-full">
    <thead>
        <tr>
            <th>#</th>
            <th>Total Penduduk</th>
            <th>Laki-laki</th>
            <th>Perempuan</th>
            <th>Jumlah KK</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ number_format($item->total_penduduk) }} Jiwa</td>
            <td>{{ number_format($item->jumlah_laki_laki) }} Jiwa</td>
            <td>{{ number_format($item->jumlah_perempuan) }} Jiwa</td>
            <td>{{ number_format($item->jumlah_kk) }} KK</td>
            <td class="flex gap-2">
                <a href="{{ route('demografi.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form method="POST" action="{{ route('demografi.destroy', $item->id) }}" onsubmit="return confirm('Yakin ingin menghapus?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-error btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
