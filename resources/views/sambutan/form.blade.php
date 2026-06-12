@csrf
<div class="space-y-4">
  <input name="nama" class="input input-bordered w-full" placeholder="Nama" value="{{ old('nama', $sambutan->nama ?? '') }}" required>
  <input name="jabatan" class="input input-bordered w-full" placeholder="Jabatan" value="{{ old('jabatan', $sambutan->jabatan ?? '') }}" required>
  <input name="periode" class="input input-bordered w-full" placeholder="Periode" value="{{ old('periode', $sambutan->periode ?? '') }}" required>
  <input type="file" name="gambar" class="file-input file-input-bordered w-full">
  <textarea name="isi" class="textarea textarea-bordered w-full" rows="6" placeholder="Isi sambutan" required>{{ old('isi', $sambutan->isi ?? '') }}</textarea>
</div>
<button class="btn btn-primary mt-4" type="submit">Simpan</button>
