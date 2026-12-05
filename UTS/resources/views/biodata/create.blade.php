@extends('layouts.app')

@section('title', 'Tambah Biodata')
@section('subtitle', 'Lengkapi formulir di bawah untuk menambah data mahasiswa baru.')

@section('content')
<div class="card">
    <form method="POST" action="/biodata" enctype="multipart/form-data">
        @csrf
        @include('biodata.form')
    </form>
</div>
@endsection
