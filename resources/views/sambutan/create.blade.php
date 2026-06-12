@extends('layouts.app')
@section('content')
<div class="container mx-auto p-6 max-w-2xl">
  <h1 class="text-xl font-bold mb-4">Tambah Sambutan</h1>
  <form action="{{ route('sambutan.store') }}" method="POST" enctype="multipart/form-data">
    @include('sambutan.form')
  </form>
</div>
@endsection
