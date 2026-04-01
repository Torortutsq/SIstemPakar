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
        <h1>Edit Gejala</h1>
        <p>Perbarui data gejala sesuai kebutuhan basis pengetahuan sistem.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('gejala.update', $gejala->id_gejala) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field-half">
                    <label>Kode Gejala</label>
                    <input type="text" name="kode_gejala" value="{{ old('kode_gejala', $gejala->kode_gejala) }}">
                </div>

                <div class="field-half">
                    <label>Nama Gejala</label>
                    <input type="text" name="nama_gejala" value="{{ old('nama_gejala', $gejala->nama_gejala) }}">
                </div>

                <div class="field">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi">{{ old('deskripsi', $gejala->deskripsi) }}</textarea>
                </div>
            </div>

            <div class="spacer-16"></div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('gejala.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
@endsection