@extends('layouts.app')

@section('title', 'Login - HappyCook')

@section('content')
<div class="container" style="max-width:480px;">
    <div class="form-box" style="margin:auto;">
        <h1>Selamat Datang! 👋</h1>
        <p class="muted" style="margin:10px 0 25px;">
            Login ke akun HappyCook kamu.
        </p>

        @if($errors->any())
            <div class="alert" style="background:#ffe5e5;color:#b42318;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="Masukkan email" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Masukkan password" required>

            <label style="font-weight:normal;">
                <input type="checkbox" name="remember" value="1"
                       style="width:auto;">
                Ingat saya
            </label>

            <button class="btn" style="width:100%;margin-top:15px;">
                Login
            </button>
        </form>

        <p style="text-align:center;margin-top:20px;">
            Belum punya akun?
            <a href="{{ route('register') }}" style="color:#f07836;">
                Daftar sekarang
            </a>
        </p>
    </div>
</div>
@endsection
