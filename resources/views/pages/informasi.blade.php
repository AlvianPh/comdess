<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Informasi Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.20/dist/full.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body class="bg-gray-50 text-gray-800"
x-data="{
  activeTab:
    new URLSearchParams(window.location.search).has('rpjm_periode') || new URLSearchParams(window.location.search).has('rpjm_bidang')
      ? 'rpjm'
      : (new URLSearchParams(window.location.search).has('tahun') || new URLSearchParams(window.location.search).has('bidang'))
        ? 'rkp'
        : 'apbdes'
}"


    {{-- Navbar Header --}}
<div class="navbar bg-white shadow fixed top-0 z-50 w-full">
    <div class="container mx-auto flex justify-between items-center px-4 py-3">
        <div class="flex items-center gap-3">
            <img src="{{ $kontak && $kontak->logo ? asset('storage/' . $kontak->logo) : '/logo.png' }}"
                 class="w-12 h-12 object-contain" alt="Logo" />
            <span class="font-bold text-lg text-gray-800">{{ $kontak->nama ?? 'Nama Desa' }}</span>
        </div>

        <div class="hidden lg:flex gap-4 items-center text-sm font-medium text-gray-800">
            <a href="/" class="btn btn-ghost btn-sm hover:text-blue-600">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7m-9 14V9" />
                </svg>
                Beranda
            </a>
            <a href="{{ route('profil') }}" class="btn btn-ghost btn-sm hover:text-blue-600">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A10.97 10.97 0 0112 16c2.486 0 4.779.81 6.879 2.172M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Profil
            </a>
            <a href="{{ route('berita') }}" class="btn btn-ghost btn-sm hover:text-blue-600">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21H5a2 2 0 01-2-2V7a2 2 0 012-2h4l2-2h2l2 2h4a2 2 0 012 2v12a2 2 0 01-2 2z" />
                </svg>
                Berita
            </a>
            <a href="{{ route('informasi') }}" class="btn btn-ghost btn-sm hover:text-blue-600">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                </svg>
                Informasi
            </a>
            <a href="{{ route('galeri') }}" class="btn btn-ghost btn-sm hover:text-blue-600">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v16a1 1 0 01-1 1H4a1 1 0 01-1-1V4z" />
                </svg>
                Galeri
            </a>
        </div>

        <div class="lg:hidden ml-auto dropdown dropdown-end">
            <label tabindex="0" class="btn btn-ghost btn-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </label>
            <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[999] p-3 shadow bg-white rounded-b-xl w-64 text-gray-800">
                <li><a href="/">Beranda</a></li>
                <li><a href="{{ route('profil') }}">Profil</a></li>
                <li><a href="{{ route('berita') }}">Berita</a></li>
                <li><a href="{{ route('informasi') }}">Informasi</a></li>
                <li><a href="{{ route('galeri') }}">Galeri</a></li>
                <li class="mt-3"><a href="/login" class="btn btn-outline btn-sm w-full">Masuk</a></li>
            </ul>
        </div>

        <div class="hidden lg:block">
            <a href="/login" class="btn btn-primary btn-sm">Masuk</a>
        </div>
    </div>
</div>

