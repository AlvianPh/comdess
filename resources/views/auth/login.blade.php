<!DOCTYPE html>
<html lang="en" data-theme="{{ session('theme', 'lofi') }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login • Cyberspace</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @endif

  <style>
    @import 'tailwindcss';
    @plugin "daisyui" {
      themes: [
        "light","dark","cupcake","bumblebee","emerald","corporate","synthwave",
        "retro","cyberpunk","valentine","halloween","garden","forest","aqua",
        "lofi","pastel","fantasy","wireframe","black","luxury","dracula",
        "cmyk","autumn","business","acid","lemonade","night","coffee","winter"
      ]
    }
  </style>
</head>
<body class="flex flex-col min-h-screen bg-base-100 text-base-content">

  <!-- Header Theme Switcher -->
  <div class="w-full px-6 py-4 flex justify-end">
    <select onchange="setTheme(this.value)" class="select select-bordered w-40 max-w-xs">
      <option disabled selected>Pilih Tema</option>
      @foreach ([ "light","dark","cupcake","bumblebee","emerald","corporate","synthwave",
                  "retro","cyberpunk","valentine","halloween","garden","forest","aqua",
                  "lofi","pastel","fantasy","wireframe","black","luxury","dracula",
                  "cmyk","autumn","business","acid","lemonade","night","coffee","winter" ] as $theme)
        <option value="{{ $theme }}">{{ ucfirst($theme) }}</option>
      @endforeach
    </select>
  </div>

  <!-- Main Content -->
  <!-- Main Content -->
  <div class="flex-grow flex items-center justify-center px-4">
    <div class="w-full max-w-4xl flex flex-col md:flex-row shadow-xl bg-base-200 rounded-xl overflow-hidden">
      <!-- Left Side: Logo and Village Name -->
      <div class="md:w-1/2 bg-primary text-primary-content flex flex-col items-center justify-center p-8">
 <img src="{{ $kontak->logo ? asset('storage/' . $kontak->logo) : '/logo.png' }}"
               alt="Logo Desa"
               class="w-26 h-26 object-contain" />        <h1 class="text-2xl font-bold">{{ $kontak->nama ?? 'Nama Desa' }}</h1>
        <p class="text-sm opacity-80 mt-2">Selamat datang kembali!</p>
      </div>

      <!-- Right Side: Login Form -->
      <div class="md:w-1/2 p-8">
        <div class="text-center mb-6">

          <h2 class="text-2xl font-bold mt-3">Welcome to {{ $kontak->nama ?? 'Nama Desa' }}</h2>
          <p class="text-sm text-base-content/70">Silakan login ke akun Anda</p>
        </div>

        <!-- Alert -->
        <div id="alert-box" class="hidden mb-4"></div>

        <!-- Login Form -->
        <form id="login-form" class="space-y-4">
          <div class="form-control">
            <label class="label"><span class="label-text">Email</span></label>
            <input type="email" id="email" class="input input-bordered w-full" placeholder="you@example.com" required />
          </div>

          <div class="form-control">
            <label class="label"><span class="label-text">Password</span></label>
            <input type="password" id="password" class="input input-bordered w-full" placeholder="••••••••" required />
          </div>

          <button type="submit" class="btn btn-primary w-full mt-4">Sign In</button>
        </form>
      </div>
    </div>
  </div>


  <!-- Footer -->
  <footer class="py-4 text-center text-sm text-base-content/60">
    &copy; {{ date('Y') }} {{ $kontak->nama ?? 'Nama Desa' }} • All rights reserved.
  </footer>

  <script>
    const alertBox = document.getElementById('alert-box');

    function showAlert(message, type = 'success') {
      alertBox.className = `alert alert-${type} flex gap-2 items-center`;
      alertBox.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6"
             fill="none" viewBox="0 0 24 24">
          ${type === 'success'
            ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />'
            : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />'}
        </svg>
        <span>${message}</span>
      `;
      alertBox.classList.remove('hidden');
      setTimeout(() => alertBox.classList.add('hidden'), 3000);
    }

    document.getElementById('login-form').addEventListener('submit', function(e) {
      e.preventDefault();
      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;

      axios.get('/sanctum/csrf-cookie')
        .then(() => axios.post('/login', { email, password }))
        .then(() => {
          showAlert('Login berhasil!', 'success');
          setTimeout(() => window.location.href = '/dashboard', 1200);
        })
        .catch(err => {
          const message = err.response?.data?.message || 'Login gagal. Cek email/password.';
          showAlert(message, 'error');
        });
    });

    function setTheme(theme) {
      document.documentElement.setAttribute('data-theme', theme);
      localStorage.setItem('theme', theme);
    }

    document.addEventListener('DOMContentLoaded', () => {
      const saved = localStorage.getItem('theme');
      if (saved) {
        setTheme(saved);
        document.querySelector('select').value = saved;
      }

      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.get('logout') === 'success') {
        showAlert('Logout berhasil.', 'success');
      }
    });
  </script>
</body>
</html>
