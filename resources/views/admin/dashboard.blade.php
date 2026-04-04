@extends('layouts.app')

@section('topbar-actions')
    <a href="{{ route('user.dashboard') }}" class="btn btn-outline">Dashboard User</a>

    <form action="{{ route('logout') }}" method="POST" class="inline-form">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
@endsection

@section('content')
    <div class="hero">
        <h1>Dashboard Admin</h1>
        <p>
            Kelola data gejala, penyakit, rules, dan rule details sebagai basis pengetahuan
            sistem pakar diagnosis tuberkulosis.
        </p>
    </div>

    <div class="grid">
        <div class="card col-3">
            <span class="badge">Master Data</span>
            <h3>Data Gejala</h3>
            <p>Kelola daftar gejala yang digunakan dalam proses diagnosis.</p>
            <a href="{{ route('gejala.index') }}" class="btn btn-primary">Buka Gejala</a>
        </div>

        <div class="card col-3">
            <span class="badge">Master Data</span>
            <h3>Data Penyakit</h3>
            <p>Kelola penyakit, deskripsi, dan solusi penanganan.</p>
            <a href="{{ route('penyakit.index') }}" class="btn btn-primary">Buka Penyakit</a>
        </div>

        <div class="card col-3">
            <span class="badge">Knowledge Base</span>
            <h3>Data Rules</h3>
            <p>Kelola aturan utama yang menghubungkan gejala dan penyakit.</p>
            <a href="{{ route('rules.index') }}" class="btn btn-primary">Buka Rules</a>
        </div>

        <div class="card col-3">
            <span class="badge">Knowledge Base</span>
            <h3>Rule Details</h3>
            <p>Kelola detail gejala dan nilai CF pakar untuk tiap rule.</p>
            <a href="{{ route('rule-details.index') }}" class="btn btn-primary">Buka Rule Details</a>
        </div>
    </div>
@endsection