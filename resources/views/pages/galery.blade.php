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
            <span class="px-3 py-1 rounded-full bg-white/10 border text-sm font-semibold tracking-wide">GALERI DESA</span>
            <h1 class="text-4xl font-bold mt-4">Dokumentasi Kegiatan & Momen Penting</h1>
            <p class="text-white/90 mt-2">Menampilkan foto-foto kegiatan dan potensi terbaik desa</p>
        </div>
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-none">
            <svg viewBox="0 0 1440 100" class="w-full h-16" preserveAspectRatio="none">
                <path
                    d="M0,64L48,58.7C96,53,192,43,288,42.7C384,43,480,53,576,64C672,75,768,85,864,85.3C960,85,1056,75,1152,64C1248,53,1344,43,1392,37.3L1440,32L1440,100L0,100Z"
                    fill="#fff"></path>
            </svg>
        </div>
    </section>

    <!-- GALERI FOTO -->
    <section class="container mx-auto px-4 py-12" id="galeri">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Galeri Foto</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach ($galeri as $item)
                @foreach ($item->foto as $foto)
                    <div class="overflow-hidden rounded shadow hover:shadow-lg transition">
                        <img src="{{ asset('storage/' . $foto->path) }}" alt="Foto Galeri" class="w-full h-48 object-cover">
                    </div>
                @endforeach
            @endforeach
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

</body>
</html>
