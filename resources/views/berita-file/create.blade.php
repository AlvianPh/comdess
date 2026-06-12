@extends('layouts.app')

@section('title', 'Upload File Berita Acara')

@section('content')
<h1 class="text-2xl font-bold mb-6">Upload File Berita Acara</h1>

<form method="POST" action="{{ route('berita-file.store') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <input type="text" name="title" class="input input-bordered w-full" placeholder="Judul File" required>

    <input type="file" name="file" class="file-input file-input-bordered w-full" required>

    <button class="btn btn-primary">Upload</button>
</form>
@endsection