{{-- Spacer for fixed header --}}
<div class="h-20"></div>


    <!-- HERO -->
    <section class="bg-gradient-to-r from-blue-500 via-indigo-500 to-blue-600 text-white py-16 relative">
        <div class="container mx-auto px-4 text-center">
            <span class="px-3 py-1 rounded-full bg-white/10 border text-sm font-semibold tracking-wide">INFORMASI
                DESA</span>
            <h1 class="text-4xl font-bold mt-4">Dokumen Perencanaan & Keuangan</h1>
            <p class="text-white/90 mt-2">Transparansi pembangunan dan anggaran desa</p>
        </div>
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg viewBox="0 0 1440 100" class="w-full h-16" preserveAspectRatio="none">
                <path
                    d="M0,64L48,58.7C96,53,192,43,288,42.7C384,43,480,53,576,64C672,75,768,85,864,85.3C960,85,1056,75,1152,64C1248,53,1344,43,1392,37.3L1440,32L1440,100L0,100Z"
                    fill="#fff"></path>
            </svg>
        </div>
    </section>
    <!-- NAV TAB -->
    <div class="w-full overflow-x-auto">
        <div class="flex flex-nowrap gap-2 py-4 min-w-max px-12">
            <button @click="activeTab = 'apbdes'"
                :class="activeTab === 'apbdes' ? 'btn-primary text-white' : 'btn-outline text-gray-700 border-gray-300'"
                class="btn btn-sm rounded-full">APBDes</button>
            <button @click="activeTab = 'rpjm'"
                :class="activeTab === 'rpjm' ? 'btn-primary text-white' : 'btn-outline text-gray-700 border-gray-300'"
                class="btn btn-sm rounded-full">
                RPJM
            </button>
            <button @click="activeTab = 'rkp'"
                :class="activeTab === 'rkp' ? 'btn-primary text-white' : 'btn-outline text-gray-700 border-gray-300'"
                class="btn btn-sm rounded-full">
                RKP
            </button>
            <button @click="activeTab = 'beritaAcara'"
                :class="activeTab === 'beritaAcara' ? 'btn-primary text-white' : 'btn-outline text-gray-700 border-gray-300'"
                class="btn btn-sm rounded-full">
                Berita Acara
            </button>

        </div>
    </div>
    <section class="bg-white py-8" id="apbdes" x-show="activeTab === 'apbdes'" x-cloak>
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold mb-4 text-blue-700">APB Desa Tahun {{ now()->year }}</h2>
            <p class="mb-6 text-gray-700">{{ $kontak->alamat ?? 'Alamat belum tersedia' }}</p>
            <div class="grid md:grid-cols-2 gap-4 mb-4">
                <div class="bg-white shadow rounded p-4 border">
                    <p class="font-semibold text-gray-600 mb-1">Pendapatan</p>
                    <p class="text-green-600 font-bold text-xl">Rp{{ number_format($pendapatan, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white shadow rounded p-4 border">
                    <p class="font-semibold text-gray-600 mb-1">Belanja</p>
                    <p class="text-red-600 font-bold text-xl">Rp{{ number_format($belanja, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-0 mb-4 border rounded overflow-hidden">
            </div>

            <div class="bg-gray-100 p-4 text-center rounded shadow mt-4">
                <p class="text-gray-600 font-medium">Surplus/Defisit</p>
                <p class="text-xl font-bold text-gray-800">Rp{{ number_format($surplus, 0, ',', '.') }}</p>
            </div>
        </div>
    </section>
    <section class="py-10 bg-gray-100" id="apbdes" x-show="activeTab === 'apbdes'" x-cloak>
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-8">
                <!-- PIE CHART -->
                <div class="bg-white rounded shadow p-4">
                    <h3 class="text-lg font-bold mb-2">Perbandingan Anggaran vs Realisasi</h3>
                    <canvas id="pieChart"></canvas>
                </div>

                <!-- BAR CHART -->
                <div class="bg-white rounded shadow p-4">
                    <h3 class="text-lg font-bold mb-2">APBDes Detail</h3>
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>
    </section>
<section id="rpjm" x-show="activeTab === 'rpjm'" x-cloak class="py-12 bg-gray-50">
  <div class="container mx-auto px-4">
    <div class="mb-10 text-center">
      <h2 class="text-3xl font-bold text-blue-700 mb-2">Rencana Pembangunan Jangka Menengah Desa</h2>
      <p class="text-gray-600 max-w-2xl mx-auto">Lihat dan unduh dokumen serta program pembangunan desa secara transparan dan terstruktur.</p>
    </div>
<form method="GET" action="#rpjm" class="mb-8 flex flex-col md:flex-row gap-4 justify-center items-end">
  <div class="w-full md:w-1/3">
    <label class="label font-semibold text-sm">Tahun Periode</label>
    <select name="rpjm_periode"
            class="select select-bordered w-full bg-white border-black text-gray-800">
      <option value="">Semua Periode</option>
      @foreach ($listPeriode as $periode)
        <option value="{{ $periode }}" @selected(request('rpjm_periode') == $periode)>{{ $periode }}</option>
      @endforeach
    </select>
  </div>

  <div class="w-full md:w-1/3">
    <label class="label font-semibold text-sm">Bidang Program</label>
    <select name="rpjm_bidang"
            class="select select-bordered w-full bg-white border-black text-gray-800">
      <option value="">Semua Bidang</option>
      @foreach ($listBidangRpjm as $bidang)
        <option value="{{ $bidang }}" @selected(request('rpjm_bidang') == $bidang)>{{ $bidang }}</option>
      @endforeach
    </select>
  </div>

  <div class="w-full md:w-auto">
    <button type="submit"
            class="btn btn-primary w-full">
      Cari
    </button>
  </div>
</form>


    @forelse ($rpjmDesa as $rpjm)
    <div class="bg-white shadow-lg rounded-xl p-6 mb-10">
      <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-6">
        <div class="flex-1">
          <h3 class="text-xl font-semibold text-gray-800 mb-1">{{ $rpjm->title }}</h3>
          <p class="text-sm text-gray-600 mb-2">Periode: <strong>{{ $rpjm->tahun_mulai }} - {{ $rpjm->tahun_selesai }}</strong></p>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
              <h4 class="text-blue-600 font-bold mb-1">Visi</h4>
              <div class="p-3 bg-blue-50 border rounded-md text-gray-700">{{ $rpjm->visi }}</div>
            </div>
            <div>
              <h4 class="text-blue-600 font-bold mb-1">Misi</h4>
              <div class="p-3 bg-blue-50 border rounded-md text-gray-700">{{ $rpjm->misi }}</div>
            </div>
          </div>
        </div>

        @if ($rpjm->file)
        <div class="flex flex-col gap-2">
          <a href="{{ asset('storage/' . $rpjm->file) }}" target="_blank"
             class="inline-flex items-center gap-2 text-sm text-blue-700 border border-blue-500 px-4 py-2 rounded-full hover:bg-blue-100">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Lihat PDF
          </a>
          <a href="{{ asset('storage/' . $rpjm->file) }}" download
             class="inline-flex items-center gap-2 text-sm text-green-700 border border-green-500 px-4 py-2 rounded-full hover:bg-green-100">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v16h16V4H4m8 4v8m0 0l-4-4m4 4l4-4" />
            </svg>
            Unduh PDF
          </a>
        </div>
        @endif
      </div>

      @if ($rpjm->programs->count())
      <div class="mt-6">
        <h4 class="text-lg font-semibold text-gray-800 mb-3">Daftar Program:</h4>
        <div class="grid gap-4 md:grid-cols-2">
          @foreach ($rpjm->programs as $program)
          <div class="bg-gray-50 p-4 rounded-md border">
            <p class="text-sm text-gray-800 mb-1"><strong>Bidang:</strong> {{ $program->bidang }}</p>
            <p class="text-sm text-gray-800 mb-1"><strong>Program:</strong> {{ $program->program }}</p>
            <p class="text-sm text-gray-800 mb-1"><strong>Kegiatan:</strong> {{ $program->kegiatan }}</p>
            <p class="text-sm text-gray-800 mb-1"><strong>Lokasi:</strong> {{ $program->lokasi ?? '-' }}</p>
            <p class="text-sm text-gray-800"><strong>Pagu:</strong> Rp{{ number_format($program->pagu, 0, ',', '.') }}</p>
          </div>
          @endforeach
        </div>
      </div>
      @else
      <p class="text-sm italic text-gray-500 mt-4">Belum ada program yang tercatat untuk RPJM ini.</p>
      @endif
    </div>
    @empty
    <p class="text-center text-gray-500 italic">Belum ada data RPJM yang tersedia.</p>
    @endforelse
  </div>
</section>
<section id="rkp" x-show="activeTab === 'rkp'" x-cloak class="py-12 bg-white">
  <div class="container mx-auto px-4">
    <div class="mb-8 text-center">
      <h2 class="text-2xl md:text-3xl font-bold text-blue-700 mb-2">RKP Desa</h2>
      <p class="text-gray-600">Rencana Kerja Pemerintah Desa yang memuat program, kegiatan, dan anggaran setiap tahun.</p>
    </div>
<form method="GET" action="#rkp" class="mb-6 flex flex-col md:flex-row gap-4 justify-center">
  <select name="tahun"
          class="bg-white border border-black rounded-lg px-4 py-2 text-sm text-gray-800 focus:outline-none focus:ring-1 focus:ring-black focus:border-black">
    <option value="">Semua Tahun</option>
    @foreach ($listTahun as $tahun)
      <option value="{{ $tahun }}" @selected(request('tahun') == $tahun)>{{ $tahun }}</option>
    @endforeach
  </select>

  <select name="bidang"
          class="bg-white border border-black rounded-lg px-4 py-2 text-sm text-gray-800 focus:outline-none focus:ring-1 focus:ring-black focus:border-black">
    <option value="">Semua Bidang</option>
    @foreach ($listBidang as $bidang)
      <option value="{{ $bidang }}" @selected(request('bidang') == $bidang)>{{ $bidang }}</option>
    @endforeach
  </select>

  <button type="submit"
          class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 transition">
    Cari
  </button>
</form>
    @forelse ($rkpDesa as $rkp)
    <div class="bg-white border border-blue-100 rounded-xl p-6 mb-8 shadow-sm">
      <div class="flex flex-col md:flex-row md:items-center justify-between mb-4">
        <div>
          <h3 class="text-xl font-semibold text-blue-800">{{ $rkp->program }}</h3>
          <p class="text-sm text-gray-700"><strong>Tahun:</strong> {{ $rkp->tahun }}</p>
        </div>
        @if ($rkp->file)
        <div class="flex flex-col sm:flex-row gap-2 mt-4">
          <a href="{{ asset('storage/' . $rkp->file) }}" target="_blank"
             class="inline-flex items-center gap-2 text-sm text-blue-700 font-medium border border-blue-500 px-4 py-1.5 rounded-full hover:bg-blue-100 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Lihat Dokumen PDF
          </a>
          <a href="{{ asset('storage/' . $rkp->file) }}" download
             class="inline-flex items-center gap-2 text-sm text-green-700 font-medium border border-green-500 px-4 py-1.5 rounded-full hover:bg-green-100 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v16h16V4H4zm8 4v8m0 0l-4-4m4 4l4-4" />
            </svg>
            Unduh PDF
          </a>
        </div>
        @endif
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-800">
        <div><strong>Bidang:</strong> {{ $rkp->listbidang }}</div>
        <div><strong>Kegiatan:</strong> {{ $rkp->kegiatan }}</div>
        <div><strong>Lokasi:</strong> {{ $rkp->lokasi }}</div>
        <div><strong>Volume:</strong> {{ $rkp->volume }}</div>
        <div><strong>Anggaran:</strong> Rp{{ number_format($rkp->anggaran, 0, ',', '.') }}</div>
        <div><strong>Sumber Dana:</strong> {{ $rkp->sumber_dana }}</div>
        <div><strong>Waktu Pelaksanaan:</strong> {{ $rkp->waktu }}</div>
        <div><strong>Pelaksana:</strong> {{ $rkp->pelaksana }}</div>
      </div>
    </div>
    @empty
    <p class="text-gray-500 text-center italic">Belum ada data RKP tersedia.</p>
    @endforelse
  </div>
</section> 

<section id="berita-acara" x-show="activeTab === 'beritaAcara'" x-cloak class="py-12 bg-white">
  <div class="container mx-auto px-4">
    <div class="mb-8 text-center">
      <h2 class="text-2xl md:text-3xl font-bold text-blue-700 mb-2">Berita Acara</h2>
      <p class="text-gray-600">Dokumen berita acara kegiatan atau rapat resmi desa.</p>
    </div>

    @forelse ($beritaAcaras as $berita)
    <div class="bg-white border border-blue-100 rounded-xl p-6 mb-8 shadow-sm">
      <div class="flex flex-col md:flex-row md:items-center justify-between mb-4">
        <div>
          <h3 class="text-xl font-semibold text-blue-800">{{ $berita->title }}</h3>
          <p class="text-sm text-gray-700"><strong>Diunggah:</strong> {{ $berita->created_at->format('d M Y') }}</p>
        </div>
        @if ($berita->file)
        <div class="flex flex-col sm:flex-row gap-2 mt-4">
          <a href="{{ asset('storage/' . $berita->file) }}" target="_blank"
             class="inline-flex items-center gap-2 text-sm text-blue-700 font-medium border border-blue-500 px-4 py-1.5 rounded-full hover:bg-blue-100 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Lihat Dokumen PDF
          </a>
          <a href="{{ asset('storage/' . $berita->file) }}" download
             class="inline-flex items-center gap-2 text-sm text-green-700 font-medium border border-green-500 px-4 py-1.5 rounded-full hover:bg-green-100 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v16h16V4H4zm8 4v8m0 0l-4-4m4 4l4-4" />
            </svg>
            Unduh PDF
          </a>
        </div>
        @endif
      </div>
    </div>
    @empty
    <p class="text-gray-500 text-center italic">Belum ada berita acara tersedia.</p>
    @endforelse
  </div>
</section>


<footer class="bg-blue-50 text-slate-800 pt-10 border-t border-blue-200">
  <div class="container mx-auto px-4">

    <!-- Grid 3 Kolom -->
    <div class="grid md:grid-cols-3 gap-8 text-sm">

      <!-- Tentang Desa -->
      <div>
        <h3 class="font-bold uppercase mb-4 text-slate-900">Tentang Desa</h3>
        <div class="flex items-center gap-4 mb-4">
          <img src="{{ $kontak->logo ? asset('storage/' . $kontak->logo) : '/logo.png' }}"
               alt="Logo Desa"
               class="w-16 h-16 object-contain" />
          <p class="font-semibold text-lg">{{ $kontak->nama ?? 'Nama Desa' }}</p>
        </div>
        <div class="space-y-2">
          <div class="flex items-center gap-2 text-blue-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 10l1 2a8 8 0 008 8l2 1a2 2 0 002-2v-1a2 2 0 00-1-2l-3-3a2 2 0 00-2-1H7a2 2 0 00-2 2v0a2 2 0 00-1 2z" />
            </svg>
            <span>{{ $kontak->telepon ?? '-' }}</span>
          </div>
          <div class="flex items-center gap-2 text-blue-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                    d="M16 12H8m0 0l4 4m-4-4l4-4" />
            </svg>
            <span>{{ $kontak->email ?? '-' }}</span>
          </div>
        </div>
      </div>

      <!-- Akses Cepat -->
      <div>
        <h3 class="font-bold uppercase mb-4 text-slate-900 border-b border-blue-500 w-fit">Akses Cepat</h3>
        <ul class="space-y-2">
          @foreach (['Beranda', 'Profil Desa', 'Berita', 'Informasi', 'Galeri'] as $item)
            <li class="flex items-center gap-2 text-blue-600">
              <span class="w-2 h-2 rounded-full bg-blue-600"></span>
              <a href="#" class="hover:underline text-slate-800">{{ $item }}</a>
            </li>
          @endforeach
        </ul>
      </div>
    </div>

    <!-- Footer Bottom -->
    <div class="text-center text-xs text-slate-500 border-t border-blue-100 mt-10 pt-4 pb-6">
      &copy; {{ now()->year }} {{ $kontak->nama ?? 'Desa Kedungwungu 1' }}. Hak Cipta Dilindungi.
    </div>
  </div>
</footer>
    <script>
        const pieCtx = document.getElementById('pieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Anggaran', 'Realisasi'],
                datasets: [{
                    data: [{{ $totalAnggaran }}, {{ $totalRealisasi }}],
                    backgroundColor: ['#34d399', '#60a5fa'],
                    borderWidth: 1
                }]
            }
        });

        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($apbdes->pluck('uraian')) !!},
                datasets: [
                    {
                        label: 'Anggaran',
                        data: {!! json_encode($apbdes->pluck('anggaran')) !!},
                        backgroundColor: '#34d399'
                    },
                    {
                        label: 'Realisasi',
                        data: {!! json_encode($apbdes->pluck('realisasi')) !!},
                        backgroundColor: '#60a5fa'
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>

</body>

</html>
