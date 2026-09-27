@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="container flex-grow-1 my-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-pink text-center py-4">
                    <img src="{{ asset('saya.jpeg') }}" alt="Profile" class="profile-avatar mb-3"
                         style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover;">
                    <div>
                        <span class="badge bg-success">{{ $mahasiswa['status'] }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Nama:</strong> {{ $mahasiswa['nama'] }}</p>
                    <p class="mb-2"><strong>NIM:</strong> {{ $mahasiswa['nim'] }}</p>
                    <p class="mb-2"><strong>Program Studi:</strong> {{ $mahasiswa['prodi'] }}</p>
                    <p class="mb-2"><strong>Email:</strong> {{ $mahasiswa['email'] }}</p>
                    <p class="mb-0"><strong>Kampus:</strong> {{ $mahasiswa['kampus'] }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection