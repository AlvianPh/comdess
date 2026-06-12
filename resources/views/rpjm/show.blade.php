@extends('layouts.app')
@section('title', 'Detail RPJM Desa')
@section('content')

@if (session('success'))
<div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

<h2 class="text-xl font-bold mb-4">Detail RPJM Desa</h2>

<div class="mb-6 space-y-2">
    <p><strong>Periode:</strong> {{ $rpjm->tahun_mulai }} - {{ $rpjm->tahun_selesai }}</p>
    <p><strong>Visi:</strong> {{ $rpjm->visi }}</p>
    <p><strong>Misi:</strong> {{ $rpjm->misi }}</p>
</div>

<hr class="my-6" />

<h2 class="text-lg font-bold mb-4">Tambah Program Baru</h2>

<form method="POST" action="{{ route('rpjm-program.store') }}">
    @csrf
    <input type="hidden" name="rpjm_id" value="{{ $rpjm->id }}">
    <div class="grid grid-cols-2 gap-4">

        <div>
            <select name="listbidang" class="select select-bordered w-full" required>
                <option value="">-- Pilih Bidang --</option>
                @foreach([
                    'Bidang pemerintahan desa',
                    'Bidang pembinaan kemasyarakatan',
                    'Bidang pembangunan desa',
                    'Bidang pemberdayaan masyarakat',
                    'Bidang penanggulangan bencana, keadaan darurat dan mendesak'
                ] as $listbidang)
                    <option value="{{ $listbidang }}"
                        {{ old('listbidang', $rkp->listbidang ?? '') == $listbidang ? 'selected' : '' }}>
                        {{ $listbidang }}
                    </option>
                @endforeach
            </select>
        </div>

        <input type="text" name="program" class="input input-bordered w-full" placeholder="Program" required>

        <div>
            <input type="number" name="periode" class="input input-bordered w-full"
                value="{{ old('periode', $rkp->periode ?? '') }}" placeholder="Contoh Periode: 2025">
        </div>

        <input type="text" name="kegiatan" class="input input-bordered w-full" placeholder="Kegiatan" required>
        <input type="text" name="lokasi" class="input input-bordered w-full" placeholder="Lokasi">
        <input type="text" name="sasaran" class="input input-bordered w-full" placeholder="Sasaran">
        <input type="text" name="volume" class="input input-bordered w-full" placeholder="Volume">
        <input type="text" name="satuan" class="input input-bordered w-full" placeholder="Satuan">
        <input type="text" name="waktu" class="input input-bordered w-full" placeholder="Waktu pelaksanaan">
        <input type="text" name="pagu" class="input input-bordered w-full" placeholder="Pagu (Rp)">
        <input type="text" name="sumber_dana" class="input input-bordered w-full" placeholder="Sumber Dana">
        <input type="text" name="pelaksana" class="input input-bordered w-full" placeholder="Pola pelaksanaan">
    </div>

    <button class="btn btn-primary mt-4">Simpan Program</button>
</form>

<hr class="my-6" />

<h2 class="text-lg font-bold mb-4">Daftar Program RPJM</h2>

<table class="table w-full">
    <thead>
        <tr>
            <th>#</th>
            <th>Bidang</th>
            <th>Program</th>
            <th>Kegiatan</th>
            <th>Pagu</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($rpjm->programs as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->bidang }}</td>
            <td>{{ $item->program }}</td>
            <td>{{ $item->kegiatan }}</td>
            <td>Rp{{ number_format($item->pagu, 0, ',', '.') }}</td>
            <td>
                <form method="POST" action="{{ route('rpjm-program.destroy', $item->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-error"
                        onclick="return confirm('Yakin ingin menghapus program ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">Belum ada program</td></tr>
        @endforelse
    </tbody>
</table>

<a href="{{ route('rpjm.index') }}" class="btn btn-secondary mt-6">← Kembali</a>

@endsection
