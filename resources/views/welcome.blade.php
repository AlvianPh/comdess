<!DOCTYPE html>
<html lang="en" data-theme="cyberpunk">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cyberspace</title>

  <!-- Vite / Tailwind CSS -->
  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @endif

  <style>
    @import 'tailwindcss';
    @plugin "daisyui" {
      themes: ["light","dark","cupcake","bumblebee","emerald","corporate","synthwave","cyberpunk"]
    }
  </style>
</head>
<body class="min-h-screen flex flex-col bg-base-100 text-base-content">

  <!-- Navbar -->
  <header class="navbar bg-base-100 px-6 py-4 shadow-lg">
    <div class="flex-1">
      <a class="btn btn-ghost normal-case text-xl">Cyberspace</a>
    </div>

    <!-- Nav links -->
    <nav class="hidden md:flex gap-4 items-center">
      <a href="#" class="btn btn-ghost">Home</a>
      <a href="#" class="btn btn-ghost">Features</a>
      <a href="#" class="btn btn-ghost">About</a>
      <a href="#" class="btn btn-primary">Get Started</a>
    </nav>

    <!-- Theme selector inside navbar -->
    <div class="form-control ml-4 hidden md:block">
      <select onchange="setTheme(this.value)"
              class="select select-bordered bg-base-200 text-base-content w-36">
        <option disabled selected>Tema</option>
        <option value="light">Light</option>
        <option value="dark">Dark</option>
        <option value="cupcake">Cupcake</option>
        <option value="bumblebee">Bumblebee</option>
        <option value="emerald">Emerald</option>
        <option value="corporate">Corporate</option>
        <option value="synthwave">Synthwave</option>
        <option value="cyberpunk">Cyberpunk</option>
      </select>
    </div>

    <!-- Mobile menu button -->
    <div class="md:hidden ml-2">
      <button class="btn btn-square btn-ghost">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="relative flex-1 flex items-center justify-center bg-cover bg-center"
           style="background-image:url('/images/cyber-bg.jpg')">
    <div class="absolute inset-0 bg-base-100/70"></div>
    <div class="relative max-w-2xl text-center space-y-6 px-6">
      <h1 class="text-5xl font-extrabold">Welcome to Cyberspace</h1>
      <p class="text-lg opacity-80">Experience the future of connectivity and digital exploration.</p>
      <a href="#features" class="btn btn-primary btn-lg">Explore Features</a>
    </div>
  </section>

  <!-- Features -->
  <section id="features" class="py-20 bg-base-200 px-6">
    <div class="max-w-5xl mx-auto space-y-12">
      <div class="text-center space-y-4">
        <h2 class="text-3xl font-bold">Our Core Features</h2>
        <p class="opacity-70">Tools and services designed for the modern digital frontier.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="card shadow-lg hover:shadow-xl transition p-6 bg-base-100 text-base-content">
          <div class="text-4xl mb-4">🌐</div>
          <h3 class="font-semibold text-xl">Global Network</h3>
          <p class="mt-2 opacity-70">Low-latency connections spanning every continent.</p>
        </div>
        <div class="card shadow-lg hover:shadow-xl transition p-6 bg-base-100 text-base-content">
          <div class="text-4xl mb-4">🔒</div>
          <h3 class="font-semibold text-xl">Secure Vault</h3>
          <p class="mt-2 opacity-70">End-to-end encryption for all your data and communications.</p>
        </div>
        <div class="card shadow-lg hover:shadow-xl transition p-6 bg-base-100 text-base-content">
          <div class="text-4xl mb-4">🚀</div>
          <h3 class="font-semibold text-xl">Instant Deployment</h3>
          <p class="mt-2 opacity-70">Spin up your microservices in seconds with our CLI tools.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Call to Action -->
  <section class="py-16 bg-base-100 text-center px-6">
    <h2 class="text-2xl md:text-3xl font-bold mb-6">Ready to Enter the Cyberspace?</h2>
    <a href="#" class="btn btn-primary btn-xl">Join Now</a>
  </section>

  <!-- Footer -->
  <footer class="bg-base-200 text-center py-6">
    <p class="opacity-50">&copy; 2025 Cyberspace. All rights reserved.</p>
  </footer>

  <script>
    function setTheme(theme) {
      document.documentElement.setAttribute("data-theme", theme);
      localStorage.setItem("theme", theme);
    }
    document.addEventListener("DOMContentLoaded", () => {
      const saved = localStorage.getItem("theme");
      if (saved) {
        document.documentElement.setAttribute("data-theme", saved);
        document.querySelector("select").value = saved;
      }
    });
  </script>
</body>
</html>
