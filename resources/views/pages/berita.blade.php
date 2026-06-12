<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Artikel Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.20/dist/full.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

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
    <span class="px-3 py-1 rounded-full bg-white/10 border text-sm font-semibold tracking-wide">ARTIKEL DESA</span>
    <h1 class="text-4xl font-bold mt-4">Berita & Informasi Terkini</h1>
    <p class="text-white/90 mt-2">Ikuti perkembangan dan kegiatan terbaru di Desa kami</p>
  </div>
  <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
    <svg viewBox="0 0 1440 100" class="w-full h-16" preserveAspectRatio="none">
      <path d="M0,64L48,58.7C96,53,192,43,288,42.7C384,43,480,53,576,64C672,75,768,85,864,85.3C960,85,1056,75,1152,64C1248,53,1344,43,1392,37.3L1440,32L1440,100L0,100Z" fill="#fff"></path>
    </svg>
  </div>
</section>

<!-- FILTER & SEARCH -->
<section class="py-8 bg-white border-b">
  <div class="container mx-auto px-4">
    <form method="GET" action="{{ url('/berita') }}" class="flex flex-col md:flex-row gap-4 items-center justify-between">
      <div class="flex flex-wrap gap-2">
        @foreach ($kategoriList as $kat)
          <button type="submit" name="kategori" value="{{ $kat }}"
            class="btn btn-sm rounded-full {{ $activeCategory === $kat ? 'btn-primary text-white' : 'btn-outline text-gray-700 border-gray-300' }}">
            {{ ucfirst($kat) }}
          </button>
        @endforeach
      </div>
      <div class="relative">
        <input type="text" name="search" value="{{ $searchQuery }}" placeholder="Cari artikel..."
               class="input input-bordered input-sm w-64 pl-10">
        <svg class="w-4 h-4 absolute left-3 top-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
      </div>
    </form>
  </div>
</section>

<!-- ARTIKEL GRID -->
<section class="py-12 bg-gray-50">
  <div class="container mx-auto px-4">
    <div class="text-center mb-8">
      <p class="text-gray-600">Menampilkan {{ $berita->total() }} artikel</p>
    </div>

    @if ($berita->count())
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($berita as $item)
          <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition overflow-hidden">
            <div class="relative">
              <img src="{{ Str::startsWith($item->gambar, 'http') ? $item->gambar : asset('storage/' . $item->gambar) }}"
                   alt="{{ $item->judul }}" class="w-full h-48 object-cover">
              <div class="absolute top-3 left-3">
                <span class="px-2 py-1 text-xs font-semibold text-white rounded-full capitalize
                    @if($item->kategori == 'pembangunan') bg-green-500
                    @elseif($item->kategori == 'sosial') bg-blue-500
                    @elseif($item->kategori == 'ekonomi') bg-purple-500
                    @else bg-orange-500 @endif">
                  {{ $item->kategori }}
                </span>
              </div>
            </div>
            <div class="p-6">
              <div class="text-xs text-gray-500 mb-3 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3M3 11h18M5 19h14a2 2 0 002-2v-5H3v5a2 2 0 002 2z" />
                </svg>
                <span>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</span>
              </div>
              <h3 class="font-bold text-lg text-gray-900 mb-2 line-clamp-2">{{ $item->judul }}</h3>
              <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 120) }}</p>
              <a href="{{ route('pages.artikel-detail', $item->slug) }}"
                 class="text-blue-600 hover:text-blue-800 text-sm font-semibold flex items-center gap-1">
                Baca Selengkapnya
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </a>
            </div>
          </div>
        @endforeach
      </div>

      <div class="mt-10">
        {{ $berita->appends(request()->query())->links('vendor.pagination.tailwind') }}
      </div>
    @else
      <div class="text-center py-12 text-gray-600">
        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19 21l-7-5-7 5V5a2 2 0 012-2h10a2 2 0 012 2z" />
        </svg>
        <h3 class="text-xl font-semibold mb-2">Tidak Ada Artikel</h3>
        <p>Belum ada artikel yang sesuai dengan filter atau pencarian Anda.</p>
      </div>
    @endif
  </div>
</section>

<!-- ARTIKEL TERPOPULER -->
<section class="py-12 bg-white">
  <div class="container mx-auto px-4">
    <div class="text-center mb-8">
      <h2 class="text-2xl font-bold text-gray-900 mb-2">Artikel Terpopuler</h2>
      <p class="text-gray-600">Artikel yang paling banyak dibaca</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
      @foreach ($beritaTerpopuler as $index => $item)
        <div class="flex items-start gap-3 p-4 bg-gray-50 rounded-lg hover:bg-gray-100">
          <div class="flex-shrink-0">
            <span class="inline-flex items-center justify-center w-6 h-6 bg-blue-500 text-white text-xs font-bold rounded-full">
              {{ $index + 1 }}
            </span>
          </div>
          <div class="flex-1">
            <h4 class="font-semibold text-sm text-gray-900 line-clamp-2 mb-1">{{ $item->judul }}</h4>
            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="bg-blue-50 text-slate-800 pt-10 border-t border-blue-200">
  <div class="container mx-auto px-4">
    <div class="grid md:grid-cols-3 gap-8 text-sm">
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
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 10l1 2a8 8 0 008 8l2 1a2 2 0 002-2v-1a2 2 0 00-1-2l-3-3a2 2 0 00-2-1H7a2 2 0 00-2 2v0a2 2 0 00-1 2z" />
            </svg>
            <span>{{ $kontak->telepon ?? '-' }}</span>
          </div>
          <div class="flex items-center gap-2 text-blue-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                    d="M16 12H8m0 0l4 4m-4-4l4-4" />
            </svg>
            <span>{{ $kontak->email ?? '-' }}</span>
          </div>
        </div>
      </div>

      <div>
        <h3 class="font-bold uppercase mb-4 text-slate-900 border-b border-blue-500 w-fit">Akses Cepat</h3>
        <ul class="space-y-2">
          @foreach (['Beranda', 'Profil Desa', 'Artikel', 'Informasi', 'Galeri'] as $item)
            <li class="flex items-center gap-2 text-blue-600">
              <span class="w-2 h-2 rounded-full bg-blue-600"></span>
              <a href="#" class="hover:underline text-slate-800">{{ $item }}</a>
            </li>
          @endforeach
        </ul>
      </div>
    </div>

    <div class="text-center text-xs text-slate-500 border-t border-blue-100 mt-10 pt-4 pb-6">
      &copy; {{ now()->year }} {{ $kontak->nama ?? 'Desa Kedungwungu 1' }}. Hak Cipta Dilindungi.
    </div>
  </div>
</footer>

<style>
  .line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
</style>

</body>
</html>
