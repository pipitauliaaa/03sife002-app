@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container flex-grow-1 my-4">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h2 class="fw-bold text-dark mb-3">Selamat datang di aplikasi</h2>
            <p class="fs-4 text-muted">Ini adalah halaman utama project laravel web profile.</p>
            <a href="{{ url('/profile') }}" class="btn btn-success">Lihat profile Mahasiswa</a>
        </div>
    </div>
</div>
@endsection
