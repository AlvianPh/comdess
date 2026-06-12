@extends('layouts.app')

@section('title', 'Edit Artikel')

@section('content')

<h1 class="text-2xl font-bold mb-6">Edit Artikel</h1>

@include('artikel.form', ['artikel' => $artikel])

@endsection
