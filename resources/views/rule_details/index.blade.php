@extends('layouts.app')

@section('topbar-actions')
    <form action="{{ route('logout') }}" method="POST" class="inline-form">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
@endsection

@section('content')
    <style>
        .admin-header-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .admin-header-box h2 {
            margin: 0 0 6px;
            font-size: 30px;
            color: #1f2937;
        }

        .admin-header-box p {
            margin: 0;
            color: #6b7280;
            font-size: 15px;
        }

        .admin-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .admin-card-item {
            background: #fff;
            border: 1px solid #dbe3f0;
            border-radius: 22px;
            padding: 22px 24px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
        }

        .admin-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 18px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .admin-card-left {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            flex: 1;
            min-width: 280px;
        }

        .admin-number {
            width: 46px;
            height: 46px;
            min-width: 46px;
            border-radius: 14px;
            background: #eff6ff;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
        }

        .admin-info {
            flex: 1;
        }

        .admin-badge {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
            padding: 7px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .admin-info h3 {
            margin: 0 0 10px;
            font-size: 24px;
            color: #1f2937;
            line-height: 1.3;
        }

        .admin-info p {
            margin: 0 0 12px;
            color: #6b7280;
            line-height: 1.7;
            font-size: 15px;
            max-width: 950px;
        }

        .admin-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .admin-card-bottom {
            border-top: 1px solid #e5e7eb;
            padding-top: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .admin-meta {
            color: #6b7280;
            font-size: 14px;
        }

        .empty-box {
            background: #fff;
            border: 1px solid #dbe3f0;
            border-radius: 22px;
            padding: 40px 24px;
            text-align: center;
            color: #6b7280;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
        }

        .bottom-center {
            margin-top: 30px;
            display: flex;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .admin-card-item {
                padding: 18px;
            }

            .admin-info h3 {
                font-size: 20px;
            }

            .admin-card-top,
            .admin-card-bottom {
                flex-direction: column;
                align-items: stretch;
            }

            .admin-actions {
                justify-content: flex-start;
            }
        }
    </style>

    <div class="hero">
        <h1>Data Rule Details</h1>
        <p>Kelola relasi gejala pada rule beserta bobot certainty factor pakar.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="admin-header-box">
        <div>
            <h2>Daftar Rule Details</h2>
            <p>Setiap data berisi hubungan gejala dengan rule dan nilai CF pakar.</p>
        </div>

        <a href="{{ route('rule-details.create') }}" class="btn btn-primary">Tambah Rule Detail</a>
    </div>

    <div class="admin-list">
        @forelse($data as $item)
            <div class="admin-card-item">
                <div class="admin-card-top">
                    <div class="admin-card-left">
                        <div class="admin-number">{{ $loop->iteration }}</div>

                        <div class="admin-info">
                            <span class="admin-badge">{{ number_format($item->cf_pakar, 2) }}</span>
                            <h3>{{ $item->gejala->nama_gejala ?? '-' }}</h3>
                            <p><strong>Rule:</strong> {{ $item->rule->nama_rule ?? '-' }}</p>
                            <p><strong>Penyakit:</strong> {{ $item->rule->penyakit->nama_penyakit ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="admin-actions">
                        <a href="{{ route('rule-details.show', $item->id_rule_detail) }}" class="btn btn-outline">Detail</a>
                        <a href="{{ route('rule-details.edit', $item->id_rule_detail) }}" class="btn btn-primary">Edit</a>

                        <form action="{{ route('rule-details.destroy', $item->id_rule_detail) }}" method="POST" class="inline-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus rule detail ini?')">Hapus</button>
                        </form>
                    </div>
                </div>

                <div class="admin-card-bottom">
                    <div class="admin-meta">ID Rule Detail: {{ $item->id_rule_detail }}</div>
                    <div class="admin-meta">ID Rule: {{ $item->id_rule }}</div>
                </div>
            </div>
        @empty
            <div class="empty-box">Belum ada data rule details.</div>
        @endforelse
    </div>

    <div class="bottom-center">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Kembali</a>
    </div>
@endsection