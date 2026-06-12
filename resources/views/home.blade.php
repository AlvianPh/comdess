<!DOCTYPE html>
<html lang="id">
<head>
    @push('styles')
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    AOS.init({
      duration: 800,
      easing: 'ease-in-out',
      once: true
    });
  });
</script>
@endpush
    <script src="//unpkg.com/alpinejs" defer></script>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Desa Digital</title>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.20/dist/full.min.css" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-base-content">

<div class="navbar bg-white shadow fixed top-0 z-50">
  <div class="container mx-auto">
    <!-- Logo -->
    <div class="flex-1 items-center gap-2">
      <img src="{{ $kontak?->logo ? asset('storage/' . $kontak->logo) : asset('logo.png') }}"
     class="w-10 h-10 object-contain"
     alt="Logo">
    </div>

    <!-- Nav Menu -->
    <div class="hidden lg:flex gap-4 items-center text-sm font-medium text-gray-800">
      <a href="/" class="flex items-center gap-1 btn btn-ghost btn-sm hover:text-blue-600">
        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
        </svg>
        Beranda
      </a>
    <a href="{{ route('profil') }}" class="flex items-center gap-1 btn btn-ghost btn-sm hover:text-blue-600">
        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 14a4 4 0 100-8 4 4 0 000 8zm0 0c-4.418 0-8 2.239-8 5v1h16v-1c0-2.761-3.582-5-8-5z" />
        </svg>
        Profil
    </a>

      <a href="{{ route('berita') }}" class="flex items-center gap-1 btn btn-ghost btn-sm hover:text-blue-600">
        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21l-7-5-7 5V5a2 2 0 012-2h10a2 2 0 012 2z" />
        </svg>
        Berita
      </a>

    <a href="/informasi" class="flex items-center gap-1 btn btn-ghost btn-sm hover:text-blue-600">
        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 1010 10A10 10 0 0012 2z" />
        </svg>
        Informasi
    </a>

      <a href="#galeri" class="flex items-center gap-1 btn btn-ghost btn-sm hover:text-blue-600">
        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h18M3 19h18M5 7h14a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2z" />
        </svg>
        Galeri
      </a>
    </div>

    <!-- Auth Buttons -->
    <div class="flex gap-2">
      <a href="/login" class="btn btn-primary btn-sm">Masuk</a>
    </div>
  </div>
</div>


  <!-- Hero -->
<section id="hero" x-data="{ active: 0, banners: {{ $banners->pluck('image') }} }" x-init="
    setInterval(() => {
        active = (active + 1) % banners.length
    }, 5000)
" class="relative min-h-screen flex items-center bg-cover bg-center pt-24 transition-all duration-1000"
    :style="'background-image: url(/storage/' + banners[active] + ')'"
>
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="container mx-auto px-6 grid md:grid-cols-2 gap-10 items-center relative z-10">
        <div class="text-white space-y-5">
            <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-xs inline-block">DESA DIGITAL</span>
            <h1 class="text-5xl font-extrabold leading-tight">{{ $kontak->nama }}</h1>
            <p class="text-lg">{{ $kontak->alamat }}</p>
            <div class="flex gap-4 mt-4">
                <a href="#profil" class="btn btn-neutral">Profil Desa</a>
                <a href="#layanan" class="btn btn-primary">Layanan Desa</a>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endpush

