@extends('layouts.app')
@section('title', 'RPJM Desa')
@section('content')

<a href="{{ route('rpjm.create') }}" class="btn btn-primary mb-4">Tambah RPJM</a>

<table class="table w-full">
    <thead>
        <tr>
            <th>No</th>
            <th>Periode</th>
            <th>Visi</th>
            <th>Misi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rpjms as $rpjm)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $rpjm->tahun_mulai }} - {{ $rpjm->tahun_selesai }}</td>
            <td>{!! Str::limit(strip_tags($rpjm->visi), 60) !!}</td>
            <td>{!! Str::limit(strip_tags($rpjm->misi), 60) !!}</td>
            <td class="flex gap-2">
                <!-- <a href="{{ route('rpjm.edit', $rpjm->id) }}" class="btn btn-sm btn-warning">Edit</a> -->
                <a href="{{ route('rpjm.show', $rpjm->id) }}" class="btn btn-sm btn-info">Program</a>
                <form method="POST" action="{{ route('rpjm.destroy', $rpjm->id) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-error">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
