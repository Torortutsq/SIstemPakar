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
        <h1>Tambah Penyakit</h1>
        <p>Masukkan data penyakit baru untuk basis pengetahuan sistem pakar.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('penyakit.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="field-half">
                    <label>Kode Penyakit</label>
                    <input type="text" name="kode_penyakit" value="{{ old('kode_penyakit') }}" placeholder="Contoh: P01">
                </div>

                <div class="field-half">
                    <label>Nama Penyakit</label>
                    <input type="text" name="nama_penyakit" value="{{ old('nama_penyakit') }}" placeholder="Masukkan nama penyakit">
                </div>

                <div class="field">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" placeholder="Masukkan deskripsi penyakit">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="field">
                    <label>Solusi</label>
                    <textarea name="solusi" placeholder="Masukkan solusi atau saran">{{ old('solusi') }}</textarea>
                </div>
            </div>

            <div class="bottom-center">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('penyakit.index') }}" class="btn btn-outline">Kembali ke Data Penyakit</a>
            </div>
        </form>
    </div>
@endsection