<section id="profil" class="py-12 bg-white" data-aos="fade-up">
  <div class="container mx-auto">

    <!-- Heading capsule style -->
    <div class="flex justify-center mb-6">
      <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-blue-50 text-blue-800 text-sm font-semibold uppercase tracking-wide">
        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
        Profil Desa
      </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

      <!-- Sejarah -->
      <div class="card bg-gray-100 shadow hover:shadow-lg transition border-t-4 border-green-500" x-data="{ open: false }">
        <div class="card-body">
          <div class="flex items-center gap-2 mb-2">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2" />
            </svg>
            <h3 class="text-xl font-semibold">Sejarah</h3>
          </div>
          <p class="text-sm text-gray-700">
            {{ \Illuminate\Support\Str::words('Asal-usul dan perkembangan Desa sejak masa lampau yang menjadi fondasi dalam membangun identitas dan budaya masyarakat yang terus berkembang.', 20) }}
            <span x-show="open"> {{ \Illuminate\Support\Str::after('Asal-usul dan perkembangan Desa sejak masa lampau yang menjadi fondasi dalam membangun identitas dan budaya masyarakat yang terus berkembang.', \Illuminate\Support\Str::words('Asal-usul dan perkembangan Desa sejak masa lampau yang menjadi fondasi dalam membangun identitas dan budaya masyarakat yang terus berkembang.', 20, '')) }}</span>
            <button @click="open = !open" class="block mt-2 text-blue-600 hover:underline text-sm font-medium">
              <span x-show="!open">Lihat Selengkapnya</span>
              <span x-show="open">Sembunyikan</span>
            </button>
          </p>
        </div>
      </div>

      <!-- Visi Misi -->
      <div class="card bg-gray-100 shadow hover:shadow-lg transition border-t-4 border-blue-500" x-data="{ open: false }">
        <div class="card-body">
          <div class="flex items-center gap-2 mb-2">
            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-3 -3v6" />
            </svg>
            <h3 class="text-xl font-semibold">Visi Misi</h3>
          </div>
          <p class="text-sm text-gray-700">
            {{ \Illuminate\Support\Str::words('Tujuan jangka panjang dan misi utama dalam memajukan Desa melalui partisipasi warga dan pengembangan sektor potensial.', 20) }}
            <span x-show="open"> {{ \Illuminate\Support\Str::after('Tujuan jangka panjang dan misi utama dalam memajukan Desa melalui partisipasi warga dan pengembangan sektor potensial.', \Illuminate\Support\Str::words('Tujuan jangka panjang dan misi utama dalam memajukan Desa melalui partisipasi warga dan pengembangan sektor potensial.', 20, '')) }}</span>
            <button @click="open = !open" class="block mt-2 text-blue-600 hover:underline text-sm font-medium">
              <span x-show="!open">Lihat Selengkapnya</span>
              <span x-show="open">Sembunyikan</span>
            </button>
          </p>
        </div>
      </div>

      <!-- Struktur Organisasi -->
      <div class="card bg-gray-100 shadow hover:shadow-lg transition border-t-4 border-red-500" x-data="{ open: false }">
        <div class="card-body">
          <div class="flex items-center gap-2 mb-2">
            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <h3 class="text-xl font-semibold">Struktur Organisasi</h3>
          </div>
          <p class="text-sm text-gray-700">
            {{ \Illuminate\Support\Str::words('Susunan kepemimpinan dan perangkat desa yang menjalankan pemerintahan serta tanggung jawab masing-masing unit dalam melayani masyarakat.', 20) }}
            <span x-show="open"> {{ \Illuminate\Support\Str::after('Susunan kepemimpinan dan perangkat desa yang menjalankan pemerintahan serta tanggung jawab masing-masing unit dalam melayani masyarakat.', \Illuminate\Support\Str::words('Susunan kepemimpinan dan perangkat desa yang menjalankan pemerintahan serta tanggung jawab masing-masing unit dalam melayani masyarakat.', 20, '')) }}</span>
            <button @click="open = !open" class="block mt-2 text-blue-600 hover:underline text-sm font-medium">
              <span x-show="!open">Lihat Selengkapnya</span>
              <!-- <span x-show="open">Sembunyikan</span> -->
            </button>
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

