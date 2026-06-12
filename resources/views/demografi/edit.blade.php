@extends('layouts.app')
@section('title', 'Edit Demografi')
@section('content')

<form action="{{ route('demografi.update', $item->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label class="block mb-2">Jumlah Laki-laki</label>
    <input type="number" name="jumlah_laki_laki" id="laki" value="{{ old('jumlah_laki_laki', $item->jumlah_laki_laki) }}" class="input input-bordered w-full mb-4" required>

    <label class="block mb-2">Jumlah Perempuan</label>
    <input type="number" name="jumlah_perempuan" id="perempuan" value="{{ old('jumlah_perempuan', $item->jumlah_perempuan) }}" class="input input-bordered w-full mb-4" required>

    <label class="block mb-2">Jumlah KK</label>
    <input type="number" name="jumlah_kk" value="{{ old('jumlah_kk', $item->jumlah_kk) }}" class="input input-bordered w-full mb-4" required>

    <label class="block mb-2">Total Penduduk</label>
    <input type="number" name="total_penduduk" id="total" value="{{ old('total_penduduk', $item->total_penduduk) }}" class="input input-bordered w-full mb-4 bg-gray-100" readonly required>

    <button class="btn btn-success">Update</button>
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

    // Hitung total saat halaman dimuat pertama kali
    window.addEventListener('DOMContentLoaded', hitungTotal);
</script>

@endsection