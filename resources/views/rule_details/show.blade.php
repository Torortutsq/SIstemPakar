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
        <h1>Detail Rule Detail</h1>
        <p>Informasi hubungan antara rule, penyakit, gejala, dan nilai CF Pakar.</p>
    </div>

    <div class="card col-12">
        <div class="form-grid">
            <div class="field-half">
                <label>Nama Rule</label>
                <input type="text" value="{{ $ruleDetail->rule->nama_rule ?? '-' }}" readonly>
            </div>

            <div class="field-half">
                <label>Penyakit</label>
                <input type="text" value="{{ $ruleDetail->rule->penyakit->nama_penyakit ?? '-' }}" readonly>
            </div>

            <div class="field-half">
                <label>Gejala</label>
                <input type="text" value="{{ $ruleDetail->gejala->nama_gejala ?? '-' }}" readonly>
            </div>

            <div class="field-half">
                <label>CF Pakar</label>
                <input type="text" value="{{ number_format($ruleDetail->cf_pakar, 2) }}" readonly>
            </div>
        </div>

        <div class="bottom-center">
            <a href="{{ route('rule-details.index') }}" class="btn btn-primary">Kembali ke Rule Details</a>
        </div>
    </div>
@endsection