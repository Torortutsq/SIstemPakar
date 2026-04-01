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
        <h1>Edit Rule Detail</h1>
        <p>Perbarui relasi gejala pada rule dan nilai CF Pakar.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('rule-details.update', $ruleDetail->id_rule_detail) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="field-half">
                    <label>Rule</label>
                    <select name="id_rule">
                        <option value="">-- Pilih Rule --</option>
                        @foreach($rules as $item)
                            <option value="{{ $item->id_rule }}" {{ old('id_rule', $ruleDetail->id_rule) == $item->id_rule ? 'selected' : '' }}>
                                {{ $item->nama_rule }} - {{ $item->penyakit->nama_penyakit ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field-half">
                    <label>Gejala</label>
                    <select name="id_gejala">
                        <option value="">-- Pilih Gejala --</option>
                        @foreach($gejala as $item)
                            <option value="{{ $item->id_gejala }}" {{ old('id_gejala', $ruleDetail->id_gejala) == $item->id_gejala ? 'selected' : '' }}>
                                {{ $item->nama_gejala }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field-half">
                    <label>CF Pakar</label>
                    <input type="number" name="cf_pakar" step="0.01" min="0" max="1" value="{{ old('cf_pakar', $ruleDetail->cf_pakar) }}">
                </div>
            </div>

            <div class="bottom-center">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('rule-details.index') }}" class="btn btn-outline">Kembali ke Rule Details</a>
            </div>
        </form>
    </div>
@endsection