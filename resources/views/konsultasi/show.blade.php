@extends('layouts.app')

@section('topbar-actions')
    @auth
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Dashboard Admin</a>
        @endif

        <form action="{{ route('logout') }}" method="POST" class="inline-form">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    @endauth
@endsection

@section('content')
    @php
        $hasilDiagnosa = $konsultasi->hasilDiagnosa->sortByDesc('nilai_cf')->values();
        $hasilUtama = $hasilDiagnosa->first();
    @endphp

    <style>
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .summary-card {
            background: #fff;
            border: 1px solid #dbe3f0;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
        }

        .summary-label {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .summary-value {
            font-size: 22px;
            font-weight: 700;
            color: #1f2937;
        }

        .result-highlight {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            border-radius: 24px;
            padding: 28px;
            box-shadow: 0 12px 28px rgba(37, 99, 235, 0.18);
            margin-bottom: 24px;
        }

        .result-highlight small {
            display: inline-block;
            background: rgba(255,255,255,0.18);
            padding: 7px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
            font-size: 12px;
            font-weight: 700;
        }

        .result-highlight h2 {
            margin: 0 0 8px;
            font-size: 30px;
        }

        .result-highlight p {
            margin: 0 0 14px;
            line-height: 1.7;
            color: rgba(255,255,255,0.92);
        }

        .result-score {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .score-box {
            background: rgba(255,255,255,0.14);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 16px;
            padding: 14px 16px;
            min-width: 180px;
        }

        .score-box-label {
            font-size: 12px;
            opacity: 0.9;
            margin-bottom: 6px;
        }

        .score-box-value {
            font-size: 22px;
            font-weight: 700;
        }

        .result-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-top: 10px;
        }

        .result-card {
            background: #fff;
            border: 1px solid #dbe3f0;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
        }

        .result-card h3 {
            margin: 0 0 8px;
            font-size: 21px;
            color: #1f2937;
        }

        .result-card p {
            margin: 0 0 12px;
            color: #6b7280;
            line-height: 1.6;
        }

        .result-badge {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            padding: 7px 11px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1d4ed8;
            margin-bottom: 12px;
        }

        .progress-wrap {
            margin-top: 10px;
        }

        .progress-bar {
            width: 100%;
            height: 12px;
            border-radius: 999px;
            background: #e5e7eb;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
        }

        .progress-text {
            margin-top: 8px;
            font-size: 13px;
            font-weight: 700;
            color: #1e3a8a;
        }

        .section-box {
            background: #fff;
            border: 1px solid #dbe3f0;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
            margin-top: 24px;
        }

        .section-box h2 {
            margin: 0 0 14px;
            font-size: 24px;
            color: #1f2937;
        }

        .section-subtitle {
            margin: 0 0 18px;
            color: #6b7280;
            font-size: 14px;
        }

        .empty-result {
            text-align: center;
            padding: 28px 18px;
            color: #6b7280;
        }

        .bottom-actions {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media (max-width: 992px) {
            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .result-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .result-highlight h2 {
                font-size: 24px;
            }

            .score-box {
                min-width: unset;
                width: 100%;
            }
        }
    </style>

    <div class="hero">
        <h1>Hasil Diagnosa</h1>
        <p>
            Berikut hasil konsultasi berdasarkan gejala yang dipilih dan tingkat keyakinan yang telah diberikan.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="summary-grid">
        <div class="summary-card">
            <div class="summary-label">ID Konsultasi</div>
            <div class="summary-value">#{{ $konsultasi->id_konsultasi }}</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Tanggal Konsultasi</div>
            <div class="summary-value">{{ $konsultasi->tanggal_konsultasi }}</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">Jumlah Gejala Dipilih</div>
            <div class="summary-value">{{ $konsultasi->konsultasiDetails->count() }}</div>
        </div>

        <div class="summary-card">
            <div class="summary-label">
                @if(auth()->user()->role === 'admin')
                    Nama User
                @else
                    Jumlah Hasil
                @endif
            </div>
            <div class="summary-value">
                @if(auth()->user()->role === 'admin')
                    {{ $konsultasi->user->name ?? '-' }}
                @else
                    {{ $hasilDiagnosa->count() }}
                @endif
            </div>
        </div>
    </div>

    @if($hasilUtama)
        <div class="result-highlight">
            <small>Diagnosis Utama</small>
            <h2>{{ $hasilUtama->penyakit->nama_penyakit ?? '-' }}</h2>
            <p>
                {{ $hasilUtama->penyakit->deskripsi ?? 'Tidak ada deskripsi penyakit.' }}
            </p>

            <div class="result-score">
                <div class="score-box">
                    <div class="score-box-label">Nilai CF</div>
                    <div class="score-box-value">{{ $hasilUtama->nilai_cf }}</div>
                </div>

                <div class="score-box">
                    <div class="score-box-label">Persentase</div>
                    <div class="score-box-value">{{ number_format($hasilUtama->persentase, 2) }}%</div>
                </div>

                <div class="score-box">
                    <div class="score-box-label">Status Hasil</div>
                    <div class="score-box-value">{{ $hasilUtama->status_hasil }}</div>
                </div>
            </div>

            <div style="margin-top: 20px;">
                <strong>Solusi / Saran:</strong><br>
                <span style="display:inline-block; margin-top:8px; line-height:1.7;">
                    {{ $hasilUtama->penyakit->solusi ?? 'Belum ada solusi yang tersedia.' }}
                </span>
            </div>
        </div>
    @endif

    <div class="section-box">
        <h2>Gejala yang Dipilih</h2>
        <p class="section-subtitle">
            Daftar gejala yang dipilih user saat melakukan konsultasi.
        </p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Gejala</th>
                        <th>Deskripsi</th>
                        <th>CF User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($konsultasi->konsultasiDetails as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $detail->gejala->nama_gejala ?? '-' }}</td>
                            <td>{{ $detail->gejala->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}</td>
                            <td>{{ number_format($detail->cf_user, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-result">Tidak ada gejala yang dipilih.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="section-box">
        <h2>Daftar Hasil Diagnosa</h2>
        <p class="section-subtitle">
            Sistem menampilkan kandidat diagnosis berdasarkan rule yang cocok dan nilai certainty factor.
        </p>

        @if($hasilDiagnosa->count() > 0)
            <div class="result-grid">
                @foreach($hasilDiagnosa as $hasil)
                    <div class="result-card">
                        <span class="result-badge">{{ $hasil->status_hasil }}</span>
                        <h3>{{ $hasil->penyakit->nama_penyakit ?? '-' }}</h3>
                        <p>{{ $hasil->penyakit->deskripsi ?? 'Tidak ada deskripsi penyakit.' }}</p>

                        <div class="progress-wrap">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ min($hasil->persentase, 100) }}%;"></div>
                            </div>
                            <div class="progress-text">
                                {{ number_format($hasil->persentase, 2) }}% (CF: {{ $hasil->nilai_cf }})
                            </div>
                        </div>

                        <div style="margin-top: 14px;">
                            <strong>Solusi:</strong><br>
                            <span class="small-text" style="display:inline-block; margin-top:6px; line-height:1.7;">
                                {{ $hasil->penyakit->solusi ?? 'Belum ada solusi yang tersedia.' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-result">
                Belum ada hasil diagnosa yang tersimpan untuk konsultasi ini.
            </div>
        @endif
    </div>

    <div class="bottom-actions">
        <a href="{{ route('konsultasi.index') }}" class="btn btn-primary">Kembali ke Riwayat Konsultasi</a>

        @if(auth()->user()->role !== 'admin')
            <a href="{{ route('user.dashboard') }}" class="btn btn-outline">Dashboard User</a>
        @endif
    </div>
@endsection