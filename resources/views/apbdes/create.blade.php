@extends('layouts.app')
@section('title', isset($apbdes) ? 'Edit APBDes' : 'Tambah APBDes')
@section('content')

<h2 class="text-2xl font-bold mb-4">
    {{ isset($apbdes) ? 'Edit Data APBDes' : 'Tambah Data APBDes' }}
</h2>

<form method="POST" action="{{ isset($apbdes) ? route('apbdes.update', $apbdes->id) : route('apbdes.store') }}">
    @csrf
    @if(isset($apbdes)) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block mb-1 font-semibold">Tahun Anggaran</label>
            <input type="number" name="tahun" class="input input-bordered w-full"
                value="{{ old('tahun', $apbdes->tahun ?? '') }}" placeholder="Contoh: 2025" required>
        </div>

        <div>
            <label class="block mb-1 font-semibold">Jenis</label>
            <select name="jenis" class="select select-bordered w-full" required>
                <option value="">-- Pilih Jenis --</option>
                @foreach(['Pendapatan','Belanja','Pembiayaan'] as $jenis)
                    <option value="{{ $jenis }}" {{ (old('jenis', $apbdes->jenis ?? '') == $jenis) ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>
                @endforeach
            </select>
        </div>
	
        <div>
            <label class="block mb-1 font-semibold">Kode Rekening</label>
            <input type="text" name="kode" class="input input-bordered w-full"
                value="{{ old('kode', $apbdes->kode ?? '') }}" placeholder="Contoh: 1.2.3">
        </div>

        <div>
            <label class="block mb-1 font-semibold">Sumber Dana</label>
            <input type="text" name="sumber_dana" class="input input-bordered w-full"
                value="{{ old('sumber_dana', $apbdes->sumber_dana ?? '') }}" placeholder="Contoh: Dana Desa, ADD">
        </div>
    </div>
   <div class="mt-4">
        <label class="block mb-1 font-semibold">Kegiatan</label>
        <input type="text" name="kegiatan" class="input input-bordered w-full"
            value="{{ old('kegiatan', $apbdes->kegiatan?? '') }}" placeholder="Contoh: Pembangunan Jalan Dusun" required>
    </div>
    <div class="mt-4">
        <label class="block mb-1 font-semibold">Uraian Kegiatan</label>
        <input type="text" name="uraian" class="input input-bordered w-full"
            value="{{ old('uraian', $apbdes->uraian ?? '') }}" placeholder="Contoh: Pembangunan Jalan Dusun" required>
    </div>
  
          <div>
            <label class="block mb-1 font-semibold"> Bidang</label>
            <select name="listbidang" class="select select-bordered w-full" required>
                <option value="">-- Pilih--</option>
@foreach([
    'Bidang pemerintahan desa',
    'Bidang pembinaan kemasyarakatan',
    'Bidang pembangunan desa',
    'Bidang pemberdayaan masyarakat',
    'Bidang penanggulangan bencana, keadaan darurat dan mendesak'
] as $listbidang)
                    <option value="{{ $listbidang}}" {{ (old('listbidang', $apbdes->listbidang?? '') == $listbidang) ? 'selected' : '' }}>
                        {{ $listbidang }}
                    </option>
                @endforeach
            </select>
        </div>
     <div class="mt-4">
        <label class="block mb-1 font-semibold">Sub Bidang</label>
        <input type="text" name="subbidang" class="input input-bordered w-full"
            value="{{ old('subbidang', $apbdes->subbidang?? '') }}" placeholder="Sub Bidang" required>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
        <div>
            <label class="block mb-1 font-semibold">Anggaran (Rp)</label>
            <input type="number" step="0.01" name="anggaran" class="input input-bordered w-full"
                value="{{ old('anggaran', $apbdes->anggaran ?? '') }}" placeholder="Contoh: 10000000" required>
        </div>

        <div>
            <label class="block mb-1 font-semibold">Realisasi (Rp)</label>
            <input type="number" step="0.01" name="realisasi" class="input input-bordered w-full"
                value="{{ old('realisasi', $apbdes->realisasi ?? 0) }}" placeholder="Contoh: 8000000">
        </div>
    </div>

    <button class="btn btn-primary mt-6">{{ isset($apbdes) ? 'Update' : 'Simpan' }}</button>
</form>

@endsection
