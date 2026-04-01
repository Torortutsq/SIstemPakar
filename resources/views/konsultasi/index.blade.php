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
    <div class="hero">
        <h1>Riwayat Konsultasi</h1>
        <p>
            @if(auth()->user()->role === 'admin')
                Admin dapat melihat seluruh riwayat konsultasi dari semua user.
            @else
                Halaman ini menampilkan riwayat konsultasi milik akun yang sedang login.
            @endif
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="toolbar">
        <div>
            <h2 class="section-title" style="margin:0;">Daftar Riwayat</h2>
        </div>
        <a href="{{ route('konsultasi.create') }}" class="btn btn-primary">Mulai Konsultasi</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    @if(auth()->user()->role === 'admin')
                        <th>User</th>
                        <th>Email</th>
                    @endif
                    <th>Tanggal Konsultasi</th>
                    <th>Jumlah Hasil</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        @if(auth()->user()->role === 'admin')
                            <td>{{ $item->user->name ?? '-' }}</td>
                            <td>{{ $item->user->email ?? '-' }}</td>
                        @endif

                        <td>{{ $item->tanggal_konsultasi }}</td>
                        <td>{{ $item->hasilDiagnosa->count() }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('konsultasi.show', $item->id_konsultasi) }}" class="btn btn-outline">Detail</a>

                                <form action="{{ route('konsultasi.destroy', $item->id_konsultasi) }}" method="POST" class="inline-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus riwayat konsultasi?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 4 }}">
                            <div class="empty-state">Belum ada data konsultasi.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(auth()->user()->role !== 'admin')
        <div style="margin-top: 28px; display: flex; justify-content: center;">
            <a href="{{ route('user.dashboard') }}" class="btn btn-primary">Kembali</a>
        </div>
    @endif
@endsection