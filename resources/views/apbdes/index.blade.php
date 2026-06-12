@extends('layouts.app')
@section('title', 'Data APBDes')
@section('content')

<a href="{{ route('apbdes.create') }}" class="btn btn-primary mb-4">Tambah APBDes</a>

<table class="table w-full">
    <thead>
        <tr><th>#</th><th>Tahun</th><th>Jenis</th><th>Uraian</th><th>Anggaran</th><th>Realisasi</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($data as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->tahun }}</td>
            <td>{{ $item->jenis }}</td>
            <td>{{ $item->uraian }}</td>
            <td>Rp{{ number_format($item->anggaran,0,',','.') }}</td>
            <td>Rp{{ number_format($item->realisasi,0,',','.') }}</td>
            <td class="flex gap-2">
                <a href="{{ route('apbdes.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form method="POST" action="{{ route('apbdes.destroy', $item->id) }}" onsubmit="return confirm('Yakin ingin menghapus?')">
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
