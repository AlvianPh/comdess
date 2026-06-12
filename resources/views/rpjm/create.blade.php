@extends('layouts.app')
@section('title', 'Tambah RPJM Desa')
@section('content')

<form action="{{ route('rpjm.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="title" class="input input-bordered mb-4 w-full" placeholder="Judul RPJM" required>

    <input type="number" name="tahun_mulai" min="2000" max="2100" class="input input-bordered mb-4 w-full" placeholder="Tahun Mulai" required>

    <input type="number" name="tahun_selesai" min="2000" max="2100" class="input input-bordered mb-4 w-full" placeholder="Tahun Selesai" required>

    <textarea name="visi" class="textarea textarea-bordered mb-4 w-full" placeholder="Visi RPJM" required></textarea>

    <textarea name="misi" class="textarea textarea-bordered mb-4 w-full" placeholder="Misi RPJM" required></textarea>

    <label class="label">Upload File (PDF)</label>
    <input type="file" name="file" accept="application/pdf" class="file-input file-input-bordered mb-4 w-full">

    <button class="btn btn-primary">Simpan</button>
</form>

@endsection
