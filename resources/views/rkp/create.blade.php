@extends('layouts.app')
@section('title', 'Tambah RKP Desa')
@section('content')
<form action="{{ route('rkp.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('rkp.form')
    <button class="btn btn-primary mt-4">Simpan</button>
</form>
@endsection
