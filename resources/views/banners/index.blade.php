@extends('layouts.app')
@section('title', 'Banner')
@section('content')

<a href="{{ route('banners.create') }}" class="btn btn-primary mb-4">Tambah Banner</a>

@if (session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

<table class="table w-full">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Preview</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($banners as $banner)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $banner->title }}</td>
            <td>
                <img src="{{ asset('public/storage/' . $banner->image) }}" class="w-16 h-16 object-cover rounded" />
            </td>
            <td>
                <span class="badge {{ $banner->status ? 'badge-success' : 'badge-secondary' }}">
                    {{ $banner->status ? 'Active' : 'Inactive' }}
                </span>
            </td>
            <td class="space-x-1">
                <form action="{{ route('banners.destroy', $banner->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-error">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
