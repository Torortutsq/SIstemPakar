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
        <h1>Tambah Rule</h1>
        <p>Masukkan aturan utama berdasarkan jenis penyakit yang dipilih.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('rules.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="field-half">
                    <label>Penyakit</label>
                    <select name="id_penyakit">
                        <option value="">-- Pilih Penyakit --</option>
                        @foreach($penyakit as $item)
                            <option value="{{ $item->id_penyakit }}" {{ old('id_penyakit') == $item->id_penyakit ? 'selected' : '' }}>
                                {{ $item->nama_penyakit }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field-half">
                    <label>Nama Rule</label>
                    <input type="text" name="nama_rule" value="{{ old('nama_rule') }}" placeholder="Masukkan nama rule">
                </div>

                <div class="field">
                    <label>Keterangan</label>
                    <textarea name="keterangan" placeholder="Masukkan keterangan rule">{{ old('keterangan') }}</textarea>
                </div>
            </div>

            <div class="bottom-center">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('rules.index') }}" class="btn btn-outline">Kembali ke Data Rules</a>
            </div>
        </form>
    </div>
@endsection