@if ($sambutan)
<section id="sambutan" class="py-12 bg-gray-50">
  <div class="container mx-auto" data-aos="fade-up" data-aos-duration="1000">
    <div class="flex justify-center mb-6" data-aos="zoom-in" data-aos-delay="200">
      <div class="inline-flex rounded-full bg-white p-1 shadow-sm">
        <button class="inline-flex items-center gap-2 px-5 py-2 bg-blue-500 text-white text-sm font-semibold rounded-full transition">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M8 7V3m8 4V3M3 11h18M5 19h14a2 2 0 002-2v-5H3v5a2 2 0 002 2z" />
          </svg>
          Sambutan
        </button>
        <button class="inline-flex items-center gap-2 px-5 py-2 text-sm text-gray-600 font-semibold rounded-full hover:text-blue-600 transition">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 12l2 2 4-4M7 8h10M7 16h10" />
          </svg>
          Program Desa
        </button>
      </div>
    </div>
    <div class="mx-auto max-w-4xl bg-white rounded-xl shadow-sm p-6 md:p-8 flex flex-col md:flex-row gap-6 items-start"
         data-aos="fade-up" data-aos-delay="400">
      <div class="text-center flex-shrink-0">
        <div class="relative inline-block">
          <img src="{{ $sambutan->gambar ? asset('storage/' . $sambutan->gambar) : asset('img/default.png') }}"
               alt="{{ $sambutan->nama }}"
               class="w-28 h-28 md:w-32 md:h-32 rounded-full object-cover border mx-auto mb-2" />
          <span class="absolute bottom-1 right-1 bg-white rounded-full p-1 shadow">
            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 00-1.414 0L9 11.586 6.707 9.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l7-7a1 1 0 000-1.414z" clip-rule="evenodd" />
            </svg>
          </span>
        </div>
        <h3 class="font-semibold text-base md:text-lg text-gray-900">{{ $sambutan->nama }}</h3>
        <p class="text-sm text-green-600">{{ $sambutan->jabatan }}</p>
        <p class="text-xs text-gray-500">{{ $sambutan->periode }}</p>
        <div class="flex justify-center mt-1 text-green-500 space-x-1">
          @for ($i = 0; $i < 5; $i++) <span class="text-sm">&#9679;</span> @endfor
        </div>
      </div>

      <div class="text-justify text-sm md:text-base text-gray-800 leading-relaxed space-y-4">
        <p><strong>Assalamu'alaikum Wr. Wb.</strong></p>
        {!! nl2br(e($sambutan->isi)) !!}
        <p><strong>Wassalamu'alaikum Wr. Wb.</strong></p>
      </div>
    </div>

  </div>
</section>
@endif

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 800, easing: 'ease-in-out', once: true });
</script>
@endpush

<section id="struktur" class="py-12 bg-white" data-aos="fade-up">
  <div class="container mx-auto px-4">

    <!-- Heading -->
    <div class="flex justify-between items-center mb-4">
      <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-blue-50 text-blue-800 text-sm font-semibold uppercase tracking-wide">
        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
        SOTK
      </span>
      <button class="border border-blue-500 text-blue-600 text-sm px-4 py-1 rounded-full inline-flex items-center hover:bg-blue-50">
        Lihat Semua
        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </button>
    </div>

    <p class="text-left text-gray-600 mb-10">Struktur Organisasi dan Tata Kerja Desa</p>

    <!-- Grid Struktur -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      @foreach($struktur as $index => $item)
      @php
        $colors = ['green', 'blue', 'red', 'yellow', 'purple', 'cyan', 'pink'];
        $color = $colors[$loop->index % count($colors)];
      @endphp
      <div class="card shadow hover:shadow-lg transition border-t-4 border-{{ $color }}-500">
        <!-- Gambar -->
        <div class="aspect-square overflow-hidden bg-white">
          <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama }}"
               class="w-full h-full object-cover" />
        </div>
        <!-- Informasi -->
        <div class="card-body bg-gray-100 p-4">
          <div class="flex items-center gap-2 mb-1">
            <svg class="w-5 h-5 text-{{ $color }}-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5.121 17.804A10.97 10.97 0 0112 16c2.486 0 4.779.81 6.879 2.172M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <h3 class="text-lg font-semibold uppercase text-gray-800 truncate">{{ $item->nama }}</h3>
          </div>

          <!-- Jabatan -->
          <div class="flex items-center gap-1 mb-2 text-blue-600">
            <span class="text-sm font-medium">{{ $item->jabatan }}</span>
          </div>

          <!-- Keterangan -->
          <p class="text-sm text-gray-700 line-clamp-3">{{ $item->keterangan }}</p>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Pagination Laravel (bawah) -->
    <div class="mt-8 flex justify-center">
      {{ $struktur->links() }}
    </div>
  </div>
</section>

