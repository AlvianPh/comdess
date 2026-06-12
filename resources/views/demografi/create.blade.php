@extends('layouts.app')
@section('title', 'Tambah Demografi')
@section('content')

<form action="{{ route('demografi.store') }}" method="POST">
    @csrf

    <label class="block mb-2">Jumlah Laki-laki</label>
    <input type="number" name="jumlah_laki_laki" id="laki" class="input input-bordered w-full mb-4" required>

    <label class="block mb-2">Jumlah Perempuan</label>
    <input type="number" name="jumlah_perempuan" id="perempuan" class="input input-bordered w-full mb-4" required>

    <label class="block mb-2">Jumlah KK</label>
    <input type="number" name="jumlah_kk" class="input input-bordered w-full mb-4" required>

    <label class="block mb-2">Total Penduduk</label>
    <input type="number" name="total_penduduk" id="total" class="input input-bordered w-full mb-4 bg-gray-100" readonly required>

    <button class="btn btn-success">Simpan</button>
</form>

<script>
    const laki = document.getElementById('laki');
    const perempuan = document.getElementById('perempuan');
    const total = document.getElementById('total');

    function hitungTotal() {
        const l = parseInt(laki.value) || 0;
        const p = parseInt(perempuan.value) || 0;
        total.value = l + p;
    }

    laki.addEventListener('input', hitungTotal);
    perempuan.addEventListener('input', hitungTotal);
</script>

@endsection
