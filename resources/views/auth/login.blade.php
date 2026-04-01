@extends('layouts.app')

@section('topbar-actions')
    <a href="{{ route('home') }}" class="btn btn-outline">Kembali</a>
@endsection

@section('content')
    <div class="grid">
        <div class="col-3"></div>

        <div class="col-6">
            <div class="hero">
                <h1>Login</h1>
                <p>
                    Gunakan akun yang sudah terdaftar. Admin akan diarahkan ke dashboard admin,
                    sedangkan user biasa akan diarahkan ke dashboard user.
                </p>
            </div>

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="form-card">
                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        <div class="field">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email">
                        </div>

                        <div class="field">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Masukkan password">
                        </div>
                    </div>

                    <div class="spacer-16"></div>

                    <div class="actions">
                        <button type="submit" class="btn btn-primary">Login</button>
                        <a href="{{ route('register') }}" class="btn btn-outline">Belum punya akun?</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-3"></div>
    </div>
@endsection