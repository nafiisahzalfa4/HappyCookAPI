@extends('layouts.app')

@section('title', 'Register - HappyCook')

@section('content')
<div class="container" style="max-width:500px;">
    <div class="form-box" style="margin:auto;">
        <h1>Bergabung dengan HappyCook! 🍳</h1>
        <p class="muted" style="margin:10px 0 25px;">
            Buat akun dan bagikan resep favoritmu.
        </p>

        @if($errors->any())
            <div class="alert" style="background:#ffe5e5;color:#b42318;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <label>Nama Lengkap</label>
            <input type="text" name="name"
                   value="{{ old('name') }}" required>

            <label>Username</label>
            <input type="text" name="username"
                   value="{{ old('username') }}"
                   placeholder="Contoh: chefisa" required>

            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email') }}" required>

            <label>Password</label>
            <input type="password" name="password"
                   minlength="8" required>

            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                   minlength="8" required>

            <button class="btn" style="width:100%;">
                Buat Akun
            </button>
        </form>

        <p style="text-align:center;margin-top:20px;">
            Sudah punya akun?
            <a href="{{ route('login') }}" style="color:#f07836;">
                Login
            </a>
        </p>
    </div>
</div>
@endsection
