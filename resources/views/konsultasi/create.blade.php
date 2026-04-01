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
    <style>
        .consultation-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .consultation-item {
            display: block;
            cursor: pointer;
        }

        .consultation-item input[type="checkbox"] {
            display: none;
        }

        .consultation-box {
            background: #fff;
            border: 1px solid #dbe3f0;
            border-radius: 20px;
            padding: 18px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
            transition: all 0.2s ease;
            height: 100%;
        }

        .consultation-item:hover .consultation-box {
            transform: translateY(-2px);
            border-color: #93c5fd;
        }

        .consultation-item input[type="checkbox"]:checked + .consultation-box {
            border-color: #2563eb;
            background: #eff6ff;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.14);
        }

        .consultation-head {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 12px;
        }

        .circle-check {
            width: 24px;
            height: 24px;
            min-width: 24px;
            border-radius: 999px;
            border: 2px solid #94a3b8;
            background: #fff;
            position: relative;
            margin-top: 2px;
            transition: all 0.2s ease;
        }

        .consultation-item input[type="checkbox"]:checked + .consultation-box .circle-check {
            border-color: #2563eb;
            background: #2563eb;
        }

        .consultation-item input[type="checkbox"]:checked + .consultation-box .circle-check::after {
            content: '';
            position: absolute;
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #fff;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .consultation-title {
            flex: 1;
        }

        .consultation-title h3 {
            margin: 0 0 6px;
            font-size: 20px;
            color: #1f2937;
        }

        .consultation-desc {
            margin: 0;
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
        }

        .consultation-footer {
            margin-top: 14px;
        }

        .consultation-footer label {
            margin-bottom: 8px;
            font-size: 13px;
            color: #374151;
            font-weight: 700;
        }

        .consultation-footer select {
            width: 100%;
        }

        .page-note {
            margin-top: -8px;
            margin-bottom: 22px;
            color: #6b7280;
            font-size: 14px;
        }

        @media (max-width: 900px) {
            .consultation-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="hero">
        <h1>Mulai Konsultasi</h1>
        <p>
            Pilih gejala yang dirasakan, lalu tentukan tingkat keyakinan untuk setiap gejala.
            Sistem akan memprosesnya menggunakan forward chaining dan certainty factor.
        </p>
    </div>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="form-card">
        <form action="{{ route('konsultasi.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="field-half">
                    <label>Tanggal Konsultasi</label>
                    <input type="date" name="tanggal_konsultasi" value="{{ old('tanggal_konsultasi', date('Y-m-d')) }}">
                </div>

                <div class="field-half">
                    <label>Catatan</label>
                    <input type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Opsional">
                </div>
            </div>

            <div class="spacer-16"></div>

            <div class="toolbar">
                <div>
                    <h2 class="section-title" style="margin:0;">Checklist Gejala</h2><br>
                    <p class="page-note">
                        Centang gejala yang dirasakan. Pilih tingkat keyakinan sesuai kondisi yang dialami.
                    </p>
                </div>
            </div>

            <div class="consultation-grid">
                @forelse($gejala as $item)
                    <label class="consultation-item">
                        <input
                            type="checkbox"
                            name="gejala[]"
                            value="{{ $item->id_gejala }}"
                            {{ is_array(old('gejala')) && in_array($item->id_gejala, old('gejala')) ? 'checked' : '' }}
                        >

                        <div class="consultation-box">
                            <div class="consultation-head">
                                <div class="circle-check"></div>

                                <div class="consultation-title">
                                    <h3>{{ $item->nama_gejala }}</h3>
                                    <p class="consultation-desc">
                                        {{ $item->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}
                                    </p>
                                </div>
                            </div>

                            <div class="consultation-footer">
                                <label>Tingkat Keyakinan</label>
                                <select name="cf_user[{{ $item->id_gejala }}]">
                                    <option value="0" {{ old('cf_user.' . $item->id_gejala) == '0' ? 'selected' : '' }}>Tidak</option>
                                    <option value="0.2" {{ old('cf_user.' . $item->id_gejala) == '0.2' ? 'selected' : '' }}>Tidak Tahu</option>
                                    <option value="0.4" {{ old('cf_user.' . $item->id_gejala) == '0.4' ? 'selected' : '' }}>Sedikit Yakin</option>
                                    <option value="0.6" {{ old('cf_user.' . $item->id_gejala) == '0.6' ? 'selected' : '' }}>Cukup Yakin</option>
                                    <option value="0.8" {{ old('cf_user.' . $item->id_gejala) == '0.8' ? 'selected' : '' }}>Yakin</option>
                                    <option value="1" {{ old('cf_user.' . $item->id_gejala) == '1' ? 'selected' : '' }}>Sangat Yakin</option>
                                </select>
                            </div>
                        </div>
                    </label>
                @empty
                    <div class="card col-12">
                        <div class="empty-state">Belum ada data gejala.</div>
                    </div>
                @endforelse
            </div>

            <div style="margin-top: 28px; display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">Proses Konsultasi</button>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Kembali</a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="btn btn-outline">Kembali</a>
                @endif
            </div>
        </form>
    </div>
@endsection