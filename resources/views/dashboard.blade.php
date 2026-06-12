@extends('layouts.app')

@section('title','Dashboard')

@section('content')

{{-- Admin Dashboard --}}
@role('admin')
<div class="mb-8">
    <h2 class="text-2xl font-bold mb-4">Statistik Sistem</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card bg-primary text-primary-content p-4">
            <div class="card-body">
                <h3 class="card-title">Total Pengguna</h3>
                <p class="text-3xl font-semibold">{{ $totalUsers ?? 0 }}</p>
            </div>
        </div>
        <div class="card bg-secondary text-secondary-content p-4">
            <div class="card-body">
                <h3 class="card-title">Total APBDes</h3>
                <p class="text-3xl font-semibold">{{ $totalCourses ?? 0 }}</p>
            </div>
        </div>
        <div class="card bg-accent text-accent-content p-4">
            <div class="card-body">
                <h3 class="card-title">Total RKP Desa</h3>
                <p class="text-3xl font-semibold">{{ $totalRkp ?? 0 }}</p>
            </div>
        </div>
        <div class="card bg-info text-info-content p-4">
            <div class="card-body">
                <h3 class="card-title">Total RPJM Desa</h3>
                <p class="text-3xl font-semibold">{{ $totalRpjm ?? 0 }}</p>
            </div>
        </div>
    </div>
</div>
@endrole

@endsection
