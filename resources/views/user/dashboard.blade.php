@extends('layouts.app')

@section('topbar-actions')
    @auth
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Dashboard Admin</a>
        @endif

        <form action="{{ route('logout') }}" method="POST" class="inline-form">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    @else
        <a href="{{ route('login') }}" class="btn btn-dark">Login</a>
    @endauth
@endsection

@section('content')
    <div class="hero">
        <h1>Dashboard User</h1>
        <p>
            Lakukan konsultasi gejala untuk mendapatkan diagnosis awal tuberkulosis
            berdasarkan tingkat keyakinan yang kamu pilih.
        </p>
    </div>

    <div class="grid">
        <div class="card col-6">
            <span class="badge">Konsultasi</span>
            <h3>Mulai Konsultasi</h3>
            <p>Pilih gejala yang dirasakan dan tingkat keyakinannya untuk diproses oleh sistem.</p>
            <a href="{{ route('konsultasi.create') }}" class="btn btn-primary">Mulai Sekarang</a>
        </div>

        <div class="card col-6">
            <span class="badge">Riwayat</span>
            <h3>Riwayat Konsultasi</h3>
            <p>Lihat hasil konsultasi yang telah dilakukan sebelumnya.</p>
            <a href="{{ route('konsultasi.index') }}" class="btn btn-primary">Lihat Riwayat</a>
        </div>
    </div>
@endsection