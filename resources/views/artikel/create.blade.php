@extends('layouts.app')

@section('title', isset($artikel) ? 'Edit Artikel' : 'Tambah Artikel')

@section('content')

<h1 class="text-2xl font-bold mb-6">
    {{ isset($artikel) ? 'Edit Artikel' : 'Tambah Artikel' }}
</h1>

<form method="POST"
      action="{{ isset($artikel) ? route('artikel.update', $artikel->id) : route('artikel.store') }}"
      enctype="multipart/form-data" class="space-y-4">
    @csrf
    @if(isset($artikel)) @method('PUT') @endif

    <div>
        <label class="font-semibold block mb-1">Judul Artikel</label>
        <input type="text" name="judul" class="input input-bordered w-full"
               value="{{ old('judul', $artikel->judul ?? '') }}" required>
    </div>

    <div>
        <label class="font-semibold block mb-1">Kategori</label>
        <select name="kategori" class="input input-bordered w-full" required>
            <option value="">Pilih Kategori</option>
            @foreach(['pembangunan', 'sosial', 'ekonomi', 'budaya'] as $kategori)
                <option value="{{ $kategori }}"
                    {{ old('kategori', $artikel->kategori ?? '') === $kategori ? 'selected' : '' }}>
                    {{ ucfirst($kategori) }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="font-semibold block mb-1">Tanggal</label>
        <input type="date" name="tanggal" class="input input-bordered w-full"
               value="{{ old('tanggal', $artikel->tanggal ?? date('Y-m-d')) }}">
    </div>

    <div>
        <label class="font-semibold block mb-1">Upload Gambar</label>
        <input type="file" name="gambar" class="file-input file-input-bordered w-full">
        @if(isset($artikel) && $artikel->gambar)
            <img src="{{ asset('storage/' . $artikel->gambar) }}"
                 class="w-40 mt-2 border rounded shadow-sm">
        @endif
    </div>

    <div>
        <label class="font-semibold block mb-1">Isi Artikel</label>
        <textarea name="isi" class="textarea textarea-bordered w-full" rows="8"
                  placeholder="Tulis isi lengkap artikel di sini...">{{ old('isi', $artikel->isi ?? '') }}</textarea>
    </div>

    <div class="mt-6">
        <h2 class="text-lg font-semibold mb-2">Optimasi SEO</h2>
        <div class="space-y-2">
            <input type="text" name="seo_title" class="input input-bordered w-full"
                   placeholder="SEO Title"
                   value="{{ old('seo_title', $artikel->seo_title ?? '') }}">

            <input type="text" name="seo_keywords" class="input input-bordered w-full"
                   placeholder="SEO Keywords (pisahkan dengan koma)"
                   value="{{ old('seo_keywords', $artikel->seo_keywords ?? '') }}">

            <textarea name="seo_description" class="textarea textarea-bordered w-full" rows="3"
                      placeholder="SEO Description (ringkasan isi artikel)">{{ old('seo_description', $artikel->seo_description ?? '') }}</textarea>
        </div>
    </div>

    <button class="btn btn-primary mt-4">
        {{ isset($artikel) ? 'Perbarui' : 'Simpan' }}
    </button>
</form>

@endsection
