<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Profil Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.20/dist/full.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
</head>

<body class="bg-gray-50 text-gray-800" x-data="{ activeTab: 'umum' }" x-cloak>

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
            <span class="px-3 py-1 rounded-full bg-white/10 border text-sm font-semibold tracking-wide">DESA
                DIGITAL</span>
            <h1 class="text-4xl font-bold mt-4">Profil Desa {{ $kontak->nama ?? 'Nama Desa' }}</h1>
            <p class="text-white/90 mt-2">Mengenal sejarah, visi misi, dan struktur pemerintahan Desa</p>
        </div>

        <!-- Wave -->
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
            <button @click="activeTab = 'umum'"
                :class="activeTab === 'umum' ? 'btn-primary text-white' : 'btn-outline text-gray-700 border-gray-300'"
                class="btn btn-sm rounded-full">Informasi Umum</button>

            <button @click="activeTab = 'visi'"
                :class="activeTab === 'visi' ? 'btn-primary text-white' : 'btn-outline text-gray-700 border-gray-300'"
                class="btn btn-sm rounded-full">Visi & Misi</button>

            <button @click="activeTab = 'sejarah'"
                :class="activeTab === 'sejarah' ? 'btn-primary text-white' : 'btn-outline text-gray-700 border-gray-300'"
                class="btn btn-sm rounded-full">Sejarah</button>

            <button @click="activeTab = 'struktur'"
                :class="activeTab === 'struktur' ? 'btn-primary text-white' : 'btn-outline text-gray-700 border-gray-300'"
                class="btn btn-sm rounded-full">Struktur Pemerintahan</button>
            <button @click="activeTab = 'demografi'"
            :class="activeTab === 'demografi' ? 'btn-primary text-white' : 'btn-outline text-gray-700 border-gray-300'"
            class="btn btn-sm rounded-full">Demografi</button>
            <button @click="activeTab = 'geografis'"
                :class="activeTab === 'geografis' ? 'btn-primary text-white' : 'btn-outline text-gray-700 border-gray-300'"
                class="btn btn-sm rounded-full">Geografis Desa</button>
        </div>
    </div>


    <!-- INFORMASI UMUM -->
    <section id="umum" x-show="activeTab === 'umum'" x-cloak class="py-10 bg-gray-50">
        <div class="container mx-auto px-4 grid md:grid-cols-2 gap-6">
            <div class="bg-white rounded shadow p-6 text-center">
                <img src="{{ $kontak->logo ? asset('storage/' . $kontak->logo) : '/logo.png' }}"
                    class="mx-auto w-24 h-24 object-contain mb-2" alt="Logo Desa">
                <h2 class="text-xl font-bold">{{ $kontak->nama }}</h2>
                <p class="text-sm text-gray-600">{{ $kontak->alamat }}</p>
            </div>
            <div class="bg-white rounded shadow p-6 space-y-2">
                <h3 class="text-lg font-semibold text-blue-600 mb-4">Kontak Desa</h3>
                <p><strong>Alamat:</strong> {{ $kontak->alamat }}</p>
                <p><strong>Telepon:</strong> {{ $kontak->telepon }}</p>
                <p><strong>Email:</strong> {{ $kontak->email }}</p>
            </div>
        </div>
    </section>
    <!-- SECTION VISI MISI -->
    <section id="visi" x-show="activeTab === 'visi'" x-cloak class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">

            <!-- Tab Header -->
            <div class="flex justify-center mb-6">
                <div class="inline-flex rounded-full bg-white p-1 shadow-sm">
                    <button
                        class="inline-flex items-center gap-2 px-5 py-2 bg-blue-500 text-white text-sm font-semibold rounded-full">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3M3 11h18M5 19h14a2 2 0 002-2v-5H3v5a2 2 0 002 2z" />
                        </svg>
                        Visi & Misi
                    </button>
                </div>
            </div>

            <!-- Card Style -->
            <div
                class="mx-auto max-w-4xl bg-white rounded-xl shadow-sm p-6 md:p-8 flex flex-col md:flex-row gap-6 items-start">
                <!-- Logo/Desa -->
                <div class="text-center flex-shrink-0 w-full md:w-1/3">
                    <div class="relative inline-block">
                        <img src="{{ $kontak->logo ? asset('storage/' . $kontak->logo) : '/logo.png' }}"
                            alt="{{ $kontak->nama }}"
                            class="w-28 h-28 md:w-32 md:h-32 rounded-full object-cover border mx-auto mb-2" />
                    </div>
                    <h3 class="font-semibold text-base md:text-lg text-gray-900 mt-2">{{ $kontak->nama }}</h3>
                    <p class="text-sm text-blue-600">Desa Digital</p>
                </div>

                <!-- Konten Visi Misi -->
            <div class="text-justify text-sm md:text-base text-gray-800 leading-relaxed space-y-4 w-full">
                @if ($visi || $misiList->count())
                    @if ($visi)
                        <div>
                            <p class="text-blue-600 font-bold">VISI:</p>
                            <div>{!! $visi !!}</div>
                        </div>
                    @endif

                    @if ($misiList->count())
                        <div class="pt-4">
                            <p class="text-blue-600 font-bold">MISI:</p>
                            <ul class="list-decimal list-inside space-y-1 mt-1">
                                @foreach ($misiList as $misi)
                                    <li>{{ $misi }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @else
                    <p class="text-gray-500 italic">Belum ada data visi dan misi yang tersedia.</p>
                @endif
            </div>
            </div>
        </div>
    </section>
    <section id="sejarah" x-show="activeTab === 'sejarah'" x-cloak class="py-10 bg-white">
        <div class="container mx-auto px-4">
            <div class="bg-gray-100 rounded p-6">
                <h2 class="text-lg font-semibold text-blue-600 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 20h9M9 20H3m6-16h6M7 20a9 9 0 0110 0m-2-4v2m0-10h.01" />
                    </svg>
                    Sejarah Desa
                </h2>

                @if ($sejarah && $sejarah->konten)
                    <p class="text-gray-700 leading-relaxed">
                        {!! nl2br(e($sejarah->konten)) !!}
                    </p>
                @else
                    <p class="italic text-gray-500">Belum ada data sejarah desa.</p>
                @endif
            </div>
        </div>
    </section>
    <section id="struktur" x-show="activeTab === 'struktur'" x-cloak x-data="{ jabatanFilter: 'Semua' }"
        class="py-10 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-lg font-semibold text-blue-600 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 10h.01M12 10h.01M16 10h.01M9 16h6m2 4H7a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v12a2 2 0 01-2 2z" />
                </svg>
                Daftar Aparat Desa
            </h2>


            <!-- Card Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($struktur as $person)
                    <div x-show="jabatanFilter === 'Semua' || jabatanFilter === '{{ $person->jabatan }}'"
                        class="bg-gray-100 rounded-lg overflow-hidden shadow hover:shadow-md transition">
                        <img src="{{ $person->gambar ? asset('storage/' . $person->gambar) : '/avatar.png' }}"
                            class="w-full h-48 object-cover bg-gray-200" alt="{{ $person->nama }}">
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900">{{ $person->nama }}</h3>
                            <p class="text-sm text-blue-600">{{ $person->jabatan }}</p>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
<section id="demografi" x-show="activeTab === 'demografi'" x-cloak class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="bg-white shadow-lg rounded-xl p-6">
            <h2 class="text-2xl font-bold text-blue-700 mb-6 flex items-center gap-2">
                <span class="text-3xl">📊</span>
                Data Demografi Penduduk
            </h2>

            @if ($demografi)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Total Penduduk -->
                <div class="bg-blue-50 border border-blue-200 p-6 rounded-lg text-center shadow-sm hover:shadow transition">
                    <div class="text-5xl mb-3">👨‍👩‍👧‍👦</div>
                    <p class="text-sm text-gray-600">Total Penduduk</p>
                    <h3 class="text-2xl font-bold text-blue-700 mt-1">{{ number_format($demografi->total_penduduk) }} Jiwa</h3>
                </div>

                <!-- Perempuan -->
                <div class="bg-pink-50 border border-pink-200 p-6 rounded-lg text-center shadow-sm hover:shadow transition">
                    <div class="text-5xl mb-3">👩</div>
                    <p class="text-sm text-gray-600">Perempuan</p>
                    <h3 class="text-2xl font-bold text-pink-600 mt-1">{{ number_format($demografi->jumlah_perempuan) }} Jiwa</h3>
                </div>

                <!-- Laki-laki -->
                <div class="bg-green-50 border border-green-200 p-6 rounded-lg text-center shadow-sm hover:shadow transition">
                    <div class="text-5xl mb-3">👨</div>
                    <p class="text-sm text-gray-600">Laki-laki</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-1">{{ number_format($demografi->jumlah_laki_laki) }} Jiwa</h3>
                </div>

                <!-- Jumlah KK -->
                <div class="bg-yellow-50 border border-yellow-200 p-6 rounded-lg text-center shadow-sm hover:shadow transition">
                    <div class="text-5xl mb-3">🏠</div>
                    <p class="text-sm text-gray-600">Jumlah KK</p>
                    <h3 class="text-2xl font-bold text-yellow-600 mt-1">{{ number_format($demografi->jumlah_kk) }} KK</h3>
                </div>
            </div>
            @else
                <p class="italic text-gray-500 mt-4 text-center">Belum ada data demografi yang tersedia.</p>
            @endif
        </div>
    </div>
</section>

    <section id="geografis" x-show="activeTab === 'geografis'" x-cloak class="py-12 bg-white">
        <div class="container mx-auto px-4">

            <!-- Heading -->
            <div class="text-center mb-10">
                <div
                    class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-blue-100 text-blue-800 text-sm font-semibold uppercase tracking-wide">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    Lokasi & Kontak
                </div>
                <p class="text-gray-600">Temukan lokasi dan informasi kontak Desa {{ $kontak->nama }}</p>
            </div>

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                <!-- MAP & Alamat -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="bg-gray-50 p-4 rounded-lg shadow">
                        <h3 class="text-blue-700 font-semibold mb-2 flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 21 9.172 16.657M12 3v18" />
                            </svg>
                            Alamat Kantor Desa
                        </h3>
                        <p class="text-sm text-gray-700 mb-2">{{ $kontak->alamat }}</p>
                        <iframe src="https://www.google.com/maps?q={{ urlencode($kontak->alamat) }}&output=embed"
                            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade" class="rounded-md shadow-sm"></iframe>
                    </div>
                </div>
                <!-- Kontak Box -->
                <div class="space-y-4">
                    <!-- Telepon -->
                    <div class="bg-white rounded-lg p-4 shadow flex items-start gap-3">
                        <div class="text-blue-500 mt-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5h2l3.6 7.59a1 1 0 01-.17 1.13l-1.29 1.29a16.001 16.001 0 006.88 6.88l1.29-1.29a1 1 0 011.13-.17L19 19v2a1 1 0 01-1 1C9.61 22 2 14.39 2 5a1 1 0 011-1z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-gray-800 font-bold mb-1">Telepon</h4>
                            <p class="text-sm text-gray-700">{{ $kontak->telepon }}</p>
                            <p class="text-xs text-gray-500">Hubungi kami untuk informasi lebih lanjut tentang desa dan
                                pelayanan yang tersedia.</p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="bg-white rounded-lg p-4 shadow flex items-start gap-3">
                        <div class="text-purple-500 mt-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 12H8m0 0l-4 4m4-4l-4-4m12 0h2a2 2 0 012 2v6a2 2 0 01-2 2h-2m-4 0H8m0 0l4-4m-4 4l4 4" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-gray-800 font-bold mb-1">Email</h4>
                            <p class="text-sm text-gray-700">{{ $kontak->email }}</p>
                            <p class="text-xs text-gray-500">Kirim email untuk pertanyaan, saran, atau keperluan
                                administrasi desa.</p>
                        </div>
                    </div>
                    <!-- Website -->
                    <div class="bg-white rounded-lg p-4 shadow flex items-start gap-3">
                        <div class="text-green-500 mt-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v1m0 14v1m8-8h1m-14 0H4m13.657-6.343l-.707.707M6.343 17.657l-.707.707m0-13.657l.707.707M17.657 17.657l.707.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-gray-800 font-bold mb-1">Website</h4>
                            <p class="text-sm text-blue-600">
                                <a href="{{ $kontak->website }}" target="_blank">{{ $kontak->website }}</a>
                            </p>
                            <p class="text-xs text-gray-500">Kunjungi website kami untuk informasi lebih lengkap dan
                                layanan online desa.</p>
                        </div>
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
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const hash = window.location.hash;
    if (hash === "#struktur") {
      window.scrollTo(0, 0); // optional: scroll ke atas
      document.querySelector('body').__x.$data.activeTab = 'struktur';
    }
  });
</script>

</body>

</html>
