<form method="POST"
      action="{{ isset($artikel) ? route('artikel.update', $artikel->id) : route('artikel.store') }}"
      enctype="multipart/form-data" class="space-y-4">
    @csrf
    @if(isset($artikel)) @method('PUT') @endif

    <input type="text" name="judul" class="input input-bordered w-full"
           value="{{ old('judul', $artikel->judul ?? '') }}" required placeholder="Judul Artikel">

    <input type="date" name="tanggal" class="input input-bordered w-full"
           value="{{ old('tanggal', $artikel->tanggal ?? date('Y-m-d')) }}">

    <input type="file" name="gambar" class="file-input file-input-bordered w-full">
    @if(isset($artikel) && $artikel->gambar)
        <img src="{{ asset('public/storage/' . $artikel->gambar) }}" class="w-40 mt-2 rounded border">
    @endif

    <select name="kategori" class="select select-bordered w-full" required>
        <option value="">Pilih Kategori</option>
        @foreach(['pembangunan', 'sosial', 'ekonomi', 'budaya'] as $kategori)
            <option value="{{ $kategori }}"
                @selected(old('kategori', $artikel->kategori ?? '') === $kategori)>
                {{ ucfirst($kategori) }}
            </option>
        @endforeach
    </select>

    <textarea name="isi" class="textarea textarea-bordered w-full" rows="8"
              placeholder="Isi artikel">{{ old('isi', $artikel->isi ?? '') }}</textarea>

    <h4 class="font-bold mt-4 mb-2">SEO</h4>
    <input type="text" name="seo_title" class="input input-bordered w-full mb-2"
           placeholder="SEO Title" value="{{ old('seo_title', $artikel->seo_title ?? '') }}">
    <input type="text" name="seo_keywords" class="input input-bordered w-full mb-2"
           placeholder="SEO Keywords" value="{{ old('seo_keywords', $artikel->seo_keywords ?? '') }}">
    <textarea name="seo_description" class="textarea textarea-bordered w-full mb-2" rows="3"
              placeholder="SEO Description">{{ old('seo_description', $artikel->seo_description ?? '') }}</textarea>

    <button class="btn btn-primary">{{ isset($artikel) ? 'Update' : 'Simpan' }}</button>
</form>
