<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $artikel->judul }}</title>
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
  <!-- IMAGE HEADER -->
  <div class="w-full h-64 md:h-80 lg:h-96 overflow-hidden">
    <img src="{{ Str::startsWith($artikel->gambar, 'http') ? $artikel->gambar : asset('storage/' . $artikel->gambar) }}"
      alt="{{ $artikel->judul }}" class="w-full h-full object-cover">
  </div>

  <!-- CONTENT -->
  <section class="py-10">
    <div class="container mx-auto px-4 flex flex-col lg:flex-row gap-8">

      <!-- LEFT: ARTIKEL UTAMA -->
      <div class="w-full lg:w-2/3">
        <div class="mb-4">
          <span class="badge badge-warning text-white text-xs px-3 py-1 rounded-full capitalize">
            {{ $artikel->kategori }}
          </span>
          <h1 class="text-3xl font-bold mt-2 leading-tight">{{ $artikel->judul }}</h1>
          <div class="flex items-center text-gray-500 text-sm mt-2 gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 7V3m8 4V3M3 11h18M5 19h14a2 2 0 002-2v-5H3v5a2 2 0 002 2z" />
            </svg>
            <span>{{ \Carbon\Carbon::parse($artikel->tanggal)->translatedFormat('d F Y') }}</span>
          </div>
        </div>

        <div class="prose max-w-none prose-sm md:prose-base lg:prose-lg">
          {!! $artikel->isi !!}
        </div>

        <div class="mt-10 flex items-center gap-4">
          <div class="avatar">
            <div class="w-12 rounded-full bg-green-500 text-white flex items-center justify-center font-bold">
              {{ strtoupper(substr($artikel->penulis ?? 'A', 0, 1)) }}
            </div>
          </div>
          <div>
            <h4 class="font-bold">{{ $artikel->penulis ?? 'Admin Desa' }}</h4>
            <span class="badge badge-success badge-sm">Admin Desa</span>
            <p class="text-xs text-gray-500">Penulis di Desa Kedungwungu 1</p>
          </div>
        </div>

        <div class="mt-6">
          <a href="{{ route('berita') }}" class="btn btn-outline btn-sm">← Kembali</a>
        </div>
      </div>

      <!-- RIGHT: SIDEBAR -->
      <div class="w-full lg:w-1/3 space-y-6">
        <!-- ARTIKEL TERKAIT -->
        @if ($artikelTerkait->count())
        <div class="bg-white rounded-lg shadow p-4">
          <h3 class="font-semibold text-sm mb-3 flex items-center gap-1 text-green-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 17v-6h13v6M3 7h13v6H3V7z" />
            </svg>
            Artikel Terkait
          </h3>
          <ul class="space-y-3">
            @foreach($artikelTerkait as $terkait)
            <li class="flex gap-2 items-start">
              <img src="{{ Str::startsWith($terkait->gambar, 'http') ? $terkait->gambar : asset('storage/' . $terkait->gambar) }}"
                class="w-12 h-12 object-cover rounded" />
              <div class="text-sm leading-tight">
                <a href="{{ route('pages.artikel-detail', $terkait->slug) }}" class="font-semibold hover:underline block">
                  {{ $terkait->judul }}
                </a>
                <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($terkait->tanggal)->translatedFormat('d M Y') }}</span>
              </div>
            </li>
            @endforeach
          </ul>
        </div>
        @endif

        <!-- KATEGORI -->
        <div class="bg-white rounded-lg shadow p-4">
          <h3 class="font-semibold text-sm mb-3 text-green-600">Kategori</h3>
          <div class="flex flex-wrap gap-2 text-xs">
            @foreach($kategoriList ?? ['umum','pengumuman','kegiatan','infrastruktur','kesehatan','pendidikan'] as $kat)
              <span class="badge badge-outline">{{ ucfirst($kat) }}</span>
            @endforeach
          </div>
        </div>
      </div>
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
