<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $informasi->judul }}</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.20/dist/full.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
    <section class="py-12">
        <div class="container mx-auto px-4 max-w-3xl">
            <h1 class="text-3xl font-bold mb-4">{{ $informasi->judul }}</h1>
            <p class="text-gray-500 text-sm mb-6">{{ \Carbon\Carbon::parse($informasi->tanggal)->translatedFormat('d F Y') }}</p>
            @if($informasi->gambar)
                <img src="{{ asset('storage/' . $informasi->gambar) }}" alt="{{ $informasi->judul }}" class="mb-6 rounded">
            @endif
            <div class="prose max-w-none">
                {!! $informasi->isi !!}
            </div>
        </div>
    </section>
</body>
</html>
