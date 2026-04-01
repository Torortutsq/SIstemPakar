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
        <h1>Edit Penyakit</h1>
        <p>Perbarui data penyakit agar sesuai dengan basis pengetahuan sistem.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('penyakit.update', $penyakit->id_penyakit) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field-half">
                    <label>Kode Penyakit</label>
                    <input type="text" name="kode_penyakit" value="{{ old('kode_penyakit', $penyakit->kode_penyakit) }}">
                </div>

                <div class="field-half">
                    <label>Nama Penyakit</label>
                    <input type="text" name="nama_penyakit" value="{{ old('nama_penyakit', $penyakit->nama_penyakit) }}">
                </div>

                <div class="field">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi">{{ old('deskripsi', $penyakit->deskripsi) }}</textarea>
                </div>

                <div class="field">
                    <label>Solusi</label>
                    <textarea name="solusi">{{ old('solusi', $penyakit->solusi) }}</textarea>
                </div>
            </div>

            <div class="bottom-center">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('penyakit.index') }}" class="btn btn-outline">Kembali ke Data Penyakit</a>
            </div>
        </form>
    </div>
@endsection