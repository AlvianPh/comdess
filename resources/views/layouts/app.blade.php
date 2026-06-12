<!DOCTYPE html>
<html lang="en" data-theme="{{ session('theme', 'lofi') }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title') • Cyberspace</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        .sidebar-collapsed {
            width: 0 !important;
            padding: 0 !important;
            overflow: hidden;
        }
        .sidebar-collapsed {
    width: 4rem !important;
    padding-left: 0.5rem !important;
    padding-right: 0.5rem !important;
}

.sidebar-collapsed .menu-label {
    display: none;
}

.sidebar-collapsed .sidebar-logo {
    font-size: 1.5rem;
    display: block;
    text-align: center;
}

.sidebar-expanded .sidebar-logo {
    text-align: left;
}

    </style>

    <style>
        @import 'tailwindcss';

        @plugin "daisyui" {
            themes: [ "light", "dark", "cupcake", "bumblebee", "emerald", "corporate", "synthwave",
                "retro", "cyberpunk", "valentine", "halloween", "garden", "forest", "aqua",
                "lofi", "pastel", "fantasy", "wireframe", "black", "luxury", "dracula",
                "cmyk", "autumn", "business", "acid", "lemonade", "night", "coffee", "winter"
                ]
        }
    </style>
</head>

<body class="min-h-screen flex bg-base-100 text-base-content">

    {{-- Sidebar --}}
<aside id="sidebar" class="z-30 w-64 bg-base-200 p-4 transition-all duration-300 ease-in-out sidebar-expanded">
   <div class="flex items-center gap-4 mb-4">
          <img src="{{ $kontak->logo ? asset('public/storage/' . $kontak->logo) : '/logo.png' }}"
               alt="Logo Desa"
               class="w-16 h-16 object-contain" />
          <p class="font-semibold text-lg">{{ $kontak->nama ?? 'Nama Desa' }}</p>
        </div>

    <ul class="menu space-y-2">
        <li>
            <a href="{{ route('dashboard') }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M3 12l2-2m0 0l7-7 7 7m-9 2v8h4v-8m5 4h2a2 2 0 002-2v-5.586a1 1 0 00-.293-.707l-8-8a1 1 0 00-1.414 0l-8 8A1 1 0 002 8.414V14a2 2 0 002 2h2" />
                </svg>
                <span class="menu-label">Dashboard</span>
            </a>
        </li>

        <li>
    <a href="{{ route('banners.index') }}">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M4 4h16v16H4z"/>
        </svg>
        <span class="menu-label">Banner</span>
    </a>
</li>
<li>
    <a href="{{ route('artikel.index') }}">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19 21H5a2 2 0 01-2-2V7a2 2 0 012-2h4l2-2h2l2 2h4a2 2 0 012 2v12a2 2 0 01-2 2z" />
        </svg>
        <span class="menu-label">Artikel</span>
    </a>
</li>
<li>
    <a href="{{ route('demografi.index') }}">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 10h11M9 21V3M17 16h4M17 12h4M17 8h4" />
        </svg>
        <span class="menu-label">Demografi</span>
    </a>
</li>
    <li class="menu-dropdown">
        <details>
            <summary class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M4 4h16M4 12h16M4 20h16" />
                </svg>
                <span class="menu-label">Profil Desa</span>
            </summary>
            <ul class="ml-6 space-y-1">
                <li><a href="{{ route('sejarah-desa.index') }}">Sejarah</a></li>
                <li><a href="{{ route('visi-misi.index') }}">Visi Misi</a></li>
                <li><a href="{{ route('struktur-organisasi.index') }}">Struktur Organisasi</a></li>
                <li><a href="{{ route('sambutan.index') }}">Sambutan</a></li>
            </ul>
        </details>
    </li>

        <li>
            <a href="{{ route('galeri.index') }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v16a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm3 14l4-4 3 3 5-5 3 3" />
                </svg>
                <span class="menu-label">Galeri</span>
            </a>
        </li>

        <li class="menu-dropdown">
            <details>
                <summary class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="menu-label">Informasi</span>
                </summary>
                <ul class="ml-6 space-y-1">
                    <li><a href="{{ route('rpjm.index') }}">RPJM Desa</a></li>
                    <li><a href="{{ route('rkp.index') }}">RKP Desa</a></li>
                    <li><a href="{{ route('apbdes.index') }}">APBDes</a></li>
                    <li><a href="{{ route('berita-file.index') }}">Berita Acara</a></li>
                </ul>
            </details>
        </li>


        <li>
            <a href="{{ route('kontak.index') }}">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M16 12H8m8 0l-4 4m4-4l-4-4M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="menu-label">Kontak</span>
            </a>
        </li>

        <li>
            <a href="#">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M5.121 17.804A4 4 0 016 15.374V14a2 2 0 012-2h8a2 2 0 012 2v1.374a4 4 0 01.879 2.43M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="menu-label">Profile</span>
            </a>
        </li>

        <li>
            <a href="#">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M12 4v16m8-8H4" />
                </svg>
                <span class="menu-label">Settings</span>
            </a>
        </li>
    </ul>