<!-- Berita Desa -->
<section id="berita" class="py-12 bg-gray-50">
  <div class="container mx-auto px-4">

    <!-- Heading + Button -->
    <div class="flex justify-between items-center mb-4">
      <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-blue-50 text-blue-800 text-sm font-semibold uppercase tracking-wide">
        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
        Berita Desa
      </span>
      <a href="{{ route('berita-acara.index') }}"
         class="border border-blue-500 text-blue-600 text-sm px-4 py-1 rounded-full inline-flex items-center hover:bg-blue-50">
        Lihat Semua
        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </a>
    </div>

    <p class="text-left text-gray-600 mb-10">Informasi terkini dan kegiatan terbaru dari Pemerintah Desa.</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($recentPosts as $post)
    <a href="{{ route('berita-acara.show', $post->slug) }}" class="card bg-base-100 shadow hover:shadow-lg border border-gray-100 overflow-hidden rounded">
        @if($post->gambar)
        <figure>
        <img src="{{ asset('storage/' . $post->gambar) }}" alt="{{ $post->judul }}" class="h-48 w-full object-cover">
        </figure>
        @endif
        <div class="card-body bg-gray-100 p-4">
        <h3 class="card-title text-lg text-black font-semibold">
            {{ \Illuminate\Support\Str::words($post->judul, 8, '...') }}
        </h3>
        <p class="text-sm text-black mb-1">
            {{ \Carbon\Carbon::parse($post->tanggal)->format('d M Y') }}
        </p>
        <p class="text-sm text-black mb-2">
            {{ \Illuminate\Support\Str::words(strip_tags($post->isi), 20, '...') }}
        </p>
        <div class="text-sm text-blue-600 font-medium mt-auto inline-flex items-center gap-1">
            Baca Selengkapnya
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </div>
        </div>
    </a>
    @endforeach
    </div>
    <!-- Pagination -->
  @foreach($recentPosts as $post)
    <div>{{ $post->judul }}</div>
@endforeach


  </div>
</section>

<!-- Hero Section -->
<section class="bg-gradient-to-b from-blue-600 to-blue-800 py-20 text-white relative">
  <div class="container mx-auto px-4 text-center">
    <!-- Badge -->
    <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-blue-100 text-blue-900 text-sm font-semibold uppercase tracking-wide mb-4">
      <span class="w-2 h-2 rounded-full bg-blue-500"></span>
      Desa Digital
    </div>

    <!-- Heading -->
    <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4">
      Ingin tahu lebih banyak tentang desa kami?
    </h2>
    <p class="text-blue-100 mb-8 text-base sm:text-lg">
      Temukan informasi lengkap tentang Desa Kedungwungu 1 dan layanan yang tersedia
    </p>

    <!-- CTA Buttons -->
    <div class="flex justify-center gap-4 flex-wrap">
      <a href="#layanan"
         class="px-6 py-2 rounded-md bg-white text-blue-700 font-semibold hover:bg-blue-50 border border-blue-200 transition">
        Lihat Layanan Desa
      </a>
      <a href="#tentang"
         class="px-6 py-2 rounded-md bg-green-400 text-white font-semibold hover:bg-green-500 transition">
        Tentang Desa Kami
      </a>
    </div>
  </div>
</section>

<!-- Clean Wave Bottom (di luar section) -->
<div class="-mt-1">
  <svg viewBox="0 0 1440 100" class="w-full h-auto block">
    <path fill="#ffffff" d="M0,64L48,58.7C96,53,192,43,288,42.7C384,43,480,53,576,64C672,75,768,85,864,85.3C960,85,1056,75,1152,64C1248,53,1344,43,1392,37.3L1440,32L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"/>
  </svg>
</div>

  <!-- Kontak -->
<section id="kontak" class="py-12 bg-white">
  <div class="container mx-auto px-4">

    <!-- Heading -->
    <div class="text-center mb-10">
      <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-blue-100 text-blue-800 text-sm font-semibold uppercase tracking-wide">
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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 21 9.172 16.657M12 3v18"/>
            </svg>
            Alamat Kantor Desa
            </h3>
            <p class="text-sm text-gray-700 mb-2">{{ $kontak->alamat }}</p>
            <iframe
            src="https://www.google.com/maps?q={{ urlencode($kontak->alamat) }}&output=embed"
            width="100%"
            height="300"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            class="rounded-md shadow-sm"></iframe>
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
            <p class="text-xs text-gray-500">Hubungi kami untuk informasi lebih lanjut tentang desa dan pelayanan yang tersedia.</p>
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
            <p class="text-xs text-gray-500">Kirim email untuk pertanyaan, saran, atau keperluan administrasi desa.</p>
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
            <p class="text-xs text-gray-500">Kunjungi website kami untuk informasi lebih lengkap dan layanan online desa.</p>
            </div>
        </div>
        </div>
    </div>
  </div>
</section>

  <!-- Footer -->
  <footer class="footer footer-center p-4 bg-base-300 text-base-content">
    <div>
      <p>&copy; {{ now()->year }} Website Resmi Desa</p>
    </div>
  </footer>

</body>
</html>
