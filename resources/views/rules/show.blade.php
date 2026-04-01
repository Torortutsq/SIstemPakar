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
        <h1>Detail Rule</h1>
        <p>Informasi lengkap rule dan daftar gejala yang terhubung pada rule tersebut.</p>
    </div>

    <div class="card" style="margin-bottom: 24px;">
        <div class="form-grid">
            <div class="field-half">
                <label>Nama Rule</label>
                <input type="text" value="{{ $rule->nama_rule }}" readonly>
            </div>

            <div class="field-half">
                <label>Penyakit</label>
                <input type="text" value="{{ $rule->penyakit->nama_penyakit ?? '-' }}" readonly>
            </div>

            <div class="field">
                <label>Keterangan</label>
                <textarea readonly>{{ $rule->keterangan ?: '-' }}</textarea>
            </div>
        </div>
    </div>

    <div class="section-box">
        <h2>Detail Gejala pada Rule</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gejala</th>
                        <th>CF Pakar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rule->ruleDetails as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $detail->gejala->nama_gejala ?? '-' }}</td>
                            <td>{{ number_format($detail->cf_pakar, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="empty-state">Belum ada detail gejala pada rule ini.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bottom-center">
            <a href="{{ route('rules.index') }}" class="btn btn-primary">Kembali ke Data Rules</a>
        </div>
    </div>
@endsection