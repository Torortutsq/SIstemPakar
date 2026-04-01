@extends('layouts.app')

@section('topbar-actions')
    <a href="{{ route('gejala.index') }}" class="btn btn-outline">Kembali ke Gejala</a>

    <form action="{{ route('logout') }}" method="POST" class="inline-form">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
@endsection

@section('content')
    <div class="hero">
        <h1>Detail Gejala</h1>
        <p>Informasi lengkap gejala yang tersimpan dalam basis pengetahuan.</p>
    </div>

    <div class="card col-12">
        <div class="form-grid">
            <div class="field-half">
                <label>Kode Gejala</label>
                <input type="text" value="{{ $gejala->kode_gejala }}" readonly>
            </div>

            <div class="field-half">
                <label>Nama Gejala</label>
                <input type="text" value="{{ $gejala->nama_gejala }}" readonly>
            </div>

            <div class="field">
                <label>Deskripsi</label>
                <textarea readonly>{{ $gejala->deskripsi ?: '-' }}</textarea>
            </div>
        </div>
    </div>
@endsection