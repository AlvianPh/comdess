<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <!-- Program (required) -->
    <div class="md:col-span-2">
        <label class="label">
            <span class="label-text font-semibold">Program <span class="text-red-600">*</span></span>
        </label>
        <input type="text" name="program" class="input input-bordered w-full"
            value="{{ old('program', $rkp->program ?? '') }}" placeholder="Masukkan nama program" required>
    </div>

    <!-- Tahun -->
    <div>
        <label class="label"><span class="label-text">Tahun</span></label>
        <input type="number" name="tahun" class="input input-bordered w-full"
            value="{{ old('tahun', $rkp->tahun ?? '') }}" placeholder="Contoh: 2025" required>
    </div>

  <div>
    <label class="block mb-1 font-semibold">Bidang</label>
    <select name="listbidang" class="select select-bordered w-full" required>
        <option value="">-- Pilih --</option>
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

    <!-- Kegiatan -->
    <div>
        <label class="label"><span class="label-text">Kegiatan</span></label>
        <input type="text" name="kegiatan" class="input input-bordered w-full"
            value="{{ old('kegiatan', $rkp->kegiatan ?? '') }}" placeholder="Contoh: Pembangunan Jalan" required>
    </div>

    <!-- Lokasi -->
    <div>
        <label class="label"><span class="label-text">Lokasi</span></label>
        <input type="text" name="lokasi" class="input input-bordered w-full"
            value="{{ old('lokasi', $rkp->lokasi ?? '') }}" placeholder="Contoh: RT 01 RW 02" required>
    </div>

    <!-- Volume -->
    <div>
        <label class="label"><span class="label-text">Volume</span></label>
        <input type="text" name="volume" class="input input-bordered w-full"
            value="{{ old('volume', $rkp->volume ?? '') }}" placeholder="Contoh: 100 meter" required>
    </div>

    <!-- Anggaran -->
    <div>
        <label class="label"><span class="label-text">Anggaran</span></label>
        <input type="number" name="anggaran" class="input input-bordered w-full"
            value="{{ old('anggaran', $rkp->anggaran ?? '') }}" placeholder="Contoh: 5000000" required>
    </div>

    <!-- Sumber Dana -->
    <div>
        <label class="label"><span class="label-text">Sumber Dana</span></label>
        <input type="text" name="sumber_dana" class="input input-bordered w-full"
            value="{{ old('sumber_dana', $rkp->sumber_dana ?? '') }}" placeholder="Contoh: Dana Desa" required>
    </div>
 <div>
        <label class="sasaran"><span class="label-text">Sasaran Manfaat</span></label>
        <input type="text" name="sasaran" class="input input-bordered w-full"
            value="{{ old('sasaran', $rkp->sasaran ?? '') }}" required>
    </div>

    <!-- Waktu -->
    <div>
        <label class="label"><span class="label-text">Waktu Pelaksanaan</span></label>
        <input type="text" name="waktu" class="input input-bordered w-full"
            value="{{ old('waktu', $rkp->waktu ?? '') }}" placeholder="Contoh: Januari - Maret" required>
    </div>

    <!-- Pelaksana -->
    <div>
        <label class="label"><span class="label-text">Rencana Pelaksanaan</span></label>
        <input type="text" name="pelaksana" class="input input-bordered w-full"
            value="{{ old('pelaksana', $rkp->pelaksana ?? '') }}" placeholder="Contoh: TPK Desa" required >
    </div>

    <!-- File -->
    <div class="md:col-span-2">
        <label class="label"><span class="label-text">Unggah File (PDF)</span></label>
        <input type="file" name="file" accept="application/pdf" class="file-input file-input-bordered w-full" required>
    </div>
</div>
