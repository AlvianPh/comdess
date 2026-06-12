@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Sambutan</h1>

    @if (!$sambutan)
      <a href="{{ route('sambutan.create') }}" class="btn btn-primary">Tambah</a>
    @endif
  </div>

  @if ($sambutan)
    <div class="grid md:grid-cols-3 gap-6">

      <!-- Info Kepala Desa -->
      <div class="bg-white rounded-lg shadow p-6 text-center">
        <img src="{{ $sambutan->gambar ? asset('public/storage/' . $sambutan->gambar) : asset('img/default.png') }}"
             alt="{{ $sambutan->nama }}"
             class="w-32 h-32 mx-auto rounded-full object-cover mb-4 border" />
        <h3 class="text-lg font-semibold text-gray-900">{{ $sambutan->nama }}</h3>
        <p class="text-sm text-gray-600 capitalize">{{ $sambutan->jabatan }}</p>
        <p class="text-sm text-gray-500">{{ $sambutan->periode }}</p>
      </div>

      <!-- Isi Sambutan -->
      <div class="md:col-span-2 bg-white rounded-lg shadow p-6 text-gray-800 leading-relaxed text-justify space-y-4">
        {!! nl2br(e($sambutan->isi)) !!}

        <div class="flex gap-3 pt-4">
          <a href="{{ route('sambutan.edit', $sambutan->id) }}" class="btn btn-warning btn-sm">Edit</a>
          <form action="{{ route('sambutan.destroy', $sambutan->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-error btn-sm">Hapus</button>
          </form>
        </div>
      </div>

    </div>
  @else
    <div class="bg-yellow-100 text-yellow-800 p-4 rounded">
      Tidak ada data sambutan ditemukan.
    </div>
  @endif
</div>
@endsection
