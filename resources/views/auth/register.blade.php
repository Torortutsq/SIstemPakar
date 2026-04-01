@extends('layouts.app')

@section('topbar-actions')
    <a href="{{ route('home') }}" class="btn btn-outline">Kembali</a>
@endsection

@section('content')
    <div class="grid">
        <div class="col-3"></div>

        <div class="col-6">
            <div class="hero">
                <h1>Register User</h1>
                <p>
                    Daftarkan akun user baru untuk menggunakan fitur konsultasi
                    dan melihat riwayat hasil diagnosis.
                </p>
            </div>

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="form-card">
                <form action="{{ route('register.process') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        <div class="field-half">
                            <label>Nama</label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama">
                        </div>

                        <div class="field-half">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email">
                        </div>

                        <div class="field-half">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Masukkan password">
                        </div>

                        <div class="field-half">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" placeholder="Ulangi password">
                        </div>
                    </div>

                    <div class="spacer-16"></div>

                    <div class="actions">
                        <button type="submit" class="btn btn-primary">Daftar</button>
                        <a href="{{ route('login') }}" class="btn btn-outline">Sudah punya akun?</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-3"></div>
    </div>
@endsection