</aside>

    {{-- Main area --}}
    <div class="flex-1 flex flex-col">

        {{-- Header --}}
        <header class="navbar bg-base-100 px-4 shadow">
            <div class="flex-1 flex items-center gap-4">
                <button id="toggle-sidebar" class="btn btn-ghost btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="text-xl font-semibold">@yield('title')</span>
            </div>

            <div class="flex-none items-center space-x-4">

                {{-- Theme switcher --}}
                <select onchange="setTheme(this.value)" class="select select-bordered w-36">
                    @foreach (['light', 'dark', 'cupcake', 'bumblebee', 'emerald', 'corporate', 'synthwave', 'retro', 'cyberpunk', 'valentine', 'halloween', 'garden', 'forest', 'aqua', 'lofi', 'pastel', 'fantasy', 'wireframe', 'black', 'luxury', 'dracula', 'cmyk', 'autumn', 'business', 'acid', 'lemonade', 'night', 'coffee', 'winter'] as $theme)
                        <option value="{{ $theme }}"
                            {{ session('theme', 'light') === $theme ? 'selected' : '' }}>
                            {{ ucfirst($theme) }}
                        </option>
                    @endforeach
                </select>

                {{-- Logout --}}
                {{-- Logout --}}
                <button id="logout-button" class="btn btn-ghost">Logout</button>

                {{-- Modal Logout --}}
                <input type="checkbox" id="logout-modal" class="modal-toggle" />
                <div class="modal" role="dialog">
                    <div class="modal-box">
                        <h3 class="font-bold text-lg">Konfirmasi Logout</h3>
                        <p class="py-4">Apakah kamu yakin ingin keluar?</p>
                        <div class="modal-action">
                            <label for="logout-modal" class="btn">Batal</label>
                            <button id="confirm-logout" class="btn btn-error">Ya, Logout</button>
                        </div>
                    </div>
                    <label class="modal-backdrop" for="logout-modal"></label>
                </div>
            </div>
        </header>

        {{-- Content --}}
        <main class="p-6 flex-1 overflow-y-auto">
            @yield('content')
        </main>
        {{-- Footer --}}
        <footer class="bg-base-200 text-base-content text-sm py-4 text-center mt-auto">
            &copy; {{ date('Y') }} Cyberspace. All rights reserved. Built with <span
                class="text-primary font-semibold">Cyberspace</span>
        </footer>

    </div>

    <script>
        function setTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
            fetch('/theme/' + theme);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const saved = localStorage.getItem('theme');
            if (saved) {
                document.documentElement.setAttribute('data-theme', saved);
            }

            // Tampilkan modal saat klik Logout
            document.getElementById('logout-button').addEventListener('click', () => {
                document.getElementById('logout-modal').checked = true;
            });

            // Proses logout saat konfirmasi
            document.getElementById('confirm-logout').addEventListener('click', () => {
                fetch('{{ route('logout') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        console.log(data.message);
                        window.location.href = '{{ route('login') }}';
                    })
                    .catch(err => console.error('Logout error:', err));
            });
        });
        document.getElementById('toggle-sidebar')?.addEventListener('click', () => {
            const sidebar = document.getElementById('sidebar');
            const isCollapsed = sidebar.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebar_collapsed', isCollapsed);
        });
        const sidebar = document.getElementById('sidebar');
        const collapsed = localStorage.getItem('sidebar_collapsed') === 'true';
        if (collapsed) {
            sidebar.classList.add('sidebar-collapsed');
        }
    </script>

</body>

</html>
