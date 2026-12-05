@extends('layouts.app')

@section('title', 'Edit Biodata')
@section('subtitle', 'Perbarui data mahasiswa pada formulir di bawah.')

@section('content')
<div class="card">
    <form method="POST" action="/biodata/{{ $biodata->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('biodata.form')
    </form>
</div>
@endsection
