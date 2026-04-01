@extends('layouts.app')

@section('topbar-actions')
    <form action="{{ route('logout') }}" method="POST" class="inline-form">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
@endsection

@section('content')
    <style>
        .bottom-center {
            margin-top: 28px;
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }
    </style>

    <div class="hero">
        <h1>Detail Penyakit</h1>
        <p>Informasi lengkap data penyakit dalam sistem pakar.</p>
    </div>

    <div class="card col-12">
        <div class="form-grid">
            <div class="field-half">
                <label>Kode Penyakit</label>
                <input type="text" value="{{ $penyakit->kode_penyakit }}" readonly>
            </div>

            <div class="field-half">
                <label>Nama Penyakit</label>
                <input type="text" value="{{ $penyakit->nama_penyakit }}" readonly>
            </div>

            <div class="field">
                <label>Deskripsi</label>
                <textarea readonly>{{ $penyakit->deskripsi ?: '-' }}</textarea>
            </div>

            <div class="field">
                <label>Solusi</label>
                <textarea readonly>{{ $penyakit->solusi ?: '-' }}</textarea>
            </div>
        </div>

        <div class="bottom-center">
            <a href="{{ route('penyakit.index') }}" class="btn btn-primary">Kembali ke Data Penyakit</a>
        </div>
    </div>
@endsection