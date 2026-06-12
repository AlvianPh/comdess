@extends('layouts.app')
@section('title', 'Edit RKP Desa')
@section('content')
<form action="{{ route('rkp.update', $rkp->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('rkp.form', ['rkp' => $rkp])
    <button class="btn btn-primary mt-4">Update</button>
</form>
@endsection
